using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record BulkRequest
{
    [JsonIgnore]
    public required string PosId { get; set; }

    /// <summary>
    /// Si se omite, se envían las facturas PENDING del POS (emisión masiva sector 30).
    /// </summary>
    [JsonPropertyName("invoiceIds")]
    public IEnumerable<string>? InvoiceIds { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
