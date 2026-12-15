using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record GetSiatStatusInvoicesRequest
{
    [JsonIgnore]
    public required string Id { get; set; }

    /// <summary>
    /// Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    /// </summary>
    [JsonIgnore]
    public string? Include { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
