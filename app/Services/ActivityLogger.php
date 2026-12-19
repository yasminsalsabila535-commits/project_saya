<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogger
{
    public static function log(
        string $action,
        string $description,
        ?User $user = null,
        ?Request $request = null,
        ?string $targetType = null,
        ?int $targetId = null
    ): void {
        $req = $request ?? request();
        $actor = $user ?? $req?->user();

        DB::table('activity_logs')->insert([
            'user_id'     => $actor?->id,
            'role'        => $actor?->role ?? 'guest',
            'action'      => $action,
            'description' => $description,
            'ip_address'  => $req?->ip(),
            'user_agent'  => $req?->userAgent(),
            'target_type' => $targetType,
            'target_id'   => $targetId,
            'created_at'  => now(),
        ]);
    }
}