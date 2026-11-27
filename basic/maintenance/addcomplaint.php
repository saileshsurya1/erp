<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  $tktqry = mysqli_query($con, "SELECT ticket_number FROM `main_complaints` ORDER BY `id` DESC");
  $trows = mysqli_num_rows($tktqry);
  $pad_length = 5;
  $pad_char = 0;

  if ($trows > 0) {
    $rows = mysqli_fetch_object($tktqry);
    
    $tktnum = $rows->ticket_number;
    $number = explode('_',$tktnum);
    $tktno = $number[1]+1;

 
  $str = str_pad($tktno, $pad_length, $pad_char, STR_PAD_LEFT);
  // echo $str;exit();
  }
  else {
    $tktno = 1;
    $str = str_pad($tktno, $pad_length, $pad_char, STR_PAD_LEFT);
  }

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $complaintby_id = $_SESSION['ERP_SESS_ID'];
    $complaint_by = $_SESSION['ERP_SESS_FULLNAME'];
    $costcent = $_POST['costcent'];
    $sub_proj = $_POST['sub_proj'];
    $ticket_number = "SIMAIN_".$str;
    $sid = $_POST['sid'];
    $did = $_POST['did'];
    $bid = $_POST['bid'];
    $gpid = $_POST['gpid'];
    $vid = $_POST['vid'];
    $hid = $_POST['hid'];
    $cuscontact = $_POST['cuscontact'];
    $usdhbtt = $_POST['usdhbtt'];
    $complaint = mysqli_real_escape_string($con, $_POST['complaint']);
    $cid = $_POST['cid'];
    $clsdur = $_POST['clsdur'];
    $closingdt = $_POST['closedt']; // Complaint Register Date
    $closedt = date("Y-m-d", strtotime($closingdt. ' + '.$clsdur.' days')); // Complaint Closing Date
 if ($_FILES['bfrwrkpic']['name'] != '') {
        $bflnm = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $bextn = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $bdocs = $_FILES['bfrwrkpic']['name'];
        $movebfl = move_uploaded_file($_FILES["bfrwrkpic"]["tmp_name"], 'images/beforewrk/'.$bdocs);
      }
    $created_on = date('Y-m-d H:i:s');
   $dt = new DateTime($created_on);
    $weekdate = $dt->format('Y-m-d');
     $date = new DateTime($weekdate);
      $week = $date->format("W");

     $insquery = "INSERT INTO `main_complaints` (`complaintby_id`, `complaint_by`, `costcent`, `sub_proj`, `ticket_number`, `sid`, `did`, `bid`, `gpid`, `vid`,`hid`, `cuscontact`, `complaint`,`cid`, `clsdur`, `closedt`, `complaint_status`, `created_on`, `status`,`week`,`bfrwrkpic`,`usdhbtt`) VALUES ('$complaintby_id', '$complaint_by', '$costcent','$sub_proj', '$ticket_number', '$sid', '$did', '$bid', '$gpid', '$vid','$hid', '$cuscontact', '$complaint','$cid', '$clsdur', '$closedt', '1', '$created_on', '1','$week','$bdocs','$usdhbtt')";
       
    $sql = mysqli_query($con, $insquery); 
    if ($sql) { 
      $num_results = count($_POST['cmplnt_assignedto']);
      for($i = 0; $i < $num_results; $i++) {
        $cmplnt_assignedto = $_POST['cmplnt_assignedto'][$i];
         $inquery = "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`,`ticket_number`, `created_on`, `status`) VALUES ('$cmplnt_assignedto', '$ticket_number', '$created_on', '1')";
        $newsql = mysqli_query($con, $inquery);

         $last_id = mysqli_insert_id($con);

        if ($newsql) {
          $message1 = "<p style='color:#1578a5;'><strong>Complaint has been registered Successfully</strong></p>";
        }

        else {
          $message1 = "<p style='color:#1578a5;'><strong>Complaint can't be registered</strong></p>";
        }
      }
    }

    else {
      $message1 = "<p style='color:#1578a5;'><strong>Your complaint is already registered.</strong></p>";
    }
         $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$cmplnt_assignedto' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$cmplnt_assignedto'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
         $fetchsql=mysqli_fetch_object($ftchmstrdata);
         $nam=$fetchsql->dept_head;
         $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$costcent);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
         $amount = "";

         $apprv_id ="$cmplnt_assignedto, $nam";
         $created_id = $complaintby_id;
         $msg = "New Complaint of  ".  $ticket_number . " is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
         // $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "maintenance/mycomplaints.php";
         sendWfnotification($con,$msg,$last_id,"Complaint Register Message",$ticket_number,$amount,$apprv_id,$page_url,$created_id);
         echo '<script>location.href="givencomplaints.php"</script>';
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Register A Complaint : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>  
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>

 <script>
  // Form Validation
  $(document).ready(function(){
    $("#usrsbmt").click(function(){
      var project = $("#project").val();
      var sub_proj = $("#sub_proj").val();
      var sid = $("#sid").val();
      var did = $("#did").val();
      var bid = $("#bid").val();
      var gid = $("#gid").val();
      var vid = $("#vid").val();
      var hid = $("#hid").val();
      var cuscontact = $("#cuscontact").val();
      var ttlhbtt =$("#ttlhbtt").val();
      var usdhbtt =$("#usdhbtt").val();
      var complaint = $("#complaint").val();
      var clsdur = $("#clsdur").val();
      var cmplnt_assignedto = $("cmplnt_assignedto").val();
      var cmplnt_contno = $("cmplnt_contno").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( project ==''){
        $('#project').css("border","2px solid #ec1313");
        alert("Select The Project The Complaint Belongs To");
        $('#project').focus();
        return false;
      }
     else if( sub_proj ==''){
        $('#project').css("border","1px solid #D3D3D3");

        $('#sub_proj').css("border","2px solid #ec1313");
        alert("Select Subproject");
        $('#sub_proj').focus();
        return false;
      }
      else if( sid ==''){
        $('#project,#sub_proj').css("border","1px solid #D3D3D3");

        $('#sid').css("border","2px solid #ec1313");
        alert("Select State");
        $('#sid').focus();
        return false;
      }

      else if( did ==''){
        $('#project,#sub_proj, #sid').css("border","1px solid #D3D3D3");

        $('#did').css("border","2px solid #ec1313");
        alert("Select District");
        $('#did').focus();
        return false;
      }

      else if( bid == ''){
        $('#project, #sid, #did').css("border","1px solid #D3D3D3");

        $('#bid').css("border","2px solid #ec1313");
        alert("Select Block");
        $('#bid').focus();
        return false;
      }

      else if( gid ==''){
        $('#project, #sid, #did, #bid').css("border","1px solid #D3D3D3");

        $('#gid').css("border","2px solid #ec1313");
        alert("Select Gram Panchayat");
        $('#gid').focus();
        return false;
      }

      else if( vid ==''){
        $('#project, #sid, #did, #bid, #gid').css("border","1px solid #D3D3D3");

        $('#vid').css("border","2px solid #ec1313");
        alert("Select Village");
        $('#vid').focus();
        return false;
      }
     else if( hid ==''){
        $('#project, #sid, #did, #bid, #gid ,#vid').css("border","1px solid #D3D3D3");

        $('#hid').css("border","2px solid #ec1313");
        alert("Select Habitat");
        $('#hid').focus();
        return false;
      }
       else if ( usdhbtt =='') {
        $('#project, #sid, #did, #bid, #gid ,#vid,#hid').css("border","1px solid #D3D3D3");
        $('#usdhbtt').css("border","2px solid #ec1313");
        alert("Provide Total Numbers Of Unit For Complain");
        $('#usdhbtt').focus();
        return false;
      }
      else if( cuscontact ==''){
        $('#project, #sid, #did, #bid, #gid, #vid,#hid,#usdhbtt').css("border","1px solid #D3D3D3");
        $('#cuscontact').css("border","2px solid #ec1313");
        alert("Provide Customer's Contact Number Who Lodged The Complain");
        $('#cuscontact').focus();
        return false;
      }

      else if (!cuscontact.match(numbers)) {
        $('#cuscontact').css("border","2px solid #ec1313");
        alert("Provide The Correct Contact Number");
        $('#cuscontact').focus();
        return false;
      }

      else if ( complaint =='') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact').css("border","1px solid #D3D3D3");
        $('#complaint').css("border","2px solid #ec1313");
        alert("Briefly Mention About The Complain");
        $('#complaint').focus();
        return false;
      }

      else if ( clsdur == '') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact, #complaint').css("border","1px solid #D3D3D3");

        $('#clsdur').css("border","2px solid #ec1313");
        alert("Mention The Deadline Or Closing Duration of This Complaint");
        $('#clsdur').focus();
        return false;
      }

      else if (!clsdur.match(numbers)) {
        $('#clsdur').css("border","2px solid #ec1313");
        alert("Provide The Duration In Number Format");
        $('#clsdur').focus();
        return false;
      }

      else if ( cmplnt_assignedto =='') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact, #complaint, #clsdur').css("border","1px solid #D3D3D3");

        $('#cmplnt_assignedto').css("border","2px solid #ec1313");
        alert("Assign The Complaint To The Supervisors");
        $('#cmplnt_assignedto').focus();
        return false;
      }
 
      else {
        return true;
      }

    });
  });

