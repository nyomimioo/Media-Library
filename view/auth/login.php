<?php

$pageTitle = 'Login';
$section = 'login';
$hideSearch = true;

require BASE_PATH . '/view/layout/header.php';

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];

?>

<link rel="stylesheet" href="<?= BASE_URL ?>/css/register.css">

<div class="section page">
    <div class="wrapper">

        <div class="auth-container">

            <h2>Login</h2>

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="auth-message auth-success">
                    <?= $_SESSION['success']; ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (!empty($errors['general'])): ?>
                <div class="auth-message auth-error">
                    <?= is_array($errors['general']) ? implode('<br>', $errors['general']) : $errors['general'] ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/Public/index.php?page=login-submit">

                <div class="auth-group">
                    <label>Email Address</label>

                    <input type="email"
                        name="email"
                        value="<?=
                            htmlspecialchars(
                                is_array($old['email'] ?? null)
                                    ? ''
                                    : ($old['email'] ?? '')
                            )
                        ?>"
                        class="<?= !empty($errors['email']) ? 'input-error' : '' ?>">

                    <small class="error-text">
                        <?= is_array($errors['email'] ?? null)
                            ? implode('<br>', $errors['email'])
                            : ($errors['email'] ?? '') ?>
                    </small>
                </div>

                <div class="auth-group">
                    <label>Password</label>

                    <input type="password"
                        name="password"
                        class="<?= !empty($errors['password']) ? 'input-error' : '' ?>">

                    <small class="error-text">
                        <?= is_array($errors['password'] ?? null)
                            ? implode('<br>', $errors['password'])
                            : ($errors['password'] ?? '') ?>
                    </small>
                </div>

                <button class="auth-button">Login</button>

            </form>

            <div class="auth-footer">
                Don't have an account?
                <a href="?page=register">Register here</a>
            </div>

        </div>

    </div>
</div>

<?php
unset($_SESSION['errors'], $_SESSION['old']);
require BASE_PATH . '/view/layout/footer.php';
?>