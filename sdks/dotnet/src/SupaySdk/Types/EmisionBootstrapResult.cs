using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record EmisionBootstrapResult : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("actividades")]
    public IEnumerable<SiatActividad> Actividades { get; set; } = new List<SiatActividad>();

    [JsonPropertyName("documentosSector")]
    public IEnumerable<DocumentoSectorItem> DocumentosSector { get; set; } =
        new List<DocumentoSectorItem>();

    [JsonPropertyName("leyendas")]
    public IEnumerable<SiatLeyenda> Leyendas { get; set; } = new List<SiatLeyenda>();

    [JsonPropertyName("tiposMoneda")]
    public IEnumerable<CatalogCodigoDesc> TiposMoneda { get; set; } = new List<CatalogCodigoDesc>();

    [JsonPropertyName("metodosPago")]
    public IEnumerable<CatalogCodigoDesc> MetodosPago { get; set; } = new List<CatalogCodigoDesc>();

    [JsonPropertyName("unidadesMedida")]
    public IEnumerable<CatalogCodigoDesc> UnidadesMedida { get; set; } =
        new List<CatalogCodigoDesc>();

    [JsonPropertyName("tiposDocumentoIdentidad")]
    public IEnumerable<CatalogCodigoDesc> TiposDocumentoIdentidad { get; set; } =
        new List<CatalogCodigoDesc>();

    [JsonPropertyName("motivosAnulacion")]
    public IEnumerable<CatalogCodigoDesc> MotivosAnulacion { get; set; } =
        new List<CatalogCodigoDesc>();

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
