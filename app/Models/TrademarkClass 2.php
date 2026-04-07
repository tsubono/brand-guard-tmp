<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrademarkClass extends Model
{
    use SoftDeletes;

    protected $table = 'classes';

    protected $guarded = ['id'];

    public function applications(): BelongsToMany
    {
        return $this->belongsToMany(Application::class, 'application_class', 'class_id', 'application_id');
    }
}
