using SupaySdk.Core;

namespace SupaySdk;

public partial class Supay : ISupay
{
    private readonly RawClient _client;

    public Supay(string? apiKey = null, ClientOptions? clientOptions = null)
    {
        apiKey ??= GetFromEnvironmentOrThrow(
            "SUPAY_API_KEY",
            "Please pass in apiKey or set the environment variable SUPAY_API_KEY."
        );
        clientOptions ??= new ClientOptions();
        var platformHeaders = new Headers(
            new Dictionary<string, string>()
            {
                { "X-Fern-Language", "C#" },
                { "X-Fern-SDK-Name", "Supay" },
                { "X-Fern-SDK-Version", global::SupaySdk.Version.Current },
                { "User-Agent", "Supay/0.1.0" },
            }
        );
        foreach (var header in platformHeaders)
        {
            if (!clientOptions.Headers.ContainsKey(header.Key))
            {
                clientOptions.Headers[header.Key] = header.Value;
            }
        }
        var clientOptionsWithAuth = clientOptions.Clone();
        var authHeaders = new Headers(new Dictionary<string, string>() { { "X-API-Key", apiKey } });
        foreach (var header in authHeaders)
        {
            clientOptionsWithAuth.Headers[header.Key] = header.Value;
        }
        _client = new RawClient(clientOptionsWithAuth);
        System = new SystemClient(_client);
        Branches = new BranchesClient(_client);
        Pos = new PosClient(_client);
        Siat = new SiatClient(_client);
        Catalogs = new CatalogsClient(_client);
        Invoices = new InvoicesClient(_client);
    }

    public ISystemClient System { get; }

    public IBranchesClient Branches { get; }

    public IPosClient Pos { get; }

    public ISiatClient Siat { get; }

    public ICatalogsClient Catalogs { get; }

    public IInvoicesClient Invoices { get; }

    private static string GetFromEnvironmentOrThrow(string env, string message)
    {
        return Environment.GetEnvironmentVariable(env) ?? throw new Exception(message);
    }
}
