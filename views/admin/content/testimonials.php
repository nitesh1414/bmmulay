<div class="page-actions"><h1>Testimonials</h1></div>
<div class="two-col">
  <form method="post" action="<?= url('admin/testimonials/store') ?>" class="panel">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Add a testimonial</h2></div>
    <div class="panel__body form-grid form-grid--2">
      <div class="field"><label for="name">Client name</label><input id="name" type="text" name="name" required></div>
      <div class="field"><label for="role">Role / company</label><input id="role" type="text" name="role"></div>
      <div class="field field--wide"><label for="quote">Quote</label><textarea id="quote" name="quote" required style="min-height:100px"></textarea></div>
      <div class="field"><label for="rating">Rating (1–5)</label><input id="rating" type="number" name="rating" min="1" max="5" value="5"></div>
      <div class="field"><label for="sort_order">Sort order</label><input id="sort_order" type="number" name="sort_order" value="0"></div>
      <label class="check field--wide"><input type="checkbox" name="is_active" value="1" checked> Show on the website</label>
      <div class="form-actions"><button class="btn" type="submit"><?= icon('plus') ?> Add testimonial</button></div>
    </div>
  </form>

  <div class="panel">
    <div class="panel__head"><h2>Published testimonials</h2></div>
    <div class="panel__body">
      <?php foreach ($testimonials as $testimonial): ?>
        <form method="post" action="<?= url('admin/testimonials/store') ?>" class="form-grid" style="padding-bottom:1rem;border-bottom:1px solid #efe9dc;margin-bottom:1rem">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int) $testimonial['id'] ?>">
          <div class="flex">
            <strong style="color:var(--navy)"><?= e($testimonial['name']) ?></strong>
            <span class="small muted"><?= e($testimonial['role']) ?></span>
            <span class="spacer" style="flex:1"></span>
            <span class="pill pill--<?= (int) $testimonial['is_active'] ? 'on' : 'off' ?>"><?= (int) $testimonial['is_active'] ? 'Live' : 'Hidden' ?></span>
          </div>
          <div class="form-grid form-grid--2">
            <div class="field"><label>Name</label><input type="text" name="name" value="<?= e($testimonial['name']) ?>"></div>
            <div class="field"><label>Role</label><input type="text" name="role" value="<?= e($testimonial['role']) ?>"></div>
            <div class="field field--wide"><label>Quote</label><textarea name="quote" style="min-height:70px"><?= e($testimonial['quote']) ?></textarea></div>
            <div class="field"><label>Rating</label><input type="number" name="rating" min="1" max="5" value="<?= (int) $testimonial['rating'] ?>"></div>
            <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int) $testimonial['sort_order'] ?>"></div>
            <label class="check"><input type="checkbox" name="is_active" value="1" <?= (int) $testimonial['is_active'] ? 'checked' : '' ?>> Live</label>
          </div>
          <div class="form-actions"><button class="btn btn--sm" type="submit"><?= icon('check') ?> Save</button></div>
        </form>
      <?php endforeach; ?>
    </div>
  </div>
</div>
