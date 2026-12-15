using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[JsonConverter(typeof(SyncOperationResultStatus.SyncOperationResultStatusSerializer))]
[Serializable]
public readonly record struct SyncOperationResultStatus : IStringEnum
{
    public static readonly SyncOperationResultStatus Success = new(Values.Success);

    public static readonly SyncOperationResultStatus Failed = new(Values.Failed);

    public static readonly SyncOperationResultStatus Empty = new(Values.Empty);

    public SyncOperationResultStatus(string value)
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
    public static SyncOperationResultStatus FromCustom(string value)
    {
        return new SyncOperationResultStatus(value);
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

    public static bool operator ==(SyncOperationResultStatus value1, string value2) =>
        value1.Value.Equals(value2);

    public static bool operator !=(SyncOperationResultStatus value1, string value2) =>
        !value1.Value.Equals(value2);

    public static explicit operator string(SyncOperationResultStatus value) => value.Value;

    public static explicit operator SyncOperationResultStatus(string value) => new(value);

    internal class SyncOperationResultStatusSerializer : JsonConverter<SyncOperationResultStatus>
    {
        public override SyncOperationResultStatus Read(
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
            return new SyncOperationResultStatus(stringValue);
        }

        public override void Write(
            Utf8JsonWriter writer,
            SyncOperationResultStatus value,
            JsonSerializerOptions options
        )
        {
            writer.WriteStringValue(value.Value);
        }

        public override SyncOperationResultStatus ReadAsPropertyName(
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
            return new SyncOperationResultStatus(stringValue);
        }

        public override void WriteAsPropertyName(
            Utf8JsonWriter writer,
            SyncOperationResultStatus value,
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
        public const string Success = "SUCCESS";

        public const string Failed = "FAILED";

        public const string Empty = "EMPTY";
    }
}
