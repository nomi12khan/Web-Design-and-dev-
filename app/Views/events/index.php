<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Events</h2>
  <a href="/" class="btn btn-secondary">Home</a>
</div>

<?php if (! empty($events)): ?>
  <div class="list-group">
    <?php foreach ($events as $e): ?>
      <a href="/events/<?= $e['id'] ?>" class="list-group-item list-group-item-action">
        <div class="d-flex w-100 justify-content-between">
          <h5 class="mb-1"><?= esc($e['title']) ?></h5>
          <small><?= esc($e['event_date']) ?></small>
        </div>
        <p class="mb-1"><?= esc(substr($e['description'] ?? '', 0, 180)) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="alert alert-info">No events available.</div>
<?php endif; ?>
