<?php

namespace App\Models\LOV;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Designation extends BaseModel
{
    use HasFactory;

    protected $table = 'lov_designations';

    protected $fillable = [
        'name',
        'school_id',
        'category',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected static $tableColumnList = [
        'id',
        'name',
        'school_id',
        'category',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'status',
        'deleted_at'
    ];
    public static array $filterable = ['school_id','category','name','status'];
}
