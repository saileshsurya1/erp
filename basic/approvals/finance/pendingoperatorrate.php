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
if($sesid=='89' || $sesid=='1')
{?>

	<div class="table-responsive" style="border:1px solid #CCC; padding:10px;">
		<div class="panel-heading">
			<ul class="nav nav-tabs" style="font-weight: bold">
				<li class="active">
					<a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo pendingOptrRate($con,$sesid);?>)</a>
				</li>
			</ul>
    </div>

		<table class="table table-striped table-condensed table-bordered datatbl">
      <thead>
        <tr class="bg-primary">
          <th>#</th>
          <th>Project Name</th>
          <th>Sub Project Name</th>
          <th>Operator</th>
          <th>Rate</th>
          <th>CMC Rate</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
        <?php
        if($sesid==1){
          /*$sqlquery1 =  "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='1' AND holdstatus='0' AND status='1' 
                        GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id";*/

          /*$sqlquery1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='1' AND holdstatus='0' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)"; */ 
          $sqlquery1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='1' AND holdstatus='0' AND status='1' AND optr_ratefor = 'all_optr'";
        }
        else{
         /* $sqlquery1 =  "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='0' AND holdstatus='0' AND status='1' 
                        GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id";*/

          //$sqlquery1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus= 0 AND holdstatus='0' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)"; 
          $sqlquery1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus= 0 AND holdstatus='0' AND status='1' AND optr_ratefor = 'all_optr'"; 
        }

        $getdatas1 = mysqli_query($con, $sqlquery1);
        $totrows1 = mysqli_num_rows($getdatas1);
        if($totrows1 > 0)
        {
          $j=1;
          while($fetchedata1 = mysqli_fetch_object($getdatas1))
          {
            $rowid1 = $fetchedata1->id;
            $uniqueid = $fetchedata1->uniqueid;
            $prjid = $fetchedata1->projectid;
            $subprjid = $fetchedata1->subprojectid;
            $operatorid = $fetchedata1->operatorid;

            $aprvstatus = $fetchedata1->aprvstatus;
            $holdstatus = $fetchedata1->holdstatus;
            $updatestatus = $fetchedata1->updatestatus;
            $ratetype = $fetchedata1->optr_ratefor;
            $optrrate = $fetchedata1->optrrate;
            $enteredby = $fetchedata1->approvedby;
            $status_sts = $fetchedata1->status;
          ?>
            <tr>
              <td><?php echo $j;?></td>
              <td>
                <?php 
                $ProjectName = $objOptrPayment->getProjectName($prjid);
                echo $ProjectName;
                ?>
              </td>
              <td>
                <?php 
                $SubProjectName = $objOptrPayment->getSubProjectName($subprjid,$prjid);
                echo $SubProjectName;
                ?>
              </td>
              <td>
                <?php
                $optr_type = $fetchedata1->optr_ratefor;
                if($optr_type=='sngl_optr'){
                  $optrname = $objOptrPayment->fetchOperatorNameById($operatorid);
                  echo "<span class='text-primary'> $optrname </span>";
                }
                else{
                  echo "<span class='text-danger'> Assigned Project wise </span>";
                }?>
              </td>
              <td><?php echo $optrrate;?></td>
              <td></td>
              <td>
                <?php
                if($aprvstatus==0 && $holdstatus==0 && ($updatestatus==0 || $updatestatus==1)){
                  echo "<span style='color:#00a6ff; font-weight:bold'> Raised </span>";
                }
                if($aprvstatus==1 && $holdstatus==0){
                  echo "<span style='color:#1333e8; font-weight:bold'> Passed </span>";
                }
                if($aprvstatus==0 && $holdstatus==1){
                  echo "<span style='color:#FF0000; font-weight:bold'> Recheck </span>";
                }?>
              </td>
              <td>
                <?php
                # For Record Viewing Purpose
                if($ratetype=='all_optr'){
                  $Key = base64_encode("all_optr");

                  # For Record Updating Purpose
                  if($enteredby==$sesid && $aprvstatus==0 && ($holdstatus==0 || $holdstatus==1))
                  {?>
                    <button class="btn btn-xs btn-warning" data-toggle="modal" onclick="openModal('<?php echo $uniqueid;?>', '<?php echo $prjid.'#'.$ProjectName;?>', '<?php echo $subprjid.'#'.$SubProjectName;?>', '<?php echo $operatorid;?>', '<?php echo $ratetype;?>', '<?php echo $optrrate;?>')"> Edit </button>
                  <?php 
                  }?>
                
                  <a href="../finance/view_optr_ratedetails.php?rid=<?=$uniqueid;?>&pid=<?=$prjid;?>&spid=<?=$subprjid;?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>
                <?php
                }

                if($ratetype=='sngl_optr'){
                  $Key = base64_encode("sngl_optr");

                  # For Record Updating Purpose
                  if($enteredby==$sesid && $aprvstatus==0 && ($holdstatus==0 || $holdstatus==1))
                  {?>
                    <button class="btn btn-xs btn-warning" data-toggle="modal" onclick="openModal('<?php echo $rowid1;?>', '<?php echo $prjid.'#'.$ProjectName;?>', '<?php echo $subprjid.'#'.$SubProjectName;?>', '<?php echo $operatorid;?>', '<?php echo $ratetype;?>', '<?php echo $optrrate;?>')"> Edit </button>
                  <?php 
                  }?>

                  <a href="../finance/view_optr_ratedetails.php?rid=<?=$rowid1;?>&opid=<?php echo base64_encode($operatorid);?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>
                <?php 
                }?>
              </td>
            </tr>
            <?php
            $j++;
          }
        }?>
      </tbody>
    </table>
	</div>
<?php
}?>

