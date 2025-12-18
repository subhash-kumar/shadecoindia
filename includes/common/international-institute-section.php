
    <link
      rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
       :root {
        --international-primary: #cf2027;
        --international-primary-light: #ff6b6b;
        --international-primary-dark: #c1121f;
        --international-secondary: #457b9d;
        --international-dark: #1a1a2e;
        --international-darker: #0d0d1a;
        --international-light: #f8f9fa;
        --international-lighter: #ffffff;
        --international-gray: #e9ecef;
        --international-gray-dark: #ced4da;
        --international-border-radius: 16px;
        --international-border-radius-sm: 8px;
        --international-box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        --international-box-shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
        --international-transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --international-transition-fast: all 0.15s ease;
      }

   

      * {
        box-sizing: border-box;
      }

      /* Layout */
      .international-container {
        display: flex;
        height: 60vh !important;
        background-color: var(--international-lighter);
        position: relative;
        overflow: hidden;
      }

      #international-map {
        width: 50%;
        height: 100%;
        background-color: var(--international-gray);
        position: relative;
        z-index: 1;
      }

      .international-info-box {
        width: 50%;
        background-color: var(--international-lighter);
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--international-primary) var(--international-gray);
        /* padding: 2rem; */
        position: relative;
      }

      .international-info-box::-webkit-scrollbar {
        width: 8px;
      }

      .international-info-box::-webkit-scrollbar-track {
        background: var(--international-gray);
        border-radius: 0 var(--international-border-radius-sm)
          var(--international-border-radius-sm) 0;
      }

      .international-info-box::-webkit-scrollbar-thumb {
        background-color: var(--international-primary);
        border-radius: var(--international-border-radius-sm);
        border: 2px solid var(--international-gray);
      }

      /* Map Elements */
      .international-country-label {
        background: var(--international-primary);
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        transform: translate(-50%, 18px);
        cursor: pointer;
        white-space: nowrap;
        box-shadow: var(--international-box-shadow-sm);
        transition: var(--international-transition-fast);
        border: 2px solid white;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
      }

      .international-country-label:hover {
        background: var(--international-primary-dark);
        transform: translate(-50%, 18px) scale(1.05);
        box-shadow: 0 6px 16px rgba(230, 57, 70, 0.3);
      }

      /* Popup Styles - Enhanced */
      .leaflet-popup-content-wrapper {
        background: var(--international-lighter) !important;
        border-radius: var(--international-border-radius) !important;
        box-shadow: var(--international-box-shadow) !important;
        border: none !important;
        padding: 0 !important;
        overflow: hidden !important;
        transition: var(--international-transition) !important;
        backdrop-filter: blur(4px);
        background-color: rgba(255, 255, 255, 0.9) !important;
      }

      .leaflet-popup-content-wrapper:hover {
        transform: translateY(-4px) scale(1.02) !important;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18) !important;
      }

      .leaflet-popup-tip-container {
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1)) !important;
      }

      .leaflet-popup-tip {
        background: var(--international-lighter) !important;
        box-shadow: none !important;
        border: none !important;
        backdrop-filter: blur(4px);
      }

      .leaflet-popup-content {
        width: 400px !important;
        padding: 0 !important;
        margin: 0 !important;
        text-align: center;
      }

      .international-popup-title {
        color: white;
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
        padding: 1rem;
        background: linear-gradient(
          135deg,
          var(--international-primary) 0%,
          var(--international-primary-light) 100%
        );
        position: relative;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }

      .leaflet-container a.leaflet-popup-close-button {
	font-weight:700 !important;
	color: var(--white-color) !important;
	text-shadow: none;
	z-index: 1;
	position: absolute;
	right: -5px !important;
	top: -5px !important;
	width: 30px !important;
	height: 30px !important;
	display: flex;
	align-items: center;
	justify-content: center;
	background: var(--p-color) !important;
	opacity: 1;
	border-radius: 50%;
	position: absolute;
	top: 0;
	right: 0;
	border: none;
	text-align: center;
	width: 24px;
	height: 24px;
	font: 16px/24px Tahoma, Verdana, sans-serif;
	color: #757575;
	text-decoration: none;
	background: transparent;
	}

      .international-popup-title::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 3px;
        background: white;
        border-radius: 3px;
      }

      .international-popup-images {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        padding: 1rem;
        max-height: 300px;
        overflow-y: auto;
      }

      .international-popup-images img {
        width: 100%;
        height: 100px;
        object-fit: contain;
        border-radius: var(--international-border-radius-sm);
        background: white;
        padding: 0.5rem;
        border: 1px solid var(--international-gray);
        transition: var(--international-transition-fast);
        box-shadow: var(--international-box-shadow-sm);
      }

      .international-popup-images img:hover {
        transform: scale(1.03);
        box-shadow: 0 6px 16px rgba(230, 57, 70, 0.2);
        border-color: var(--international-primary-light);
      }

      /* Content Styles */
      .international-header {
  color: var(--international-dark);
  text-align: center;
font-size: clamp(2.5rem, 6vw, 2.5rem);
  font-weight: 800;
  position: relative;
}




      .international-header::after {
        content: "";
        display: block;
        width: 80px;
        height: 4px;
        background: linear-gradient(
          90deg,
          var(--international-primary),
          var(--international-primary-light)
        );
        margin: 1rem auto 0;
        border-radius: 2px;
      }

      .international-country-title {
      padding: 0px 10px;
    margin: auto;
    width: max-content;
    color: white;
    text-align: center;
    margin: 0rem auto;
    font-size: 1.1rem;
    font-weight: 700;
    position: relative;
    background: var(--international-primary);
      }

      /* .international-country-title::after {
        content: "";
        display: block;
        width: 50px;
        height: 3px;
        background: var(--international-primary);
        margin: 0.75rem auto 0;
        border-radius: 3px;
      } */

      /* Logo Grid System */
      .international-logos-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
      
        gap: 0.8rem;
        margin-bottom: 1rem;
        background: #faefef;
        padding: 10px;
      }
