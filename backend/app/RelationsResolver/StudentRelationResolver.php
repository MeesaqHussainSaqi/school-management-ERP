<?php

namespace App\RelationsResolver;

class StudentRelationResolver extends BaseRelationsResolver
{

    public static array $topLevel = [
        'crEnr'  => 'currentEnrollment',
        'prEnr'  => 'previousEnrollments',
        'allEnr' => 'enrollments',
        'gr'     => 'guardians',
        'doc'    => 'documents',
        'usr'    => 'user',
        'att'    => 'attendances',
        'fee'    => 'feeInvoices',
    ];

    public static array $nested = [
        'crEnr' => [
            'cls' => 'schoolClass',
            'sec' => 'section',
            'cmp' => 'campus',
            'yr'  => 'academicYear',
        ],
        'prEnr' => [
            'cls' => 'schoolClass',
            'sec' => 'section',
            'cmp' => 'campus',
            'yr'  => 'academicYear',
        ],
        'gr' => [
            'usr' => 'user',
        ],
        'doc' => [
            'typ' => 'documentType',
        ],
    ];

    // Preset: shorthand key => list of keys it expands to
    public static array $presets = [
        'crEnr.full' => ['crEnr', 'crEnr.cls', 'crEnr.sec', 'crEnr.cmp'],
        'prEnr.full' => ['prEnr', 'prEnr.cls', 'prEnr.sec', 'prEnr.yr', 'prEnr.cmp'],
        'gr.full'    => ['gr', 'gr.usr'],
    ];
}