
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>
<?php error_reporting(0); ?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
    // echo $fetchDeta->identified_stopage;exit();


  if(isset($_POST['usrsbmt'])) // Add query
  {
    if($_SESSION['ChkGPS'] == 0 && $_SESSION['ChkInter'] == 0 && $_SESSION['ChkStop'] == 0){
      $pdate =$_POST['pdate'];
      $total =count($_POST['project']);
        for($i=0 ; $i<$total ; $i++)
        {
      $project =$_POST['project'][$i];
      $sub_project =$_POST['sub_proj'][$i];
      $sid = mysqli_real_escape_string($con, $_POST['sid'][$i]);
      $did = mysqli_real_escape_string($con, $_POST['did'][$i]);
      $bid = mysqli_real_escape_string($con, $_POST['bid'][$i]);
      $gid = mysqli_real_escape_string($con, $_POST['gid'][$i]);
      $vid = mysqli_real_escape_string($con, $_POST['vid'][$i]);
      $workdtls = mysqli_real_escape_string($con, $_POST['workdtls'][$i]);
      $empid = $_SESSION['ERP_SESS_ID'];
      $created_on = date('Y-m-d H:i:s');

      if ($_FILES['bfrwrkpic']['name'] != '') {
        $bflnm = pathinfo($_FILES['bfrwrkpic']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
        $bextn = pathinfo($_FILES['bfrwrkpic']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
        $bdocs = $_FILES['bfrwrkpic']['name'][$i];
        $movebfl = move_uploaded_file($_FILES["bfrwrkpic"]["tmp_name"][$i], 'images/dpr/'.$bdocs);
      }
      
      if ($_FILES['aftrwrkpic']['name'] != '') {
        $aflnm = pathinfo($_FILES['aftrwrkpic']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
        $aextn = pathinfo($_FILES['aftrwrkpic']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
        $adocs = $_FILES['aftrwrkpic']['name'][$i];
        $moveafl = move_uploaded_file($_FILES["aftrwrkpic"]["tmp_name"][$i], 'images/dpr/'.$adocs);
      }    
      $insquery = "INSERT INTO `main_dpr` (`pdate`,`projectID`,`subprojectID`,`sid`, `did`, `bid`, `gid`, `vid`, `workdtls`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`) VALUES ('$pdate','$project','$sub_project','$sid', '$did', '$bid', '$gid', '$vid', '$workdtls', '$bdocs', '$adocs', '$empid', '$created_on')";

      $sql = mysqli_query($con, $insquery);
               $last_id = mysqli_insert_id($con);
  }

      if ($sql) {
        $msg = "<p style='color:#1578a5;'><strong>Daily Progress Report has been submitted</strong></p>";
         echo '<script>location.href="alldpr.php"</script>';
      }

      else {
        $msg = "<p style='color:#1578a5;'><strong>Daily Progress Report can't be submitted</strong></p>";
      }
      $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project);
           $efq=mysqli_fetch_object($eq);
           $prj_name=$efq->pname;

    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7' AND (x.location_id='1'||x.location_id='2'||x.location_id='3') UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND (x.location_id='1'||x.location_id='2'||x.location_id='3'))");
     while($rows = mysqli_fetch_object($ftchmstrdata))
      {
         $get_data[] = $rows->empID;
      }
      $frstapprvr= implode(",",$get_data);
     $status_type = "Added";
     $notmsg = "New DPR ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name;
     sendWfnotification($con,$notmsg,$last_id,"CMC Add DPR",$project ,"",$frstapprvr,"maintenance/alldpr.php",$empid);
    }
    else{
     echo '<script>location.href="adddpr.php"
              alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");
           </script>'; 

      }
  }
  
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Add DPR : Suryam Group</title>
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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.10/dist/sweetalert2.all.min.js"></script>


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
  function sum()
 {
  var from_date = document.getElementById('datepicker').value;
  if(from_date != '')
      {
         $.ajax({
                  url:"daily_travel.php",
                  data:{s_d:from_date},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#vn2").html(sd);
         }
        });
      }
    }
 </script>
<?php   
               $slid = $_SESSION['ERP_SESS_ID'];
               $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
               $res = mysqli_fetch_object($qry);

               $m_ref = $res->mstr_ref_id;

               if($m_ref == 0){

                           $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
               } else {
                         $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");

                }
               $afmstrdata =mysqli_fetch_object($ftchmstrdata);
               $loc_id = $afmstrdata->location_id; 
               $ftchfrmsrvcsite = mysqli_query($con,"SELECT y.id FROM  hr_employee_service_register y WHERE y.reporting_person='$slid'");
               $mstrdatasite =mysqli_num_rows($ftchfrmsrvcsite);     
               $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE l_id='$loc_id' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
               $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
               $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
         if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
        {
          $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
          echo $month;
          $date = new DateTime($month);
          $date->modify('last day of this month');
          $ldt1 = $date->format('Y-m-d');
            $ldt = $ldt1;
        }
        else{
            $ldt = '2020-12-31';
        }
        $disable_date = array();
        $sql_disble_date = mysqli_query($con,"SELECT * FROM main_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status !='3'  GROUP BY pdate");
         if(mysqli_num_rows($sql_disble_date) >= 0){
          while($fetch_disble_date = mysqli_fetch_object($sql_disble_date)){
            $disable_date[] = $fetch_disble_date->pdate;
            }
         ?>
        <script>
        $(document).ready(function(){
         var dates = <?php echo json_encode($disable_date);?>;
         $('.date1').datetimepicker({format:'YYYY-MM-DD',disabledDates:dates,minDate: new Date('<?php echo $ldt;?>') , maxDate: new Date() });

         });
        </script>
       <?php
         }else{
         $disable_date[] = '';
  ?>
  <script>
 $(document).ready(function(){
 $('.date1').datetimepicker({format:'YYYY-MM-DD', minDate: new Date('<?php echo $ldt;?>'), maxDate: new Date() });
});
</script>
<script> 
$(function() {
    $( "#datepicker" ).datepicker({   format: 'mm-dd-yyyy',
        endDate: '+0d',
        autoclose: true });
  });
</script>
<?php }
?>
  <script>
    // Form Validation
    $(document).ready(function(){
      
      $("#usrsbmt").click(function(){
                var date = $("#date").val();

        var project = $("#project").val();
        var sub_porj = $("#sub_porj").val();
        var sid = $("#sid").val();
        var did = $("#did").val();
        var bid = $("#bid").val();
        var gid = $("#gid").val();
        var vid = $("#vid").val();
        var workdtls = $("#workdtls").val();
        // var bfrwrkpic = $("#bfrwrkpic").val();
        // var aftrwrkpic = $("#aftrwrkpic").val();

        // Checking for Blank Fields.
        if( date ==''){

          $('#date').css("border","2px solid #ec1313");
          alert("Enter DPR Date");
          $('#date').focus();
          return false;
        }
         else if( project ==''){
         $('#date').css("border","1px solid #D3D3D3");

          $('#project').css("border","2px solid #ec1313");
          alert("Select Project");
          $('#project').focus();
          return false;
        }
         else if( sub_porj ==''){
          $('#date,#project').css("border","1px solid #D3D3D3");

          $('#sub_porj').css("border","2px solid #ec1313");
          alert("Select Subproject");
          $('#sub_porj').focus();
          return false;
        }

        else if( sid ==''){
          $('#date,#project,#sub_porj').css("border","1px solid #D3D3D3");

          $('#sid').css("border","2px solid #ec1313");
          alert("Select State");
          $('#sid').focus();
          return false;
        }

        else if( did ==''){
          $('#date,#project,#sub_porj,#sid').css("border","1px solid #D3D3D3");

          $('#did').css("border","2px solid #ec1313");
          alert("Select District");
          $('#did').focus();
          return false;
        }

        else if( bid ==''){
          $('#date,#project,#sub_porj,#sid, #did').css("border","1px solid #D3D3D3");

          $('#bid').css("border","2px solid #ec1313");
          alert("Select Block");
          $('#bid').focus();
          return false;
        }

        else if( gid ==''){
          $('#date,#project,#sub_porj,#sid, #did, #bid').css("border","1px solid #D3D3D3");

          $('#gid').css("border","2px solid #ec1313");
          alert("Select Gram Panchayat");
          $('#gid').focus();
          return false;
        }

        else if( vid ==''){
          $('#date,#project,#sub_porj,#sid, #did, #bid, #gid').css("border","1px solid #D3D3D3");

          $('#vid').css("border","2px solid #ec1313");
          alert("Select Village");
          $('#vid').focus();
          return false;
        }

        else if( workdtls ==''){
          $('#date,#project,#sub_porj,#sid, #did, #bid, #gid, #vid').css("border","1px solid #D3D3D3");

          $('#workdtls').css("border","2px solid #ec1313");
          alert("Provide The Work Details In Brief");
          $('#workdtls').focus();
          return false;
        }
         else if( bfrwrkpic ==''){
          $('#date,#project,#sub_porj,#sid, #did, #bid, #gid, #vid,#workdtls').css("border","1px solid #D3D3D3");

          $('#bfrwrkpic').css("border","2px solid #ec1313");
          alert("Provide The Before Work Image First");
          $('#bfrwrkpic').focus();
          return false;
        }
         else if( aftrwrkpic ==''){
          $('#date,#project,#sub_porj,#sid, #did, #bid, #gid, #vid,#workdtls,#bfrwrkpic').css("border","1px solid #D3D3D3");

          $('#aftrwrkpic').css("border","2px solid #ec1313");
          alert("Provide The After Work Image First");
          $('#aftrwrkpic').focus();
          return false;
        }
        else {
          return true;
        }

      });
    });

  </script>




<script>
    $(document).ready(function() {
      $("#project").change(function() { 
            var project = $("#project").val();

        if(project != "") {
          $.ajax({
            url:"dpr_subprj.php",
            data:{s_id:project},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_proj").html(resp);
            }
          });
        } else {
          $("#sub_proj").html("<option value=''>--SELECT SUB PROJECT--</option>");
        }
      });
    });
  </script>

<script>
    $(document).ready(function() {
      $("#sub_proj").change(function() { 
        var sub_proj_id = $(this).val();
            var project = $("#project").val();

        if(sub_proj_id != "") {
          $.ajax({
            url:"state.php",
            data:{sub_proj:sub_proj_id,s_id:project},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sid").html(resp);
            }
          });
        } else {
          $("#sid").html("<option value=''>Select A Sub Project First</option>");
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $("#sid").change(function() { 
        var state_id = $(this).val();
        var sub_proj_id = $("#sub_proj").val();
            var project = $("#project").val();
        if(state_id != "") {
          $.ajax({
            url:"district.php",
            data:{sid:state_id,s_id:project,sub_proj:sub_proj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#did").html(resp);
            }
          });
        } else {
          $("#did").html("<option value=''>Select A State First</option>");
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $("#did").change(function() { 
        var district_id = $(this).val();
         var sub_proj_id = $("#sub_proj").val();
            var project = $("#project").val();
        if(district_id != "") {
          $.ajax({
            url:"block.php",
            data:{did:district_id,s_id:project,sub_proj:sub_proj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#bid").html(resp);
            }
          });
        } else {
          $("#bid").html("<option value=''>Select A District First</option>");
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $("#bid").change(function() { 
        var block_id = $(this).val();
         var sub_proj_id = $("#sub_proj").val();
            var project = $("#project").val();
        if(block_id != "") {
          $.ajax({
            url:"gp.php",
            data:{bid:block_id,s_id:project,sub_proj:sub_proj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#gid").html(resp);
            }
          });
        } else {
          $("#gid").html("<option value=''>Select A Block First</option>");
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $("#gid").change(function() {
        var gp_id = $(this).val();
         var sub_proj_id = $("#sub_proj").val();
            var project = $("#project").val();
        if(gp_id != "") {
          $.ajax({
            url:"village.php",
            data:{gid:gp_id,s_id:project,sub_proj:sub_proj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vid").html(resp);
            }
          });
        } else {
          $("#vid").html("<option value=''>Select A Gram Panchayat First</option>");
        }
      });
    });
  </script>
<script type="text/javascript">
  $(document).ready(function() {
    var maxfields      = 15; //Maximum input boxes allowed
    var wrapper         = $(".addMaterial"); //Fields wrapper
    var addbtn      = $(".Add"); //Add button ID
   
    var i = 1; //initlal text box count
    var z = 2;
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"><label for="project">Select Project</label><select name="project[]" id="project'+i+'"  data-id="'+i+'" class="form-control project" onchange="return loadSubProject(this.value);"><option value="">------ SELECT ------</option><?php $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='EPC'");  while ($getqry = mysqli_fetch_object($efq)) { echo '<option value="'. $getqry->id . '">' . $getqry->pname .'</option>'; }?></select></div></div><div class="col-lg-4"><div class="form-group" id="sub" ><label for="sub_project">Sub Project</label><select name="sub_proj[]" id="sub_proj'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="sid">State</label><select name="sid[]" id="sid'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div> </div><label>Action</label><br><button class="btn btn-danger remove_material">X</button><div class="col-lg-3"><div class="form-group"><label for="did">District</label><select name="did[]" id="did'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option> </select></div></div><div class="col-lg-3"><div class="form-group"><label for="bid">Block</label><select name="bid[]" id="bid'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="gid">Gram Panchayat</label><select name="gid[]" id="gid'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option> </select></div> </div><div class="col-lg-3"><div class="form-group"><label for="vid">Village</label><select name="vid[]" id="vid'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data-- </option> </select> </div> </div><div class="row"><div class="col-lg-6"><div class="form-group"><label for="workdtls">Work Details</label><textarea class="form-control" name="workdtls[]" id="workdtls'+i+'"  rows="3" autocomplete="off" placeholder="Mention the work details in brief" style="resize: none;"></textarea></div></div><div class="col-lg-3"><div class="form-group"><label for="bfrwrkpic">Before Work Photo</label><input type="file" name="bfrwrkpic[]" id="bfrwrkpic'+i+'"  class="form-control"></div></div><div class="col-lg-3"><div class="form-group"><label for="aftrwrkpic">After Work Photo</label><input type="file" name="aftrwrkpic[]" id="aftrwrkpic'+i+'"  class="form-control"></div></div></div></div>'); //add input box

      }
           
      $("#project"+z).change(function() { 
        var dataId = $(this).attr("data-id");
        var project = $("#project"+dataId).val();
        if(project != "") {
          $.ajax({
            url:"dpr_subprj.php",
            data:{s_id:project},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_proj"+dataId).html(resp);
            }
          });
        } else {
          $("#sub_proj"+dataId).html("<option value=''>--SELECT SUB PROJECT--</option>");
        }
    
 });
                 

      $("#sub_proj"+z).change(function() { 
         var dataid = $(this).attr("data-id");

        var sub_proj_id =$("#sub_proj"+dataid).val();
        var project = $("#project"+dataid).val();
        if(sub_proj_id != "") {
          $.ajax({
            url:"state.php",
            data:{sub_proj:sub_proj_id,s_id:project},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sid"+dataid).html(resp);
            }
          });

        } else {
          $("#sid"+dataid).html("<option value=''>Select A Sub Project First</option>");
        }
     
      });
            
      $("#sid"+z).change(function() { 
        var dataI = $(this).attr("data-id");
        var state_id = $("#sid"+dataI).val();
        var sub_proj_id = $("#sub_proj"+dataI).val();
        var project = $("#project"+dataI).val();
        if(state_id != "") {
          $.ajax({
            url:"district.php",
            data:{sid:state_id,s_id:project,sub_proj:sub_proj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#did"+dataI).html(resp);
            }
          });
        } else {
          $("#did"+dataI).html("<option value=''>Select A State First</option>");
        }
    
       });

     $("#did"+z).change(function() {
     var datad = $(this).attr("data-id"); 
        var district_id = $("#did"+datad).val();
         var sub_proj_id = $("#sub_proj"+datad).val();
            var project = $("#project"+datad).val();
        if(district_id != "") {
          $.ajax({
            url:"block.php",
            data:{did:district_id,s_id:project,sub_proj:sub_proj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#bid"+datad).html(resp);
            }
          });
        } else {
          $("#bid"+datad).html("<option value=''>Select A District First</option>");
        }
    
      });
 
      $("#bid"+z).change(function() { 
        var data = $(this).attr("data-id"); 
        var block_id = $("#bid"+data).val();
         var sub_proj_id = $("#sub_proj"+data).val();
            var project = $("#project"+data).val();
        if(block_id != "") {
          $.ajax({
            url:"gp.php",
            data:{bid:block_id,s_id:project,sub_proj:sub_proj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#gid"+data).html(resp);
            }
          });
        } else {
          $("#gid"+data).html("<option value=''>Select A Block First</option>");
        }
     
       });

     $("#gid"+z).change(function() {
      var dt = $(this).attr("data-id"); 
        var gp_id = $("#gid"+dt).val();
         var sub_proj_id = $("#sub_proj"+dt).val();
            var project = $("#project"+dt).val();
        if(gp_id != "") {
          $.ajax({
            url:"village.php",
            data:{gid:gp_id,s_id:project,sub_proj:sub_proj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vid"+dt).html(resp);
            }
          });
        } else {
          $("#vid"+dt).html("<option value=''>Select A Gram Panchayat First</option>");
        }
    
   });
     z++;
    });

    $(wrapper).on("click",".remove_material", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); i--;
    });
  });


</script>

  </head>
  
  <body>

    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
           
      <?php require_once('../header.php'); // include Header Portion ?>
             
      <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">

            <h3 class="page-header" style="font-weight: bolder; color: #7c8788; text-align: center;">ADD MAINTENANCE DPR</h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
         
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->
          <span style="float:right;">
            <a href="alldpr.php" class="btn btn-danger btn-xs" style="font-weight: bold;">Back</a>
          </span>
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" id="form1" method="post"  class="forms-sample" enctype="multipart/form-data">
            <!-- START OF SITE-DETAILS -->


              <legend><h5><b style="color: #752c2c;">Site Details:</b></h5></legend>
               <div class="row">
                <div class="col-lg-3">  
                <div class="form-group"> 
                  <label>
                   DPR Date:
                    </label>
                     <div class='input-group date1'>
                <input type="text" id="datepicker" name="pdate" class="form-control" placeholder="DPR Date" onblur="sum()">
                 <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                 </span>
                    </div>
                  
                </div>
              </div>
            </div>

            <div class="addMaterial"> 
            <div class="row">
               <div class="col-lg-4">
                <div class="form-group">
                  <label for="project">Project <span>*</span></label>
                  <select name="project[]" id="project" class="form-control project" onchange="return loadSubProject(this.value);">
                    <option value=''>--SELECT PROJECT--</option>
                    <?php
                      $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='EPC'");   //for all project in loop

                        while($egq = mysqli_fetch_object($efq))
                        {
                          ?>
                            <option value="<?php echo $egq->id ?>" ><?php echo $egq->pname ?></option>
                          <?php
                        }
                    ?>
                  </select> 
                </div>
              </div>
              <div class="col-lg-4">  
                <div class="form-group" id="sub" > 
                  <label for="sub_project">Sub Project</label>
                  <select name="sub_proj[]" id="sub_proj" class="form-control">
                    <option value="">--No Data--</option>
                  </select> 
                </div>
              </div>
              <div class="col-lg-3">
                  <div class="form-group">
                      <label for="sid">State</label>
                      <select name="sid[]" id="sid" class="form-control">
                        <option value="">--No Data--</option>

                      </select>
                  </div>
                </div>
                           <div class="col-lg-1">
                              <div class="form-group">
                                <label>Add</label>
                                <div id="Add">
                                  <a href="javascript:void(0)" class="btn btn-primary Add" id="Add">+</a>
                                </div>
                              </div>
                            </div>
           </div>
             
                 <div class="row">
                <div class="col-lg-3">
                  <div class="form-group">
                      <label for="did">District</label>
                      <select name="did[]" id="did" class="form-control" required>
                        <option value="">--No Data--</option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                      <label for="bid">Block</label>
                      <select name="bid[]" id="bid" class="form-control" required>
                        <option value="">--No Data--</option>
                      </select>
                  </div>
                </div>
              
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="gid">Gram Panchayat</label>
                    <select name="gid[]" id="gid" class="form-control" required>
                      <option value="">--No Data--</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="vid">Village</label>
                    <select name="vid[]" id="vid" class="form-control" required>
                      <option value="">--No Data--</option>
                    </select>
                  </div>
                </div>
              </div>
              <!-- PHOTOS GALLERY -->
              
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="workdtls">Work Details</label>
                    <textarea class="form-control" name="workdtls[]" id="workdtls" rows="3" autocomplete="off" placeholder="Mention the work details in brief" style="resize: none;"></textarea>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="bfrwrkpic">Before Work Photo</label>
                    <input type="file" name="bfrwrkpic[]" id="bfrwrkpic" required class="form-control">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="aftrwrkpic">After Work Photo</label>
                    <input type="file" name="aftrwrkpic[]" id="aftrwrkpic" required class="form-control">
                  </div>
                </div>
              
            </div>
          
              <!-- END OF ADD APPEND SECTION -->

           
</div>
 <div  id="vn2">
            </div>
                <div class="col-lg-12">
                  <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD" class="btn btn-success mr-2" style="float:right;">
                </div>
              </form>
             </div>
            <!-- END OF WORK-DETAILS -->

             
         
        </div>
        <p style="padding-top:20px;">&nbsp;</p>
              
         <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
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
