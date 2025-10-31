<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class LogActivity
{
    public static function add($action, $module, $description = null)
    {
        ActivityLog::create([
            'user_id'     => Auth::check() ? Auth::id() : null,
            'action'      => $action,
            'module'      => $module,
            'description' => $description
        ]);
    }
}