<div class="dcard">
  <?php if (!empty($d['photo']) && file_exists(__DIR__ . '/../' . $d['photo'])): ?>
    <img src="<?= h($d['photo']) ?>" alt="<?= h($d['name']) ?>" class="dcard-img">
  <?php else: ?>
    <div class="avatar">
  <?php if (!empty($d['photo'])): ?>
    <img src="<?= h($d['photo']) ?>" alt="<?= h($d['name']) ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
  <?php else: ?>
    <?= h(initials($d['name'])) ?>
  <?php endif; ?>
</div>
  <?php endif; ?>

  <h3><?= h($d['name']) ?></h3>
  <div class="spec"><?= h($d['specialty']) ?></div>
  <div class="exp">Стаж <?= h(years_word($d['experience'])) ?></div>
  <a href="#" class="btn btn-primary btn-block" data-open="bookModal" data-doctor-id="<?= (int) $d['id'] ?>"
    data-doctor-name="<?= h($d['name']) ?>">Записаться</a>
</div>