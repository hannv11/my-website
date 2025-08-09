<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'student_name',
        'student_id',
        'instructor',
        'subject',
        'year',
        'description',
        'report_file',
        'source_code_url',
        'presentation_url',
        'thumbnail',
        'status',
    ];
}