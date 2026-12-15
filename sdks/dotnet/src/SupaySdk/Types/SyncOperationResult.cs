using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record SyncOperationResult : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("operation")]
    public required string Operation { get; set; }

    [JsonPropertyName("transaccion")]
    public required bool Transaccion { get; set; }

    [JsonPropertyName("codigos")]
    public required int Codigos { get; set; }

    [JsonPropertyName("status")]
    public required SyncOperationResultStatus Status { get; set; }

    [JsonPropertyName("rowsSaved")]
    public required int RowsSaved { get; set; }

    [JsonPropertyName("fechaHora")]
    public DateTime? FechaHora { get; set; }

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
