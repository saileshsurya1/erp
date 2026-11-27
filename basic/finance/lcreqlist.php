<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcrequestview.php  <self page name>
# About Page: This page is used for lc add page.
        
# Creation By: Saheb sir <who created the page>
# Creation Date: 2021-08-02 <page creation date>

# Modification By: Sambit Kumar Pati <who recently modified this page>
# Modification Date: 2021-08-31 <page modification date>

# Linked Page(s): lcreqentry.php,lcreqlist.php <pages name that link with this page>
# Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls,prj_po_order <tables name that link with this page>

-->

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC request : Suryam Group</title>
<!-- Bootstrap Core CSS -->
  <link href="../css/bootstrap.min.css" rel="stylesheet">
<!-- MetisMenu CSS -->
  <link href="../css/metisMenu.min.css" rel="stylesheet">
<!-- Timeline CSS -->
  <link href="../css/timeline.css" rel="stylesheet">
<!-- Morris Charts CSS -->
  <link href="../css/morris.css" rel="stylesheet">
<!-- Custom Fonts -->
  <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
<![endif]-->
<!-- jQuery -->
  <script src="../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
  <script src="../js/bootstrap.min.js"></script>
  <link rel="shortcut icon" href="../images/favicon.png" />
<!-- Data tables-->
  <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
  <link href="../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>
