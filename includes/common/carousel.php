<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <?php foreach ($carouselImages as $index => $image): ?>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="<?= $index ?>" 
        class="<?= $index === 0 ? 'active' : '' ?>" 
        <?= $index === 0 ? 'aria-current="true"' : '' ?> 
        aria-label="Slide <?= $index + 1 ?>"></button>
    <?php endforeach; ?>
  </div>

  <div class="carousel-inner">
    <?php foreach ($carouselImages as $index => $image): ?>
      <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
        <!-- Desktop Image -->
        <img src="<?= $image['desktop'] ?>" class="d-none d-sm-block w-100" alt="<?= $image['alt'] ?>">
        <!-- Mobile Image -->
        <img src="<?= $image['mobile'] ?>" class="d-block d-sm-none w-100" alt="<?= $image['alt'] ?>">
      </div>
    <?php endforeach; ?>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
