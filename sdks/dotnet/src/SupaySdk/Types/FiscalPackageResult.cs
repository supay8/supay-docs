using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record FiscalPackageResult : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("transaccion")]
    public bool? Transaccion { get; set; }

    [JsonPropertyName("codigoEstado")]
    public int? CodigoEstado { get; set; }

    [JsonPropertyName("codigoRecepcion")]
    public string? CodigoRecepcion { get; set; }

    [JsonPropertyName("mensajes")]
    public IEnumerable<FiscalMessage>? Mensajes { get; set; }

    [JsonPropertyName("archivo")]
    public string? Archivo { get; set; }

    [JsonPropertyName("hashArchivo")]
    public string? HashArchivo { get; set; }

    [JsonPropertyName("cantidadFacturas")]
    public int? CantidadFacturas { get; set; }

    [JsonPropertyName("cufs")]
    public IEnumerable<string>? Cufs { get; set; }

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
