using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

/// <summary>
/// Respuesta de POST /v1/siat/cuis. `fechaVigencia` es RFC3339.
/// </summary>
[Serializable]
public record CuisResult : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("success")]
    public required bool Success { get; set; }

    [JsonPropertyName("cuis")]
    public required string Cuis { get; set; }

    [JsonPropertyName("fechaVigencia")]
    public required DateTime FechaVigencia { get; set; }

    [JsonPropertyName("mensajes")]
    public IEnumerable<FiscalMessage>? Mensajes { get; set; }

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
