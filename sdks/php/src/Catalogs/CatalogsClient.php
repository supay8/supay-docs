<?php

namespace Supay\Catalogs;

use Psr\Http\Client\ClientInterface;
use Supay\Core\Client\RawClient;
use Supay\Catalogs\Requests\GetReadinessCatalogsRequest;
use Supay\Types\CatalogReadiness;
use Supay\Exceptions\SupayException;
use Supay\Exceptions\SupayApiException;
use Supay\Core\Json\JsonApiRequest;
use Supay\Environments;
use Supay\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Supay\Catalogs\Requests\SearchProductsCatalogsRequest;
use Supay\Core\Pagination\Pager;
use Supay\Types\SinProduct;
use Supay\Core\Pagination\OffsetPager;
use Supay\Types\ProductosSinResult;
use Supay\Catalogs\Requests\GetEmissionBootstrapCatalogsRequest;
use Supay\Types\EmisionBootstrapResult;

class CatalogsClient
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
     * Indica si el punto de venta tiene todo listo para emitir (`ready`) y, si no, qué falta (`missing`).
     *
     * Example:
     * ```php
     * $client->catalogs->getReadiness(
     *     'companyId',
     *     new GetReadinessCatalogsRequest([]),
     * );
     * ```
     *
     * @param string $companyId ID de la empresa.
     * @param GetReadinessCatalogsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CatalogReadiness
     * @throws SupayException
     * @throws SupayApiException
     */
    public function getReadiness(string $companyId, GetReadinessCatalogsRequest $request = new GetReadinessCatalogsRequest(), ?array $options = null): ?CatalogReadiness
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getPosId() != null) {
            $query['posId'] = $request->getPosId();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/companies/{$companyId}/catalogs/readiness",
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
                return CatalogReadiness::fromJson($json);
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
     * Busca el `codigoProductoSin` que corresponde a lo que vendes.
     *
     * Example:
     * ```php
     * $client->catalogs->searchProducts(
     *     'companyId',
     *     new SearchProductsCatalogsRequest([]),
     * );
     * ```
     *
     * @param string $companyId ID de la empresa.
     * @param SearchProductsCatalogsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<SinProduct>
     */
    public function searchProducts(string $companyId, SearchProductsCatalogsRequest $request = new SearchProductsCatalogsRequest(), ?array $options = null): Pager
    {
        return new OffsetPager(
            request: $request,
            getNextPage: fn (SearchProductsCatalogsRequest $request) => $this->_searchProducts($companyId, $request, $options),
            /* @phpstan-ignore-next-line */
            getOffset: fn (SearchProductsCatalogsRequest $request) => $request?->getOffset() ?? 0,
            setOffset: function (SearchProductsCatalogsRequest $request, int $offset) {
                $request->setOffset($offset);
            },
            /* @phpstan-ignore-next-line */
            getStep: fn (SearchProductsCatalogsRequest $request) => $request?->getLimit() ?? 0,
            /* @phpstan-ignore-next-line */
            getItems: fn (?ProductosSinResult $response) => $response?->getItems() ?? [],
            /* @phpstan-ignore-next-line */
            hasNextPage: null,
        );
    }

    /**
     * En una sola llamada: actividades, sectores, leyendas, monedas, métodos de pago,
     * unidades de medida, tipos de documento y motivos de anulación.
     *
     * Example:
     * ```php
     * $client->catalogs->getEmissionBootstrap(
     *     'companyId',
     *     new GetEmissionBootstrapCatalogsRequest([]),
     * );
     * ```
     *
     * @param string $companyId ID de la empresa.
     * @param GetEmissionBootstrapCatalogsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EmisionBootstrapResult
     * @throws SupayException
     * @throws SupayApiException
     */
    public function getEmissionBootstrap(string $companyId, GetEmissionBootstrapCatalogsRequest $request = new GetEmissionBootstrapCatalogsRequest(), ?array $options = null): ?EmisionBootstrapResult
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getCodigoActividad() != null) {
            $query['codigoActividad'] = $request->getCodigoActividad();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "v1/companies/{$companyId}/catalogs/emision-bootstrap",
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
                return EmisionBootstrapResult::fromJson($json);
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
     * Busca el `codigoProductoSin` que corresponde a lo que vendes.
     *
     * @param string $companyId ID de la empresa.
     * @param SearchProductsCatalogsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProductosSinResult
     * @throws SupayException
     * @throws SupayApiException
     */
    private function _searchProducts(string $companyId, SearchProductsCatalogsRequest $request = new SearchProductsCatalogsRequest(), ?array $options = null): ?ProductosSinResult
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getCodigoActividad() != null) {
            $query['codigoActividad'] = $request->getCodigoActividad();
        }
        if ($request->getQ() != null) {
            $query['q'] = $request->getQ();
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
                    path: "v1/companies/{$companyId}/catalogs/productos-sin",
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
                return ProductosSinResult::fromJson($json);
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
