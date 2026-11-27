<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  $tktqry = mysqli_query($con, "SELECT * FROM `main_complaints` ORDER BY `id` DESC");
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
    $sid = "";
    $did = "";
    $bid = "";
    $gpid = "";
    $vid = "";
    $hid = $_POST['hid'];
    $cuscontact = $_POST['cuscontact'];
    $complaint = mysqli_real_escape_string($con, $_POST['complaint']);
    $cid = $_POST['cid'];
    $clsdur = $_POST['clsdur'];
    $closingdt = $_POST['closedt']; // Complaint Register Date
    $closedt = date("Y-m-d", strtotime($closingdt. ' + '.$clsdur.' days')); // Complaint Closing Date
     if ($_FILES['bfrwrkpic']['name'] != '') {
        $bflnm = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $bextn = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $bdocs = $_FILES['bfrwrkpic']['name'];
        $movebfl = move_uploaded_file($_FILES["bfrwrkpic"]["tmp_name"], 'images/works/'.$bdocs);
      }
    $created_on = date('Y-m-d H:i:s');
   $dt = new DateTime($created_on);
    $weekdate = $dt->format('Y-m-d');
     $date = new DateTime($weekdate);
      $week = $date->format("W");
    $insquery = "INSERT INTO `main_complaints` (`complaintby_id`, `complaint_by`, `costcent`, `sub_proj`, `ticket_number`, `sid`, `did`, `bid`, `gpid`, `vid`,`hid`, `cuscontact`, `complaint`,`cid`, `clsdur`, `closedt`, `complaint_status`, `created_on`, `status`,`week`,`bfrwrkpic`) VALUES ('$complaintby_id', '$complaint_by', '$costcent','$sub_proj', '$ticket_number','','','', '', '','$hid', '$cuscontact', '$complaint','$cid', '$clsdur', '$closedt', '1', '$created_on', '2','$week','$bdocs')";
       
    $sql = mysqli_query($con, $insquery); 
    if ($sql) { 
  
    $sqlqry = mysqli_query($con, "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`, `ticket_number`, `created_on`, `status`) VALUES ('$complaintby_id','$ticket_number','$created_on', '1')");    
      $num_results = count($_POST['cmplnt_assignedto']);

      for($i = 0; $i < $num_results; $i++) {
        $cmplnt_assignedto = $_POST['cmplnt_assignedto'][$i];
// echo $cmplnt_assignedto;exit();

        $inquery = "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`,`ticket_number`, `created_on`, `status`) VALUES ('$cmplnt_assignedto', '$ticket_number', '$created_on', '1')";

        $newsql = mysqli_query($con, $inquery);
// print_r($inquery);
// die();
         $last_id = mysqli_insert_id($con);


        if ($newsql) {
          $message1 = "<p style='color:#1578a5;'><strong>Complaint has been registered Successfully</strong></p>";
          $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$cmplnt_assignedto' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$cmplnt_assignedto'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
            $fetchsql=mysqli_fetch_object($ftchmstrdata);
              $nam=$fetchsql->dept_head;
            $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$costcent);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
         $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`=".$sub_proj);
         $efqs=mysqli_fetch_object($esq);
         $sprj_name=$efqs->spname;
         $amount = "";
          $apprv_id ="$cmplnt_assignedto, $nam";
         $created_id = $complaintby_id;
          $msg = "New Complaint of ticket number  ".  $ticket_number . " is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for Project ". $prj_name  . " and Subproject " . $sprj_name ;
         $page_url = "resco/resco_panel/all_resco_complain.php";
         sendWfnotification($con,$msg,$last_id,"Resco Complaint Register Message",$ticket_number,$amount,$apprv_id,$page_url,$created_id);
        }

        else {
          $message1 = "<p style='color:#1578a5;'><strong>Complaint can't be registered</strong></p>";
        }
      }
    }

    else {
      $message1 = "<p style='color:#1578a5;'><strong>Your complaint is already registered.</strong></p>";
    }
     echo '<script>location.href="given_resco_complain.php"</script>';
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
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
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
      var hid = $("#hid").val();
      var cuscontact = $("#cuscontact").val();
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
     else if( hid ==''){
        $('#project,#vid').css("border","1px solid #D3D3D3");

        $('#hid').css("border","2px solid #ec1313");
        alert("Select Habitat");
        $('#hid').focus();
        return false;
      }
      else if( cuscontact ==''){
        $('#project,#hid').css("border","1px solid #D3D3D3");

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
        $('#project,#hid, #cuscontact').css("border","1px solid #D3D3D3");

        $('#complaint').css("border","2px solid #ec1313");
        alert("Briefly Mention About The Complain");
        $('#complaint').focus();
        return false;
      }

      else if ( clsdur == '') {
        $('#project,#hid, #cuscontact, #complaint').css("border","1px solid #D3D3D3");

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
        $('#project,#hid, #cuscontact, #complaint, #clsdur').css("border","1px solid #D3D3D3");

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
  function loadSubProject(project)
{
    let subprojhtml=''; 
  if(project != '')
  {
      $.ajax({
          url:"subproject_complain.php",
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
            url:"complain_unit.php",
            data:{sub_proj:sub_proj_id,s_id:project},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#unit").html(resp);
            }
          });
        } else {
          $("#unit").html("<option value=''>Select A Sub Project First</option>");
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
    
        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-5"><div class="form-group"><label for="cmplnt_assignedto">Select User</label><select class="form-control" name="cmplnt_assignedto[]" id="cmplnt_assignedto"><option value="">------ SELECT ------</option><?php $qry = "SELECT DISTINCT p.*,v.department_id FROM mstr_emp p LEFT JOIN hr_employee_service_register v ON p.fullname=v.emp_name OR v.emp_name=p.id WHERE v.department_id='19' AND p.status='1' order by `fullname` ASC "; $fqry = mysqli_query($con, $qry); WHILE ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'('.$getqry->contact.')</option>'; }?></select></div></div><label>Action</label><br><button class="btn btn-danger remove_user">Remove</button></div>'); //add input box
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
            <?php require_once('../../header.php'); // include Header Portion ?>                 
            <?php require_once('../../menu.php'); // include Menu Portion ?>              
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
                  <a href="given_resco_complain.php"><button class="btn btn-danger btn-xs" style="font-weight: bold;">Complaints By Me</button></a>
                </span>
                <?php if(isset($message1)) { echo "<i style=color:#33D15B;>".$message1."</i>"; } ?>
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

            <!-- START OF WORKING-PROJECT -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Under Project:</b></h5></legend>
              <div class="col-lg-12">
                      <input type="hidden" class="form-control" name="week" id="week" autocomplete="off">

                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="project">Project</label>
                  <select name="costcent" id="project" class="form-control project" onchange="return loadSubProject(this.value);">
                        <option value="">Project Name</option>
                        <?php

                          $qry = "SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='RESCO'";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->pname .'</option>';
                          }
                        ?>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">  
                <div class="form-group" id="sub" > 
                  <label for="sub_project">Sub Project</label>
                  <select name="sub_proj" id="sub_proj" class="form-control">
                    <option value="">--No Data--</option>
                  </select> 
                </div>
              </div>
               <div class="col-lg-4">  
                <div class="form-group" id="unit" > 
                  <label for="unit">Unit</label>
                  <select name="hid" id="hid" class="form-control">
                    <option value="">--No Data--</option>
                  </select> 
                </div>
              </div>
              </div>
            </fieldset>
            <!-- END OF WORKING-PROJECT -->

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

                         $qry = "SELECT * FROM `mstr_resco_complain_type` WHERE `status`='1' ORDER BY `id`";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->complain_name .'</option>';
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
                      <select class="form-control" name="cmplnt_assignedto[]" id="cmplnt_assignedto">
                        <?php
                          $qry = "SELECT DISTINCT p.*,v.department_id FROM mstr_emp p LEFT JOIN hr_employee_service_register v ON p.fullname=v.emp_name OR v.emp_name=p.id WHERE v.department_id='19' AND p.status='1' order by `fullname` ASC";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'('.$getqry->contact.')</option>';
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
                    <input type="file" name="bfrwrkpic" id="bfrwrkpic" required class="form-control">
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->      

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
