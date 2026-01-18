<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="card-title mb-3">Edit Student</h3>
        <form method="post" action="/students/update/<?= $student['id'] ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?= esc($student['name']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc($student['email']) ?>" required>
          </div>
          <div class="mb-3 row">
            <div class="col-md-4">
              <label class="form-label">Age</label>
              <input type="number" name="age" class="form-control" value="<?= esc($student['age']) ?>">
            </div>
            <div class="col-md-8">
              <label class="form-label">Department</label>
              <input type="text" name="department" class="form-control" value="<?= esc($student['department']) ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Enrollment Date</label>
            <input type="date" name="enrollment_date" class="form-control" value="<?= esc($student['enrollment_date']) ?>">
          </div>
          <button class="btn btn-warning">Update</button>
          <a href="/students" class="btn btn-secondary">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
