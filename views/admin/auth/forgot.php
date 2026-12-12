<h1>Password reset</h1>
<?php if (!empty($sent)): ?>
  <div class="alert alert--info"><?= icon('info') ?><span>For security, password resets are performed on the server. Run
    <code>php database/reset-password.php admin@example.com</code> from the project folder and follow the prompt.</span></div>
<?php else: ?>
  <p class="lead">Password resets are handled on the server so the CMS has no unauthenticated email flow.</p>
  <div class="alert alert--info"><?= icon('info') ?><span>From the project folder run
    <code>php database/reset-password.php your@email.com</code>. The script asks for a new password and updates it directly.</span></div>
<?php endif; ?>
<a class="btn btn--ghost btn--block" href="<?= url('admin/login') ?>"><?= icon('arrow-left') ?> Back to sign in</a>
