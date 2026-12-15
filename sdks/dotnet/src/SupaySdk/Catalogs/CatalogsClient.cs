using global::System.Text.Json;
using SupaySdk.Core;

namespace SupaySdk;

public partial class CatalogsClient : ICatalogsClient
{
    private readonly RawClient _client;

    internal CatalogsClient(RawClient client)
    {
        _client = client;
    }

    private async Task<WithRawResponse<CatalogReadiness>> GetReadinessAsyncCore(
        GetReadinessCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    )
    {
        var _queryString = new SupaySdk.Core.QueryStringBuilder.Builder(capacity: 1)
            .Add("posId", request.PosId)
            .MergeAdditional(options?.AdditionalQueryParameters)
            .Build();
        var _headers = await new SupaySdk.Core.HeadersBuilder.Builder()
            .Add(_client.Options.Headers)
            .Add(_client.Options.AdditionalHeaders)
            .Add(options?.AdditionalHeaders)
            .BuildAsync()
            .ConfigureAwait(false);
        var response = await _client
            .SendRequestAsync(
                new JsonRequest
                {
                    Method = HttpMethod.Get,
                    Path = string.Format(
                        "v1/companies/{0}/catalogs/readiness",
                        ValueConvert.ToPathParameterString(request.CompanyId)
                    ),
                    QueryString = _queryString,
                    Headers = _headers,
                    Options = options,
                },
                cancellationToken
            )
            .ConfigureAwait(false);
        if (response.StatusCode is >= 200 and < 400)
        {
            var responseBody = await response
                .Raw.Content.ReadAsStringAsync(cancellationToken)
                .ConfigureAwait(false);
            try
            {
                var responseData = JsonUtils.Deserialize<CatalogReadiness>(responseBody)!;
                return new WithRawResponse<CatalogReadiness>()
                {
                    Data = responseData,
                    RawResponse = new SupaySdk.RawResponse()
                    {
                        StatusCode = response.Raw.StatusCode,
                        Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                        Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                    },
                };
            }
            catch (JsonException e)
            {
                throw new SupayApiException(
                    "Failed to deserialize response",
                    response.StatusCode,
                    responseBody,
                    e,
                    rawResponse: new SupaySdk.RawResponse()
                    {
                        StatusCode = response.Raw.StatusCode,
                        Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                        Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                    }
                );
            }
        }
        {
            var responseBody = await response
                .Raw.Content.ReadAsStringAsync(cancellationToken)
                .ConfigureAwait(false);
            try
            {
                switch (response.StatusCode)
                {
                    case 401:
                        throw new UnauthorizedError(
                            JsonUtils.Deserialize<ErrorEnvelope>(responseBody),
                            rawResponse: new SupaySdk.RawResponse()
                            {
                                StatusCode = response.Raw.StatusCode,
                                Url =
                                    response.Raw.RequestMessage?.RequestUri
                                    ?? new Uri("about:blank"),
                                Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                            }
                        );
                }
            }
            catch (JsonException)
            {
                // unable to map error response, throwing generic error
            }
            throw new SupayApiException(
                $"Error with status code {response.StatusCode}",
                response.StatusCode,
                responseBody,
                rawResponse: new SupaySdk.RawResponse()
                {
                    StatusCode = response.Raw.StatusCode,
                    Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                    Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                }
            );
        }
    }

    /// <summary>
    /// Busca el `codigoProductoSin` que corresponde a lo que vendes.
    /// </summary>
    private WithRawResponseTask<ProductosSinResult> SearchProductsInternalAsync(
        SearchProductsCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    )
    {
        return new WithRawResponseTask<ProductosSinResult>(
            SearchProductsInternalAsyncCore(request, options, cancellationToken)
        );
    }

