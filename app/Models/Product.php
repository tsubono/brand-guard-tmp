<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function trademarkClass(): BelongsTo
    {
        return $this->belongsTo(TrademarkClass::class, 'trademark_class_id');
    }

    public function applications(): BelongsToMany
    {
        return $this->belongsToMany(Application::class, 'application_product', 'product_id', 'application_id');
    }

    /** 一覧表示用ラベル */
    public function getDisplayLabelAttribute(): string
    {
        $className = $this->trademarkClass?->name ?? '';
        $name = $this->name;
        if ($name) {
            return trim($className.' / '.$name);
        }

        return $className ?: (string) $this->id;
    }
}
