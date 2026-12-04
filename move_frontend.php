<?php
chdir(__DIR__);
function fail(string $m): void { fwrite(STDERR, "$m\nNothing was changed.\n"); exit(1); }

// source => target (inside frontend/)
$moves = [
  'assets/css/component.css'          => 'assets/css/components.css',
  'assets/css/attendance-history.css' => 'assets/css/pages/history.css',
  'assets/css/dashboard-admin.css'    => 'assets/css/pages/dashboard.css',
  'assets/css/edit-time-modal.css'    => 'assets/css/pages/edit-time-modal.css',
  'assets/css/export-feedback.css'    => 'assets/css/pages/export-feedback.css',
  'assets/css/login.css'              => 'assets/css/pages/login.css',
  'assets/js/navigation.js'           => 'assets/js/shared/navigation.js',
  'assets/js/validation.js'           => 'assets/js/shared/validation.js',
  'assets/js/attendance-history.js'   => 'assets/js/pages/history.js',
  'assets/js/dashboard-admin.js'      => 'assets/js/pages/dashboard.js',
  'assets/js/edit-time-modal.js'      => 'assets/js/pages/edit-time-modal.js',
  'assets/js/export-csv.js'           => 'assets/js/pages/export-csv.js',
  'assets/js/export-feedback.js'      => 'assets/js/pages/export-feedback.js',
  'assets/js/login.js'                => 'assets/js/pages/login.js',
  'assets/img/lc-attends-icon.png'    => 'assets/images/lc-attends-icon.png',
  'assets/images/DashIcon.svg'        => 'assets/images/dash-icon.svg',
  'assets/images/LCAttends.svg'       => 'assets/images/lc-attends.svg',
  'assets/images/LCLogo.svg'          => 'assets/images/lc-logo.svg',
  'assets/images/LogIcon.svg'         => 'assets/images/log-icon.svg',
  'assets/images/NavIcon.svg'         => 'assets/images/nav-icon.svg',
  'assets/images/StaffIcon.svg'       => 'assets/images/staff-icon.svg',
];
// Files that nothing links to today, so zero references is fine.
$optional = ['assets/css/export-feedback.css'];
// Old image names that must not survive anywhere.
$stems = ['DashIcon', 'LCAttends', 'LCLogo', 'LogIcon', 'NavIcon', 'StaffIcon'];

foreach ($moves as $src => $dst) {
  if (!is_file("frontend/$src")) fail("Missing source: frontend/$src (already moved?)");
  if (file_exists("frontend/$dst")) fail("Target already exists: frontend/$dst");
}

// Collect frontend code files; backend is read-only (checked, never edited).
$collect = function (string $dir): array {
  $out = [];
  $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
  foreach ($it as $f) if (preg_match('/\.(php|js|css)$/', $f->getFilename())) $out[] = str_replace('\\', '/', $f->getPathname());
  return $out;
};
$files = $collect('frontend');
$back  = is_dir('backend') ? $collect('backend') : [];
$text = []; foreach ($files as $f) $text[$f] = file_get_contents($f);

// Preflight: moved code files must not use relative imports.
foreach ($moves as $src => $dst) {
  if (!preg_match('/\.(js|css)$/', $src)) continue;
  $c = $text["frontend/$src"] ?? '';
  if (preg_match('/\bimport\b[^;\n]*\bfrom\s*[\'"]\./', $c) || preg_match('/import\s*\(\s*[\'"]\./', $c) || preg_match('/@import\s+(url\()?[\'"]?(?!https?:)/', $c))
    fail("frontend/$src uses a relative import. Moving it would break that path; send me its import lines.");
}

// Build the reference replacements (path form, or bare file name for the svg renames).
$reps = [];
foreach ($moves as $src => $dst) {
  $bare = str_starts_with($src, 'assets/images/');
  $reps[$src] = $bare ? [basename($src), basename($dst)] : [$src, $dst];
}
foreach ($reps as $src => [$old, $new]) {
  $hits = 0;
  foreach ($text as $f => $c) {
    $n = substr_count($c, $old);
    if ($n) { $text[$f] = str_replace($old, $new, $c); $hits += $n; }
  }
  foreach ($back as $f) if (strpos(file_get_contents($f), $old) !== false) fail("backend file $f mentions $old and the script does not edit backend.");
  if ($hits === 0 && !in_array($src, $optional, true)) fail("No reference to $old was found in frontend/. Send me that file name and I will check.");
  echo str_pad((string)$hits, 3) . " reference(s) updated for $old\n";
}
foreach ($stems as $s) foreach ($text as $f => $c) if (strpos($c, $s) !== false) fail("$f still mentions '$s' in a form the script did not rewrite.");

// Write edited files, then move.
foreach ($text as $f => $c) if ($c !== file_get_contents($f)) file_put_contents($f, $c);
foreach ($moves as $src => $dst) {
  @mkdir(dirname("frontend/$dst"), 0777, true);
  rename("frontend/$src", "frontend/$dst");
}
echo "Done.\n";
