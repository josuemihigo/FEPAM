<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orphelin extends Model
{
    use HasFactory;
    protected $fillable = ['nom','provenance','date_entree','age','ecole','description','image'];
}
