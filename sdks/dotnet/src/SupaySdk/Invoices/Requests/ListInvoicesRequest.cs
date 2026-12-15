using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record ListInvoicesRequest
{
    /// <summary>
    /// Solo facturas de este punto de venta.
    /// </summary>
    [JsonIgnore]
    public string? PosId { get; set; }

    /// <summary>
    /// Uno o varios estados separados por coma, por ejemplo `PENDING,OFFLINE`.
    /// </summary>
    [JsonIgnore]
    public string? Status { get; set; }

    /// <summary>
    /// Busca por número
    /// </summary>
    [JsonIgnore]
    public string? Q { get; set; }

    /// <summary>
    /// Desde esta fecha (RFC3339).
    /// </summary>
    [JsonIgnore]
    public DateTime? From { get; set; }

    /// <summary>
    /// Hasta esta fecha (RFC3339).
    /// </summary>
    [JsonIgnore]
    public DateTime? To { get; set; }

    /// <summary>
    /// Facturas por página (máximo 200).
    /// </summary>
    [JsonIgnore]
    public int? Limit { get; set; }

    /// <summary>
    /// Cuántas facturas saltar.
    /// </summary>
    [JsonIgnore]
    public int? Offset { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
