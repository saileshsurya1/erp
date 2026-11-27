<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<?php include_once('../../approvalmatrixfunction.php'); 

$sessionid = $_SESSION['ERP_SESS_ID'];

$menulink = "project/panel/all_job_order_list.php";
$menudlt="SELECT `id`,`menu_link` FROM master_menu WHERE menu_link ='".$menulink."'";
$menudetails = mysqli_query($con,$menudlt);
$menudetls=mysqli_fetch_object($menudetails);
$menuid =  $menudetls->id;

?>

<?php
$type=$_GET['type'];  

if(($type=="APPROVE")) // Status query
{
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $menuid=$_GET['menuid'];
  $status=$_GET['status'];
  $precustage=$_GET['precustage'];
  $prenxtstage=$_GET['prenxtstage'];
  $apprdate=date('Y-m-d');
  //$totalstage=$_GET['totalstage'];
  $unique_id=$_GET['unique_id'];
  $creator=$sessionid;
  $created_on = date('Y-m-d H:i:s');

  $menuurl="project/panel/all_job_order_list.php";
  $menuid=getMenuById($con,$menuurl);
  $current_stage=$_GET['precustage'];
  $next_stage=$current_stage+1;

 $totalstage=getTotalapprovalstage($con,$menuid);

 if($totalstage==$next_stage || $next_stage>$totalstage)
 {
   $approve='1';
   $his_appv='1';
 }
 else{
   $approve='2';
   $his_appv='2';
 }
 $stats=  payliststatus($con,$menuid,$next_stage,$approve);
 $approve_status=$stats[0];
 $color=$stats[1];

$eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
$efqcr = mysqli_query($con, $eqcr);
$egqcr = mysqli_fetch_object($efqcr);
$creatornm = $egqcr->fullname;

 $querydt = "UPDATE `prj_adj_job_dpr_work` SET `status`='$approve',`currentapprovalstage` = '$next_stage' WHERE unique_id = " . $unique_id . "";
  $sqldt = mysqli_query($con, $querydt);

  $query = "INSERT INTO `prj_dpr_approval_details`(`unique_id`,`approved_by`,`approval_date`, `message`,`status`,`approve_status`,`color`) VALUES ('$unique_id','$sessionid','$apprdate','','$his_appv','$approve_status','$color')";
  $sql = mysqli_query($con, $query);

  // if(isset($sqldt)){
  //   header("Location:all_approval_job_order_list.php");
  // }
  echo '<script>location.href="all_approval_job_order_list.php"</script>';

}
$type=$_GET['type'];
if(($type=="CANCEL")) // Status query
{

$created_on = date('Y-m-d H:i:s');
$sessionid = $_SESSION['ERP_SESS_ID'];
$apprdate=date('Y-m-d');
$unique_id=$_GET['unique_id'];

$eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
$efqcr = mysqli_query($con, $eqcr);
$egqcr = mysqli_fetch_object($efqcr);
$creatornm = $egqcr->fullname;

$querydt = "UPDATE `prj_adj_job_dpr_work` SET `status`='5' WHERE unique_id = " . $unique_id . "";
$sqldt = mysqli_query($con, $querydt);

$query = "INSERT INTO `prj_dpr_approval_details`(`unique_id`,`approval_date`, `approved_by`,`status`,`approve_status`,`color`) VALUES ('$unique_id','$apprdate','$sessionid','5','Reject','color:Red')";
$sql = mysqli_query($con, $query);
// if(isset($sql)){
//   header("Location:all_approval_job_order_list.php");
// }
echo '<script>location.href="all_approval_job_order_list.php"</script>';

}


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Additional Job Order work Details : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script> 
    <link rel="shortcut icon" href="images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <link href="../../css/startmin.css" rel="stylesheet">

    
    <style>

      .dropbtn {
        background-color:#75a3a3;
        color: white;
        padding: 5px;
        font-size: 11px;
        border: none;
        cursor: pointer;
      }

      .dropbtn:hover, .dropbtn:focus {
        background-color: #cccc00;
      }

      .dropdown_nw {
        display: inline-block;
      }

      .dropdown-content {
        display: none;
        position: absolute;
        background-color: #f1f1f1;
        min-width: auto;
        overflow: auto;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
      }

      .dropdown-content a {
        color: black;
        padding: 5px 5px;
        text-decoration: none;
        display: block;
      }

      .dropdown_nw a:hover {background-color: #ddd;}

      .show {display: block;}

      p {
        margin: 0 0 1px;
      }
    </style>

    <!-- // -->
    <script>
      $(document).ready(function() {
        $('#pro_id').DataTable({
          pagingType: "full_numbers",
          stateSave: true
        });
      } );
    </script>
    <!--   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script> -->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
    <script>
      if(window.history.replaceState){
        history.replaceState(null, null, window.location.href);
      }
    </script>


<script>

  function myFunction(str) {
    document.getElementById("myDropdown"+str).classList.toggle("show");
  }

  // Close the dropdown if the user clicks outside of it
  window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
      var dropdowns = document.getElementsByClassName("dropdown-content");
      var i;
      for (i = 0; i < dropdowns.length; i++) {
        var openDropdown = dropdowns[i];
        if (openDropdown.classList.contains('show')) {
          openDropdown.classList.remove('show');
        }
      }
    }
  }
