<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
    'titre',
    'fichier',
    'type',
    'date_document',
    'equipement',
    'user_id',
    'category_id'
];
    public function user(){
    return $this->belongsTo(User::class);
}

public function category(){
  return $this->belongsTo(\App\Models\Category::class);
}
}
