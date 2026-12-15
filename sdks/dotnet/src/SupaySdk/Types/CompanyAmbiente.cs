using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[JsonConverter(typeof(CompanyAmbiente.CompanyAmbienteSerializer))]
[Serializable]
public readonly record struct CompanyAmbiente : IStringEnum
{
    public static readonly CompanyAmbiente Piloto = new(Values.Piloto);

    public static readonly CompanyAmbiente Produccion = new(Values.Produccion);

    public CompanyAmbiente(string value)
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
    public static CompanyAmbiente FromCustom(string value)
    {
        return new CompanyAmbiente(value);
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

    public static bool operator ==(CompanyAmbiente value1, string value2) =>
        value1.Value.Equals(value2);

    public static bool operator !=(CompanyAmbiente value1, string value2) =>
        !value1.Value.Equals(value2);

    public static explicit operator string(CompanyAmbiente value) => value.Value;

    public static explicit operator CompanyAmbiente(string value) => new(value);

    internal class CompanyAmbienteSerializer : JsonConverter<CompanyAmbiente>
    {
        public override CompanyAmbiente Read(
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
            return new CompanyAmbiente(stringValue);
        }

        public override void Write(
            Utf8JsonWriter writer,
            CompanyAmbiente value,
            JsonSerializerOptions options
        )
        {
            writer.WriteStringValue(value.Value);
        }

        public override CompanyAmbiente ReadAsPropertyName(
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
            return new CompanyAmbiente(stringValue);
        }

        public override void WriteAsPropertyName(
            Utf8JsonWriter writer,
            CompanyAmbiente value,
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
        public const string Piloto = "PILOTO";

        public const string Produccion = "PRODUCCION";
    }
}
