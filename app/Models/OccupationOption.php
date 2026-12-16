<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OccupationOption extends Model
{
    protected $table = 'occupation_options';

    protected $primaryKey = 'occupation_option_id';

    protected $fillable = ['slug', 'label', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function profiles(): HasMany
    {
        return $this->hasMany(UserProfile::class, 'occupation', 'slug');
    }
}
