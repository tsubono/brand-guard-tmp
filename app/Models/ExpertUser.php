<?php

namespace App\Models;

use App\Enums\ChatMessageUserType;
use App\Enums\ExpertInterviewMethod;
use App\Enums\ExpertSpecialtyType;
use App\Enums\ExpertUserLanguage;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ExpertUser extends Authenticatable
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
        'api_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'specialty_type' => ExpertSpecialtyType::class,
            'language' => ExpertUserLanguage::class,
            'interview_method' => ExpertInterviewMethod::class,
        ];
    }

    public function expertUserIdentityFiles(): HasMany
    {
        return $this->hasMany(ExpertUserIdentityFile::class, 'expert_user_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'expert_user_id');
    }

    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'user_id')->where('chat_messages.user_type', ChatMessageUserType::ExpertUsers);
    }
}
