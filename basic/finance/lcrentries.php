<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
	$(document).ready(function(){
	  //Pagination numbers
	  $('#dlrtbl').DataTable({
		  "pagingType": "simple_numbers"
	  });
	});
</script>

            
<?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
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
                <a href="finance/lcentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php if($fetch->created_by==$sessionid){ ?>
                  <a href="finance/lcentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a><br><br>
                  <a href="finance/lcentryview.php?id=<?php echo $fetch->id; ?>&amend=<?php echo 1; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Amend</b></a>
                  <a href="finance/lcentryview.php?id=<?php echo $fetch->id; ?>&approve=<?php echo 1; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Approve</b></a>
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