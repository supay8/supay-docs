<?php

namespace Supay\Types;

enum InvoiceType: string
{
    case Sale = "sale";
    case Education = "education";
    case CreditNote = "credit_note";
    case DebitNote = "debit_note";
}
