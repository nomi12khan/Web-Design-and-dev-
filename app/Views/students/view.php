<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="card-title mb-3">Student Details</h3>
        <dl class="row">
          <dt class="col-sm-3">Name</dt><dd class="col-sm-9"><?= esc($student['name']) ?></dd>
          <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= esc($student['email']) ?></dd>
          <dt class="col-sm-3">Age</dt><dd class="col-sm-9"><?= esc($student['age']) ?></dd>
          <dt class="col-sm-3">Department</dt><dd class="col-sm-9"><?= esc($student['department']) ?></dd>
          <dt class="col-sm-3">Enrollment Date</dt><dd class="col-sm-9"><?= esc($student['enrollment_date']) ?></dd>
        </dl>
        <a href="/students" class="btn btn-secondary">Back</a>
        <a href="/students/edit/<?= $student['id'] ?>" class="btn btn-warning">Edit</a>
      </div>
    </div>
  </div>
</div>
