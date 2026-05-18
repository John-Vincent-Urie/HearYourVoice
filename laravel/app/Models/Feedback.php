<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Feedback extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const CATEGORIES = [
        'Facilities',
        'Services',
        'Resources',
        'Staff',
        'Other',
    ];

    public const STATUSES = [
        'new',
        'in_review',
        'resolved',
        'closed',
    ];

    protected $table = 'feedbacks';

    protected $fillable = [
        'reference_number',
        'name',
        'is_anonymous',
        'category',
        'message',
        'status',
        'admin_response',
        'edit_token',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    protected $hidden = [
        'edit_token',
    ];

    protected static function booted(): void
    {
        static::creating(function (Feedback $feedback): void {
            if (empty($feedback->reference_number)) {
                $feedback->reference_number = static::generateUniqueReference();
            }

            if (empty($feedback->edit_token)) {
                $feedback->edit_token = Str::upper(Str::random(24));
            }
        });
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->is_anonymous || empty($this->name) ? 'Anonymous' : $this->name;
    }

    private static function generateUniqueReference(): string
    {
        do {
            $reference = 'HYF-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (static::withTrashed()->where('reference_number', $reference)->exists());

        return $reference;
    }
}
