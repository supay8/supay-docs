using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

/// <summary>
/// Cliente de la factura. Envíalo completo en cada factura; Supay lo reconoce por su documento.
/// </summary>
[Serializable]
public record CustomerInput : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("documentType")]
    public DocumentType? DocumentType { get; set; }

    /// <summary>
    /// Número del documento, como texto.
    /// </summary>
    [JsonPropertyName("documentNumber")]
    public required string DocumentNumber { get; set; }

    /// <summary>
    /// Complemento del CI, si tiene.
    /// </summary>
    [JsonPropertyName("complement")]
    public string? Complement { get; set; }

    /// <summary>
    /// Nombre o razón social.
    /// </summary>
    [JsonPropertyName("name")]
    public required string Name { get; set; }

    /// <summary>
    /// Correo del cliente (opcional).
    /// </summary>
    [JsonPropertyName("email")]
    public string? Email { get; set; }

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
