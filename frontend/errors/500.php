<?php

declare(strict_types=1);

http_response_code(500);
header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$pageTitle = 'Something Went Wrong';
$heading = 'Something went wrong. Please try again.';
$message = 'We ran into an unexpected problem and could not complete your request safely. Your data has not been exposed or duplicated.';
$homeHref = '../../frontend/index.php';
$homeLabel = 'Back to Home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0E181F;
            --surface-card: #FFFFFF;
            --text-primary: #0E181F;
            --text-secondary: #2F6B75;
            --accent-lime: #B2ED1D;
            --border-teal: #2F6B75;
            --error-red: #D93025;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
        }
        .error-card {
            width: 100%;
            max-width: 480px;
            background: var(--surface-card);
            border: 1px solid var(--border-teal);
            border-radius: 8px;
            padding: 32px 28px;
            text-align: center;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
        }
        .error-code {
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--error-red);
            margin-bottom: 12px;
        }
        h1 {
            margin: 0 0 12px;
            font-size: 28px;
            font-weight: 700;
            line-height: 1.25;
            color: var(--text-primary);
        }
        p {
            margin: 0 0 24px;
            color: var(--text-secondary);
            line-height: 1.6;
            font-size: 14px;
            font-weight: 400;
        }
        .btn-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 12px 24px;
            border-radius: 7px;
            border: none;
            background: var(--accent-lime);
            color: var(--text-primary);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: filter 0.15s ease;
        }
        .btn-home:hover,
        .btn-home:focus-visible {
            filter: brightness(0.95);
            outline: 2px solid var(--border-teal);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <main class="error-card" role="main" aria-labelledby="error-heading">
        <span class="error-code">Error 500</span>
        <h1 id="error-heading"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="btn-home" href="<?= htmlspecialchars($homeHref, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($homeLabel, ENT_QUOTES, 'UTF-8') ?></a>
    </main>
</body>
</html>
