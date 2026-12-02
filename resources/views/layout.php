<?php
/** @var string $title */
/** @var string $content */
/** @var string|null $headerLink */
/** @var string|null $headerLabel */
$flash = App\Support\Session::pullFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Plotline</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Lora:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="wordmark" href="index.php">Plotline</a>
        <?php if (!empty($headerLink) && !empty($headerLabel)): ?>
            <a class="header-link" href="<?= e($headerLink) ?>"><?= e($headerLabel) ?></a>
        <?php endif; ?>
    </header>

    <main class="page">
        <?php if ($flash !== null): ?>
            <p class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
        <?php endif; ?>

        <?= $content ?>
    </main>
</body>
</html>
