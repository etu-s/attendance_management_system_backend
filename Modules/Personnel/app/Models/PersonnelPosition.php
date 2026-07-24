<?php

namespace Modules\Personnel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\User;

#[Fillable([
    'position_code',
    'position_name',
    'is_default',
    'parent_position_id',
    'company_id',
    'status',
    'created_user_id',
])]
class PersonnelPosition extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'status' => 'boolean',
            'parent_position_id' => 'integer',
            'company_id' => 'integer',
            'created_user_id' => 'integer',
        ];
    }

    /**
     * Get the parent position.
     */
    public function parent()
    {
        return $this->belongsTo(PersonnelPosition::class, 'parent_position_id');
    }

    /**
     * Get the child positions.
     */
    public function children()
    {
        return $this->hasMany(PersonnelPosition::class, 'parent_position_id');
    }

    /**
     * Get the company this position belongs to.
     */
    public function company()
    {
        return $this->belongsTo(PersonnelCompany::class, 'company_id');
    }

    /**
     * Get the user who created this position.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_user_id');
    }
}
