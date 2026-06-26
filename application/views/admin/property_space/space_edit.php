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
            <h4 class="page-title pull-left">Update Property Space</h4>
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
               <h4 class="header-title">Update Property Space
                  <a href="<?= admin_url(); ?>propertyspace" class="btn btn-danger float-right">Back</a>
               </h4>
               <?php 
                  echo form_open_multipart(admin_url().'propertyspace/editproperty', array('method'=>'post','name'=>'form1', 'id'=>'form1','class'=>'form-frame', 'autocomplete'=>"off"));
                  ?>
                  <input type="hidden" value="<?php echo $propertyspaceInfo->id; ?>" name="id" id="id" />
               <div class="form-group">
                  <label for="property_id" class="col-form-label">Select Property</label>
                  <select name="property_id" id="property_id" class="form-control" required>
                     <option value="">Select Property</option>

                     <?php if (!empty($properties)) { 
                           foreach ($properties as $prop) { 
                              $selected = ($prop->id == $propertyspaceInfo->property_id) ? 'selected' : '';
                     ?>
                           <option value="<?= $prop->id; ?>" <?= $selected; ?>>
                              <?= $prop->property_type; ?>
                           </option>
                     <?php 
                           } 
                     } 
                     ?>
                  </select>
               </div>
               <div class="form-group">
                  <label for="property_title" class="col-form-label"> Title</label>
                  <input class="form-control" type="text" name="property_title" id="property_title" value="<?php echo $propertyspaceInfo->property_title; ?>">
               </div>
                <div class="form-group">
                  <label for="property_price" class="col-form-label">Property Price </label>
                  <input class="form-control" type="number" name="property_price" id="property_title" value="<?php echo $propertyspaceInfo->property_price; ?>">
               </div>
                <div class="form-group">
                  <label for="property_address" class="col-form-label">Property Address<Address></Address> </label>
                  <input class="form-control" type="text" name="property_address" id="property_address" value="<?php echo $propertyspaceInfo->property_address; ?>">
               </div>
                <div class="form-group">
                    <label for="image">Image</label><span class="text-red">*</span>
                    <input type="button" class="form-control image-preview-filename" value="<?php echo set_value('property_image', $propertyspaceInfo->property_image); ?>" disabled="disabled">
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
                    <?php if(!empty($propertyspaceInfo->property_image)) { ?>
                        <img src="<?php echo base_url('uploads/property_space/'.$propertyspaceInfo->property_image); ?>" width="150" height="100">
                    <?php } else { ?>
                        <td class="text-center"><img src="<?php echo assets_url(); ?>uploads/blank.jpg" width="100" height="100"></td>
                    <?php } ?>
               </div>
                <div class="form-group">
                  <label for="total_bathrooms" class="col-form-label">Total Bathrooms </label>
                  <input class="form-control" type="number" name="total_bathrooms" id="total_bathrooms" value="<?php echo $propertyspaceInfo->total_bathrooms; ?>">
               </div>
               <div class="form-group">
                  <label for="total_area" class="col-form-label">Total Area </label>
                  <input class="form-control" type="text" name="total_area" id="total_area" value="<?php echo $propertyspaceInfo->total_area; ?>" >
               </div>
                <div class="form-group">
                  <label for="total_bedrooms" class="col-form-label">Total BedRooms </label>
                  <input class="form-control" type="number" name="total_bedrooms" id="total_bedrooms" value="<?php echo $propertyspaceInfo->total_bedrooms; ?>" >
               </div>
               <div class="form-group">
                  <label for="total_floor" class="col-form-label">Total Floor </label>
                  <input class="form-control" type="number" name="total_floor" id="total_floor" value="<?php echo $propertyspaceInfo->total_floor; ?>" >
               </div>
                 <div class="form-group">
                  <label for="total_parkings" class="col-form-label">Total Parkings </label>
                  <input class="form-control" type="number" name="total_parkings" id="total_parkings" value="<?php echo $propertyspaceInfo->total_parkings; ?>">
               </div>
               <div class="form-group">
                    <label for="image">Banner Image</label><span class="text-red">*</span>
                    <input type="button" class="form-control image-preview-filename" value="<?php echo set_value('banner_image', $propertyspaceInfo->banner_image); ?>" disabled="disabled">
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-default image-preview-clear" style="display:none;">
                            <span class="fa fa-remove"></span>Clear
                        </button>
                        <div class="btn btn-primary image-preview-input">
                            <span class="fa fa-repeat"></span>
                            <span class="image-preview-input-title">File Browse</span>
                            <input type="file" accept="banner_image/png,banner_image/jpg, banner_image/jpeg, banner_image/gif" id="banner_image" name="banner_image"/>
                        </div>
                    </span>
                    <?php if(!empty($propertyspaceInfo->banner_image)) { ?>
                        <img src="<?php echo base_url('uploads/property_space/'.$propertyspaceInfo->banner_image); ?>" width="150" height="100">
                    <?php } else { ?>
                        <td class="text-center"><img src="<?php echo assets_url(); ?>uploads/blank.jpg" width="100" height="100"></td>
                    <?php } ?>
               </div>
               <div class="form-group">
                <label for="property_content" class="col-form-label">Property Content</label>
                <textarea name="property_content" id="property_content" class="form-control" rows="5"><?php 
                    echo isset($propertyspaceInfo->property_content) ? html_entity_decode($propertyspaceInfo->property_content) : ''; 
                ?></textarea>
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