</script>
<script>
  $(document).ready(function(){
    $("#usdhbtt").blur(function(){
      var prcnt = parseInt($(this).val());
      var wp = parseInt($("#ttlhbtt").val());
      if(prcnt > wp){
        alert("Assigned unit can not be greater than "+wp+'');
        $("#usdhbtt").val(wp);
      }
    });
  });
</script>
<script>
  function loadSubProject(project)
{
    let subprojhtml=''; 
  if(project != '')
  {
      $.ajax({
          url:"main_load_sub_project.php",
          data:{s_id:project},
          dataType: "json",
          type:'POST',
          success:function(data) 
          {
              subprojhtml+='<option value="">---SELECT SUB PROJECT---</option>';
              $.each(data.arr_subproj_all, function() 
          {
                if(this.nody == "1")
                {
            subprojhtml+='<option value="'+this.subproj_id+'">'+this.subproj_name+'</option>';
                }

                if(this.nody == "0")
                {
                  subprojhtml+='<option value="">No Data Found...</option>';
                }
          });
              $('#sub_proj').html(subprojhtml);
      }
      });
  }
}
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
      var state_id = $("#sid").val();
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
      var district_id = $("#did").val();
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
      var block_id = $("#bid").val();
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
      var gp_id = $("#gid").val();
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
<script>
  $(document).ready(function() {
    $("#vid").change(function() { 
      var v_id = $("#vid").val();
      var sub_proj_id = $("#sub_proj").val();
      var project = $("#project").val();
      if(v_id != "") {
        $.ajax({
          url:"habitat.php",
          data:{vid:v_id,s_id:project,sub_proj:sub_proj_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#hid").html(resp);
          }
        });
      } else {
        $("#hid").html("<option value=''>Select A Village First</option>");
      }
    });
  });
