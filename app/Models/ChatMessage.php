<?php

namespace App\Models;

use App\Enums\ChatMessageUserType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatMessage extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'user_type' => ChatMessageUserType::class,
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    /** user_type=Users のときのみ有効 */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** user_type=ExpertUsers のときのみ有効 */
    public function expertUser(): BelongsTo
    {
        return $this->belongsTo(ExpertUser::class, 'user_id');
    }

    /** user_type=AdminUsers のときのみ有効 */
    public function adminUser(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'user_id');
    }

    /** 送信者表示名（user_type に応じたモデルから取得） */
    public function getSenderNameAttribute(): string
    {
        return match ($this->user_type) {
            ChatMessageUserType::Users => $this->user?->email ?? 'ユーザー',
            ChatMessageUserType::ExpertUsers => $this->expertUser?->name ?? '弁理士',
            ChatMessageUserType::AdminUsers => 'サポート',
        };
    }

    /** 一般ユーザー（users）の送信か */
    public function isFromUser(int $userId): bool
    {
        return $this->user_type === ChatMessageUserType::Users && (int) $this->user_id === $userId;
    }

    public function chatMessageFiles(): HasMany
    {
        return $this->hasMany(ChatMessageFile::class, 'chat_message_id');
    }
}
