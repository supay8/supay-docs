using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

/// <summary>
/// Datos de la venta. Supay completa emisor, número, CUF y totales.
/// </summary>
[Serializable]
public record EmitInvoiceRequest : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    /// <summary>
    /// ID del punto de venta que emite. Debe tener el setup completo.
    /// </summary>
    [JsonPropertyName("posId")]
    public required string PosId { get; set; }

    [JsonPropertyName("customer")]
    public required CustomerInput Customer { get; set; }

    /// <summary>
    /// Productos o servicios vendidos. Obligatorio salvo en notas de ajuste, que copian las líneas de la factura original.
    /// </summary>
    [JsonPropertyName("items")]
    public IEnumerable<InvoiceItemInput>? Items { get; set; }

    [JsonPropertyName("invoiceType")]
    public InvoiceType? InvoiceType { get; set; }

    /// <summary>
    /// Código del sector como texto: "1" Compra-Venta, "11" Educación, "24" Nota de
    /// crédito-débito, etc. Recomendado: envíalo siempre. "auto" lo infiere.
    /// </summary>
    [JsonPropertyName("sector")]
    public string? Sector { get; set; }

    /// <summary>
    /// Campos extra del sector (ver `invoices.listSectors`). Vacío u omitido en Compra-Venta.
    /// </summary>
    [JsonPropertyName("data")]
    public Dictionary<string, object?>? Data { get; set; }

    /// <summary>
    /// Solo sector 24: `nota_credito_debito` o `nota_fiscal_credito_debito`.
    /// </summary>
    [JsonPropertyName("layout")]
    public string? Layout { get; set; }

    /// <summary>
    /// Solo notas de ajuste (24, 29, 47, 48). ID de la factura original, de la misma empresa y cliente.
    /// </summary>
    [JsonPropertyName("referenceInvoiceId")]
    public string? ReferenceInvoiceId { get; set; }

    [JsonPropertyName("payment")]
    public PaymentInput? Payment { get; set; }

    /// <summary>
    /// Solo sectores sin detalle de ítems.
    /// </summary>
    [JsonPropertyName("total")]
    public double? Total { get; set; }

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
