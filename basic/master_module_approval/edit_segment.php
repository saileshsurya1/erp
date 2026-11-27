<?php 
   require_once('../auth.php');
   require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
   require_once('../config.php'); 
   require_once('../new_header.php');
   include_once "../erp_reports/all_activity/function.php";
   ?>
<?php 
   // Get-Id
     if(isset($_GET['id'])){
         $id = $_GET['id'];
         $get_data = mysqli_query($con,"SELECT * FROM module_segment WHERE `id` = '$id'");
         $fetch = mysqli_fetch_object($get_data);
     }
   // Update-qry
     if((isset($_POST['unitupdate']))){
       $id = $_REQUEST['id'];
       $prps = $_REQUEST['prps'];
       $updated_by = $_SESSION['ERP_SESS_ID'];// Updated by
       $updated_on = date('Y-m-d H:i:s');// Updated On
       if($update = mysqli_query($con, "UPDATE module_segment SET purpose = '$prps',updated_by = '$updated_by', updated_on = NOW() WHERE `id`='$id'")){
   
         $update_history = mysqli_query($con, "INSERT INTO module_segment_records(segment_id,updated_by,updated_on,status) VALUES('$id','$updated_by',NOW(),'1')");
        if($update_history){
          $module = "Master Data";
          $sub_module = "Module Approval";
          $sub_sub_module = "Segment Creation";
          $sub_sub_sub_module = "";
          $sts_dtls = "Update";
          $ipaddress = $_SERVER['REMOTE_ADDR'];
          $reqbyid = $_SESSION['ERP_SESS_ID'];
          $module_dtls = "master_module_approval/view_segment.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
        }
         $existmsg = "Segment_Updated_Successfully";
         echo"<script>";
         echo"document.location='segment_creation.php?existmsg=".$existmsg."'";
         echo"</script>";
         
       }
     } 
   ?>
<title>Update Segment : Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel tabbed-panel panel-info">
               <div class="clearfix panel-heading px-2">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                     <h4 class="text-center fw-bolder"> Update Segment</h4>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right">
                     <div class="list_icon text-right">
                        <a onClick='javascript:location.href="segment_creation.php"'><i class="fa-solid fa-square-left fa-2xl"></i></a>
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
                                 <label for="uname">SEGMENT NAME:</label>
                                 <input type="text" name="uname" id="uname" class= "form-control uname" autocomplete="off" value="<?php if(isset($_GET['id'])){ echo $fetch->segment_name;}?>" disabled>
                                 <div class="col-md-12" id="errorun" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 11px;" id="unmsg"></strong>
                                 </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                       <label for="purpose">Purpose:</label>
                                 <input type="text" name="prps" id="prps" class= "form-control prps" autocomplete="off" value="<?php if(isset($_GET['id'])){ echo $fetch->purpose;}?>">
                                 <div class="col-md-12" id="errorprps" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 11px;" id="prpsmsg"></strong>
                                 </div>
                                       </div>
                                    </div>
                                 </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                 <input type="submit" name="unitupdate" id="create" value="UPDATE" class="btn btn-success mt-2 mb-2">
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