<?php
$carouselImages = [
  "../images/life-at-nims/1.webp",
  "../images/life-at-nims/2.webp",
  "../images/life-at-nims/3.webp",
  "../images/life-at-nims/4.webp",
  "../images/life-at-nims/5.webp",
  "../images/life-at-nims/6.webp",
  "../images/life-at-nims/7.webp",
  "../images/life-at-nims/8.webp",
  "../images/life-at-nims/9.webp",
 
  
];
?>

<style>
  .why-nims-btn-div a:hover .material-icons {
    transform: translateX(5px);
    transition: all 0.3s ease;
  }

  .why-nims-carousel-inner img {
    max-height: 500px;
    object-fit: cover;
    width: 100%;
    border-radius: 12px;
  }

  @media (min-width: 768px) {
    .why-nims-left,
    .why-nims-right {
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
    }
  }
</style>

<section class="why-nims-section py-5">
  <div class="why-nims-container container">
    <div class="why-nims-row row">
      
      <!-- Carousel Column -->
      <div class="why-nims-left col-md-6 mb-4 mb-md-0">
        <div id="nimsCarousel" class="why-nims-carousel carousel slide" data-bs-ride="carousel">
          <div class="why-nims-carousel-inner carousel-inner shadow">
            <?php foreach ($carouselImages as $index => $img): ?>
              <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="<?= $img ?>" alt="Life at NIMS <?= $index + 1 ?>">
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Content Column -->
      <div class="why-nims-right col-md-6 d-flex flex-column justify-content-end">
        <h3 class="why-nims-heading mb-3">Life at NIMS</h3>
        <p class="why-nims-description mb-4">
          Life at NIMS is a vibrant blend of academic excellence, cultural diversity, and personal growth. 
          From world-class facilities and interactive learning environments to engaging student clubs and campus events, 
          NIMS offers an enriching experience that shapes well-rounded individuals ready to lead and inspire.
        </p>

        <!-- Linked Info Boxes -->
        <?php
        $infoLinks = [
          ['text' => 'Residential Facility', 'href' => $basePath . 'campus-life.php'],
          ['text' => 'Sports & Fitness', 'href' => $basePath . 'sports.php'],
          ['text' => 'Art & Culture', 'href' => $basePath . 'cultural-activity.php'],
          ['text' => 'Student Organization', 'href' => $basePath . 'classroom.php'],
        ];
        foreach ($infoLinks as $link): ?>
          <div class="why-nims-btn-div mb-3">
            <a href="<?= $link['href'] ?>" class="text-decoration-none text-dark d-flex justify-content-between align-items-center">
              <h5 class="mb-0"><?= $link['text'] ?></h5>
              <span class="material-icons text-danger">arrow_forward</span>
            </a>
            <hr>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
</section>
