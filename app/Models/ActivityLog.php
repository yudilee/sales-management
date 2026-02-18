<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'user_name', 'action', 'model_type',
        'model_id', 'description', 'old_values', 'new_values',
        'ip_address', 'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log an activity. Called from controllers or observers.
     *
     * @param string      $action      created|updated|deleted|approved|rejected|login|logout
     * @param string|null $description Human-readable summary
     * @param string|null $modelType   e.g. 'Company', 'Visit', 'Transfer'
     * @param mixed       $modelId     The model's primary key
     * @param array|null  $oldValues   Previous values (for updates)
     * @param array|null  $newValues   New values (for creates/updates)
     */
    public static function log(
        string $action,
        ?string $description = null,
        ?string $modelType = null,
        mixed $modelId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
    ): self {
        $user = Auth::user();

        return static::create([
            'user_id'    => $user?->id,
            'user_name'  => $user ? ($user->firstname ?? $user->username) : 'System',
            'action'     => $action,
            'model_type' => $modelType,
            'model_id'   => $modelId,
            'description'=> $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'created_at' => now(),
        ]);
    }
}
