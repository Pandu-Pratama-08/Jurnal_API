<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;  

class Catatans extends Model
{
    //
    use HasFactory;
    protected $table = 'catatans';
    protected $fillable = [
        'student_id',
        'kategori',
        'catatan',
        'status',
        'dilaporkan_oleh'
    ];

    public function student()
    {
        return $this->belongsTo(Students::class, 'student_id');
    }

}
