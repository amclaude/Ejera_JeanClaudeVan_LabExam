<?php
/** @var array<string, string> $errors */
/** @var array<string, string> $old */
$title = 'Create account';
?>
<div class="split">
<section class="form-column">
    <h1>Start your list.</h1>
    <p class="subtitle">Make an account. It takes one minute.</p>

    <form method="post" action="register.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e(App\Support\Session::csrfToken()) ?>">

        <?php if (!empty($errors['form'])): ?>
            <p class="alert alert-error" role="alert"><?= e($errors['form']) ?></p>
        <?php endif; ?>

        <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" maxlength="60" autocomplete="name" value="<?= e($old['name'] ?? '') ?>">
            <?php if (isset($errors['name'])): ?><span class="error"><?= e($errors['name']) ?></span><?php endif; ?>
        </div>

        <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" maxlength="254" autocomplete="email" value="<?= e($old['email'] ?? '') ?>">
            <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
        </div>

        <div class="field<?= isset($errors['password']) ? ' has-error' : '' ?>">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters" autocomplete="new-password">
            <?php if (isset($errors['password'])): ?><span class="error"><?= e($errors['password']) ?></span><?php endif; ?>
        </div>

        <div class="field<?= isset($errors['confirm_password']) ? ' has-error' : '' ?>">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Type the password again" autocomplete="new-password">
            <?php if (isset($errors['confirm_password'])): ?><span class="error"><?= e($errors['confirm_password']) ?></span><?php endif; ?>
        </div>

        <button type="submit" class="btn">Create Account</button>
    </form>

    <p class="footer-link">Already have an account? <a href="login.php">Log in</a></p>
</section>

    <div class="divider" aria-hidden="true"></div>
    <p class="tagline">Read more. Forget less. Plot the story of your year.</p>
</div>
