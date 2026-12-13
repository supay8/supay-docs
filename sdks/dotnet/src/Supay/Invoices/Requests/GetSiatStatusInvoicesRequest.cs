using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record GetSiatStatusInvoicesRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    /// <summary>
    /// xml,company,pos,cufd,archivo,all.
    /// </summary>
    [JsonIgnore]
    public string? Include { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
