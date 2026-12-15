<?php

namespace Supay\Types;

enum BatchResultStatus: string
{
    case Sent = "SENT";
    case Accepted = "ACCEPTED";
    case Rejected = "REJECTED";
    case PendingValidation = "PENDING_VALIDATION";
}
