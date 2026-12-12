<div class="page-actions">
  <h1>Team members</h1>
</div>

<div class="two-col">
  <form method="post" action="<?= url('admin/team/store') ?>" enctype="multipart/form-data" class="panel">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Add a team member</h2></div>
    <div class="panel__body form-grid form-grid--2">
      <div class="field"><label for="name">Full name</label><input id="name" type="text" name="name" required></div>
      <div class="field"><label for="designation">Designation</label><input id="designation" type="text" name="designation"></div>
      <div class="field"><label for="qualifications">Qualifications</label><input id="qualifications" type="text" name="qualifications" placeholder="FCA, B.Com"></div>
      <div class="field"><label for="email">Email</label><input id="email" type="email" name="email"></div>
      <div class="field"><label for="linkedin">LinkedIn</label><input id="linkedin" type="url" name="linkedin"></div>
      <div class="field"><label for="sort_order">Sort order</label><input id="sort_order" type="number" name="sort_order" value="0"></div>
      <div class="field field--wide"><label for="bio">Short bio</label><textarea id="bio" name="bio" style="min-height:90px"></textarea></div>
      <div class="field field--wide"><label for="photo_file">Photo</label><input id="photo_file" type="file" name="photo_file" accept="image/*"></div>
      <label class="check field--wide"><input type="checkbox" name="is_active" value="1" checked> Show on the website</label>
      <div class="form-actions"><button class="btn" type="submit"><?= icon('plus') ?> Add member</button></div>
    </div>
  </form>

  <div class="panel">
    <div class="panel__head"><h2>Current team</h2></div>
    <div class="panel__body">
      <?php foreach ($team as $member): ?>
        <form method="post" action="<?= url('admin/team/store') ?>" enctype="multipart/form-data" class="form-grid" style="padding-bottom:1rem;border-bottom:1px solid #efe9dc;margin-bottom:1rem">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int) $member['id'] ?>">
          <div class="flex">
            <img src="<?= e(\App\Core\Upload::url($member['photo'], 'img/team/avatar-bm.webp')) ?>" alt="" style="width:44px;height:44px;border-radius:50%;object-fit:cover">
            <strong style="color:var(--navy)"><?= e($member['name']) ?></strong>
            <span class="spacer" style="flex:1"></span>
            <span class="pill pill--<?= (int) $member['is_active'] ? 'on' : 'off' ?>"><?= (int) $member['is_active'] ? 'Live' : 'Hidden' ?></span>
          </div>
          <div class="form-grid form-grid--2">
            <div class="field"><label>Name</label><input type="text" name="name" value="<?= e($member['name']) ?>" required></div>
            <div class="field"><label>Designation</label><input type="text" name="designation" value="<?= e($member['designation']) ?>"></div>
            <div class="field"><label>Qualifications</label><input type="text" name="qualifications" value="<?= e($member['qualifications']) ?>"></div>
            <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int) $member['sort_order'] ?>"></div>
            <div class="field field--wide"><label>Bio</label><textarea name="bio" style="min-height:70px"><?= e($member['bio']) ?></textarea></div>
            <div class="field"><label>Email</label><input type="email" name="email" value="<?= e($member['email']) ?>"></div>
            <div class="field"><label>Replace photo</label><input type="file" name="photo_file" accept="image/*"></div>
            <input type="hidden" name="photo" value="<?= e($member['photo']) ?>">
            <label class="check"><input type="checkbox" name="is_active" value="1" <?= (int) $member['is_active'] ? 'checked' : '' ?>> Live</label>
          </div>
          <div class="form-actions">
            <button class="btn btn--sm" type="submit"><?= icon('check') ?> Save</button>
          </div>
        </form>
      <?php endforeach; ?>
    </div>
  </div>
</div>