/* 
      .international-logos-grid > *:nth-last-child(1):nth-child(odd) {
        grid-column: 1 / -1;
        justify-self: center;
      } */
      .international-logo-card {
        border: 1px solid var(--international-gray);
        border-radius: var(--international-border-radius-sm);
        overflow: hidden;
        transition: var(--international-transition);
        box-shadow: var(--international-box-shadow-sm);
        background: white;
        display: flex;
        flex-direction: column;
        height: 100%;
      }

      .international-logo-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        border-color: var(--international-primary-light);
      }

      .international-logo-card img {
        width: 100%;
        height: auto;
        max-width: 129px;
        /* max-width: 100px; */
        object-fit: contain;
        padding: 1rem;
        background: white;
      }
   .international-para {
  margin: auto;
  padding: 0.75rem;
  max-width: 1100px;
  text-align: center;

  /* background: var(--international-gray); */
font-size: clamp(1.75rem, 5vw, 2.25rem);
  font-weight: 500;
  color: var(--international-dark);
}
.china{margin-top:-8%;}

      .international-logo-card p {
        margin: 0;
        padding: 0.75rem;
        text-align: center;
        background: var(--international-gray);
        font-size: 1.2rem;
        font-weight: 500;
        color: var(--international-dark);
      }
      .international-header {
        color: var(--international-primary);
      }
      /* Animations */
      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: translateY(10px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      @keyframes scaleIn {
        from {
          transform: scale(0.95);
          opacity: 0;
        }
        to {
          transform: scale(1);
          opacity: 1;
        }
      }

      .leaflet-popup {
        animation: scaleIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      }
.leaflet-bottom.leaflet-right {
    display: none;
}
      /* Responsive Design */
      @media (max-width: 992px) {
        .international-container {
          flex-direction: column;
        }

        #international-map,
        .international-info-box {
          width: 100%;
        }

        #international-map {
          height: 50vh;
        }

        .international-info-box {
          height: 50vh;
          padding: 1.5rem;
        }

        .international-header {
          font-size: 2.75rem;
          /* margin-bottom: 2rem; */
        }
      }

      @media (max-width: 768px) {

        .international-logos-grid {
          grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
          gap: 1rem;
        }

          .international-container {
        height: 100vh !important;
      
      }


        .international-logo-card img {
          height: 100px;
          padding: 0.75rem;
        }

        .leaflet-popup-content {
          width: 240px !important;
        }

        .international-para {
          font-size: 1.5rem !important;  
        }
      }


      @media (max-width: 480px) {

        .international-header {
          font-size: 2.5rem;
        }

        .international-country-title {
          font-size: 1.2rem;
        }

        .international-logos-grid {
          grid-template-columns: 1fr 1fr;
        }

        .international-logo-card img {
          height: 80px;
        }

        .international-popup-images {
          grid-template-columns: 1fr;
        }
      }
      .grid-2{
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 1.5rem;
      
        /* gap: 1.5rem; */
        margin-bottom: 2rem;
      }
      .map-heading {
  background-color:rgba(245, 245, 245, 0.87); /* Light gray background */
  padding: 2rem 1rem;
  text-align: center;
  border-radius: 1rem;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
  margin-bottom: 2rem;
}

    </style>
  </head>
  <body>
     <section class="mt-2">
