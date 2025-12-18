
<?php
$selectedCategory = $_GET['category'] ?? 'All';
$hostelFee = 160000;
?>

<section class="" style="background:rgb(241, 241, 241);">
<div class="container mt-0">
  <div class="row align-items-end gy-3">
    <div class="col-lg-4 col-12">
      <h2 class="marik-heading">Explore Our Diverse Range of Programs</h2>
    </div>
    <div class="col-lg-3 col-6">
      <select id="degreeFilter" class="form-select marik-select">
        <option disabled selected value="Top Programs">Degree Level</option>
        <option value="All">All Programs</option>
        <?php foreach(array_keys($programs) as $category): ?>
          <option value="<?= $category ?>" <?= $selectedCategory === $category ? 'selected' : '' ?>>
            <?= $category ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-lg-4 col-6">
      <input type="text" id="searchInput" class="form-control marik-input" placeholder="Search programs...">
    </div>
    <div class="col-12">
      <p class="marik-text">
        At NIMS University, we offer a comprehensive suite of undergraduate, postgraduate, doctoral, and diploma programs across various disciplines. Each course is designed to foster innovation, critical thinking, and hands-on experience, preparing students to excel in their chosen careers.
      </p>
    </div>
  </div>
  <hr>

 <div class="row" id="programContainer">
  <?php foreach($programs as $category => $programList): ?>
    <div class="program-block mb-4" data-category="<?= $category ?>">
      <h3 class="col-12 program-heading"><?= $category ?></h3>
      <div class="row">
        <?php foreach($programList as $program): ?>
          <?php
            $title = $program['title'] ?? '';
            $duration = $program['duration'] ?? '';
            $mainFee = isset($program['main_fee']) ? (int)str_replace([',', '₹'], '', $program['main_fee']) : 0;
            $scholarship = isset($program['scholarship_fee']) && $program['scholarship_fee'] !== 'NA' ? (int)str_replace([',', '₹'], '', $program['scholarship_fee']) : 0;
            $discountedTuition = $mainFee - $scholarship;
            $packageTotal = $discountedTuition + $hostelFee;
          ?>
          <div class="col-sm-6 mb-2">
            <li class="course-item  list-unstyled"
                data-degree="<?= $category ?>"
                data-title="<?= strtolower($title) ?>"
                data-duration="<?= htmlspecialchars($duration) ?>"
                data-main="<?= $mainFee ?>"
                data-scholarship="<?= $scholarship ?>"
                data-package="<?= $packageTotal ?>">
              <span class="program-title d-flex justify-content-start align-items-center">
                <?= htmlspecialchars($title) ?>
                <span class="material-icons program-icon">arrow_forward</span>
              </span>
            </li>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
</div>
<section>


<div class="modal fade" id="programModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header d-flex justify-content-between align-items-center">
        <h5 class="modal-title text-danger" id="modalCourseTitle"></h5>
<button type="button" class="custom-close" data-bs-dismiss="modal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <p></p><strong>Duration: </strong><span  id="modalDuration"></span></p>
        <div class="fee-row mb-2 d-flex justify-content-justify-content-start gap-5 align-items-center">
          <div><strong>Tuition Fee:</strong> <span id="modalMainFee"></span> per year</div>
          <div><strong>Hostel Fees:</strong> ₹1,60,000 per year</div>
        </div>
        <div class="highlight-box d-flex ">
          <p><strong>Special Scholarship Package if Student Opts Hostel:</strong> <span id="modalPackageFee"></span> per year
          <br>(Tuition: <span id="modalDiscountedTuition"></span> + Hostel: ₹1,60,000)</p>
        </div>
        <p class="scholarship-amount mt-3" id="modalScholarshipContainer">
         <strong>Scholarship Amount:</strong>  <span id="modalScholarship"></span> per year
        </p>
        <hr>
        <p id="modalDescription"></p>
        <p> <strong>Note:</strong><span class="note text-muted"> Tuition Fee to be Paid Per Semester </span></p>
      </div>
    </div>
  </div>
</div>