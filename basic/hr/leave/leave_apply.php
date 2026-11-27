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
           $url = "hr/leave/leave_apply_list_all.php";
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
            
              //=========Work Flow Notification============
   if(isset($_POST['tsksbmt']))//-----------Code for insert leave details.
   {
    if(isset($_POST["check_full"]) || isset($_POST['check_1st']) || isset($_POST['check_2nd'])){
         $name = mysqli_real_escape_string($con,$_POST['name']);
         $srvc_id = mysqli_real_escape_string($con,$_POST['srvc_id']);
         $dept = mysqli_real_escape_string($con,$_POST['dept']);
         $dept_head = mysqli_real_escape_string($con,$_POST['dept_head']);
         $lv_type = mysqli_real_escape_string($con,$_POST['lv_type']);
         $loc_type = mysqli_real_escape_string($con,$_POST['loc_type']);
         $from_date = mysqli_real_escape_string($con,$_POST['from_date']);
         $to_date = mysqli_real_escape_string($con,$_POST['to_date']);
         $lv_duration = mysqli_real_escape_string($con,$_POST['lv_duration']);
         $full_day = mysqli_real_escape_string($con,$_POST['full_day']);
         $half_day = mysqli_real_escape_string($con,$_POST['half_day']);
         $lv_balance = mysqli_real_escape_string($con,$_POST['lv_balance']);
         $lv_apply = mysqli_real_escape_string($con,$_POST['lv_apply']);
         $paid_leave = 0;
         $unpaid_leave = 0;
         $reason_leave = mysqli_real_escape_string($con,$_POST['reason_leave']);
         $type = mysqli_real_escape_string($con,$_POST['type']);// For location type
         $unique = date("YmdHis");
         $createdby =$_SESSION['ERP_SESS_ID']; 
         $current_date = date("Y-m-d H:i:s");
         $mnthlstdt = date("Y-m-t",strtotime($from_date));
         $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
     
         $sql_reqno = mysqli_query($con,"SELECT `req_no` FROM `hr_leave_app` ORDER BY `req_no` DESC LIMIT 1");
         $fetch_reqno = mysqli_fetch_object($sql_reqno);
         if(isset($fetch_reqno->req_no) != ''){
           $req_no = $fetch_reqno->req_no + 1;
         }else{
           $req_no = 1;
         }

         $SESSION =$_SESSION['ERP_SESS_ID'];
         // $sql_reqno1 = mysqli_query($con,"SELECT `date_of_joining` FROM `hr_employee_service_register` WHERE (`ref_id` = 0 AND `emp_name` = '".$SESSION."') OR (`ref_id` <> 0 AND `ref_id` = '".$SESSION."')");

         $sql_reqno1 = mysqli_query($con,"SELECT x.date_of_joining FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND x.emp_name='$SESSION' UNION (SELECT x.date_of_joining FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.id='$SESSION')");

         $fetch_reqno1 = mysqli_fetch_object($sql_reqno1);
         $join_date=date("Y-m-t",strtotime($fetch_reqno1->date_of_joining));

        if($mnthlstdt >= $to_date AND $from_date >= $join_date){
             
           $sql_insert = mysqli_query($con,"INSERT INTO hr_leave_app(name,srvc_id,dept,dept_head,location,lv_type,from_date,to_date,lv_duration,fullday,halfday,lv_balance,t_lv_apply,no_of_paid,no_of_unpaid,res_of_lv,unique_id,type,created_by,created_on,first_approve_status,reapply_status,req_no,stage)VALUES('$name','$srvc_id','$dept','$dept_head','$loc_type','$lv_type','$from_date','$to_date','$lv_duration','$full_day','$half_day','$lv_balance','$lv_apply','$paid_leave','$unpaid_leave','$reason_leave','$unique','$type','$createdby','$current_date','0','0','$req_no','0')");
           $last_id = mysqli_insert_id($con);

           $sql2 = mysqli_query($con, "INSERT INTO `hr_leave_app_history`(`lv_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$last_id', '$createdby', '1', '0', '$current_date','$ip_address')");

           $notificationmsg = " Leave request ".$req_no." is waiting for 1st stage approval in your side.";
           saveNotice($con, $last_id, "Leave Apply", '', "hr/leave/leave_view.php?view_id=$last_id", '', $notificationmsg, $reciever, $sessionid, $created_on);
                  
           if($sql_insert){
            
              if(isset($_POST["check_full"])){
                 $full = $_POST["check_full"];
                 $i=0;
                foreach ($full as $key => $value) {
                   $full = $value;
                
                   $a = explode("#", $full);
                   $full = $a[0];
                   $dated = $a[1];
                   $qry1 = mysqli_query($con,"INSERT INTO hr_chk_leave(dated,fullday,first_half,second_half,unique_id)VALUES('$dated','$full','','','$unique')"); 
                 if($qry1){ $i++;}
                }
              }
              if(isset($_POST['check_1st'])){
                $first_half = $_POST["check_1st"];
                $j=0;
                foreach ($first_half as $key => $value) {
                  $first_half1 =  $value;
                  $a = explode("#",$first_half1);
                  $first_half1 = $a[0];
                  $dated = $a[1];
                  $qry2 = mysqli_query($con,"INSERT INTO hr_chk_leave(dated,fullday,first_half,second_half,unique_id)VALUES('$dated','','$first_half1','','$unique')"); 
                 if($qry2){ $j++;}
                }
              }

              if(isset($_POST['check_2nd'])){
                $second_half = $_POST["check_2nd"];
                $k=0;
                foreach ($second_half as $key => $value) {
              
                  $second_half1 = $value;
                  $a = explode("#",$second_half1);
                  $second_half1 = $a[0];
                  $dated = $a[1];
                  $qry3 = mysqli_query($con,"INSERT INTO hr_chk_leave(dated,fullday,first_half,second_half,unique_id)VALUES('$dated','','','$second_half1','$unique')");
                  if($qry3){ $k++;}
                }
              }
               //$msg = "Data Successfully Added";
               if($i == 0 && $j == 0 && $k == 0){   
                  //then delete basic details of this leave...
                  $deletebsc = mysqli_query($con,"DELETE FROM `hr_leave_app` WHERE `unique_id`='$unique'");
                   $msg = "Data Not Added Successfully.";
               }else{
                 echo "<script>alert('LEAVE Request! Apply Successfully!'); window.location.href='leave_apply_list_add.php';</script>";
               }
           }else{
             $msg="Network Error... Kindly Try Again.";
             //echo "<script>window.location.href='leave_apply.php';</script>";
           }
        }else{
              $msg="You select two different months date. Kindly apply leave separately as per month. OR You enter Date before joining Date";
         }
   }else{
     $msg = "Kindly select any check box.";
       }
 }
  ?>
  <?php 
     if(isset($_POST['uptsksbmt']))//-----------Code for update leave details.
     {
         $name = mysqli_real_escape_string($con,$_POST['name']);
         $srvc_id = mysqli_real_escape_string($con,$_POST['srvc_id']);
         $dept = mysqli_real_escape_string($con,$_POST['dept']);
         $dept_head = mysqli_real_escape_string($con,$_POST['dept_head']);
         $lv_type = mysqli_real_escape_string($con,$_POST['lv_type']);
         $loc_type = mysqli_real_escape_string($con,$_POST['loc_type']);
         $from_date = mysqli_real_escape_string($con,$_POST['from_date']);
         $to_date = mysqli_real_escape_string($con,$_POST['to_date']);
         $lv_duration = mysqli_real_escape_string($con,$_POST['lv_duration']);
         $full_day = mysqli_real_escape_string($con,$_POST['full_day']);
         $half_day = mysqli_real_escape_string($con,$_POST['half_day']);
         $lv_balance = mysqli_real_escape_string($con,$_POST['lv_balance']);
         $lv_apply = mysqli_real_escape_string($con,$_POST['lv_apply']);
         $paid_leave = 0;
         $unpaid_leave = 0;
         $reason_leave = mysqli_real_escape_string($con,$_POST['reason_leave']);
         $type = mysqli_real_escape_string($con,$_POST['type']);
         $unique = date("YmdHis");
         $createdby =$_SESSION['ERP_SESS_ID'];   
         $current_date = date("Y-m-d H:i:s");
         $edit_id = $_GET['edit_id'];
         $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
     
           $sql_update = mysqli_query($con,"UPDATE hr_leave_app SET name='$name', srvc_id='$srvc_id',dept='$dept',dept_head='$dept_head',location='$loc_type',lv_type='$lv_type',from_date='$from_date',to_date='$to_date',lv_duration='$lv_duration',fullday='$full_day',halfday='$half_day',lv_balance='$lv_balance',t_lv_apply='$lv_apply',no_of_paid='$paid_leave',no_of_unpaid='$unpaid_leave',res_of_lv='$reason_leave',type='$type',created_by='$createdby',first_approve_status='0',reapply_status='0',stage='0' WHERE id='$edit_id'");

          $sql2 = mysqli_query($con, "INSERT INTO `hr_leave_app_history`(`lv_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$edit_id', '$createdby', '1', '0', '$current_date','$ip_address')");

        $sql_reqno = mysqli_query($con,"SELECT `req_no` FROM `hr_leave_app` WHERE id = '$edit_id'");
       //echo "SELECT req_no FROM hr_leave_app ORDER BY req_no DESC LIMIT 1";
       $fetch_reqno = mysqli_fetch_object($sql_reqno);

         $notificationmsg = " Leave request ".$fetch_reqno->req_no." is waiting for 1st stage approval in your side.";

        saveNotice($con, $edit_id, "Leave Apply", '', "hr/leave/leave_view.php?view_id=$edit_id", '', $notificationmsg, $reciever, $sessionid, $created_on);
    
         if($sql_update){
           $edt = $_GET['edit_id'];
           $sql_up = mysqli_query($con,"SELECT * FROM hr_leave_app WHERE id='$edt'");
             $fetch_up = mysqli_fetch_object($sql_up);
             $uid=$fetch_up->unique_id;
           
          mysqli_query($con,"DELETE FROM hr_chk_leave WHERE unique_id='$uid'"); 
           if(isset($_POST["check_full"])){
             $full = $_POST["check_full"];
             
              
              foreach ($full as $key => $value) {
             $full = $value;
            
               $a = explode("#", $full);
               $full = $a[0];
               $dated = $a[1];
               
        
            mysqli_query($con,"INSERT INTO hr_chk_leave(dated,fullday,first_half,second_half,unique_id)VALUES('$dated','$full','','','$uid')"); 
            }
          }
          if(isset($_POST['check_1st'])){
            $first_half = $_POST["check_1st"];
            $edt = $_GET['edit_id'];
             $sql_up = mysqli_query($con,"SELECT * FROM hr_leave_app WHERE id='$edt'");
             $fetch_up = mysqli_fetch_object($sql_up);
             $uid=$fetch_up->unique_id;
             
            foreach ($first_half as $key => $value) {
            
             $first_half1 =  $value;
             
                $a = explode("#",$first_half1);
               $first_half1 = $a[0];
               $dated = $a[1];
                
            mysqli_query($con,"INSERT INTO hr_chk_leave(dated,fullday,first_half,second_half,unique_id)VALUES('$dated','','$first_half1','','$uid')"); 
           
       
            }
          }
           if(isset($_POST['check_2nd'])){
              $second_half = $_POST["check_2nd"];
              $edt = $_GET['edit_id'];
             $sql_up = mysqli_query($con,"SELECT * FROM hr_leave_app WHERE id='$edt'");
             $fetch_up = mysqli_fetch_object($sql_up);
             $uid=$fetch_up->unique_id;
             
            foreach ($second_half as $key => $value) {
            
             $second_half1 = $value;
              $a = explode("#",$second_half1);
               $second_half1 = $a[0];
               $dated = $a[1];
                 
             mysqli_query($con,"INSERT INTO hr_chk_leave(dated,fullday,first_half,second_half,unique_id)VALUES('$dated','','','$second_half1','$uid')");  
           
            }
          }
          // $msg = "Data Successfully Updated";
            echo "<script>alert('LEAVE Request! Apply Successfully!');
            window.location.href='leave_apply_list_add.php';</script>";
         }else{
           //$msg="Network Error... Kindly Try Again.";
            echo "<script>window.location.href='leave_apply.php';</script>";
         }
     
     }
  ?>
      <script>
         $(function () {
             $('.date').datetimepicker({format:'hh:mm A'});
         });
      </script>
      <?php
         $result = dynamicAccess($con);
         $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`='$_SESSION[ERP_SESS_ID]' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
          $chkattmnthrw = mysqli_num_rows($chkattmnth);
          $chkattmnthrs = mysqli_fetch_object($chkattmnth);
           if($chkattmnthrw >0)
           {
              $ldt =  $chkattmnthrs->dater;
           }
           else
           {
               $ldt = '2020-12-31';
           }
         
         $disable_date = array();
         $sql_disble_date = mysqli_query($con,"SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$_SESSION[ERP_SESS_ID]' AND x.first_approve_status !='2' AND y.cancel_status !='1' GROUP BY y.dated");
         //echo "SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$_SESSION[ERP_SESS_ID]' GROUP BY y.dated";
         if(mysqli_num_rows($sql_disble_date) > 0){
         while($fetch_disble_date = mysqli_fetch_object($sql_disble_date)){
         $disable_date[] = $fetch_disble_date->dated;
         }
         ?>
      <script>
         $(document).ready(function(){
          var dates = <?php echo json_encode($disable_date);?>;
         
         //alert(dates);
         $('.date1').datetimepicker({format:'YYYY-MM-DD',disabledDates:dates,minDate: new Date('<?php echo $ldt;?>') });
         $('.dateto').datetimepicker({format:'YYYY-MM-DD',disabledDates:dates,minDate: new Date('<?php echo $ldt;?>') });
         
         });
      </script>
      <?php
         }else{
           $disable_date[] = '';
           ?>
      <script>
         $(document).ready(function(){
         
         
         //alert(dates);
         $('.date1').datetimepicker({format:'YYYY-MM-DD', minDate: new Date('<?php echo $ldt;?>') });
         $('.dateto').datetimepicker({format:'YYYY-MM-DD'});
         });
      </script>
      <?php }
         ?>

   </head>
   <script>
      // Form Validation
      $(document).ready(function(){
        
      $("#tsksbmt").click(function(){
        
      var lv_type = $("#lv_type").val();
      var from_date = $("#from_date").val();
      var to_date = $("#to_date").val();
      var reason_leave = $("#reason_leave").val();// Checking for Blank Fields.
      
      if(lv_type ==''){
      //$('#office_name').css("border","2px solid #D3D3D3")
      $('#lv_type').css("border","2px solid #ec1313");
      alert("Please Select Leave Type");
      $('#lv_type').focus();
      return false;
      } 
      
      if(from_date ==''){
          $('#lv_type').css("border","2px solid #D3D3D3");
          $('#from_date').css("border","2px solid #ec1313");
              alert("Please Select From Date");
              $('#from_date').focus();
              return false;
      }
      
      if(to_date ==''){
          $('#lv_type,#from_date').css("border","2px solid #D3D3D3");
          $('#to_date').css("border","2px solid #ec1313");
              alert("Please Select To Date");
              $('#to_date').focus();
              return false;
      }
      
      if(reason_leave ==''){
          $('#lv_type,#from_date,#to_date').css("border","2px solid #D3D3D3");
          $('#reason_leave').css("border","2px solid #ec1313");
              alert("Please Enter Reason For Leave");
              $('#program').focus();
              return false;
      }
      
      else {
        return true;
      }
      
      });
      });   
   </script>
   <?php //--------------------------------- Ajax code for duration calculation in edit form.
      if(isset($_GET['edit_id'])){ ?>
         <script type="text/javascript">
            $(document).ready(function(){
                var frmdate1 = $('#from_date').val();
                var todate1 = $('#to_date').val();
                var loc_type1 = $('#loc_type').val();
                var edit = '<?php echo $_GET['edit_id'];?>';
             if(frmdate1 != '' && todate1 != ''){
            
            
              $.ajax({
                url:'check_lv_apply.php',
                data:{frmdate:frmdate1,todate:todate1,loc_type:loc_type1,edit_id:edit},
                type:'POST',
                success:function(bat){
                  var cat = $.trim(bat);
                  //alert(cat);
                  $('#ss').html(cat);
                }
              });
            
              var date1 = new Date(frmdate1);
            var date2 = new Date(todate1);
            
            // To calculate the time difference of two dates
            var Difference_In_Time = date2.getTime() - date1.getTime();
            
            // To calculate the no. of days between two dates
            var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24)+1;
            //alert(Difference_In_Days);
            $('#lv_duration').val(Difference_In_Days+"Days");
             }
             
            });
         </script>
   <?php }else{ //------------------------Ajax code for duration calculation in leave apply form.?>
     <script type="text/javascript">
        $(document).ready(function(){
          $('#from_date,#to_date').blur(function(){
            var frmdate1 = $('#from_date').val();
            var todate1 = $('#to_date').val();
            var loc_type1 = $('#loc_type').val();
         if(frmdate1 != '' && todate1 != ''){
        
        
          $.ajax({
            url:'check_lv_apply.php',
            data:{frmdate:frmdate1,todate:todate1,loc_type:loc_type1},
            type:'POST',
            success:function(bat){
              var cat = $.trim(bat);
              //alert(cat);
              $('#ss').html(cat);
            }
          });
        
          var date1 = new Date(frmdate1);
        var date2 = new Date(todate1);
        
        // To calculate the time difference of two dates
        var Difference_In_Time = date2.getTime() - date1.getTime();
        
        // To calculate the no. of days between two dates
        var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24)+1;
        //alert(Difference_In_Days);
        $('#lv_duration').val(Difference_In_Days+"Days");
         }
          });
        });
     </script>
   <?php }
      ?>
   <?php 
      if(isset($_GET['edit_id'])){
        $edit_id = $_GET['edit_id'];
        $sql_edt = mysqli_query($con,"SELECT * FROM hr_leave_app WHERE id = '$edit_id'");
        $fetch_edt = mysqli_fetch_object($sql_edt);
      }
      ?>

      <?php 
          //--------------------------Fetching data from emoployee service register.
                      
          if(isset($_SESSION['ERP_SESS_ID'])){
          $session_id = $_SESSION['ERP_SESS_ID'];
          
          $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
          $res = mysqli_fetch_object($qry);
          $a = $res->mstr_ref_id;
          if($a == 0){
          
          $ftchfrmsrvc = mysqli_query($con, "SELECT x.id as mstrid, x.fullname,y.id,y.department_id, y.dept_head, y.location_id, z.dept_name, k.lname, k.loc_type, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$session_id'");
          $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
            
          } else {
            
          $ftchfrmsrvc = mysqli_query($con, "SELECT x.id as mstrid, x.fullname,y.id,y.department_id, y.dept_head, y.location_id, z.dept_name, k.lname, k.loc_type, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a'");
          $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
          
          
          }
          
          
          //Fetching leave details.............
          $ftchlvblnc = mysqli_query($con,"SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$mstrdata->id' ORDER BY `id` DESC LIMIT 1");
          $ftchlvblncrs = mysqli_fetch_object($ftchlvblnc);
          $ftchlvblncrw = mysqli_num_rows($ftchlvblnc);
          if($ftchlvblncrw > 0)
          {
                   $timestamp    = date('Y-m-d');
                   $first_dt = date('Y-m-01', $timestamp);
                   $last_dt  = date('Y-m-t', $timestamp);
      
               $ftchfl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y 
                                                     WHERE x.name='$session_id' 
                                                     AND ((x.from_date BETWEEN '$first_dt' AND '$last_dt') OR (x.to_date BETWEEN '$first_dt' AND '$last_dt')) 
                                                     AND x.unique_id=y.unique_id AND y.dated BETWEEN '$first_dt' AND '$last_dt' 
                                                     AND (y.fullday='fullday' OR y.fullday='1' ) 
                                                     AND x.first_approve_status='1' AND y.cancel_status='0'");
               $ftchflrw = mysqli_num_rows($ftchfl);
               $ftchhl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y 
                                                    WHERE x.name='$session_id' AND x.from_date BETWEEN '$first_dt' AND '$last_dt' 
                                                    AND x.unique_id=y.unique_id AND y.dated BETWEEN '$first_dt' AND '$last_dt' 
                                                    AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) 
                                                    AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
              $ftchhlrw = mysqli_num_rows($ftchhl);
              $ttllv = $ftchflrw + $ftchhlrw;
              $lvblnc = $ftchlvblncrs->monthly_ob - $ttllv;
              if($ftchlvblncrs->monthly_ob >= $ttllv)
              {
                  $nopdylv = $ttllv;
                  $nounpdylv = 0;
              }
              else{
                  $nopdylv = $ftchlvblncrs->monthly_ob;
                  $nounpdylv = $ttllv - $ftchlvblncrs->monthly_ob;
              }
              
          }
          else{
              $lvblnc = 0;  
              $nopdylv = 0;
              $nounpdylv = 0;
          }
          
          }
          //query to fetch master data
    ?>
    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Leave Application
                 <span class="float-right list_icon mt-1">
                     <a href="user_so_details.php?so_type=user_all" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
            </div>
          </div>
          <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <?php if(isset($msg)) { echo "<i style=color:#CB391A;><b>".$msg."</b></i>"; } ?>
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="" class="form-control" autocomplete="off"  value="<?php echo $mstrdata->fullname;?>" readonly>
                            <input type="hidden" name="name" class="form-control" autocomplete="off"  value="<?php if(isset($edit_id)){echo $fetch_edt->name;}else{echo $mstrdata->mstrid;}?>" >
                            <input type="hidden" name="srvc_id" class="form-control" autocomplete="off"  value="<?php if(isset($edit_id)){echo $fetch_edt->srvc_id;}else{echo $mstrdata->id;}?>" >
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="name">Department</label>
                            <input type="text" name="" class="form-control" autocomplete="off"  value="<?php echo $mstrdata->dept_name;?>" readonly>
                            <input type="hidden" name="dept" class="form-control" autocomplete="off"  value="<?php if(isset($edit_id)){echo $fetch_edt->dept;}else{echo $mstrdata->department_id;}?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="name">Reporting Person</label>
                            <?php $rpersonid=$mstrdata->reporting_person;
                               $ftchhdname=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$rpersonid'");
                               $ftchhdnamers=mysqli_fetch_object($ftchhdname);?>
                            <input type="text" name="" class="form-control" autocomplete="off"  value="<?php echo $ftchhdnamers->fullname;?>" readonly>
                            <input type="hidden" name="dept_head" class="form-control" autocomplete="off"  value="<?php if(isset($edit_id)){echo $fetch_edt->dept_head;}else{ echo $mstrdata->dept_head;}?>" readonly>
                          </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="taskto">Location</label>
                            <input type="text" name="" class="form-control" id="" autocomplete="off"  value="<?php echo $mstrdata->lname;?>" readonly>
                            <input type="hidden" name="loc_type" class="form-control" id="loc_type" autocomplete="off"  value="<?php if(isset($edit_id)){echo $fetch_edt->location;}else{ echo $mstrdata->location_id;}?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="name">Leave Type</label>
                            <select name="lv_type" class="form-control select2" id="lv_type">
                               <?php
                                  if(isset($edit_id)){
                                    
                                   echo '<option value="'.$fetch_edt->lv_type.'">'.$fetch_edt->lv_type.'<option>';
                                  }
                                  ?>
                               <option value="">SELECT</option>
                               <option value="CL">CL</option>
                            </select>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="taskto">From Date</label>
                              <div class='input-group date1'>
                                 <input type="text" class="form-control" name="from_date" id="from_date" autocomplete="off" value="<?php if(isset($edit_id)){echo $fetch_edt->from_date;}?>" <?php if(isset($edit_id)){echo "readonly";}?>>
                                 <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="taskto">To Date</label>
                          <div class='input-group dateto'>
                             <input type="text" class="form-control" name="to_date" id="to_date" autocomplete="off" value="<?php if(isset($edit_id)){echo $fetch_edt->to_date;}?>" <?php if(isset($edit_id)){echo "readonly";}?>>
                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                             <label for="name">Location Type</label>
                             <input type="text" name="type" id="type" class="form-control" autocomplete="off" value="<?php if(isset($edit_id)){echo $fetch_edt->type;}else{ echo $mstrdata->loc_type;}?>" readonly>
                         </div>
                      </div>

                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="name">Leave Duration</label>
                            <input type="text" name="lv_duration" class="form-control" id="lv_duration" readonly>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="name">Full Day</label>
                            <input type="text" name="full_day" class="form-control" id="full_day" readonly>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                           <label for="name">Half Day</label>
                           <input type="text" name="half_day" class="form-control" id="half_day" readonly>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="name">Leave Balance</label>
                            <input type="text" name="lv_balance" class="form-control"  value="<?php if(isset($lvblnc)){ echo $lvblnc; }else{ echo '0'; } ?>" readonly>
                         </div>
                      </div>

                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="name">Total Leave Apply</label>
                            <input type="text" name="lv_apply" class="form-control" id="lv_apply" readonly>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="name">Reason Of Leave</label>
                            <textarea name="reason_leave" class="form-control" id="reason_leave"><?php if(isset($edit_id)){echo $fetch_edt->res_of_lv;}?></textarea>
                         </div>
                      </div>
                      
                      <div class="clearfix"></div>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="ss"></div>
                      <div class="clearfix"></div>

                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                        <input type="submit" name="<?php if(isset($_GET['edit_id'])){echo "uptsksbmt";} else{echo "tsksbmt";}?>" id="tsksbmt" value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                      </div>
                  </form> 
              </div>
          </div>
      </section>
    </div>
   <?php require_once('../../new_footer.php'); ?>
<script>
   <?php
      if(isset($_REQUEST['uptsksbmt'])){
      ?>
   $(document).ready(function(){
   // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
         //setTimeout(2000); 
   swal("LEAVE!", "Apply Successfully Updated!", "success");
   //alert('hello');
   
   });
   <?php } ?>
</script>


   
  




