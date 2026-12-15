using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record CreateBranchRequest
{
    [JsonPropertyName("companyId")]
    public required string CompanyId { get; set; }

    [JsonPropertyName("codigoSucursal")]
    public int? CodigoSucursal { get; set; }

    [JsonPropertyName("name")]
    public required string Name { get; set; }

    [JsonPropertyName("address")]
    public string? Address { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
