<?php 
require_once('../../auth.php'); 
require_once('../../config.php'); 
require_once('function.php');
require_once('../../workflownotif.php'); 

$reqNo = $_GET['reqNo'];

$sql1="SELECT prj_str_dispatch_req_svp.*,mstr_emp.fullname, A.inventory_name as FromStore, B.inventory_name as ToStore,prj_organisation.organisation,
prj_project.pname,prj_subproject.spname 
FROM prj_str_dispatch_req_svp 
INNER JOIN mstr_emp ON prj_str_dispatch_req_svp.dispatchReq_by = mstr_emp.id
INNER JOIN prj_inventory A ON prj_str_dispatch_req_svp.dispatchReq_fromStr = A.id
LEFT JOIN prj_project ON prj_str_dispatch_req_svp.dispatchReq_fromPrj = prj_project.id
LEFT JOIN prj_subproject ON prj_str_dispatch_req_svp.dispatchReq_fromSubPrj = prj_subproject.id
INNER JOIN prj_inventory B ON prj_str_dispatch_req_svp.dispatchReq_toStr = B.id
LEFT JOIN prj_organisation ON prj_str_dispatch_req_svp.dispatchReq_fromOrg = prj_organisation.id
WHERE prj_str_dispatch_req_svp.dispatchReq_id = '$reqNo'";

