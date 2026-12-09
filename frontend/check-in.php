<?php

/**
 * QR check-in landing screen.
 *
 * Ticket: S2-11A
 * Team: frontend6
 * Feature branch: s2-11a-frontend6-feature/qr-check-in
 * Tasks: 1 (screen and scanner), 2 (API hook), 3 (success confirmation)
 * Route: /check-in.php (served from the frontend/ web root).
 *
 * This is primarily a presentational page: it renders the scanner UI and
 * exposes `data-checkin-*` hooks. qr-scanner.js owns the camera, and
 * check-in.js wires the UI to it. No credentials or database access belong in
 * this file, and all dynamic values are escaped before being printed into HTML.
 *
 * Integrations:
 *  - Team 1 shared layout (header/navigation/footer) when those partials exist,
 *  - S2-13A StatusStates for loading/error/retry cards when the script exists,
 *  - S2-12B live attendance status through /api/clock-status,
 *  - S2-11B QR clock-in endpoint through /api/qr-clock-in.
 *
 * Naming: every CSS class and HTML ID below uses the unique `qr-checkin-`
 * prefix so it cannot collide with styles or IDs from other contributors.
 */

declare(strict_types=1);

// Shared application constants (APP_NAME, BASE_URL), not database configuration.
require_once __DIR__ . '/../backend/config/config.php';

