<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('function.php'); ?>
<?php 
   if(isset($_POST['tsksbmt']))
   {
       $req_no = mysqli_real_escape_string($con,$_POST['req_no']);
       $unique = date("YmdHis");
       $createdby = $_SESSION['ERP_SESS_ID']; 
       $current_date = date("Y-m-d H:i:s");
   
       // $sql_reqno = mysqli_query($con,"SELECT req_no FROM hr_leave_app ORDER BY req_no DESC LIMIT 1");
       // //echo "SELECT req_no FROM hr_leave_app ORDER BY req_no DESC LIMIT 1";
       // $fetch_reqno = mysqli_fetch_object($sql_reqno);
       // if(isset($fetch_reqno->req_no) != ''){
       //   $req_no = $fetch_reqno->req_no + 1;
       // }else{
       //   $req_no = 1;
       // }
   
     $sql_insert = mysqli_query($con,"INSERT INTO hr_leave_cancel(lv_app_req,unique_id,created_by,created_on)VALUES('$req_no','$unique','$createdby','$current_date')");
       
          //$last_id = mysqli_insert_id($conn);    
   
       if($sql_insert){
        
         if(isset($_POST["check"])){
           $chk = $_POST["check"];
            foreach ($chk as $key => $value) {
              $chk1 = $chk[$key];
           $full = $_POST["check_full$chk1"];
          $first = $_POST["check_1st$chk1"];
          $second = $_POST["check_2nd$chk1"];
          mysqli_query($con,"INSERT INTO hr_chk_lv_cancel(dated,fullday,first_half,second_half,unique_id)VALUES('$chk1','$full','$first','$second','$unique')"); 
         
          }
        }
         $sql_cnl = mysqli_query($con,"SELECT x.lv_app_req,x.id AS cid,y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id = y.unique_id AND x.created_by='$createdby' ORDER BY x.id DESC LIMIT 1");
       
        $fetch_cnl = mysqli_fetch_object($sql_cnl);
        $sql_mtch_lv = mysqli_query($con,"SELECT x.*,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id = y.unique_id AND x.created_by='$createdby' AND x.req_no='$fetch_cnl->lv_app_req' AND y.dated='$fetch_cnl->dated'");
        $fetch_mtch_lv = mysqli_fetch_object($sql_mtch_lv);
        //echo "SELECT x.*,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id = y.unique_id AND x.created_by='$createdby' AND x.req_no='$fetch_cnl->lv_app_req' AND y.dated='$fetch_cnl->dated' AND x.first_approve_status !='1'";
           if($fetch_mtch_lv->first_approve_status !='1'){
   
        $sq_upt_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE  unique_id='$fetch_mtch_lv->unique_id'");
           //echo "UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'";
         $sq_upt_status = mysqli_query($con,"UPDATE hr_leave_app SET cncl_status='1' WHERE unique_id='$fetch_mtch_lv->unique_id'");
   
         $sq_upt_self_status = mysqli_query($con,"UPDATE hr_leave_cancel SET self_cnl_status='1' WHERE id='$fetch_cnl->cid'");
        
           }
         //   elseif($fetch_mtch_lv->first_approve_status =='1'){
   
         //     $sq_upt_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'");
         //   //echo "UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'";
         // $sq_upt_status = mysqli_query($con,"UPDATE hr_leave_app SET cncl_status='1' WHERE unique_id='$fetch_mtch_lv->unique_id'");
   
         // // $sq_upt_self_status = mysqli_query($con,"UPDATE hr_leave_cancel SET self_cnl_status='1' WHERE id='$fetch_cnl->id'");
         //   }
             //$msg = "Data Successfully Added";
             echo "<script>window.location.href='leave_cancel_list.php';</script>";
       }else{
             //$msg="Network Error... Kindly Try Again.";
             echo "<script>window.location.href='leave_cancel.php';</script>";
       }
   
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Leave Application: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- Calendar Date Picker-->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- //Calendar -->
      <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- // Used For Auto Typing Search-->      
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $(function () {
         
         $('.date').datetimepicker({format:'hh:mm A'});
         
         });
      </script>
   </head>
   
   <?php if(isset($_GET['edit_id'])){?>
   <script>
      $(document).ready(function(){
        
            var req = $('#req_no').val();
             var edit = '<?php echo $_GET['edit_id'];?>';
        if(req != ''){
      
          $.ajax({
                url:'check_leave_cancel.php',
                data:{req_no:req,edit_id:edit},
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
   <body>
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
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h4 class="alert-success p-3">Leave Application</h4>
                    </div>
                   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                      <h5 class="text-danger">* Kindly don't refresh the page while assigning the form.</h5>
                   </div>
                   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <span style="float:right;">
                           <button onClick="window.location.href='leave_cancel_list.php'" class="btn btn-warning btn-xs">Back To List</button>
                        </span> 
                   </div>
                </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                     <form name="form" method="post" class="forms-sample">
                        <h5 class="border-bottom fw-bolder">Leave Cancel Apply</h5>                     
                           <!-- Used For Auto Typing Search -->                
                           <script type="text/javascript">
                              $(document).ready(function () {
                                  $('#proj').selectize({
                                      sortField: 'text'
                                  });
                              });
                           </script>   
                           <!-- //Used For Auto Typing Search -->  
                           <div class="form-row">
                              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="name">Request No</label>
                                    <select name="req_no" class="form-control" id="req_no">
                                       <?php if(isset($_GET['edit_id'])){
                                          $sql_edt = mysqli_query($con,"SELECT lv_app_req FROM hr_leave_cancel WHERE id='$_GET[edit_id]'");
                                          $fch = mysqli_fetch_object($sql_edt);
                                          echo'<option value="'.$fch->lv_app_req.'">'.$fch->lv_app_req.'</option>';
                                          }
                                          ?>
                                       <option value="">SELECT</option>
                                       <?php 
                                          $result = dynamicAccess($con);
                                          
                                                   $sql = mysqli_query($con,"SELECT req_no, created_on FROM hr_leave_app WHERE from_date >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=hr_leave_app.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=hr_leave_app.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt)  AND first_approve_status != '2' AND reapply_status != '1' AND created_by='$_SESSION[ERP_SESS_ID]'");
                                                   while($fetch = mysqli_fetch_object($sql)){
                                                                  $cdate = date('Y-m-d', strtotime($fetch->created_on));?>
                                       <option value="<?php echo $fetch->req_no;?>"><?php echo $fetch->req_no .'('. $cdate .')'; ?></option>
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                      
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="ss"></div>
                        <div class="col-lg-12">
                           <?php
                              if(isset($_POST['edit_id'])){}
                              ?>
                           <input type="submit" name="<?php if(isset($_GET['edit_id'])){echo "uptsksbmt";} else{echo "tsksbmt";}?>" id="tsksbmt"
                              value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                        </div>
                     </form>
                  </div>   
               </div>
           </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript --> 
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>
<script>
   <?php
      if(isset($_REQUEST['tsksbmt'])){
      ?>
   $(document).ready(function(){
   // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
         //setTimeout(2000); 
   swal("LEAVE CANCELLATION!", "Apply Successfully Done!", "success");
   //alert('hello');
   
   
   });
   <?php } ?>
</script>
<script>
   <?php
      if(isset($_REQUEST['uptsksbmt'])){
      ?>
   $(document).ready(function(){
   // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
         //setTimeout(2000); 
   swal("LEAVE CANCELLATION!", "Apply Successfully Updated!", "success");
   //alert('hello');
   
   
   });
   <?php } ?>
</script>