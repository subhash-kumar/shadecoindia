<section class="">
  <div class="col-12 ">
    <div id="labSlider" class="splide" aria-label="Lab Images">
      <div class="splide__track">
        <ul class="splide__list">
          <?php foreach ($labData as $lab): ?>
            <li class="splide__slide">
              <div class="position-relative">
                <img src="<?= $lab['img']; ?>" alt="<?= $lab['alt']; ?>" class="img-fluid rounded">
                <div class="position-absolute bottom-0 start-0 bg-white text-dark px-3 py-1 rounded-top mb-3 mx-3">
                  <?= $lab['label']; ?>
                </div>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      
    </div>
  </div>
</section>
