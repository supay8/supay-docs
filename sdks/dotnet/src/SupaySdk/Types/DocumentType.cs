using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[JsonConverter(typeof(DocumentType.DocumentTypeSerializer))]
[Serializable]
public readonly record struct DocumentType : IStringEnum
{
    public static readonly DocumentType Ci = new(Values.Ci);

    public static readonly DocumentType Cex = new(Values.Cex);

    public static readonly DocumentType Pas = new(Values.Pas);

    public static readonly DocumentType Nit = new(Values.Nit);

    public static readonly DocumentType Od = new(Values.Od);

    public DocumentType(string value)
    {
        Value = value;
    }

    /// <summary>
    /// The string value of the enum.
    /// </summary>
    public string Value { get; }

    /// <summary>
    /// Create a string enum with the given value.
    /// </summary>
    public static DocumentType FromCustom(string value)
    {
        return new DocumentType(value);
    }

    public bool Equals(string? other)
    {
        return Value.Equals(other);
    }

    /// <summary>
    /// Returns the string value of the enum.
    /// </summary>
    public override string ToString()
    {
        return Value;
    }

    public static bool operator ==(DocumentType value1, string value2) =>
        value1.Value.Equals(value2);

    public static bool operator !=(DocumentType value1, string value2) =>
        !value1.Value.Equals(value2);

    public static explicit operator string(DocumentType value) => value.Value;

    public static explicit operator DocumentType(string value) => new(value);

    internal class DocumentTypeSerializer : JsonConverter<DocumentType>
    {
        public override DocumentType Read(
            ref Utf8JsonReader reader,
            Type typeToConvert,
            JsonSerializerOptions options
        )
        {
            var stringValue =
                reader.GetString()
                ?? throw new global::System.Exception(
                    "The JSON value could not be read as a string."
                );
            return new DocumentType(stringValue);
        }

        public override void Write(
            Utf8JsonWriter writer,
            DocumentType value,
            JsonSerializerOptions options
        )
        {
            writer.WriteStringValue(value.Value);
        }

        public override DocumentType ReadAsPropertyName(
            ref Utf8JsonReader reader,
            Type typeToConvert,
            JsonSerializerOptions options
        )
        {
            var stringValue =
                reader.GetString()
                ?? throw new global::System.Exception(
                    "The JSON property name could not be read as a string."
                );
            return new DocumentType(stringValue);
        }

        public override void WriteAsPropertyName(
            Utf8JsonWriter writer,
            DocumentType value,
            JsonSerializerOptions options
        )
        {
            writer.WritePropertyName(value.Value);
        }
    }

    /// <summary>
    /// Constant strings for enum values
    /// </summary>
    [Serializable]
    public static class Values
    {
        public const string Ci = "CI";

        public const string Cex = "CEX";

        public const string Pas = "PAS";

        public const string Nit = "NIT";

        public const string Od = "OD";
    }
}
