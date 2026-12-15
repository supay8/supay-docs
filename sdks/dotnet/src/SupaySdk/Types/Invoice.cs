using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record Invoice : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    /// <summary>
    /// ID de la factura en Supay. Guárdalo para consultar, descargar y anular.
    /// </summary>
    [JsonPropertyName("id")]
    public required string Id { get; set; }

    [JsonPropertyName("companyId")]
    public required string CompanyId { get; set; }

    [JsonPropertyName("customerId")]
    public required string CustomerId { get; set; }

    [JsonPropertyName("posId")]
    public required string PosId { get; set; }

    [JsonPropertyName("cufdId")]
    public string? CufdId { get; set; }

    /// <summary>
    /// Evento de contingencia, cuando `status` es `OFFLINE`.
    /// </summary>
    [JsonPropertyName("contingencyEventId")]
    public string? ContingencyEventId { get; set; }

    [JsonPropertyName("ajustaFacturaId")]
    public string? AjustaFacturaId { get; set; }

    /// <summary>
    /// Número correlativo de la factura.
    /// </summary>
    [JsonPropertyName("invoiceNumber")]
    public required int InvoiceNumber { get; set; }

    [JsonPropertyName("status")]
    public required InvoiceStatus Status { get; set; }

    /// <summary>
    /// Código Único de Facturación asignado al emitir.
    /// </summary>
    [JsonPropertyName("cuf")]
    public string? Cuf { get; set; }

    [JsonPropertyName("subtotal")]
    public required double Subtotal { get; set; }

    [JsonPropertyName("discount")]
    public required double Discount { get; set; }

    [JsonPropertyName("total")]
    public required double Total { get; set; }

    [JsonPropertyName("codigoMetodoPago")]
    public required int CodigoMetodoPago { get; set; }

    [JsonPropertyName("codigoMoneda")]
    public required int CodigoMoneda { get; set; }

    [JsonPropertyName("tipoCambio")]
    public required double TipoCambio { get; set; }

    [JsonPropertyName("codigoDocumentoSector")]
    public required int CodigoDocumentoSector { get; set; }

    [JsonPropertyName("codigoTipoFactura")]
    public required int CodigoTipoFactura { get; set; }

    [JsonPropertyName("layout")]
    public string? Layout { get; set; }

    [JsonPropertyName("modalidad")]
    public required int Modalidad { get; set; }

    [JsonPropertyName("nombreEstudiante")]
    public string? NombreEstudiante { get; set; }

    [JsonPropertyName("periodoFacturado")]
    public string? PeriodoFacturado { get; set; }

    [JsonPropertyName("sectorData")]
    public Dictionary<string, object?>? SectorData { get; set; }

    [JsonPropertyName("emissionType")]
    public required EmissionType EmissionType { get; set; }

    [JsonPropertyName("issueDate")]
    public required DateTime IssueDate { get; set; }

    [JsonPropertyName("motivoAnulacion")]
    public int? MotivoAnulacion { get; set; }

    [JsonPropertyName("fechaAnulacion")]
    public DateTime? FechaAnulacion { get; set; }

    [JsonPropertyName("siatReceptionCode")]
    public string? SiatReceptionCode { get; set; }

    /// <summary>
    /// Mensajes del SIAT (observaciones o motivos de rechazo).
    /// </summary>
    [JsonPropertyName("siatMensajes")]
    public IEnumerable<SiatMensaje>? SiatMensajes { get; set; }

    [JsonPropertyName("customer")]
    public required InvoiceCustomer Customer { get; set; }

    [JsonPropertyName("items")]
    public IEnumerable<InvoiceItem> Items { get; set; } = new List<InvoiceItem>();

    [JsonPropertyName("createdAt")]
    public required DateTime CreatedAt { get; set; }

    [JsonPropertyName("company")]
    public Company? Company { get; set; }

    [JsonPropertyName("pos")]
    public PointOfSale? Pos { get; set; }

    [JsonPropertyName("cufdRecord")]
    public CufdRecord? CufdRecord { get; set; }

    [JsonPropertyName("xml")]
    public string? Xml { get; set; }

    [JsonPropertyName("xmlHash")]
    public string? XmlHash { get; set; }

    [JsonPropertyName("archivo")]
    public string? Archivo { get; set; }

    [JsonPropertyName("hashArchivo")]
    public string? HashArchivo { get; set; }

    [JsonIgnore]
    public ReadOnlyAdditionalProperties AdditionalProperties { get; private set; } = new();

    void IJsonOnDeserialized.OnDeserialized() =>
        AdditionalProperties.CopyFromExtensionData(_extensionData);

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
