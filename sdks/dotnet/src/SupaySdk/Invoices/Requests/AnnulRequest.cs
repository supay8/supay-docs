using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record AnnulRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    /// <summary>
    /// Código del motivo de anulación (catálogo `motivosAnulacion`).
    /// </summary>
    [JsonPropertyName("codigoMotivo")]
    public int? CodigoMotivo { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
