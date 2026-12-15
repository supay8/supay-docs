using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record DocumentoSectorItem : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("codigoActividad")]
    public required string CodigoActividad { get; set; }

    [JsonPropertyName("codigoDocumentoSector")]
    public required int CodigoDocumentoSector { get; set; }

    [JsonPropertyName("tipoDocumentoSector")]
    public required string TipoDocumentoSector { get; set; }

    [JsonPropertyName("nombre")]
    public string? Nombre { get; set; }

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
