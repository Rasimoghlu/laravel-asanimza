<?php

namespace Sarkhanrasimoghlu\AsanImza\Enums;

enum CertType: int
{
    case AUTHENTICATION = 0;
    case CITIZEN_SIGNING = 1;
    case BUSINESS_SIGNING = 2;
    case GOVERNMENTAL_SIGNING = 3;
    case YOUTH_PERSONAL = 4;
    case DIGITAL_STAMP = 5;
}
