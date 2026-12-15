namespace SupaySdk;

public partial interface IBranchesClient
{
    WithRawResponseTask<BranchList> ListAsync(
        ListBranchesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<Branch> CreateAsync(
        CreateBranchRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<Branch> GetAsync(
        GetBranchesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<Branch> UpdateAsync(
        UpdateBranchRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask DeleteAsync(
        DeleteBranchesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
