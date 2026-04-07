<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'is_color_specific' => 'boolean',
            'is_word_exists' => 'boolean',
            'earlier_application_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function expertUser(): BelongsTo
    {
        return $this->belongsTo(ExpertUser::class, 'expert_user_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'application_product', 'application_id', 'product_id');
    }

    public function applicationFiles(): HasMany
    {
        return $this->hasMany(ApplicationFile::class, 'application_id');
    }

    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'application_id');
    }

    /**
     * 申込時の商標種別（DBの types が空の旧データは image_path / word_text で推定）
     *
     * @return 'text'|'logo'|null
     */
    public function trademarkKind(): ?string
    {
        $t = $this->types;
        if ($t === 'text' || $t === 'logo') {
            return $t;
        }
        if (filled($this->image_path)) {
            return 'logo';
        }
        if (filled($this->word_text)) {
            return 'text';
        }

        return null;
    }

    public function trademarkKindLabel(): string
    {
        return match ($this->trademarkKind()) {
            'text' => '文字商標',
            'logo' => 'ロゴ商標',
            default => '未設定',
        };
    }

    public function isTextTrademark(): bool
    {
        return $this->trademarkKind() === 'text';
    }

    public function isLogoTrademark(): bool
    {
        return $this->trademarkKind() === 'logo';
    }
}
