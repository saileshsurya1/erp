<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
include_once('../workflownotif.php');
error_reporting(0); ?>
<?php
  $prsnid = $_SESSION['ERP_SESS_ID'];
   $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$prsnid'");
   $res = mysqli_fetch_object($qry);
   $m_ref = $res->mstr_ref_id;
   if($m_ref == 0)
   {
    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$prsnid'");
   } 
   else 
   {
    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'");
   }
   $afmstrdata =mysqli_fetch_object($ftchmstrdata);
   $get_adminvalue=$user='';
   if ( ($afmstrdata->loc_type=="office" && $afmstrdata->department_id==8))
    {
    $get_adminvalue =$_SESSION['ERP_SESS_ID']; 
    }
   if ($afmstrdata->loc_type=="project")
   {
     $user=$_SESSION['ERP_SESS_ID'];
   }
           if(isset($_POST['admin_approve'])){
                  $getid = $_GET['id'];
                  $dpr_id = $_POST['dpr_id'];
                  $approve_date = date('Y-m-d H:i:s');
                  $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
                  $status=$_POST['status'];
                  $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='office')");
                         while($rows = mysqli_fetch_object($ftchmstrdata))
                          {
                             $get_data[] = $rows->empID;
                          }
                         $frstapprvr= implode(",",$get_data);
                    $squeryl = mysqli_query($con,"INSERT INTO `coll_dpr_prblm_dtls`(`prblm_id`,`dpr_id`,`update_msg`,`update_by`,`update_on`,`status`,`type`) VALUES ('$getid','$dpr_id','$dtls_msg','$prsnid','$approve_date','$status','admin')");
                      $query_user_reviews = mysqli_query($con, "UPDATE `coll_dpr_problem` set `status`='2'  WHERE id = '$getid'" );
                      if($status=='1'){
                         $query_user_reviewsupdt = mysqli_query($con, "UPDATE `coll_dpr_problem` set `status`='1' ,solved_on='$approve_date',solved_by='$prsnid'  WHERE id = '$getid'" );
                         $status_type = "Solved";
                           $notmsg = "DPR problem is marked as " .$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                           sendWfnotification($con,$notmsg,'',"COLLECTION DPR PROBLEM",'' ,"",$frstapprvr,"collection/view_problem_dpr.php",$prsnid);
                      }
                      if($status=='3'){
                         $query_user_reviewsupdt = mysqli_query($con, "UPDATE `coll_dpr_problem` set `status`='3' ,solved_on='$approve_date',solved_by='$prsnid'  WHERE id = '$getid'" );
                         $status_type = "Closed";
                           $notmsg = "DPR problem is marked as " .$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                           sendWfnotification($con,$notmsg,'',"COLLECTION DPR PROBLEM",'' ,"",$frstapprvr,"collection/view_problem_dpr.php",$prsnid);
                      }
                      if($status=='5'){
                         $query_user_reviewsupdts = mysqli_query($con, "UPDATE `coll_dpr_problem` set `status`='5'   WHERE id = '$getid'" );
                          $status_type = "Opened";
                           $notmsg = "DPR problem is marked as " .$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                           sendWfnotification($con,$notmsg,'',"COLLECTION DPR PROBLEM",'' ,"",$frstapprvr,"collection/view_problem_dpr.php",$prsnid);
                      }
                                    if ($_GET["ex"] == "1") {
                                        echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
                                    }else {
                                        echo '<script>location.href="view_problem_dpr.php"</script>';
                                    }                                     
                                }   
            if(isset($_POST['approve'])){
                  $getid = $_GET['id'];
                  $dpr_id = $_POST['dpr_id'];
                  $approve_date = date('Y-m-d H:i:s');
                  $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
                  $eq = mysqli_query($con,"SELECT * FROM `coll_dpr_problem` WHERE id = '" . $getid . "' ");
                  $efq = mysqli_fetch_object($eq);
                  $frstapprvr= $efq->raised_by;
                  $squeryl = mysqli_query($con,"INSERT INTO `coll_dpr_prblm_dtls`(`prblm_id`,`dpr_id`,`update_msg`,`update_by`,`update_on`,`status`,`type`) VALUES ('$getid','$dpr_id','$dtls_msg','$prsnid','$approve_date','2','user')");
                     $query_user_reviews = mysqli_query($con, "UPDATE `coll_dpr_problem` set `status`='2'  WHERE id = '$getid'" );
                     $status_type = "Raised";
                  $notmsg = "DPR problem is " .$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con,$notmsg,'',"COLLECTION DPR PROBLEM",'' ,"",$frstapprvr,"collection/view_problem_dpr.php",$prsnid);
                                    if ($_GET["ex"] == "1") {
                                        echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
                                    }else {
                                        echo '<script>location.href="view_problem_dpr.php"</script>';
                                    }                                        } 
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>COLLECTION DPR PROBLEM DETAILS: Suryam Group</title>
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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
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
         <style>
            #disp th{
              text-align: center;
            }
         </style>
  </head>
  <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
              <?php require_once('../header.php'); // include Header Portion ?>
              <?php require_once('../menu.php'); // include Menu Portion ?>
          </nav>
          <div id="page-wrapper">
             <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color: brown;"><b>COLLECTION DPR PROBLEM DETAILS</b></h4>
                    </div>
             </div>
       <?php 
          $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT x.*,y.* FROM `coll_dpr_problem` x,`coll_dpr`y WHERE x.id = $id AND y.id=x.dpr_id");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>        
    <div class="row">
          <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
        <span style="float:right;">
        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>

            <!-- <a href="view_problem_dpr.php" class="btn btn-danger btn-xs" style="font-weight: bold;">Back</a> -->
        </span>   
     <fieldset>
          <legend>
            <h5>
              <b>COLLECTION DPR PROBLEM DETAILS:-</b>
            </h5><br>
          </legend> 
            <div class="col-lg-12">
                <div class="col-lg-12">              
                  <div class="form-group">
                     <label for="spid"><h4>Problem Details: </h4></label>
                       <b> <?php 
                        echo $fetch->prjproblemss;
                        ?></b>
                  </div>
              </div>          
            </div>
        </fieldset><br>
        <fieldset>
           <legend><h5><b>Details:-</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-3">              
                  <div class="form-group">
                      <label for="spid">Raised On: </label>
                        <?php 
                        echo $fetch->created_on;
                        ?>
                  </div>
              </div> 
              <div class="col-lg-3">              
                  <div class="form-group">
                      <label for="spid">DPR Number: </label>
                        <?php 
                        echo $fetch->dpr_id;
                        ?>
                  </div>
              </div>
              <div class="col-lg-3">              
                  <div class="form-group">
                     <?php
                      $dpr_byS = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->raised_by."' ");
                        $fetch_dpr_byS=mysqli_fetch_object($dpr_byS);
                     ?>
                      <label for="spid">Raised By: </label>
                        <?php 
                        echo $fetch_dpr_byS->fullname;
                        ?>
                  </div>
              </div>
              <div class="col-lg-3">              
                  <div class="form-group">
                      <label for="spid">DPR Date: </label>
                        <?php 
                        echo $fetch->dpr_date;
                        ?>
                  </div>
              </div>          
            </div>
        </fieldset><br><br>
  <?php if(isset($_GET['id'])){ ?>
          <div class="col-lg-12" style="border: 3px double #23da20;padding: 15px;border-radius: 5px 30px;">
            <?php 
        $get_appv = mysqli_query($con,"SELECT x.*,y.*,x.status as prj_status FROM `coll_dpr_problem` x,`coll_dpr`y WHERE x.id = $id AND y.id=x.dpr_id AND x.raised_by=y.created_by AND x.raised_by='$_SESSION[ERP_SESS_ID]'");
         $appvstatus = mysqli_fetch_object($get_appv);
         $app_first  = $appvstatus->prj_status;
         $app_second  = $appvstatus->dpr_id;
    if($app_first=='2' && $user && $app_first!='1'){
     ?>
            <div class="panel-body p-1">
               <div class="tab-content p-0">
                    <form method="post">
                        <div class="row">
                             <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="complaint_status">Status</label>
                                      <input type="hidden" name="dpr_id" value="<?php echo $appvstatus->dpr_id; ?>">
                                        <select class="form-control" name="status" id="complaint_status">
                                            <option value="5">Open</option>
                                            <option value="1">Solved</option>
<!--                                             <option value="4">Reopen</option>
 -->                                            <option value="3">Closed</option>
                                        </select>
                                  </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                    <label for="pname">Message</label>
                                   <textarea class="form-control" name="reas" id="reas" rows="3" style="resize: none;" required="" placeholder="Message"></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <input type="submit" name="admin_approve" id="admin_approve" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                         </form>
                        </div>
                     </div>
   <?php } 
    if(($app_first=='0'||$app_first=='5') && $get_adminvalue && $app_first!='1'){
     ?>
             <div class="panel-body p-1">
                  <div class="tab-content p-0">
                      <form method="post">
                          <div class="row">
                              <div class="col-lg-6 col-md-8 col-sm-10 col-xs-12">
                                  <div class="form-group">
                                    <label for="pname">Message</label>
                                    <input type="hidden" name="dpr_id" value="<?php echo $appvstatus->dpr_id; ?>">
                                   <textarea class="form-control" name="reas" id="reas" rows="3" style="resize: none;" required="" placeholder="Message"></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <input type="submit" name="approve" id="approve" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                         </form>
                        </div>
                     </div> 
   <?php } ?>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading bg-dark">
             <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Status Details:</h5>
        </div>
           <div class="panel-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                        <th style="width: 73px;">Sl.NO</th>
                                        <th>Message</th>
                                        <th>By</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                 </thead>
                                 <?php 
                                    $resultapp = mysqli_query($con,"SELECT * from `coll_dpr_prblm_dtls` where prblm_id='$id'");
                                    $a=1;
                                    while($ftchappv = mysqli_fetch_object($resultapp)){
                                  ?>
                                      <tbody>
                                        <tr>
                                          <td><?=$a;?></td>
                                          <td><?=$ftchappv->update_msg;?></td>
                                           <?php
                                           $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$ftchappv->update_by."' ");
                                                      $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                                      // echo $fetch_dpr_by->fullname;
                                                      ?>
                                          <td><?=$fetch_dpr_by->fullname;?></td>
                                          <td><?=$ftchappv->update_on;?></td>
                                          <td> 
                                            <?php 
                                                  if($ftchappv->status == '0'){
                                                     echo "<b style='color: #19d9c7eb;'>Raised</b>";
                                                     }
                                                  if($ftchappv->status == '1'){
                                                       echo "<b style='color:green;'>Solved</b>";
                                                       }
                                                  if($ftchappv->status == '2'){
                                                      echo "<b style='color:orange;'>Raised</b>";
                                                      }
                                                  if($ftchappv->status == '3'){
                                                     echo "<b style='color:#19c2d3;'>Closed</b>";
                                                     }
                                                  if($ftchappv->status == '4'){
                                                         echo "<b style='color:#4112b3;'>Reopen</b>";
                                                    }
                                                  if($ftchappv->status == '5'){
                                                         echo "<b style='color:red;'>Open</b>";
                                                    }  
                                            ?>    
                                          </td>
                                        </tr>
                                      <?php 
                                      $a++;
                                        }
                                      }
                                      ?>
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                             </div>
                          </div>
                          <script type="text/javascript">
                            function validateNumber(event) {
                              var key = window.event ? event.keyCode : event.which;
                              if (event.keyCode === 8 || event.keyCode === 46) {
                                  return true;
                              } else if ( key < 48 || key > 57 ) {
                                  return false;
                              } else {
                                  return true;
                              }
                          };
                          </script>
   </div>
 </div>
<?php require_once('../footer.php'); ?>
    </div>
<script src="../js/metisMenu.min.js"></script>
<script src="../js/startmin.js"></script>
  </body>
</html>



