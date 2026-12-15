<?php

namespace Supay\Types;

enum InvoiceStatus: string
{
    case Pending = "PENDING";
    case Sending = "SENDING";
    case Sent = "SENT";
    case Accepted = "ACCEPTED";
    case Observed = "OBSERVED";
    case Offline = "OFFLINE";
    case Rejected = "REJECTED";
    case Cancelled = "CANCELLED";
}
