<?php

namespace App\Models;

use App\Enums\Notification\NotificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends  Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'customer_id',
        'admin_id',
        'title',
        'avatar',
        'message',
        'short_message',
        'status',
        'read_at',
    ];

    protected $casts = [
        'status' => NotificationStatus::class,
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function markAsRead(): void
    {
        $status = $this->status;

        if ($status === NotificationStatus::NOT_READ) {
            $this->status = NotificationStatus::READ;
            $this->read_at = now();
            $this->save();
        }
    }
}
