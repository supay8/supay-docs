using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[JsonConverter(typeof(BatchResultStatus.BatchResultStatusSerializer))]
[Serializable]
public readonly record struct BatchResultStatus : IStringEnum
{
    public static readonly BatchResultStatus Sent = new(Values.Sent);

    public static readonly BatchResultStatus Accepted = new(Values.Accepted);

    public static readonly BatchResultStatus Rejected = new(Values.Rejected);

    public static readonly BatchResultStatus PendingValidation = new(Values.PendingValidation);

    public BatchResultStatus(string value)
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
    public static BatchResultStatus FromCustom(string value)
    {
        return new BatchResultStatus(value);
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

    public static bool operator ==(BatchResultStatus value1, string value2) =>
        value1.Value.Equals(value2);

    public static bool operator !=(BatchResultStatus value1, string value2) =>
        !value1.Value.Equals(value2);

    public static explicit operator string(BatchResultStatus value) => value.Value;

    public static explicit operator BatchResultStatus(string value) => new(value);

    internal class BatchResultStatusSerializer : JsonConverter<BatchResultStatus>
    {
        public override BatchResultStatus Read(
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
            return new BatchResultStatus(stringValue);
        }

        public override void Write(
            Utf8JsonWriter writer,
            BatchResultStatus value,
            JsonSerializerOptions options
        )
        {
            writer.WriteStringValue(value.Value);
        }

        public override BatchResultStatus ReadAsPropertyName(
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
            return new BatchResultStatus(stringValue);
        }

        public override void WriteAsPropertyName(
            Utf8JsonWriter writer,
            BatchResultStatus value,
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
        public const string Sent = "SENT";

        public const string Accepted = "ACCEPTED";

        public const string Rejected = "REJECTED";

        public const string PendingValidation = "PENDING_VALIDATION";
    }
}
