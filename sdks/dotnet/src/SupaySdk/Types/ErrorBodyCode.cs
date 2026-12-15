using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[JsonConverter(typeof(ErrorBodyCode.ErrorBodyCodeSerializer))]
[Serializable]
public readonly record struct ErrorBodyCode : IStringEnum
{
    public static readonly ErrorBodyCode ValidationError = new(Values.ValidationError);

    public static readonly ErrorBodyCode NotFound = new(Values.NotFound);

    public static readonly ErrorBodyCode Conflict = new(Values.Conflict);

    public static readonly ErrorBodyCode Unauthorized = new(Values.Unauthorized);

    public static readonly ErrorBodyCode Forbidden = new(Values.Forbidden);

    public static readonly ErrorBodyCode SiatRejected = new(Values.SiatRejected);

    public static readonly ErrorBodyCode SiatUnavailable = new(Values.SiatUnavailable);

    public static readonly ErrorBodyCode Internal = new(Values.Internal);

    public static readonly ErrorBodyCode RateLimited = new(Values.RateLimited);

    public static readonly ErrorBodyCode MethodNotAllowed = new(Values.MethodNotAllowed);

    public ErrorBodyCode(string value)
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
    public static ErrorBodyCode FromCustom(string value)
    {
        return new ErrorBodyCode(value);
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

    public static bool operator ==(ErrorBodyCode value1, string value2) =>
        value1.Value.Equals(value2);

    public static bool operator !=(ErrorBodyCode value1, string value2) =>
        !value1.Value.Equals(value2);

    public static explicit operator string(ErrorBodyCode value) => value.Value;

    public static explicit operator ErrorBodyCode(string value) => new(value);

    internal class ErrorBodyCodeSerializer : JsonConverter<ErrorBodyCode>
    {
        public override ErrorBodyCode Read(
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
            return new ErrorBodyCode(stringValue);
        }

        public override void Write(
            Utf8JsonWriter writer,
            ErrorBodyCode value,
            JsonSerializerOptions options
        )
        {
            writer.WriteStringValue(value.Value);
        }

        public override ErrorBodyCode ReadAsPropertyName(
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
            return new ErrorBodyCode(stringValue);
        }

        public override void WriteAsPropertyName(
            Utf8JsonWriter writer,
            ErrorBodyCode value,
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
        public const string ValidationError = "VALIDATION_ERROR";

        public const string NotFound = "NOT_FOUND";

        public const string Conflict = "CONFLICT";

        public const string Unauthorized = "UNAUTHORIZED";

        public const string Forbidden = "FORBIDDEN";

        public const string SiatRejected = "SIAT_REJECTED";

        public const string SiatUnavailable = "SIAT_UNAVAILABLE";

        public const string Internal = "INTERNAL";

        public const string RateLimited = "RATE_LIMITED";

        public const string MethodNotAllowed = "METHOD_NOT_ALLOWED";
    }
}
