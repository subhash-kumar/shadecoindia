<?php
$students = [
  [
    "name" => "Sofiya Yasin",
    "image" => "../images/placement-students/sofiya-yasin.png",
    "company_logo" => "../images/logos/f-n-f-logo.png",
    "description" => "Selected by F&F Company, showcasing exceptional skills and determination—another proud achievement reflecting the excellence nurtured at NIMS University."
  ],
  [
    "name" => "Tasneem Kausar",
    "image" => "../images/placement-students/tasneem-kausar.png",
    "company_logo" => "../images/logos/tcs-logo.png",
    "description" => "Securing placement at TCS showcases remarkable dedication and talent, proudly reflecting the professional excellence and industry-ready skills cultivated at NIMS University."
  ],
  [
    "name" => "Anshul Sharma",
    "image" => "../images/placement-students/anshul-sharma.png",
    "company_logo" => "../images/logos/oyo-logo.png",
    "description" => "Placed at Amazon, highlighting NIMS' dedication to student success in global tech firms."
  ],
  [
    "name" => "Harsh Swarnkar",
    "image" => "../images/placement-students/harsh-swarnkar.png",
    "company_logo" => "../images/logos/tcs-logo.png",
    "description" => "Being selected by TCS reflects dedication, skill, and perseverance. It highlights the strong academic and professional foundation fostered at NIMS University."
  ],
  [
    "name" => "Shivam Kumar Jha",
    "image" => "../images/placement-students/shivam-kumar-jha.png",
    "company_logo" => "../images/logos/info-logo.png",
    "description" => "Selected by Infosys, showcasing dedication, talent, and professionalism. A proud achievement reflecting the strong foundation at NIMS University."
  ],
  [
    "name" => "Rinkita Sharma",
    "image" => "../images/placement-students/rinkita-sharma.png",
    "company_logo" => "../images/logos/oyo-logo.png",
    "description" => "Joining OYO is a testament to exceptional talent and perseverance. It highlights the professional readiness and holistic development nurtured at NIMS University."
  ]
];
?>



<section class="container py-5 text-center font-sans-serif">
  <div class="row justify-content-center">
    <div class="col-12">
      <h2 class="h3 mb-3">Placements That Propel Futures</h2>
      <p class="mb-4">
        At NIMS University, we bridge the gap between education and industry. With top recruiters, dedicated training,
        and strong corporate ties, our students step confidently into the professional world.
      </p>
    </div>
  </div>

  <div class="row g-3 g-lg-5 justify-content-center">
    <!-- Box 1 -->
    <div class="col-6  col-md-3 col-lg-2">
      <div class="bg-red text-white p-3 rounded h-100">
        <h3 class="h4 mb-1">45000+</h3>
        <p class="mb-0 small">Placement<br>offers & Records</p>
      </div>
    </div>
    
    <!-- Box 2 -->
    <div class="col-6 col-md-3 col-lg-2">
      <div class="bg-red text-white p-3 rounded h-100">
        <h3 class="h4 mb-1">1 Cr.</h3>
        <p class="mb-0 small">Highest<br>Package</p>
      </div>
    </div>
    
    <!-- Box 3 -->
    <div class="col-6 col-md-3 col-lg-2">
      <div class="bg-red text-white p-3 rounded h-100">
        <h3 class="h4 mb-1">350+</h3>
        <p class="mb-0 small">Recruiters of<br>IIT</p>
      </div>
    </div>
    
    <!-- Box 4 -->
    <div class="col-6  col-md-3 col-lg-2">
      <div class="bg-red text-white p-3 rounded h-100">
        <h3 class="h4 mb-1">2000+</h3>
        <p class="mb-0 small">Active<br>Recruiters</p>
      </div>
    </div>
  </div>


    <div id="stuCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php
        // create pairs of students for desktop view
        $chunks = array_chunk($students, 2);
        foreach ($chunks as $index => $chunk): ?>
          <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
            <div class="row justify-content-center px-3">

              <?php foreach ($chunk as $k => $student): ?>
                <div class="col-12 <?= $k === 1 ? 'd-none d-md-block col-md-6' : 'col-md-6' ?>">
                  <div class="d-flex flex-column flex-md-row align-items-center stu-item h-100">
                    <div class="stu-slider-image me-md-4 mb-3 mb-md-0 text-center">
                      <img src="<?= $student['image'] ?>" alt="<?= $student['name'] ?>" class="img-fluid">
                    </div>
                    <div class="stu-slider-desc">
                      <h5 class="mb-2 place-head"><?= $student['name'] ?></h5>
                      <p class="mb-3"><?= $student['description'] ?></p>
                      <img src="<?= $student['company_logo'] ?>" alt="logo" class="comp-logo">
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>

            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Controls -->
      <div class="d-flex justify-content-end me-3 mt-3 mb-4">
        <button class="btn btn-outline-dark me-2" type="button" data-bs-target="#stuCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="btn btn-outline-dark" type="button" data-bs-target="#stuCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </div>
</section>