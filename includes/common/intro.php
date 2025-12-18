

<!-- main slider start -->
<section class="container marik-section">
  <div class="row align-items-center">
    <div class="col-md-5 mb-4 mb-md-0">
      <h2 class="marik-left-heading">
        <?= $introData['heading'] ?>
      </h2>
    </div>

    <div class="col-md-7 marik-right-content">
      <p><?= $introData['description'] ?></p>
      <div class="d-flex flex-wrap gap-3">
        <?php foreach ($introData['buttons'] as $btn): ?>
          <a href="<?= $btn['file'] ?>" class="marik-btn <?= $btn['class'] ?>" download>
            <i class="material-icons">download</i> <?= $btn['text'] ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
