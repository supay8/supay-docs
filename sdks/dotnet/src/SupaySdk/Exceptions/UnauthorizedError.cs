namespace SupaySdk;

/// <summary>
/// This exception type will be thrown for any non-2XX API responses.
/// </summary>
[Serializable]
public class UnauthorizedError(ErrorEnvelope body, SupaySdk.RawResponse? rawResponse = null)
    : SupayApiException("UnauthorizedError", 401, body, rawResponse: rawResponse)
{
    /// <summary>
    /// The body of the response that triggered the exception.
    /// </summary>
    public new ErrorEnvelope Body => body;
}
