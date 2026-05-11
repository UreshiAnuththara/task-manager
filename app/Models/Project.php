<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // Project.php
protected $fillable = ['name', 'description'];

public function tasks() {
    return $this->hasMany(Task::class);
}
}
