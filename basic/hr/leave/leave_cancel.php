<?php 
      require_once('../../auth.php');
      require_once('../../config.php'); 
      require_once '../../new_header.php';
      include('../../workflownotif.php');
      include_once('../../approvalmatrixfunction.php');
      require_once('function.php');
      date_default_timezone_set("Asia/Kolkata");
 ?>
 <?php 
       //=========Work Flow Notification============
           $created_on = date('Y-m-d H:i:s');
           $url = "hr/leave/leave_cancel_list_all.php";
           $menuid = getMenuById($con,$url);
           $sessionid = $_SESSION['ERP_SESS_ID'];
           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
           $efqcr = mysqli_query($con, $eqcr);
           $egqcr = mysqli_fetch_object($efqcr);
           $created_by = $egqcr->fullname;
           $stage_no = 0;
           $status = 0;
           $deptid = getdeptid($con,$sessionid);
           $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
           // $notificationmsg = "Leave cancel request by ".$created_by." is waiting for 1st stage approval in your side."; 
       //=========Work Flow Notification============
   if(isset($_POST['tsksbmt']))
   {
       $req_no = mysqli_real_escape_string($con,$_POST['req_no']);
       $unique = date("YmdHis");
       $createdby = $_SESSION['ERP_SESS_ID']; 
       $current_date = date("Y-m-d H:i:s");
       $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

       $sql_insert = mysqli_query($con,"INSERT INTO hr_leave_cancel(lv_app_req,unique_id,created_by,created_on,first_approve_status,stage)VALUES('$req_no','$unique','$createdby','$current_date','0','0')");
       
      $last_id = mysqli_insert_id($con); 

        
   
       if($sql_insert){
        
           if(isset($_POST["check"])){
              $chk = $_POST["check"];
              foreach ($chk as $key => $value) {
                $chk1 = $chk[$key];
                $full = $_POST["check_full$chk1"];
                $first = $_POST["check_1st$chk1"];
                $second = $_POST["check_2nd$chk1"];
                mysqli_query($con,"INSERT INTO hr_chk_lv_cancel(dated,fullday,first_half,second_half,unique_id,cl_lv_app_req)VALUES('$chk1','$full','$first','$second','$unique','$req_no')"); 
              }
              $sql2 = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$last_id', '$createdby', '1', '0', '$current_date','$ip_address')");

              $notificationmsg = " Leave cancel request ".$req_no." is waiting for 1st stage approval in your side.";
              
              saveNotice($con, $last_id, "Leave cancel request", '', "hr/leave/leave_cnl_view.php?view_id=$last_id & req=$req_no", '', $notificationmsg, $reciever, $sessionid, $created_on);
              
            }
            $sql_cnl = mysqli_query($con,"SELECT x.lv_app_req as apreq,x.id AS cid,y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id = y.unique_id AND x.created_by='$createdby' ORDER BY x.id DESC LIMIT 1");
       
           $fetch_cnl = mysqli_fetch_object($sql_cnl);

           $sql_mtch_lv = mysqli_query($con,"SELECT x.*,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id = y.unique_id AND x.created_by='$createdby' AND x.req_no='$fetch_cnl->apreq' AND y.dated='$fetch_cnl->dated'");
           $fetch_mtch_lv = mysqli_fetch_object($sql_mtch_lv);

           if($fetch_mtch_lv->first_approve_status !='1'){
             $sq_upt_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE  unique_id='$fetch_mtch_lv->unique_id'");
               //echo "UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'";
             $sq_upt_status = mysqli_query($con,"UPDATE hr_leave_app SET cncl_status='1',first_approve_status='7' WHERE unique_id='$fetch_mtch_lv->unique_id'");
       
             $sq_upt_self_status = mysqli_query($con,"UPDATE hr_leave_cancel SET self_cnl_status='1' ,first_approve_status='7' WHERE id='$fetch_cnl->cid'");

             $sql2 = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$last_id', '$createdby', '1', '7', '$current_date','$ip_address')");
        
           }
            echo "<script>alert('LEAVE CANCELLATION! Apply Successfully!'); window.location.href='leave_cancel_list_add.php';</script>";
    } else {
        //$msg="Network Error... Kindly Try Again.";
        echo "<script>window.location.href='leave_cancel.php';</script>";
    }
   
   }
  ?>

  <?php 
