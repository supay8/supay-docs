namespace Supay;

public partial interface ISiatClient
{
    WithRawResponseTask<SetupResult> SetupAsync(
        SetupRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<CuisResult> RequestCuisAsync(
        RequestCuisSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<CufdResult> RequestCufdAsync(
        RequestCufdSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<SyncSummary> SyncCatalogsAsync(
        SyncCatalogsSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<SignificantEventResult> RegisterSignificantEventAsync(
        SignificantEventRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<PackageResult> SendPackageAsync(
        PackageRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<PackageResult> ValidatePackageAsync(
        ValidatePackageSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<PackageResult> SendBulkAsync(
        BulkRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<PackageResult> ValidateBulkAsync(
        ValidateBulkSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<Dictionary<string, SiatCatalogResult>> ListCatalogsAsync(
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<SiatCatalogResult> GetCatalogAsync(
        GetCatalogSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
