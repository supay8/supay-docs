using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record BatchResult : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("batchId")]
    public string? BatchId { get; set; }

    [JsonPropertyName("invoiceIds")]
    public IEnumerable<string>? InvoiceIds { get; set; }

    [JsonPropertyName("status")]
    public BatchResultStatus? Status { get; set; }

    [JsonPropertyName("response")]
    public FiscalPackageResult? Response { get; set; }

    [JsonPropertyName("error")]
    public string? Error { get; set; }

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
