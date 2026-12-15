using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

/// <summary>
/// CUIS embebido en SetupResult (solo si se solicitó uno nuevo).
/// </summary>
[Serializable]
public record CuisResponse : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("codigo")]
    public string? Codigo { get; set; }

    [JsonPropertyName("fechaVigencia")]
    public DateTime? FechaVigencia { get; set; }

    [JsonPropertyName("transaccion")]
    public bool? Transaccion { get; set; }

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
