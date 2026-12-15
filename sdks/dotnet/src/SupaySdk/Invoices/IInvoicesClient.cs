using SupaySdk.Core;

namespace SupaySdk;

public partial interface IInvoicesClient
{
    /// <summary>
    /// Devuelve una página de facturas de tu empresa, de la más reciente a la más antigua.
    /// Úsalo para encontrar una factura cuando no tienes su `id` (por ejemplo, tras un corte
    /// de conexión) antes de volver a emitir.
    /// </summary>
    Task<Pager<Invoice>> ListAsync(
        ListInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Guarda la factura en estado `PENDING` sin enviarla al SIAT. Emítela después
    /// con `invoices.emitDraft`. Para el caso normal usa `invoices.emit`, que hace
    /// ambas cosas en una llamada.
    /// </summary>
    WithRawResponseTask<Invoice> CreateAsync(
        EmitInvoiceRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Valida, crea y envía la factura al SIAT en una sola llamada.
    ///
    /// Lee `status` en la respuesta:
    /// - `ACCEPTED`: aceptada. Guarda `id` y `cuf`.
    /// - `OBSERVED`: recibida con observaciones (ver `siatMensajes`).
    /// - `OFFLINE`: el SIAT no respondió; la factura quedó firmada en contingencia
    ///   y se enviará en un paquete (`contingencyEventId`).
    ///
    /// **Cada llamada crea una factura nueva** y nunca se reintenta automáticamente.
    /// Si no recibes respuesta, busca la factura con `invoices.list` antes de repetir.
    /// Si un error trae `error.invoiceId`, la factura ya existe.
    ///
    /// El sector 30 no se emite aquí: usa `siat.sendBulk`.
    /// </summary>
    WithRawResponseTask<Invoice> EmitAsync(
        EmitInvoiceRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Perfiles de todos los sectores: qué campos acepta `data` (`camposDatosSector`) y
    /// `items[].data` (`camposDatosSectorDetalle`), cuáles son obligatorios y si están
    /// habilitados para tu empresa (`habilitado`).
    /// </summary>
    WithRawResponseTask<IEnumerable<SectorProfile>> ListSectorsAsync(
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Emite una factura `PENDING` creada con `invoices.create`. No crea una factura nueva.
    /// </summary>
    WithRawResponseTask<Invoice> EmitDraftAsync(
        EmitDraftInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Devuelve la factura guardada en Supay. Úsalo para conocer su `status` sin crear otra.
    /// </summary>
    WithRawResponseTask<Invoice> GetAsync(
        GetInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Pregunta al SIAT por la factura y actualiza su `status`. Útil cuando el resultado de la emisión no fue claro.
    /// </summary>
    WithRawResponseTask<Invoice> GetSiatStatusAsync(
        GetSiatStatusInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Anula una factura emitida. `codigoMotivo` sale del catálogo `motivosAnulacion` (`catalogs.getEmissionBootstrap`).
    /// </summary>
    WithRawResponseTask<Invoice> AnnulAsync(
        AnnulRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Deja sin efecto la anulación de una factura `CANCELLED`.
    /// </summary>
    WithRawResponseTask<Invoice> RevertAnnulAsync(
        RevertAnnulInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// XML firmado de la factura. Si aún no existe responde 409; consulta la factura y vuelve a intentar. No vuelvas a emitir.
    /// </summary>
    WithRawResponseTask<global::System.IO.Stream> DownloadXmlAsync(
        DownloadXmlInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Representación imprimible de la factura, lista para enviar al cliente.
    /// </summary>
    WithRawResponseTask<global::System.IO.Stream> DownloadPdfAsync(
        DownloadPdfInvoicesRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
