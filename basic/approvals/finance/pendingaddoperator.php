<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>

<?php
include "../../finance/operator_payment/clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#respTable').DataTable({
			"pagingType": "simple_numbers"
    });
  });
</script>

<?php
if($sesid=='615' || $sesid=='89')
{?>

	<div class="table-responsive" style="border:1px solid #CCC; padding:10px;">
		<div class="panel-heading">
			<ul class="nav nav-tabs" style="font-weight: bold">
				<li class="active">
					<a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo pendingAddOptr($con,$sesid);?>)</a>
				</li>
			</ul>
    </div>

		<table class="table table-bordered table-condensed" id="respTable">
			<thead>
        <tr class="bg-primary">
          <th></th>
          <th>Operator</th>
          <th>Project</th>
          <th>SubProject</th>
          <th>State</th>
          <th>District</th>
          <th>Block</th>
          <th>Habitat</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead> 

			<tbody>
				<?php
        if($sesid=='615'){
          $sts = "Pend";
        }

        if($sesid=='89'){
          $sts = 1;
        }

				$arrDatas = $objOptrPayment->fetchAllDatas($sts);
        if($arrDatas !="" || $arrDatas !=null)
        {
          $i = 1;
          foreach($arrDatas as $datas)
          {
            $rowid = base64_encode($datas->id);
            $aprvstatus = $datas->approvalstatus;
            $holdstatus = $datas->holdstatus;
            $status = $datas->status;
            $optrid = base64_encode($datas->operatorid);
          ?>
            <tr>
              <td align="center"><?php echo $i;?></td>
              <td class="text-left text-primary"><?php echo $datas->operatorname;?></td>
              <td class="text-left"><?php echo $objOptrPayment->getProjectName($datas->prjid);?></td> 
              <td class="text-left"><?php echo $objOptrPayment->getSubProjectName($datas->subprjid, $datas->prjid);?></td>
              <td class="text-left"><?php echo $objOptrPayment->getStateName($datas->stateid);?></td> 
              <td class="text-center"><?php echo $objOptrPayment->getDistrictName($datas->distid, $datas->stateid);?></td>
              <td class="text-left"><?php echo $objOptrPayment->getBlockName($datas->blockid, $datas->stateid, $datas->distid);?></td>
              <td class="text-left"><?php echo $objOptrPayment->getHabitatName($datas->habitatid, $datas->stateid, $datas->distid, $datas->blockid);?></td>
                
              <td class="text-left">
                <?php
                if($aprvstatus==0 && $holdstatus==0 && $status==1){
                  echo "Pending";
                }
                 if($aprvstatus==1){
                  echo "<span class='text-primary'> 1st Stage Approved </span>";
                }
                /* if($aprvstatus==2){
                  echo "<span class='text-success'> 2nd Stage Approved </span>";
                }
                if($aprvstatus==0 && $holdstatus==1){
                  echo "<span class='text-warning'> Recheck </span>";
                }
                if($aprvstatus==0 && $holdstatus==0 && $status==0){
                  echo "<span class='text-danger'> Cancelled </span>";
                } */?>
              </td>

              <td align="left" width="10%">
                <?php
                /*$enteredid = $datas->enteredby;
                if($enteredid==$sesid && ($aprvstatus==2))
                {*/?>
                  <!-- <a class='text-danger' href="../../finance/addnewoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=rplc"> Replace </a> -->
                <?php
                /*}

                if($enteredid==$sesid && $aprvstatus==0 && $holdstatus==0 && $status==1)
                {*/?>
                 <!-- <a class='text-warning' href="../../finance/editoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=oedt"> Edit </a> -->
                <?php
                //}?>
                <a class='btn btn-xs btn-info' href="../finance/optrdetails.php?id=<?=$rowid;?>&opid=<?=$optrid;?>"> View </a>
              </td>
            </tr>
          <?php
          $i++;
          }
        }?>
			</tbody>
		</table>
	</div>
<?php
}?>