// Team 1 session contract. Guarded so this page still renders in an isolated
// frontend-only checkout where the backend partials have not been merged yet.
$sessionFile = __DIR__ . '/../backend/includes/session.php';
if (is_file($sessionFile)) {
    require_once $sessionFile;
    if (function_exists('startSession')) {
        startSession();
    } elseif (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../backend/includes/functions.php';
    $csrfToken = generateCsrfToken();
} elseif (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// $e escapes any value before it is placed in HTML attributes or text.
$e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Asset links respect BASE_URL so the page also works in a subfolder deployment.
$assetBase = rtrim(BASE_URL, '/');

$role = isset($_SESSION['role']) && is_string($_SESSION['role']) ? $_SESSION['role'] : '';
$name = isset($_SESSION['name']) && is_string($_SESSION['name']) ? trim($_SESSION['name']) : '';

// Render navigation only for roles supported by the shared layout.
$navigationRole = in_array($role, ['admin', 'manager', 'staff'], true)
    ? $role
    : '';

$initials = '';
if ($name !== '') {
    $parts = preg_split('/\s+/', $name) ?: [];
    $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
}

$navigationConfig = [
    'role' => $navigationRole,
    'active' => 'checkin',
    'profile' => [
        'initials' => $initials,
        'name' => $name,
        'organisation' => 'Life Choices Lansdowne',
        'status' => 'Live',
    ],
];

$hasSharedLayout = is_file(__DIR__ . '/includes/header.php')
    && is_file(__DIR__ . '/includes/navigation.php')
    && is_file(__DIR__ . '/includes/footer.php');
$hasNavigationScript = is_file(__DIR__ . '/assets/js/pages/navigation.js');
$hasNavigationStyles = is_file(__DIR__ . '/assets/css/navigation.css');
$hasStatusStatesScript = is_file(__DIR__ . '/assets/js/status-states.js');
$hasStatusStatesStyles = is_file(__DIR__ . '/assets/css/status-states.css');

$checkInEndpoint = $assetBase . '/clock-in-submit.php';
$statusEndpoint = $assetBase . '/clock-in-status.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f172a">
    <meta name="csrf-token" content="<?= $e($csrfToken) ?>">
    <title><?= $e(APP_NAME . ' | QR check-in') ?></title>

    <!-- Shared layout styles first, then the check-in page styles so the
         scoped .qr-checkin-page rules always win. -->
    <link rel="stylesheet" href="<?= $e($assetBase . '/assets/css/variables.css') ?>">
    <link rel="stylesheet" href="<?= $e($assetBase . '/assets/css/base.css') ?>">
    <link rel="stylesheet" href="<?= $e($assetBase . '/assets/css/layout.css') ?>">
    <link rel="stylesheet" href="<?= $e($assetBase . '/assets/css/component.css') ?>">
    <?php if ($hasNavigationStyles): ?>
    <link rel="stylesheet" href="<?= $e($assetBase . '/assets/css/navigation.css') ?>">
    <?php endif; ?>
    <?php if ($hasStatusStatesStyles): ?>
    <link rel="stylesheet" href="<?= $e($assetBase . '/assets/css/status-states.css') ?>">
    <?php endif; ?>
    <!-- Styles are scoped to .qr-checkin-page; see check-in.css for section notes. -->
    <link rel="stylesheet" href="<?= $e($assetBase . '/assets/css/check-in.css') ?>">
</head>
<body class="qr-checkin-page">
    <?php if ($hasSharedLayout): ?>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <?php require __DIR__ . '/includes/navigation.php'; ?>
    <div class="page-content">
    <?php endif; ?>

    <!-- .qr-checkin-shell centres the card and caps its width on large screens. -->
    <main class="qr-checkin-shell">
        <!-- Live attendance status (S2-12B), refreshed after a check-in. The
             shared StatusStates component renders loading/error/retry here. -->
        <section class="qr-checkin-live-status" aria-labelledby="qr-checkin-live-status-heading">
            <h2 class="qr-checkin-live-status__title" id="qr-checkin-live-status-heading">Your attendance status</h2>
            <div
                class="qr-checkin-live-status__body"
                data-checkin-live-status
                data-status-endpoint="<?= $e($statusEndpoint) ?>"
                role="status"
                aria-live="polite">
                <p class="qr-checkin-live-status__hint">Checking your current status…</p>
            </div>
        </section>

        <!-- Intro explains both check-in methods before the user touches anything. -->
        <header class="qr-checkin-header">
            <span class="qr-checkin-header__eyebrow"><?= $e(APP_NAME) ?></span>
            <h1 class="qr-checkin-header__title">Check in with your QR code</h1>
            <p class="qr-checkin-header__subtitle">Scan the QR code on your staff badge, or paste its token manually.</p>
        </header>

        <!-- Scanner card groups the live status, camera viewport and controls. -->
        <section class="qr-checkin-card" aria-labelledby="qr-checkin-scanner-heading">
            <h2 class="qr-checkin-card__title" id="qr-checkin-scanner-heading">Camera scanner</h2>

            <!-- role="status"/aria-live announce scanner updates to screen readers. -->
            <p class="qr-checkin-status" data-checkin-status data-state="idle" role="status" aria-live="polite">
                Ready to scan. Start the camera when you are ready.
            </p>

            <!-- The video receives the camera stream from qr-scanner.js. The four
                 corner spans are a decorative aiming guide, hidden from assistive
                 tech; the placeholder is removed once the camera is running. -->
            <div class="qr-checkin-scanner-frame">
                <video class="qr-checkin-scanner-frame__video" data-checkin-video playsinline muted autoplay aria-label="Camera preview for QR code scanning"></video>
                <div class="qr-checkin-scanner-frame__overlay" aria-hidden="true">
                    <span class="qr-checkin-scanner-frame__corner qr-checkin-scanner-frame__corner--top-left"></span>
                    <span class="qr-checkin-scanner-frame__corner qr-checkin-scanner-frame__corner--top-right"></span>
                    <span class="qr-checkin-scanner-frame__corner qr-checkin-scanner-frame__corner--bottom-left"></span>
                    <span class="qr-checkin-scanner-frame__corner qr-checkin-scanner-frame__corner--bottom-right"></span>
                </div>
                <p class="qr-checkin-scanner-frame__placeholder" data-checkin-placeholder>Camera preview will appear here</p>
            </div>

            <!-- check-in.js shows/hides these as the scanner changes state. -->
            <div class="qr-checkin-actions">
                <button class="qr-checkin-button qr-checkin-button--primary" type="button" data-checkin-camera>Start camera</button>
                <button class="qr-checkin-button qr-checkin-button--secondary" type="button" data-checkin-stop hidden>Stop camera</button>
                <button class="qr-checkin-button qr-checkin-button--link" type="button" data-checkin-manual>Enter code manually</button>
            </div>

            <!-- Manual entry fallback: revealed on camera errors, on request, or
                 after a scan so the user can confirm the captured code. -->
            <section class="qr-checkin-manual-entry" data-checkin-fallback hidden aria-labelledby="qr-checkin-manual-heading">
                <h3 class="qr-checkin-manual-entry__title" id="qr-checkin-manual-heading">Enter your code</h3>
                <p class="qr-checkin-manual-entry__hint" data-checkin-fallback-message></p>

                <!-- check-in.js POSTs { qrToken, request_token } to this route. -->
                <!-- novalidate: JavaScript validates the token and shows an inline message instead. -->
                <form
                    class="qr-checkin-form"
                    data-checkin-form
                    data-checkin-endpoint="<?= $e($checkInEndpoint) ?>"
                    novalidate>
                    <label class="qr-checkin-form__label" for="qr-checkin-code">QR token</label>
                    <input
                        class="qr-checkin-form__input"
                        id="qr-checkin-code"
                        name="qrToken"
                        data-checkin-code
                        type="text"
                        inputmode="text"
                        autocomplete="off"
                        spellcheck="false"
                        placeholder="Scan the QR code or paste its token"
                        required
                    >
                    <button class="qr-checkin-button qr-checkin-button--primary" type="submit" data-checkin-submit>Confirm check-in</button>
                </form>

                <!-- S2-13A shared loading / error / retry card renders here. -->
                <div class="qr-checkin-feedback" data-checkin-feedback hidden></div>

                <!-- Feedback is written with textContent by JavaScript, so a
                     scanned code is never injected as HTML. -->
                <p class="qr-checkin-result" data-checkin-result data-state="idle" role="status" aria-live="polite" hidden></p>

                <!-- Confirmed check-ins get a stronger, structured confirmation
                     than a text-only status line: the title comes from the API
                     when supplied, and the server timestamp is shown separately. -->
                <section class="qr-checkin-confirmation" data-checkin-confirmation data-state="success" role="status" aria-live="polite" aria-atomic="true" hidden>
                    <span class="qr-checkin-confirmation__icon" aria-hidden="true">
                        <svg viewBox="0 0 20 20" width="20" height="20" focusable="false">
                            <path d="M4.5 10.5l3.4 3.4 7.6-8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <div class="qr-checkin-confirmation__body">
                        <h3 class="qr-checkin-confirmation__title" data-checkin-confirmation-title>You're clocked in</h3>
                        <p class="qr-checkin-confirmation__detail" data-checkin-confirmation-detail hidden></p>
                    </div>
                </section>
            </section>
        </section>

        <!-- Reminder that a camera is optional, not a blocker for check-in. -->
        <footer class="qr-checkin-footer">
            <p>Cannot use the camera? Manual entry works on any device.</p>
        </footer>
    </main>

    <?php if ($hasSharedLayout): ?>
    </div>
    <?php require __DIR__ . '/includes/footer.php'; ?>
    <?php endif; ?>

    <!-- Load order matters: StatusStates must exist before check-in.js reads it,
         and the scanner component must be defined before the page controller. -->
    <?php if ($hasStatusStatesScript): ?>
    <script src="<?= $e($assetBase . '/assets/js/status-states.js') ?>"></script>
    <?php endif; ?>
    <script src="<?= $e($assetBase . '/assets/js/qr-scanner.js') ?>"></script>
    <script src="<?= $e($assetBase . '/assets/js/geolocation.js') ?>"></script>
    <script src="<?= $e($assetBase . '/assets/js/check-in.js') ?>"></script>
    <?php if ($hasNavigationScript): ?>
    <script src="<?= $e($assetBase . '/assets/js/pages/navigation.js') ?>"></script>
    <?php endif; ?>
</body>
</html>
