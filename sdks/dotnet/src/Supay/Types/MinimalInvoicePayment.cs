using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record MinimalInvoicePayment : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("methodCode")]
    public required int MethodCode { get; set; }

    [JsonPropertyName("currencyCode")]
    public required int CurrencyCode { get; set; }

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