    private async Task<WithRawResponse<ProductosSinResult>> SearchProductsInternalAsyncCore(
        SearchProductsCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    )
    {
        var _queryString = new SupaySdk.Core.QueryStringBuilder.Builder(capacity: 4)
            .Add("codigoActividad", request.CodigoActividad)
            .Add("q", request.Q)
            .Add("limit", request.Limit)
            .Add("offset", request.Offset)
            .MergeAdditional(options?.AdditionalQueryParameters)
            .Build();
        var _headers = await new SupaySdk.Core.HeadersBuilder.Builder()
            .Add(_client.Options.Headers)
            .Add(_client.Options.AdditionalHeaders)
            .Add(options?.AdditionalHeaders)
            .BuildAsync()
            .ConfigureAwait(false);
        var response = await _client
            .SendRequestAsync(
                new JsonRequest
                {
                    Method = HttpMethod.Get,
                    Path = string.Format(
                        "v1/companies/{0}/catalogs/productos-sin",
                        ValueConvert.ToPathParameterString(request.CompanyId)
                    ),
                    QueryString = _queryString,
                    Headers = _headers,
                    Options = options,
                },
                cancellationToken
            )
            .ConfigureAwait(false);
        if (response.StatusCode is >= 200 and < 400)
        {
            var responseBody = await response
                .Raw.Content.ReadAsStringAsync(cancellationToken)
                .ConfigureAwait(false);
            try
            {
                var responseData = JsonUtils.Deserialize<ProductosSinResult>(responseBody)!;
                return new WithRawResponse<ProductosSinResult>()
                {
                    Data = responseData,
                    RawResponse = new SupaySdk.RawResponse()
                    {
                        StatusCode = response.Raw.StatusCode,
                        Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                        Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                    },
                };
            }
            catch (JsonException e)
            {
                throw new SupayApiException(
                    "Failed to deserialize response",
                    response.StatusCode,
                    responseBody,
                    e,
                    rawResponse: new SupaySdk.RawResponse()
                    {
                        StatusCode = response.Raw.StatusCode,
                        Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                        Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                    }
                );
            }
        }
        {
            var responseBody = await response
                .Raw.Content.ReadAsStringAsync(cancellationToken)
                .ConfigureAwait(false);
            try
            {
                switch (response.StatusCode)
                {
                    case 401:
                        throw new UnauthorizedError(
                            JsonUtils.Deserialize<ErrorEnvelope>(responseBody),
                            rawResponse: new SupaySdk.RawResponse()
                            {
                                StatusCode = response.Raw.StatusCode,
                                Url =
                                    response.Raw.RequestMessage?.RequestUri
                                    ?? new Uri("about:blank"),
                                Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                            }
                        );
                }
            }
            catch (JsonException)
            {
                // unable to map error response, throwing generic error
            }
            throw new SupayApiException(
                $"Error with status code {response.StatusCode}",
                response.StatusCode,
                responseBody,
                rawResponse: new SupaySdk.RawResponse()
                {
                    StatusCode = response.Raw.StatusCode,
                    Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                    Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                }
            );
        }
    }

