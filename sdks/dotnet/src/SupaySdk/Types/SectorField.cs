using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record SectorField : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("json")]
    public required string Json { get; set; }

    [JsonPropertyName("requerido")]
    public required bool Requerido { get; set; }

    [JsonPropertyName("tipo")]
    public required string Tipo { get; set; }

    [JsonPropertyName("etiqueta")]
    public string? Etiqueta { get; set; }

    [JsonPropertyName("ejemplo")]
    public string? Ejemplo { get; set; }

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
