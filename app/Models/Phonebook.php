<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Phonebook extends Model
{
    //
    use HasFactory, SoftDeletes;

    // protected $connection= 'mysql';
    protected $primaryKey = 'id';
    protected $table = 'phone_directory';

    protected $fillable = [
        'name',
        'old_email',
        'email',
        'position',
        'group',
        'mobile_number',
        'contact_number',
        'department',
        'designation',
    ];
}
