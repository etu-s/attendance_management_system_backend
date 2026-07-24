<?php

namespace Modules\Personnel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\User;

#[Fillable([
    'area_code',
    'area_name',
    'is_default',
    'parent_area_id',
    'company_id',
    'device_count',
    'employee_count',
    'status',
    'created_user_id',
])]
class PersonnelArea extends Model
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
            'device_count' => 'integer',
            'employee_count' => 'integer',
            'parent_area_id' => 'integer',
            'company_id' => 'integer',
            'created_user_id' => 'integer',
        ];
    }

    /**
     * Get the user who created this area.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_user_id');
    }

    /**
     * Get the company this area belongs to.
     */
    public function company()
    {
        return $this->belongsTo(PersonnelCompany::class, 'company_id');
    }

    /**
     * Get the parent area.
     */
    public function parent()
    {
        return $this->belongsTo(PersonnelArea::class, 'parent_area_id');
    }

    /**
     * Get the child areas.
     */
    public function children()
    {
        return $this->hasMany(PersonnelArea::class, 'parent_area_id');
    }
}
