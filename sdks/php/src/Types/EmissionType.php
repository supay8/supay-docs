<?php

namespace Supay\Types;

enum EmissionType: string
{
    case EnLinea = "EN_LINEA";
    case Masiva = "MASIVA";
    case Offline = "OFFLINE";
    case Contingencia = "CONTINGENCIA";
}
