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
            <h4 class="page-title pull-left">Update Property </h4>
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
               <h4 class="header-title">Update Property
                  <a href="<?= admin_url(); ?>property" class="btn btn-danger float-right">Back</a>
               </h4>
               <?php 
                  echo form_open_multipart(admin_url().'property/editproperty', array('method'=>'post','name'=>'form1', 'id'=>'form1','class'=>'form-frame', 'autocomplete'=>"off"));
                  ?>
                  <input type="hidden" value="<?php echo $propertyInfo->id; ?>" name="id" id="id" />
               <div class="form-group">
                  <label for="property_type" class="col-form-label"> Type </label>
                  <input class="form-control" type="text" name="property_type" id="property_type" value="<?php echo $propertyInfo->property_type; ?>">
               </div>
               <div class="form-group">
                  <label for="property_title" class="col-form-label">Property Title </label>
                  <input class="form-control" type="text" name="property_title" id="property_title" value="<?php echo $propertyInfo->property_title; ?>" >
               </div>
                <div class="form-group">
                  <label for="property_description" class="col-form-label">Property Description </label>
                  <input class="form-control" type="text" name="property_description" id="property_description" value="<?php echo $propertyInfo->property_description; ?>" >
               </div>
                 <div class="form-group">
                    <label for="image">Image</label><span class="text-red">*</span>
                    <input type="button" class="form-control image-preview-filename" value="<?php echo set_value('property_image', $propertyInfo->property_image); ?>" disabled="disabled">
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-default image-preview-clear" style="display:none;">
                            <span class="fa fa-remove"></span>Clear
                        </button>
                        <div class="btn btn-primary image-preview-input">
                            <span class="fa fa-repeat"></span>
                            <span class="image-preview-input-title">File Browse</span>
                            <input type="file" accept="property_image/png,property_image/jpg, property_image/jpeg, property_image/gif" id="property_image" name="property_image"/>
                        </div>
                    </span>
                    <?php if(!empty($propertyInfo->property_image)) { ?>
                        <img src="<?php echo base_url('uploads/property/'.$propertyInfo->property_image); ?>" width="150" height="100">
                    <?php } else { ?>
                        <td class="text-center"><img src="<?php echo assets_url(); ?>uploads/blank.jpg" width="100" height="100"></td>
                    <?php } ?>
               </div>
               <div class="form-group">
                  <label for="flat_space" class="col-form-label">Flat Space </label>
                  <input class="form-control" type="text" name="flat_space" id="flat_space" value="<?php echo $propertyInfo->flat_space; ?>"> 
               </div>
                <div class="form-group">
                  <label for="total_rooms" class="col-form-label">Total Rooms </label>
                  <input class="form-control" type="text" name="total_rooms" id="total_rooms" value="<?php echo $propertyInfo->total_rooms; ?>">
               </div>
               <div class="form-group">
                  <label for="floor_no" class="col-form-label">Floor No </label>
                  <input class="form-control" type="text" name="floor_no" id="floor_no" value="<?php echo $propertyInfo->floor_no; ?>">
               </div>
               <div class="form-group">
                  <label for="parking_available" class="col-form-label">Parking Available </label>
                  <input class="form-control" type="text" name="parking_available" id="parking_available" value="<?php echo $propertyInfo->parking_available; ?>" >
               </div>
               <div class="form-group">
                  <label for="payment_type" class="col-form-label">Payment Process </label>
                  <input class="form-control" type="text" name="payment_type" id="payment_type" value="<?php echo $propertyInfo->payment_type;?>" >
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