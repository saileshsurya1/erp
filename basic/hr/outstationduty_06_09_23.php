<?php require_once "../auth.php"; ?>
<?php require_once "../config.php"; ?>
<?php
   //require_once('function.php');
   ?>
<?php if (isset($_POST["outduty"])) {
   $p_name = $_POST["p_name"];
   
   // $cost_center = $_POST['cost_center'];
   
   $location_name = $_POST["location_name"];
   
   $department = $_POST["dept_name"];
   
   $dept_head = $_POST["dept_head"];
   
   $od_type = $_POST["od_type"];
   
   $whr_to_visit = mysqli_real_escape_string($con, $_POST["whr_to_visit"]);
   
   $work_detail = mysqli_real_escape_string($con, $_POST["work_detail"]);
   
   $instructed_by = mysqli_real_escape_string($con, $_POST["instructed_by"]);
   if ($od_type == "Onduty") {
       $intime = date("Y-m-d H:i:s", strtotime($_POST["intimeondutyval"]));
       $intimeon = date("H:i:s", strtotime($_POST["intimeondutyval"]));
       $intimedt = date("Y-m-d", strtotime($_POST["intimeondutyval"]));
   } elseif ($od_type == "Offduty") {
       $intime = date("Y-m-d H:i:s", strtotime($_POST["intimeoffdutyval"]));
   } elseif ($od_type == "Outstation Duty") {
       $intime = date("Y-m-d H:i:s", strtotime($_POST["intimeosval"]));
   } else {
       $intime = date("Y-m-d H:i:s", strtotime($_POST["intimeosval"]));
   }
   
   $dateintime = date("Y-m-d", strtotime($intime));
   if (isset($_POST["estout"])) {
       $estout = date("Y-m-d H:i:s", strtotime($_POST["estout"]));
   } else {
       $estout = "0000-00-00 00:00:00";
   }
   
   //$ofc_intime = $_POST['ofc_intime'];
   
   $outtime = "";
   
   $ofc_outtime = "";
   
   $duration = "";
   
   $authority_to_meet = mysqli_real_escape_string($con, $_POST["auth_person"]);
   
   $addnl_cl = "Pending";
   
   $od_status = "Pending";
   
   //$tl_apprv_cl = 'Pending';
   
   //$hr_apprv_cl = 'Pending';
   
   //$cl_apprv_stus = 'Pending';
   
   $od_apprv_date = "";
   
   //$cl_tl_apprv_date = '';
   
   //$cl_hr_apprv_date = '';
   
   $created_on = date("Y-m-d H:i:s");
   
   $unique_id = date("Ymdhis");
   
   $emp_srvc_reg_id = $_POST["empsrvc_reg_id"];
   
   $ofc_intime = $_POST["ofc_batym"];
   //Checking wheather od already applied or not........
   if ($od_type != "Onduty") {
       //$msg = 'hi';
       $chkfrod = mysqli_query(
           $con,
           "SELECT count(*) as num FROM hr_outstation_duty WHERE p_name='$p_name' AND od_type<>'Onduty' AND '$intime' BETWEEN intime AND outtime AND od_status <> 'Rejected' "
       );
   } else {
       $chkfrod = mysqli_query(
           $con,
           "SELECT count(*) as num FROM hr_outstation_duty WHERE p_name='$p_name' AND ((od_type = 'Offduty' AND date(intime)='$dateintime') OR (od_type = 'Outstation Duty' AND '$intime' BETWEEN intime AND outtime) OR (od_type = 'Onduty' AND date(intime)='$intimedt' AND '$intimeon' BETWEEN time(intime) AND time(outtime))) AND od_status <> 'Rejected' "
       );
   
       // $msg = "SELECT count(*) as num FROM hr_outstation_duty WHERE p_name='$p_name' AND (od_type = 'Offduty' AND date(intime)='$dateintime') OR (od_type = 'Outstation Duty' AND '$intime' BETWEEN intime AND outtime) OR (od_type = 'Onduty' AND date(intime)='$intimedt' AND '$intimeon' BETWEEN time(intime) AND time(outtime)) AND od_status <> 'Rejected' ";
   }
   $chkfrodrs = mysqli_fetch_object($chkfrod);
   
   if ($chkfrodrs->num <= 0) {
       $query = "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,outtime_status,attendance_outtime,estimateouttime) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofc_intime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','','','$estout')";
       //echo "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,outtime_status) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofc_intime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','')";
       $sql = mysqli_query($con, $query);
       //echo mysqli_error($con);
   
       if ($sql) {
           echo "<script>window.location.href = 'mngoutstation.php';</script>";
   
           //$msg="Out Station Duty Added Successfully.";
       } else {
           echo "<script>window.location.href = 'mngoutstation.php';</script>";
           //$msg = "Out Station Duty Already Addded.";
       }
   } else {
       $msg = "OD time already exist in this date";
   }
   } ?>
<?php if (isset($_POST["upoutduty"])) {
   $id = $_GET["id"];
   $otype = $_POST["od_type"];
   $intimedt = $_POST["intimeosval"];
   $indt = date("Y:m:d", strtotime($_POST["intimeosval"]));
   $p_name = $_POST["p_name"];
   
   if ($otype == "Outstation Duty") {
       $outtime = date("Y-m-d H:i:s", strtotime($_POST["outtimeos"]));
       $outdt = date("Y-m-d", strtotime($_POST["outtimeos"]));
       $chkpunch = mysqli_query(
           $con,
           "SELECT COUNT(*) AS num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$p_name' AND `pdate` BETWEEN '$indt' AND '$outdt' AND `in_app_status` IN('1','3')"
       );
       $chkpunchrs = mysqli_fetch_object($chkpunch);
       $count = $chkpunchrs->num;
   } else {
       $odate = $_POST["outdate"];
       $odtime = date("H:i:s", strtotime($_POST["outtime"]));
       $outtime = $odate . " " . $odtime;
       $count = 0;
   }
   
   if ($count <= 0) {
       $ofc_outtime = $_POST["ofc_outtym"];
   
       $duration = $_POST["duration"];
       //echo "UPDATE hr_outstation_duty SET outtime='$outtime', ofc_outtime = '$ofc_outtime', duration = '$duration', outtime_status='Pending' WHERE id=".$id;
       $upqry =
           "UPDATE hr_outstation_duty SET outtime='$outtime', ofc_outtime = '$ofc_outtime', duration = '$duration', outtime_status='Pending' WHERE id=" .
           $id;
   
       $updatesql = mysqli_query($con, $upqry);
   
       if ($updatesql) {
           $msg = "Out Station Duty Updated Successfully.";
   
           echo '<script>window.location.href = "mngoutstation.php?msg10=' .
               $msg .
               '"</script>';
   
           $history = "-2";
       }
   } else {
       $msg = "You have a punch time during this period.";
   
       echo '<script>window.location.href = "mngoutstation.php?msg10=' .
           $msg .
           '"</script>';
   }
   } ?>
