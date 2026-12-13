using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record AnnulRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    [JsonPropertyName("codigoMotivo")]
    public int? CodigoMotivo { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
