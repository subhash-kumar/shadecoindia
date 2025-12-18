<section class="section-faculty">
<div class="container placement-carousel">
        <h2>Meet Our Esteemed Faculty – Over 25+ Experienced Professors</h1>
        <p>Develop real-world tech-skills with our experienced faculties from IITs, Harvard, Stanford, NITs, IIITs ...</p>
        <div id="placementCarousel">



<!-- Splide Container -->
<div id="faculty-slider" class="splide">
  <div class="splide__track">
    <ul class="splide__list">
      <?php foreach ($faculty as $member): ?>
        <li class="splide__slide">
          <div class="placement-card">
            <img src="<?= htmlspecialchars($member['img']) ?>" alt="<?= htmlspecialchars($member['name']) ?>">
            <?php if (!empty($member['designation']) || !empty($member['description'])): ?>
              <div class="company">
                <h4 class="name"><?= htmlspecialchars($member['name']) ?></h4>
                <?php if (!empty($member['designation'])): ?>
                  <h5 class="mentor-card-designation"><?= htmlspecialchars($member['designation']) ?></h5>
                <?php endif; ?>
                <?php if (!empty($member['description'])): ?>
                  <p><?= htmlspecialchars($member['description']) ?></p>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
</div>
</div>
                


<!-- Initialize Splide with Looping and 3 Cards per Slide -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    new Splide('#faculty-slider', {
      type   : 'loop',      // Enables infinite looping
      perPage: 5,           // Show 3 slides at a time
      perMove: 1,
      gap    : '1rem',
      autoplay: true,       // Optional: enable auto sliding
      interval: 3000,       // Optional: 3 seconds between slides
      breakpoints: {
        992: {
          perPage: 3
        },
        768: {
          perPage: 1
        }
      }
    }).mount();
  });
</script>


</section>





