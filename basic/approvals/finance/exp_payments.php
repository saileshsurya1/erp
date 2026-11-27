<?php 

//include("../config.php");

require_once('../../auth.php');

require_once('../../config.php');

include('../conditionsformatrix.php');

include('../functions.php');

//session_start();

?>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Data tables-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>



<!-- Custom CSS -->

<link href="../../css/startmin.css" rel="stylesheet">



<script>

  $(document).ready(function() {

    $('#pays').DataTable({

      pagingType: "full_numbers",

      // stateSave: true

    }); 

  });

</script>



<div class="table-responsive">

  <table class="table table-striped table-bordered" id="pays">

    <thead>

			<tr class="bg-org"> 

        <th>Sl. No.</th>

				<th>Request No.</th>

				<th>Request By</th>

				<th>Request for</th>

				<th>Total Amount</th>
                <th>Project</th>
                <th>Department</th>

				<th>Purpose</th>

				<th>Status</th>

                <th>Status Details</th>

				<th>Operations</th> 

			</tr>

		</thead> 

    <tbody>

<?php		$amtvr=0;

			if(isset($_POST['stat']) && isset($_POST['atrg'])) 

			{

				$stat = mysqli_real_escape_string($con, $_POST['stat']);

				$atrg = mysqli_real_escape_string($con, $_POST['atrg']);

				if ($stat == "pending")

				{

					$paystat = "(x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6')";

				}

				else 

				{

					$paystat = "(x.`is_approve_show`='4' OR x.`is_approve_show`='5')";

				}



				if ($atrg == 0) {

					$paystat .= '';

				}

				else 

				{

					$amntrngqr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `id`='$atrg'");

				  $amnt = mysqli_fetch_object($amntrngqr);

					$pyrq_minamt = $amnt->pyrq_minamt;

					$pyrq_maxamt = $amnt->pyrq_maxamt;

					if ($pyrq_maxamt == '')

					{

						$paystat .= ' AND x.`total_amount` > '.$pyrq_minamt;

					}

					else

					{

						$paystat .= ' AND (x.`total_amount` BETWEEN '.$pyrq_minamt.' AND '.$pyrq_maxamt.')';

					}

				}				

				$sql = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE $paystat AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='$_SESSION[ERP_SESS_ID]' ORDER BY x.`id` DESC";

				

				$res = mysqli_query($con, $sql);

				if (mysqli_num_rows($res) > 0) {

					$i = 1;

					while ($row = mysqli_fetch_object($res)) {  ?>

			<tr class="bg-org">

				<td style="vertical-align: middle;"><?php echo $i; ?></td>

				<td style="vertical-align: middle;">

					<?php echo $row->req_no; ?>

				</td>

				<?php   

						$req_byid = $row->req_by;

						$empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$req_byid'");

						$empnm = mysqli_fetch_object($empqr);

						$req_bynm=$empnm->fullname;  ?>

				<td style="vertical-align: middle;">

					<?php echo $req_bynm; ?>

				</td>

				<?php   $req_forid = $row->req_for;

						$empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$req_forid'");

						$empnm = mysqli_fetch_object($empqr);

						$req_fornm=$empnm->fullname;  ?>

			

				<td style="vertical-align: middle;"><?php echo $req_fornm; ?></td>

				<td style="vertical-align: middle;">&#x20B9; <?php echo $row->total_amount; ?></td>
				
				<td style="vertical-align: middle;">
					<?php 
	 				$sqlprojnm=mysqli_query($con,"SELECT pname,id from `prj_project` where id=$row->project_id");
	 				$prjnm = mysqli_fetch_object($sqlprojnm);
					echo $prjnm->pname; 
					?>

				</td>
				<td style="vertical-align: middle;">
				<?php 
					if ($row->dept_id!="0") {
					$sqldept=mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$row->dept_id'");
					$deptnm = mysqli_fetch_object($sqldept);
					echo $department = $deptnm->dept_name; 
					}else{
					$deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$row->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$row->req_for')");
					$fetchdept = mysqli_fetch_object($deptquery);
					$dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
					$fetchdptnm = mysqli_fetch_object($dptnmquery);
					echo $department = $fetchdptnm->dept_name;
					}
				?>
				</td>
				<td style="vertical-align: middle;"><?php echo $row->purpose; ?></td>

				<td style="font-weight: bolder; vertical-align: middle;">

					<?php 

						$stat = $row->is_approve_show;

						if ($stat == 1) {

							echo "<span style='color: #0f6d69;'>Request Raised</span>";

						}

						else if ($stat == 2) {

              echo "<span style='color: #305837bf;'>Awaiting Approval</span>";

            }

            else if ($stat == 3) {

              echo "<span style='color: #10e034f7;'>Approved</span>";

            }

            else if ($stat == 4) {

              echo "<span style='color: #9da706;'>Hold</span>";

            }

            else if ($stat == 5) {

              echo "<span style='color: #af750b;'>Object</span>";

            }

            else if($stat == 6){

              echo "<span style='color: #ff0000f7;'>Reject</span>";

            }   ?>

				</td>

        <td>

          <?php

            $expenditure = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `exp_pyrq_aprvl_rcrd` x,`mstr_emp` y WHERE exp_pyrq_id='$row->id'  and x.`aprvr_id`=y.`id` ORDER BY x.`id` DESC LIMIT 1");

            $apprvrcd=mysqli_fetch_object($expenditure);



          if ($stat == 1 || $stat == 2) {

            $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(x.fullname) AS frstemp ,y.* from `mstr_emp` x ,`exp_pyrq_payaprv_emp` y where x.id IN(y.pyrq_empnm) AND `pyrq_amtid`='$row->amt_range_id' AND `pyrq_stage`='$row->nxt_aprvl_stage'");

            $apprvdata=mysqli_fetch_object($apprvchk);

            echo "<span style='color: #0f6d69;'>Pending With ".$apprvdata->frstemp."</span>";



          }if($stat == 3){

            echo "<span style='color: #0f6d69;'>Approved by ".$apprvrcd->fullname."</span>";

          }if($stat == 4){

            echo "<span style='color: #0f6d69;'>Hold by ".$apprvrcd->fullname."</span>";

          }if($stat == 5){  

            echo "<span style='color: #0f6d69;'>Object by ".$apprvrcd->fullname."</span>";

          }if($stat == 6){

            echo "<span style='color: #0f6d69;'>Reject by ".$apprvrcd->fullname."</span>";

          }

          ?>

        </td>

				<td style="vertical-align: middle;">

					<a href="../expense/panel/viewpayreq.php?id=<?php echo $row->id; ?>&reqid=<?php echo 1; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Review</b></a>

				</td>

			</tr>

		<?php $i++; } } else { ?>

			<tr align='center'>

				<td colspan="14">No Records Found</td>

			</tr>

		<?php } } ?>

		</tbody>

	</table>

</div>