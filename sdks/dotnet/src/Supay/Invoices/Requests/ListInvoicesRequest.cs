using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record ListInvoicesRequest
{
    [JsonIgnore]
    public string? PosId { get; set; }

    /// <summary>
    /// Uno o varios estados separados por coma.
    /// </summary>
    [JsonIgnore]
    public string? Status { get; set; }

    [JsonIgnore]
    public string? Q { get; set; }

    [JsonIgnore]
    public DateTime? From { get; set; }

    [JsonIgnore]
    public DateTime? To { get; set; }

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
