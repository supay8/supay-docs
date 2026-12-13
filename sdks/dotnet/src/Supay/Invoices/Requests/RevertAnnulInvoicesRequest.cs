using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record RevertAnnulInvoicesRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
