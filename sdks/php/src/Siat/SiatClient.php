<?php

namespace Supay\Siat;

use Psr\Http\Client\ClientInterface;
use Supay\Core\Client\RawClient;
use Supay\Siat\Requests\SetupRequest;
use Supay\Types\SetupResult;
use Supay\Exceptions\SupayException;
use Supay\Exceptions\SupayApiException;
use Supay\Core\Json\JsonApiRequest;
use Supay\Environments;
use Supay\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Supay\Types\CuisResult;
use Supay\Types\CufdResult;
use Supay\Siat\Requests\SyncCatalogsSiatRequest;
use Supay\Types\SyncSummary;
use Supay\Siat\Requests\SignificantEventRequest;
use Supay\Types\SignificantEventResult;
use Supay\Siat\Requests\PackageRequest;
use Supay\Types\PackageResult;
use Supay\Siat\Requests\BulkRequest;
use Supay\Types\SiatCatalogResult;
use Supay\Core\Json\JsonDecoder;

class SiatClient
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
     * Deja el punto de venta listo para emitir en una sola llamada: solicita CUIS,
     * sincroniza catálogos y solicita CUFD. Puedes repetirlo sin riesgo: reutiliza lo vigente.
     *
     * Un HTTP 200 no garantiza que todo salió bien: revisa `readiness.ready` y `errors`.
     *
     * Example:
     * ```php
     * $client->siat->setup(
     *     new SetupRequest([
     *         'posId' => 'posId',
     *     ]),
     * );
     * ```
     *
     * @param SetupRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SetupResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function setup(SetupRequest $request, ?array $options = null): ?SetupResult
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/setup",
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
                return SetupResult::fromJson($json);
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
     * Fuerza la renovación del CUIS del punto de venta. Normalmente basta con `siat.setup`.
     *
     * Example:
     * ```php
     * $client->siat->requestCuis(
     *     'posId',
     * );
     * ```
     *
     * @param string $posId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CuisResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function requestCuis(string $posId, ?array $options = null): ?CuisResult
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/cuis/{$posId}",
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
                return CuisResult::fromJson($json);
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
     * Fuerza la renovación del CUFD (código diario). Requiere un CUIS vigente. Normalmente Supay lo renueva solo.
     *
     * Example:
     * ```php
     * $client->siat->requestCufd(
     *     'posId',
     * );
     * ```
     *
     * @param string $posId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CufdResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function requestCufd(string $posId, ?array $options = null): ?CufdResult
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/cufd/{$posId}",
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
                return CufdResult::fromJson($json);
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
     * Descarga del SIAT los catálogos de códigos del punto de venta. Revisa `operations` y `errors` en la respuesta.
     *
     * Example:
     * ```php
     * $client->siat->syncCatalogs(
     *     'posId',
     *     new SyncCatalogsSiatRequest([]),
     * );
     * ```
     *
     * @param string $posId
     * @param SyncCatalogsSiatRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SyncSummary
     * @throws SupayException
     * @throws SupayApiException
     */
    public function syncCatalogs(string $posId, SyncCatalogsSiatRequest $request = new SyncCatalogsSiatRequest(), ?array $options = null): ?SyncSummary
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getOperation() != null) {
            $query['operation'] = $request->getOperation();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/sync/{$posId}",
                    method: HttpMethod::POST,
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
                return SyncSummary::fromJson($json);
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
     * Informa al SIAT un periodo sin conexión (evento significativo). Necesario antes de enviar facturas `OFFLINE` en un paquete.
     *
     * Example:
     * ```php
     * $client->siat->registerEvent(
     *     'posId',
     *     new SignificantEventRequest([
     *         'codigoMotivoEvento' => 1,
     *         'descripcion' => 'descripcion',
     *         'cufdEvento' => 'cufdEvento',
     *         'fechaHoraInicioEvento' => new DateTime('2024-01-15T09:30:00Z'),
     *         'fechaHoraFinEvento' => new DateTime('2024-01-15T09:30:00Z'),
     *     ]),
     * );
     * ```
     *
     * @param string $posId
     * @param SignificantEventRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SignificantEventResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function registerEvent(string $posId, SignificantEventRequest $request, ?array $options = null): ?SignificantEventResult
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/events/{$posId}",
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
                return SignificantEventResult::fromJson($json);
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
     * Envía al SIAT las facturas que quedaron `OFFLINE`. No crea facturas nuevas.
     * Guarda el `batchId` de la respuesta y valídalo con `siat.validatePackage`.
     *
     * Example:
     * ```php
     * $client->siat->sendPackage(
     *     'posId',
     *     new PackageRequest([]),
     * );
     * ```
     *
     * @param string $posId
     * @param PackageRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PackageResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function sendPackage(string $posId, PackageRequest $request = new PackageRequest(), ?array $options = null): ?PackageResult
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/packages/{$posId}",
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
                return PackageResult::fromJson($json);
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
     * Consulta al SIAT el resultado de un paquete. Después consulta cada factura por su `id`.
     *
     * Example:
     * ```php
     * $client->siat->validatePackage(
     *     'batchId',
     * );
     * ```
     *
     * @param string $batchId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PackageResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function validatePackage(string $batchId, ?array $options = null): ?PackageResult
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/packages/{$batchId}/validate",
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
                return PackageResult::fromJson($json);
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
     * Envía un lote de facturas `PENDING`. Es la única vía para el sector 30.
     *
     * Example:
     * ```php
     * $client->siat->sendBulk(
     *     'posId',
     *     new BulkRequest([]),
     * );
     * ```
     *
     * @param string $posId
     * @param BulkRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PackageResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function sendBulk(string $posId, BulkRequest $request = new BulkRequest(), ?array $options = null): ?PackageResult
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/bulk/{$posId}",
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
                return PackageResult::fromJson($json);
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
     * Consulta al SIAT el resultado de un lote masivo.
     *
     * Example:
     * ```php
     * $client->siat->validateBulk(
     *     'batchId',
     * );
     * ```
     *
     * @param string $batchId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PackageResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function validateBulk(string $batchId, ?array $options = null): ?PackageResult
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/bulk/{$batchId}/validate",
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
                return PackageResult::fromJson($json);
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
     * Todos los catálogos sincronizados, agrupados por tipo.
     *
     * Example:
     * ```php
     * $client->siat->listCatalogs();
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
     * @return ?array<string, SiatCatalogResult>
     * @throws SupayException
     * @throws SupayApiException
     */
    public function listCatalogs(?array $options = null): ?array
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/catalogs",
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
                return JsonDecoder::decodeArray($json, ['string' => SiatCatalogResult::class]); // @phpstan-ignore-line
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
     * Un catálogo sincronizado, por su tipo.
     *
     * Example:
     * ```php
     * $client->siat->getCatalog(
     *     'tipo',
     * );
     * ```
     *
     * @param string $tipo
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SiatCatalogResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function getCatalog(string $tipo, ?array $options = null): ?SiatCatalogResult
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/siat/catalogs/{$tipo}",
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
                return SiatCatalogResult::fromJson($json);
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
