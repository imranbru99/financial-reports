<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinReport extends Model
{
    protected $table = 'fin_reports';

    protected $fillable = ['name', 'period', 'headline', 'note'];

    protected $casts = ['headline' => 'decimal:2'];
}
