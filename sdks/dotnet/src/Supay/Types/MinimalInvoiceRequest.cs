using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record MinimalInvoiceRequest : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    /// <summary>
    /// Punto de venta con CUIS/CUFD vigente.
    /// </summary>
    [JsonPropertyName("posId")]
    public required string PosId { get; set; }

    [JsonPropertyName("customer")]
    public required MinimalInvoiceCustomer Customer { get; set; }

    [JsonPropertyName("items")]
    public IEnumerable<MinimalInvoiceItem>? Items { get; set; }

    [JsonPropertyName("invoiceType")]
    public InvoiceType? InvoiceType { get; set; }

    /// <summary>
    /// Perfil sectorial. "auto" infiere el sector; también acepta el código
    /// como string ("1", "11", "24", "30", ...) o alias: "sale"/"venta"/
    /// "compraventa" (=1) y "education"/"educacion"/"educativo" (=11).
    /// </summary>
    [JsonPropertyName("sector")]
    public string? Sector { get; set; }

    /// <summary>
    /// {} para sector 1.
    /// </summary>
    [JsonPropertyName("data")]
    public Dictionary<string, object?>? Data { get; set; }

    /// <summary>
    /// Solo sector 24.
    /// </summary>
    [JsonPropertyName("layout")]
    public string? Layout { get; set; }

    /// <summary>
    /// Solo ajustes.
    /// </summary>
    [JsonPropertyName("referenceInvoiceId")]
    public string? ReferenceInvoiceId { get; set; }

    [JsonPropertyName("payment")]
    public MinimalInvoicePayment? Payment { get; set; }

    /// <summary>
    /// Solo sectores sin detalle.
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
