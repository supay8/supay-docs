using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record GetEmissionBootstrapCatalogsRequest
{
    /// <summary>
    /// ID de la empresa.
    /// </summary>
    [JsonIgnore]
    public required string CompanyId { get; set; }

    [JsonIgnore]
    public string? CodigoActividad { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
