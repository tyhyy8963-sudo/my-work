<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'student_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'student_name',
        'teacher_id',
    ];

    public function data()
    {
        return $this->hasOne(StudentData::class, 'student_id', 'student_id');
    }
}