<!-- <div class="map-heading">    
    <h2 class="international-header">Our Global University Partnerships</h2>
    <div class="international-para">We are proud to collaborate with esteemed universities and institutions across the globe to promote academic exchange, research, and international learning opportunities for our students.</div></div>   -->


      <div class="headingStyle2">
        <div class="container">
        <div class="row">  
          <div class="col-md-10 mx-auto text-center mb-4 mt-5">
            <h1>Our Global University Partnerships</h1>

            <p>We are proud to collaborate with esteemed universities and institutions across the globe to promote academic exchange, research, and international learning opportunities for our students.</p>
          </div>
          </div>
          </div>
        </div>
    <div class="international-container">


      <div id="international-map"></div>
      <div class="international-info-box" id="international-info-box">
        <!-- <h3 class="international-header">International Collaborations</h3> -->

        <div style="background: #faefef;">
          <div class="international-country-title">USA</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/USA-2/1.jpg"
                alt="USA"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/USA-2/2.jpg"
                alt="USA"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/USA-2/3.jpg"
                alt="USA"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/USA-2/4.jpg"
                alt="USA"
              />
            </div>
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/USA-2/5.jpg"
                alt="USA"
              />
            </div>
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/USA-2/6.jpg"
                alt="USA"
              />
            </div>
          </div>
        </div>
        <div style="background: #faefef;">
          <div class="international-country-title">Europe</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/1.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/2.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/3.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/4.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/5.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/6.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/7.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/8.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/9.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/10.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/11.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/12.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/13.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/14.png"
                alt="Europe"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Europe-2/15.png"
                alt="Europe"
              />
            </div>
          </div>
        </div>
        
        <!-- <div>
          <div class="international-country-title">United Kingdom</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/UK-2/1.jpg"
                alt="United Kingdom"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/UK-2/2.jpg"
                alt="United Kingdom"
              />
            </div>
          </div>
        </div>
        <div>
          <div class="international-country-title">Australia</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/Australia-2/1.jpg"
                alt="Australia"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/Australia-2/2.jpg"
                alt="Australia"
              />
            </div>
          </div>
        </div>
        <div>
          <div class="international-country-title">Russia</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/Russia-2/1.jpg"
                alt="Russia"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/Russia-2/2.jpg"
                alt="Russia"
              />
            </div>
          </div>
        </div>
       -->

      <div class="grid-2">
        <!-- <div class="each-grid">
    <div class="international-country-title">Philippines</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/Philippines-2/1.jpg"
                alt="Philippines"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/Philippines-2/2.jpg"
                alt="Philippines"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="./../images/international-collaborations/Philippines-2/3.jpg"
                alt="Philippines"
              />
            </div>
          </div>
        </div> -->
            
      
        <div class="each-grid" style="background: #faefef;">
     <div class="international-country-title">Philippines</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Philippines-2/1.jpg"
                alt="philippines"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Philippines-2/2.jpg"
                alt="philippines"
              />
            </div>
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Philippines-2/3.jpg"
                alt="philippines"
              />
            </div>
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Philippines-2/4.jpg"
                alt="philippines"
              />
            </div>
          </div>
        </div>
        <div class="each-grid" style="background: #faefef;">
          <div class="international-country-title">Jordan</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/AMMAN_JORDAN-2/1.jpg"
                alt="Jordan"
              />
            </div>
          </div>
        </div>
