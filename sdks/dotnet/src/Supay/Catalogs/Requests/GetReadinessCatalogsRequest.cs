using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record GetReadinessCatalogsRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    [JsonIgnore]
    public string? PosId { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
