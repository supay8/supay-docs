using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record GetCatalogSiatRequest
{
    [JsonIgnore]
    public required string Tipo { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
