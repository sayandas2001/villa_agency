<?php $this->load->view('admin/include/head'); ?>
<style>
   input[type="file"] {
   display: block;
   }
   .imageThumb {
   max-height: 75px;
   border: 2px solid;
   padding: 1px;
   cursor: pointer;
   }
   .pip {
   display: inline-block;
   margin: 10px 10px 0 0;
   }
   .img-delete {
   display: block;
   background: #444;
   border: 1px solid black;
   color: white;
   text-align: center;
   cursor: pointer;
   }
   .img-delete:hover {
   background: white;
   color: black;
   }
</style>
<div class="page-title-area">
   <div class="row align-items-center">
      <div class="col-sm-6">
         <div class="breadcrumbs-area clearfix">
            <h4 class="page-title pull-left">New Property</h4>
         </div>
      </div>
      <div class="col-sm-6 clearfix">
         <div class="search-ar pull-right">
         </div>
      </div>
   </div>
</div>
<div class="main-content-inner">
   <div class="row">
      <div class="col-12 mt-5">
         <?php if($this->session->flashdata('error_msg')!=""){ ?>
         <div class="alert alert-danger" role="alert">
            <?php echo $this->session->flashdata('error_msg'); ?>
         </div>
         <?php } ?>
         <div class="card">
            <div class="card-body">
               <h4 class="header-title">Create New Property
                  <a href="<?= admin_url(); ?>property" class="btn btn-danger float-right">Back</a>
               </h4>
               <?php 
                  echo form_open_multipart(admin_url().'property/add', array('method'=>'post','name'=>'form1', 'id'=>'form1','class'=>'form-frame', 'autocomplete'=>"off"));
                  ?>
               <div class="form-group">
                  <label for="property_type" class="col-form-label"> Type </label>
                  <input class="form-control" type="text" name="property_type" id="property_type" >
               </div>
               <div class="form-group">
                  <label for="property_title" class="col-form-label">Property Title </label>
                  <input class="form-control" type="text" name="property_title" id="property_title" >
               </div>
                <div class="form-group">
                  <label for="property_description" class="col-form-label">Property Description </label>
                  <input class="form-control" type="text" name="property_description" id="property_description" >
               </div>
                <div class="form-group">
                  <label for="property_image" class="col-form-label">Property Image </label>
                  <input class="form-control" type="file" name="property_image" id="property_image" >
               </div>
                <div class="form-group">
                  <label for="flat_space" class="col-form-label">Flat Space </label>
                  <input class="form-control" type="text" name="flat_space" id="flat_space" >
               </div>
                <div class="form-group">
                  <label for="total_rooms" class="col-form-label">Total Rooms </label>
                  <input class="form-control" type="number" name="total_rooms" id="total_rooms" >
               </div>
               <div class="form-group">
                  <label for="floor_no" class="col-form-label">Floor No </label>
                  <input class="form-control" type="number" name="floor_no" id="floor_no" >
               </div>
               <div class="form-group">
                  <label for="parking_available" class="col-form-label">Parking Available </label>
                  <input class="form-control" type="text" name="parking_available" id="parking_available" >
               </div>
               <div class="form-group">
                  <label for="payment_type" class="col-form-label">Payment Process </label>
                  <input class="form-control" type="text" name="payment_type" id="payment_type" >
               </div>
               <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4" >Submit</button>
               <a href="<?= admin_url(); ?>property" class="btn btn-danger mt-4 ml-3">Cancel</a>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<!-- main content area end -->
<!-- footer area start-->
<?php $this->load->view('admin/include/footer'); ?>