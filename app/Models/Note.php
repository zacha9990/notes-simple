<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Note extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'is_public',
        'public_uuid',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($note) {
            if ($note->is_public && !$note->public_uuid) {
                $note->public_uuid = Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sharedWith()
    {
        return $this->belongsToMany(User::class, 'note_user')
                    ->withPivot('permission','shared_by')
                    ->withTimestamps();
    }

    // helper: share note with a user
    public function shareWith(User $user, string $permission = 'view', ?int $sharedBy = null)
    {
        $this->sharedWith()->syncWithoutDetaching([
            $user->id => [
                'permission' => $permission,
                'shared_by' => $sharedBy ?? auth()->id()
            ]
        ]);
        return $this;
    }

    public function revokeShare(User $user)
    {
        $this->sharedWith()->detach($user->id);
        return $this;
    }

    public function permissionFor(User $user)
    {
        $rel = $this->sharedWith()->where('users.id', $user->id)->first();
        return $rel ? $rel->pivot->permission : null;
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

}
