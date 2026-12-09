<?php
/**
 * Reusable IN/OUT badge markup (S2-12A).
 * Usage:  <?php render_status_badge(); ?>
 *         <?php render_status_badge(['show_detail' => true]); ?>   // adds "You are currently Clocked In / Since 08:30"
 *         <?php render_status_badge(['endpoint' => '/some/url', 'class' => 'my-extra-class']); ?>
 * Requires on the page: assets/css/status-badge.css, assets/css/component.css,
 * assets/js/status-api.js, assets/js/status-states.js and assets/js/status-badge.js (defer).
 */
function render_status_badge(array $opts = []): void
{
    $configFile = __DIR__ . '/../config.php';
    $config     = is_file($configFile) ? require $configFile : [];
    $endpoint   = $opts['endpoint'] ?? ($config['status_endpoint'] ?? '');
    $showDetail = !empty($opts['show_detail']);
    $card        = !empty($opts['card']);
    $classes    = 'status-badge-wrap'
                . ($showDetail ? ' status-badge-wrap--detail' : '')
                . ($card ? ' status-badge-wrap--card' : '')
                . (isset($opts['class']) ? ' ' . $opts['class'] : '');
    $e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    ?>
    <div class="<?= $e($classes) ?>">
        <?php if ($card): ?>
        <div class="pf-status-card pf-status-card--loading" data-status-badge data-card="true" data-state="loading" data-endpoint="<?= $e($endpoint) ?>">
            <div class="pf-status-card__icon status-badge__icon" aria-hidden="true"></div>
            <div class="pf-status-card__main">
                <span class="pf-status-card__label">Current Status</span>
                <span class="pf-status-card__value status-badge__label">Checking...</span>
                <span class="pf-status-card__pill">
                    <span class="pf-status-card__dot"></span>
                    <span data-status-copy>Checking status</span>
                </span>
            </div>
            <div class="pf-status-card__time">
                <span class="pf-status-card__label" data-status-time-label>Latest Activity</span>
                <span class="pf-status-card__value pf-status-card__value--time" data-status-time>--:--</span>
                <span class="pf-status-card__date" data-status-date hidden></span>
            </div>
            <span class="status-badge__sr">Attendance status: </span>
        </div>
        <?php else: ?>
        <span class="status-badge" data-status-badge data-state="loading" data-endpoint="<?= $e($endpoint) ?>">
            <span class="status-badge__icon" aria-hidden="true"></span>
            <span class="status-badge__sr">Attendance status: </span>
            <span class="status-badge__label">Checking...</span>
        </span>
        <?php endif; ?>
        <?php if ($showDetail): ?>
        <span class="status-badge__detail" hidden>
            <span class="status-badge__detail-text"></span>
            <span class="status-badge__since" hidden></span>
        </span>
        <?php endif; ?>
        <div class="status-badge__feedback"></div>
        <span class="status-badge__live" role="status" aria-live="polite" aria-atomic="true"></span>
    </div>
    <?php
}
