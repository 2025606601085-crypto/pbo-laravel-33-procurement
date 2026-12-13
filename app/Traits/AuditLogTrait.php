<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait AuditLogTrait
{
    public function recordActivity(string $action, array $context = []): void
    {
        Log::info("[E-PROCUREMENT AUDIT] {$action}", $context);
    }
}