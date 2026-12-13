namespace Supay;

public partial interface ICatalogsClient
{
    WithRawResponseTask<CatalogReadiness> GetReadinessAsync(
        GetReadinessCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<ProductosSinResult> ListProductosSinAsync(
        ListProductosSinCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<EmisionBootstrapResult> GetEmisionBootstrapAsync(
        GetEmisionBootstrapCatalogsRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
