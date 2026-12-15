using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

/// <summary>
/// Decide en tu código con `code`; `message`, `accion` y `sugerencias` son texto para personas.
/// </summary>
[Serializable]
public record ErrorBody : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    /// <summary>
    /// Categoría estable del error.
    /// </summary>
    [JsonPropertyName("code")]
    public required ErrorBodyCode Code { get; set; }

    /// <summary>
    /// Motivo específico, por ejemplo `CATALOG_NOT_READY`. Igual a `code` si no hay uno más preciso.
    /// </summary>
    [JsonPropertyName("reason")]
    public string? Reason { get; set; }

    /// <summary>
    /// Explicación legible. Puede cambiar; no la compares en tu código.
    /// </summary>
    [JsonPropertyName("message")]
    public required string Message { get; set; }

    /// <summary>
    /// Campo que debes corregir, por ejemplo `items[0].sku`.
    /// </summary>
    [JsonPropertyName("field")]
    public string? Field { get; set; }

    /// <summary>
    /// Operación que falló, cuando se conoce.
    /// </summary>
    [JsonPropertyName("operation")]
    public string? Operation { get; set; }

    /// <summary>
    /// Siguiente paso recomendado.
    /// </summary>
    [JsonPropertyName("accion")]
    public string? Accion { get; set; }

    /// <summary>
    /// Comprobaciones sugeridas.
    /// </summary>
    [JsonPropertyName("sugerencias")]
    public IEnumerable<string>? Sugerencias { get; set; }

    /// <summary>
    /// Si aparece, la factura ya existe. Consulta este ID en lugar de emitir otra.
    /// </summary>
    [JsonPropertyName("invoiceId")]
    public string? InvoiceId { get; set; }

    /// <summary>
    /// `true` si el problema es temporal. En operaciones fiscales, consulta el estado antes de repetir.
    /// </summary>
    [JsonPropertyName("retryable")]
    public bool? Retryable { get; set; }

    /// <summary>
    /// Referencia de la solicitud (cabecera `X-Request-ID`) para soporte.
    /// </summary>
    [JsonPropertyName("requestId")]
    public string? RequestId { get; set; }

    /// <summary>
    /// Mensajes del SIAT cuando rechaza el documento.
    /// </summary>
    [JsonPropertyName("details")]
    public IEnumerable<ErrorDetail>? Details { get; set; }

    [JsonIgnore]
    public ReadOnlyAdditionalProperties AdditionalProperties { get; private set; } = new();

    void IJsonOnDeserialized.OnDeserialized() =>
        AdditionalProperties.CopyFromExtensionData(_extensionData);

    /// <inheritdoc />
    public override string ToString()
    {
        return JsonUtils.Serialize(this);
    }
}
