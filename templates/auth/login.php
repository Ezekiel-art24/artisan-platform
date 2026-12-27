<?php use App\Core\Csrf; use App\Core\View; ?>
<h1>Log in</h1>
<?php if ($error): ?>
    <p class="error" role="alert"><?= View::e($error) ?></p>
<?php endif; ?>
<form class="form" method="post" action="/login">
    <?= Csrf::field() ?>
    <label>Email <input type="email" name="email" required value="<?= View::e($email) ?>"></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Log in</button>
</form>
<p>No account yet? <a href="/register">Register</a></p>
