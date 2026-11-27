<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php'); // dynamic approval
  include_once('../../workflownotif.php');  // Workflow Notification 
?>
<?php ///error_reporting(0);?>
<!--

::Page Nomenclature::

# Module Name: resco module

# Page Name: client_view.php

# About Page: This page is used to show Client Details .

# Creation By: puja verma

# Creation Date: 2023-04-03

# Modification By: puja verma

# Modification Date: 2023-05-11

# Linked Page(s): clientlist.php

# Database Tables: resco_add_client.sql, resco_add_client_apvl.sql  

-->
<?php
  date_default_timezone_set('Asia/Kolkata'); 
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $menuid = $_REQUEST['menu_id']; // get menu id
  $total_aprv_stage = getTotalapprovalstage($con,$menuid);  // Get Total Approval Stage
  // $admin_1stapvl = array("615"); //615 -jogashish sir 
  // $admin_2ndapvl = array("574"); //574 -bikram rout
  // $scndstg_apvl = '574';

  if(isset($_GET['id']))
  {
    $id = $_GET['id'];
    $prj_id = $_GET['p_id'];
    $clientid = $_GET['client'];

    $sql_fetch1 = mysqli_query($con,"SELECT reco_clnt.*,reco_clnt.id AS primryid, reco_clnt.created_by AS created_by_id, fin_cusmr.*, prj.pname, subprj.spname FROM resco_add_client AS reco_clnt 
    LEFT JOIN fin_customers AS fin_cusmr ON reco_clnt.client_id = fin_cusmr.id 
    LEFT JOIN prj_project AS prj ON  reco_clnt.prj_id= prj.id
    LEFT JOIN prj_subproject AS subprj ON  reco_clnt.subprj_id= subprj.id WHERE reco_clnt.status='1' AND reco_clnt.id=$id ");
    $fetch1 = mysqli_fetch_object($sql_fetch1);

    $created_by_id = $fetch1->created_by_id;
    $prj_nm = $fetch1->pname; 
    $sub_prjnm = $fetch1->spname;
    $clint_nm = $fetch1->companynm; //clint name
    $stage_no = $fetch1->currentapprovalstage;  /// stage number
    $apval_status = $fetch1->apval_status; /// approval stage
    $prj_id = $fetch1->prj_id; /// project id 
    $subprj_id = $fetch1->subprj_id; /// sunproject id
    
    $dptid= getdeptid($con,$created_by_id); // get department id
  }
  else
  {
    $p_id = $_GET['p_id'];
    $s_id = $_GET['sub_id'];
    $sql_fetch = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,x.id as zid,w.*,w.id as wid,u.* from prj_project x,prj_order y,prj_order_details z,prj_subproject w,fin_customers u WHERE x.id = y.project_name AND y.project_name=$p_id AND y.unique_id = z.unique_id AND z.sp_name = w.id AND z.sp_name =  $s_id AND y.client_name = u.id AND x.ptype = 'RESCO'");
    $fetch = mysqli_fetch_object($sql_fetch);
    
  }
?>
<?php
///*************Approval with notification**************////
  if(isset($_GET['id']))
  {

    if(isset($_POST['apvl_btn']) || isset($_POST['rechk_btn']) || isset($_POST['reject_btn']))
    {
      $reason_msg = $_POST['reason_msg'];
      $creation_on = date("Y-m-d H:i:s"); // time in India
      $approvedstage = $_POST['approvedstage'];

      if(isset($_POST['apvl_btn'])){
        $stage_no1 = $approvedstage + 1;//increment of stage number

        if($total_aprv_stage == $stage_no1){

          $reqaprvstg = 1;

        }

        else{

          $reqaprvstg = 2;

        }

      }

      else if (isset($_POST['rechk_btn'])){

        $reqaprvstg = 3;

      }

      else if (isset($_POST['reject_btn'])){

        $reqaprvstg = 6;

      }
      if($reqaprvstg == '1' || $reqaprvstg == '2'){
        $array =  payliststatus($con,$menuid,$stage_no1,$reqaprvstg);
        $approve_status = $array[0];
        $color = $array[1];
      }
      else if($reqaprvstg == 3){
        $approve_status = 'Recheck';
        $color = 'color:Brown';
      }
      else if($reqaprvstg == 6){
        $approve_status = 'Reject';
        $color = 'color:RED';
      }
      else if($reqaprvstg == 4){
        $approve_status = 'Hold';
        $color = 'color:RED';
      }
     
      //if($sql){

        if(isset($_POST['apvl_btn']))
        {
          $stage_no = $approvedstage + 1;//increment of stage number
          
          $updt_qry = mysqli_query($con, "UPDATE `resco_add_client` SET `apval_status`='$reqaprvstg', `aproval_by`='$sessionid',`currentapprovalstage` = '$stage_no' WHERE id ='$id' ");
          /*$updt_qry =1;
          echo "UPDATE `resco_add_client` SET `apval_status`='$reqaprvstg', `aproval_by`='$sessionid',`currentapprovalstage` = '$stage_no' WHERE id ='$id' "; echo "<br>";
         
          echo "INSERT INTO `resco_add_client_apvl`(`clint_id`, `status`, `approve_status`, `color`, `approvedstage`, `approve_by`, `msg`, `approve_dt`) VALUES ('$id', '$reqaprvstg', '$approve_status', '$color','$approvedstage','$sessionid','$reason_msg','$creation_on')";exit;*/
          $sql = mysqli_query($con, "INSERT INTO `resco_add_client_apvl`(`clint_id`, `status`, `approve_status`, `color`, `approvedstage`, `approve_by`, `msg`, `approve_dt`) VALUES ('$id', '$reqaprvstg', '$approve_status', '$color','$approvedstage','$sessionid','$reason_msg','$creation_on')");
          //*******notification********//
          $clintdtails = mysqli_query($con, "SELECT * FROM `resco_add_client` WHERE `id` = '".$id."'");
          $final_reqapvlsts = mysqli_fetch_object($clintdtails);
          
          if($final_reqapvlsts->apval_status == 1){
            $apprv_id = $created_by_id;
            $last_id = $id;
            $page_url = "resco/resco_panel/clientlist.php";
            $notificationmsg = "This Client Name-" . $clint_nm . " Of " . $prj_nm . " And " .$sub_prjnm. " Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notificationmsg,$last_id,"Client",'','',$apprv_id,$page_url,$sessionid);
          }else if($final_reqapvlsts->apval_status == 2){

            $stage_no = $final_reqapvlsts->currentapprovalstage;
            $stat = $final_reqapvlsts->apval_status;
            $prj_id1 = $final_reqapvlsts->prj_id; /// project id 
            $subprj_id1 = $final_reqapvlsts->subprj_id; /// sunproject id

            $employeeid = getapprover($con,$menuid,$stage_no,$stat,$prj_id1,$subprj_id1,$dptid);
            $last_id = $id;
            $page_url = "resco/resco_panel/clientlist.php";
            $notificationmsg = "This Client Name-" . $clint_nm . " Of " . $prj_nm . " And " .$sub_prjnm. " Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
            
            sendWfnotification($con,$notificationmsg,$last_id,"Client",'','',$employeeid,$page_url,$sessionid);
          } 
          //*******notification********//
          if($updt_qry)
          {
            $msg = "Approved Successfully";
            if(isset($_GET['types']))
            {
              echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
            }
            else
            {
              ?>
              <script>
                setTimeout(function(){location.href="client_view.php?id=<?php echo $id; ?>&p_id=<?php echo $prj_id;?>&client=<?php echo $clientid;?>&menu_id=<?php echo $menuid; ?>"} , 500);
              </script> 
              <?php
            }

          }
          else{
            $msgel="Approval Unsuccessfull In RESCO Device...Retry Again";
          }
     
        }
        /*********approval end*********/
        /*********Recheck start*********/
        if (isset($_POST['rechk_btn']))
        {
          $updt_qry = mysqli_query($con, "UPDATE `resco_add_client` SET `apval_status`='$reqaprvstg', `aproval_by`='$sessionid' WHERE id ='$id' ");
          /*$updt_qry = 1;
          echo  "UPDATE `resco_add_client` SET `apval_status`='$reqaprvstg', `aproval_by`='$sessionid' WHERE id ='$id' ";
          echo "INSERT INTO `resco_add_client_apvl`(`clint_id`, `status`, `approve_status`, `color`, `approvedstage`, `approve_by`, `msg`, `approve_dt`) VALUES ('$id', '$reqaprvstg', '$approve_status', '$color','$approvedstage','$sessionid','$reason_msg','$creation_on')";exit;*/
          $sql = mysqli_query($con, "INSERT INTO `resco_add_client_apvl`(`clint_id`, `status`, `approve_status`, `color`, `approvedstage`, `approve_by`, `msg`, `approve_dt`) VALUES ('$id', '$reqaprvstg', '$approve_status', '$color','$approvedstage','$sessionid','$reason_msg','$creation_on')");
          /*******notification********/
          $apprv_id = $created_by_id;
          $last_id = $id;
          $page_url = "resco/resco_panel/clientlist.php";
          $notificationmsg = "This Client Name-" . $clint_nm . " Of " . $prj_nm . " And " .$sub_prjnm. " Recheck By ".$_SESSION['ERP_SESS_FULLNAME'];
          sendWfnotification($con,$notificationmsg,$last_id,"Client",'','',$apprv_id,$page_url,$sessionid);

          if($updt_qry)
          {
            $msg = "Recheck Successfully";
            if(isset($_GET['types']))
            {
              echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
            }
            else{
              ?>
              <script>
                setTimeout(function(){location.href="client_view.php?id=<?php echo $id; ?>&p_id=<?php echo $prj_id;?>&client=<?php echo $clientid;?>&menu_id=<?php echo $menuid; ?>"} , 500);
              </script> 
              <?php
            }
          }
          else{
            $msgel="Unsuccessfull In Rechecking RESCO Device...Retry Again";
          }
        }
        /*********Recheck end*********/
        /*********reject start*********/
        if (isset($_POST['reject_btn']))
        {
          $updt_qry = mysqli_query($con, "UPDATE `resco_add_client` SET `apval_status`='$reqaprvstg', `aproval_by`='$sessionid' WHERE id ='$id' ");
          /*$updt_qry = 1;
          echo "UPDATE `resco_add_client` SET `apval_status`='$reqaprvstg', `aproval_by`='$sessionid' WHERE id ='$id' ";
           
          echo "INSERT INTO `resco_add_client_apvl`(`clint_id`, `status`, `approve_status`, `color`, `approvedstage`, `approve_by`, `msg`, `approve_dt`) VALUES ('$id', '$reqaprvstg', '$approve_status', '$color','$approvedstage','$sessionid','$reason_msg','$creation_on')";exit;*/
          $sql = mysqli_query($con, "INSERT INTO `resco_add_client_apvl`(`clint_id`, `status`, `approve_status`, `color`, `approvedstage`, `approve_by`, `msg`, `approve_dt`) VALUES ('$id', '$reqaprvstg', '$approve_status', '$color','$approvedstage','$sessionid','$reason_msg','$creation_on')");
          /*******notification********/
          $apprv_id = $created_by_id;
          $last_id = $id;
          $page_url = "resco/resco_panel/clientlist.php";
          $notificationmsg = "This Client Name-" . $clint_nm . " Of " . $prj_nm . " And " .$sub_prjnm. " Rejected By ".$_SESSION['ERP_SESS_FULLNAME'];
          sendWfnotification($con,$notificationmsg,$last_id,"Client",'','',$apprv_id,$page_url,$sessionid);

          if($updt_qry)
          {
            $msg = "Reject Successfully";
            if(isset($_GET['types']))
            {
              echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
            }
            else{
              ?>
              <script>
                setTimeout(function(){location.href="client_view.php?id=<?php echo $id; ?>&p_id=<?php echo $prj_id;?>&client=<?php echo $clientid;?>&menu_id=<?php echo $menuid; ?>"} , 500);
              </script> 
              <?php
            }
          }
          else{
            $msgel="Unsuccessfull In Rejecting RESCO Device...Retry Again";
          }
        }
      //}

    }
  }
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Client Details View: Suryam Group</title>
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
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>

      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <script src="https://unpkg.com/sweetalert2@7.8.2/dist/sweetalert2.all.js"></script>
      <!--//Clock-->
      <script>
      $(document).ready(function() { 
        startclock ();
      })
      </script>


      <!-- To Fix table header -->
      <style>
        th {
          background: white;
          position: sticky;
          top: 50px;
          box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
          text-align: center;
        }
      </style>
      <!-- To Fix table header -->
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
          <?php 
            require_once('../../header.php'); // include Header Portion 
            require_once('../../menu.php'); // include Menu Portion 
          ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <center><h2 class="page-header" style="color: brown;"><b>RESCO Client Details View</b></h2></center>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here --> 
            <span style="float:right;">
              <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button> -->
              <?php
              if(isset($_GET['types']))
              {
                //echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
                ?>
                <button onClick="javascript:location.href=../../approvals/pendingapprovals.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                <?php
              }
              else
              {
                ?>
                <button onClick="javascript:location.href='clientlist.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                <?php
              }
              ?>
            </span>
            <span>
              <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?>
            </span>     
            <fieldset>
              <legend><h4 style="color: brown;"><b>Details:-</b></h4></legend>    
              <div class="container-fluid" style="text-align: center;">
                <div class="col-lg-12">
                  <div class="col-lg-12" style="border: 3px double #9d4242;padding: 5px;border-radius: 5px 30px;">
                    <div class="col-lg-12">
                      <div class="col-lg-4">
                        <label for='Project'>Project:</label>
                          <?php if(isset($fetch->pname)){ echo $fetch->pname;} else { echo $fetch1->pname;}?> 
                      </div>
                      <div class="col-lg-4">
                        <label for='Subproject'>Sub-project:</label>
                        <?php 
                          if(isset($fetch->spname)){ echo $fetch->spname;} else { echo $fetch1->spname;}
                        ?>
                      </div>    
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Client Name: </label>
                          <?php 
                            if(isset($fetch->companynm)){ echo $fetch->companynm; }else { echo $fetch1->companynm; }
                          ?>
                        </div>
                      </div> 
                    </div> 
                    <div class="col-lg-12">
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Client Address: </label>
                          <?php 
                            if(isset($fetch->client_address)){ echo $fetch->client_address; }else { echo $fetch1->biladd; }
                          ?>
                        </div>
                      </div>  
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Client GST: </label>
                          <?php if(isset($fetch->client_gst)){ echo $fetch->client_gst; }else { echo $fetch1->gstin; }?>
                        </div>
                      </div>  
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Client Contact Number: </label>
                          <?php if(isset($fetch->client_contact)){ echo $fetch->client_contact; }else { echo $fetch1->mobileno; }?>
                        </div>
                      </div> 
                    </div>
                    <div class="col-lg-12"> 
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Client Email: </label>
                          <?php if(isset($fetch->client_mail)){ echo $fetch->client_mail; } else { echo $fetch1->cusmail; }?>
                        </div>
                      </div> 
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Client Designation: </label>
                            <?php if(isset($fetch->dsgntn)){ echo $fetch->dsgntn; }else { echo $fetch1->dsgntn; }?>
                        </div>
                      </div>  
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Client Department: </label>
                            <?php if(isset($fetch->dprtmnt)){ echo $fetch->dprtmnt; }else { echo $fetch1->dprtmnt; }?>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-12"> 
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Status: </label>
                          <?php
                          if(isset($fetch1->apval_status))
                          {
                            $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '".$fetch1->aproval_by."' "); // employee name 
                            $ftch_empnm = mysqli_fetch_object($emp_nm);

                            $emp_fullname = $ftch_empnm->fullname;

                            
                            $name="";

                            $emparray =  getapprover($con,$menuid,$stage_no,$apval_status,$prj_id,$subprj_id,$dptid);
                            $approver=explode(',', $emparray);
                            $count=count($approver);

                            for($i=0;$i<$count;$i++)
                            {
                              $pendingwith="SELECT mstr_emp.fullname as pendingwithname FROM mstr_emp WHERE mstr_emp.id='$approver[$i]'";
                              $pendingwithsql = mysqli_query($con,$pendingwith);
                              $pendingwithqry=mysqli_fetch_object($pendingwithsql);
                              $name=$name.' , ' .$pendingwithqry->pendingwithname;
                              
                              //$remarks1 =$remarks[$i];
                            }

                            $name=trim($name,' , ');
                            //$emp_apvr_id=trim($emp_apvr_id,' , ');
                           
                            if($apval_status == '0' || $apval_status == '2'){
                                $status = "<b style=color:#FF8C00;> Pending With ".$name." </b>";
                            } 
                            if($apval_status == '1'){
                                $status =  "<b style=color:green;>Approved By " . $emp_fullname . " </b>"; 
                            } 
                            if($apval_status == '3'){
                                $status=  "<b style=color:#0f6d69;>Recheck By " . $emp_fullname . " </b>"; 
                            } 
                            if($apval_status == '6'){
                                $status=  "<b style=color:red;>Reject By " . $emp_fullname . " </b>"; 
                            }
                          }
                          else{
                            $status= "<b style='color:green;'>Approved</b>";
                          }
                          echo $status;
                          ?>
                        </div>
                      </div>
                      <div class="col-lg-4">  
                        <div class="form-group">
                          <label for="unit_value">Raised By: </label>
                          <?php 
                          if(isset($_GET['id']))
                          { 
                            $emp_nm = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$created_by_id."' ");
                            $fetch_emp_nm=mysqli_fetch_object($emp_nm);
                            echo $fetch_emp_nm->fullname; 
                          } 
                          else 
                          {
                            $emp_nm = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->created_by."' ");
                            $fetch_emp_nm=mysqli_fetch_object($emp_nm);
                            echo $fetch_emp_nm->fullname; 
                          } 
                          ?>                
                        </div>
                      </div> 
                    </div>
                  </div>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                  <?php 
                  if(isset($_GET['id']))
                  { 
                    ?>
                    <div class="col-lg-12" style="border: 3px double #9d4242;padding: 15px;border-radius: 5px 30px;">
                      <?php 
                      $appfirstid =  getapprover($con,$menuid,$stage_no,$apval_status,$prj_id,$subprj_id,$dptid);
                      $approver=explode(',', $appfirstid);

                      if((in_array($sessionid,$approver) && $apval_status==0) || (in_array($sessionid,$approver) && $apval_status==2) )
                      {
                      ?>
                        <div class="col-sm-12">
                          <fieldset>
                            <legend><h5><b style="color: #5bc0de;">Update Status:</b></h5></legend>
                            <!-- new work -->
                            <div class="row">
                              <form method="POST">
                                <div class="col-lg-8">
                                  <div class="form-group">
                                    <label for="reason">Reason :</label>
                                    <textarea class="form-control" style="resize: none;" rows="3" name="reason_msg" id="reason_msg" placeholder="Mention the Reason of Approval/Recheck/Reject"></textarea>
                                    <input type="hidden" name="approvedstage" id="approvedstage" value="<?=$stage_no;?>">
                                  </div>
                                </div>
                                <div class="col-lg-4" style="padding-top:30px;">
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
                        </div>
                        <?php
                      } 
                      ?>
                      <table class="table table-bordered table-hover table-responsive">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Status</th>
                            <th>Action By</th>
                            <th>Date</th>
                            <th>Messgae</th>  
                          </tr>
                        </thead>
                        <tbody>
                          <?php 
                          $apvl_lst = mysqli_query($con,"SELECT * from `resco_add_client_apvl` where clint_id='$id' ");
                          $j=0;
                          while($ftch_apvl_lst = mysqli_fetch_object($apvl_lst))
                          {
                            $j++;
                            
                            $approveTime = $ftch_apvl_lst->approve_dt;
                            $newapproveTime = date('h:i A', strtotime($approveTime));
                            $newdate = date('Y:m:d', strtotime($approveTime));
                            ?>
                            <tr>
                              <td><?=$j;?></td>
                              <td> 
                                <?php
                                echo "<b style='".$ftch_apvl_lst->color."'>".$ftch_apvl_lst->approve_status."</b>";
                                ?>    
                              </td>
                              <?php
                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$ftch_apvl_lst->approve_by."' ");
                              $emp_fullnm=mysqli_fetch_object($dpr_by);
                              ?>
                              <td><?=$emp_fullnm->fullname;?></td>
                              <td><?=  $newdate. ' ' .$newapproveTime ?></td>
                              <td><?=$ftch_apvl_lst->msg;?></td>
                            </tr>
                            <?php 
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                    <?php
                  } 
                  ?>
                </div>
              </div>
            </fieldset>
          </div><!-- /.row -->
        </div><!-- /#page-wrapper -->
      </div><!-- /#wrapper -->  
      <?php require_once('../../footer.php'); ?>
      <<!-- /div> -->
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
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
    </body>
  </html>
