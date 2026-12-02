<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NanakshahiDay extends Model
{
    protected $table = 'nanakshahi_days';

    protected $fillable = ['day_label', 'civil_on', 'nanakshahi_month', 'gurpurab', 'announced', 'sangat', 'note'];

    protected $casts = ['civil_on' => 'date', 'announced' => 'boolean'];
}