$(document).ready(function(){
  startclock ();
})
</script>
<script>
	$(document).ready(function(){
	  //Pagination numbers
	  $('#dlrtbl').DataTable({
		"pagingType": "simple_numbers"
	  });
	});
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#dolrtbl').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#dollartbl,#myhold,#myreq,#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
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
                        <h4 class="page-header">LC Request List</h4>
                        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
                <button onClick='javascript:location.href="lcreqentry.php"' class="btn btn-primary btn-xs" style="font-weight: bold;">LC Request Entry</button>
            </div>
		<div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
                            <div class="panel-heading clearfix">
                                <div style="margin-left:20px;">
                                    <ul class="nav nav-tabs" style="font-weight: bold">
                                        <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                                                  <?php
                                                    $result = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id`  ORDER BY x.`id` DESC");
                                                    $total_results = mysqli_num_rows($result); ?>
                                                    All (<?php echo "$total_results"?>)</a>
                                        </li>
                                        <li><a href="#tab-primary-99" data-toggle="tab">
                                                  <?php
                                                    $result = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`created_by`='$sessionid'  ORDER BY x.`id` DESC");
                                                    $total_results = mysqli_num_rows($result); ?>
                                                    My Request (<?php echo "$total_results"; ?>)</a>
                                        </li>
                                        <li><a href="#tab-primary-2" data-toggle="tab">
<?php
$myaprv=" AND d.`aprvr_stg`='' AND x.`aprv_status`= '' ";
$adtn='';
$myhold="AND d.`aprvr_stg`='' AND x.`aprv_status`= ''";
$commhdid = array("327","18","328","338");  // Commercial Dept Approval IDs  // Ashutosh=327 Sambit = 328  sisir sir = 18
$finempid = array("281","74","395");   // Financial Dept Approval IDs  //     Bikash Sir=281   Sushant sir=74
$finhdid = array("13","8","216","89");    // Financial Dept Approval IDs
/*  lalit sir =216  Aurobinda sir=13  Jems sir=8     43=samarendra sangram sir   */

if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {
  $adtn=" AND x.`aprv_status`= '0' ";
  $myaprv=" AND (d.`aprvr_stg`='1' or d.`aprvr_stg`='2' or d.`aprvr_stg`='3') AND ( x.`aprv_status`= '1' or x.`aprv_status`= '2' or x.`aprv_status`= '3' ) ";
  $mysessionid=$sessionid;
  $myhold="AND d.`aprvr_stg`='0' AND x.`aprv_status`= '0'";
}
else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
  $adtn=" AND x.`aprv_status`= '1' ";
  $myaprv=" AND (d.`aprvr_stg`='2' or d.`aprvr_stg`='3') AND (x.`aprv_status`= '2' or x.`aprv_status`= '3' ) ";
  $mysessionid=$sessionid;
  $myhold="AND d.`aprvr_stg`='1' AND x.`aprv_status`= '1'";
}
else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
  $adtn=" AND x.`aprv_status`= '2' ";
  $myaprv=" AND d.`aprvr_stg`='3' AND x.`aprv_status`= '3' ";
  $mysessionid=$sessionid;
  $myhold="AND d.`aprvr_stg`='2' AND x.`aprv_status`= '2'";
}
                $result = mysqli_query($con,"SELECT x.* , y.`organisation` , z.`supplier_name` , a.`pname` , c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` AND x.`hold_status`='0' ".$adtn." ORDER BY x.`id` DESC");
                      if($adtn!=''){
                        $total_results = mysqli_num_rows($result);
                      }else{
                        $total_results = 0;
                      } ?>
                      My Pendings (<?php echo $total_results; ?>)</a></li>  <!-- and d.`aprvr_stg`='1' -->
                      <li><a href="#tab-primary-3" data-toggle="tab">
                      <?php
                      $result = mysqli_query($con," SELECT x.* , y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` from fin_lcr x ,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c , fin_lcr_req_aprv d where x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` AND x.`pr_id`=a.`id` AND x.`enter_by`=c.`id` and x.`hold_status`='0' and d.`holdonstatus`='0' and d.`lc_rq_id` = x.`id` and d.`aprvr_id`='$sessionid' ".$myaprv." ORDER BY x.`id` DESC ");
                        $total_results = mysqli_num_rows($result); ?>
                      My Approved (<?php echo $total_results; ?>)</a></li>
                      <li><a href="#tab-primary-4" data-toggle="tab">
                      <?php
                      $result = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` from fin_lcr x ,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c , fin_lcr_req_aprv d where x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` AND x.`pr_id`=a.`id` AND x.`enter_by`=c.`id` and x.`hold_status`='1' and d.`holdonstatus`='1' and d.`lc_rq_id` = x.`id` and d.`aprvr_id`='$sessionid' ".$myhold." ORDER BY x.`id` DESC");
                      if($adtn!=''){
                        $total_results = mysqli_num_rows($result);//
                      }else{
                        $total_results = 0;
                      } ?>
                      My Holds (<?php echo $total_results; ?>)</a></li>
                      <li><a href="#tab-primary-5" data-toggle="tab">
                        <?php
                        $result = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`created_by`='$sessionid' and x.`recheck_status`='1'  ORDER BY x.`id` DESC");
                        $total_results = mysqli_num_rows($result); ?>
                        My Recheck (<?php echo "$total_results"; ?>)</a>
                      </li>
                                  </ul>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="tab-content">
                                    <div class="tab-pane fade in active" id="tab-primary-1">
            <div class="table-responsive">
              <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th>Sl. No.</th>
                          <th>LCR No.</th>
                          <th>Date</th>
                          <th>Organisation</th>
                          <th>Project</th>
                          <th>Supplier</th>
                          <th>Amount</th>
                          <th>Credit Days</th>
                          <th>Status</th>
                          <th>Operation</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php
        $result = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` ORDER BY x.`id` DESC");
        $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>
              <td><?php  echo $fetch->lcrdt; ?></td>
              <td><?php  echo $fetch->organisation; ?></td>
              <td><?php  echo $fetch->pname; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td>
                <?php 
                if($fetch->hold_status=='1'){
                  echo "<span style='color:red'><b>On Hold</b></span>";
                }else{
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Passed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Approved</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Generated</b></span>"; }
                  if($fetch->aprv_status=='4'){ echo "<span style='color:green'><b>Cancel</b></span>"; }
                } ?>
              </td>
              <td>
                <a href="lcrequestview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr>
    <?php
    $st++;
  }
// Error Message For Record Not Found.
?>
      </tbody>
  </table>
</div>
</div>



<!-- new update start -->
<div class="tab-pane fade" id="tab-primary-99">
<div class="table-responsive">
              <table id="myreq" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr>
                          <th>Sl. No.</th>
                          <th>LCR No.</th>
                          <th>Date</th>
                          <th>Organisation</th>
                          <th>Project</th>
                          <th>Supplier</th>
                          <th>Amount</th>
                          <th>Credit Days</th>
                          <th>Status</th>
                          <th>Operation</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php 
  $result = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`created_by`='$sessionid'  ORDER BY x.`id` DESC");
  
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { 
          $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>
              <td><?php  echo $fetch->lcrdt; ?></td>
              <td><?php  echo $fetch->organisation; ?></td>
              <td><?php  echo $fetch->pname; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td>
                <?php 
                if($fetch->hold_status=='1'){
                  echo "<span style='color:red'><b>On Hold</b></span>";
                }else{
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Passed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Approved</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Generated</b></span>"; }
                  if($fetch->aprv_status=='4'){ echo "<span style='color:green'><b>Cancel</b></span>"; }
                } ?>
              </td>
              <td>
                <?php 
                if($fetch->hold_status=='0' && $fetch->aprv_status=='0' ){ ?>
                  <a href="lcreqentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                <?php
                } ?>                
                <a href="lcrequestview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr>  
    <?php $st++; 
        }  ?>
      </tbody>
  </table>
</div>
</div>
<!-- new update end -->
<div class="tab-pane fade" id="tab-primary-2">
<div class="table-responsive">
              <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr> 
                          <th>Sl. No.</th>
                          <th>LCR No.</th>
                          <th>Date</th>
                          <th>Organisation</th>
                          <th>Project</th>
                          <th>Supplier</th>
                          <th>Amount</th>
                          <th>Credit Days</th>
                          <th>Status</th>
                          <th>Operation</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php 
  $result = mysqli_query($con,"SELECT x.* , y.`organisation` , z.`supplier_name` , a.`pname` , c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` AND x.`hold_status`='0' ".$adtn." ORDER BY x.`id` DESC");

  if($adtn!=''){
    $total_results = mysqli_num_rows($result);
  }else{
    $total_results = 0;
  }

  if($total_results>0){
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { 
          $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>
              <td><?php  echo $fetch->lcrdt; ?></td>
              <td><?php  echo $fetch->organisation; ?></td>
              <td><?php  echo $fetch->pname; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td>
                <?php 
                if($fetch->hold_status=='1'){
                  echo "<span style='color:red'><b>On Hold</b></span>";
                }else{
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Passed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Approved</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Generated</b></span>"; }
                  if($fetch->aprv_status=='4'){ echo "<span style='color:green'><b>Cancel</b></span>"; }
                } ?>
              </td>
              <td>
                <a href="lcrequestview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr>  
    <?php $st++; 
        } } ?>
      </tbody>
  </table>
