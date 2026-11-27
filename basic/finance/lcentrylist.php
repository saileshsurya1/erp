<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!--
::Page Nomenclature::
# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcentryist.php <self page name>
# About Page: This page is used for lc listing addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcentry.php,   <pages name that link with this page>
# Database Tables: fin_lce, fin_lcr, prj_supplier, prj_organisation, fin_bank, mstr_emp <tables name that link with this page>
-->

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC entry : Suryam Group</title>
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
                        <h4 class="page-header">LC Entry List</h4>
                        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
                <button onClick='javascript:location.href="lcentry.php"' class="btn btn-primary btn-xs" style="font-weight: bold;">LC Entry</button>
            </div>
		<div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
                            <div class="panel-heading clearfix">
                                <div style="margin-left:20px;">
                                    <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                                  <?php
                                    $result = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`,  y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' AND x.`aprv_status`='0' ORDER BY x.`id` DESC");
                                    $total_results = mysqli_num_rows($result); ?>
                                    Live (<?php echo "$total_results"?>)</a>
                        </li>
                      <li><a href="#tab-primary-2" data-toggle="tab">
                                <?php
                                  $result = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`,
                                  y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1'AND x.`aprv_status`='1' ORDER BY x.`id` DESC");
                                  $total_results = mysqli_num_rows($result); ?>
                                  Completed (<?php echo $total_results; ?>)</a>
                      </li>                                        
                      <li><a href="#tab-primary-4" data-toggle="tab">
                      <?php
                      $result = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' AND x.`aprv_status`='2' ORDER BY x.`id` DESC");
                        $total_results = mysqli_num_rows($result); ?>
                      Expire (<?php echo $total_results; ?>)</a></li>
                      <li><a href="#tab-primary-5" data-toggle="tab">
                      <?php
                      $result = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`,y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' AND x.`aprv_status`='3' ORDER BY x.`id` DESC");
                      $total_results = mysqli_num_rows($result); ?>
                      Cancel (<?php echo $total_results; ?>)</a></li>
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
                          <!-- <th>REQ No.</th> -->
                          <th>LC Number</th>
                          <th>Amount</th>
                          <th>Issue Date</th>
                          <th>Last Shipment Date</th>
                          <th>Expiry Date</th>
                          <th>Credit Days</th>
                          <th>Issuing Bank</th>
                          <th>Acc No.</th>
                          <th>Client</th>
                          <th>Status</th>
                          <th>Action</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php
        $result = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' AND x.`aprv_status`='0' ORDER BY x.`id` DESC");
        $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <!--<td><?php // echo $fetch->lcrno; ?></td>-->
              <td><?php  echo $fetch->lcnum; ?></td>
              <td><?php  echo $fetch->amnt; ?></td>
              <td><?php  echo $fetch->issudt; ?></td>
              <td><?php  echo $fetch->lstshipmntdt; ?></td>
              <td><?php  echo $fetch->exprdt; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td><?php  echo $fetch->bnkname; ?></td>
              <td><?php  echo $fetch->accnum; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td>
                <?php 
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Completed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Expired</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Cancelled</b></span>"; }
                 ?>
              </td>
              <td nowrap>
                <a href="lcentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php if($fetch->created_by==$sessionid){ ?>
                  <a href="lcentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a><br><br>
                  <a href="lcentryview.php?id=<?php echo $fetch->id; ?>&amend=<?php echo 1; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Amend</b></a>
                  <a href="lcentryview.php?id=<?php echo $fetch->id; ?>&approve=<?php echo 1; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Approve</b></a>
                <?php } ?>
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
<div class="tab-pane fade" id="tab-primary-2">
<div class="table-responsive">
              <table id="myreq" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr>
                          <th>Sl. No.</th>
                          <!-- <th>REQ No.</th> -->
                          <th>LC Number</th>
                          <th>Amount</th>
                          <th>Issue Date</th>
                          <th>Last Shipment Date</th>
                          <th>Expiry Date</th>
                          <th>Credit Days</th>
                          <th>Issuing Bank</th>
                          <th>Acc No.</th>
                          <th>Client</th>
                          <th>Status</th>
                          <th>Action</th>
                          
                      </tr> 
                  </thead>
                  <tbody>
<?php 
  $result = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1'AND x.`aprv_status`='1' ORDER BY x.`id` DESC");
  
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { 
          $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <!--<td><?php // echo $fetch->lcrno; ?></td>-->
              <td><?php  echo $fetch->lcnum; ?></td>
              <td><?php  echo $fetch->amnt; ?></td>
              <td><?php  echo $fetch->issudt; ?></td>
              <td><?php  echo $fetch->lstshipmntdt; ?></td>
              <td><?php  echo $fetch->exprdt; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td><?php  echo $fetch->bnkname; ?></td>
              <td><?php  echo $fetch->accnum; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td>
                <?php 
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Completed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Expired</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Cancelled</b></span>"; }
                 ?>
              </td>
              <td nowrap>
                <a href="lcentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php if($fetch->created_by==$sessionid){ ?>
                <a href="lcentryview.php?id=<?php echo $fetch->id; ?>&amend=<?php echo 1; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Amend</b></a>  
                <?php } ?>           
              </td>
          </tr>  
    <?php $st++; 
        }  ?>
      </tbody>
  </table>
</div>
</div>
     

<div class="tab-pane fade" id="tab-primary-4">
  <div class="table-responsive">
      <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr> 
                          <th>Sl. No.</th>
                          <!-- <th>REQ No.</th> -->
                          <th>LC Number</th>
                          <th>Amount</th>
                          <th>Issue Date</th>
                          <th>Last Shipment Date</th>
                          <th>Expiry Date</th>
                          <th>Credit Days</th>
                          <th>Issuing Bank</th>
                          <th>Acc No.</th>
                          <th>Client</th>
                          <th>Status</th>
                          <th>Action</th>
                          
                      </tr>  
                  </thead>
                  <tbody>
                    
<?php  $result = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' AND x.`aprv_status`='2' ORDER BY x.`id` DESC");
  $total_results = mysqli_num_rows($result); 

        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <!--<td><?php // echo $fetch->lcrno; ?></td>-->
              <td><?php  echo $fetch->lcnum; ?></td>
              <td><?php  echo $fetch->amnt; ?></td>
              <td><?php  echo $fetch->issudt; ?></td>
              <td><?php  echo $fetch->lstshipmntdt; ?></td>
              <td><?php  echo $fetch->exprdt; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td><?php  echo $fetch->bnkname; ?></td>
              <td><?php  echo $fetch->accnum; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>

              <td>
                <?php 
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Completed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Expired</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Cancelled</b></span>"; }
                 ?>
              </td>
              <td nowrap>
                <a href="lcentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php if($fetch->created_by==$sessionid){ ?>
                <a href="lcentryview.php?id=<?php echo $fetch->id; ?>&amend=<?php echo 1; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Amend</b></a> 
                <?php } ?>              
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





<div class="tab-pane fade" id="tab-primary-5">
  <div class="table-responsive">
      <table id="myhold" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr> 
                         <th>Sl. No.</th>
                          <!-- <th>REQ No.</th> -->
                          <th>LC Number</th>
                          <th>Amount</th>
                          <th>Issue Date</th>
                          <th>Last Shipment Date</th>
                          <th>Expiry Date</th>
                          <th>Credit Days</th>
                          <th>Issuing Bank</th>
                          <th>Acc No.</th>
                          <th>Client</th>
                          <th>Status</th>
                          <th>Action</th>
                      </tr>  
                  </thead>
                  <tbody>
                    
<?php  $result = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`,y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' AND x.`aprv_status`='3' ORDER BY x.`id` DESC");
  $total_results = mysqli_num_rows($result); 

        $total_results = mysqli_num_rows($result);
        $st=1;
        if($total_results>0){
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <!--<td><?php // echo $fetch->lcrno; ?></td>-->
              <td><?php  echo $fetch->lcnum; ?></td>
              <td><?php  echo $fetch->amnt; ?></td>
              <td><?php  echo $fetch->issudt; ?></td>
              <td><?php  echo $fetch->lstshipmntdt; ?></td>
              <td><?php  echo $fetch->exprdt; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td><?php  echo $fetch->bnkname; ?></td>
              <td><?php  echo $fetch->accnum; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>

              <td>
                <?php 
                  if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                  if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Completed</b></span>"; }
                  if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Expired</b></span>"; }
                  if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Cancelled</b></span>"; }
                 ?>
              </td>
              <td>
                <a href="lcentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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