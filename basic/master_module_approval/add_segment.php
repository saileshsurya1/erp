<?php 
   require_once('../auth.php');
   require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
   require_once('../config.php'); 
   require_once('../new_header.php');
   include_once "../erp_reports/all_activity/function.php";
   ?>
<?php 
   // Insert-qry
     if((isset($_POST['segsbmt']))){
       $prps = $_POST['prps'];
       $uname = mysqli_real_escape_string($con, $_POST['uname']);
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
   
       $dupcheck = mysqli_query($con, "SELECT * FROM `module_segment`  WHERE segment_name LIKE '%".$_POST['uname']."%'");
       if ((mysqli_num_rows($dupcheck)) > 0) {
         $existmsg = "Segment_Already_Exits.";
         echo"<script>";
         echo"document.location='add_segment.php?existmsg=".$existmsg."'";
         echo"</script>";
         exit;
       } else {
         $insert = mysqli_query($con, "INSERT INTO module_segment(segment_name,purpose,created_on,created_by,updated_by,status) VALUES('$uname','$prps',NOW(),'$created_by','','1')");
        if($insert){
          $last_insert_id = mysqli_insert_id($con);
          $update_history = mysqli_query($con, "INSERT INTO module_segment_records(segment_id,updated_by,updated_on,status) VALUES('$last_insert_id','$created_by',NOW(),'1')");
         
          $module = "Master Data";
          $sub_module = "Module Approval";
          $sub_sub_module = "Segment Creation";
          $sub_sub_sub_module = "";
          $sts_dtls = "Added";
          $ipaddress = $_SERVER['REMOTE_ADDR'];
          $reqbyid = $_SESSION['ERP_SESS_ID'];
          $module_dtls = "master_module_approval/add_segment.php?id=" . $last_insert_id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
        }
         $existmsg = "Segment_Added_Successfully";
         echo"<script>";
         echo"document.location='segment_creation.php?existmsg=".$existmsg."'";
         echo"</script>";
       }
     }
   // Get-Id
     if(isset($_GET['id'])){
       $id = $_GET['id'];
       $get_data = mysqli_query($con,"SELECT * FROM module_segment WHERE `id` = '$id'");
       $fetch = mysqli_fetch_object($get_data);
     }
?>
<title>Add Segment : Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel tabbed-panel panel-info">
               <div class="clearfix panel-heading px-2">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                     <h4 class="text-center fw-bolder"> Add Segment</h4>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right">
                     <div class="list_icon text-right">
                        <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                     </div>
                  </div>
               </div>
               <!-- /.row -->
               <span>
                  <?php if (isset($_GET['existmsg'])) { ?>
                     <script>
                        swal.fire({
                           title: "Already Exist...!",
                           text: "You clicked the button!",
                           icon: "error"
                        });
                     </script>
                  <?php } ?>
               </span>
               <div class="panel-body p0-">
                  <div class="row">
                     <div id="buh" class="tabcontent">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Segment Name:</label>
                                          <input type="text" name="uname" id="uname" class= "form-control uname" autocomplete="off" onfocusout="checkName(this)" >
                                                <div class="col-md-12" id="errorun" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="unmsg"></strong>
                                                </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Purpose:</label>
                                          <input type="text" name="prps" id="prps" class= "form-control prps" autocomplete="off" onfocusout="checkName(this)" onkeypress="return lettersOnly(event)">
                                                <div class="col-md-12" id="errorbuhname" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="buhnamemsg"></strong>
                                                </div>
                                       </div>
                                    </div>
                                 </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="segsbmt" id="create" value="CREATE" class="btn btn-success mr-2">
                                    <!-- Refresh -->
                                    <a href="add_segment.php" type="submit" class="btn btn-info" >REFRESH <span class ="fa fa-refresh"><span></a>
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
   </section>
   <!-- //Body Ends Here -->
</div>
<?php require_once('../new_footer.php'); ?> 
     