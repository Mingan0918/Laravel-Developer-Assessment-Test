<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 必须引用
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Model
{

    // 定义哪些字段允许被批量写入（对应你数据库的字段）
    protected $fillable = [
        'name', 
        'email', 
        'phone_number', 
        'password',
        'status'
    ];
}