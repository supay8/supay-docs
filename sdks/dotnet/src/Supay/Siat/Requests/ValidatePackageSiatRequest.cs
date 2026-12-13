using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record ValidatePackageSiatRequest
{
    [JsonIgnore]
    public required string BatchId { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
