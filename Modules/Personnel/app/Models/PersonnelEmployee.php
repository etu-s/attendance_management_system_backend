<?php

namespace Modules\Personnel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\User;

#[Fillable([
    'emp_code',
    'first_name',
    'last_name',
    'photo',
    'gender',
    'birthday',
    'address',
    'hire_date',
    'emp_type',
    'status',
    'department_id',
    'position_id',
    'company_id',
    'area_id',
    'created_by',
])]
class PersonnelEmployee extends Model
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
            'birthday' => 'date',
            'hire_date' => 'date',
            'status' => 'boolean',
            'department_id' => 'integer',
            'position_id' => 'integer',
            'company_id' => 'integer',
            'area_id' => 'integer',
            'created_by' => 'integer',
        ];
    }

    /**
     * Get the user who created this employee.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the department of this employee.
     */
    public function department()
    {
        return $this->belongsTo(PersonnelDepartment::class, 'department_id');
    }

    /**
     * Get the position of this employee.
     */
    public function position()
    {
        return $this->belongsTo(PersonnelPosition::class, 'position_id');
    }

    /**
     * Get the company this employee belongs to.
     */
    public function company()
    {
        return $this->belongsTo(PersonnelCompany::class, 'company_id');
    }

    /**
     * Get the area this employee is assigned to.
     */
    public function area()
    {
        return $this->belongsTo(PersonnelArea::class, 'area_id');
    }
}
