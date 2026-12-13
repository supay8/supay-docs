using Supay.Core;

namespace Supay;

public partial class SupayClient : ISupayClient
{
    private readonly RawClient _client;

    public SupayClient(string apiKey, ClientOptions? clientOptions = null)
    {
        clientOptions ??= new ClientOptions();
        var platformHeaders = new Headers(
            new Dictionary<string, string>()
            {
                { "X-Fern-Language", "C#" },
                { "X-Fern-SDK-Name", "Supay" },
                { "X-Fern-SDK-Version", global::Supay.Version.Current },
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
}
