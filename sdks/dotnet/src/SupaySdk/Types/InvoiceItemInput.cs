using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

/// <summary>
/// Una línea de la factura.
/// </summary>
[Serializable]
public record InvoiceItemInput : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    /// <summary>
    /// Tu código interno del producto.
    /// </summary>
    [JsonPropertyName("sku")]
    public required string Sku { get; set; }

    /// <summary>
    /// Texto que aparece en la factura.
    /// </summary>
    [JsonPropertyName("description")]
    public required string Description { get; set; }

    /// <summary>
    /// Actividad económica (catálogo SIAT). Se puede omitir si la empresa tiene actividad principal.
    /// </summary>
    [JsonPropertyName("codigoActividad")]
    public string? CodigoActividad { get; set; }

    /// <summary>
    /// Código del producto en el catálogo SIAT (`catalogs.searchProducts`).
    /// </summary>
    [JsonPropertyName("codigoProductoSin")]
    public required long CodigoProductoSin { get; set; }

    /// <summary>
    /// Código de unidad de medida del SIAT, por ejemplo 58 (unidad).
    /// </summary>
    [JsonPropertyName("unidadMedida")]
    public required int UnidadMedida { get; set; }

    /// <summary>
    /// Cantidad, mayor a 0.
    /// </summary>
    [JsonPropertyName("quantity")]
    public required double Quantity { get; set; }

    /// <summary>
    /// Precio unitario.
    /// </summary>
    [JsonPropertyName("price")]
    public required double Price { get; set; }

    /// <summary>
    /// Descuento de la línea.
    /// </summary>
    [JsonPropertyName("discount")]
    public double? Discount { get; set; }

    /// <summary>
    /// Campos extra del sector para esta línea (ver `invoices.listSectors`).
    /// </summary>
    [JsonPropertyName("data")]
    public Dictionary<string, object?>? Data { get; set; }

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
