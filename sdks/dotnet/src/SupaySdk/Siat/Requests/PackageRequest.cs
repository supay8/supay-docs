using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record PackageRequest
{
    [JsonIgnore]
    public required string PosId { get; set; }

    /// <summary>
    /// Si se omite, se envían las facturas OFFLINE pendientes del POS (contingencia).
    /// </summary>
    [JsonPropertyName("invoiceIds")]
    public IEnumerable<string>? InvoiceIds { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
