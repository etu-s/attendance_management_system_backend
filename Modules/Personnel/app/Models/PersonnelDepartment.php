<?php

namespace Modules\Personnel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\User;

#[Fillable([
    'deptment_code',
    'department_name',
    'is_default',
    'company_id',
    'parent_department_id',
    'department_manager_id',
    'status',
    'created_user_id',
])]
class PersonnelDepartment extends Model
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
            'company_id' => 'integer',
            'parent_department_id' => 'integer',
            'department_manager_id' => 'integer',
            'created_user_id' => 'integer',
        ];
    }

    /**
     * Get the manager of this department.
     */
    public function manager()
    {
        return $this->belongsTo(PersonnelEmployee::class, 'department_manager_id');
    }

    /**
     * Get the parent department.
     */
    public function parent()
    {
        return $this->belongsTo(PersonnelDepartment::class, 'parent_department_id');
    }

    /**
     * Get the child departments.
     */
    public function children()
    {
        return $this->hasMany(PersonnelDepartment::class, 'parent_department_id');
    }

    /**
     * Get the company this department belongs to.
     */
    public function company()
    {
        return $this->belongsTo(PersonnelCompany::class, 'company_id');
    }

    /**
     * Get the user who created this department.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_user_id');
    }
}
