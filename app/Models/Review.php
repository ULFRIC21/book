<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    public const STATUS_APPROVED = 'approved';

    public const STATUS_PENDING = 'pending';

    public const STATUS_HIDDEN = 'hidden';

    protected $fillable = [
        'book_id',
        'user_id',
        'rating',
        'title',
        'body',
        'status',
    ];

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeVisibleForSite($query, ?\App\Models\User $user = null)
    {
        return $query->where(function ($q) use ($user) {
            $q->where('status', self::STATUS_APPROVED);
            if ($user) {
                $q->orWhere(function ($q2) use ($user) {
                    $q2->where('user_id', $user->id)
                        ->whereIn('status', [self::STATUS_APPROVED, self::STATUS_PENDING]);
                });
            }
        });
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

