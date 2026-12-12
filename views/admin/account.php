<div class="page-actions"><h1>My account</h1></div>
<div class="two-col">
  <form method="post" action="<?= url('admin/account') ?>" class="panel">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Profile</h2></div>
    <div class="panel__body form-grid form-grid--2">
      <div class="field"><label for="name">Name</label><input id="name" type="text" name="name" value="<?= e($user['name']) ?>" required></div>
      <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($user['email']) ?>" required></div>
    </div>
    <div class="panel__head" style="border-top:1px solid var(--line)"><h2>Change password</h2></div>
    <div class="panel__body form-grid">
      <?php foreach (['current_password' => 'Current password', 'new_password' => 'New password', 'confirm_password' => 'Confirm new password'] as $key => $label): ?>
        <div class="field <?= isset($errors[$key]) ? 'has-error' : '' ?>">
          <label for="<?= e($key) ?>"><?= e($label) ?></label>
          <input id="<?= e($key) ?>" type="password" name="<?= e($key) ?>" autocomplete="new-password">
          <?php if (isset($errors[$key])): ?><span class="error"><?= e($errors[$key]) ?></span><?php endif; ?>
        </div>
      <?php endforeach; ?>
      <span class="hint small muted">Leave these blank to keep your current password.</span>
      <div class="form-actions"><button class="btn" type="submit"><?= icon('check') ?> Save account</button></div>
    </div>
  </form>
  <div class="panel">
    <div class="panel__head"><h2>Session</h2></div>
    <div class="panel__body">
      <p class="small muted">Signed in as <strong><?= e($user['email']) ?></strong> (<?= e($user['role']) ?>).</p>
      <form method="post" action="<?= url('admin/logout') ?>">
        <?= csrf_field() ?>
        <button class="btn btn--ghost btn--block" type="submit"><?= icon('logout') ?> Sign out</button>
      </form>
    </div>
  </div>
</div>
