<section class="py-5">
  <div class="container">
    <div class="row mb-4">
      <div class="col-12 col-md-8">
        <h3 class="lead-head">Leading the Way<br>Our Rankings &amp; Notable Accomplishments</h3>
      </div>
      <div class="col-12 col-md-4"><!-- Button Filters -->
        <div class="mb-4 d-flex gap-2">
          <button class="btn marik-btn-red rounded-pill px-3 py-1 text-white">Recognition <img src="../images/cloud/arrow-right.png" alt="right arrow" /></button>
          <button class="btn marik-btn-red rounded-pill px-3 py-1 text-white">Approvals <img src="../images/cloud/arrow-right.png" alt="right arrow" /></button>
        </div>
      </div>
    </div>
    <div class="row align-items-start">
      <!-- Left Side Image -->
      <div class="col-lg-8 mb-4 mb-lg-0 text-center">
        <img src="../images/common/achievement/nirf.webp" id="activeImage" alt="Active" class="img-fluid">
      </div>

      <!-- Right Side Vertical Slider (Simulated) -->
      <div class="col-lg-4">
        

        <div class="scroll-box" id="sliderList">
          <div class="scroll-item active" data-img="../images/common/achievement/nirf.webp">
            <div class="d-flex align-items-start">
              <img src="../images/common/achievement/nirf.webp" alt="">
              <p class="mb-0 small">Nims University secures a top ranking in NIRF, showcasing excellence in education and research!</p>
            </div>
          </div>
          <div class="scroll-item" data-img="../images/common/achievement/cegr.webp">
            <div class="d-flex align-items-start">
              <img src="../images/common/achievement/cegr.webp" alt="">
              <p class="mb-0 small">Nims University  recognized by CEGR for excellence in education and academic innovation!</p>
            </div>
          </div>
          <div class="scroll-item" data-img="../images/common/achievement/czech.webp">
            <div class="d-flex align-items-start">
              <img src="../images/common/achievement/czech.webp" alt="">
              <p class="mb-0 small">Nims University honored with the prestigious Czech 100 Best Award, recognizing our excellence and global impact!</p>
            </div>
          </div>
          <div class="scroll-item" data-img="../images/common/achievement/naac.webp">
            <div class="d-flex align-items-start">
              <img src="../images/common/achievement/naac.webp" alt="">
              <p class="mb-0 small">Nims University accredited with NAAC, reflecting our commitment to academic excellence and quality education!</p>
            </div>
          </div>
         
          <div class="scroll-item" data-img="../images/common/achievement/qs-i-guage.webp">
            <div class="d-flex align-items-start">
              <img src="../images/common/achievement/qs-i-guage.webp" alt="">
              <p class="mb-0 small">Nims University proudly achieves the prestigious Diamond Rating by QS I-GAUGE, recognizing excellence in education and innovation!</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
.scroll-box {height: 350px;max-height: 350px;min-height: 350px;overflow-y: auto;scroll-behavior: smooth;border-left: 2px solid #ccc;padding-left: 15px;scrollbar-width: none;-ms-overflow-style: none;background-color: #fff;box-shadow: 0 0 15px rgba(0, 0, 0, 0.1); /* ✅ Box Shadow */border-radius: 10px;}
.scroll-box::-webkit-scrollbar {display: none;}
.scroll-item {cursor: pointer;padding: 10px 0;border-bottom: 1px solid #eee;}
.scroll-item.active {font-weight: bold;color: #cf2027;background-color: #f9f9f9;}
.scroll-item img {width: 50px;margin-right: 10px;}
#activeImage {max-width: 100%;border-radius: 10px;box-shadow: 0 0 10px rgba(0,0,0,0.1);}
 </style>
  <script>
  const scrollBox = document.getElementById("sliderList");
  const scrollItems = scrollBox.querySelectorAll(".scroll-item");
  let scrollIndex = 0;
  function scrollToNextItem() {
  const current = scrollItems[scrollIndex];

    // Scroll to current item
    scrollBox.scrollTop = current.offsetTop - scrollBox.offsetTop;

    // Highlight current item
    scrollItems.forEach(i => i.classList.remove("active"));
    current.classList.add("active");

    // Change left image
    document.getElementById("activeImage").src = current.getAttribute("data-img");

    // Move to next
    scrollIndex++;
    if (scrollIndex >= scrollItems.length) {
      scrollIndex = 0; // loop back to top
    }
  }

  // Auto-scroll every 3 seconds
  setInterval(scrollToNextItem, 3000);
</script>
