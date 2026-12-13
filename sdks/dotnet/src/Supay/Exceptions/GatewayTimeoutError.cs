namespace Supay;

/// <summary>
/// This exception type will be thrown for any non-2XX API responses.
/// </summary>
[Serializable]
public class GatewayTimeoutError(ErrorEnvelope body, Supay.RawResponse? rawResponse = null)
    : SupayClientApiException("GatewayTimeoutError", 504, body, rawResponse: rawResponse)
{
    /// <summary>
    /// The body of the response that triggered the exception.
    /// </summary>
    public new ErrorEnvelope Body => body;
}
