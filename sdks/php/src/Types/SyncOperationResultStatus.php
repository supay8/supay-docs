<?php

namespace Supay\Types;

enum SyncOperationResultStatus: string
{
    case Success = "SUCCESS";
    case Failed = "FAILED";
    case Empty = "EMPTY";
}
