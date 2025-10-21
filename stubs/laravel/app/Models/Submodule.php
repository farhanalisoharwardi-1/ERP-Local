<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submodule extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = ['tenant_id', 'module_id', 'name', 'slug'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function privileges()
    {
        return $this->hasMany(Privilege::class);
    }
}
