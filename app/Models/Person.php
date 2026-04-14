<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;
    
    protected $table = 'persons';
    
    protected $fillable = [
        'full_name',
        'id_number',
        'date_of_birth',
        'nationality',
        'permanent_address',
        'contact_address',
        'phone',
        'email',
        'notes',
    ];
    
    protected $casts = [
        'date_of_birth' => 'date',
    ];
    
    // Relations
    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_persons', 'person_id', 'company_info_id')
            ->withPivot('role', 'share_percentage', 'share_value', 'share_type', 'start_date', 'end_date', 'source_pdf_file_id')
            ->withTimestamps();
    }
}

