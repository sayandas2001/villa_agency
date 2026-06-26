<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- <title><?php echo $page_title; ?></title> -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- <link rel="shortcut icon" type="image/png" href="assets/images/icon/favicon.ico"> -->
   

    <link rel="stylesheet" href="<?php echo assets_url(); ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>admin/css/themify-icons.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>admin/css/metisMenu.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>owl-carousel/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>sweetalert/sweetalert2.min.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>admin/css/slicknav.min.css">
    <!-- others css -->
    <link rel="stylesheet" href="<?php echo assets_url(); ?>admin/css/typography.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>admin/css/default-css.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>admin/css/styles.css">
    <link rel="stylesheet" href="<?php echo assets_url(); ?>admin/css/responsive.css">

    <!-- others js -->
    <script type="text/javascript" src="<?php echo assets_url(); ?>admin/ckeditor/ckeditor.js"></script>
    <script type="text/javascript" src="<?php echo assets_url(); ?>admin/ckfinder/ckfinder.js"></script>
    
</head>

<body>
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <div class="page-container">
        <?php $this->load->view('admin/include/left_nav'); ?>
        <div class="main-content">
            <?php $this->load->view('admin/include/top_header'); ?>
            