if(isset($_POST['uptsksbmt'])) { // Code for updating leave details
    $req_no = mysqli_real_escape_string($con, $_POST['req_no']);
    $unique = $_POST["uni"];
    $edit_id =$_GET["edit_id"];
    $createdby = $_SESSION['ERP_SESS_ID']; 
    $current_date = date("Y-m-d H:i:s");
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

    $sql_delete = mysqli_query($con, "DELETE FROM hr_chk_lv_cancel WHERE unique_id='$unique'"); 

    if($sql_delete) {
        if(isset($_POST["check"])) {
            $chk = $_POST["check"];
            foreach ($chk as $key => $value) {
                $chk1 = $chk[$key];
                $full = $_POST["check_full$chk1"];
                $first = $_POST["check_1st$chk1"];
                $second = $_POST["check_2nd$chk1"];
                mysqli_query($con, "INSERT INTO hr_chk_lv_cancel (dated, fullday, first_half, second_half, unique_id, cl_lv_app_req) VALUES ('$chk1', '$full', '$first', '$second', '$unique', '$req_no')"); 
            }
        } 
    $sql_insert = mysqli_query($con,"UPDATE hr_leave_cancel SET first_approve_status='0',stage='0' WHERE id='$edit_id'");

    $notificationmsg = " Leave cancel request ".$req_no." is waiting for 1st stage approval in your side.";
       
      saveNotice($con, $last_id, "Leave cancel request", '', "hr/leave/leave_cnl_view.php?view_id=$edit_id & req=$req_no", '', $notificationmsg, $reciever, $sessionid, $created_on);
      $sql2 = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$edit_id', '$createdby', '1', '0', '$current_date','$ip_address')"); 

        echo "<script>alert('LEAVE CANCELLATION! Apply Successfully Updated!'); window.location.href='leave_cancel_list_add.php';</script>";
    } else {
        //$msg="Network Error... Kindly Try Again.";
        echo "<script>window.location.href='leave_cancel.php';</script>";
    }
}
?>

 
    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Leave Cancel Request
                 <span class="float-right list_icon mt-1">
                     <a href="user_so_details.php?so_type=user_all" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
            </div>
          </div>
          <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="name">Request No1</label>
                            <?php if(isset($_GET['edit_id'])){ ?>
                                <select name="req_no" class="form-control" id="req_no" readonly>
                                    <?php 
                                    $edit_id = mysqli_real_escape_string($con, $_GET['edit_id']);
                                    $sql_edt = mysqli_query($con, "SELECT x.lv_app_req, y.created_on FROM hr_leave_cancel x, hr_leave_app y WHERE x.id='$edit_id' AND x.lv_app_req = y.req_no");
                                    $fch = mysqli_fetch_object($sql_edt);
                                    $cdate1 = date('d-m-Y', strtotime($fch->created_on));
                                    echo '<option value="'.$fch->lv_app_req.'">'.$fch->lv_app_req.'('.$cdate1.')';'</option>';
                                    ?>
                                </select>
                            <?php } else { ?>
                                <select name="req_no" class="form-control select2" id="req_no">
                                    <option value="">SELECT</option>
                                    <?php 
                                    $result = dynamicAccess($con);
                                    $sql = mysqli_query($con,"SELECT req_no, created_on FROM hr_leave_app WHERE from_date > CASE WHEN (SELECT COUNT(*) FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = hr_leave_app.name GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1) > 0 THEN(SELECT LAST_DAY(CONCAT(a.pyear, '-', a.pmonth, '-01')) AS dater FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = hr_leave_app.name ORDER BY b.id DESC LIMIT 1) ELSE '2021-01-01' END AND first_approve_status != '2' AND reapply_status != '1' AND created_by = '$_SESSION[ERP_SESS_ID]';");
                                    while($fetch = mysqli_fetch_object($sql)){
                                        $cdate = date('d-m-Y', strtotime($fetch->created_on));
                                    ?>
                                        <option value="<?php echo $fetch->req_no;?>"><?php echo $fetch->req_no .'('. $cdate .')'; ?></option>
                                    <?php } ?>
                                </select>
                            <?php } ?>
                        </div>
                    </div>

                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <?php 
                            if(isset($_GET['edit_id'])) {
                                $edt_id = mysqli_real_escape_string($con, $_GET['edit_id']);
                                $uni_sql = mysqli_query($con, "SELECT unique_id FROM hr_leave_cancel WHERE id=$edt_id");
                                $uni_fec = mysqli_fetch_object($uni_sql);
                                ?>
                                <input type="hidden" name="uni" value="<?php echo $uni_fec->unique_id; ?>">
                            <?php } ?>
                        </div>
                    </div>
               
                      <div class="clearfix"></div>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="ss"></div>
                      <div class="clearfix"></div>

                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                        <input type="submit" name="<?php if(isset($_GET['edit_id'])){echo "uptsksbmt";} else{echo "tsksbmt";}?>" id="tsksbmt"
                              value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                      </div>
                  </form> 
              </div>
          </div>
      </section>
    </div>
   <?php require_once('../../new_footer.php'); ?>
<script>
   $(function () {
   
   $('.date').datetimepicker({format:'hh:mm A'});
   
   });
</script>

   
   <?php if(isset($_GET['edit_id'])){?>
   <script>
      $(document).ready(function(){
        
            var req = $('#req_no').val();
             var edit = '<?php echo $_GET['edit_id'];?>';
             var uniq = '<?php echo $_GET['uniq'];?>';
        if(req != ''){
      
          $.ajax({
                url:'check_leave_cancel.php',
                data:{req_no:req,edit_id:edit,uniq:uniq},
                type:'POST',
                success:function(bat){
      
                  var cat = $.trim(bat);
                  //alert(cat);
                  $('#ss').html(cat);
                }
      
          });
        }
      });
   </script>
   <?php }else { ?>
   <script>
      $(document).ready(function(){
        $('#req_no').change(function(){
            var req = $(this).val();
      
        if(req != ''){
      
          $.ajax({
                url:'check_leave_cancel.php',
                data:{req_no:req},
                type:'POST',
                success:function(bat){
      
                  var cat = $.trim(bat);
                  //alert(cat);
                  $('#ss').html(cat);
                }
      
          });
        }
        });
        
      });
   </script>
   <?php } ?>

      <script>
         $(document).ready(function(){
           $('#req_no').change(function(){
               var req = $(this).val();
         
           if(req != ''){
         
             $.ajax({
                   url:'check_leave_cancel.php',
                   data:{req_no:req},
                   type:'POST',
                   success:function(bat){
         
                     var cat = $.trim(bat);
                     //alert(cat);
                     $('#ss').html(cat);
                   }
         
             });
           }
           });
           
         });
      </script>
       <!-- Used For Auto Typing Search -->                
         <script type="text/javascript">
            $(document).ready(function () {
                $('#proj').selectize({
                    sortField: 'text'
                });
            });
         </script>   
       <!-- //Used For Auto Typing Search --> 
   
  




