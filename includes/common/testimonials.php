<section style="background: #FCDBDB;">
    <div class="container py-5">
        <h2 class="text-center mb-3">Journey Through Their Words</h2>
        <p class="text-center mb-5" style="max-width: 1000px; margin: 0 auto;">
            Our students are the true reflection of our commitment to quality education and holistic growth. Hear their
            stories, experiences, and how their journey at NIMS shaped their academic and professional success </p>

        <div class="testimonial-wrapper">
            <div class="splide" id="testimonial-slider">
                <div class="splide__track">
                    <ul class="splide__list">
                        <?php foreach ($testimonials as $t): ?>
                        <li class="splide__slide">
                            <div class="testimonial-card">
                                <div class="testimonial-body">
                                    <p>“<?= htmlspecialchars($t['text']) ?>”</p>
                                </div>
                                <hr class="m-0">
                                <div class="testimonial-footer">
                                    <img src="<?= htmlspecialchars($t['image']) ?>"
                                        alt="<?= htmlspecialchars($t['name']) ?>">
                                    <div class="name"><?= htmlspecialchars($t['name']) ?></div>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Custom arrows -->
                <div class="splide__arrows testimonial-arrows ">
                    <button class="splide__arrow splide__arrow--prev testimonial-arrow">←</button>
                    <button class="splide__arrow splide__arrow--next testimonial-arrow">→</button>
                </div>
            </div>
        </div>
    </div>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        new Splide('#testimonial-slider', {
            type: 'loop',
            perPage: 3,
            autoplay: true,
            interval: 4500,
            pauseOnHover: true,
            gap: '1rem',
            breakpoints: {
                992: {
                    perPage: 2
                },
                768: {
                    perPage: 1
                }
            }
        }).mount();
    });
    </script>



    </section>