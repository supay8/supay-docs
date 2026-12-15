using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record SectorProfile : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("codigo")]
    public required int Codigo { get; set; }

    [JsonPropertyName("nombre")]
    public required string Nombre { get; set; }

    [JsonPropertyName("estado")]
    public required string Estado { get; set; }

    [JsonPropertyName("tipoDocumento")]
    public required int TipoDocumento { get; set; }

    [JsonPropertyName("operacion")]
    public required string Operacion { get; set; }

    [JsonPropertyName("fachada")]
    public required string Fachada { get; set; }

    [JsonPropertyName("layout")]
    public string? Layout { get; set; }

    [JsonPropertyName("modalidades")]
    public IEnumerable<int>? Modalidades { get; set; }

    [JsonPropertyName("soportado")]
    public required bool Soportado { get; set; }

    [JsonPropertyName("tieneBuilder")]
    public required bool TieneBuilder { get; set; }

    [JsonPropertyName("emisionIndividual")]
    public required bool EmisionIndividual { get; set; }

    [JsonPropertyName("emisionMasiva")]
    public required bool EmisionMasiva { get; set; }

    [JsonPropertyName("requiereArchivo")]
    public required bool RequiereArchivo { get; set; }

    [JsonPropertyName("conDetalle")]
    public required bool ConDetalle { get; set; }

    [JsonPropertyName("detalleUnico")]
    public required bool DetalleUnico { get; set; }

    [JsonPropertyName("montoSujetoIvaCero")]
    public required bool MontoSujetoIvaCero { get; set; }

    [JsonPropertyName("esAjuste")]
    public required bool EsAjuste { get; set; }

    [JsonPropertyName("habilitado")]
    public bool? Habilitado { get; set; }

    [JsonPropertyName("camposDatosSector")]
    public IEnumerable<SectorField> CamposDatosSector { get; set; } = new List<SectorField>();

    [JsonPropertyName("camposDatosSectorDetalle")]
    public IEnumerable<SectorField>? CamposDatosSectorDetalle { get; set; }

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
