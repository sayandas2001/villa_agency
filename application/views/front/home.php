
 <?php $this->load->view('front/include/header'); ?>

  <div class="main-banner">
    <div class="owl-carousel owl-banner">
      <?php if (!empty($allbanner)) { ?>
        <?php foreach ($allbanner as $banner) { ?>
          <div class="item" 
              style="background-image: url('<?= base_url('uploads/banner/'.$banner->banner_image); ?>');
                      background-size: cover; background-position: center;">
            <div class="header-text">
              <?php if (!empty($banner->banner_address)) { ?>
                <span class="category"><?= $banner->banner_address; ?></span>
              <?php } ?>
              <h2><?= $banner->banner_title; ?></h2>
            </div>
          </div>
        <?php } ?>
      <?php } else { ?>
        <div class="item" 
            style="background-image: url('<?= base_url('assets/images/default-banner.jpg'); ?>');
                    background-size: cover; background-position: center;">
          <div class="header-text">
            <span class="category">Sample, <em>Location</em></span>
            <h2>No Banners Found</h2>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>

 <div class="featured section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image">
            <img src="<?= base_url('uploads/feature_image/' . $feature_details->feature_image); ?>" alt="">
            <a href="property-details.html"><img src="assets/images/featured-icon.png" alt="" style="max-width: 60px; padding: 0px;"></a>
          </div>
        </div>
          
        <div class="col-lg-5">
        <div class="section-heading">
          <h6>| Featured</h6>
          <h2><?= $feature_details->feature_content; ?></h2>
        </div>

          <div class="accordion" id="accordionExample">
          <?php if (!empty($allfeature)) { 
            $i = 1; 
            foreach ($allfeature as $feature) { 
              $collapseId = "collapse" . $i;
              $headingId = "heading" . $i;
              $showClass = ($i == 1) ? 'show' : '';
              $collapsed = ($i == 1) ? '' : 'collapsed';
          ?>
            <div class="accordion-item">
              <h2 class="accordion-header" id="<?php echo $headingId; ?>">
                <button class="accordion-button <?php echo $collapsed; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>" aria-expanded="true" aria-controls="<?php echo $collapseId; ?>">
                  <?php echo $feature->feature_title; ?>
                </button>
              </h2>
              <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse <?php echo $showClass; ?>" aria-labelledby="<?php echo $headingId; ?>" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  <?php echo $feature->feature_description; ?>
                </div>
              </div>
            </div>
          <?php 
            $i++; 
            } 
          } else { ?>
            <p>No features available.</p>
          <?php } ?>
        </div> 
      </div>

        <div class="col-lg-3">
          <div class="info-table">
            <ul>
              <li>
                <img src="<?= base_url('assets/images/info-icon-01.png'); ?>" alt="" style="max-width: 52px;">
                <h4>250 m2<br><span>Total Flat Space</span></h4>
              </li>
              <li>
                <img src="<?= base_url('assets/images/info-icon-02.png'); ?>" alt="" style="max-width: 52px;">
                <h4>Contract<br><span>Contract Ready</span></h4>
              </li>
              <li>
                <img src="<?= base_url('assets/images/info-icon-03.png'); ?>" alt="" style="max-width: 52px;">
                <h4>Payment<br><span>Payment Process</span></h4>
              </li>
              <li>
                <img src="<?= base_url('assets/images/info-icon-04.png'); ?>" alt="" style="max-width: 52px;">
                <h4>Safety<br><span>24/7 Under Control</span></h4>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div> 


  <div class="video section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Video View</h6>
            <h2>Get Closer View & Different Feeling</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="video-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="video-frame">
            <img src="<?= base_url('assets/images/video-frame.jpg'); ?>" alt="">
            <a href="https://youtube.com" target="_blank"><i class="fa fa-play"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="fun-facts">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="wrapper">
            <div class="row">
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="34" data-speed="1000"></h2>
                   <p class="count-text ">Buildings<br>Finished Now</p>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="12" data-speed="1000"></h2>
                  <p class="count-text ">Years<br>Experience</p>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="24" data-speed="1000"></h2>
                  <p class="count-text ">Awwards<br>Won 2023</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="section best-deal">
  <div class="container">
    <div class="row">
      <div class="col-lg-4">
        <div class="section-heading">
          <h6>| Best Deal</h6>
          <h2>Find Your Best Deal Right Now!</h2>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="tabs-content">
          <div class="row">

            <!-- Navigation Tabs -->
            <div class="nav-wrapper">
              <ul class="nav nav-tabs" role="tablist">
                <?php if (!empty($allproperty)) { ?>
                  <?php 
                  $count = 0;
                  foreach ($allproperty as $property) { 
                    if ($count == 0) {
                      $active = 'active';
                    } else {
                      $active = '';
                    }
                  ?>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link <?= $active; ?>"
                              id="<?= strtolower($property->property_type); ?>-tab"
                              data-bs-toggle="tab"
                              data-bs-target="#<?= strtolower($property->property_type); ?>"
                              type="button" role="tab"
                              aria-controls="<?= strtolower($property->property_type); ?>"
                              aria-selected="<?= ($count == 0 ? 'true' : 'false'); ?>">
                        <?= ucfirst($property->property_type); ?>
                      </button>
                    </li>
                  <?php 
                    $count++;
                  } 
                  ?>
                <?php } else { ?>
                  <li class="nav-item"><button class="nav-link active" type="button">No Property Found</button></li>
                <?php } ?>
              </ul>
            </div>

            <!-- Tab Contents -->
            <div class="tab-content" id="myTabContent">
              <?php if (!empty($allproperty)) { ?>
                <?php 
                $index = 0;
                foreach ($allproperty as $property) { 
                  if ($index == 0) {
                    $show = 'show active';
                  } else {
                    $show = '';
                  }
                ?>
                  <div class="tab-pane fade <?= $show; ?>"
                       id="<?= strtolower($property->property_type); ?>"
                       role="tabpanel"
                       aria-labelledby="<?= strtolower($property->property_type); ?>-tab">

                    <div class="row">
                      <div class="col-lg-3">
                        <div class="info-table">
                          <ul>
                            <li>Total Flat Space <span><?= $property->flat_space; ?> m²</span></li>
                            <li>Floor number <span><?= $property->floor_no; ?></span></li>
                            <li>Number of rooms <span><?= $property->total_rooms; ?></span></li>
                            <li>Parking Available <span><?= ucfirst($property->parking_available); ?></span></li>
                            <li>Payment Process <span><?= ucfirst($property->payment_type); ?></span></li>
                          </ul>
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <?php if (!empty($property->property_image)) { ?>
                          <img src="<?= base_url('uploads/property/' . $property->property_image); ?>" alt="<?= $property->property_title; ?>">
                        <?php } else { ?>
                          <img src="<?= base_url('assets/images/default-property.jpg'); ?>" alt="No image available">
                        <?php } ?>
                      </div>

                      <div class="col-lg-3">
                        <h4><?= $property->property_title; ?></h4>
                        <p><?= $property->property_description; ?></p>
                        <div class="icon-button">
                          <a href="<?= base_url('property/details/' . $property->id); ?>">
                            <i class="fa fa-calendar"></i> Schedule a visit
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php 
                  $index++;
                } 
                ?>
              <?php } else { ?>
                <div class="tab-pane fade show active">
                  <p>No property available at the moment.</p>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

  <div class="properties section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Propertiessss</h6>
            <h2>We Provide The Best Property You Like</h2>
          </div>
        </div>
      </div>
      <div class="row">
      <?php if (!empty($allspace)) { ?>
        <?php foreach ($allspace as $property) { ?>
          <div class="col-lg-4 col-md-6">
            <div class="item">
              <a href="<?= base_url('property/details/'.$property->id); ?>">
                <img src="<?= base_url('uploads/property_space/'.$property->property_image); ?>" alt="">
              </a>
              <span class="category"><?= $property->property_title; ?></span>
              <h6>$<?= $property->property_price; ?></h6>
              <h4>
                <a href="<?= base_url('property/details/'.$property->id); ?>">
                  <?= $property->property_address; ?>
                </a>
              </h4>
              <ul>
                <li>Bedrooms: <span><?= $property->total_bedrooms; ?></span></li>
                <li>Bathrooms: <span><?= $property->total_bathrooms; ?></span></li>
                <li>Area: <span><?= $property->total_area; ?></span></li>
                <li>Floor: <span><?= $property->total_floor; ?></span></li>
                <li>Parking: <span><?= $property->total_parkings; ?></span></li>
              </ul>
              <div class="main-button">
                <a href="<?= base_url('property/details/'.$property->id); ?>">Schedule a visit</a>
              </div>
            </div>
          </div>
        <?php } ?>
      <?php } else { ?>
        <p>No properties found.</p>
      <?php } ?>
    </div>

    </div>
  </div>

  <div class="contact section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Contact Us</h6>
            <h2>Get In Touch With Our Agents</h2>
            <!-- <h2><?= $contactInfo->title; ?></h2>  -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-content">
    <div class="container">
      <div class="row">
       <div class="col-lg-7">
          <div id="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>
          </div>

          <div class="row mt-4">
              <!-- PHONE -->
              <div class="col-lg-6">
                  <div class="item phone">
                      <img src="assets/images/phone-icon.png" alt="" style="max-width: 52px;">
                      <h6>
                          <?= $contactInfo->phone_no; ?><br>
                          <span>Phone Number</span>
                      </h6>
                  </div>
              </div>

              <!-- EMAIL -->
              <div class="col-lg-6">
                  <div class="item email">
                      <img src="assets/images/email-icon.png" alt="" style="max-width: 52px;">    
                      <h6>
                          <?= $contactInfo->email_id; ?><br>
                          <span>Business Email</span>
                      </h6>
                  </div>
              </div>
          </div>
      </div>

        <div class="col-lg-5">
              <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success" 
             style="padding:10px; background:#d4edda; color:#155724; border-radius:5px; margin-bottom:15px;">
            <?= $this->session->flashdata('success'); ?>
        </div>
             <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger" 
                style="padding:10px; background:#f8d7da; color:#721c24; border-radius:5px; margin-bottom:15px;">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>
          <!-- <form id="contact-form" action="" method="post"> -->
          <form id="contact-form" action="<?= base_url('home/addcontact'); ?>" method="post">
  
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <label for="name">Full Name</label>
                  <input type="name" name="name" id="name" placeholder="Your Name..." autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="email">Email Address</label>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your E-mail..." required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="subject">Subject</label>
                  <input type="subject" name="subject" id="subject" placeholder="Subject..." autocomplete="on" >
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="message">Message</label>
                  <textarea name="message" id="message" placeholder="Your Message"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">Send Message</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php $this->load->view('front/include/footer'); ?> 

