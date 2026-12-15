<?php

namespace Supay\Invoices;

use Psr\Http\Client\ClientInterface;
use Supay\Core\Client\RawClient;
use Supay\Invoices\Requests\ListInvoicesRequest;
use Supay\Core\Pagination\Pager;
use Supay\Types\Invoice;
use Supay\Core\Pagination\OffsetPager;
use Supay\Types\InvoiceList;
use Supay\Types\EmitInvoiceRequest;
use Supay\Exceptions\SupayException;
use Supay\Exceptions\SupayApiException;
use Supay\Core\Json\JsonApiRequest;
use Supay\Environments;
use Supay\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Supay\Types\SectorProfile;
use Supay\Core\Json\JsonDecoder;
use Supay\Invoices\Requests\GetInvoicesRequest;
use Supay\Invoices\Requests\GetSiatStatusInvoicesRequest;
use Supay\Invoices\Requests\AnnulRequest;
use Supay\Core\Json\JsonSerializer;

class InvoicesClient
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Devuelve una página de facturas de tu empresa, de la más reciente a la más antigua.
     * Úsalo para encontrar una factura cuando no tienes su `id` (por ejemplo, tras un corte
     * de conexión) antes de volver a emitir.
     *
     * Example:
     * ```php
     * $client->invoices->list(
     *     new ListInvoicesRequest([]),
     * );
     * ```
     *
     * @param ListInvoicesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<Invoice>
     */
    public function list(ListInvoicesRequest $request = new ListInvoicesRequest(), ?array $options = null): Pager
    {
        return new OffsetPager(
            request: $request,
            getNextPage: fn (ListInvoicesRequest $request) => $this->_list($request, $options),
            /* @phpstan-ignore-next-line */
            getOffset: fn (ListInvoicesRequest $request) => $request?->getOffset() ?? 0,
            setOffset: function (ListInvoicesRequest $request, int $offset) {
                $request->setOffset($offset);
            },
            /* @phpstan-ignore-next-line */
            getStep: fn (ListInvoicesRequest $request) => $request?->getLimit() ?? 0,
            /* @phpstan-ignore-next-line */
            getItems: fn (?InvoiceList $response) => $response?->getItems() ?? [],
            /* @phpstan-ignore-next-line */
            hasNextPage: null,
        );
    }

    /**
     * Guarda la factura en estado `PENDING` sin enviarla al SIAT. Emítela después
     * con `invoices.emitDraft`. Para el caso normal usa `invoices.emit`, que hace
     * ambas cosas en una llamada.
     *
     * Example:
     * ```php
     * $client->invoices->create(
     *     new EmitInvoiceRequest([
     *         'posId' => 'posId',
     *         'customer' => new CustomerInput([
     *             'documentNumber' => 'documentNumber',
     *             'name' => 'name',
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param EmitInvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Invoice
     * @throws SupayException
     * @throws SupayApiException
     */
    public function create(EmitInvoiceRequest $request, ?array $options = null): ?Invoice
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return Invoice::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Valida, crea y envía la factura al SIAT en una sola llamada.
     *
     * Lee `status` en la respuesta:
     * - `ACCEPTED`: aceptada. Guarda `id` y `cuf`.
     * - `OBSERVED`: recibida con observaciones (ver `siatMensajes`).
     * - `OFFLINE`: el SIAT no respondió; la factura quedó firmada en contingencia
     *   y se enviará en un paquete (`contingencyEventId`).
     *
     * **Cada llamada crea una factura nueva** y nunca se reintenta automáticamente.
     * Si no recibes respuesta, busca la factura con `invoices.list` antes de repetir.
     * Si un error trae `error.invoiceId`, la factura ya existe.
     *
     * El sector 30 no se emite aquí: usa `siat.sendBulk`.
     *
     * Example:
     * ```php
     * $client->invoices->emit(
     *     new EmitInvoiceRequest([
     *         'posId' => '5226da47-74da-4b27-a26d-892c62fa6d26',
     *         'customer' => new CustomerInput([
     *             'documentType' => DocumentType::Ci->value,
     *             'documentNumber' => '1234567',
     *             'name' => 'Cliente de prueba',
     *         ]),
     *         'items' => [
     *             new InvoiceItemInput([
     *                 'sku' => 'PRODUCTO-001',
     *                 'description' => 'Producto de prueba',
     *                 'codigoActividad' => '101010',
     *                 'codigoProductoSin' => 5113100,
     *                 'unidadMedida' => 58,
     *                 'quantity' => 1,
     *                 'price' => 150,
     *             ]),
     *         ],
     *         'sector' => '1',
     *     ]),
     * );
     * ```
     *
     * @param EmitInvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Invoice
     * @throws SupayException
     * @throws SupayApiException
     */
    public function emit(EmitInvoiceRequest $request, ?array $options = null): ?Invoice
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/emit",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return Invoice::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Perfiles de todos los sectores: qué campos acepta `data` (`camposDatosSector`) y
     * `items[].data` (`camposDatosSectorDetalle`), cuáles son obligatorios y si están
     * habilitados para tu empresa (`habilitado`).
     *
     * Example:
     * ```php
     * $client->invoices->listSectors();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?array<SectorProfile>
     * @throws SupayException
     * @throws SupayApiException
     */
    public function listSectors(?array $options = null): ?array
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/sectors",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return JsonDecoder::decodeArray($json, [SectorProfile::class]); // @phpstan-ignore-line
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Emite una factura `PENDING` creada con `invoices.create`. No crea una factura nueva.
     *
     * Example:
     * ```php
     * $client->invoices->emitDraft(
     *     'id',
     * );
     * ```
     *
     * @param string $id
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Invoice
     * @throws SupayException
     * @throws SupayApiException
     */
    public function emitDraft(string $id, ?array $options = null): ?Invoice
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/{$id}/emit",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return Invoice::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Devuelve la factura guardada en Supay. Úsalo para conocer su `status` sin crear otra.
     *
     * Example:
     * ```php
     * $client->invoices->get(
     *     'id',
     *     new GetInvoicesRequest([]),
     * );
     * ```
     *
     * @param string $id
     * @param GetInvoicesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Invoice
     * @throws SupayException
     * @throws SupayApiException
     */
    public function get(string $id, GetInvoicesRequest $request = new GetInvoicesRequest(), ?array $options = null): ?Invoice
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getInclude() != null) {
            $query['include'] = $request->getInclude();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/{$id}",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return Invoice::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Pregunta al SIAT por la factura y actualiza su `status`. Útil cuando el resultado de la emisión no fue claro.
     *
     * Example:
     * ```php
     * $client->invoices->getSiatStatus(
     *     'id',
     *     new GetSiatStatusInvoicesRequest([]),
     * );
     * ```
     *
     * @param string $id
     * @param GetSiatStatusInvoicesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Invoice
     * @throws SupayException
     * @throws SupayApiException
     */
    public function getSiatStatus(string $id, GetSiatStatusInvoicesRequest $request = new GetSiatStatusInvoicesRequest(), ?array $options = null): ?Invoice
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getInclude() != null) {
            $query['include'] = $request->getInclude();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/{$id}/siat-status",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return Invoice::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Anula una factura emitida. `codigoMotivo` sale del catálogo `motivosAnulacion` (`catalogs.getEmissionBootstrap`).
     *
     * Example:
     * ```php
     * $client->invoices->annul(
     *     'id',
     *     new AnnulRequest([]),
     * );
     * ```
     *
     * @param string $id
     * @param AnnulRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Invoice
     * @throws SupayException
     * @throws SupayApiException
     */
    public function annul(string $id, AnnulRequest $request = new AnnulRequest(), ?array $options = null): ?Invoice
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/{$id}/annul",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return Invoice::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Deja sin efecto la anulación de una factura `CANCELLED`.
     *
     * Example:
     * ```php
     * $client->invoices->revertAnnul(
     *     'id',
     * );
     * ```
     *
     * @param string $id
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Invoice
     * @throws SupayException
     * @throws SupayApiException
     */
    public function revertAnnul(string $id, ?array $options = null): ?Invoice
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/{$id}/annul/revert",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return Invoice::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * XML firmado de la factura. Si aún no existe responde 409; consulta la factura y vuelve a intentar. No vuelvas a emitir.
     *
     * Example:
     * ```php
     * $client->invoices->downloadXml(
     *     'id',
     * );
     * ```
     *
     * @param string $id
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return string
     * @throws SupayException
     * @throws SupayApiException
     */
    public function downloadXml(string $id, ?array $options = null): string
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/{$id}/xml",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                return $response->getBody()->getContents();
            }
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Representación imprimible de la factura, lista para enviar al cliente.
     *
     * Example:
     * ```php
     * $client->invoices->downloadPdf(
     *     'id',
     * );
     * ```
     *
     * @param string $id
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return string
     * @throws SupayException
     * @throws SupayApiException
     */
    public function downloadPdf(string $id, ?array $options = null): string
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices/{$id}/pdf",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                return $response->getBody()->getContents();
            }
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Devuelve una página de facturas de tu empresa, de la más reciente a la más antigua.
     * Úsalo para encontrar una factura cuando no tienes su `id` (por ejemplo, tras un corte
     * de conexión) antes de volver a emitir.
     *
     * @param ListInvoicesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InvoiceList
     * @throws SupayException
     * @throws SupayApiException
     */
    private function _list(ListInvoicesRequest $request = new ListInvoicesRequest(), ?array $options = null): ?InvoiceList
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getPosId() != null) {
            $query['posId'] = $request->getPosId();
        }
        if ($request->getStatus() != null) {
            $query['status'] = $request->getStatus();
        }
        if ($request->getQ() != null) {
            $query['q'] = $request->getQ();
        }
        if ($request->getFrom() != null) {
            $query['from'] = JsonSerializer::serializeDateTime($request->getFrom());
        }
        if ($request->getTo() != null) {
            $query['to'] = JsonSerializer::serializeDateTime($request->getTo());
        }
        if ($request->getLimit() != null) {
            $query['limit'] = $request->getLimit();
        }
        if ($request->getOffset() != null) {
            $query['offset'] = $request->getOffset();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/invoices",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return InvoiceList::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SupayException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SupayException(message: $e->getMessage(), previous: $e);
        }
        throw new SupayApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
