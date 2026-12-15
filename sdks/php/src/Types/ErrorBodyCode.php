<?php

namespace Supay\Types;

enum ErrorBodyCode: string
{
    case ValidationError = "VALIDATION_ERROR";
    case NotFound = "NOT_FOUND";
    case Conflict = "CONFLICT";
    case Unauthorized = "UNAUTHORIZED";
    case Forbidden = "FORBIDDEN";
    case SiatRejected = "SIAT_REJECTED";
    case SiatUnavailable = "SIAT_UNAVAILABLE";
    case Internal = "INTERNAL";
    case RateLimited = "RATE_LIMITED";
    case MethodNotAllowed = "METHOD_NOT_ALLOWED";
}
