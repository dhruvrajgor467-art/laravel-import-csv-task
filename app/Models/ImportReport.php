<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportReport extends Model
{
    protected $fillable = [
        'file_name',
        'total_rows',
        'imported',
        'duplicates',
        'failed',
        'failed_rows',
    ];

    protected $casts = [
        'failed_rows' => 'array',
        'duplicate_rows' => 'array',
    ];
}
