using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

/// <summary>
/// Lista de requisitos faltantes para emitir. Además de las operaciones de
/// catálogo, `missing` puede incluir "certificate" (sin certificado P12
/// activo) o "certificate_expired" (certificado vencido).
/// </summary>
[Serializable]
public record CatalogReadiness : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    /// <summary>
    /// `true` si el punto de venta puede emitir.
    /// </summary>
    [JsonPropertyName("ready")]
    public required bool Ready { get; set; }

    /// <summary>
    /// Lo que falta para emitir (catálogos, `certificate`, `certificate_expired`...).
    /// </summary>
    [JsonPropertyName("missing")]
    public IEnumerable<string>? Missing { get; set; }

    [JsonPropertyName("states")]
    public IEnumerable<CatalogSyncState> States { get; set; } = new List<CatalogSyncState>();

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