    private async Task<WithRawResponse<EmisionBootstrapResult>> GetEmissionBootstrapAsyncCore(
        GetEmissionBootstrapCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    )
    {
        var _queryString = new SupaySdk.Core.QueryStringBuilder.Builder(capacity: 1)
            .Add("codigoActividad", request.CodigoActividad)
            .MergeAdditional(options?.AdditionalQueryParameters)
            .Build();
        var _headers = await new SupaySdk.Core.HeadersBuilder.Builder()
            .Add(_client.Options.Headers)
            .Add(_client.Options.AdditionalHeaders)
            .Add(options?.AdditionalHeaders)
            .BuildAsync()
            .ConfigureAwait(false);
        var response = await _client
            .SendRequestAsync(
                new JsonRequest
                {
                    Method = HttpMethod.Get,
                    Path = string.Format(
                        "v1/companies/{0}/catalogs/emision-bootstrap",
                        ValueConvert.ToPathParameterString(request.CompanyId)
                    ),
                    QueryString = _queryString,
                    Headers = _headers,
                    Options = options,
                },
                cancellationToken
            )
            .ConfigureAwait(false);
        if (response.StatusCode is >= 200 and < 400)
        {
            var responseBody = await response
                .Raw.Content.ReadAsStringAsync(cancellationToken)
                .ConfigureAwait(false);
            try
            {
                var responseData = JsonUtils.Deserialize<EmisionBootstrapResult>(responseBody)!;
                return new WithRawResponse<EmisionBootstrapResult>()
                {
                    Data = responseData,
                    RawResponse = new SupaySdk.RawResponse()
                    {
                        StatusCode = response.Raw.StatusCode,
                        Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                        Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                    },
                };
            }
            catch (JsonException e)
            {
                throw new SupayApiException(
                    "Failed to deserialize response",
                    response.StatusCode,
                    responseBody,
                    e,
                    rawResponse: new SupaySdk.RawResponse()
                    {
                        StatusCode = response.Raw.StatusCode,
                        Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                        Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                    }
                );
            }
        }
        {
            var responseBody = await response
                .Raw.Content.ReadAsStringAsync(cancellationToken)
                .ConfigureAwait(false);
            try
            {
                switch (response.StatusCode)
                {
                    case 401:
                        throw new UnauthorizedError(
                            JsonUtils.Deserialize<ErrorEnvelope>(responseBody),
                            rawResponse: new SupaySdk.RawResponse()
                            {
                                StatusCode = response.Raw.StatusCode,
                                Url =
                                    response.Raw.RequestMessage?.RequestUri
                                    ?? new Uri("about:blank"),
                                Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                            }
                        );
                }
            }
            catch (JsonException)
            {
                // unable to map error response, throwing generic error
            }
            throw new SupayApiException(
                $"Error with status code {response.StatusCode}",
                response.StatusCode,
                responseBody,
                rawResponse: new SupaySdk.RawResponse()
                {
                    StatusCode = response.Raw.StatusCode,
                    Url = response.Raw.RequestMessage?.RequestUri ?? new Uri("about:blank"),
                    Headers = ResponseHeaders.FromHttpResponseMessage(response.Raw),
                }
            );
        }
    }

    /// <summary>
    /// Indica si el punto de venta tiene todo listo para emitir (`ready`) y, si no, qué falta (`missing`).
    /// </summary>
    /// <example><code>
    /// await client.Catalogs.GetReadinessAsync(
    ///     new GetReadinessCatalogsRequest { CompanyId = "companyId" }
    /// );
    /// </code></example>
    public WithRawResponseTask<CatalogReadiness> GetReadinessAsync(
        GetReadinessCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    )
    {
        return new WithRawResponseTask<CatalogReadiness>(
            GetReadinessAsyncCore(request, options, cancellationToken)
        );
    }

    /// <summary>
    /// Busca el `codigoProductoSin` que corresponde a lo que vendes.
    /// </summary>
    /// <example><code>
    /// await client.Catalogs.SearchProductsAsync(
    ///     new SearchProductsCatalogsRequest { CompanyId = "companyId" }
    /// );
    /// </code></example>
    public async Task<Pager<SinProduct>> SearchProductsAsync(
        SearchProductsCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    )
    {
        request = request with { };
        var pager = await OffsetPager<
            SearchProductsCatalogsRequest,
            RequestOptions?,
            ProductosSinResult,
            int,
            int,
            SinProduct
        >
            .CreateInstanceAsync(
                request,
                options,
                async (request, options, cancellationToken) =>
                    await SearchProductsInternalAsync(request, options, cancellationToken)
                        .WithRawResponse(),
                request => request.Offset ?? 0,
                (request, offset) =>
                {
                    request.Offset = offset;
                },
                request => request.Limit ?? 0,
                response => response.Items?.ToList(),
                null,
                cancellationToken
            )
            .ConfigureAwait(false);
        return pager;
    }

    /// <summary>
    /// En una sola llamada: actividades, sectores, leyendas, monedas, métodos de pago,
    /// unidades de medida, tipos de documento y motivos de anulación.
    /// </summary>
    /// <example><code>
    /// await client.Catalogs.GetEmissionBootstrapAsync(
    ///     new GetEmissionBootstrapCatalogsRequest { CompanyId = "companyId" }
    /// );
    /// </code></example>
    public WithRawResponseTask<EmisionBootstrapResult> GetEmissionBootstrapAsync(
        GetEmissionBootstrapCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    )
    {
        return new WithRawResponseTask<EmisionBootstrapResult>(
            GetEmissionBootstrapAsyncCore(request, options, cancellationToken)
        );
    }
}
