using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[Serializable]
public record Company : IJsonOnDeserialized
{
    [JsonExtensionData]
    private readonly IDictionary<string, JsonElement> _extensionData =
        new Dictionary<string, JsonElement>();

    [JsonPropertyName("id")]
    public string? Id { get; set; }

    [JsonPropertyName("nit")]
    public string? Nit { get; set; }

    [JsonPropertyName("businessName")]
    public string? BusinessName { get; set; }

    [JsonPropertyName("ambiente")]
    public CompanyAmbiente? Ambiente { get; set; }

    [JsonPropertyName("modalidad")]
    public int? Modalidad { get; set; }

    [JsonPropertyName("municipio")]
    public string? Municipio { get; set; }

    [JsonPropertyName("direccion")]
    public string? Direccion { get; set; }

    [JsonPropertyName("telefono")]
    public string? Telefono { get; set; }

    [JsonPropertyName("codigoActividad")]
    public string? CodigoActividad { get; set; }

    [JsonPropertyName("piePagina")]
    public string? PiePagina { get; set; }

    [JsonPropertyName("usuarioSiat")]
    public string? UsuarioSiat { get; set; }

    [JsonPropertyName("certificateWebhookUrl")]
    public string? CertificateWebhookUrl { get; set; }

    [JsonPropertyName("invoiceEmailEnabled")]
    public bool? InvoiceEmailEnabled { get; set; }

    [JsonPropertyName("createdAt")]
    public DateTime? CreatedAt { get; set; }

    [JsonPropertyName("updatedAt")]
    public DateTime? UpdatedAt { get; set; }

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
