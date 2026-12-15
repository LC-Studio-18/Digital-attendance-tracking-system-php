<?php

declare(strict_types=1);

/**
 * Returns the configured public origin for canonical URLs.
 */
function seoPublicOrigin(): string
{
    $credentialsPath = dirname(__DIR__, 2) . '/backend/config/credentials.php';
    $credentials = is_file($credentialsPath) ? require $credentialsPath : [];
    $origin = is_array($credentials)
        ? rtrim(trim((string) ($credentials['base_url'] ?? '')), '/')
        : '';

    if (!filter_var($origin, FILTER_VALIDATE_URL)) {
        return '';
    }

    $parts = parse_url($origin);
    if (
        !is_array($parts)
        || !in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true)
        || empty($parts['host'])
        || isset($parts['user'], $parts['pass'], $parts['query'], $parts['fragment'])
    ) {
        return '';
    }

    return $origin;
}

/**
 * Outputs SEO and social metadata for a page.
 */
function renderSeoMetadata(
    string $title,
    string $description,
    string $path,
    string $robots = 'noindex, nofollow',
    string $imagePath = '/frontend/assets/images/LCLogo.svg'
): void {
    $escape = static fn(string $value): string =>
        htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $origin = seoPublicOrigin();
    $canonical = $origin !== '' ? $origin . '/' . ltrim($path, '/') : '';
    $image = $origin !== '' ? $origin . '/' . ltrim($imagePath, '/') : '';

    echo '<meta name="description" content="' . $escape($description) . '">' . PHP_EOL;
    echo '  <link rel="icon" type="image/png" sizes="32x32" href="' . $escape(
        $origin !== '' ? $origin . '/frontend/assets/images/lc-favicon.png' : '/frontend/assets/images/lc-favicon.png'
    ) . '">' . PHP_EOL;
    echo '  <link rel="apple-touch-icon" href="' . $escape(
        $origin !== '' ? $origin . '/frontend/assets/images/lc-attends-icon.png' : '/frontend/assets/images/lc-attends-icon.png'
    ) . '">' . PHP_EOL;
    echo '  <meta name="robots" content="' . $escape($robots) . '">' . PHP_EOL;
    echo '  <meta name="googlebot" content="' . $escape($robots) . '">' . PHP_EOL;
    echo '  <meta name="theme-color" content="#0e181f">' . PHP_EOL;
    echo '  <meta property="og:type" content="website">' . PHP_EOL;
    echo '  <meta property="og:site_name" content="LC Attends">' . PHP_EOL;
    echo '  <meta property="og:title" content="' . $escape($title) . '">' . PHP_EOL;
    echo '  <meta property="og:description" content="' . $escape($description) . '">' . PHP_EOL;
    if ($canonical !== '') {
        echo '  <link rel="canonical" href="' . $escape($canonical) . '">' . PHP_EOL;
        echo '  <meta property="og:url" content="' . $escape($canonical) . '">' . PHP_EOL;
    }
    if ($image !== '') {
        echo '  <meta property="og:image" content="' . $escape($image) . '">' . PHP_EOL;
        echo '  <meta name="twitter:image" content="' . $escape($image) . '">' . PHP_EOL;
    }
    echo '  <meta name="twitter:card" content="summary">' . PHP_EOL;
    echo '  <meta name="twitter:title" content="' . $escape($title) . '">' . PHP_EOL;
    echo '  <meta name="twitter:description" content="' . $escape($description) . '">' . PHP_EOL;
}
