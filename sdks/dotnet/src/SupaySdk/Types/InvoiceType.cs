using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[JsonConverter(typeof(InvoiceType.InvoiceTypeSerializer))]
[Serializable]
public readonly record struct InvoiceType : IStringEnum
{
    public static readonly InvoiceType Sale = new(Values.Sale);

    public static readonly InvoiceType Education = new(Values.Education);

    public static readonly InvoiceType CreditNote = new(Values.CreditNote);

    public static readonly InvoiceType DebitNote = new(Values.DebitNote);

    public InvoiceType(string value)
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
    public static InvoiceType FromCustom(string value)
    {
        return new InvoiceType(value);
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

    public static bool operator ==(InvoiceType value1, string value2) =>
        value1.Value.Equals(value2);

    public static bool operator !=(InvoiceType value1, string value2) =>
        !value1.Value.Equals(value2);

    public static explicit operator string(InvoiceType value) => value.Value;

    public static explicit operator InvoiceType(string value) => new(value);

    internal class InvoiceTypeSerializer : JsonConverter<InvoiceType>
    {
        public override InvoiceType Read(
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
            return new InvoiceType(stringValue);
        }

        public override void Write(
            Utf8JsonWriter writer,
            InvoiceType value,
            JsonSerializerOptions options
        )
        {
            writer.WriteStringValue(value.Value);
        }

        public override InvoiceType ReadAsPropertyName(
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
            return new InvoiceType(stringValue);
        }

        public override void WriteAsPropertyName(
            Utf8JsonWriter writer,
            InvoiceType value,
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
        public const string Sale = "sale";

        public const string Education = "education";

        public const string CreditNote = "credit_note";

        public const string DebitNote = "debit_note";
    }
}
