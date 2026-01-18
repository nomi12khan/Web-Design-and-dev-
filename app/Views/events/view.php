<div class="d-flex justify-content-between align-items-center mb-3">
  <h2><?= esc($event['title']) ?></h2>
  <a href="/events" class="btn btn-secondary">All Events</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <p><strong>Date:</strong> <?= esc($event['event_date']) ?></p>
    <p><?= nl2br(esc($event['description'])) ?></p>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h5 class="card-title">Register for this event</h5>

    <?php if (session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
          <li><?= esc($err) ?></li>
        <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="/events/register/<?= $event['id'] ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required value="<?= esc(old('name')) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="<?= esc(old('email')) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= esc(old('phone')) ?>">
      </div>
      <button class="btn btn-primary">Register</button>
    </form>
  </div>
</div>
