namespace SupaySdk;

/// <summary>
/// This exception type will be thrown for any non-2XX API responses.
/// </summary>
[Serializable]
public class BadGatewayError(object body, SupaySdk.RawResponse? rawResponse = null)
    : SupayApiException("BadGatewayError", 502, body, rawResponse: rawResponse);
