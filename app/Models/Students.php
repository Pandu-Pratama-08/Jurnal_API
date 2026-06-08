<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'nama',
        'nis',
        'rombel',
        'rayon',
        'portfolio',
        'certificate',
        'image',
    ];

    public function catatans()
    {
        return $this->hasMany(Catatans::class, 'student_id');
    }

}
