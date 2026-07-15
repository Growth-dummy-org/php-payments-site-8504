<?php

namespace App;

/** Extra service layer (build variant 3). */
class PaymentsService
{
    public function normalize(string $name): string
    {
        return trim($name);
    }
}
