using global::System.Text.Json.Serialization;
using Supay.Core;

namespace Supay;

[Serializable]
public record SyncCatalogsSiatRequest
{
    [JsonIgnore]
    public required string PosId { get; set; }

    /// <summary>
    /// Si se omite sincroniza todo; si no solo esa operación.
    /// </summary>
    [JsonIgnore]
    public string? Operation { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
