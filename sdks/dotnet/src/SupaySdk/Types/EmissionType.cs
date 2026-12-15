using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[JsonConverter(typeof(EmissionType.EmissionTypeSerializer))]
[Serializable]
public readonly record struct EmissionType : IStringEnum
{
    public static readonly EmissionType EnLinea = new(Values.EnLinea);

    public static readonly EmissionType Masiva = new(Values.Masiva);

    public static readonly EmissionType Offline = new(Values.Offline);

    public static readonly EmissionType Contingencia = new(Values.Contingencia);

    public EmissionType(string value)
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
    public static EmissionType FromCustom(string value)
    {
        return new EmissionType(value);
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

    public static bool operator ==(EmissionType value1, string value2) =>
        value1.Value.Equals(value2);

    public static bool operator !=(EmissionType value1, string value2) =>
        !value1.Value.Equals(value2);

    public static explicit operator string(EmissionType value) => value.Value;

    public static explicit operator EmissionType(string value) => new(value);

    internal class EmissionTypeSerializer : JsonConverter<EmissionType>
    {
        public override EmissionType Read(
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
            return new EmissionType(stringValue);
        }

        public override void Write(
            Utf8JsonWriter writer,
            EmissionType value,
            JsonSerializerOptions options
        )
        {
            writer.WriteStringValue(value.Value);
        }

        public override EmissionType ReadAsPropertyName(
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
            return new EmissionType(stringValue);
        }

        public override void WriteAsPropertyName(
            Utf8JsonWriter writer,
            EmissionType value,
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
        public const string EnLinea = "EN_LINEA";

        public const string Masiva = "MASIVA";

        public const string Offline = "OFFLINE";

        public const string Contingencia = "CONTINGENCIA";
    }
}
