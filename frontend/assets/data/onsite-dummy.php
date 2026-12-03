
<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Dummy data for S2-16b. Timestamps are generated relative to "now" so the page always looks live.
// Elijah's real endpoint must return the same JSON shape.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function ts(string $when): ?string
{
    return $when === '' ? null : date('c', strtotime($when));
}

$rows = [
    [1, 'LC-322', 'Thandi Mbeki', 'LC Studio', 'present', 'today 08:30', ''],
    [2, 'LC-210', 'Sipho Msinqa', 'LC Studio', 'present', 'today 08:15', ''],
    [3, 'LC-105', 'Zizipho Centi', 'HR', 'present', 'today 08:15', ''],
    [4, 'LC-118', 'Luvo Cala', 'Placements', 'present', 'today 08:15', ''],
    [5, 'LC-125', 'Siphamandla Msindo', 'Placements', 'present', 'yesterday 08:15', ''],
    [6, 'LC-130', 'Siphamandla Msindo', 'LCA', 'absent', '', ''],
    [7, 'LC-145', 'Siphamandla Msindo', 'LCA', 'absent', '', ''],
    [8, 'LC-155', 'Siphamandla Msindo', 'Finance', 'absent', '', ''],
    [9, 'LC-165', 'Aphiwe Ndlovu', 'Finance', 'away', 'today 08:05', ''],
    [10, 'LC-175', 'Kagiso Mokoena', 'HR', 'not_checked_in', '', ''],
];

$staff = [];

foreach ($rows as $r) {
    $staff[] = [
        'id' => $r[0],
        'employee_id' => $r[1],
        'name' => $r[2],
        'department' => $r[3],
        'status' => $r[4],
        'clock_in' => ts($r[5]),
        'clock_out' => ts($r[6])
    ];
}

$activity = [];
foreach ([['Thandi Mbeki', '-2 minutes'], ['Sipho Msinqa', '-15 minutes'], ['Zizipho Centi', '-25 minutes'], ['Zizipho Centi', '-40 minutes'], ['Zizipho Centi', '-55 minutes']] as $a) {
    $activity[] = ['name' => $a[0], 'action' => 'Checked in', 'at' => ts($a[1])];
}

$early = [
    [
        'name' => 'Zusipha Mkatshane',
        'department' => 'LCA',
        'early_days' => 5,
        'total_days' => 5,
        'earliest' => '07:25'
    ],
    [
        'name' => 'Thandi Mbeki',
        'department' => 'LC Studio',
        'early_days' => 4,
        'total_days' => 5,
        'earliest' => '07:30'
    ],
    [
        'name' => 'Sipho Msinqa',
        'department' => 'LC Studio',
        'early_days' => 4,
        'total_days' => 5,
        'earliest' => '07:35'
    ],
    [
        'name' => 'Zizipho Centi',
        'department' => 'HR',
        'early_days' => 3,
        'total_days' => 5,
        'earliest' => '07:40'
    ],
    [
        'name' => 'Luvo Cala',
        'department' => 'Placements',
        'early_days' => 3,
        'total_days' => 5,
        'earliest' => '07:45'
    ]
];
