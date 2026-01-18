<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="card-title mb-3">Add Student</h3>
        <?php if (session()->getFlashdata('errors')): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <form method="post" action="/students/store">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required value="<?= esc(old('name')) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= esc(old('email')) ?>">
          </div>
          <div class="mb-3 row">
            <div class="col-md-4">
              <label class="form-label">Age</label>
              <input type="number" name="age" class="form-control" value="<?= esc(old('age')) ?>">
            </div>
            <div class="col-md-8">
              <label class="form-label">Department</label>
              <input type="text" name="department" class="form-control" value="<?= esc(old('department')) ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Enrollment Date</label>
            <input type="date" name="enrollment_date" class="form-control" value="<?= esc(old('enrollment_date')) ?>">
          </div>
          <button class="btn btn-primary">Save</button>
          <a href="/students" class="btn btn-secondary">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
