using SupaySdk.Core;

namespace SupaySdk;

public partial interface ICatalogsClient
{
    /// <summary>
    /// Indica si el punto de venta tiene todo listo para emitir (`ready`) y, si no, qué falta (`missing`).
    /// </summary>
    WithRawResponseTask<CatalogReadiness> GetReadinessAsync(
        GetReadinessCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Busca el `codigoProductoSin` que corresponde a lo que vendes.
    /// </summary>
    Task<Pager<SinProduct>> SearchProductsAsync(
        SearchProductsCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// En una sola llamada: actividades, sectores, leyendas, monedas, métodos de pago,
    /// unidades de medida, tipos de documento y motivos de anulación.
    /// </summary>
    WithRawResponseTask<EmisionBootstrapResult> GetEmissionBootstrapAsync(
        GetEmissionBootstrapCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
