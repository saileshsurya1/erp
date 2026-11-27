
<?php 
require_once('../auth.php');
require_once '../new_header.php';
include_once('conditionsformatrix.php');
include_once('functions.php');
include_once('master_functions.php');
include_once('master_intimation_functions.php');
include_once('../download_right_function.php'); 
include_once('../approvalmatrixfunction.php');
?>
<script>
   $(document).ready(function() { 
     startclock ();
   });
  $(document).ready(function(){
    $(".backto-top-menu").click(function(){
      $(".pending-heading").slideToggle("slow");
         if ($('.backto-top-menu i').hasClass('fa-chevron-down')) {

            $('.backto-top-menu i').removeClass('fa-chevron-down').addClass('fa-chevron-up');

         } else {

            $('.backto-top-menu i').removeClass('fa-chevron-up').addClass('fa-chevron-down');

         }
      });
  });
  $(document).ready(function(){
   $(".backto-top-menutwo").click(function(){
    $(".pending-heading-query").slideToggle("slow");
       if ($('.backto-top-menutwo i').hasClass('fa-chevron-down')) {

          $('.backto-top-menutwo i').removeClass('fa-chevron-down').addClass('fa-chevron-up');

       } else {

          $('.backto-top-menutwo i').removeClass('fa-chevron-up').addClass('fa-chevron-down');

       }
    });
  });
  $(document).ready(function(){
      $(".backto-top-menuthree").click(function(){
        $(".pending-heading-intimation").slideToggle("slow");
           if ($('.backto-top-menuthree i').hasClass('fa-chevron-down')) {

              $('.backto-top-menuthree i').removeClass('fa-chevron-down').addClass('fa-chevron-up');

           } else {

              $('.backto-top-menuthree i').removeClass('fa-chevron-up').addClass('fa-chevron-down');

           }
        });
      });
</script>
<style type="text/css">
  .panel-body {
      background: #f4f6f9 !important;
      border: 1px solid #f4f6f9 !important;
    }
     .ten-vertical ul li a {
        padding: 6px 20px;
     }
     .fancy-button {
        background: linear-gradient(to right, #25aae1, #4481eb, #04befe, #3f86ed);
        color: #fff;
        margin: 3px;
        padding: 17px 60px;
        text-align: center;
        background-size: 300% 100%;
        overflow: hidden;
        position: relative;
        box-shadow: 0 5px 15px rgb(0 0 0 / 20%);
        width: 117px;
     }
     .fancy-button:after {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        height: 490%;
        width: 140%;
        color: #fff;
        background: #2467d9;
        -webkit-transition: all .5s ease-in-out;
        transition: all .5s ease-in-out;
        -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
        transform: translateX(-99%) translateY(-13%) rotate(56deg);
     }
     .fancy-button:hover:after{
        -webkit-transform: translateX(-9%) translateY(-25%) rotate(45deg);
        transform: translateX(-9%) translateY(-25%) rotate(45deg);
     }
     .fancy-button span {
        position: relative; 
        z-index: 1;
        color: #fff;
     }
     .btn-vertical {
        background: linear-gradient(to right, #503b8f, #684cb7, #04befe, #3f86ed);
        font-size: 13px;
        color: #fff;
        margin: 3px;
        padding: 17px 60px;
        text-align: center;
        background-size: 300% 100%;
        overflow: hidden;
        position: relative;
        box-shadow: 0 5px 15px rgb(0 0 0 / 20%);
        /*width: 117px;*/
     }

     .btn-vertical:after {
         content: "";
         position: absolute;
         left: 0;
         top: 0;
         height: 538%;
         width: 320%;
         color: #fff;
         background: #2467d9;
         -webkit-transition: all .5s ease-in-out;
         transition: all .5s ease-in-out;
         -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
         transform: translateX(-111%) translateY(-13%) rotate(60deg);
     }
     .btn-vertical span {
        position: relative; 
        z-index: 1;
        color: #fff;
     }
     .p-0{
        padding: 0 !important;
     }
     .mb-2{
        margin-bottom: 0.5rem!important;
     }
     .nav-pills li.active a{
        background: #333 !important;
     }
     .backto-main-menu {
      /*  display: inline-block;
        float: left;*/
        background: hsl(256deg 41% 49%);
        padding: 7px 11px;
        color: #fff;
        cursor: pointer;
        border-radius: 50%;
     }
     /*.approval_topsec {
        position: relative;
     }*/
     .p-1 {
        padding:4px!important;
     }
     .p-2 {
        padding:8px!important;
     }
     .pt-1 {
        padding-top: 4px!important;
     }
     .px-2 {
        padding-right: 8px!important;
        padding-left: 8px!important;
     }
     .py-2 {
        padding-top: 8px!important;
        padding-bottom: 8px!important;
     }
     .backto-top-menu,.backto-top-menutwo {
         position: absolute;
         right: 18px;

         top: 7px;
         display: inline-block;
         float: left;
         background: hsl(256deg 41% 49%);
         padding: 7px 11px;
         color: #fff;
         cursor: pointer;
     }

     .backto-top-menu,.backto-top-menuthree {
         position: absolute;
         right: 18px;

         top: 7px;
         display: inline-block;
         float: left;
         background: hsl(256deg 41% 49%);
         padding: 7px 11px;
         color: #fff;
         cursor: pointer;
     }
     span.badge {
        background-color: #b34747;
     }
     .btn-outline {
      color: #4fbfa8;
      background-color: #ffffff;
      border-color: #4fbfa8;
      font-weight: bold;
      border-radius: 0;
     }
</style>
<!-- /#page-wrapper -->
<div id="page-wrapper">
  <section class="top-sec">
    
  </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

