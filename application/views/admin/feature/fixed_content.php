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
            <h4 class="page-title pull-left">Update Fixed Feature </h4>
         </div>
      </div>
      <div class="col-sm-6 clearfix">
         <div class="search-ar pull-right"></div>
      </div>
   </div>
</div>

<div class="main-content-inner">
   <div class="row">
      <div class="col-12 mt-5">

         <?php if($this->session->flashdata('success_msg')): ?>
         <div class="alert alert-success" role="alert">
            <?= $this->session->flashdata('success_msg'); ?>
         </div>
         <?php endif; ?>

         <?php if($this->session->flashdata('error_msg')): ?>
         <div class="alert alert-danger" role="alert">
            <?= $this->session->flashdata('error_msg'); ?>
         </div>
         <?php endif; ?>

         <div class="card">
            <div class="card-body">
               <h4 class="header-title">Update Fixed Feature 
                  <a href="<?= admin_url(); ?>dashboard" class="btn btn-danger float-right">Back</a>
               </h4>

               <?php echo form_open_multipart(admin_url() . 'feature/do_edit_featurecontent', [
                     'method' => 'post',
                     'name' => 'form1',
                     'id' => 'form1',
                     'class' => 'form-frame',
                     'autocomplete' => "off"
               ]); ?>

               <input type="hidden" name="content_id" value="<?= !empty($feature_details->id) ? $feature_details->id : ''; ?>">

               <div class="form-group">
                  <label for="feature_content" class="col-form-label">Feature Content </label>
                  <input class="form-control" type="text" name="feature_content"
                     id="feature_content"
                     value="<?= !empty($feature_details->feature_content) ? $feature_details->feature_content : ''; ?>">
               </div>

               <div class="form-group">
                  <label for="feature_image">Feature Image</label>
                  <input type="button" class="form-control image-preview-filename"
                     value="<?= !empty($feature_details->feature_image) ? $feature_details->feature_image : ''; ?>"
                     disabled="disabled">

                  <div class="btn btn-primary image-preview-input mt-2">
                     <span class="fa fa-repeat"></span>
                     <span class="image-preview-input-title">Browse File</span>
                     <input type="file" name="feature_image" id="feature_image" accept="image/*" />
                  </div>

                  <?php if(!empty($feature_details->feature_image)) { ?>
                     <div class="mt-2">
                        <img src="<?= base_url('uploads/feature_image/'.$feature_details->feature_image); ?>" width="150" height="100">
                     </div>
                     <input type="hidden" name="old_msvp_image" value="<?= $feature_details->feature_image; ?>">
                  <?php } else { ?>
                     <div class="mt-2">
                        <img src="<?= base_url('assets/uploads/blank.jpg'); ?>" width="100" height="100">
                     </div>
                  <?php } ?>
               </div>

               <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">Update</button>
               <a href="<?= admin_url(); ?>dashboard" class="btn btn-danger mt-4 ml-3">Cancel</a>

               </form>
            </div>
         </div>
      </div>
   </div>
</div>

<?php $this->load->view('admin/include/footer'); ?>
