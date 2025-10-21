<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Privilege extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = ['tenant_id', 'submodule_id', 'name', 'slug'];

    public function submodule()
    {
        return $this->belongsTo(Submodule::class);
    }
}
