namespace Supay;

/// <summary>
/// This exception type will be thrown for any non-2XX API responses.
/// </summary>
[Serializable]
public class BadGatewayError(object body, Supay.RawResponse? rawResponse = null)
    : SupayClientApiException("BadGatewayError", 502, body, rawResponse: rawResponse);
