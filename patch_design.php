<?php
$p = 'frontend/pages/admin/history.php';
$raw = file_get_contents($p);
$crlf = strpos($raw, "\r\n") !== false;
$t = str_replace("\r\n", "\n", $raw);
$find = 'placeholder="Search by Name or Staff ID" aria-label="Search by name or staff ID">';
$n = substr_count($t, $find);
if ($n !== 1) { fwrite(STDERR, "matched $n times (needed 1). Nothing was changed.\n"); exit(1); }
if (strpos($t, 'data-design-placeholder') !== false) { fwrite(STDERR, "Already patched. Nothing was changed.\n"); exit(1); }
$add = <<<'H'
        <select class="box" data-design-placeholder disabled aria-label="Department filter (not available yet)" title="Departments are not available yet"><option>All Departments</option></select>
        <select class="box" data-design-placeholder disabled aria-label="Status filter (not available yet)" title="Not available yet"><option>Status</option></select>
        <label class="box">In <input type="time" disabled aria-label="Clock-in filter (not available yet)"></label>
        <label class="box">Out <input type="time" disabled aria-label="Clock-out filter (not available yet)"></label>
H;
$t = str_replace($find, $find . "\n" . $add, $t);
file_put_contents($p, $crlf ? str_replace("\n", "\r\n", $t) : $t);
echo "Patched.\n";
