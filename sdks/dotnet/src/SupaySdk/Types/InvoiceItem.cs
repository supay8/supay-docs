using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record InvoiceItem : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("id")]
    public required string Id { get; set; }

    [JsonPropertyName("code")]
    public required string Code { get; set; }

    [JsonPropertyName("description")]
    public required string Description { get; set; }

    [JsonPropertyName("codigoActividad")]
    public string? CodigoActividad { get; set; }

    [JsonPropertyName("codigoProductoSin")]
    public long? CodigoProductoSin { get; set; }

    [JsonPropertyName("unidadMedida")]
    public int? UnidadMedida { get; set; }

    [JsonPropertyName("quantity")]
    public required double Quantity { get; set; }

    [JsonPropertyName("unitPrice")]
    public required double UnitPrice { get; set; }

    [JsonPropertyName("discount")]
    public required double Discount { get; set; }

    [JsonPropertyName("subtotal")]
    public required double Subtotal { get; set; }

    [JsonPropertyName("sectorData")]
    public Dictionary<string, object?>? SectorData { get; set; }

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
