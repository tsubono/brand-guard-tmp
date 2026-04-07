<?php

namespace App\Models;

use App\Enums\TrademarkClassType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrademarkClass extends Model
{
    use SoftDeletes;

    protected $table = 'trademark_classes';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => TrademarkClassType::class,
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'trademark_class_id');
    }
}
