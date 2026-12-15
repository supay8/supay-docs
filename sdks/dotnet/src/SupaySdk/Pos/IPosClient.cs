namespace SupaySdk;

public partial interface IPosClient
{
    WithRawResponseTask<PointOfSaleList> ListAsync(
        ListPosRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<PointOfSale> CreateAsync(
        CreatePosRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<PointOfSale> GetAsync(
        GetPosRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask DeleteAsync(
        DeletePosRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<PointOfSale> UpdateAsync(
        UpdatePosRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
