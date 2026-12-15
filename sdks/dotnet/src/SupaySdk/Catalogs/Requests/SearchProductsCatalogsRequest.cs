using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record SearchProductsCatalogsRequest
{
    /// <summary>
    /// ID de la empresa.
    /// </summary>
    [JsonIgnore]
    public required string CompanyId { get; set; }

    /// <summary>
    /// Solo productos de esta actividad.
    /// </summary>
    [JsonIgnore]
    public string? CodigoActividad { get; set; }

    /// <summary>
    /// Texto a buscar en la descripción.
    /// </summary>
    [JsonIgnore]
    public string? Q { get; set; }

    [JsonIgnore]
    public int? Limit { get; set; }

    [JsonIgnore]
    public int? Offset { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
