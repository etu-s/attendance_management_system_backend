<?php

namespace Modules\Personnel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\User;

#[Fillable([
    'company_code',
    'company_name',
    'is_default',
    'address',
    'email',
    'fax',
    'logo',
    'phone',
    'website',
    'status',
    'create_user_id',
])]
class PersonnelCompany extends Model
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
            'create_user_id' => 'integer',
        ];
    }

    /**
     * Get the user who created this company.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'create_user_id');
    }
}
