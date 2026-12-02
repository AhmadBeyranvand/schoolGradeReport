<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreRegistration extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'father_name',
        'national_id',
        'father_phone',
        'mother_phone',
        'address',
        'grade_level',
        'field_of_study',
        'status',
        'rejection_reason',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    public function documents()
    {
        return $this->hasMany(PreRegistrationDocument::class);
    }

    public function fullName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public static function gradeLevels(): array
    {
        return [
            '7' => 'هفتم',
            '10' => 'دهم',
        ];
    }

    public static function fieldsOfStudy(): array
    {
        return [
            'math_physics' => 'ریاضی-فیزیک',
            'experimental_sciences' => 'تجربیات',
            'humanities' => 'انسانی',
        ];
    }

    public static function statuses(): array
    {
        return [
            'pending' => 'در انتظار بررسی',
            'approved' => 'تایید شده',
            'rejected' => 'رد شده',
        ];
    }
}