<?php if (isset($_GET["id"])) {
   $id = $_GET["id"];
   
   $fetchquery = mysqli_query(
       $con,
       "SELECT x.*,y.fullname, l.lname, d.dept_name FROM `hr_outstation_duty` x, `mstr_emp` y, `hr_location` l, `hr_department` d Where x.`p_name`=y.`id` AND x.`location_id`=l.`id` AND x.`dept_id`= d.`id` AND x.`id`='$id'"
   );
   
   $result = mysqli_fetch_object($fetchquery);
   $indatetime = $result->intime;
   $indate = date("Y-m-d", strtotime($indatetime));
   $intime = date("Y-m-d", strtotime($indatetime));
   
   //echo $result
   if ($result) {
       $dept_hd_id = $result->dept_head_id;
   
       $fetch_sub_query = mysqli_query(
           $con,
           "SELECT z.fullname FROM mstr_emp z WHERE z.id='$dept_hd_id'"
       );
       $fetch_sub_query_res = mysqli_fetch_object($fetch_sub_query);
       $dept_hd_name = $fetch_sub_query_res->fullname;
   }
   } ?>
   <!DOCTYPE html>
   <html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if (isset($_GET["id"])) {
         echo "Update Details :";
         } else {
         echo "Out Station Duty :";
         } ?> : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">
		<!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		<!-- Data tables start-->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
		<!-- sweet alert cdn-->
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.min.css">
		<script src="//cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.all.js"></script>
		<!-- //-->
		<link rel="shortcut icon" href="../images/favicon.png" />
	    <link href="../css/startmin.css" rel="stylesheet">	

        <!--Clock-->
        
        <script src="../js/clock.js" type="text/javascript"></script>
        <script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
        <!--//Clock-->


      <!----Script for history--------------->
      <script>
         if ( window.history.replaceState ) {
               window.history.replaceState( null, null, window.location.href );
           }
      </script>
      <!----Script for .date date time picker--------------->
      <script>
         $(function () {
         
             $('.date').datetimepicker({format:'hh:mm A'});
         
         });
      </script>
      <!----Script for Clock--------------->
      <script>
         $(document).keydown(function(objEvent) {
             if (objEvent.keyCode == 9) {  //tab pressed
                 objEvent.preventDefault(); // stops its action
             }
         })
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
      <style>
    .field_mandatory{
      color:red;
    }
  </style>
      <!----Script for validation--------------->
      <script>
         $(document).ready(function(){
         
         
         
          $("#outduty").click(function(){
         
         var p_name =$("#p_name").val();
         
              var location_name = $("#location_name").val();
         
         var dept = $("#dept_name").val();
         
         var dept_head = $("#dept_head").val();
         
         var od_type = $("#od_type").val();
         
         var whr_to_visit = $("#whr_to_visit").val();
         
         var work_detail = $("#work_detail").val();
         
         var instructed_by = $("#instructed_by").val();
         if(od_type == 'Onduty')
                  {
                      var intime = $("#intimeonduty").val();
                  }
              else if(od_type == 'Offduty')
                  {
                      var intime = $("#intimeoffduty").val();
                  }
              else if(od_type == 'Outstation Duty')
                  {
                      var intime = $("#intimeos").val();
                  }
              else{
                  var intime = $("#intimeos").val();
              }
         
         
         var ofc_intime = $("#ofc_intime").val();
         
         var outtime = $("#outtime").val();
         
         var ofc_outtime = $("#ofc_outtime").val();
         
              var auth_person = $("#auth_person").val();
         
         var addnl_cl = $("#addnl_cl").val();
              
              var odcl_type = $(".od_type").val();
              var est_out = $("#estout").val();
         // if (p_name == ''){
         
         // $('#p_name').css("border","2px solid #ec1313");
         
         // alert("Enter Your Name");
         
         // $('#p_name').focus();
         
         // return false;
         
         // }
         
         // if (cost_center == '') {
         
         // $('#p_name').css("border","1px solid #D3D3D3");
         
         
         
         // $('#cost_center').css("border","2px solid #ec1313");
         
         // alert("Select Cost Center");
         
         // $('#cost_center').focus();
         
         // return false;
         
         
         
         //var aDate = new Date(intime).getTime();
         //var bDate = new Date(today).getTime();
         
         //var time1 = data[1]+' '+data[2];
         //var day = '1/1/1970 '; 
         //var end = "10:00 PM"; //fetch from database i.e hr_timing ...master table
         //diff_in_min = (Date.parse(day + end));
         //console.log(diff_in_min + ' min');   
         // }
         
         //function to convert hours:minutes into minutes...start
         function convertH2M(timeInHour){
         var timeParts = timeInHour.split(":");
         return Number(timeParts[0]) * 60 + Number(timeParts[1]);
         }
         //function to convert hours:minutes into minutes...end
         
         var data = intime.split(" ");
         var date2 = data[0];
         var dt = data[1]+" "+data[2];
         
         var dt11 = moment(dt, ["h:mm A"]).format("HH:mm");//intime time value in number format
         
         var dt1 = convertH2M(dt11);
         
         
         <?php
            $gt_intime = mysqli_query(
                $con,
                "SELECT in_time,out_time FROM hr_timing order by id desc limit 1"
            );
            $ftch_intime = mysqli_fetch_object($gt_intime);
            $res_intime = $ftch_intime->in_time;
            $res_outtime = $ftch_intime->out_time;
            ?>
         var dt22 = moment('<?php echo $res_intime; ?>', ["h:mm A"]).format("HH:mm");
         var dt2 = convertH2M(dt22);
         //var dt2 = moment("01:15 AM", ["h:mm A"]).format("HH:mm"); //converting AM/PM format to number format
         
         var intime_res = intime.slice(11, 19);
         <?php if (isset($_GET["id"])) { ?>
         var dataa = outtime.split(" ");
         var datee2 = dataa[0];
         var odt = dataa[1]+" "+dataa[2];
         
         var odt11 = moment(odt, ["h:mm A"]).format("HH:mm");//intime time value in number format
         var odt22 = moment('<?php echo $res_outtime; ?>', ["h:mm A"]).format("HH:mm");
         
         var odt1 = convertH2M(odt11);
         var odt2 = convertH2M(odt22);
         <?php } ?>
         //var outtime_res = outtime.slice(11, 19);
         //alert(result);
         if (od_type == '') {
         
         $('#od_type').css("border","1px solid #D3D3D3");
         
         $('#od_type').css("border","2px solid #ec1313");
         
         alert("Select OD Type !!!");
         
         $('#od_type').focus();
         
         return false;
         
         }
         if (whr_to_visit == '') {
         
         $('#od_type').css("border","1px solid #D3D3D3");
         
         
         
         $('#whr_to_visit').css("border","2px solid #ec1313");
         
         alert("Enter Where to visit");
         
         $('#whr_to_visit').focus();
         
         return false;
         
         }
         
         if (work_detail == '') {
         
         $('#od_type,#whr_to_visit').css("border","1px solid #D3D3D3");
         
         
         
         $('#work_detail').css("border","2px solid #ec1313");
         
         alert("Enter Work Details");
         
         $('#work_detail').focus();
         
         return false;
         
         }
         
         if (instructed_by == '') {
         
         $('#location_name,#work_detail,#whr_to_visit').css("border","1px solid #D3D3D3");
         
         
         
         $('#instructed_by').css("border","2px solid #ec1313");
         
         alert("Enter Instructed by");
         
         $('#instructed_by').focus();
         
         return false;
         
         }
         
         if (odcl_type == 'Outstation Duty' && est_out == '') {
         
         $('#location_name,#work_detail,#whr_to_visit').css("border","1px solid #D3D3D3");
         
         
         
         $('#est_out').css("border","2px solid #ec1313");
         
         alert("Enter Yout Estimated Out Time.");
         
         $('#est_out').focus();
         
         return false;
         
         }
              
         if (odcl_type == 'Outstation Duty' && est_out == '' && intime < est_out) {
         
         $('#location_name,#work_detail,#whr_to_visit').css("border","1px solid #D3D3D3");
         
         
         
         $('#est_out').css("border","2px solid #ec1313");
         
         alert("Estimated Out Time should be greater than in time.");
         
         $('#est_out').focus();
         
         return false;
         
         }
         
         if (intime == '') {
         
         $('#location_name,#work_detail,#whr_to_visit,#instructed_by').css("border","1px solid #D3D3D3");
         
         
         $('#intime').css("border","2px solid #ec1313");
         
         alert("Enter Intime");
         
         $('#intime').focus();
         
         return false;
         
         }
         
         else if (intime_res == '12:00 AM') {
         //alert("hiiii");
         $('#location_name,#work_detail,#whr_to_visit,#instructed_by').css("border","1px solid #D3D3D3");
         
         
         $('#intime').css("border","2px solid #ec1313");
         
         alert("Choose a Valid Time");
         
         $('#intime').focus();
         
         return false;
         
         }
         
         else if(dt1 >= dt2){
         //alert("ghgh");
         //var a = new Date(10:00 AM);  
         //alert(date2);
         document.getElementById('ofc_batym').value = "After";
         }
         
         else if(dt1 < dt2){
         //alert("hii");
         document.getElementById('ofc_batym').value = "Before"; 
         }
         
         
         if (ofc_intime == '') {
         
         $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime').css("border","1px solid #D3D3D3");
         
         
         $('#ofc_intime').css("border","2px solid #ec1313");
         
         alert("Enter before/after office time");
         
         $('#ofc_intime').focus();
         
         return false;
         
         }
         
         //validate in edit--start---
         <?php if (isset($_GET["id"])) { ?>
         var outtime_res = outtime.slice(11, 19);
         if (outtime == '') {
         
         $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime,#ofc_intime').css("border","1px solid #D3D3D3");
         
         
         $('#outtime').css("border","2px solid #ec1313");
         
         alert("Enter Outtime");
         
         $('#outtime').focus();
         
         return false;
         
         }
         
         else if(outtime_res == '12:00 AM') {
         
         $('#location_name,#work_detail,#whr_to_visit,#instructed_by').css("border","1px solid #D3D3D3");
         
         
         $('#outtime').css("border","2px solid #ec1313");
         
         alert("Choose a Valid Time");
         
         
         $('#outtime').focus();
         
         return false;
         
         }
         else if(odt1 >= odt2){
         
         document.getElementById('ofc_outtym').value = 'After'; 
         
         } else if(odt1 < odt2){
         
         document.getElementById('ofc_outtym').value = 'Before';    
         
         }
         
         if (ofc_outtime == '') {
         
         $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime,#ofc_intime,#outtime').css("border","1px solid #D3D3D3");
         
         
         $('#ofc_outtime').css("border","2px solid #ec1313");
         
         alert("Enter before/after office outtime");
         
         $('#ofc_outtime').focus();
         
         return false;
         
         }
         <?php } ?>
         if (auth_person == '') {
         
         $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime,#ofc_intime,#outtime,#ofc_outtime').css("border","1px solid #D3D3D3");
         
         
         $('#auth_person').css("border","2px solid #ec1313");
         
         alert("Enter the authority to meet");
         
         $('#auth_person').focus();
         
         return false;
         
         }
         
         <?php if (isset($_GET["id"])) { ?>
         if (addnl_cl == '') {
         
         $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime,#ofc_intime,#outtime,#ofc_outtime,#auth_person').css("border","1px solid #D3D3D3");
         
         
         $('#addnl_cl').css("border","2px solid #ec1313");
         
         alert("Enter the authority to meet");
         
         $('#addnl_cl').focus();
         
         return false;
         
         }
         <?php } ?>
         //validate in edit--end---
         
         
         
         // if (outtime < intime ) {
         
         // $('#p_name,#location_name,#auth_person,#work_detail,#intime').css("border","1px solid #D3D3D3");
         
         
         
         // $('#outtime').css("border","2px solid #ec1313");
         
         // alert("OutTime Should be Greater Than InTime ");
         
         // $('#outtime').focus();
         
         // return false;
         
         // }
         
         
         
         else{
         
          return true;
         
         }
         
         });
         
         });
         
      </script>
      <!-------------OUT TIME ----------------------------->
      <?php if (isset($_GET["id"])) {
         if ($result->od_type == "Onduty" || $result->od_type == "Offduty") {
         
             $indate = $result->intime;
             $hours = date("H", strtotime($indate));
             $nexthr = $hours + 1;
             $arrayhrs = range($nexthr, 23);
             $pdt = date("Y-m-d");
             $indt = date('Y-m-d', strtotime($result->intime));
             ?>
      <script>
         $(function () {
         $("#dateonduty").hide();
         $("#dateoffduty").hide();
         $("#dateoutstation").show();
         $("#dateoutstationout").hide();
         var hrsm = <?php echo json_encode($arrayhrs); ?>;
         //alert (hrsm);
         var indt = '<?php echo $indt; ?>';
         var pdt = '<?php echo $pdt; ?>';
         //alert(indt);
         if(indt == pdt){
         $('#datetimepicker2').datetimepicker({
          format:'LT',
          stepping: 5,
          enabledHours: hrsm,
          maxDate: new Date()
         });
         }else{
          $('#datetimepicker2').datetimepicker({
          format:'LT',
          stepping: 5,
          enabledHours: hrsm
         });
         }
         
          });
      </script>
      <?php
         } else {
              ?>
      <script>
         $(function () {
             $("#dateonduty").hide();
             $("#dateoffduty").hide();
             $("#dateoutstation").show();
             $("#dateoutstationout").hide();
             $('#datetimepicker3').datetimepicker({
         
                 <?php if (isset($_GET["id"])) { ?>
               minDate: new Date('<?php echo $result->intime; ?>'),
               maxDate: new Date(),
               <?php } ?>
         
               format:'YYYY-MM-DD LT',
                
              
             });
         
           });
      </script>
      <?php
         }
         } ?>
      <!----Script for sums()--------------->
      <script>
         //$(document).ready(function(){
         function sumin()
         
         {
         var odtyp = document.getElementById('od_type').value;
         if(odtyp == 'Onduty')
         {
             var iTime = document.getElementById('intimeos').value;
         }
         else if(odtyp == 'Offduty')
         {
             var iTime = document.getElementById('intimeos').value;
         }
         else{
             var iTime = document.getElementById('intimeos').value;
         }
         
         var odates = document.getElementById('outdateonoff').value;
         var otimes = document.getElementById('outtimeonoff').value;
         var oTime = odates+' '+otimes;
            //alert(oTime);
         
         /*if (iTime > oTime){
         
           swal({
           text: "OutTime Should be Greater Than InTime",
           customClass: 'swal-height'
         });
           document.getElementById('outtime').value="";
           return false;
           
         }
         
         else {*/
         
         
         let inTime = moment(iTime, 'YYYY-MM-DD hh:mm a');
         
         let outTime = moment(oTime, 'YYYY-MM-DD hh:mm a');
         
         let duration = moment.duration(outTime.diff(inTime));
         
         let diff = duration.format("M [months] d [days] h [hrs] m [min]");
         
         document.getElementById('duration').value = diff;
         
         //}
         }
         //});
      </script>
      <!----Script for sum()--------------->
      <script>
         //$(document).ready(function(){
         function sum()
         {
         var iTime = document.getElementById('intimeos').value;
         //var iTime = document.getElementByClass('intimedate').value;
         //alert(iTime);
         var oTime = document.getElementById('outtime').value;
         //alert(oTime);
         /*if (iTime > oTime){
         
           swal({
           text: "OutTime Should be Greater Than InTime",
           customClass: 'swal-height'
         });
           document.getElementById('outtime').value="";
           return false;
           
         }
         
         else {*/
         
         
         let inTime = moment(iTime, 'YYYY-MM-DD hh:mm a');
         
         let outTime = moment(oTime, 'YYYY-MM-DD hh:mm a');
         
         let duration = moment.duration(outTime.diff(inTime));
         
         let diff = duration.format("M [months] d [days] h [hrs] m [min]");
         
         document.getElementById('duration').value = diff;
         
         //}
         }
         //});
      </script>
      <script>
        //  $(document).ready(function(){
        //  var odtyp = document.getElementById('od_type').value;
        //  if(odtyp == 'Onduty')
        //  {
        //      var iTime = document.getElementById('intimeos').value;
        //  }
        //  else if(odtyp == 'Offduty')
        //  {
        //      var iTime = document.getElementById('intimeos').value;
        //  }
        //  else{
        //      var iTime = document.getElementById('intimeos').value;
        //  }
         
        //  var odates = document.getElementById('outdateonoff').value;
        //  var otimes = document.getElementById('outtimeonoff').value;
        //  var oTime = odates+' '+otimes;
           
         
         
        //  let inTime = moment(iTime, 'YYYY-MM-DD hh:mm a');
         
        //  let outTime = moment(oTime, 'YYYY-MM-DD hh:mm a');
         
        //  let duration = moment.duration(outTime.diff(inTime));
         
        //  let diff = duration.format("M [months] d [days] h [hrs] m [min]");
         
        //  document.getElementById('duration').value = diff;
        //  });
         
      </script>
      <!--<script>
         function sumtotal()
         
         {
         
         
         var fooding = document.getElementById('fooding').value;
         
         var travel = document.getElementById('travel').value;
         
         var lodging = document.getElementById('lodging').value;
         
         var other = document.getElementById('other').value;
         
         
         
         var stotal = +fooding + +travel + +lodging + +other;
         
         document.getElementById('total').value = stotal;
         
         }
         </script>-->
      <!--<script type="text/javascript">
         $(document).ready(function() {
         
             var max         = 5; //Educational  Field
         
             var wrap        = $(".input_fields_wrapidprf"); 
         
             var add         = $(".addidprf_field_button"); 
         
            
         
             var x = 1; 
            var q = 10;
         
             $(add).click(function(e){ 
         
                 e.preventDefault();
         
                 if(x < max){ 
         
                     x++;                                
         
                     
         
                    $(wrap).append('<div id="appendidprf" class="col-lg-12"><div class="col-lg-3"><div class="form-group"><label for="cl_date">Date</label><div class="input-group date" id="datetimepicker9'+q+'"><input type="text" name="cl_date[]" id="cl_date" class="form-control" placeholder="YYYY-MM-DD"  autocomplete="off"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-3"><div class="form-group"><label for="leave_type">Leave Type</label><select name="leave_type" id="leave_type" class="form-control"><option value="">--Select--</option><option value="Halfday">Halfday</option><option value="Fullday">Fullday</option></select></div></div><button class="btn btn-danger btn-xs removeidprf_field" style="margin-top:3px;">X</button></div></div>'); 
         
                 }
                
                $('#datetimepicker1'+q,).datetimepicker({ format:'YYYY-MM-DD',  });
                 q++;
         
             });
         
            
         
             $(wrap).on("click",".removeidprf_field", function(e){ //user click on remove text
         
                 e.preventDefault(); 
         
                 $(this).parent('#appendidprf').remove(); x--;
         
             })
         
         });
         
         </script>-->
      <?php
         //if(isset($_GET['ftchid'])){
         //if(!isset($_GET['id']) && !isset($_GET['hrid'])) {
         
         //$result = dynamicAccess($con);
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
         
         //echo $ldt;
         ?>
      <!-- disable taken dates-->
      <?php
         $sid = $_SESSION["ERP_SESS_ID"];
         $ftechempdtl = mysqli_query(
             $con,
             "SELECT x.location_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name=y.id AND x.emp_name='$sid' UNION (SELECT a.location_id FROM hr_employee_service_register a, mstr_emp b WHERE a.ref_id <> 0 AND b.mstr_ref_id = a.ref_id AND b.id='$sid' )"
         );
         //$ftechempdtlrw = mysqli_num_rows($ftechempdtl);
         $ftechempdtlrs = mysqli_fetch_object($ftechempdtl);
         $holidays = [];
         $sql_common = mysqli_query(
             $con,
             "SELECT y.dated,y.program FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$ftechempdtlrs->location_id' GROUP BY dated"
         );
         
         if (mysqli_num_rows($sql_common) > 0) {
             $cmn = [];
         
             while ($fetch_common = mysqli_fetch_object($sql_common)) {
                 $date = $fetch_common->dated;
                 //$cmn[] = $date;
                 array_push($holidays, $date);
             }
             //print_r($cmn);
         }
         
         $sql_addtional = mysqli_query(
             $con,
             "SELECT dated FROM hr_addional_holidays x,hr_holidays y WHERE y.id = x.holiday_id AND y.office='$ftechempdtlrs->location_id'  GROUP BY dated"
         );
         
         if (mysqli_num_rows($sql_addtional) > 0) {
             $ntf = 1;
             $addtional = [];
         
             while ($fetch_addtional = mysqli_fetch_object($sql_addtional)) {
                 $dated = $fetch_addtional->dated;
                 //$addtional[] = $dated;
                 array_push($holidays, $dated);
             }
             //print_r($cmn);
         }
         
         $maxDate = date("Y-m-d", strtotime($ldt . "+60 days"));
         
         function dateRange(
             $first,
             $last,
             $location,
             $con,
             $step = "+1 day",
             $format = "Y-m-d"
         ) {
             $dates = [];
             $holidays = [];
             $current = strtotime($first);
             $last = strtotime($last);
             while ($current <= $last) {
                 if (date("w", $current) != 0) {
                     $dates[] = date($format, $current);
                 }
                 $current = strtotime($step, $current);
             }
             $sql_common = mysqli_query(
                 $con,
                 "SELECT y.dated FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$location' GROUP BY dated"
             );
             while ($fetch_common = mysqli_fetch_object($sql_common)) {
                 $date = $fetch_common->dated;
         
                 array_push($holidays, $date);
             }
         
             $newDate = array_values(array_diff($dates, $holidays));
             return $newDate;
         }
         $newDates = dateRange($ldt, $maxDate, $ftechempdtlrs->location_id, $con);
         ?>
      <script>
         $(document).ready(function() {
         $("#dateonduty").hide();
         $("#dateoffduty").hide();
         $("#dateoutstation").show();
         $("#dateoutstationout").hide();
         
         
         $('.od_type').on('change', function() {
          var odtype = $(".od_type").val();
         
         if(odtype == 'Onduty'){
          $("#dateonduty").show();
          $("#dateoffduty").hide();
          $("#dateoutstation").hide();
          $("#dateoutstationout").hide();
             
         }
         else if(odtype == 'Offduty')
         {
         $("#dateonduty").hide();
         $("#dateoffduty").show();
         $("#dateoutstation").hide();
         $("#dateoutstationout").hide();
         }
         else{
         $("#dateonduty").hide();
         $("#dateoffduty").hide();
         $("#dateoutstation").show();
         $("#dateoutstationout").show();
         }
         
         });
         });
      </script>
      <script>
         $(document).ready(function() {
         var cmhldates = <?php echo json_encode($holidays); ?>;
         var wrkdates = <?php echo json_encode($newDates); ?>;
         //Date time picker for on duty OD
         $('#ondutydatepicker').datetimepicker({
         
          
         format:'YYYY-MM-DD LT',
         minDate: new Date('<?php echo $ldt; ?>'),
         maxDate: new Date('<?php echo date("Y-m-d");?>'),
         daysOfWeekDisabled: [0],
         disabledDates:cmhldates,
         defaultDate: null
          });
         //Date time picker for off duty OD
         $('#offdutydatepicker').datetimepicker({
         
          
         format:'YYYY-MM-DD LT',
         minDate: new Date('<?php echo $ldt; ?>'),
         maxDate: new Date(),
         //daysOfWeekDisabled: ['1','2','3','4','5','6'],
         disabledDates:wrkdates,
         
         
         
         });
         //Date time picker for outstation OD
         $('#osdatepicker').datetimepicker({
         format:'YYYY-MM-DD LT',minDate: new Date('<?php echo $ldt; ?>'),
          maxDate: new Date('<?php echo date("Y-m-d");?>'),
          });
             //Date time picker for outstation OD
         $('#osdatepicker2').datetimepicker({
         format:'YYYY-MM-DD LT',minDate: new Date('<?php echo $ldt; ?>'),
          });
         });
      </script>
      <script type="text/javascript">
         $(document).ready(function() {
             $("#leave_div").hide();
             
             $("#addnl_cl").change(function(){
                 
                 if($('#addnl_cl').val() == 'Yes') {
                     
                     $("#leave_div").show(300);
                     
                 } else {
                     
                     $("#leave_div").hide(200);
                 }
             });
         });
         
      </script> 
   </head>
   <body>
      <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once "../header.php";
            // include Header Portion
            ?>
         <?php require_once "../menu.php";
            // include Menu Portion
            ?>
      </nav>
     <div id="page-wrapper">
        <section class="top-sec">
             <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <h4 class="alert-success p-3"><?php if (isset($_GET["id"])) {
                      echo "Update Details :";
                      } else {
                      echo "Out Station Duty :";
                      } ?></h4>
                </div>
             </div>
            <div class="row">
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                 <h6 class="fw-bolder text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                 <div class="text-right">
                    <a href="mngoutstation.php" class="btn btn-warning btn-xs fw-bolder">Back to List</a>
                 </div>
              </div>
           </div>

             <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <?php if (isset($msg)) {
                       echo "<i style=color:#33D15B;>" . $msg . "</i>";
                       } ?>
                    <form name="form" method="post" class="forms-sample" >
                       <?php //Done by sradha...
                          if (isset($_SESSION["ERP_SESS_ID"])) {
                              $session_id = $_SESSION["ERP_SESS_ID"];
                              $ftechempdtl = mysqli_query(
                                  $con,
                                  "SELECT x.emp_name,x.ref_id, x.id, x.location_id, x.department_id, x.dept_head,x.reporting_person, y.fullname, d.dept_name, l.lname FROM hr_employee_service_register x, mstr_emp y, hr_location l, hr_department d WHERE x.ref_id = 0 AND x.location_id=l.id AND x.department_id=d.id AND x.emp_name=y.id AND x.emp_name='$session_id' UNION (SELECT a.emp_name, a.ref_id, a.id, a.location_id, a.department_id, a.dept_head, a.reporting_person, b.fullname, e.dept_name, c.lname FROM hr_employee_service_register a, mstr_emp b, hr_location c, hr_department e WHERE a.ref_id <> 0 AND b.mstr_ref_id = a.ref_id AND a.location_id=c.id AND a.department_id=e.id AND b.id='$session_id' )"
                              );
                              $ftechempdtlrw = mysqli_num_rows($ftechempdtl);
                              $ftechempdtlrs = mysqli_fetch_object($ftechempdtl);
                          
                              $subqry1 = mysqli_query(
                                  $con,
                                  "SELECT z.fullname FROM mstr_emp z WHERE z.id='$ftechempdtlrs->reporting_person'"
                              );
                              $subres1 = mysqli_fetch_object($subqry1);
                          
                              //DONE BY SMITA MISHRA....
                              //echo $session_id;
                              /*$qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                                  $res = mysqli_fetch_object($qry);
                                  $a = $res->mstr_ref_id;
                                  if($a == 0){
                                    $qry1 = mysqli_query($con, "SELECT x.emp_name, x.id, x.location_id, x.department_id, x.dept_head, y.fullname, d.dept_name, l.lname FROM hr_employee_service_register x, mstr_emp y, hr_location l, hr_department d WHERE x.location_id=l.id AND x.department_id=d.id AND x.emp_name=y.id AND x.emp_name='$session_id'");
                                      //echo "SELECT x.emp_name,x.ref_id, x.id, x.location_id, x.department_id, x.dept_head,x.reporting_person, y.fullname, d.dept_name, l.lname FROM hr_employee_service_register x, mstr_emp y, hr_location l, hr_department d WHERE x.ref_id = 0 AND x.location_id=l.id AND x.department_id=d.id AND x.emp_name=y.id AND x.emp_name='$session_id' UNION (SELECT a.emp_name, a.ref_id, a.id, a.location_id, a.department_id, a.dept_head, a.reporting_person, b.fullname, e.dept_name, c.lname FROM hr_employee_service_register a, mstr_emp b, hr_location c, hr_department e WHERE a.ref_id <> 0 AND b.mstr_ref_id = a.ref_id AND a.location_id=c.id AND a.department_id=e.id AND b.id='$session_id' )";
                                    $res1 = mysqli_fetch_object($qry1);
                                    $loctn = $res1->lname;
                                  $emp_name = $res1->emp_name;
                                  $dept_hd_id = $res1->dept_head;
                                  $subqry1 = mysqli_query($con, "SELECT z.fullname FROM mstr_emp z WHERE z.id='$dept_hd_id'");
                                    $subres1 = mysqli_fetch_object($subqry1);
                                  $dept = $res1->dept_name;
                                    $dept_head = $subres1->fullname;
                                  $emp_srvc_reg_id = $res1->id;
                                  $did = $res1->department_id;
                                  $lid = $res1->location_id;
                                  $fname = $res1->fullname;
                                  
                                  $subqry3 = mysqli_query($con, "SELECT y.id FROM mstr_emp y WHERE y.id='$emp_name'");
                                    $subres3 = mysqli_fetch_object($subqry3);
                                    $id = $subres3->id;
                                  
                                  
                                } else {
                                    $qry2 = mysqli_query($con, "SELECT x.emp_name, x.ref_id, x.id, x.location_id, x.department_id, x.dept_head, y.fullname, d.dept_name, l.lname FROM hr_employee_service_register x, mstr_emp y, hr_location l, hr_department d WHERE x.location_id=l.id AND x.department_id=d.id AND x.ref_id=y.mstr_ref_id AND x.ref_id='$a'");
                                    $res2 = mysqli_fetch_object($qry2);
                                    $loctn = $res2->lname;
                                  $dept_hd_id = $res2->dept_head;
                                  $subqry2 = mysqli_query($con, "SELECT f.fullname FROM mstr_emp f WHERE f.id='$dept_hd_id'");
                                    $subres2 = mysqli_fetch_object($subqry2);
                                  $dept = $res2->dept_name;
                                    $dept_head = $subres2->fullname;
                                  $emp_srvc_reg_id = $res2->id;
                                  $did = $res2->department_id;
                                  $lid = $res2->location_id;
                                  $fname = $res2->fullname;
                                  
                                  $ref_id = $res2->ref_id;
                                  
                                 $subqry4 = mysqli_query($con, "SELECT y.id FROM mstr_emp y WHERE y.mstr_ref_id='$ref_id'");
                                 $subres4 = mysqli_fetch_object($subqry4);
                                    $id = $subres4->id; 
                                  
                                }*/
                          }
                          //echo "<br>";
                          //echo $loctn . "<br>";
                          //echo $dept. "<br>";
                          //echo $dept_head. "<br>";
                          //echo $did. "<br>";
                          //echo $id. "<br>";
                          //echo $fname. "<br>";
                          //echo $emp_srvc_reg_id. "<br>";
                          //query experiment
                          ?> 
                        
                        <h5 class="fw-bolder border-bottom">Basic:</h5>
                          <div class="form-row">
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <label for="p_name">Name</label>
                                   <select name="p_name" id= "p_name" class="form-control" readonly>
                                   <?php
                                      if (isset($_GET["id"])) {
                                          echo '<option value="' .
                                              $result->p_name .
                                              '">' .
                                              $result->fullname .
                                              "</option> "; ?>
                                   <?php
                                      }
                                      if (!isset($_GET["id"])) { ?> 
                                   <?php echo '<option value="' .
                                      $session_id .
                                      '">' .
                                      $ftechempdtlrs->fullname .
                                      "</option> ";}
                                      ?>
                                   </select>
                                </div>
                             </div>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <label for="location_name">Location</label>
                                   <select name="location_name" id= "location_name" class="form-control" readonly>
                                   <?php
                                      if (isset($_GET["id"])) {
                                          echo '<option value="' .
                                              $result->location_id .
                                              '">' .
                                              $result->lname .
                                              "</option> "; ?>
                                   <?php
                                      }
                                      if (!isset($_GET["id"])) { ?> 
                                   <?php echo '<option value="' .
                                      $ftechempdtlrs->location_id .
                                      '">' .
                                      $ftechempdtlrs->lname .
                                      "</option> ";}
                                      ?>
                                   </select>
                                </div>
                             </div>
                       
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <label for="dept">Department</label>
                                   <select name="dept_name" id= "dept_name" class="form-control" readonly>
                                   <?php
                                      if (isset($_GET["id"])) {
                                          echo '<option value="' .
                                              $result->dept_id .
                                              '">' .
                                              $result->dept_name .
                                              "</option> "; ?>
                                   <?php
                                      }
                                      if (!isset($_GET["id"])) { ?> 
                                   <?php echo '<option value="' .
                                      $ftechempdtlrs->department_id .
                                      '">' .
                                      $ftechempdtlrs->dept_name .
                                      "</option> ";}
                                      ?>
                                   </select>
                                </div>
                             </div>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <label for="dept_head">Reporting Authority</label>
                                   <select name="dept_head" id= "dept_head" class="form-control" readonly>
                                   <?php
                                      if (isset($_GET["id"])) {
                                          echo '<option value="' .
                                              $result->dept_head_id .
                                              '">' .
                                              $fetch_sub_query_res->fullname .
                                              "</option> "; ?>
                                   <?php
                                      }
                                      if (!isset($_GET["id"])) { ?> 
                                   <?php echo '<option value="' .
                                      $ftechempdtlrs->reporting_person .
                                      '">' .
                                      $subres1->fullname .
                                      "</option> ";}
                                      ?>
                                   </select>
                                </div>
                             </div>
                        
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <?php if (!isset($_GET["id"])) { ?>
                                   <label for="od_type">OD Type <span class="field_mandatory">*</span></label>
                                   <select name="od_type" id="od_type" class="form-control od_type">
                                      <option value="">--Select OD Type--</option>
                                      <option value="Onduty">Onduty</option>
                                      <option value="Offduty">Offduty</option>
                                      <option value="Outstation Duty">Outstation Duty</option>
                                   </select>
                                   <?php } ?>
                                   <?php if (isset($_GET["id"])) { ?>
                                   <label for="od_type">OD Type</label>
                                   <input type="hidden" name="od_type" value="<?php echo $result->od_type; ?>" />
                                   <select name="od_type" id="od_type" class="form-control" disabled>
                                      <?php echo '<option value="' .
                                         $result->od_type .
                                         '">' .
                                         $result->od_type .
                                         "</option> "; ?>
                                      <option value="">--Select OD Type--</option>
                                      <option value="Onduty">Onduty</option>
                                      <option value="Offduty">Offduty</option>
                                      <option value="Outstation Duty">Outstation Duty</option>
                                   </select>
                                   <?php } ?>
                                </div>
                                <input type="hidden" name="empsrvc_reg_id" id="empsrvc_reg_id" value="<?php echo $ftechempdtlrs->id; ?>">
                             </div>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <label for="whr_to_visit">Where to Visit <span class="field_mandatory">*</span></label>
                                   <input type="text" name="whr_to_visit" id="whr_to_visit" value="<?php if (
                                      isset($_GET["id"])
                                      ) {
                                      echo $result->whr_to_visit;
                                      } ?>" class="form-control" <?php if (isset($_GET["id"])) {
                                      echo "readonly";
                                      } ?> placeholder="Where to Visit" autocomplete="off"> 
                                </div>
                             </div>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <label for="work_detail">Purpose/Work Details <span class="field_mandatory">*</span></label>
                                   <textarea name="work_detail" id="work_detail"  class="form-control" <?php if (
                                      isset($_GET["id"])
                                      ) {
                                      echo "readonly";
                                      } ?> rows="3" autocomplete="off" placeholder="Purpose/Work Details"><?php if (
                                      isset($_GET["id"])
                                      ) {
                                      echo $result->work_detail;
                                      } ?></textarea>
                                </div>
                             </div>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <label for="instructed_by">Instructed By <span class="field_mandatory">*</span></label>
                                   <input type="text" name="instructed_by" id="instructed_by" value="<?php if (
                                      isset($_GET["id"])
                                      ) {
                                      echo $result->instructed_by;
                                      } ?>" class="form-control" <?php if (
                                      isset($_GET["id"])
                                      ) {
                                      echo "readonly";
                                      } ?> placeholder="Instructed By" autocomplete="off"> 
                                </div>
                             </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="dateonduty">
                                <div class="form-group">
                                   <label for="intime">In Time3</label>
                                   <div class='input-group' id ='ondutydatepicker'>
                                      <input type="text" name="intimeondutyval" id="intimeonduty" autocomplete="off" class="form-control intimedate" value="<?php if (
                                         isset($_GET["id"])
                                         ) {
                                         echo $result->intime;
                                         } ?>" class="form-control" <?php if (isset($_GET["id"])) {
                                         echo "readonly";
                                         } ?> placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">
                                      <span class="input-group-addon">
                                      <span class="glyphicon glyphicon-calendar"></span>
                                      </span>
                                   </div>
                                </div>
                             </div>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="dateoffduty">
                                <div class="form-group">
                                   <label for="intime">In Time2</label>
                                   <div class='input-group' id ='offdutydatepicker'>
                                      <input type="text" name="intimeoffdutyval" id="intimeoffduty" autocomplete="off" class="form-control" value="<?php if (
                                         isset($_GET["id"])
                                         ) {
                                         echo $result->intime;
                                         } ?>" class="form-control" <?php if (isset($_GET["id"])) {
                                         echo "readonly";
                                         } ?> placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">
                                      <span class="input-group-addon">
                                      <span class="glyphicon glyphicon-calendar"></span>
                                      </span>
                                   </div>
                                </div>
                             </div>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="dateoutstation">
                                <div class="form-group">
                                   <label for="intime">In Time1</label>
                                   <div class='input-group' id ='osdatepicker'>
                                      <input type="text" name="intimeosval" id="intimeos" autocomplete="off" class="form-control" value="<?php echo (isset($_GET["id"])) ? '"'.$result->intime.'"' : ''; ?>" class="form-control" <?php if(isset($_GET["id"])) {echo "readonly";} ?> placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">
                                      <span class="input-group-addon">
                                      <span class="glyphicon glyphicon-calendar"></span>
                                      </span>
                                   </div>
                                </div>
                             </div>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="dateoutstationout">
                                <div class="form-group">
                                   <label for="intime">Estimated Out Time</label>
                                   <div class='input-group' id ='osdatepicker2'>
                                      <input type="text" name="estout" id="estout" autocomplete="off" class="form-control" value="" class="form-control" placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">
                                      <span class="input-group-addon">
                                      <span class="glyphicon glyphicon-calendar"></span>
                                      </span>
                                   </div>
                                </div>
                             </div>
                             <input type ="hidden" name="ofc_batym" id="ofc_batym">
                             <!--<div class="col-lg-6">  
                                <div class="form-group"> 
                                <?php
                                   //if(!isset($_GET['id'])) {
                                   ?>
                                      <label for="ofc_time">Office Time</label>
                                <select name="ofc_intime" id="ofc_intime" class="form-control">
                                <option value="">--Select--</option>
                                <option value="Before">Before</option>
                                <option value="After">After</option>
                                </select> 
                                <?php
                                   //}
                                   ?>
                                <?php
                                   //if(isset($_GET['id'])) {
                                   ?>
                                      <label for="ofc_time">Office Time</label>
                                <select name="ofc_intime" id="ofc_intime" class="form-control" disabled>
                                <?php
                                   //echo '<option value="'. $result->ofc_intime .'">'. $result->ofc_intime .'</option> ';
                                   ?>
                                <option value="">--Select--</option>
                                <option value="Before">Before</option>
                                <option value="After">After</option>
                                </select> 
                                <?php
                                   //}
                                   ?>
                                </div>
                                
                                </div>
                                
                                </div>-->
                             <?php if (isset($_GET["id"])) {
                                if ($result->od_type == "Onduty" || $result->od_type == "Offduty") { ?>
                             <div class="col-lg-3">
                                <div class="form-group">
                                   <label for="outtime">Out Date</label>
                                   <div class='input-group date1' id=''>
                                      <input type="text" name="outdate" id="outdateonoff" autocomplete="off" value="<?php if (
                                         isset($_GET["id"])
                                         ) {
                                         $odt = date("Y-m-d", strtotime($result->intime));
                                         echo $odt;
                                         } ?>" class="form-control" <?php
                                         //if(isset($_GET['id'])) { echo "readonly";}
                                         ?> placeholder="YYYY-MM-DD" readonly>
                                      <span class="input-group-addon">
                                      <span class="glyphicon glyphicon-calendar"></span>
                                      </span>
                                   </div>
                                </div>
                             </div>
                             <div class="col-lg-3">
                                <div class="form-group">
                                   <label for="outtime">Out Time2</label>
                                   <div class='input-group date1' id='datetimepicker2'>
                                      <input type="text" name="outtime" id="outtimeonoff" autocomplete="off" value="" class="form-control"  placeholder="HH-MM-SS" onblur="return sumin();" style="pointer-events: none;">
                                      <span class="input-group-addon">
                                      <span class="glyphicon glyphicon-calendar"></span>
                                      </span>
                                   </div>
                                </div>
                             </div>
                             <input type ="hidden" name="ofc_outtym" id="ofc_outtym">
                             <?php } else { ?>
                             <!--<div class="col-lg-12" style="border: 1px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top:7px;">-->
                             <div class="col-lg-6">
                                <div class="form-group">
                                   <label for="outtime">Out Time1</label>
                                   <div class='input-group date1' id='datetimepicker3'>
                                      <input type="text" name="outtimeos" id="outtime" autocomplete="off" value="<?php if (
                                         isset($_GET["id"])
                                         ) {
                                         $intime = $result->intime;
                                         $dt = date("H:s:i", strtotime($intime));
                                         echo $dt;
                                         } ?>" class="form-control" <?php
                                         //if(isset($_GET['id'])) { echo "readonly";}
                                         ?> placeholder="YYYY-MM-DD HH-MM-SS" onblur="return sum();" style="pointer-events: none;">
                                      <span class="input-group-addon">
                                      <span class="glyphicon glyphicon-calendar"></span>
                                      </span>
                                   </div>
                                </div>
                             </div>
                             <input type ="hidden" name="ofc_outtym" id="ofc_outtym">
                             <!--<div class="col-lg-6">  
                                <div class="form-group"> 
                                <?php
                                   //if(!isset($_GET['id'])) {
                                   ?>   
                                  <label for="ofc_time">Office Time</label>
                                <select name="ofc_outtime" id="ofc_outtime" class="form-control">
                                <option value="">--Select--</option>
                                <option value="Before">Before</option>
                                <option value="After">After</option>
                                </select> 
                                <?php
                                   //}
                                   ?>
                                
                                <?php
                                   //if(isset($_GET['id'])) {
                                   ?>   
                                  <label for="ofc_time">Office Time</label>
                                <select name="ofc_outtime" id="ofc_outtime" class="form-control">
                                <?php
                                   //echo '<option value="'. $result->ofc_outtime .'">'. $result->ofc_outtime .'</option> ';
                                   ?>
                                <option value="">--Select--</option>
                                <option value="Before">Before</option>
                                <option value="After">After</option>
                                </select> 
                                <?php
                                   //}
                                   ?>
                                </div>
                                
                                </div>-->
                             <!--</div>-->
                             <?php }
                                } ?>
                        
                             <?php if (isset($_GET["id"])) { ?>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group"> 
                                   <label for="duration">Duration In In time & Out time</label>
                                   <input type="text" name="duration" id="duration"  value="<?php /*if(isset($_GET['id'])){echo  $result->duration;}else{*/ echo "01 hr 0 min";
                                      //}
                                      ?>" readonly  class="form-control">
                                </div>
                             </div>
                             <?php } ?>
                             <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                   <label for="auth_to_meet">Authority To Meet <span class="field_mandatory">*</span></label>
                                   <input type="text" name="auth_person" id="auth_person" value="<?php if (
                                      isset($_GET["id"])
                                      ) {
                                      echo $result->auth_person;
                                      } ?>" class="form-control" <?php if (
                                      isset($_GET["id"])
                                      ) {
                                      echo "readonly";
                                      } ?> placeholder="Authority To Meet" autocomplete="off"> 
                                </div>
                             </div>
                          </div>
                    
                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <input type="submit" name="<?php if (isset($_GET["id"])) {
                             echo "upoutduty";
                             } else {
                             echo "outduty";
                             } ?>" id='<?php if (isset($_GET["id"])) { echo "outdutyupdate";}else{ echo "outduty";}?>'
                             value="<?php if (isset($_GET["id"])) {
                                echo "UPDATE OD";
                                } else {
                                echo "ADD OD";
                                } ?>" class="btn btn-success" style="float:right;">
                       </div>
                    </form>
                </div>
             </div>
         </section>
         <!-- /#page-wrapper -->
      </div>
       <?php require_once "../footer.php"; ?>
    </div>
    <script>outtimeonoff
    
    	$(document).ready(function() {
		$("#outdutyupdate").click(function() {
		    var outtimeonoff = $("#outtimeonoff").val();
			// Checking for Blank Fields.
			if (outtimeonoff == ''){
				alert("Out Time Requerd !!");
               $('#outtimeonoff').css("border","1px solid #ec1313");
               $('#outtimeonoff').focus();
               return false;
			}
			 else {
				return true;
			}
		});
	});
    </script>
      <!-- /#wrapper -->
       <!-- Metis Menu Plugin JavaScript -->
        <script src="<?php echo SITE_URL;?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL;?>/basic/js/startmin.js"></script>
        <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
           <!--------------Script for Date timepicker------------------------------->
        <script src="<?php echo SITE_URL;?>/basic/js/moment-with-locales.min.js"></script>
        <script src="<?php echo SITE_URL;?>/basic/js/bootstrap-datetimepicker.min.js"></script>
        <script src="<?php echo SITE_URL;?>/basic/js/main.js"></script>
   <!-------------End Script for Date timepicker------------------------------->
   </body>
</html>