<?php

$pageTitle = 'Register';
$section = 'register';
$hideSearch = true;

require BASE_PATH . '/view/layout/header.php';

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];

?>

<link rel="stylesheet" href="<?= BASE_URL ?>/css/register.css">

<div class="section page">
    <div class="wrapper">

        <div class="auth-container">

            <h2>Register</h2>

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="auth-message auth-success">
                    <?= $_SESSION['success']; ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="auth-message auth-error">
                    <?= is_array($errors['general'] ?? null)
                        ? implode('<br>', $errors['general'])
                        : ($errors['general'] ?? 'Please fix errors') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="?page=register-submit">

                <div class="auth-group">
                    <label>Username</label>

                    <input type="text"
                        name="username"
                        value="<?=
                                htmlspecialchars(
                                    is_array($old['username'] ?? null)
                                        ? ''
                                        : ($old['username'] ?? '')
                                )
                                ?>">

                    <small class="error-text">
                        <?= is_array($errors['username'] ?? null)
                            ? implode('<br>', $errors['username'])
                            : ($errors['username'] ?? '') ?>
                    </small>
                </div>

                <div class="auth-group">
                    <label>Email</label>

                    <input type="email"
                        name="email"
                        value="<?=
                                htmlspecialchars(
                                    is_array($old['email'] ?? null)
                                        ? ''
                                        : ($old['email'] ?? '')
                                )
                                ?>">

                    <small class="error-text">
                        <?= is_array($errors['email'] ?? null)
                            ? implode('<br>', $errors['email'])
                            : ($errors['email'] ?? '') ?>
                    </small>
                </div>

                <div class="auth-group">
                    <label>Password</label>

                    <input type="password" name="password">

                    <small class="error-text">
                        <?= is_array($errors['password'] ?? null)
                            ? implode('<br>', $errors['password'])
                            : ($errors['password'] ?? '') ?>
                    </small>
                </div>

                <button class="auth-button">Register</button>

            </form>

            <div class="auth-footer">
                Already have an account?
                <a href="?page=login">Login here</a>
            </div>

        </div>

    </div>
</div>

<?php
unset($_SESSION['errors'], $_SESSION['old']);
require BASE_PATH . '/view/layout/footer.php';
?>