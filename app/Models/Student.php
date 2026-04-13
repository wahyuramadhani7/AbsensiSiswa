<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
    'name',
    'nis',
    'kelas',
    'parent_phone',
    'telegram_chat_id',   // ← tambahkan ini
    'card_code'
];
}