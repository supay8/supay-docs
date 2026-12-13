namespace Supay;

public partial interface ISystemClient
{
    WithRawResponseTask<HealthStatus> HealthCheckAsync(
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
