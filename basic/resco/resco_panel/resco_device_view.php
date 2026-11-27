<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php');
  error_reporting(0);
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php
$referrer=basename($_SERVER['HTTP_REFERER']);
if(isset($_GET['id']))
{
  $id = $_GET['id'];
  $session_id = $_SESSION['ERP_SESS_ID'];
  // $fststg_admin = array("89","74"); //89-ajeet kumar singh 74-sushant sir 
  // $scndstg_admin = array("456"); //456-Gopal ji mishra, 16-Paresh kumar Samantray
  // $scndstg_apvl = "456"; //456-Gopal ji mishra
  
  $fststg_admin = array("489");  // deepika biswal
  $scndstg_admin = array("615"); //615=jogasish sir
  $scndstg_apvl = "615"; //456-Gopal ji mishra
  /************fetch all data**********/
  $query = mysqli_query($con,"SELECT x.*, y.pname, z.spname, a.fullname,d.unit AS unt_nm FROM `resco_device_details` x 
    LEFT JOIN prj_project y ON x.project = y.id 
    LEFT JOIN prj_subproject z ON x.sub_project = z.id 
    LEFT JOIN mstr_emp a ON x.created_by = a.id 
    LEFT JOIN `resco_prjdetails` d ON x.unit = d.id 
    WHERE x.status ='1' AND x.id='$id'");
  $fetch = mysqli_fetch_object($query);
  ?>
  <?php
  /*************Approval 1st and 2nd stage start*************/
  $apvl_stg = '';
  if(in_array($session_id, $fststg_admin)){
    $apvl_stg = '1';
    $apprv_id =  "$fetch->created_by,$scndstg_apvl";

    $notmsg = "This Device name ".$fetch->device_name." Unit Key ".$fetch->device_key. " Of " .$fetch->unit. " is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
  }
  if(in_array($session_id, $scndstg_admin)){
    $apvl_stg = '2';
    $apprv_id = $fetch->created_by;

    $notmsg = "This Device name ".$fetch->device_name." Unit Key ".$fetch->device_key. " Of " .$fetch->unit. " is 2nd Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
  }
  if(isset($_POST['apvl_btn']))
  {
    $referrer=base64_decode($_POST['referrer']);
    $reason_msg = $_POST['reason_msg'];
    $created_on = date('Y-m-d ');
    $update = mysqli_query($con, "UPDATE resco_device_details SET apval_status = '$apvl_stg', aproval_by = '$session_id' WHERE `id`='$id' AND status='1'");

    $insert = mysqli_query($con, "INSERT INTO resco_device_detlsapvl (`devic_id`, `status`, `approve_by`, `msg`,`approve_dt`) VALUES ('$id', '$apvl_stg', '$session_id', '$reason_msg', '$created_on')");
    
    if($update && $insert){
      $msg="Device Details Approve successfully";
      
      ///*********1st and 2nd stage Notification Approval start***********//
      $device_key = $fetch->device_key;
      //$apprv_id =  "$fetch->created_by,$scndstg_apvl";
      $last_id = $id;
      $created_id = $_SESSION['ERP_SESS_ID'];
      $page_url = "resco/resco_panel/resco_device_list.php";
      sendWfnotification($con,$notmsg,$last_id,"Device Details",$device_key,"",$apprv_id,$page_url,$created_id);
      if($referrer=="pendingapprovals.php"){
        echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
        exit();
      }
      else
      {
        ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="resco_device_view.php?msg=<?php echo $msg; ?>&id=<?php echo $id; ?>"} , 100);
        </script>
        <?php
      }
    }
    else {
      $msgel="Unsuccessfull In Approving Procurement Request...Retry Again";
    }
  }  
  /*************Approval 1st and 2nd stage end*************/
  /*************Recheck 1st and 2nd stage start*************/
  $reck_stg = '';
  if(in_array($session_id, $fststg_admin)){
    $reck_stg = '3';
    $notmsg = "This Device name ".$fetch->device_name." Unit Key ".$fetch->device_key. " Of " .$fetch->unit. " is 1st Stage Recheck Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
  }
  if(in_array($session_id, $scndstg_admin)){
    $reck_stg = '5';
    $notmsg = "This Device name ".$fetch->device_name." Unit Key ".$fetch->device_key. " Of " .$fetch->unit. " is 2nd Stage Recheck Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
  }
  if(isset($_POST['recheck_btn']))
  {
    $referrer=base64_decode($_POST['referrer']);
    $reason_msg = $_POST['reason_msg'];
    $created_on = date('Y-m-d ');
    $update = mysqli_query($con, "UPDATE resco_device_details SET apval_status = '$reck_stg', aproval_by = '$session_id' WHERE `id`='$id' AND status='1'");

    $insert = mysqli_query($con, "INSERT INTO resco_device_detlsapvl (`devic_id`, `status`, `approve_by`, `msg`,`approve_dt`) VALUES ('$id', '$reck_stg', '$session_id', '$reason_msg', '$created_on')");
    
    if($update && $insert){
      $msg="Device Details Recheck successfully";
      
      $device_key = $fetch->device_key;
      $apprv_id =  $fetch->created_by;
      $last_id = $id;
      $created_id = $_SESSION['ERP_SESS_ID'];
      $page_url = "resco/resco_panel/resco_device_list.php";
      sendWfnotification($con,$notmsg,$last_id,"Device Details",$device_key,"",$apprv_id,$page_url,$created_id);
      if($referrer=="pendingapprovals.php"){
        echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
        exit();
      }
      else
      {
        ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="resco_device_view.php?msg=<?php echo $msg; ?>&id=<?php echo $id; ?>"} , 100);
        </script>
        <?php
      }
    }
    else {
      $msgel="Unsuccessfull In Recheck Procurement Request...Retry Again";
    }
  }  
  /*************Recheck 1st and 2nd stage end*************/
  /*************Reject 1st and 2nd stage start*************/
  $cncl_stg = '';
  if(in_array($session_id, $fststg_admin)){
    $cncl_stg = '4';
    $notmsg = "This Device name ".$fetch->device_name." Unit Key ".$fetch->device_key. " Of " .$fetch->unit. " is 2nd Stage Reject Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
  }
  if(in_array($session_id, $scndstg_admin)){
    $cncl_stg = '6';
    $notmsg = "This Device name ".$fetch->device_name." Unit Key ".$fetch->device_key. " Of " .$fetch->unit. " is 2nd Stage Reject Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
  }
  if(isset($_POST['reject_btn']))
  {
    $referrer=base64_decode($_POST['referrer']);
    $reason_msg = $_POST['reason_msg'];
    $created_on = date('Y-m-d ');

    $update = mysqli_query($con, "UPDATE resco_device_details SET apval_status = '$cncl_stg', aproval_by = '$session_id' WHERE `id`='$id' AND status='1'");

    $insert = mysqli_query($con, "INSERT INTO resco_device_detlsapvl (`devic_id`, `status`, `approve_by`, `msg`,`approve_dt`) VALUES ('$id', '$cncl_stg', '$session_id', '$reason_msg', '$created_on')");
    
    if($update && $insert){
      $msg="Device Details Reject successfully";
      
      ///*********1st and 2nd stage Notification reject start***********//
      $device_key = $fetch->device_key;
      $apprv_id =  $fetch->created_by;
      $last_id = $id;
      $created_id = $_SESSION['ERP_SESS_ID'];
      $page_url = "resco/resco_panel/resco_device_list.php";
      sendWfnotification($con,$notmsg,$last_id,"Device Details",$device_key,"",$apprv_id,$page_url,$created_id);
      if($referrer=="pendingapprovals.php"){
        echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
        exit();
      }
      else
      {
        ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="resco_device_view.php?msg=<?php echo $msg; ?>&id=<?php echo $id; ?>"} , 100);
        </script>
        <?php
      }
    }
    else {
      $msgel="Unsuccessfull In Reject Procurement Request...Retry Again";
    }
  }  
  /*************Reject 1st and 2nd stage end*************/
  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
     
      <title>RESCO Device View: Suryam Group</title>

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
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
  
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
    
      <link rel="shortcut icon" href="../../images/favicon.png" />
    
      <!-- Calendar -->
      <script type="text/javascript" src="../../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
      <!-- //Calendar -->

      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" />    
      <!-- // Used For Auto Typing Search-->    
    
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
      $(document).ready(function() { 
        startclock ();
      })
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
              <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Device Details</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->  
            <span style="float:right;">
              <?php if(isset($_GET['ex'])) { ?>
                <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button> -->
                <a href="resco_device_list.php" onClick='javascript:void(0)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
              <?php
              }else{ ?>
                <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button> -->
                <a href="resco_device_list.php" onClick='javascript:void(0)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
              <?php } ?>
            </span> 
            <?php 
            if(isset($_GET['msg'])) { 
              $msg = $_GET['msg'];
              echo "<i style=color:#33D15B;>".$msg."</i>";
            } ?>
            <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
            <?php if(isset($_GET['msger'])) { 
              $msg = $_GET['msger'];
              echo "<i style=color:#D71313;>".$msg."</i>";
             } ?>
          </div>
          <fieldset>
            <legend  style="color: #5bc0de; font-weight: bolder;">Details:</legend>
            <div class="col-lg-12">
              <!--get unit details-->
              <?php 
              // $result = mysqli_query($con, "SELECT * FROM `resco_device_details` WHERE `id`='".$_GET['id']."' ");
              
              // while($fetch=mysqli_fetch_object($result))
              // {
              //   $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->project'");
              //   $fetch_prj = mysqli_fetch_object($project);

              //   $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->sub_project'");
              //   $fetch_subprj = mysqli_fetch_object($sub_project);
                if ($fetch->category=='Inverter') 
                {
                  ?>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Project:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->pname;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Sub Project:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->spname;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Billing Milestone:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->unt_nm; ?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Device Category:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->category?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Device Name:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->device_name?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Unit Key:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->device_key?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Brand:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->brand?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Brand Model:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->brand_model?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Operational Start Hour:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->operational_start_hr?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Operational Start Minute:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->operational_start_min?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Operational End Hour:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->operational_end_hr?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Operational End Minute:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->operational_end_min?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Panel Brand:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->panel_brand?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Panel Model:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->panel_model?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">DC Capacity:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->dc_capacity?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">AC Capacity:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->ac_capacity?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Panel Count:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->panel_count?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Tags:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->tags?>" readonly>
                    </div>
                  </div>
                  <?php
                }
                if($fetch->category == 'WMS') 
                {
                  ?>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Project:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->pname;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Sub Project:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->spname;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Billing Milestone:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->unt_nm?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Device Category:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->category?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Device Name:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->device_name?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Unit Key:</label>
                      <input type="text" class="form-control" autocomplete="off" value="<?php echo $fetch->device_key?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Brand:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->brand?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Brand Model:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->brand_model?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Operational Start Hour:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->operational_start_hr?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Operational Start Minute:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->operational_start_min?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Operational End Hour:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->operational_end_hr?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Operational End Minute:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->operational_end_min?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Tags:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->tags?>" readonly>
                    </div>
                  </div>
                  <?php
                }
                if($fetch->category == 'Meter') 
                {
                  ?>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Project:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->pname;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Sub Project:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->spname;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Billing Milestone:</label>
                      <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->unt_nm?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_name">Device Name:</label>
                      <input type="text" name="device_name" id="device_name" class="form-control" autocomplete="off"  value = "<?php echo $fetch->device_name; ?>" readonly >
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="device_key">Unit Key:</label>
                      <input type="text" name="device_key" id="device_key" class="form-control" autocomplete="off" value = "<?php echo $fetch->device_key; ?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="category">Category:</label>
                      <input type="text" name="category" id="category" class="form-control" value="<?php echo $fetch->category; ?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4" style="display: none;">
                    <div class="form-group">
                      <label for="created_date"> Unit Created Date:</label>
                      <input type="text" name="created_date" id="created_date" class="form-control" autocomplete="off"  value = "<?php echo $fetch->unit_created;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4"  style="display: none;">
                    <div class="form-group">
                      <label for="device_nu">Device Phone Number:</label>
                      <input type="text" name="device_nu" id="device_nu" class="form-control" onkeypress="return validateNumber(event);" autocomplete="off" value = "<?php echo $fetch->device_ph;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4" style="display: none;">
                    <div class="form-group" >
                      <label for="expiry_date">Expiry Date:</label>
                      <input type="text" name="expiry_date" id="expiry_date" class="form-control" autocomplete="off" value = "<?php echo $fetch->expiry_dt; ?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="brand">Brand:</label>
                      <input type="text" name="brand" id="brand" class="form-control" autocomplete="off" value = "<?php echo $fetch->brand; ?>" readonly >
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="brand_model">Brand Model:</label>
                      <input type="text" name="brand_model" id="brand_model" class="form-control" autocomplete="off" value = "<?php echo $fetch->brand_model;?>" readonly >
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="start_hr">Operational Start Hour:</label>
                      <input type="text" name="start_hr" id="start_hr" class="form-control" autocomplete="off" value = "<?php echo $fetch->operational_start_hr;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="start_min">Operational Start Minute:</label>
                      <input type="text" name="start_min" id="start_min" class="form-control" autocomplete="off" value = "<?php echo $fetch->operational_start_min;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="end_hr">Operational End Hour:</label>
                      <input type="text" name="end_hr" id="end_hr" class="form-control" autocomplete="off" value = "<?php echo $fetch->operational_end_hr;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="end_min">Operational End Minute:</label>
                      <input type="text" name="end_min" id="end_min" class="form-control" autocomplete="off" value = "<?php echo $fetch->operational_end_min;?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="meter_type">Meter Type:</label>
                      <input type="text" name="meter_type" id="meter_type" class="form-control" autocomplete="off" value = "<?php echo $fetch->meter_type;?>" readonly>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="tags">Tags:</label>
                      <input type="text" name="tags" id="tags" class="form-control" autocomplete="off"  value = "<?php echo $fetch->tags;?>" readonly>
                    </div>
                  </div>
                  <?php
                }
              ?>
            </div>
          </fieldset>
          <?php if($fetch->apval_status != '0') 
          { 
            ?>
            <fieldset>
              <legend><h5><b style="color: #5bc0de;">Approval Status:</b></h5></legend>
              <div class="col-lg-12">
                <table class="table table-striped">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th>Status</th>
                      <th>Msg</th>
                      <th>Approved By</th>
                      <th>Approved Date</th>
                    </tr> 
                  </thead>
                  <tbody>
                    <?php
                    $approve = mysqli_query($con,"SELECT * FROM `resco_device_detlsapvl` WHERE  devic_id ='$id'");
                    if(mysqli_num_rows($approve)>0)
                    {
                      $k=1;
                      while($fetch_approval_data = mysqli_fetch_object($approve))
                      {
                      ?>
                        <tr>
                          <td><?php echo $k;?></td>
                          <td>
                            <?php
                            if($fetch_approval_data->status == 1) 
                            { echo "1st Stage (Approved)";} 
                            if($fetch_approval_data->status == 2) 
                            {echo "Approved";} 
                            if($fetch_approval_data->status == 3) 
                            {echo "1st Stage (Recheck)";}
                            if($fetch_approval_data->status == 4) 
                            {echo "1st Stage (Reject)";}
                            if($fetch_approval_data->status == 5) 
                            { echo "2nd Stage (Recheck)";}
                            if($fetch_approval_data->status == 6) 
                            { echo "2nd Stage (Reject)";}  
                            ?>
                          </td>
                          <td><?php echo $fetch_approval_data->msg ; ?></td>
                          <td>
                            <?php
                              $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_approval_data->approve_by'");
                              $fetch_name = mysqli_fetch_object($name);
                              echo $fetch_name->fullname;
                            ?>
                          </td>
                          <td><?php echo $fetch_approval_data->approve_dt ; ?></td>
                        </tr>
                      <?php
                      $k++;
                      } 
                    }else{
                      echo "<tr><td colspan='4' style='text-align: center;'> No Record Found </td></tr>";
                    } ?>
                  </tbody>
                </table>
              </div>
            </fieldset>
            <?php 
          } 
          ?>
          
          <?php
          ///**********approval status***************// 
          $apvl_status = $fetch->apval_status;
          if(in_array($session_id, $fststg_admin)){
            $get_status = 0;
          }
          if(in_array($session_id, $scndstg_admin)){
            $get_status = 1;
          }
          if($apvl_status == $get_status)
          {
          ?>
            <fieldset>
              <legend><h5><b style="color: #5bc0de;">Update Status:</b></h5></legend>
              <!-- new work -->
              <div class="row">
                <form method="POST">
                  <div class="col-lg-9">
                    <div class="form-group">
                      <label for="reason">Reason :</label>
                      <textarea class="form-control" style="resize: none;" rows="3" name="reason_msg" id="reason_msg" placeholder="Mention the Reason of Approval/Recheck/Reject"></textarea>
                    </div>
                  </div>
                  <div class="col-lg-3" style="padding-top:20px;">
                    <input type="submit" name="reject_btn" id="reject_btn" value="Reject" class="btn btn-danger" style="margin-right:15px;float: right;margin-bottom:5px;" onclick="return loadinput3()">
                    <input type="submit" name="recheck_btn" id="recheck_btn" value="Recheck" class="btn btn-warning" style="margin-right:15px;float: right;margin-bottom:5px;" onclick="return loadinput3()">
                    <input type="submit" name="apvl_btn" id="apvl_btn" value="Approve" class="btn btn-success" style="margin-right:15px;float: right;" onclick="return loadinput3()">
                  </div>
                </form>                                            
              </div>
              <div class="row" id="errordiv3" style="display: none;padding-left:20px;">
                  <strong style="color:red;" id="errormsg3"></strong>
              </div>
              <!-- new work -->
            </fieldset>
          <?php } ?>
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
    <script>
      function loadinput3(){
        var reason=$("#reason_msg").val();
        if(reason==""){
          $("#errormsg3").text("! Reason is Mandatory");
          $("#errordiv3").show().delay(5000).fadeOut();
          return false;
        }else{
          return true;
        }
      }
    </script>
    <!-- <script type="text/javascript">
      $(document).ready(function(){
        $("#rejectsbmt").css("visibility", "hidden");
          $("#reject").click(function(){
            var r = confirm("Are you sure you want to reject?");
            if (r == true) {
              $.post( "msg_resco.php", function( data ) {

                $( "#msg_box" ).html( data );
                $("#reject").css("visibility", "hidden");
                $("#approvesbmt").css("visibility", "hidden");
                $("#rejectsbmt").css("visibility", "visible");
              });
            }
         });
      });
    </script>
    <script type="text/javascript">
      $(document).ready(function(){
        $("#rejectsbmt").click(function(){
          var message = $("#message_level").val();
          if(  message ==''){
            $('#message_level').css("border","2px solid #ec1313");

            alert("Please mention message for your decline");
            $('#message_level').focus();
            return false;
          }
        });
      });
    </script> -->
  </html>
<?php
  }
?>