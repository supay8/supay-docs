using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record GetEmisionBootstrapCatalogsRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    [JsonIgnore]
    public string? CodigoActividad { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
