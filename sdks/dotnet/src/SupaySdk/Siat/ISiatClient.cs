namespace SupaySdk;

public partial interface ISiatClient
{
    /// <summary>
    /// Deja el punto de venta listo para emitir en una sola llamada: solicita CUIS,
    /// sincroniza catálogos y solicita CUFD. Puedes repetirlo sin riesgo: reutiliza lo vigente.
    ///
    /// Un HTTP 200 no garantiza que todo salió bien: revisa `readiness.ready` y `errors`.
    /// </summary>
    WithRawResponseTask<SetupResult> SetupAsync(
        SetupRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Fuerza la renovación del CUIS del punto de venta. Normalmente basta con `siat.setup`.
    /// </summary>
    WithRawResponseTask<CuisResult> RequestCuisAsync(
        RequestCuisSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Fuerza la renovación del CUFD (código diario). Requiere un CUIS vigente. Normalmente Supay lo renueva solo.
    /// </summary>
    WithRawResponseTask<CufdResult> RequestCufdAsync(
        RequestCufdSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Descarga del SIAT los catálogos de códigos del punto de venta. Revisa `operations` y `errors` en la respuesta.
    /// </summary>
    WithRawResponseTask<SyncSummary> SyncCatalogsAsync(
        SyncCatalogsSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Informa al SIAT un periodo sin conexión (evento significativo). Necesario antes de enviar facturas `OFFLINE` en un paquete.
    /// </summary>
    WithRawResponseTask<SignificantEventResult> RegisterEventAsync(
        SignificantEventRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Envía al SIAT las facturas que quedaron `OFFLINE`. No crea facturas nuevas.
    /// Guarda el `batchId` de la respuesta y valídalo con `siat.validatePackage`.
    /// </summary>
    WithRawResponseTask<PackageResult> SendPackageAsync(
        PackageRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Consulta al SIAT el resultado de un paquete. Después consulta cada factura por su `id`.
    /// </summary>
    WithRawResponseTask<PackageResult> ValidatePackageAsync(
        ValidatePackageSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Envía un lote de facturas `PENDING`. Es la única vía para el sector 30.
    /// </summary>
    WithRawResponseTask<PackageResult> SendBulkAsync(
        BulkRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Consulta al SIAT el resultado de un lote masivo.
    /// </summary>
    WithRawResponseTask<PackageResult> ValidateBulkAsync(
        ValidateBulkSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Todos los catálogos sincronizados, agrupados por tipo.
    /// </summary>
    WithRawResponseTask<Dictionary<string, SiatCatalogResult>> ListCatalogsAsync(
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );

    /// <summary>
    /// Un catálogo sincronizado, por su tipo.
    /// </summary>
    WithRawResponseTask<SiatCatalogResult> GetCatalogAsync(
        GetCatalogSiatRequest request,
        RequestOptions? options = null,
        CancellationToken cancellationToken = default
    );
}
