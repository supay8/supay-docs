using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record CreatePosRequest
{
    [JsonPropertyName("branchId")]
    public required string BranchId { get; set; }

    [JsonPropertyName("name")]
    public required string Name { get; set; }

    [JsonPropertyName("description")]
    public required string Description { get; set; }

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
