<h1>Sign in</h1>
<p class="lead">Manage articles, services, pages and enquiries.</p>

<?php if (!empty($errors['form'])): ?>
  <div class="alert alert--error"><?= icon('alert') ?><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>
<?php if (!empty($locked)): ?>
  <div class="alert alert--warning"><?= icon('lock') ?><span>Too many failed attempts on this account. Try again in a few minutes.</span></div>
<?php endif; ?>

<form method="post" action="<?= url('admin/login') ?>" class="form-grid" novalidate>
  <?= csrf_field() ?>
  <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
    <label for="email">Email address</label>
    <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="username" autofocus>
    <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
  </div>
  <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required autocomplete="current-password">
    <?php if (isset($errors['password'])): ?><span class="error"><?= e($errors['password']) ?></span><?php endif; ?>
  </div>
  <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in for 30 days</label>
  <button class="btn btn--block" type="submit">Sign in <?= icon('arrow-right') ?></button>
</form>

<p class="auth-foot">
  Forgotten your password? Run <code>php database/reset-password.php</code> on the server.<br>
  <a href="<?= url('') ?>">← Back to the website</a>
</p>
