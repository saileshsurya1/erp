<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php   
error_reporting(0);
$erpid = $_SESSION['ERP_SESS_ID'];
   
   $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$erpid'");
   
   $res = mysqli_fetch_object($qry);
   
   $m_ref = $res->mstr_ref_id;
   
   if($m_ref == 0)
   {
    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'");
   } 
   else 
   {
    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'");
   
   }
   $afmstrdata =mysqli_fetch_object($ftchmstrdata);
   $get_adminvalue=$user='';
   if (($afmstrdata->loc_type=="office"))
   
   {
    $get_adminvalue =$_SESSION['ERP_SESS_ID']; 
    }
   
   if ($afmstrdata->loc_type=="project")
   {
     $user=$_SESSION['ERP_SESS_ID'];
   }?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>PROJECT DPR PROBLEM LIST : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css" />
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">

         <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script> 
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
        <script>
           $(document).ready(function() {
             $('#data_Tbl').DataTable({
               dom: 'lBfrtip',
               buttons: [{
               extend: 'csv'
               },
               {
               extend: 'excel'
               }
               ]
             });
             $('#data_Tbl1').DataTable({
               dom: 'lBfrtip',
               buttons: [{
               extend: 'csv'
               },
               {
               extend: 'excel'
               }
               ]
             });
             $('#data_Tbl3').DataTable({
               dom: 'lBfrtip',
               buttons: [{
               extend: 'csv'
               },
               {
               extend: 'excel'
               }
               ]
             });
             $('#data_Tbl4').DataTable({
               dom: 'lBfrtip',
               buttons: [{
               extend: 'csv'
               },
               {
               extend: 'excel'
               }
               ]
             });
           });
        </script>
    </head>
    <body>
        <div id="wrapper">
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
 <?php if($_SESSION['ERP_SESS_ID']==$user){

  $test = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC ";
  $result = mysqli_query($con,$test); // Modified later
  $allrec = mysqli_num_rows($result);
  $test1 = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.raised_by='$erpid' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC ";
    $result1 = mysqli_query($con,$test1);
     $myrec = mysqli_num_rows($result1);
$test2 = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.raised_by='$erpid' AND (prj_dpr_problem.status='1' OR prj_dpr_problem.status='3') GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC ";
$result2 = mysqli_query($con,$test2);
$slvrec = mysqli_num_rows($result2);
 $test3 = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id  LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.raised_by='$erpid' AND prj_dpr_problem.status='2' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC";
 $result3 = mysqli_query($con,$test3);
 $pendrec = mysqli_num_rows($result3);
 ?>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab-info-3" data-toggle="tab" aria-expanded="true" onclick="tabfunction('10')">All Problems<span class="badge"><?php echo $allrec; ?></span></a></li>

                        <li class=""><a href="#tab-info-4" data-toggle="tab" aria-expanded="false" onclick="tabfunction('10')">My Problems<span class="badge"><?php echo $myrec; ?></span></a></li>

                        <li class=""><a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="tabfunction('1')">Solved<span class="badge"><?php echo $slvrec; ?></span></a></li>

                        <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false" onclick="tabfunction('0')">Pending<span class="badge"><?php echo $pendrec; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center"><b>Manage DPR Problem Details(SITE)</b></h4>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="panel-heading">
                       <form name='search' method='GET' style="font-weight: bold;">
                        <div class="row">
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pname">Problem Creation From</label>
                                 <input type="date" name="from_date" class="form-control" id="from_date" value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pname">Problem Creation To</label>
                                 <input type="date" name="to_date" id="to_date" class="form-control" value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>"/>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="owner_id">Created By</label>
                                 <select id="owner_id" name="owner_id" class="form-control select2">
                                    <option value="">---- Select ----</option>
                                       <?php 
                                          $pq = "SELECT x.id as empID, y.fullname as name,y.id as yid,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id=z.id AND z.loc_type='project'UNION (SELECT x.id as empID, x.emp_name as name,y.id as yid,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.location_id=z.id AND z.loc_type='project')";
                                             $pfq=mysqli_query($con,$pq); ?>
                                          <?php 
                                           while ($pgq = mysqli_fetch_object($pfq))
                                            { 
                                                $select='';
                                                if($pgq->yid==$_REQUEST['owner_id']){
                                                    $select='selected';
                                                }
                                           echo '<option value="'. $pgq->yid . '"'.$select.'>' . $pgq->name .'</option>';
                                            }   
                                           ?>
                                 </select>
                              </div>
                           </div>
                          
                           <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                              <div class="text-center">
                                    <input type="submit" name="search" id="filter" value="Search" class="btn btn-success form-control">
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                              <div class="text-center">
                                 <a href="view_problem_dpr.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>

<!--                                  <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
 -->                              </div>
                           </div>
                        </div>
                      </form>
                     </div>
                   <?php if(isset($_GET['search'])){     // When Search Action Performed
                           $owner_id = $_GET['owner_id'];
                           $admin_id = $_GET['admin_id'];
                           $from_date = $_GET['from_date'];
                           $to_date = $_GET['to_date'];
                           ?>     
                        <?php } ?>
                        <?php 
                          if($_GET['owner_id']){    //!-- <<<<--- CONDITION --->>>> 
                               $owner_id=$_GET['owner_id'];
                               $owner_ida = "prj_dpr_problem.raised_by = '$owner_id'"; 
                          }else{$owner_ida = '1=1';}
                       ?>
                       <?php
                            if($_GET['from_date'] && $_GET['to_date']) {
                              $date1 = date("Y-m-d", strtotime($_GET['from_date']));
                              $date2 = date("Y-m-d", strtotime($_GET['to_date']));
                              $dpr_datedata .="  DATE(prj_dpr.`dpr_date`)  BETWEEN '$date1' AND '$date2' ";
                              }else{$dpr_datedata = '1=1';}
                        ?>
                        <div class="tab-pane fade active in" id="tab-info-3">
                        <div class="p-0 tab-content" id="filterdata5">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered w-100" id="data_Tbl4">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sn sorting">Sl.no</th>
                                       <th class="invoicenum sorting">Created Date</th>
                                       <th class="text-center rwqno sorting">DPR Number</th>
                                       <th class="text-center pi sorting">DPR Date</th>
                                       <th class="text-center piinvoicedate sorting">Raised By</th>
                                       <th class="text-center piinvoicedateco sorting">Co-Ordinator Name</th>
                                       <th class="text-center piinvoicedate sorting">Problem Details</th>
                                       <th class="text-center status sorting">Solved On</th>
                                       <th class="text-center platform sorting">Ageing</th>
                                       <th class="text-center engineversion sorting">Status</th>
                                       <th class="text-center operations sorting">Solved By</th>
                                       <th class="text-center viewp sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                             $test = "SELECT 
        prj_dpr.*, 
        prj_dpr.id as xid, 
        prj_dpr_problem.*, 
        prj_dpr_prblm_dtls.*, 
        prj_dpr_problem.id as prblmid, 
        prj_dpr_problem.status as sstatus,
        GROUP_CONCAT(mstr_emp.fullname ORDER BY mstr_emp.fullname ASC SEPARATOR ', ') AS coordinator_names
    FROM 
        prj_dpr 
    LEFT JOIN 
        prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id
    LEFT JOIN 
        prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id
    LEFT JOIN 
        prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id
    LEFT JOIN 
        mstr_emp ON prj_dpr_cocodinator.co_ordinator_id = mstr_emp.id
    WHERE 
        ($owner_ida AND $dpr_datedata) 
        AND prj_dpr.prjproblems != ''
    GROUP BY 
        prj_dpr.dpr_date, prj_dpr.created_on
    ORDER BY 
        prj_dpr.dpr_date DESC";
                                       $result = mysqli_query($con,$test); // Modified later
                                       $i=1; 
                                       while($fetchp=mysqli_fetch_object($result))
                                       {
                                       ?>
                                    <tr style="background-color:#f5f0f4;">
                                       <td class="sn"><?php echo $i;?></td>
                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>
                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>
                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>
                                       <td class="piinvoicedate"><?php
                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                          echo $fetch_dpr_by->fullname;
                                          ?> </td>                                         
                                          <td class="piincovoicedateco"><?php echo $conm=$fetchp->coordinator_names;?></td>
                                          <td class="prblmdtls"><?php echo $prblmdtls=$fetchp->prjproblems;?></td>
                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>
                                        <td class="platform"><?php if($solved_on!=''){
                                          $startDate = new DateTime($created_on);
                                          $endDate = new DateTime($solved_on);
                                          $interval = $startDate->diff($endDate);
                                          echo $duration = $interval->days.' days';
                                          }else{ 
                                              $startDate1 = new DateTime($created_on);
                                              $endDate1 = new DateTime(); // Use current date as the end date
                                              $interval1 = $startDate1->diff($endDate1);
                                              echo $duration1 = $interval1->days.' days';
                                          // echo"Pending to solve";
                                          } ?>
                                       </td>
                                        <td class="engineversion"><?php
                                          if($fetchp->sstatus =='0'){
                                           echo "<b style='color:orange;'>Pending To Solve</b>";
                                          } else if($fetchp->sstatus =='1'){
                                           echo "<b style='color:green;'>Solved</b>";
                                          }
                                          else if($fetchp->sstatus =='2' ){
                                           echo "<b style='color:red;'>Pending Review For User</b>";
                                          }else if($fetchp->sstatus =='3' ){

                                            echo "<b style='color:#19c2d3;'>Closed</b>";

                                          }else if($fetchp->sstatus =='5' ){
                                           echo "<b style='color:skyblue;'>Review By User</b>";
                                          }
                                          ?></td>
                                       <td class="text-center operations">
                                         <?php
                                             if($fetchp->solved_by ==''){
                                              echo "<b style='color:orange;'>Not Solved Yet</b>";
                                             } else{
                                              // $dpr_bysts=mysqli_query($con,"SELECT x.update_by, y.* FROM prj_dpr_prblm_dtls x,prj_dpr_problem y WHERE x.dpr_id=y.dpr_id AND x.type='user'");
                                              // $fetch_dpr=mysqli_fetch_object($dpr_bysts);
                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");
                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";

                                              // echo $fetch_dpr_by->fullname;
                                             }
                                             ?>
                                       </td>
                                       <td class="text-center viewp">
                                          <a href="view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                          <!-- <a href="rate_rqst.php?id=<?php echo $fetchp->xid; ?>&unique_id=<?php echo $fetchp->unq;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                          <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->  
                                       </td>
                                    </tr>
                                    <?php $i++;
                                       } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!------------------- ALL Assignment Table ------------------->
                     <div class="tab-pane fade" id="tab-info-4">
                        <div class="p-0 tab-content" id="filterdata4">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered w-100" id="data_Tbl3">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sn sorting">Sl.no</th>
                                       <th class="invoicenum sorting">Created Date</th>
                                       <th class="text-center rwqno sorting">DPR Number</th>
                                       <th class="text-center pi sorting">DPR Date</th>
                                       <th class="text-center piinvoicedate sorting">Raised By</th>
                                       <th class="text-center piinvoicedateco sorting">Co-Ordinator Name</th>
                                       <th class="text-center piinvoicedate sorting">Problem Details</th>
                                       <th class="text-center status sorting">Solved On</th>
                                       <th class="text-center platform sorting">Ageing</th>
                                       <th class="text-center engineversion sorting">Status</th>
                                       <th class="text-center operations sorting">Solved By</th>
                                       <th class="text-center viewp sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    $test = "SELECT 
        prj_dpr.*, 
        prj_dpr.id as xid, 
        prj_dpr_problem.*, 
        prj_dpr_prblm_dtls.*, 
        prj_dpr_problem.id as prblmid, 
        prj_dpr_problem.status as sstatus,
        GROUP_CONCAT(mstr_emp.fullname ORDER BY mstr_emp.fullname ASC SEPARATOR ', ') AS coordinator_names
    FROM 
        prj_dpr 
    LEFT JOIN 
        prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id
    LEFT JOIN 
        prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id
    LEFT JOIN 
        prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id
    LEFT JOIN 
        mstr_emp ON prj_dpr_cocodinator.co_ordinator_id = mstr_emp.id
    WHERE 
        ($owner_ida AND $dpr_datedata) 
        AND prj_dpr.prjproblems != ''
        AND prj_dpr_problem.raised_by = '$erpid'
    GROUP BY 
        prj_dpr.dpr_date, prj_dpr.created_on
    ORDER BY 
        prj_dpr.dpr_date DESC";
                                        // $test = "SELECT x.*,y.*,x.id as xid FROM prj_dpr x, prj_dpr_problem y WHERE x.id=y.dpr_id AND y.raised_by='$erpid' AND ($owner_ida AND $dpr_datedata) GROUP BY x.dpr_date, x.created_on  ORDER BY x.dpr_date DESC ";
                                       $result = mysqli_query($con,$test); // Modified later
                                       $i=1; 
                                       while($fetchp=mysqli_fetch_object($result))
                                       {
                                       ?>
                                    <tr style="background-color:#f5f0f4;">
                                       <td class="sn"><?php echo $i;?></td>
                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>
                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>
                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>
                                       <td class="piinvoicedate"><?php
                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                          echo $fetch_dpr_by->fullname;
                                          ?> </td>
                                          <td class="piincovoicedateco"><?php echo $conm=$fetchp->coordinator_names;?></td>
                                          <td class="prblmdtls"><?php echo $prblmdtls=$fetchp->prjproblems;?></td>
                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>
                                       <td class="platform"><?php if($solved_on!=''){
                                          $startDate = new DateTime($created_on);
                                          $endDate = new DateTime($solved_on);
                                          $interval = $startDate->diff($endDate);
                                          echo $duration = $interval->days.' days';
                                          }else{ 
                                              $startDate1 = new DateTime($created_on);
                                              $endDate1 = new DateTime(); // Use current date as the end date
                                              $interval1 = $startDate1->diff($endDate1);
                                              echo $duration1 = $interval1->days.' days';
                                          // echo"Pending to solve";
                                          } ?>
                                       </td>
                                      <td class="engineversion"><?php
                                          if($fetchp->sstatus =='0'){
                                           echo "<b style='color:orange;'>Pending To Solve</b>";
                                          } else if($fetchp->sstatus =='1'){
                                           echo "<b style='color:green;'>Solved</b>";
                                          }
                                          else if($fetchp->sstatus =='2' ){
                                           echo "<b style='color:red;'>Pending Review For User</b>";
                                          }else if($fetchp->sstatus =='3' ){

                                            echo "<b style='color:#19c2d3;'>Closed</b>";

                                          }else if($fetchp->sstatus =='5' ){
                                           echo "<b style='color:skyblue;'>Review By User</b>";
                                          }
                                          ?></td>
                                       <td class="text-center operations">
                                          <?php
                                             if($fetchp->solved_by ==''){
                                              echo "<b style='color:orange;'>Not Solved Yet</b>";
                                             } else{

                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");
                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";
                                            
                                             }
                                             ?>
                                       </td>
                                       <td class="text-center viewp">
                                          <a href="view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                       </td>
                                    </tr>
                                    <?php $i++;
                                       } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!------------------- ALL Assignment End ------------------->
                     <!------------------- Approval Assignment Table ------------------->
                     <div class="tab-pane fade" id="tab-info-1">
                        <div class="tab-content" id="filterdata">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="data_Tbl">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sn sorting">Sl.no</th>
                                       <th class="invoicenum sorting">Created Date</th>
                                       <th class="text-center rwqno sorting">DPR Number</th>
                                       <th class="text-center pi sorting">DPR Date</th>
                                       <th class="text-center piinvoicedate sorting">Raised By</th>
                                       <th class="text-center piinvoicedateco sorting">Co-Ordinator Name</th>
                                       <th class="text-center piinvoicedate sorting">Problem Details</th>
                                       <th class="text-center status sorting">Solved On</th>
                                       <th class="text-center platform sorting">Ageing</th>
                                       <th class="text-center engineversion sorting">Status</th>
                                       <th class="text-center operations sorting">Solved By</th>
                                       <th class="text-center viewp sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    
                                       $test = "SELECT 
        prj_dpr.*, 
        prj_dpr.id as xid, 
        prj_dpr_problem.*, 
        prj_dpr_prblm_dtls.*, 
        prj_dpr_problem.id as prblmid, 
        prj_dpr_problem.status as sstatus,
        GROUP_CONCAT(mstr_emp.fullname ORDER BY mstr_emp.fullname ASC SEPARATOR ', ') AS coordinator_names
    FROM 
        prj_dpr 
    LEFT JOIN 
        prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id
    LEFT JOIN 
        prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id
    LEFT JOIN 
        prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id
    LEFT JOIN 
        mstr_emp ON prj_dpr_cocodinator.co_ordinator_id = mstr_emp.id
    WHERE 
        ($owner_ida AND $dpr_datedata) 
        AND prj_dpr.prjproblems != ''
        AND prj_dpr_problem.raised_by = '$erpid'
        AND (prj_dpr_problem.status = '1' OR prj_dpr_problem.status = '3')
    GROUP BY 
        prj_dpr.dpr_date, prj_dpr.created_on
    ORDER BY 
        prj_dpr.dpr_date DESC ";
                                       $result = mysqli_query($con,$test); // Modified later
                                       $i=1; 
                                       while($fetchp=mysqli_fetch_object($result))
                                       {
                                       ?>
                                    <tr style="background-color:#f5f0f4;">
                                       <td class="sn"><?php echo $i;?></td>
                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>
                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>
                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>
                                       <td class="piinvoicedate"><?php
                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                          echo $fetch_dpr_by->fullname;
                                          ?> </td>
                                          <td class="piincovoicedateco"><?php echo $conm=$fetchp->coordinator_names;?></td>
                                          <td class="prblmdtls"><?php echo $prblmdtls=$fetchp->prjproblems;?></td>
                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>
                                         <td class="platform"><?php if($solved_on!=''){
                                          $startDate = new DateTime($created_on);
                                          $endDate = new DateTime($solved_on);
                                          $interval = $startDate->diff($endDate);
                                          echo $duration = $interval->days.' days';
                                          }else{ 
                                              $startDate1 = new DateTime($created_on);
                                              $endDate1 = new DateTime(); // Use current date as the end date
                                              $interval1 = $startDate1->diff($endDate1);
                                              echo $duration1 = $interval1->days.' days';
                                          // echo"Pending to solve";
                                          } ?>
                                       </td>
                                        <td class="engineversion"><?php
                                          if($fetchp->sstatus =='0'){
                                           echo "<b style='color:orange;'>Pending To Solve</b>";
                                          } else if($fetchp->sstatus =='1'){
                                           echo "<b style='color:green;'>Solved</b>";
                                          }
                                          else if($fetchp->sstatus =='2' ){
                                           echo "<b style='color:red;'>Pending Review For User</b>";
                                          }else if($fetchp->sstatus =='3' ){

                                            echo "<b style='color:#19c2d3;'>Closed</b>";

                                          }else if($fetchp->sstatus =='5' ){
                                           echo "<b style='color:skyblue;'>Review By User</b>";
                                          }
                                          ?></td>
                                       <td class="text-center operations">
                                          <?php
                                             if($fetchp->solved_by ==''){
                                              echo "<b style='color:orange;'>Not Solved Yet</b>";
                                             } else{
                                              // $dpr_bysts=mysqli_query($con,"SELECT x.update_by, y.* FROM prj_dpr_prblm_dtls x,prj_dpr_problem y WHERE x.dpr_id=y.dpr_id AND x.type='user'");
                                              // $fetch_dpr=mysqli_fetch_object($dpr_bysts);
                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");
                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";
                                             }
                                             ?>
                                       </td>
                                       <td class="text-center viewp">
                                          <a href="view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                       </td>
                                    </tr>
                                    <?php $i++;
                                       } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!------------------- Approval Assignment End ------------------->
                     <!------------------- Pending Assignment Table ------------------->
                     <div class="tab-pane fade" id="tab-info-2">
                        <div class="tab-content" id="filterdata2">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="data_Tbl1">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sn sorting">Sl.no</th>
                                       <th class="invoicenum sorting">Created Date</th>
                                       <th class="text-center rwqno sorting">DPR Number</th>
                                       <th class="text-center pi sorting">DPR Date</th>
                                       <th class="text-center piinvoicedate sorting">Raised By</th>
                                       <th class="text-center piinvoicedateco sorting">Co-Ordinator Name</th>
                                       <th class="text-center piinvoicedate sorting">Problem Details</th>
                                       <th class="text-center status sorting">Solved On</th>
                                       <th class="text-center platform sorting">Ageing</th>
                                       <th class="text-center engineversion sorting">Status</th>
                                       <th class="text-center operations sorting">Solved By</th>
                                       <th class="text-center viewp sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $test = "SELECT 
        prj_dpr.*, 
        prj_dpr.id as xid, 
        prj_dpr_problem.*, 
        prj_dpr_prblm_dtls.*, 
        prj_dpr_problem.id as prblmid, 
        prj_dpr_problem.status as sstatus,
        GROUP_CONCAT(mstr_emp.fullname ORDER BY mstr_emp.fullname ASC SEPARATOR ', ') AS coordinator_names
    FROM 
        prj_dpr 
    LEFT JOIN 
        prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id
    LEFT JOIN 
        prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id
    LEFT JOIN 
        prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id
    LEFT JOIN 
        mstr_emp ON prj_dpr_cocodinator.co_ordinator_id = mstr_emp.id
    WHERE 
        ($owner_ida AND $dpr_datedata) 
        AND prj_dpr.prjproblems != ''
        AND prj_dpr_problem.raised_by = '$erpid'
        AND prj_dpr_problem.status = '2'
    GROUP BY 
        prj_dpr.dpr_date, prj_dpr.created_on
    ORDER BY 
        prj_dpr.dpr_date DESC";
                                       $result = mysqli_query($con,$test); // Modified later
                                       $i=1; 
                                       while($fetchp=mysqli_fetch_object($result))
                                       {
                                        ?>
                                    <tr style="background-color:#f5f0f4;">
                                       <td class="sn"><?php echo $i;?></td>
                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>
                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>
                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>
                                       <td class="piinvoicedate"><?php
                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                          echo $fetch_dpr_by->fullname;
                                          ?> </td>
                                          <td class="piincovoicedateco"><?php echo $conm=$fetchp->coordinator_names;?></td>
                                          <td class="prblmdtls"><?php echo $prblmdtls=$fetchp->prjproblems;?></td>
                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>
                                        <td class="platform"><?php if($solved_on!=''){
                                          $startDate = new DateTime($created_on);
                                          $endDate = new DateTime($solved_on);
                                          $interval = $startDate->diff($endDate);
                                          echo $duration = $interval->days.' days';
                                          }else{ 
                                              $startDate1 = new DateTime($created_on);
                                              $endDate1 = new DateTime(); // Use current date as the end date
                                              $interval1 = $startDate1->diff($endDate1);
                                              echo $duration1 = $interval1->days.' days';
                                          // echo"Pending to solve";
                                          } ?>
                                       </td>
                                        <td class="engineversion"><?php
                                          if($fetchp->sstatus =='0'){
                                           echo "<b style='color:orange;'>Pending To Solve</b>";
                                          } else if($fetchp->sstatus =='1'){
                                           echo "<b style='color:green;'>Solved</b>";
                                          }
                                          else if($fetchp->sstatus =='2' ){
                                           echo "<b style='color:red;'>Pending Review For User</b>";
                                          }else if($fetchp->sstatus =='3' ){

                                            echo "<b style='color:#19c2d3;'>Closed</b>";

                                          }else if($fetchp->sstatus =='5' ){
                                           echo "<b style='color:skyblue;'>Review By User</b>";
                                          }
                                          ?></td>
                                       <td class="text-center operations">
                                          <?php
                                             if($fetchp->solved_by ==''){
                                              echo "<b style='color:orange;'>Not Solved Yet</b>";
                                             } else{
                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");
                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";
                                             }
                                             ?>
                                       </td>
                                       <td class="text-center viewp">
                                          <a href="view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                       </td>
                                    </tr>
                                    <?php $i++;  } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!------------------- Pending Assignment End ------------------->
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<?php } ?>
<?php if($_SESSION['ERP_SESS_ID']==$get_adminvalue){ 
$test = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC ";
$result = mysqli_query($con,$test);
 $allrec = mysqli_num_rows($result);
 $test1 = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND (prj_dpr_problem.status='1' OR prj_dpr_problem.status='3') GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC";
$result1 = mysqli_query($con,$test1);
 $slvrec = mysqli_num_rows($result1);
$test2 = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.status='0' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC";
   $result2 = mysqli_query($con,$test2);
    $pendrec = mysqli_num_rows($result2);
   ?>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab-info-4" data-toggle="tab" aria-expanded="true" onclick="tabfunction('10')">All<span class="badge"><?php echo $allrec; ?></span></a></li>
                        <li class=""><a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="tabfunction('1')">Solved<span class="badge"><?php echo $slvrec; ?></span></a></li>

                        <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false" onclick="tabfunction('0')">Pending<span class="badge"><?php echo $pendrec; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center"><b>Manage DPR Problem Details(OFFICE)</b></h4>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="panel-heading">
                      <form name='search' method='GET' style="font-weight: bold;">
                        <div class="row">
                           <input type="hidden" id="currentstatus" value="">
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pname">Problem Creation From</label>
                                 <input type="date" name="from_date" class="form-control" id="from_date" value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pname">Problem Creation To</label>
                                 <input type="date" name="to_date" id="to_date" class="form-control" value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>" />
                              </div>
                           </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="owner_id">Created By</label>
                              
                                 <select id="owner_id" name="owner_id" class="form-control select2">
                                          <option value="">---- Select ----</option>
                                       <?php 
                                          $pq = "SELECT x.id as empID, y.fullname as name,y.id as yid,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id=z.id AND z.loc_type='project'UNION (SELECT x.id as empID, x.emp_name as name,y.id as yid,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.location_id=z.id AND z.loc_type='project')";
                                             $pfq=mysqli_query($con,$pq); ?>
                                       
                                          <?php 
                                           while ($pgq = mysqli_fetch_object($pfq))
                                            { 
                                                $select='';
                                                if($pgq->yid==$_REQUEST['owner_id']){
                                                    $select='selected';
                                                }
                                        echo '<option value="'. $pgq->yid . '"'.$select.'>' . $pgq->name .'</option>';
                                            }   
                                             ?>
                                       </select>
                              </div>
                           </div>
                          
                           <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                              <div class="text-center">
                                 <input type="submit" name="srcbtn" id="filter" value="Search" class="btn btn-success form-control">
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                              <div class="text-center">
                                <a href="view_problem_dpr.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
<!--                                  <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
 -->                              </div>
                           </div>
                        </div>
                      </form>
                     </div>
                      <?php if(isset($_GET['search'])){     // When Search Action Performed
                           $owner_id = $_GET['owner_id'];
                           $admin_id = $_GET['admin_id'];
                           $from_date = $_GET['from_date'];
                           $to_date = $_GET['to_date'];
                           ?>     
                        <?php } ?>
                        <?php 
                     if($_GET['owner_id']){    //!-- <<<<--- CONDITION --->>>> 
                               $owner_id=$_GET['owner_id'];
                               $owner_ida = "prj_dpr_problem.raised_by = '$owner_id'"; 
                    }else{$owner_ida = '1=1';}
                       ?>
                       <?php
                            if ($_GET['from_date'] && $_GET['to_date']) {
                              $date1 = date("Y-m-d", strtotime($_GET['from_date']));
                              $date2 = date("Y-m-d", strtotime($_GET['to_date']));
                              $dpr_datedata .="  DATE(prj_dpr.`dpr_date`)  BETWEEN '$date1' AND '$date2' ";
                      }else{$dpr_datedata = '1=1';}
                          ?>
                     <!------------------- ALL Assignment Table ------------------->
                     <div class="tab-pane fade active in" id="tab-info-4">
                        <div class="p-0 tab-content" id="filterdata4">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered w-100" id="data_Tbl3">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sn sorting">Sl.no</th>
                                       <th class="invoicenum sorting">Created Date</th>
                                       <th class="text-center rwqno sorting">DPR Number</th>
                                       <th class="text-center pi sorting">DPR Date</th>
                                       <th class="text-center piinvoicedate sorting">Raised By</th>
                                       <th class="text-center piinvoicedateco sorting">Co-Ordinator Name</th>
                                       <th class="text-center piinvoicedate sorting">Problem Details</th>
                                       <th class="text-center status sorting">Solved On</th>
                                       <th class="text-center platform sorting">Ageing</th>
                                       <th class="text-center engineversion sorting">Status</th>
                                       <th class="text-center operations sorting">Solved By</th>
                                       <th class="text-center viewp sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $test = " SELECT 
        prj_dpr.*, 
        prj_dpr.id as xid, 
        prj_dpr_problem.*, 
        prj_dpr_prblm_dtls.*, 
        prj_dpr_problem.id as prblmid, 
        prj_dpr_problem.status as sstatus,
        GROUP_CONCAT(mstr_emp.fullname ORDER BY mstr_emp.fullname ASC SEPARATOR ', ') AS coordinator_names
    FROM 
        prj_dpr 
    LEFT JOIN 
        prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id
    LEFT JOIN 
        prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id
    LEFT JOIN 
        prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id
    LEFT JOIN 
        mstr_emp ON prj_dpr_cocodinator.co_ordinator_id = mstr_emp.id
    WHERE 
        ($owner_ida AND $dpr_datedata) 
        AND prj_dpr.prjproblems != ''
    GROUP BY 
        prj_dpr.dpr_date, prj_dpr.created_on
    ORDER BY 
        prj_dpr.dpr_date DESC";
                                       $result = mysqli_query($con,$test); // Modified later
                                       $i=1; 
                                       while($fetchp=mysqli_fetch_object($result))
                                       {
                                       ?>
                                    <tr style="background-color:#f5f0f4;">
                                       <td class="sn"><?php echo $i;?></td>
                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>
                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>
                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>
                                       <td class="piinvoicedate"><?php
                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                          echo $fetch_dpr_by->fullname;
                                          ?> </td>
                                          <td class="piincovoicedateco"><?php echo $conm=$fetchp->coordinator_names;?></td>
                                          <td class="prblmdtls"><?php echo $prblmdtls=$fetchp->prjproblems;?></td>
                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>
                                        <td class="platform"><?php if($solved_on!=''){
                                          $startDate = new DateTime($created_on);
                                          $endDate = new DateTime($solved_on);
                                          $interval = $startDate->diff($endDate);
                                          echo $duration = $interval->days.' days';
                                          }else{ 
                                              $startDate1 = new DateTime($created_on);
                                              $endDate1 = new DateTime(); // Use current date as the end date
                                              $interval1 = $startDate1->diff($endDate1);
                                              echo $duration1 = $interval1->days.' days';
                                          // echo"Pending to solve";
                                          } ?>
                                       </td>
                                        <td class="engineversion"><?php
                                          if($fetchp->sstatus =='0'){
                                           echo "<b style='color:orange;'>Pending To Solve</b>";
                                          } else if($fetchp->sstatus =='1'){
                                           echo "<b style='color:green;'>Solved</b>";
                                          }
                                          else if($fetchp->sstatus =='2' ){
                                           echo "<b style='color:red;'>Pending Review For User</b>";
                                          }else if($fetchp->sstatus =='3' ){

                                            echo "<b style='color:#19c2d3;'>Closed</b>";

                                          }else if($fetchp->sstatus =='5' ){
                                           echo "<b style='color:skyblue;'>Review By User</b>";
                                          }
                                          ?></td>
                                       <td class="text-center operations">
                                         <?php
                                             if($fetchp->solved_by ==''){
                                              echo "<b style='color:orange;'>Not Solved Yet</b>";
                                             } else{
                                            
                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");
                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";

                                              // echo $fetch_dpr_by->fullname;
                                             }
                                             ?>
                                       </td>
                                       <td class="text-center viewp">
                                          <a href="view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                          <!-- <a href="rate_rqst.php?id=<?php echo $fetchp->xid; ?>&unique_id=<?php echo $fetchp->unq;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                          <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->  
                                       </td>
                                    </tr>
                                    <?php $i++;
                                       } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!------------------- ALL Assignment End ------------------->
                     <!------------------- Approval Assignment Table ------------------->
                     <div class="tab-pane fade" id="tab-info-1">
                        <div class="tab-content" id="filterdata">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="data_Tbl">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sn sorting">Sl.no</th>
                                       <th class="invoicenum sorting">Created Date</th>
                                       <th class="text-center rwqno sorting">DPR Number</th>
                                       <th class="text-center pi sorting">DPR Date</th>
                                       <th class="text-center piinvoicedate sorting">Raised By</th>
                                       <th class="text-center piinvoicedateco sorting">Co-Ordinator Name</th>
                                       <th class="text-center piinvoicedate sorting">Problem Details</th>
                                       <th class="text-center status sorting">Solved On</th>
                                       <th class="text-center platform sorting">Ageing</th>
                                       <th class="text-center engineversion sorting">Status</th>
                                       <th class="text-center operations sorting">Solved By</th>
                                       <th class="text-center viewp sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php

                                       $test = " SELECT 
        prj_dpr.*, 
        prj_dpr.id as xid, 
        prj_dpr_problem.*, 
        prj_dpr_prblm_dtls.*, 
        prj_dpr_problem.id as prblmid, 
        prj_dpr_problem.status as sstatus,
        GROUP_CONCAT(mstr_emp.fullname ORDER BY mstr_emp.fullname ASC SEPARATOR ', ') AS coordinator_names
    FROM 
        prj_dpr 
    LEFT JOIN 
        prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id
    LEFT JOIN 
        prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id
    LEFT JOIN 
        prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id
    LEFT JOIN 
        mstr_emp ON prj_dpr_cocodinator.co_ordinator_id = mstr_emp.id
    WHERE 
        ($owner_ida AND $dpr_datedata) 
        AND prj_dpr.prjproblems != ''
        AND (prj_dpr_problem.status = '1' OR prj_dpr_problem.status = '3')
    GROUP BY 
        prj_dpr.dpr_date, prj_dpr.created_on
    ORDER BY 
        prj_dpr.dpr_date DESC";
                                       $result = mysqli_query($con,$test); // Modified later
                                       $i=1; 
                                       while($fetchp=mysqli_fetch_object($result))
                                       {
                                       ?>
                                    <tr style="background-color:#f5f0f4;">
                                       <td class="sn"><?php echo $i;?></td>
                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>
                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>
                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>
                                       <td class="piinvoicedate"><?php
                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                          echo $fetch_dpr_by->fullname;
                                          ?> </td>
                                          <td class="piincovoicedateco"><?php echo $conm=$fetchp->coordinator_names;?></td>
                                          <td class="prblmdtls"><?php echo $prblmdtls=$fetchp->prjproblems;?></td>
                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>
                                        <td class="platform"><?php if($solved_on!=''){
                                          $startDate = new DateTime($created_on);
                                          $endDate = new DateTime($solved_on);
                                          $interval = $startDate->diff($endDate);
                                          echo $duration = $interval->days.' days';
                                          }else{ 
                                              $startDate1 = new DateTime($created_on);
                                              $endDate1 = new DateTime(); // Use current date as the end date
                                              $interval1 = $startDate1->diff($endDate1);
                                              echo $duration1 = $interval1->days.' days';
                                          // echo"Pending to solve";
                                          } ?>
                                       </td>
                                        <td class="engineversion"><?php
                                          if($fetchp->sstatus =='0'){
                                           echo "<b style='color:orange;'>Pending To Solve</b>";
                                          } else if($fetchp->sstatus =='1'){
                                           echo "<b style='color:green;'>Solved</b>";
                                          }
                                          else if($fetchp->sstatus =='2' ){
                                           echo "<b style='color:red;'>Pending Review For User</b>";
                                          }else if($fetchp->sstatus =='3' ){

                                            echo "<b style='color:#19c2d3;'>Closed</b>";

                                          }else if($fetchp->sstatus =='5' ){
                                           echo "<b style='color:skyblue;'>Review By User</b>";
                                          }
                                          ?></td>
                                       <td class="text-center operations">
                                          <?php
                                             if($fetchp->solved_by ==''){
                                              echo "<b style='color:orange;'>Not Solved Yet</b>";
                                             } else{
                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");
                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";
                                             }
                                             ?>
                                       </td>
                                       <td class="text-center viewp">
                                          <a href="view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                          <!-- <a href="rate_rqst.php?id=<?php echo $fetchp->xid; ?>&unique_id=<?php echo $fetchp->unq;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                          <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->  
                                       </td>
                                    </tr>
                                    <?php $i++;
                                       } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!------------------- Approval Assignment End ------------------->
                     <!------------------- Pending Assignment Table ------------------->
                     <div class="tab-pane fade" id="tab-info-2">
                        <div class="tab-content" id="filterdata2">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="data_Tbl1">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sn sorting">Sl.no</th>
                                       <th class="invoicenum sorting">Created Date</th>
                                       <th class="text-center rwqno sorting">DPR Number</th>
                                       <th class="text-center pi sorting">DPR Date</th>
                                       <th class="text-center piinvoicedate sorting">Raised By</th>
                                       <th class="text-center piinvoicedateco sorting">Co-Ordinator Name</th>
                                       <th class="text-center piinvoicedate sorting">Problem Details</th>
                                       <th class="text-center status sorting">Solved On</th>
                                       <th class="text-center platform sorting">Ageing</th>
                                       <th class="text-center engineversion sorting">Status</th>
                                       <th class="text-center operations sorting">Solved By</th>
                                       <th class="text-center viewp sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $test = "SELECT 
        prj_dpr.*, 
        prj_dpr.id as xid, 
        prj_dpr_problem.*, 
        prj_dpr_prblm_dtls.*, 
        prj_dpr_problem.id as prblmid, 
        prj_dpr_problem.status as sstatus,
        GROUP_CONCAT(mstr_emp.fullname ORDER BY mstr_emp.fullname ASC SEPARATOR ', ') AS coordinator_names
    FROM 
        prj_dpr 
    LEFT JOIN 
        prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id
    LEFT JOIN 
        prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id
    LEFT JOIN 
        prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id
    LEFT JOIN 
        mstr_emp ON prj_dpr_cocodinator.co_ordinator_id = mstr_emp.id
    WHERE 
        ($owner_ida AND $dpr_datedata) 
        AND prj_dpr.prjproblems != '' 
        AND prj_dpr_problem.status = '0'
    GROUP BY 
        prj_dpr.dpr_date, prj_dpr.created_on
    ORDER BY 
        prj_dpr.dpr_date DESC";
                                       $result = mysqli_query($con,$test); // Modified later
                                       $i=1; 
                                       while($fetchp=mysqli_fetch_object($result))
                                       {
                                        ?>
                                    <tr style="background-color:#f5f0f4;">
                                       <td class="sn"><?php echo $i;?></td>
                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>
                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>
                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>
                                       <td class="piinvoicedate"><?php
                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                          echo $fetch_dpr_by->fullname;
                                          ?> </td>
                                          <td class="piincovoicedateco"><?php echo $conm=$fetchp->coordinator_names;?></td>
                                       <td class="prblmdtls"><?php echo $prblmdtls=$fetchp->prjproblems;?></td>
                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>
                                       <td class="platform"><?php if($solved_on!=''){
                                          $startDate = new DateTime($created_on);
                                          $endDate = new DateTime($solved_on);
                                          $interval = $startDate->diff($endDate);
                                          echo $duration = $interval->days.' days';
                                          }else{ 
                                              $startDate1 = new DateTime($created_on);
                                              $endDate1 = new DateTime(); // Use current date as the end date
                                              $interval1 = $startDate1->diff($endDate1);
                                              echo $duration1 = $interval1->days.' days';
                                          // echo"Pending to solve";
                                          } ?>
                                       </td>
                                       <td class="engineversion"><?php
                                          if($fetchp->sstatus =='0'){
                                           echo "<b style='color:orange;'>Pending To Solve</b>";
                                          } else if($fetchp->sstatus =='1'){
                                           echo "<b style='color:green;'>Solved</b>";
                                          }
                                          else if($fetchp->sstatus =='2' ){
                                           echo "<b style='color:red;'>Pending Review For User</b>";
                                          }else if($fetchp->sstatus =='3' ){

                                            echo "<b style='color:#19c2d3;'>Closed</b>";

                                          }else if($fetchp->sstatus =='5' ){
                                           echo "<b style='color:skyblue;'>Review By User</b>";
                                          }
                                          ?></td>
                                       <td class="text-center operations">
                                         <?php
                                             if($fetchp->solved_by ==''){
                                              echo "<b style='color:orange;'>Not Solved Yet</b>";
                                             } else{
                                             
                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");
                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";
                                             }
                                             ?>
                                       </td>
                                       <td class="text-center viewp">
                                          <a href="view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                          <!-- <a href="rate_rqst.php?id=<?php echo $fetchp->xid; ?>&unique_id=<?php echo $fetchp->unq;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                          <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->  
                                       </td>
                                    </tr>
                                    <?php $i++;  } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!------------------- Pending Assignment End ------------------->
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<?php } ?>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
<script>

  // Initialize Select2 for the dropdowns

  $(document).ready(function() {

    $('.select2').select2();

  });

</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
