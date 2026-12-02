<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingLog extends Model
{
    protected $table = 'reading_logs';

    protected $fillable = ['book', 'page_now', 'finished', 'note'];

    protected $casts = ['finished' => 'boolean'];
}
