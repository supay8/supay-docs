using global::System.Text.Json;
using global::System.Text.Json.Serialization;
using SupaySdk.Core;

namespace SupaySdk;

[JsonConverter(typeof(CatalogSyncStateStatus.CatalogSyncStateStatusSerializer))]
[Serializable]
public readonly record struct CatalogSyncStateStatus : IStringEnum
{
    public static readonly CatalogSyncStateStatus Success = new(Values.Success);

    public static readonly CatalogSyncStateStatus Failed = new(Values.Failed);

    public static readonly CatalogSyncStateStatus Empty = new(Values.Empty);

    public CatalogSyncStateStatus(string value)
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
    public static CatalogSyncStateStatus FromCustom(string value)
    {
        return new CatalogSyncStateStatus(value);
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

    public static bool operator ==(CatalogSyncStateStatus value1, string value2) =>
        value1.Value.Equals(value2);

    public static bool operator !=(CatalogSyncStateStatus value1, string value2) =>
        !value1.Value.Equals(value2);

    public static explicit operator string(CatalogSyncStateStatus value) => value.Value;

    public static explicit operator CatalogSyncStateStatus(string value) => new(value);

    internal class CatalogSyncStateStatusSerializer : JsonConverter<CatalogSyncStateStatus>
    {
        public override CatalogSyncStateStatus Read(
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
            return new CatalogSyncStateStatus(stringValue);
        }

        public override void Write(
            Utf8JsonWriter writer,
            CatalogSyncStateStatus value,
            JsonSerializerOptions options
        )
        {
            writer.WriteStringValue(value.Value);
        }

        public override CatalogSyncStateStatus ReadAsPropertyName(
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
            return new CatalogSyncStateStatus(stringValue);
        }

        public override void WriteAsPropertyName(
            Utf8JsonWriter writer,
            CatalogSyncStateStatus value,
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
