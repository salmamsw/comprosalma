<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'faqs'; // Nama tabel
    protected $fillable = ['question', 'answer']; // Kolom yang bisa diisi
    public $timestamps = true; // Gunakan created_at & updated_at
}