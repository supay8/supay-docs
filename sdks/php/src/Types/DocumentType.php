<?php

namespace Supay\Types;

enum DocumentType: string
{
    case Ci = "CI";
    case Cex = "CEX";
    case Pas = "PAS";
    case Nit = "NIT";
    case Od = "OD";
}
