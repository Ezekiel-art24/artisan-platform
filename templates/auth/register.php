<?php use App\Core\Csrf; use App\Core\View; ?>
<h1>Create your account</h1>
<?php foreach ($errors as $error): ?>
    <p class="error" role="alert"><?= View::e($error) ?></p>
<?php endforeach; ?>
<form class="form" method="post" action="/register">
    <?= Csrf::field() ?>
    <label>I am
        <select name="role">
            <option value="customer">A customer</option>
            <option value="artisan" <?= ($old['role'] ?? '') === 'artisan' ? 'selected' : '' ?>>An artisan</option>
        </select>
    </label>
    <label>Name <input name="name" required maxlength="100" value="<?= View::e($old['name'] ?? '') ?>"></label>
    <label>Email <input type="email" name="email" required maxlength="190" value="<?= View::e($old['email'] ?? '') ?>"></label>
    <label>Phone (optional) <input type="tel" name="phone" maxlength="30" value="<?= View::e($old['phone'] ?? '') ?>"></label>
    <label>Password (8 characters or more) <input type="password" name="password" required minlength="8" maxlength="72"></label>
    <label class="check"><input type="checkbox" name="consent" value="1" required> <span>I accept the <a href="/privacy" target="_blank">privacy notice</a></span></label>
    <button>Create account</button>
</form>
