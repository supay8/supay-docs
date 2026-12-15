<?php

namespace Supay;

enum Environments: string
{
    case Production = "https://api.supay.dev";
    case Local = "http://localhost:8081";
}
