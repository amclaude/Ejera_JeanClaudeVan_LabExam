<?php
/** @var array<string, string> $errors */
/** @var array<string, string> $old */
$title = 'Log in';
?>
<div class="split">
<section class="form-column">
    <h1>Welcome back.</h1>
    <p class="subtitle">Log in to see your reading list.</p>

    <form method="post" action="login.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e(App\Support\Session::csrfToken()) ?>">

        <?php if (!empty($errors['form'])): ?>
            <p class="alert alert-error" role="alert"><?= e($errors['form']) ?></p>
        <?php endif; ?>

        <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" maxlength="254" autocomplete="email" value="<?= e($old['email'] ?? '') ?>">
            <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
        </div>

        <div class="field<?= isset($errors['password']) ? ' has-error' : '' ?>">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password">
            <?php if (isset($errors['password'])): ?><span class="error"><?= e($errors['password']) ?></span><?php endif; ?>
        </div>

        <button type="submit" class="btn">Log In</button>
    </form>

    <p class="footer-link">New to Plotline? <a href="register.php">Create an account</a></p>
</section>

    <div class="divider" aria-hidden="true"></div>
    <p class="tagline">Every book you read leaves a mark. Keep track of it.</p>
</div>
