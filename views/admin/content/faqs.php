<div class="page-actions"><h1>FAQs</h1></div>
<div class="two-col">
  <form method="post" action="<?= url('admin/faqs/store') ?>" class="panel">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Add a question</h2></div>
    <div class="panel__body form-grid">
      <div class="field"><label for="question">Question</label><input id="question" type="text" name="question" required></div>
      <div class="field"><label for="answer">Answer</label><textarea id="answer" name="answer" required style="min-height:110px"></textarea></div>
      <div class="form-grid form-grid--2">
        <div class="field">
          <label for="category">Category</label>
          <select id="category" name="category">
            <?php foreach ($categories as $key => $label): ?><option value="<?= e($key) ?>"><?= e($label) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label for="sort_order">Sort order</label><input id="sort_order" type="number" name="sort_order" value="0"></div>
      </div>
      <label class="check"><input type="checkbox" name="is_active" value="1" checked> Show on the website</label>
      <div class="form-actions"><button class="btn" type="submit"><?= icon('plus') ?> Add FAQ</button></div>
    </div>
  </form>

  <div class="panel">
    <div class="panel__head"><h2>Existing questions</h2></div>
    <div class="panel__body">
      <?php foreach ($faqs as $faq): ?>
        <form method="post" action="<?= url('admin/faqs/store') ?>" class="form-grid" style="padding-bottom:1rem;border-bottom:1px solid #efe9dc;margin-bottom:1rem">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int) $faq['id'] ?>">
          <div class="flex">
            <span class="pill"><?= e($categories[$faq['category']] ?? $faq['category']) ?></span>
            <span class="spacer" style="flex:1"></span>
            <span class="pill pill--<?= (int) $faq['is_active'] ? 'on' : 'off' ?>"><?= (int) $faq['is_active'] ? 'Live' : 'Hidden' ?></span>
          </div>
          <div class="field"><label>Question</label><input type="text" name="question" value="<?= e($faq['question']) ?>"></div>
          <div class="field"><label>Answer</label><textarea name="answer" style="min-height:80px"><?= e($faq['answer']) ?></textarea></div>
          <div class="form-grid form-grid--2">
            <div class="field">
              <label>Category</label>
              <select name="category">
                <?php foreach ($categories as $key => $label): ?>
                  <option value="<?= e($key) ?>" <?= $faq['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int) $faq['sort_order'] ?>"></div>
            <label class="check"><input type="checkbox" name="is_active" value="1" <?= (int) $faq['is_active'] ? 'checked' : '' ?>> Live</label>
          </div>
          <div class="form-actions"><button class="btn btn--sm" type="submit"><?= icon('check') ?> Save</button></div>
        </form>
      <?php endforeach; ?>
    </div>
  </div>
</div>
