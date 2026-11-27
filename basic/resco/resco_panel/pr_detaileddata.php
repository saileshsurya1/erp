<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php');
  error_reporting(0);
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php
if(isset($_GET['p_id']))
{
  $id = $_GET['p_id'];
  $session_id = $_SESSION['ERP_SESS_ID'];
  $fststg_admin = array("89"); //89-ajeet kumar singh 74-sushant sir 
  $scndstg_admin = array("1"); //456-Gopal ji mishra, 1-kk sir
  $scndstg_apvl = "1"; //456-Gopal ji mishra, 1-kk sir
  /************fetch all data**********/
  $query = mysqli_query($con,"SELECT * FROM `resco_pr_req` WHERE  id ='$id'");
  $fetch = mysqli_fetch_object($query);
  ?>
  <?php
  /*************Approval 1st and 2nd stage start*************/
  if(isset($_POST['apvl_btn']))
  {
    $created_on = date('Y-m-d');
    $reason_msg = $_POST['reason_msg'];
    if(in_array($session_id, $fststg_admin)){
      $update = mysqli_query($con, "UPDATE resco_pr_req SET approval = '1', update_date = '$created_on', approved_by = '$session_id' WHERE `id`='$id' AND status='1'");

      $insert = mysqli_query($con, "INSERT INTO resco_approval_accept (`rel_id`,`status`,`approve_by`, `msg`, `approve_dt`) VALUES ('$id', '1', '$session_id', '$reason_msg', '$created_on')");
      //$last_id1 = mysqli_insert_id($con);

      $get_stus = mysqli_query($con,"SELECT * FROM `resco_pr_req_details` WHERE `unique_id`='$fetch->unique_id'");
      while($ftch_stus = mysqli_fetch_object($get_stus)){
        $uniqueid = $ftch_stus->unique_id;
        $update_query = mysqli_query($con, "UPDATE `resco_pr_req_details` SET `apvl_stus`='1' WHERE unique_id='$uniqueid'"); 
      }

      ///*********1st stage Notification start***********//
      $rescopr_no = $fetch->rescopr_no;
      $apprv_id =  "$fetch->placed_by,$scndstg_apvl";
      $created_id = $_SESSION['ERP_SESS_ID'];
      $msg = "This Request ".$rescopr_no." is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
      $last_id = $id;
      $page_url = "resco/resco_panel/resco_pr_req.php";
      sendWfnotification($con,$msg,$last_id,"Procurement Request",$rescopr_no,"",$apprv_id,$page_url,$created_id);

    }
    if(in_array($session_id, $scndstg_admin)){
      $update_fnl = mysqli_query($con, "UPDATE resco_pr_req SET approval = '2', update_date = '$created_on', approved_by = '$session_id' WHERE `id`='$id' AND status='1' ");

      $insert = mysqli_query($con, "INSERT INTO resco_approval_accept (`rel_id`, `status`, `approve_by`, `msg`,`approve_dt`) VALUES ('$id', '2', '$session_id', '$reason_msg', '$created_on')");
      //$last_id2 = mysqli_insert_id($con);
      
      $get_stus = mysqli_query($con,"SELECT * FROM `resco_pr_req_details` WHERE `unique_id`='$fetch->unique_id'");
      while($ftch_stus = mysqli_fetch_object($get_stus)){
        $uniqueid = $ftch_stus->unique_id;
        $update_query = mysqli_query($con, "UPDATE `resco_pr_req_details` SET `apvl_stus`='2' WHERE unique_id='$uniqueid'"); 
        ///echo "UPDATE `resco_pr_req_details` SET `apvl_stus`='2' WHERE unique_id='$uniqueid'"; exit();
      }
      ///*********2nd stage Notification start***********//
      $rescopr_no = $fetch->rescopr_no;
      $apprv_id =  $fetch->placed_by;
      $created_id = $_SESSION['ERP_SESS_ID'];
      $msg = "This Request ".$rescopr_no." is Final Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
      $last_id = $id;
      $page_url = "resco/resco_panel/resco_pr_req.php";
      sendWfnotification($con,$msg,$last_id,"Procurement Request",$rescopr_no,"",$apprv_id,$page_url,$created_id);
    }
    if($update && $insert && $update_query){
      $msg="Procurement request approved successfully";

      if(isset($_GET['ex']))
      {
         echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
        ///echo '<script>location.href="resco_pr_req.php"</script>';
      //}
      ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="pr_detaileddata.php?msg=<?php echo $msg; ?>&p_id=<?php echo $id; ?>"} , 100);
      </script>
      <?php
      }
    }
    else {
     $msgel="Unsuccessfull in approving procurement request...retry again";
    }
    
    if($update_fnl){
      $msg="Procurement request approved successfully";
      include_once('../../project/panel/Telegram/server/RescoReqApvTlgrm.php'); // Telegram Notification
      if(isset($_GET['ex']))
      {
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
        ///echo '<script>location.href="resco_pr_req.php"</script>';
      //}
      ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="pr_detaileddata.php?msg=<?php echo $msg; ?>&p_id=<?php echo $id; ?>"} , 100);
      </script>
      <?php
      }
    }
    else {
      $msgel="Unsuccessfull in approving procurement request...retry again";
    }
  }
  /*************Approval 1st and 2nd stage end*************/
  /*************Reject 1st and 2nd stage start*************/
  $cncl_stg = '';
  $created_id = '';
  if(in_array($session_id, $fststg_admin)){
    $cncl_stg = '3';
    //$created_id = $_SESSION['ERP_SESS_ID'];
    $msg = "This Request ".$rescopr_no." is 1st Stage Cancel Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
  }
  if(in_array($session_id, $scndstg_admin)){
    $cncl_stg = '4';
    //$created_id = $_SESSION['ERP_SESS_ID'];
    $msg = "This Request ".$rescopr_no." is 2nd Stage Cancel Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
  }
  if(isset($_POST['reject_btn']))
  {
    $reason_msg = $_POST['reason_msg'];
    $created_on = date('Y-m-d ');
    $update = mysqli_query($con, "UPDATE resco_pr_req SET approval = '$cncl_stg', update_date = '$created_on', approved_by = '$session_id' WHERE `id`='$id' AND status='1'");
    //$insert = mysqli_query($con,"INSERT INTO resco_approval_accept (`rel_id`,`status`,`approve_by`,`approve_dt`) VALUES ('$id','3','$updated_by','$created_on')");
    $insert = mysqli_query($con, "INSERT INTO resco_approval_accept (`rel_id`, `status`, `approve_by`, `msg`,`approve_dt`) VALUES ('$id', '$cncl_stg', '$session_id', '$reason_msg', '$created_on')");
    //$last_id2 = mysqli_insert_id($con);

    $get_stus = mysqli_query($con,"SELECT * FROM `resco_pr_req_details` WHERE `unique_id`='$fetch->unique_id'");
    while($ftch_stus = mysqli_fetch_object($get_stus)){
      $uniqueid = $ftch_stus->unique_id;
      $update_query = mysqli_query($con, "UPDATE `resco_pr_req_details` SET `apvl_stus`='$cncl_stg' WHERE unique_id='$uniqueid'"); 
    }
    ///*********1st and 2nd stage Notification reject start***********//
    $rescopr_no = $fetch->rescopr_no;
    $apprv_id =  $fetch->placed_by;
    $last_id = $id;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $page_url = "resco/resco_panel/resco_pr_req.php";
    sendWfnotification($con,$msg,$last_id,"Procurement Request",$rescopr_no,"",$apprv_id,$page_url,$created_id);

    if($update && $insert){
      $msg="Procurement request rejected successfully";
      if(isset($_GET['ex']))
      {
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
        ///echo '<script>location.href="resco_pr_req.php"</script>';
      //}
      ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="pr_detaileddata.php?msg=<?php echo $msg; ?>&p_id=<?php echo $id; ?>"} , 100);
      </script>
      <?php
      }
    }
    else {
      $msgel="Unsuccessfull in rejecting procurement request...retry again";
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
     
      <title>RESCO Procurement View: Suryam Group</title>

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
              <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Procurement Request Details</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->  
            <span style="float:right;">
              <?php if(isset($_GET['ex'])) { ?>
                <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button> -->
                <a href="../../approvals/pendingapprovals.php" onClick='javascript:void(0)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
              <?php
              }else{ ?>
                <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                <!-- <a href="resco_pr_req.php" onClick='javascript:void(0)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a> -->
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
            <legend  style="color: #5bc0de; font-weight: bolder;">Information:</legend>
            <div class="col-lg-12">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Request No:</label>
                   <?php if(mysqli_num_rows($query) > 0) {echo $fetch->rescopr_no;} ?>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Organisation:</label>
                   <?php if(mysqli_num_rows($query) > 0)
                    {
                      $org = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `id`= '$fetch->org'AND status='1'");
                      $fetch_orj = mysqli_fetch_object($org);
                      echo $fetch_orj->organisation;
                    } ?>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Project:</label>
                  <?php if(mysqli_num_rows($query) > 0) {
                    $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->project_id'AND status='1'");
                    $fetch_prj = mysqli_fetch_object($project);
                    echo $fetch_prj->pname;
                  } ?>
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Sub Project:</label>
                   <?php if(mysqli_num_rows($query) > 0) {
                    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->subprj_id'AND status='1'");
                     $fetch_subprj = mysqli_fetch_object($sub_project);
                     echo $fetch_subprj->spname;
                   } ?>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Placed By:</label>
                  <?php if(mysqli_num_rows($query) > 0) {
                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->placed_by'AND status='1'");
                    $fetch_name = mysqli_fetch_object($name);
                    echo $fetch_name->fullname;
                  } ?>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Request Date:</label>
                    <?php if(mysqli_num_rows($query) > 0) {echo $fetch->present_date;} ?>
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Contact Person:</label>
                  <?php if(mysqli_num_rows($query) > 0) { 
                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->contact_person'AND status='1'");
                    $fetch_name = mysqli_fetch_object($name);
                    echo $fetch_name->fullname;} ?>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Alternate Mobile Numbers:</label>
                  <?php if(mysqli_num_rows($query) > 0) {echo $fetch->contact_no;} ?>
                </div>
              </div>
              <?php if($fetch->office_no !='') {?>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Office Number:</label>
                  <?php echo $fetch->office_no; ?>
                </div>
              </div>
              <?php }?>
            </div>
            <div class="col-lg-12">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Shipping Address:</label>
                  <?php if(mysqli_num_rows($query) > 0) {echo $fetch->shipping;} ?>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="serial">Request Message:</label>
                  <?php if(mysqli_num_rows($query) > 0) {echo $fetch->message;} ?>
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <legend><h5><b style="color: #5bc0de;">Materials:</b></h5></legend>
            <div class="col-lg-12">
              <table class="table table-striped">
                <thead> 
                  <tr> 
                    <th>Slno</th>
                    <th>Material</th>
                    <th>Description</th>
                    <th>UOM</th>
                    <th>HSN</th>
                    <th>QTY</th>
                  </tr> 
                </thead>
                <tbody>
                  <?php
                  $query1 = mysqli_query($con,"SELECT * FROM `resco_pr_req_details` WHERE `unique_id` = '$fetch->unique_id'");
                  $i=1;
                  while ($ftch_req = mysqli_fetch_object($query1))
                  { ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td>
                      <?php 
                      if(mysqli_num_rows($query1)>0)
                      {
                        $material = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = '$ftch_req->material'AND status='1'");
                        $fetch_mat = mysqli_fetch_object($material);
                        echo $fetch_mat->material_name;
                      }
                      ?>
                      </td>
                      <td>
                        <?php 
                        if(mysqli_num_rows($query1)>0){
                          echo $ftch_req->description ;
                        } ?>
                      </td>
                      <td>
                        <?php 
                        if(mysqli_num_rows($query1)>0){
                          echo $ftch_req->uom ;
                        } ?>
                      </td>
                      <td>
                        <?php 
                        if(mysqli_num_rows($query1)>0){
                          echo $ftch_req->hsn ;
                        } ?>
                      </td>
                      <td>
                        <?php 
                        if(mysqli_num_rows($query1)>0){
                          echo $ftch_req->qty ;
                        } ?>
                      </td>
                    </tr>
                  <?php
                  $i++;
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </fieldset>
          <?php if($fetch->approval != '0') {?>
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
                  $approve = mysqli_query($con,"SELECT * FROM `resco_approval_accept` WHERE  rel_id ='$id'");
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
                          {echo "1st Stage (Reject)";}
                          if($fetch_approval_data->status == 4) 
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
          <?php } ?>
          <!-- <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <div class="col-lg-12">
              <div id="msg_box"></div>
                </div> -->
          <?php
          // if(mysqli_num_rows($query) > 0)
          // {

          //   if($fetch->approval == '0' && $_SESSION['ERP_SESS_ID'] == '74')//89-ajeet kumar singh
          
          // {
          ?>
          <!-- <div class="col-lg-12">
             <input type="button" name="reject"  id="reject" value="REJECT" class="btn btn-danger mr-2" style="float:right;">
              <input type="submit" name="approvesbmt"  id="approvesbmt" value="APPROVE"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >  
              <input type="submit" name="rejectsbmt"  id="rejectsbmt" value="REJECT"   class="btn btn-danger mr-2" style="float: right; margin-right: 20px;" >      
          </div> -->
           <?php
         //}
         // else if($fetch->approval == '1' && ($_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '202'))  ///202-Debajyoti Gupta, 16-Paresh kumar Samantray
         // {
          ?>
          <!-- <div class="col-lg-12">

             <input type="button" name="reject"  id="reject" value="REJECT" class="btn btn-danger mr-2" style="float:right;">
              <input type="submit" name="approvesbmt"  id="approvesbmt" value="APPROVE"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >  
              <input type="submit" name="rejectsbmt"  id="rejectsbmt" value="REJECT"   class="btn btn-danger mr-2" style="float: right; margin-right: 20px;" >      
          </div> -->
          <?php
        //   }
         
        // }
         ?>
        <!-- </form> -->
        <?php 
        $apvl_status = $fetch->approval;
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
                <div class="col-lg-10">
                  <div class="form-group">
                    <label for="reason">Reason :</label>
                    <textarea class="form-control" style="resize: none;" rows="3" name="reason_msg" id="reason_msg" placeholder="Mention the Reason of Approval/ Reject"></textarea>
                  </div>
                </div>
                <div class="col-lg-2" style="padding-top:20px;">
                  <input type="submit" name="reject_btn" id="reject_btn" value="Reject" class="btn btn-danger" style="margin-right:15px;float: right;margin-bottom:5px;" onclick="return loadinput3()">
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