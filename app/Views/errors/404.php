<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 – Page Not Found | MediBook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:opsz,wght@9..40,400;9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        body { display:flex; align-items:center; justify-content:center; min-height:100vh; background:var(--bg-light); }
        .error-box { text-align:center; padding:3rem; }
        .error-code { font-size:8rem; font-weight:700; color:var(--primary); line-height:1; }
        .error-box h2 { font-size:1.8rem; margin:.5rem 0 1rem; }
        .error-box p { color:var(--text-muted); margin-bottom:2rem; }
    </style>
</head>
<body>
<div class="error-box">
    <div class="error-code">404</div>
    <h2>Page Not Found</h2>
    <p>The page you are looking for doesn't exist or has been moved.</p>
    <a href="<?= BASE_URL ?>/" class="btn btn-primary">Go Back Home</a>
</div>
</body>
</html>