</div>
</div>      

<div class="tab-pane fade" id="tab-primary-3">
  <div class="table-responsive">
      <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr> 
                          <th>Sl. No.</th>
                          <th>LCR No.</th>
                          <th>Date</th>
                          <th>Organisation</th>
                          <th>Project</th>
                          <th>Supplier</th>
                          <th>Amount</th>
                          <th>Credit Days</th>
                          <th>Status</th>
                          <th>Operation</th>
                      </tr>  
                  </thead>
                  <tbody>
                    
<?php  $result = mysqli_query($con,"SELECT x.* , y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` from fin_lcr x ,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c , fin_lcr_req_aprv d where x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` AND x.`pr_id`=a.`id` AND x.`enter_by`=c.`id` and x.`hold_status`='0' and d.`holdonstatus`='0' and d.`lc_rq_id` = x.`id` and d.`aprvr_id`='$sessionid' ".$myaprv." ORDER BY x.`id` DESC");
  $total_results = mysqli_num_rows($result); 

        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>
              <td><?php  echo $fetch->lcrdt; ?></td>
              <td><?php  echo $fetch->organisation; ?></td>
              <td><?php  echo $fetch->pname; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td>
                <?php 
                if($fetch->hold_status=='1'){
                  echo "<span style='color:red'><b>On Hold</b></span>";
                }else{
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Passed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Approved</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Generated</b></span>"; }
                  if($fetch->aprv_status=='4'){ echo "<span style='color:green'><b>Cancel</b></span>"; }
                } ?>
              </td>
              <td>
                <a href="lcrequestview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr>
    <?php 
          $st++;
        }
