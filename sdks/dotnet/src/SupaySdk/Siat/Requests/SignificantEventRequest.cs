using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record SignificantEventRequest
{
    [JsonIgnore]
    public required string PosId { get; set; }

    [JsonPropertyName("codigoMotivoEvento")]
    public required int CodigoMotivoEvento { get; set; }

    [JsonPropertyName("descripcion")]
    public required string Descripcion { get; set; }

    [JsonPropertyName("cufdEvento")]
    public required string CufdEvento { get; set; }

    [JsonPropertyName("fechaHoraInicioEvento")]
    public required DateTime FechaHoraInicioEvento { get; set; }

    [JsonPropertyName("fechaHoraFinEvento")]
    public required DateTime FechaHoraFinEvento { get; set; }

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
