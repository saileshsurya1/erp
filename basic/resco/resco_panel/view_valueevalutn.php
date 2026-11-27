<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php');
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php
if(isset($_GET['id']))
{
  $id = $_GET['id'];
  $session_id = $_SESSION['ERP_SESS_ID'];
  $admin_apvl= array("489","615");  // deepika biswal , 615- jogasish barik 
  
  /************fetch all data in resco_valuation_add table **********/
  $query = mysqli_query($con,"SELECT x.*, y.pname, z.spname, a.fullname FROM `resco_valuation_add` x 
    LEFT JOIN prj_project y ON x.project_id = y.id 
    LEFT JOIN prj_subproject z ON x.subproject_id = z.id 
    LEFT JOIN mstr_emp a ON x.created_by = a.id WHERE x.status ='1' AND x.id='$id' ");
  $fetch = mysqli_fetch_object($query);
}
/// project according valuaton start/////
if(isset($_GET['p_id']))
{
  $id = $_GET['p_id'];
  $session_id = $_SESSION['ERP_SESS_ID'];
  $admin_apvl= array("489","615");  // deepika biswal , 615- jogasish barik 
  
  /************fetch all data in prj_valuation table**********/
  $query = mysqli_query($con,"SELECT x.*, y.pname, z.spname FROM `prj_valuation` x 
    LEFT JOIN prj_project y ON x.project_id = y.id 
    LEFT JOIN prj_subproject z ON x.subprj_id = z.id WHERE x.id='$id' ");
  $fetch = mysqli_fetch_object($query);
}
/// project according valuaton end/////
?>
  <?php
  /*************Approval Reject Recheck start*************/
if(isset($_GET['id']))
{  
  $apvl_stg ='';
  $rechk_stg ='';
  $cncl_stg = '';
  if(in_array($session_id, $admin_apvl)){
    $apvl_stg ='1';
    $rechk_stg ='2';
    $cncl_stg = '3';
  }
  /*******Approval********/
  if(isset($_POST['apvl_btn']))
  {
    $id = $_GET['id'];
    $session_id = $_SESSION['ERP_SESS_ID'];
    $msg_reson = $_POST['msg_reson'];
    $updated_on = date('Y-m-d ');
    $update = mysqli_query($con, "UPDATE resco_valuation_add SET apvl_status = '$apvl_stg', approvl_by = '$session_id' WHERE `id`='$id' AND status='1'");
    $insert = mysqli_query($con, "INSERT INTO `resco_valuation_add_apvl`(`valutn_id`, `aprvr_stg`, `aprvr_id`, `msg_reson`, `updated_on`) VALUES ('$id', '$apvl_stg', '$session_id', '$msg_reson', '$updated_on')");

    //$last_id = mysqli_insert_id($con);

    if($update && $insert){
      $msg="Value Evaluation Approved successfully";
      if(isset($_GET['types'])){
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }else{
        ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="view_valueevalutn.php?msg=<?php echo $msg; ?>&id=<?php echo $id; ?>&ex=1"} , 100);
        </script> 
        <?php
      }
    }
    else {
      $msgel="Unsuccessfull in Approval Value Evaluation...Retry Again";
    }
    //////approval notification///////
    $amount = "";
    $apprv_id = $fetch->created_by;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $msg = "This Request is Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
    $last_id = $id;
    $page_url = "resco/resco_panel/valuation_listing.php";
    sendWfnotification($con,$msg,$last_id,"Value Evaluation","",$amount,$apprv_id,$page_url,$created_id);
  }
  /*******Recheck********/  
  if(isset($_POST['rechk_btn']))
  {
    $id = $_GET['id'];
    $session_id = $_SESSION['ERP_SESS_ID'];
    $msg_reson = $_POST['msg_reson'];
    $updated_on = date('Y-m-d ');
    $update = mysqli_query($con, "UPDATE resco_valuation_add SET apvl_status = '$rechk_stg', approvl_by = '$session_id' WHERE `id`='$id' AND status='1'");
    $insert = mysqli_query($con, "INSERT INTO `resco_valuation_add_apvl`(`valutn_id`, `aprvr_stg`, `aprvr_id`, `msg_reson`, `updated_on`) VALUES ('$id', '$rechk_stg', '$session_id', '$msg_reson', '$updated_on')");
    if($update && $insert){
      $msg="Value Evaluation Recheck successfully";
      //header("location:view_valueevalutn.php?msg=$msg&id=$id&ex=1");
      if(isset($_GET['types'])){
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
      ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="view_valueevalutn.php?msg=<?php echo $msg; ?>&id=<?php echo $id; ?>&ex=1"} , 100);
        </script> 
        <?php
      }
    }
    else {
      $msgel="Unsuccessfull in Recheck Value Evaluation...Retry Again";
    }
    //////Recheck notification///////
    $amount = "";
    $apprv_id = $fetch->created_by;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $msg = "This Request is Rechecked by  ".$_SESSION['ERP_SESS_FULLNAME'];
    $last_id = $id;
    $page_url = "resco/resco_panel/valuation_listing.php";
    sendWfnotification($con,$msg,$last_id,"Value Evaluation","",$amount,$apprv_id,$page_url,$created_id);
  }
  /*******Reject********/  
  if(isset($_POST['reject_btn']))
  {
    $id = $_GET['id'];
    $session_id = $_SESSION['ERP_SESS_ID'];
    $msg_reson = $_POST['msg_reson'];
    $updated_on = date('Y-m-d ');
    $update = mysqli_query($con, "UPDATE resco_valuation_add SET apvl_status = '$cncl_stg', approvl_by = '$session_id' WHERE `id`='$id' AND status='1'");
    $insert = mysqli_query($con, "INSERT INTO `resco_valuation_add_apvl`(`valutn_id`, `aprvr_stg`, `aprvr_id`, `msg_reson`, `updated_on`) VALUES ('$id', '$cncl_stg', '$session_id', '$msg_reson', '$updated_on')");
    if($update && $insert){
      $msg="Value Evaluation Reject successfully";
      //header("location:view_valueevalutn.php?msg=$msg&id=$id&ex=1");
      if(isset($_GET['types'])){
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
        ?>
        <script type="text/javascript">
         setTimeout(function(){location.href="view_valueevalutn.php?msg=<?php echo $msg; ?>&id=<?php echo $id; ?>&ex=1"} , 100);
        </script> 
        <?php
      }
    }
    else {
      $msgel="Unsuccessfull in Reject Value Evaluation...Retry Again";
    }
    //////Reject notification///////
    $amount = "";
    $apprv_id = $fetch->created_by;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $msg = "This Request is Rejected by  ".$_SESSION['ERP_SESS_FULLNAME'];
    $last_id = $id;
    $page_url = "resco/resco_panel/valuation_listing.php";
    sendWfnotification($con,$msg,$last_id,"Value Evaluation","",$amount,$apprv_id,$page_url,$created_id);
  }
}
  /*************Approval  Reject Recheck end*************/
  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
     
      <title>Value Evaluation View: Suryam Group</title>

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
              <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-align: center;">Value Evaluation Details</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->  
            <span style="float:right;">
              <?php 
              if(isset($_GET['types'])){
                ?>
                <a href="../../approvals/pendingapprovals.php" onClick='javascript:void(0)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
                <?php
              }
              else if(isset($_GET['ex'])) { ?>
                <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button> -->
                <a href="valuation_listing.php" onClick='javascript:void(0)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
              <?php
              }else{ ?>
                <a href="valuation_listing.php" onClick='javascript:void(0)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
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
            <legend  style="color: #5bc0de;">Details:</legend>
            <?php if(isset($_GET['id'])) 
            { ?>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Organization:</label>
                    <?php
                    if($fetch->org_nm !='') 
                    {
                      $get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$fetch->org_nm."' ");
                      $ftch_org = mysqli_fetch_object($get_org);

                      $org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
                      echo $org_name; 
                    }
                    else{
                      echo 'NA';
                    }
                    ?>
                  </div>
                </div> 
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Project:</label>
                     <?php echo $fetch->pname; ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Sub Project:</label>
                     <?php echo $fetch->spname; ?>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="State">State:</label>
                    <?php
                    if($fetch->state_nm !='') 
                    { 
                      $get_stat = mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `status`='1' AND `id`='".$fetch->state_nm."' ");

                      $ftchstat = mysqli_fetch_object($get_stat);

                      $stat_name = ( $get_stat->num_rows > 0 ) ? $ftchstat->sname : 'NA';
                      echo $stat_name; 
                    }else{
                      echo 'NA';
                    }
                    ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Unit Value:</label>
                    <?php echo $fetch->unit_value; ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">RESCO Period in Year:</label>
                    <?php echo $fetch->resco_per; ?>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Mode:</label>
                    <?php echo $fetch->mode; ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">NO. Of Per:</label>
                    <?php
                    if($fetch->mode == 'Monthly')
                    {
                      $val = ($fetch->resco_per*12)/1;
                      echo $val;
                    }
                    if($fetch->mode == 'Quarterly' )
                    {
                      $val = ($fetch->resco_per*12)/3;
                      echo $val;
                    }
                    if($fetch->mode == 'Half Yearly')
                    {
                      $val = ($fetch->resco_per*12)/6;
                      echo $val;
                    }
                    if($fetch->mode == 'Yearly')
                    {
                      $val = ($fetch->resco_per*12)/12;
                      echo $val;
                    }
                    ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Billing Name:</label>
                    <?php echo $fetch->billing_name; ?>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Completion Date:</label>
                    <?php echo $fetch->completion_date; ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Status:</label>
                    <?php
                      if($fetch->approvl_by !='')
                      {
                        $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approvl_by' ");
                        $ftch_empnm = mysqli_fetch_object($emp_nm); 
                        $emp_fullname = " By " .$ftch_empnm->fullname;
                      }
                      else
                      {
                        $emp_fullname='';
                      }
                      if($fetch->apvl_status=='0'){ echo "<span style='color:orange'>Pending With DEEPIKA BISWAL,JOGASHISH BARIK </span>"; } 
                      if($fetch->apvl_status=='1'){ echo "<span style='color:green'>Approved " . $emp_fullname . "</span>"; }
                      if($fetch->apvl_status=='2'){ echo "<span style='color:#025a56'>Recheck " . $emp_fullname . "</span>"; }  
                      if($fetch->apvl_status=='3') { echo "<span style='color:red'>Reject " . $emp_fullname . "</span>"; }
                    ?>
                  </div>
                </div>
              </div>
            <?php 
            } 
            if(isset($_GET['p_id'])) 
            { ?>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Project:</label>
                     <?php echo $fetch->pname; ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Sub Project:</label>
                     <?php echo $fetch->spname; ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Unit Value:</label>
                    <?php echo $fetch->main_vlu;?>
                  </div>
                </div>
              </div>
              <div class="col-lg-12" style="display: none;">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">GST:</label>
                     <?php echo $fetch->main_gst;?>%
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">GST Amount:</label>
                    <?php echo $fetch->main_gst_val;?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Total Amount:</label>
                      <?php echo $fetch->main_basic;?>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">RESCO Period in Year:</label>
                    <?php echo $fetch->main_time;?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Mode:</label>
                    <?php echo $fetch->select_main_mode;?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">NO. Of Per:</label>
                    <?php
                    if($fetch->select_main_mode == 'Monthly')
                    {
                      $val = ($fetch->main_time*12)/1;
                      echo $val;
                    }  
                    if($fetch->select_main_mode == 'Quarterly')
                    {
                      $val = ($fetch->main_time*12)/3;
                      echo $val;
                    }
                    if($fetch->select_main_mode == 'Half Yearly')
                    {
                      $val = ($fetch->main_time*12)/6;
                      echo $val;
                    }
                    if($fetch->select_main_mode == 'Yearly')
                    {
                      $val = ($fetch->main_time*12)/12;
                      echo $val;
                    }
                    ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Billing Name:</label>
                    <?php echo $fetch->main_bill_name; ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="serial">Status:</label>
                    <?php echo "<span style='color:green'>Approved</span>"; ?>
                  </div>
                </div>
              </div>
            <?php } ?>
          </fieldset>
        
          <?php 
          if(isset($_GET['id']))
          {
            if($fetch->apvl_status != '0') { ?>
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
                      $approve = mysqli_query($con,"SELECT * FROM `resco_valuation_add_apvl` WHERE  valutn_id ='".$_GET['id']."'");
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
                              if($fetch_approval_data->aprvr_stg == 1) 
                              { echo "Approved";} 
                              if($fetch_approval_data->aprvr_stg == 2) 
                              {echo "Recheck";} 
                              if($fetch_approval_data->aprvr_stg == 3) 
                              {echo "Reject";}
                              ?>
                            </td>
                            <td><?php echo $fetch_approval_data->msg_reson ; ?></td>
                            <td>
                              <?php
                                $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_approval_data->aprvr_id'");
                                $fetch_name = mysqli_fetch_object($name);
                                echo $fetch_name->fullname;
                              ?>
                            </td>
                            <td><?php echo $fetch_approval_data->updated_on ; ?></td>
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
          } ?>
        <?php
        if(isset($_GET['id']))
        { 
          $get_status ='';
          $apvl_status = $fetch->apvl_status;
          if(in_array($session_id, $admin_apvl)){
            $get_status = 0;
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
                      <textarea class="form-control" style="resize: none;" rows="3" name="msg_reson" id="msg_reson" placeholder="Mention the Reason of Approval/ Reject/Recheck"></textarea>
                    </div>
                  </div>
                  <div class="col-lg-3" style="padding-top:20px;">
                    <input type="submit" name="reject_btn" id="reject_btn" value="Reject" class="btn btn-danger" style="margin-right:15px;float: right;margin-bottom:5px;" onclick="return loadinput3()">
                    <input type="submit" name="rechk_btn" id="rechk_btn" value="Recheck" class="btn btn-warning" style="margin-right:15px;float: right;margin-bottom:5px;" onclick="return loadinput3()">
                    <input type="submit" name="apvl_btn" id="apvl_btn" value="Approve" class="btn btn-success" style="margin-right:15px;float: right;" onclick="return loadinput3()">
                  </div>
                </form>                                            
              </div>
              <div class="row" id="errordiv3" style="display: none;padding-left:20px;">
                  <strong style="color:red;" id="errormsg3"></strong>
              </div>
              <!-- new work -->
            </fieldset>
          <?php 
          }
        } ?>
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
        var reason=$("#msg_reson").val();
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
  //}
?>