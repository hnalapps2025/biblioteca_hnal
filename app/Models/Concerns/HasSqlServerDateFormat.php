<?php

namespace App\Models\Concerns;

trait HasSqlServerDateFormat
{
    public function getDateFormat(): string
    {
        return 'Y-m-d H:i:s';
    }
}
