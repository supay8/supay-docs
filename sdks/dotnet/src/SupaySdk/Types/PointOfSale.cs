using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record PointOfSale : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("id")]
    public string? Id { get; set; }

    [JsonPropertyName("companyId")]
    public string? CompanyId { get; set; }

    [JsonPropertyName("branchId")]
    public string? BranchId { get; set; }

    [JsonPropertyName("codigoSucursal")]
    public int? CodigoSucursal { get; set; }

    [JsonPropertyName("codigoPuntoVenta")]
    public int? CodigoPuntoVenta { get; set; }

    [JsonPropertyName("name")]
    public string? Name { get; set; }

    [JsonPropertyName("description")]
    public string? Description { get; set; }

    [JsonPropertyName("tipoPuntoVenta")]
    public int? TipoPuntoVenta { get; set; }

    /// <summary>
    /// Código CUIS vigente; null si aún no se solicitó. Se obtiene con POST /v1/siat/setup o /v1/siat/cuis.
    /// </summary>
    [JsonPropertyName("cuis")]
    public string? Cuis { get; set; }

    [JsonPropertyName("isActive")]
    public bool? IsActive { get; set; }

    [JsonPropertyName("createdAt")]
    public DateTime? CreatedAt { get; set; }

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