</script>
<script>
            $(document).ready(function() {
                $("#hid").change(function() { //alert("HELLO");
                var h_id = $("#hid").val();
                var sub_proj_id = $("#sub_proj").val();
                var project = $("#project").val();
                if(h_id != "") {
                  $.ajax({
                    url:"get_complain_unit.php",
                    data:{hid:h_id,s_id:project,sub_proj:sub_proj_id},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#ttlhbtt").val(resp);
                    }
                  });
                }
});
            });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    var maxfields = 10; //Maximum input boxes allowed
    var wrapper = $(".assignComplaint"); //Fields wrapper
    var addbtn = $(".Add"); //Add button ID
   
    var i = 1; //initlal text box count
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-5"><div class="form-group"><label for="cmplnt_assignedto">Select User</label><select class="form-control" name="cmplnt_assignedto[]" id="cmplnt_assignedto"><option value="">------ SELECT ------</option><?php $qry = "SELECT y.id as empID, y.fullname as name ,z.loc_type,x.contact_no FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='project' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type,x.contact_no FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='project')"; $fqry = mysqli_query($con, $qry); WHILE ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->empID . '">' . $getqry->name .'('.$getqry->contact_no.')</option>'; }?></select></div></div><label>Action</label><br><button class="btn btn-danger remove_user">Remove</button></div>'); //add input box
      }
    });

    $(wrapper).on("click",".remove_user", function(e){ //user click on remove text
      e.preventDefault();
      $(this).parent('#append').remove();
      i--;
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
                    <h4 class="page-header">Register A Complaint</h4>
                </div>
                <!-- /.col-lg-12 -->
              </div>
              <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                <span style="float:right;">
                  <a href="givencomplaints.php"><button class="btn btn-danger btn-xs" style="font-weight: bold;">Complaints By Me</button></a>
                </span>
                <?php if(isset($message1)) { echo "<i style=color:#33D15B;>".$message1."</i>"; } ?>
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

            <!-- START OF WORKING-PROJECT -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Under Project:</b></h5></legend>
              <div class="col-lg-12">
                      <input type="hidden" class="form-control" name="week" id="week" autocomplete="off">

                <div class="col-lg-6">
                  <div class="form-group">
                      <label for="project">Project</label>
                  <select name="costcent" id="project" class="form-control project" onchange="return loadSubProject(this.value);">
                        <option value="">Project Name</option>
                        <?php

                          $qry = "SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='EPC'";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->pname .'</option>';
                          }
                        ?>
                      </select>
                  </div>
                </div>
                <div class="col-lg-6">  
                <div class="form-group" id="sub" > 
                  <label for="sub_project">Sub Project</label>
                  <select name="sub_proj" id="sub_proj" class="form-control">
                    <option value="">--No Data--</option>
                  </select> 
                </div>
              </div>
              </div>
            </fieldset>
            <!-- END OF WORKING-PROJECT -->

            <!-- START OF SITE-DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Site Details Related To Complaint:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="sname">State</label>
                      <select name="sid" id="sid" class="form-control" required>
                        <option value="">--No Data--</option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="dname">District</label>
                      <select name="did" id="did" class="form-control" required>
                        <option value="">--No Data--</option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="bname">Block</label>
                      <select name="bid" id="bid" class="form-control" required>
                        <option value="">--No Data--</option>
                      </select>
                  </div>
                </div>
                
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="gpname">Gram Panchayat</label>
                    <select name="gpid" id="gid" class="form-control" required>
                      <option value="">--No Data--</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="vname">Village</label>
                    <select name="vid" id="vid" class="form-control" required>
                      <option value="">--No Data--</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="hname">Habitat</label>
                    <select name="hid" id="hid" class="form-control" required>
                      <option value="">--No Data--</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="hname">Total Habitat</label>
                      <input type="number" class="form-control" name="ttlhbtt" id="ttlhbtt" value="" readonly>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="hname">Assigned For Complain</label>
                      <input type="number" class="form-control" name="usdhbtt" id="usdhbtt" oninput="validateUsdhbtt()" placeholder="Number Of Units" autocomplete="off">
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF SITE-DETAILS -->

            <!-- START OF COMPLAINT-DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="cuscontact">Customer's Contact Number</label>
                    <input type="number" class="form-control" name="cuscontact" id="cuscontact" placeholder="Contact Number" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="complaint">Complaint</label>
                    <textarea class="form-control" name="complaint" id="complaint" rows="4" placeholder="Briefly mention the complaint details" style="resize: none;"></textarea>
                  </div>
                </div>
                 <div class="col-lg-2">
                  <div class="form-group">
                    <label for="complaint">Complaint Type</label>
                    <select name="cid" id="cid" class="form-control" required>
                        <option value="">Select Complaint</option>
                        <?php

                         $qry = "SELECT id,cname FROM `main_complain_mstr` WHERE `status`='1' ORDER BY `id`";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->cname .'</option>';
                           }
                        ?>
                      </select>
                  </div>
                </div> 
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="clsdur">Closing Duration</label>
                    <div class="input-group">
                      <input type="number" class="form-control" name="clsdur" id="clsdur" placeholder="Complaint Closing Duration" autocomplete="off">
                      <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <input type="hidden" class="form-control" name="closedt" id="closedt" value="<?php echo date("Y-m-d"); ?>">
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF COMPLAINT-DETAILS -->

            <!-- START OF COMPLAINT-ASSIGNMENT -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Assignment:</b></h5></legend>
              <div class="assignComplaint">
                <div class="col-lg-12">
                  <div class="col-lg-5">
                    <div class="form-group">
                      <label for="cmplnt_assignedto">Assign Complaint To</label>
                      <select class="form-control select2" name="cmplnt_assignedto[]" id="cmplnt_assignedto">
                        <?php
                          $qry = "SELECT y.id as empID, y.fullname as name ,z.loc_type,x.contact_no FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='project' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type,x.contact_no FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='project')";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->empID . '">' . $getqry->name .'('.$getqry->contact_no.')</option>';
                          }

                        ?>
                      </select>

                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label>Add More Users</label>
                      <div id="Add">
                        <a href="javascript:void(0)" class="btn btn-primary Add" id="add">Add</a>
                      </div>
                    </div>
                  </div>
                   <div class="col-lg-3">
                  <div class="form-group">
                    <label for="bfrwrkpic">Add Complain Image</label>
                    <input type="file" name="bfrwrkpic" id="bfrwrkpic" class="form-control">
                  </div>
                </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF COMPLAINT-ASSIGNMENT -->


            <div class="col-lg-12">
               <input type="submit" name="usrsbmt" id="usrsbmt" value="REGISTER THE COMPLAINT" class="btn btn-success mr-2" style="float:right;">
            </div>                   
                    
          </form>
        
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
<script>

  // Initialize Select2 for the dropdowns

  $(document).ready(function() {

    $('.select2').select2();

  });

</script>

    </body>
</html>
