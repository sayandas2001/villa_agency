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

   #property_id {
      padding: .375rem .75rem !important;
   }
</style>
<div class="page-title-area">
   <div class="row align-items-center">
      <div class="col-sm-6">
         <div class="breadcrumbs-area clearfix">
            <h4 class="page-title pull-left">New Space</h4>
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
               <h4 class="header-title">Create New Property Space
                  <a href="<?= admin_url(); ?>propertyspace" class="btn btn-danger float-right">Back</a>
               </h4>
               <?php 
                  echo form_open_multipart(admin_url().'propertyspace/add', array('method'=>'post','name'=>'form1', 'id'=>'form1','class'=>'form-frame', 'autocomplete'=>"off"));
                  ?>
                <div class="form-group">
                    <label for="property_id" class="col-form-label">Select Property</label>
                    <select name="property_id" id="property_id" class="form-control" required>
                        <option value=""> Select Property </option>
                        <?php if(!empty($properties)) { ?>
                            <?php foreach($properties as $prop) { ?>
                                <option value="<?= $prop->id; ?>">
                                    <?= $prop->property_type; ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>
               <div class="form-group">
                  <label for="property_title" class="col-form-label">Property Title </label>
                  <input class="form-control" type="text" name="property_title" id="property_title" >
               </div> 
               <div class="form-group">
                  <label for="property_price" class="col-form-label">Property Price </label>
                  <input class="form-control" type="number" name="property_price" id="property_price" >
               </div>
                <div class="form-group">
                  <label for="property_address" class="col-form-label">Property Address<Address></Address> </label>
                  <input class="form-control" type="text" name="property_address" id="property_address" >
               </div>
                <div class="form-group">
                  <label for="property_image" class="col-form-label">Property Image </label>
                  <input class="form-control" type="file" name="property_image" id="property_image" >
               </div>
                <div class="form-group">
                  <label for="total_bathrooms" class="col-form-label">Total Bathrooms </label>
                  <input class="form-control" type="number" name="total_bathrooms" id="total_bathrooms" >
               </div>
                <div class="form-group">
                  <label for="total_area" class="col-form-label">Total Area </label>
                  <input class="form-control" type="text" name="total_area" id="total_area" >
               </div>
                <div class="form-group">
                  <label for="total_bedrooms" class="col-form-label">Total BedRooms </label>
                  <input class="form-control" type="number" name="total_bedrooms" id="total_bedrooms" >
               </div>
                <div class="form-group">
                  <label for="total_floor" class="col-form-label">Total Floor </label>
                  <input class="form-control" type="number" name="total_floor" id="total_floor" >
               </div>
               <div class="form-group">
                  <label for="total_parkings" class="col-form-label">Total Parkings </label>
                  <input class="form-control" type="number" name="total_parkings" id="total_parkings" >
               </div>
               <div class="form-group">
                  <label for="banner_image" class="col-form-label">Banner Image </label>
                  <input class="form-control" type="file" name="banner_image" id="banner_image" >
               </div>
               <div class="form-group">
                  <label for="property_content" class="col-form-label">Property content </label>
                   <textarea class="form-control" id="property_content" name="property_content" rows="4" cols="60">
                   </textarea>
               </div>
               <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4" >Submit</button>
               <a href="<?= admin_url(); ?>propertyspace" class="btn btn-danger mt-4 ml-3">Cancel</a>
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