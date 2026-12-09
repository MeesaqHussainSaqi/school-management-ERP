<?php

namespace App\Models\LOV;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends BaseModel
{
    use HasFactory;

    protected $table = 'lov_countries';

    protected $fillable = [
        'name',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected static $tableColumnList = [
        'id',
        'name',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'status',
        'deleted_at'
    ];

    public static array $filterable = ['status','name'];
}


