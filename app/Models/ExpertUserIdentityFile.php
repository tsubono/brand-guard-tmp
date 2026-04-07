<?php

namespace App\Models;

use App\Enums\UserIdentityFileType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpertUserIdentityFile extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => UserIdentityFileType::class,
        ];
    }

    public function expertUser(): BelongsTo
    {
        return $this->belongsTo(ExpertUser::class, 'expert_user_id');
    }
}
