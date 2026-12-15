using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record SyncCatalogsSiatRequest
{
    [JsonIgnore]
    public required string PosId { get; set; }

    /// <summary>
    /// Sincroniza solo esta operación. Si se omite, sincroniza todo.
    /// </summary>
    [JsonIgnore]
    public string? Operation { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
