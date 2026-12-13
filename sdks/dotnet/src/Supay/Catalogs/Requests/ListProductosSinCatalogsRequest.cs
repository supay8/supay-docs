using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record ListProductosSinCatalogsRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    [JsonIgnore]
    public string? CodigoActividad { get; set; }

    [JsonIgnore]
    public string? Q { get; set; }

    [JsonIgnore]
    public int? Limit { get; set; }

    [JsonIgnore]
    public int? Offset { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
