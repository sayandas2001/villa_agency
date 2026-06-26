
<?php $this->load->view('front/include/header'); ?> 

   <!-- <div class="page-heading header-text" style="background-image: url('<?= !empty($allproperty) ? base_url('uploads/property/'.$allproperty[0]->property_image) : base_url("assets/images/default.jpg"); ?>'); 'uploads/property/background-size: cover; background-position: center;">  -->
  

  <!-- <div class="page-heading header-text"> -->
    <!-- <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a> / Properties</span>
          <h3>Properties</h3>
        </div>
      </div>
    </div>
  </div>

   <div class="section properties">
    <div class="container">
      <ul class="properties-filter">
        <li>
          <a class="is_active" href="#!" data-filter="*">Show All</a>
        </li>
        <li>
          <a href="#!" data-filter=".sayana">Apartment</a>
        </li>
        <li>
          <a href="#!" data-filter=".str">Villa House</a>
        </li>
        <li>
          <a href="#!" data-filter=".rac">Penthouse</a>
        </li>
      </ul>
      <div class="row properties-box">
        <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items col-md-6 sayana">
          <div class="item">
            <a href="property-details.html"><img src="assets/images/property-01.jpg" alt=""></a>
            <span class="category">Luxury Villa</span>
            <h6>$2.264.000</h6>
            <h4><a href="property-details.html">18 Old Street Miami, OR 97219</a></h4>
            <ul>
              <li>Bedrooms: <span>8</span></li>
              <li>Bathrooms: <span>8</span></li>
              <li>Area: <span>545m2</span></li>
              <li>Floor: <span>3</span></li>
              <li>Parking: <span>6 spots</span></li>
            </ul>
            <div class="main-button">
              <a href="property-details.html">Schedule a visit</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items col-md-6 str">
          <div class="item">
            <a href="property-details.html"><img src="assets/images/property-02.jpg" alt=""></a>
            <span class="category">Luxury Villa</span>
            <h6>$1.180.000</h6>
            <h4><a href="property-details.html">54 New Street Florida, OR 27001</a></h4>
            <ul>
              <li>Bedrooms: <span>6</span></li>
              <li>Bathrooms: <span>5</span></li>
              <li>Area: <span>450m2</span></li>
              <li>Floor: <span>3</span></li>
              <li>Parking: <span>8 spots</span></li>
            </ul>
            <div class="main-button">
              <a href="property-details.html">Schedule a visit</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items col-md-6 sayana rac">
          <div class="item">
            <a href="property-details.html"><img src="assets/images/property-03.jpg" alt=""></a>
            <span class="category">Luxury Villa</span>
            <h6>$1.460.000</h6>
            <h4><a href="property-details.html">26 Mid Street Portland, OR 38540</a></h4>
            <ul>
              <li>Bedrooms: <span>5</span></li>
              <li>Bathrooms: <span>4</span></li>
              <li>Area: <span>225m2</span></li>
              <li>Floor: <span>3</span></li>
              <li>Parking: <span>10 spots</span></li>
            </ul>
            <div class="main-button">
              <a href="property-details.html">Schedule a visit</a>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <ul class="pagination">
            <li><a href="#">1</a></li>
            <li><a class="is_active" href="#">2</a></li>
            <li><a href="#">3</a></li>
            <li><a href="#">>></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>  -->
  
<!-- Page Heading -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <span class="breadcrumb"><a href="<?= base_url(); ?>">Home</a> / Properties</span>
        <h3>Properties</h3>
      </div>
    </div>
  </div>
</div>

<!-- Properties Section -->
<div class="section properties">
  <div class="container">

    <!-- Filter Buttons -->
    <ul class="properties-filter">
      <li>
        <a class="is_active" href="#!" data-filter="*">Show All</a>
      </li>

      <?php foreach($property_types as $type): 
        $cls = strtolower(str_replace(' ', '-', $type->property_type));
      ?>
        <li>
          <a href="#!" data-filter=".<?= $cls; ?>"><?= $type->property_type; ?></a>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="row properties-box">

      <?php foreach($all_spaces as $space):
        $cls = strtolower(str_replace(' ', '-', $space->property_type));
      ?>

      <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items col-md-6 <?= $cls; ?>">
          <div class="item">
            <a href="<?= base_url('property/details/'.$space->id); ?>"><img src="<?= base_url('uploads/property_space/'.$space->property_image); ?>" alt=""></a>
            <span class="category"><?= $space->property_title; ?></span>
            <h6>$<?= number_format($space->property_price); ?></h6>
            <h4><a href="<?= base_url('property/details/'.$space->id); ?>"><?= $space->property_address; ?></a></h4>
            <ul>
              <li>Bedrooms: <span><?= $space->total_bedrooms; ?></span></li>
              <li>Bathrooms: <span><?= $space->total_bathrooms; ?></span></li>
              <li>Area: <span><?= $space->total_area; ?></span></li>
              <li>Floor: <span><?= $space->total_floor; ?></span></li>
              <li>Parking: <span><?= $space->total_parkings; ?></span></li>
            </ul>
            <div class="main-button">
              <a href="<?= base_url('property/details/'.$space->id); ?>">Schedule a visit</a>
            </div>
          </div>
      </div>

      <?php endforeach; ?>

    </div>

    <!-- Pagination -->
    <div class="row">
      <div class="col-lg-12">
        <ul class="pagination">
          <li><a href="#">1</a></li>
          <li><a class="is_active" href="#">2</a></li>
          <li><a href="#">3</a></li>
          <li><a href="#">>></a></li>
        </ul>
      </div>
    </div>

  </div>
</div>


 <?php $this->load->view('front/include/footer'); ?> 
  