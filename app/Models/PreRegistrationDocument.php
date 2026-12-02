<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreRegistrationDocument extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'pre_registration_id',
        'title',
        'file_path',
    ];

    public function preRegistration()
    {
        return $this->belongsTo(PreRegistration::class);
    }
}
