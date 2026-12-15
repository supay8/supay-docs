using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

/// <summary>
/// Forma de pago. Si se omite, efectivo en bolivianos (1, 1, 1). Si se envía, incluye los tres campos.
/// </summary>
[Serializable]
public record PaymentInput : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    /// <summary>
    /// Código de método de pago (catálogo `metodosPago`).
    /// </summary>
    [JsonPropertyName("methodCode")]
    public required int MethodCode { get; set; }

    /// <summary>
    /// Código de moneda (catálogo `tiposMoneda`).
    /// </summary>
    [JsonPropertyName("currencyCode")]
    public required int CurrencyCode { get; set; }

    /// <summary>
    /// Tipo de cambio a bolivianos.
    /// </summary>
    [JsonPropertyName("exchangeRate")]
    public required double ExchangeRate { get; set; }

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