$res1 = mysqli_query($con,$sql1);
$row1 = mysqli_fetch_assoc($res1);


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Store to Store Dispatch : Suryam Group</title>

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
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}

			th{
				text-align: center;
			}
			.glyphicon{
				line-height: 0 !important;
			}
		</style>

		<!-- Calendar -->
    <script type="text/javascript" src="../../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
		<!-- Calendar -->

		<!-- SELECTIZE CDNs -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <!-- SELECTIZE CDNs -->
				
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
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
          
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
              
      </nav>

      <div id="page-wrapper">
				<div class="row page-header">
          <div class="col-lg-9">
            <h4 class=""><?php if(isset($_GET['edit_id'])) { echo "Store to Store Request Details :"; } else { echo "Store to Store Request Details :" ;} ?></h4>
          </div>
          <div class="col-lg-3" style="text-align:right;">  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></div>
        </div>
			   
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->  
          <div class="form-group col-md-6">
            <label for="email">Req No:</label>
            <input type="text" class="form-control" value="<?= $row1['dispatchReq_id'] ?>" readonly>
          </div>
          <!-- Body Starts Here -->  
          <div class="form-group col-md-6">
            <label for="email">Request By:</label>
            <input type="text" class="form-control" value="<?= $row1['fullname'] ?>" readonly>
          </div>
          <!-- Body Starts Here -->  
          <div class="form-group col-md-6">
            <label for="email">Request Date:</label>
            <input type="text" class="form-control" value="<?= $row1['dispatchReq_date'] ?>" readonly>
          </div>
          <!-- Body Starts Here -->  
          <div class="form-group col-md-6">
            <label for="email">Required By Project:</label>
            <input type="text" class="form-control" value="<?= $row1['pname'] ?>" readonly>
          </div>
          <!-- Body Starts Here -->  
          <div class="form-group col-md-6">
            <label for="email">Required By Sub Project:</label>
            <input type="text" class="form-control" value="<?= $row1['spname'] ?>" readonly>
          </div>
          <!-- Body Starts Here -->  
          <div class="form-group col-md-6">
            <label for="email">Required By Organisation:</label>
            <input type="text" class="form-control" value="<?= $row1['organisation'] ?>" readonly>
          </div>
          <!-- Body Starts Here -->  
          <div class="form-group col-md-6">
            <label for="email">Required By Store:</label>
            <input type="text" class="form-control" value="<?= $row1['FromStore'] ?>" readonly>
          </div>
          <!-- Body Starts Here -->  
          <div class="form-group col-md-6">
            <label for="email">Request To Store:</label>
            <input type="text" class="form-control" value="<?= $row1['ToStore'] ?>" readonly>
          </div>
          <!-- Body Starts Here -->  
          <div class="form-group col-md-12">
            <label for="email">Remarks:</label>
            <textarea class="form-control" readonly><?= $row1['dispatchReq_remark'] ?></textarea>
          </div>
         
        </div>

        <h3 style="margin-top:5px;"><b>Requested Material Lists</b></h3>

        <table class="table table-bordered" width="100%">
          <tr>
            <td>#</td>
            <td>Material Name</td>
            <td>Avaiable Quantity</td>
            <td>Requested Quantity</td>
            <td>Previously Dispatched Quantity</td>
            <td>Pending Quantity</td>
          </tr>

          <?php
            $sql2="SELECT prj_str_dispatch_req_mtrl_svp.*,prj_material.material_name FROM prj_str_dispatch_req_mtrl_svp
            INNER JOIN prj_material ON prj_str_dispatch_req_mtrl_svp.dispatchReqMtrl_mtrl = prj_material.id
            WHERE dispatchReqMtrl_reqNo = '$reqNo'";

            $res2 = mysqli_query($con,$sql2);
            $i = 0;
            while($row2 = mysqli_fetch_assoc($res2)){ $i++;

              $sqlSum = "SELECT SUM(`dispatchIssueMtrl_qty`) as DeliveredQty FROM `prj_str_dispatch_issue_mtrl_svp` 
              WHERE `dispatchIssueMtrl_reqMtrlTbl` = '".$row2['dispatchReqMtrl_id']."' AND dispatchIssueMtrl_stat = 1";
              $resSum = mysqli_query($con,$sqlSum);
              $rowSum = mysqli_fetch_assoc($resSum);

              $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance FROM prj_store_material_transaction_svp 
              WHERE transac_material = '".$row2['dispatchReqMtrl_mtrl']."' AND transac_organisation='".$row1['dispatchReq_org']."' AND transac_store='".$row1['dispatchReq_fromStr']."' AND transac_stat = 1";
              $childFetchQuery1 = mysqli_query($con,$childSql1);
              $childFetch1 = mysqli_fetch_assoc($childFetchQuery1);

              if(($row2['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty']) < $childFetch1['openingBalance']){
                $max = $row2['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty'];
              }
              else{
                $max = $childFetch1['openingBalance'];
              }
          ?>
          <form method="post">
            <tr>
              <td><?= $i ?></td>
              <td><textarea class="form-control" readonly><?= $row2['material_name'] ?></textarea></td>
              <td><input type="text" value="<?= $childFetch1['openingBalance'] ?>" class="form-control" readonly></td>
              <td><input type="text" value="<?= $row2['dispatchReqMtrl_qty'] ?>" class="form-control" readonly></td>
              <td><input type="text" value="<?= $rowSum['DeliveredQty'] ?>" class="form-control" readonly></td>
              <td><input type="text" value="<?= $row2['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty'] ?>" class="form-control" readonly></td>
            </tr>
          </form>
          <?php } ?>
        </table>

        <h3 style="margin-top:5px;"><b>Action Trail</b></h3>

        <table class="table table-bordered" width="100%">
          <tr>
            <td>#</td>
            <td>Action</td>
            <td>By</td>
            <td>Action Date</td>
            <td>Message / Remarks</td>
          </tr>

          <tr>
            <td>1</td>
            <td>Raised</td>
            <td><?= $row1['fullname'] ?></td>
            <td><?= $row1['created_at'] ?></td>
            <td><?= $row1['dispatchReq_remark'] ?></td>
          </tr>

          <?php
            $sql3="SELECT prj_str_dispatch_req_stat_svp.*,mstr_emp.fullname FROM prj_str_dispatch_req_stat_svp
            INNER JOIN mstr_emp ON mstr_emp.id = prj_str_dispatch_req_stat_svp.dispReqStat_by
            WHERE prj_str_dispatch_req_stat_svp.dispReqStat_reqNo = '$reqNo'";

            $res3 = mysqli_query($con,$sql3);
            $i = 1;
            while($row3 = mysqli_fetch_assoc($res3)){ $i++;
          ?>
          <form method="post">
            <tr>
              <td><?= $i ?></td>
              <td><?= ($row3['dispReqStat_stat'] == '3') ? 'Rejectet' : 'Approved' ; ?></td>
              <td><?= $row3['fullname'] ?></td>
              <td><?= $row3['created_at'] ?></td>
              <td><?= $row3['dispReqStat_msg'] ?></td>
            </tr>
          </form>
          <?php } ?>
        </table>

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
