using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record UpdatePosRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    [JsonPropertyName("name")]
    public string? Name { get; set; }

    [JsonPropertyName("description")]
    public string? Description { get; set; }

    [JsonPropertyName("branchId")]
    public string? BranchId { get; set; }

    [JsonPropertyName("tipoPuntoVenta")]
    public int? TipoPuntoVenta { get; set; }

    [JsonPropertyName("isActive")]
    public bool? IsActive { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
