namespace SupaySdk;

public partial interface ISupay
{
    public ISystemClient System { get; }
    public IBranchesClient Branches { get; }
    public IPosClient Pos { get; }
    public ISiatClient Siat { get; }
    public ICatalogsClient Catalogs { get; }
    public IInvoicesClient Invoices { get; }
}
