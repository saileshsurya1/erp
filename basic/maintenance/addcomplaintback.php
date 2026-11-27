<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  $tktqry = mysqli_query($con, "SELECT * FROM `main_complaints` WHERE `status`='1' ORDER BY `id` DESC");
  $trows = mysqli_num_rows($tktqry);
  $pad_length = 5;
  $pad_char = 0;

  if ($trows > 0) {
    $rows = mysqli_fetch_object($tktqry);
    
    $tktnum = $rows->ticket_number;
    $number = explode('_',$tktnum);
    $tktno = $number[1]+1;
 
  $str = str_pad($tktno, $pad_length, $pad_char, STR_PAD_LEFT);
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
    $ticket_number = "SIMAIN_".$str;
    $sid = $_POST['sid'];
    $did = $_POST['did'];
    $bid = $_POST['bid'];
    $gpid = $_POST['gpid'];
    $vid = $_POST['vid'];
    $cuscontact = $_POST['cuscontact'];
    $complaint = mysqli_real_escape_string($con, $_POST['complaint']);
    $clsdur = $_POST['clsdur'];
    $closingdt = $_POST['closedt'];
    $closedt = date("Y-m-d", strtotime($closingdt. ' + '.$clsdur.' days'));

    $created_on = date('Y-m-d H:i:s');
    
    $insquery = "INSERT INTO `main_complaints` (`complaintby_id`, `complaint_by`, `costcent`, `ticket_number`, `sid`, `did`, `bid`, `gpid`, `vid`, `cuscontact`, `complaint`, `clsdur`, `closedt`, `complaint_status`, `created_on`, `status`) VALUES ('$complaintby_id', '$complaint_by', '$costcent', '$ticket_number', '$sid', '$did', '$bid', '$gpid', '$vid', '$cuscontact', '$complaint', '$clsdur', '$closedt', '1', '$created_on', '1')";

    $sql = mysqli_query($con, $insquery);
    if ($sql) {	
	
    $sqlqry = mysqli_query($con, "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`, `ticket_number`, `created_on`, `status`) VALUES ('$complaintby_id','$ticket_number','$created_on', '1')");    

      $num_results = count($_POST['cmplnt_assignedto']);

      for($i = 0; $i < $num_results; $i++) {
        $cmplnt_assignedto = $_POST['cmplnt_assignedto'][$i];
        
        $inquery = "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`, `ticket_number`, `created_on`, `status`) VALUES ('$cmplnt_assignedto', '$ticket_number', '$created_on', '1')";

        $newsql = mysqli_query($con, $inquery);

        if ($newsql) {
          $msg = "<p style='color:#1578a5;'><strong>Complaint has been registered Successfully</strong></p>";
        }

        else {
          $msg = "<p style='color:#1578a5;'><strong>Complaint can't be registered</strong></p>";
        }
      }
    }

    else {
      $msg = "<p style='color:#1578a5;'><strong>Your complaint is already registered.</strong></p>";
    }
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
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>

 <script>
  // Form Validation
  $(document).ready(function(){
  	
    $("#usrsbmt").click(function(){
      
      var costcent = $("#costcent").val();
      var sid = $("#sid").val();
      var did = $("#did").val();
      var bid = $("#bid").val();
      var gpid = $("#gpid").val();
      var vid = $("#vid").val();
      var cuscontact = $("#cuscontact").val();
      var complaint = $("#complaint").val();
      var clsdur = $("#clsdur").val();
      var cmplnt_assignedto = $("cmplnt_assignedto").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( costcent ==''){
        $('#costcent').css("border","2px solid #ec1313");
        alert("Select The Cost Center/The Project The Complaint Belongs To");
        $('#costcent').focus();
        return false;
      }

      else if( sid ==''){
        $('#costcent').css("border","1px solid #D3D3D3");

        $('#sid').css("border","2px solid #ec1313");
        alert("Select State");
        $('#sid').focus();
        return false;
      }

      else if( did ==''){
        $('#costcent, #sid').css("border","1px solid #D3D3D3");

        $('#did').css("border","2px solid #ec1313");
        alert("Select District");
        $('#did').focus();
        return false;
      }

      else if( bid == ''){
        $('#costcent, #sid, #did').css("border","1px solid #D3D3D3");

        $('#bid').css("border","2px solid #ec1313");
        alert("Select Block");
        $('#bid').focus();
        return false;
      }

      else if( gpid ==''){
        $('#costcent, #sid, #did, #bid').css("border","1px solid #D3D3D3");

        $('#gpid').css("border","2px solid #ec1313");
        alert("Select Gram Panchayat");
        $('#gpid').focus();
        return false;
      }

      else if( vid ==''){
        $('#costcent, #sid, #did, #bid, #gpid').css("border","1px solid #D3D3D3");

        $('#vid').css("border","2px solid #ec1313");
        alert("Select Village");
        $('#vid').focus();
        return false;
      }

      else if( cuscontact ==''){
        $('#costcent, #sid, #did, #bid, #gpid, #vid').css("border","1px solid #D3D3D3");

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
        $('#costcent, #sid, #did, #bid, #gpid, #vid, #cuscontact').css("border","1px solid #D3D3D3");

        $('#complaint').css("border","2px solid #ec1313");
        alert("Briefly Mention About The Complain");
        $('#complaint').focus();
        return false;
      }

      else if ( clsdur == '') {
        $('#costcent, #sid, #did, #bid, #gpid, #vid, #cuscontact, #complaint').css("border","1px solid #D3D3D3");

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
        $('#costcent, #sid, #did, #bid, #gpid, #vid, #cuscontact, #complaint, #clsdur').css("border","1px solid #D3D3D3");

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
  $(document).ready(function() {
    $("#sid").change(function() { 
      var state_id = $(this).val();
      if(state_id != "") {
        $.ajax({
          url:"district.php",
          data:{sid:state_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#did").html(resp);
			//alert(resp);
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
      if(district_id != "") {
        $.ajax({
          url:"block.php",
          data:{did:district_id},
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
      if(block_id != "") {
        $.ajax({
          url:"grampanchayat.php",
          data:{bid:block_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#gpid").html(resp);
          }
        });
      } else {
        $("#gpid").html("<option value=''>Select A Block First</option>");
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#gpid").change(function() { 
      var gp_id = $(this).val();
      if(gp_id != "") {
        $.ajax({
          url:"village.php",
          data:{gpid:gp_id},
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
    var maxfields = 10; //Maximum input boxes allowed
    var wrapper = $(".assignComplaint"); //Fields wrapper
    var addbtn = $(".Add"); //Add button ID
   
    var i = 1; //initlal text box count
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-5"><div class="form-group"><label for="cmplnt_assignedto">Select User</label><select class="form-control" name="cmplnt_assignedto[]" id="cmplnt_assignedto"><option value="">------ SELECT ------</option><?php $qry = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC"; $fqry = mysqli_query($con, $qry); WHILE ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'</option>'; }?></select></div></div><label>Action</label><br><button class="btn btn-danger remove_user">Remove</button></div>'); //add input box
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
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

            <!-- START OF WORKING-PROJECT -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Under Project:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                      <label for="costcent">Cost Center</label>
                      <select name="costcent" id="costcent" class="form-control" required>
                        <option value="">Project Name</option>
                        <?php

                          $qry = "SELECT * FROM `prj_project` where `status`='1' ORDER BY `id`";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->pname .'</option>';
                          }
                        ?>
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
                        <option value="">Select State</option>
                        <?php

                          $qry = "SELECT * FROM `prj_state` WHERE `status`='1' ORDER BY `id`";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->sname .'</option>';
                          }
                        ?>
                      </select>
                  </div>
    				    </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="dname">District</label>
                      <select name="did" id="did" class="form-control" required>
                        <option value="">Select District</option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="bname">Block</label>
                      <select name="bid" id="bid" class="form-control" required>
                        <option value="">Select Block</option>
                      </select>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-7">
                  <div class="form-group">
                    <label for="gpname">Gram Panchayat</label>
                    <select name="gpid" id="gpid" class="form-control" required>
                      <option value="">Select Gram Panchayat</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-5">
                  <div class="form-group">
                    <label for="vname">Village</label>
                    <select name="vid" id="vid" class="form-control" required>
                      <option value="">Select Village</option>
                    </select>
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
                    <input type="text" class="form-control" name="cuscontact" id="cuscontact" placeholder="Contact Number" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="complaint">Complaint</label>
                    <textarea class="form-control" name="complaint" id="complaint" rows="4" placeholder="Briefly mention the complaint details" style="resize: none;"></textarea>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="clsdur">Closing Duration</label>
                    <div class="input-group">
                      <input type="text" class="form-control" name="clsdur" id="clsdur" placeholder="Complaint Closing Duration" autocomplete="off">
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

                          $qry = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'</option>';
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

    </body>
</html>
