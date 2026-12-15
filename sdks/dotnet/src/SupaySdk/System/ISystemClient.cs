namespace SupaySdk;

public partial interface ISystemClient
{
    WithRawResponseTask<HealthStatus> HealthAsync(
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
