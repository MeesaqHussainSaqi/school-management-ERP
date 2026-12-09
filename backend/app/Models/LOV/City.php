<?php

namespace App\Models\LOV;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class City extends BaseModel
{
    use HasFactory;

    protected $table = 'lov_cities';

    protected $fillable = [
        'name',
        'country_id',
        'province_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected static $tableColumnList = [
        'id',
        'name',
        'country_id',
        'province_id',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'status',
        'deleted_at'
    ];

    public static array $filterable = ['status','country_id','province_id','name'];
}