</script>

  </head>
  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">

        <!-- FILTER SECTION --> 
        <div class="row" style="width:95.5%; margin:auto; background-color: #f1f1f1;">
          <?php if(isset($delmsg)) { echo "<i style=color:#449d44;>".$delmsg."</i>"; } ?> 
          <div class="col-lg-9">
            <h4 class="page-header">All Additional Job Order work Details</h4>
          </div>
          

          <?php
            if(isset($_GET['orgnstn_id'])){
              $Params = "?orgnstn_id=".$_GET['orgnstn_id']."&dept=".$_GET['dept'];
              if($_GET['orgnstn_id'] != ''){
                $SearchOrg = "X.organisation = ".$_GET['orgnstn_id'];
              }else{
                $SearchOrg = "1=1";
              }
              if($_GET['dept'] != ''){
                $SearchDept = "X.department = ".$_GET['dept'];
              }else{
                $SearchDept = "1=1";
              }
            }
            else{
              $Params = "?orgnstn_id=&dept=";
              $SearchOrg = "1=1";
              $SearchDept = "1=1";
            }
          ?>
       
        </div>


        <div class="row">


          <!-- Body Starts Here --> 
          <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>  

          <div class="col-lg-12" >

            <!-- JS FOR BIND DATA-->
            
            <!-- /.panel-heading -->
            <div class="panel-body" id="bind">
              
              <div class="col-lg-12" >
                <div class="panel panel-default">
                  <div class="panel-heading">

                    <button type="button" class="btn btn-default btn-md" style="margin-bottom: 5px;" onClick="window.location.href='all_job_order_list.php'">All</button>
                    <button type="button" class="btn btn-info btn-md active" style="margin-bottom: 5px;" onClick="window.location.href='all_approval_job_order_list.php'">Pending</button>
                    <button type="button" class="btn btn-success btn-md" style="margin-bottom: 5px;" onClick="window.location.href='approval_job_order_list.php'">Approved</button>
                    <button type="button" class="btn btn-warning btn-md" style="margin-bottom: 5px;" onClick="window.location.href='cancel_job_order_list.php'">Cancel</button>
                    <button type="button" class="btn btn-primary btn-md" style="margin-bottom: 5px;" onClick="window.location.href='recheck_job_order_list.php'">Recheck</button>
                    <?php
                       $qry="SELECT prj_adj_job_subwork.*,prj_adj_job_subwork.id as pjid,prj_adj_job_subwork.created_on as created_date,prj_adj_job_dpr_work.*,prj_vendor.vendor_name as vendname,prj_project.pname,prj_subproject.spname,prj_sub_bms_rate.sub_bms,mstr_emp.fullname FROM prj_adj_job_subwork
                        LEFT JOIN prj_adj_job_dpr_work ON prj_adj_job_dpr_work.unique_id = prj_adj_job_subwork.unique_id 
                        LEFT JOIN mstr_emp ON mstr_emp.id = prj_adj_job_dpr_work.report_submit_by 
                        LEFT JOIN prj_vendor ON prj_vendor.id = prj_adj_job_subwork.vendor_name 
                        LEFT JOIN prj_project ON prj_project.id = prj_adj_job_subwork.project_name 
                        LEFT JOIN prj_subproject ON prj_subproject.id = prj_adj_job_subwork.sub_prj_id 
                        LEFT JOIN prj_sub_bms_rate ON prj_sub_bms_rate.id = prj_adj_job_subwork.sub_work 
                        ORDER BY created_date DESC";
                       $resb = mysqli_query($con,$qry);
                    ?>
                    
                    <div class="table-responsive">

                      <table class="table table-bordered" id='pro_id' style="width:100%;">
                        <thead> 
                          <tr> 
                            <th>Sl. No.</th>
                            <th>J.O. Date</th>
                            <th>J.O. No</th>
                            <th>Project Name</th>
                            <th>Sub Project Name</th>
                            <th>BMS</th>
                            <th>Total Unit</th>
                            <th>Complete Unit</th>
                            <th>Work Value</th>  
                            <th>Work Percent</th>
                             <th>Responsible Person</th>
                            <th>Submitted By</th> 
                            <!-- <th>Approval</th> -->
                            <th>Operations</th>
                          </tr> 
                        </thead> 
                        <tbody>  
                                    
                          <?php
                            
                            $cnt=0;
                        while($fetchp=mysqli_fetch_object($resb)){
                          
                          ?>
                           <?php 
                                    $sessionid =  $_SESSION['ERP_SESS_ID'];
                                    $emptype =  '';
                                    $totalstage =  $fetchp->totalapprovalstage;
                                    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
                                    $getapproval = mysqli_fetch_object($approval_sqry);
                                    $parent_id = $getapproval->id;
                                    $totalstg="SELECT stage_id from module_approval_employee_details WHERE `main_parent_id`='$parent_id'";
                                    $totalstgqry=mysqli_query($con,$totalstg);
                                    $totalstages=mysqli_num_rows($totalstgqry);

                                    $currentstage =  $fetchp->currentapprovalstage;
                                    $nextstage =  $fetchp->nextapprovalstage;
                                    $status = $fetchp->status;
                                    $menuid=$menuid;
                                    $app_first=$fetchp->status;
                                ?>
                        <?php
                                      
                                      $prj_id = $fetchp->project_name;/// project id 
                                      $subprj_id = $fetchp->sub_prj_id; /// sunproject id
                                      $created_by_id = $fetchp->report_submit_by;
                                      $dptid= getdeptid($con,$created_by_id);
                                      $stage_no=$fetchp->currentapprovalstage;
                                      //$appfirstid =  getapprover($con,$menuid,$currentstage,$status,'','');
                                      $appfirstid =  getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$dptid,'',$created_by_id);
                                      $approver=explode(',', $appfirstid);
                                      
                                      if((in_array($sessionid,$approver) && $app_first==0) || (in_array($sessionid,$approver) && $app_first==2) ){
                                        $cnt++;
                                          ?>

                                            <tr> 
                                                <td><?php echo $cnt; ?></td>
                                                <td><?php echo $fetchp->created_on; ?></td> 
                                                <td><?php echo $fetchp->jo_no; ?></td>
                                                <td><?php echo $fetchp->pname; ?></td>
                                                <td><?php echo $fetchp->spname; ?></td>
                                                <?php 
                                                  if($fetchp->ptype == "1"){
                                                    $qry3="SELECT prj_sub_bms.sub_bms FROM prj_adj_job_subwork 
                                                    LEFT JOIN prj_sub_bms ON prj_sub_bms.id = prj_adj_job_subwork.sub_work 
                                                    WHERE prj_adj_job_subwork.sub_work = '$fetchp->sub_work'";
                                                    $res3 = mysqli_query($con,$qry3);
                                                    $sqlptype=mysqli_fetch_object($res3);
                                                    $subbms=$sqlptype->sub_bms;
                                                  }else{
                                                    $subbms=$fetchp->sub_bms;
                                                  }
                                                ?>
                                                <td><?php echo $subbms; ?></td>
                                                <td><?php echo $fetchp->total_unit; ?></td>
                                                <td><?php echo $fetchp->wrkng_unit; ?></td>
                                                <td><?php echo $fetchp->work_value; ?></td>
                                                <td><?php echo $fetchp->work_percent; ?></td>
                                                <td><?php
                                    
                                    
                                    $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetchp->resp_name'");

                                           $fthst = mysqli_fetch_object($splyqr);
                                           
                                           if(mysqli_num_rows($splyqr>0)){
                                               
                                         echo $fthst->fullname;   
                                
                                        }
                                        ?>
                                    </td>
                                                <td><?php echo $fetchp->fullname; ?></td>
                                                <!-- <td> 
                                                      <a href="all_approval_job_order_list.php?job_order_id=<?php echo $fetchp->id; ?>&menuid=<?=$menuid?>&status=<?=$status?>&precustage=<?=$currentstage?>&prenxtstage=<?=$nextstage?>&totalstage=<?=$totalstages?>&creator=<?=$sessionid?>&unique_id=<?php echo $fetchp->unique_id; ?>&type=<?php echo "APPROVE"; ?>">
                                                      <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button>
                                                      </a>
                                                      <a href="all_approval_job_order_list.php?job_order_id=<?php echo $fetchp->id; ?>&menuid=<?=$menuid?>&status=<?=$status?>&precustage=<?=$currentstage?>&prenxtstage=<?=$nextstage?>&totalstage=<?=$totalstages?>&creator=<?=$sessionid?>&unique_id=<?php echo $fetchp->unique_id; ?>&type=<?php echo "CANCEL"; ?>">
                                                      <button type="button" class="btn btn-warning btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Reject?');">Reject</button>
                                                      </a>
                                                </td> -->
                                                <td><a href="view_additional_daily_report.php?id=<?=$fetchp->pjid;?>&uniq_id=<?php echo $fetchp->unique_id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs">view</a></td>

                                            </tr> 
                                      <?php 
                                 }?>
                            

                          <?php 
                        }   ?>

                        </tbody>
                      </table>
                    </div>

                  </div>
                </div>
              </div>

            </div>


          </div>                          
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