<div class="each-grid" style="background: #faefef;">
     <div class="international-country-title">United Kingdom</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/UK-2/1.jpg"
                alt="United Kingdom"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/UK-2/2.jpg"
                alt="United Kingdom"
              />
            </div>
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/UK-2/3.jpg"
                alt="United Kingdom"
              />
            </div>
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/UK-2/4.jpg"
                alt="United Kingdom"
              />
            </div>
          </div>
        </div>
<div class="each-grid" style="background: #faefef;">
     
        <div class="international-country-title">China</div>
        <div class="international-logos-grid">
          <div class="international-logo-card">
            <img
              src="<?php echo $basePath; ?>images/international-collaborations/CHINA-2/1.jpg"
              alt="China"
            />
          </div>
        </div>
        </div>
        <div class="each-grid" style="background: #faefef;">
       <div class="international-country-title">Australia</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Australia-2/1.jpg"
                alt="Australia"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Australia-2/2.jpg"
                alt="Australia"
              />
            </div>
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Australia-2/3.jpg"
                alt="Australia"
              />
            </div>
          </div>
        </div>
        <div class="each-grid" style="background: #faefef;">
      <div class="international-country-title">Russia</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Russia-2/1.jpg"
                alt="Russia"
              />
            </div>

            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Russia-2/2.jpg"
                alt="Russia"
              />
            </div>
          </div>
        </div>

        <div class="each-grid" style="background: #faefef;">
          <div class="international-country-title">Mexico</div>
          <div class="international-logos-grid">
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Mexico-2/1.jpg"
                alt="Mexico"
              />
            </div>
            <div class="international-logo-card">
              <img
                src="<?php echo $basePath; ?>images/international-collaborations/Mexico-2/2.jpg"
                alt="Mexico"
              />
            </div>
          </div>
        </div>
        

        

        <div class="each-grid" style="background: #faefef;">

        <div class="international-country-title">Bangladesh</div>
        <div class="international-logos-grid">
          <div class="international-logo-card">
            <img
              src="<?php echo $basePath; ?>images/international-collaborations/BANGLADESH-2/1.jpg"
              alt="Bangladesh"
            />
          </div>
        </div>
      </div>
        <div class="each-grid">
        <div class="international-country-title">Ecuador</div>
        <div class="international-logos-grid">
          <div class="international-logo-card">
            <img
              src="<?php echo $basePath; ?>images/international-collaborations/ECUADOR-2/1.jpg"
              alt="Ecuador"
            />
          </div>
        </div>
      </div>
              <div class="each-grid" style="background: #faefef;">

        <div class="international-country-title">Kenya</div>
        <div class="international-logos-grid">
          <div class="international-logo-card">
            <img
              src="<?php echo $basePath; ?>images/international-collaborations/Kanya-2/1.jpg"
              alt="Kenya"
            />
          </div>
        </div>
      </div>
  <div class="each-grid" style="background: #faefef;">
     
        <div class="international-country-title">Thailand</div>
        <div class="international-logos-grid">
          <div class="international-logo-card">
            <img
              src="<?php echo $basePath; ?>images/international-collaborations/THAILAND-2/1.jpg"
              alt="Thailand"
            />
          </div>
        </div>
        </div>

            <div class="each-grid" style="background: #faefef;">
        <div class="international-country-title">Uganda</div>
        <div class="international-logos-grid">
          <div class="international-logo-card">
            <img
              src="<?php echo $basePath; ?>images/international-collaborations/UGANDA-2/1.jpg"
              alt="Uganda"
            />
          </div>
        </div>
    </div>

    
        </div>
  
    </section>

    <!-- <h3 class="international-header">International Collaborations</h3> -->

    <!-- </div>
  </div> -->

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

   <script>
  var map = L.map('international-map', {
    zoomControl: true,      // Disable zoom controls
    dragging: true,         // Disable dragging/panning
    touchZoom: false,        // Disable touch zoom
    scrollWheelZoom: false,  // Disable scroll wheel zoom
    doubleClickZoom: false,  // Disable double click zoom
    boxZoom: false,          // Disable box zoom
    keyboard: false,         // Disable keyboard navigation
    tap: false               // Disable mobile tap
  }).setView([20, 0], 2);    // Set initial view (center and zoom level)

  // Add tile layer (base map)
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map);

      const customIcon = L.icon({
        iconUrl: "https://cdn-icons-png.flaticon.com/512/684/684908.png",
        iconSize: [30, 30],
        iconAnchor: [15, 30],
        popupAnchor: [0, -30],
      });

      const countries = [
        {
          name: "USA",
          prefix: "US",
          lat: 38,
          lng: -97,
          images: [
            "../images/international-collaborations/USA-2/1.jpg",
            "../images/international-collaborations/USA-2/2.jpg",
            "../images/international-collaborations/USA-2/3.jpg",
            "../images/international-collaborations/USA-2/4.jpg",
            "../images/international-collaborations/USA-2/5.jpg",
            "../images/international-collaborations/USA-2/6.jpg",
          ],
        },
        {
          name: "Europe",
          prefix: "EU",
          lat: 54,
          lng: 15,
          images: [
            "../images/international-collaborations/Europe-2/1.png",
            "../images/international-collaborations/Europe-2/2.png",
            "../images/international-collaborations/Europe-2/3.png",
            "../images/international-collaborations/Europe-2/4.png",
            "../images/international-collaborations/Europe-2/5.png",
            "../images/international-collaborations/Europe-2/6.png",
            "../images/international-collaborations/Europe-2/7.png",
            "../images/international-collaborations/Europe-2/8.png",
            "../images/international-collaborations/Europe-2/9.png",
            "../images/international-collaborations/Europe-2/10.png",
            "../images/international-collaborations/Europe-2/11.png",
            "../images/international-collaborations/Europe-2/12.png",
            "../images/international-collaborations/Europe-2/13.png",
            "../images/international-collaborations/Europe-2/14.png",
            "../images/international-collaborations/Europe-2/15.png",
          ],
        },
        {
          name: "Philippines",
          prefix: "PH",
          lat: 12,
          lng: 122,
          images: [
            "../images/international-collaborations/Philippines-2/1.jpg",
            "../images/international-collaborations/Philippines-2/2.jpg",
            "../images/international-collaborations/Philippines-2/3.jpg",
            "../images/international-collaborations/Philippines-2/4.jpg",
          ],
        },
        {
          name: "Japan",
          prefix: "JP",
          lat: 36,
          lng: 138,
          images: ["../images/international-collaborations/Japan-2/1.jpg"],
        },
        {
          name: "United Kingdom",
          prefix: "UK",
          lat: 55,
          lng: -3,
          images: [
            "../images/international-collaborations/UK-2/1.jpg",
            "../images/international-collaborations/UK-2/2.jpg",
            "../images/international-collaborations/UK-2/3.jpg",
            "../images/international-collaborations/UK-2/4.jpg",
          ],
        },
        {
          name: "Australia",
          prefix: "AU",
          lat: -25,
          lng: 133,
          images: [
            "../images/international-collaborations/Australia-2/1.jpg",
            "../images/international-collaborations/Australia-2/2.jpg",
            "../images/international-collaborations/Australia-2/3.jpg",
          ],
        },
        {
          name: "Russia",
          prefix: "RU",
          lat: 61,
          lng: 105,
          images: [
            "../images/international-collaborations/Russia-2/1.jpg",
            "../images/international-collaborations/Russia-2/2.jpg",
          ],
        },
        {
          name: "Mexico",
          prefix: "MX",
          lat: 23,
          lng: -102,
          images: ["../images/international-collaborations/Mexico-2/1.jpg"],
          images: ["../images/international-collaborations/Mexico-2/2.jpg"],
        },
        {
          name: "Jordan",
          prefix: "JD",
          lat: 31,
          lng: 36,
          images: ["../images/international-collaborations/AMMAN_JORDAN-2/1.jpg"],
        },
        {
          name: "Bangladesh",
          prefix: "BD",
          lat: 24,
          lng: 90,
          images: ["../images/international-collaborations/BANGLADESH-2/1.jpg"],
        },
        {
          name: "Ecuador",
          prefix: "EC",
          lat: -1,
          lng: -78,
          images: ["../images/international-collaborations/ECUADOR-2/1.jpg"],
        },
        {
          name: "Kenya",
          prefix: "KE",
          lat: 1,
          lng: 38,
          images: ["../images/international-collaborations/Kanya-2/1.jpg"],
        },
        {
          name: "Thailand",
          prefix: "TH",
          lat: 15,
          lng: 101,
          images: ["../images/international-collaborations/THAILAND-2/1.jpg"],
        },
        {
          name: "Uganda",
          prefix: "UG",
          lat: 1,
          lng: 32,
          images: ["../images/international-collaborations/UGANDA-2/1.jpg"],
        },
      ];

      countries.forEach((country) => {
        const marker = L.marker([country.lat, country.lng], {
          icon: customIcon,
        }).addTo(map);

        // Tooltip on hover (shows country name)
        marker.bindTooltip(country.name, {
          permanent: false,
          direction: "top",
          offset: [0, -10],
          opacity: 0.9,
          className: "international-country-label",
        });

        // Optional: Popup on click with images
        const popupHTML = `
      <div class="international-popup-title">${country.name}</div>
      <div class="international-popup-images">
        ${country.images
          .map((img) => `<img src="${img}" alt="${country.name} image" />`)
          .join("")}
      </div>
    `;

        // Create logo cards section
        const infoBox = document.getElementById("international-info-box");
        const countrySection = document.createElement("div");

      //   countrySection.innerHTML = `
      //   <div class="international-country-title">${country.name}</div>
      //   <div class="international-logos-grid">
      //     ${country.images
      //       .map(
      //         (img) => `
      //       <div class="international-logo-card">
      //         <img src="${img}" alt="${country.name}">
      //       </div>
      //     `
      //       )
      //       .join("")}
      //   </div>
      // `;
        infoBox.appendChild(countrySection);

        marker.bindPopup(popupHTML);
      });

      document.addEventListener('DOMContentLoaded', function() {
    // Select all logo cards
    const logoCards = document.querySelectorAll('.international-logo-card');
    
    // Loop through each logo card
    logoCards.forEach(function(card) {
        // Find the image inside each card
        const img = card.querySelector('img');
        
        if (img) {
            // Make the entire card clickable (better UX than just the image)
            card.style.cursor = 'pointer';
            
            // Add click event to redirect to the target URL
            card.addEventListener('click', function() {
                window.location.href = 'https://www.nimsuniversity.org/international-collaborations.php';
            });
            
            // Optional: Add visual feedback on hover
            img.style.transition = 'transform 0.2s ease';
            card.addEventListener('mouseenter', function() {
                img.style.transform = 'scale(1.05)';
            });
            card.addEventListener('mouseleave', function() {
                img.style.transform = 'scale(1)';
            });
        }
    });
});
    </script>
