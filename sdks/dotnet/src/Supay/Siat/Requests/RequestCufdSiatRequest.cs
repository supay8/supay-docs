using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record RequestCufdSiatRequest
{
    [JsonIgnore]
    public required string PosId { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
