using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record SetupResult : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("requestId")]
    public string? RequestId { get; set; }

    [JsonPropertyName("cuis")]
    public CuisResponse? Cuis { get; set; }

    [JsonPropertyName("cufd")]
    public CufdRecord? Cufd { get; set; }

    [JsonPropertyName("operations")]
    public IEnumerable<SyncOperationResult>? Operations { get; set; }

    [JsonPropertyName("errors")]
    public IEnumerable<SyncOperationError>? Errors { get; set; }

    [JsonPropertyName("readiness")]
    public CatalogReadiness? Readiness { get; set; }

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