// Error Message For Record Not Found.
?>
      </tbody>
  </table>
</div>
</div>





<div class="tab-pane fade" id="tab-primary-4">
  <div class="table-responsive">
      <table id="myhold" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr> 
                         <th>Sl. No.</th>
                          <th>LCR No.</th>
                          <th>Date</th>
                          <th>Organisation</th>
                          <th>Project</th>
                          <th>Supplier</th>
                          <th>Amount</th>
                          <th>Credit Days</th>
                          <th>Status</th>
                          <th>Operation</th>
                      </tr>  
                  </thead>
                  <tbody>
                    
<?php  $result = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` from fin_lcr x ,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c , fin_lcr_req_aprv d where x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` AND x.`pr_id`=a.`id` AND x.`enter_by`=c.`id` and x.`hold_status`='1' and d.`holdonstatus`='1' and d.`lc_rq_id` = x.`id` and d.`aprvr_id`='$sessionid' ".$myhold." ORDER BY x.`id` DESC");
  $total_results = mysqli_num_rows($result); 

        if($adtn!=''){
          $total_results = mysqli_num_rows($result);
        }else{
          $total_results = 0;
        }
        $st=1;
        if($total_results>0){
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>
              <td><?php  echo $fetch->lcrdt; ?></td>
              <td><?php  echo $fetch->organisation; ?></td>
              <td><?php  echo $fetch->pname; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td>
                <?php 
                if($fetch->hold_status=='1'){
                  echo "<span style='color:red'><b>On Hold</b></span>";
                }else{
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Passed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Approved</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Generated</b></span>"; }
                  if($fetch->aprv_status=='4'){ echo "<span style='color:green'><b>Cancel</b></span>"; }
                } ?>
              </td>
              <td>
                <a href="lcrequestview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr>              
    <?php $st++;
        } }
// Error Message For Record Not Found.
?>
      </tbody>
  </table>
</div>
</div>


<!-- new update start -->
<div class="tab-pane fade" id="tab-primary-5">
<div class="table-responsive">
              <table id="myreq" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr>
                          <th>Sl. No.</th>
                          <th>LCR No.</th>
                          <th>Date</th>
                          <th>Organisation</th>
                          <th>Project</th>
                          <th>Supplier</th>
                          <th>Amount</th>
                          <th>Credit Days</th>
                          <th>Status</th>
                          <th>Operation</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php 
  $result = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`created_by`='$sessionid' and x.`recheck_status`='1'  ORDER BY x.`id` DESC");
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { 
          $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>
              <td><?php  echo $fetch->lcrdt; ?></td>
              <td><?php  echo $fetch->organisation; ?></td>
              <td><?php  echo $fetch->pname; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td><?php  echo $fetch->lcrno; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td>
                <?php 
                if($fetch->hold_status=='1'){
                  echo "<span style='color:red'><b>On Hold</b></span>";
                }else{
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Passed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Approved</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Generated</b></span>"; }
                  if($fetch->aprv_status=='4'){ echo "<span style='color:green'><b>Cancel</b></span>"; }
                } ?>
              </td>
              <td>
                <?php 
                if($fetch->hold_status=='0' && $fetch->aprv_status=='0' ){ ?>
                  <a href="lcreqentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                <?php
                } ?>                
                <a href="lcrequestview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr>  
    <?php 
          $st++; 
        }  ?>
      </tbody>
  </table>
</div>
</div>





                                </div>
                            </div>
                        </div>
          <!-- uy -->
					<!-- /.table-responsive -->
					      </div>
							<!-- panel body ends-->
                     </div>
                </div>
            </div>
<!-- /row ends here -->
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