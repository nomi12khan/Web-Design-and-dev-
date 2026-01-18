<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>All Students</h2>
  <a href="/students/create" class="btn btn-primary">Add Student</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (!empty($students)): ?>
  <div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Department</th>
        <th>Enrollment Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach($students as $s): ?>
      <tr>
        <td><?= esc($s['id']) ?></td>
        <td><?= esc($s['name']) ?></td>
        <td><?= esc($s['email']) ?></td>
        <td><?= esc($s['age'] ?? '') ?></td>
        <td><?= esc($s['department'] ?? '') ?></td>
        <td><?= esc($s['enrollment_date'] ?? '') ?></td>
        <td>
          <a href="/students/view/<?= $s['id'] ?>" class="btn btn-success btn-sm">View</a>
          <a href="/students/edit/<?= $s['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="/students/delete/<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this student?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php else: ?>
  <div class="alert alert-info">No students yet. <a href="/students/create">Create one</a>.</div>
<?php endif; ?>
