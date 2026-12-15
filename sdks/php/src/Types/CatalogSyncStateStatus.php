<?php

namespace Supay\Types;

enum CatalogSyncStateStatus: string
{
    case Success = "SUCCESS";
    case Failed = "FAILED";
    case Empty = "EMPTY";
}
