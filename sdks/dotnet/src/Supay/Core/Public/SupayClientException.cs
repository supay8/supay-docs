namespace Supay;

/// <summary>
/// Base exception class for all exceptions thrown by the SDK.
/// </summary>
public class SupayClientException(string message, Exception? innerException = null)
    : Exception(message, innerException);
