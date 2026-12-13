namespace Supay;

public partial interface IInvoicesClient
{
    WithRawResponseTask<InvoiceList> ListAsync(
        ListInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Persiste una factura en estado PENDING sin enviarla al SIAT.
    /// Para crear y emitir en una sola llamada usa `/v1/invoices/emit`.
    /// </summary>
    WithRawResponseTask<Invoice> CreateAsync(
        MinimalInvoiceRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// ACCEPTED/OBSERVED: respuesta SIAT. OFFLINE: timeout/caída, trae XML
    /// firmado + contingencyEventId. REJECTED: corregir y crear una factura nueva.
    /// No hay Idempotency-Key: ante timeout sin respuesta, concilie consultando
    /// las facturas del POS por fecha antes de reintentar. Si la respuesta trae
    /// `Location` o `error.invoiceId`, la factura ya existe. Sector 30 -&gt; 400.
    /// </summary>
    WithRawResponseTask<Invoice> EmitAsync(
        MinimalInvoiceRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<IEnumerable<SectorProfile>> ListSectorsAsync(
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Emite una factura PENDING ya creada con POST /v1/invoices.
    /// </summary>
    WithRawResponseTask<Invoice> EmitByIdAsync(
        EmitByIdInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<Invoice> GetAsync(
        GetInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<Invoice> GetSiatStatusAsync(
        GetSiatStatusInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<Invoice> AnnulAsync(
        AnnulRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<Invoice> RevertAnnulAsync(
        RevertAnnulInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask DownloadXmlAsync(
        DownloadXmlInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    WithRawResponseTask<global::System.IO.Stream> DownloadPdfAsync(
        DownloadPdfInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
