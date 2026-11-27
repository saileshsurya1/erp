<?php 
require_once('../../config.php'); 
require_once('../../auth.php'); 

// echo "<pre>";print_r($_POST);

$inv_no = $_POST['inv_no'];
$EP_type = $_POST['EP_type'];

if ($EP_type=='PI') 
{
	$qry=mysqli_query($con,"SELECT * FROM prj_billprint WHERE inv_no='".$inv_no."' AND bill_type='".$EP_type."' ");
	$fetch = mysqli_fetch_object($qry);

	$prj_id = $fetch->project_id;
	$sp_id = $fetch->sp_id;
	$collection_exe = $fetch->collection_exe;
	$bill_id = $fetch->id;
}

if ($EP_type=='EI') 
{
	$qry=mysqli_query($con,"SELECT * FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$inv_no."' AND bill_type='".$EP_type."' ");
	$fetch = mysqli_fetch_object($qry);

	$bpr_ei = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE EI_inv_no='".$inv_no."' ");
	$fetch_bpr_ei = mysqli_fetch_object($bpr_ei);

	$prj_id = $fetch_bpr_ei->project_id;
	$sp_id = $fetch_bpr_ei->sp_id;
	$collection_exe = $fetch->collection_exe;
	$bill_id = $fetch_bpr_ei->id;
}


?>
<div class="col-lg-12">
	<form method="POST">
		<div class="col-lg-4">
			<div class="form-group">
				<label for="pname">Project Name</label>
				<?php
				if( $prj_id!='' )
				{
					$pfq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' AND id='".$prj_id."' ");
					$proj_row=mysqli_fetch_object($pfq);
					$pname=$proj_row->pname;
				}
				else
				{
				 	$pname="";
				}
				?>
				<input type="hidden" name="pid" id="pid" class="form-control" value="<?php echo $prj_id;?>">
				<input type="text" name="prj_name" id="prj_name" class="form-control" value="<?php echo $pname;?>" readonly>
				<input type="hidden" name="bill_id" id="bill_id" class="form-control" value="<?php echo $bill_id;?>">
				<input type="hidden" name="bill_type" id="bill_type" class="form-control" value="<?php echo $fetch->bill_type;?>">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="form-group">
				<label for="spid">Sub Project Name</label>
				<?php
				if( $sp_id!='' )
				{
				 	$pfq=mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `status`='1' AND id='".$sp_id."' ");
				 	$proj_row=mysqli_fetch_object($pfq);
				 	$spname=$proj_row->spname;
				}
				else
				{
				 	$spname="";
				}
				?>
				<input type="hidden" name="spid" id="spid" class="form-control" value="<?php echo $sp_id;?>">
				<input type="text" name="sp_name" id="sp_name" class="form-control" value="<?php echo $spname;?>" readonly>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="form-group">
				<label for="taskto">Responsible Person</label>
				<?php
				if($collection_exe!='')
				{
					$eq = "SELECT * FROM `mstr_emp` WHERE `id`='".$collection_exe."' order by `fullname` ASC";
					$efq=mysqli_query($con,$eq);
					$efq_row=mysqli_fetch_object($efq);
					$emp_id=$efq_row->id;
					$emp_name=$efq_row->fullname;
				}
				else
				{
					$emp_id="";
					$emp_name="";
				}
				?>
				<input type="hidden" name="rspnsble_prsn_id" id="rspnsble_prsn_id" class="form-control" value="<?php echo $emp_id;?>">
				<input type="text" name="rspnsble_prsn_name" id="rspnsble_prsn_name" class="form-control" value="<?php echo $emp_name;?>" readonly>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="form-group">
				<label for="taskto">Project Manager</label>
				<select name="prjmngrid" id="prjmngrid" class="form-control">
					<option value="">--Select Project Manager--</option>
				<?php
				$sq1 = mysqli_query($con,"SELECT * FROM coll_cmc_master WHERE bill_id='$fetch->id' AND bill_type='$fetch->bill_type'");
				$n1=mysqli_num_rows($sq1);
				if($n1>0)
				{
					$fetch_row1 = mysqli_fetch_object($sq1);
					$project_mngr = $fetch_row1->cmcmngrid;

					$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
					$efq=mysqli_query($con,$eq); 

					while ($egq = mysqli_fetch_object($efq))
					{
					?>
					<option value="<?php echo $egq->id;?>" <?php if($egq->id==$project_mngr){echo "selected";}?>><?php echo $egq->fullname;echo "( $egq->designation)";?></option>';
					<?php
					}
				}
				else
				{
					$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
					$efq=mysqli_query($con,$eq); 

					while ($egq = mysqli_fetch_object($efq))
					{ 
						echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
					}
				}
				?>
				</select>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="form-group">
				<label for="amount">Followup Date</label>
				<input type="date" name="followup_date" id="followup_date" placeholder="Date" class="form-control" autocomplete="off" required> 
			</div>
		</div>
		
		<div class="input_fields_wrap<?php echo $inv_no;?>" >
			<div class="col-lg-12" >
				<div class="col-lg-4" >
					<div class="form-group"> 	
						<label for="jccflowdept">Project Flow Location</label>
						<input type="text" name="jccflowdept[]" id="jccflowdept" placeholder="Enter CMC Flow Location" class="form-control" required autocomplete="off"> 
					</div>
					<input type="hidden" name="jccmatchid" id="jccmatchid" value="<?php echo rand(10,99).time().rand(100,999); ?>">
				</div>
				<div class="col-lg-3">
					<div class="form-group"> 
						<label for="trgt_days">Target Days</label>
						<input type="text" name="trgt_days[]" id="trgt_days" placeholder="Enter Target Days" class="form-control" required autocomplete="off" onkeyup="return getValues();"> 
					</div>
				</div>
				<div class="col-lg-4">
					<div class="form-group"> 
						<label for="remrks_gvn">Remarks</label>
						<textarea name="remrks_gvn[]" id="remrks_gvn" placeholder="Remarks" class="form-control"  autocomplete="off" ></textarea> 
					</div>
				</div>
				<div class="col-lg-1">
					<div class="form-group">
						<button class="btn btn-primary btn-xs add_field_button" onclick="return adr('<?= $inv_no ?>');">+</button>
					</div>
				</div>
			</div>
		</div>

		<div class="col-lg-2">
			<div class="form-group">
				<label for=""></label>
				<input type="submit" name="jccflowsbmt" id='jccflowsbmt' class="btn btn-success">
			</div>
		</div>
	</form>

	<?php
	$sq1 = mysqli_query($con,"SELECT * FROM coll_proj_master WHERE bill_id='".$bill_id."' AND bill_type='".$fetch->bill_type."' ");
	$n1=mysqli_num_rows($sq1);
	if($n1>0)
	{
		$fetch_row1 = mysqli_fetch_object($sq1);
		$master_id = $fetch_row1->id;
		$flow_sql2=mysqli_query($con,"SELECT * FROM coll_projflowloc WHERE master_id='".$master_id."' group by followup_date ORDER BY id DESC");
		while($flow_row2 = mysqli_fetch_object($flow_sql2))
		{
		?>
			<div class="col-lg-12">
				<h3>Followup Date:<?php echo $flow_row2->followup_date;?></h3>
				<table class="table table-striped">
					<thead>
						<tr>
							<th>Sl. No</th>
							<th>Project Manager</th>
							<th>CMC Flow Location</th>
							<th>Target Days</th>
							<th>Remarks</th>
						</tr>
					</thead>
					<tbody>
					<?php
					$master_id = $fetch_row1->id;
					$mngr_id = $fetch_row1->proj_mngr_id;

					$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND id='".$mngr_id."' ";
					$efq=mysqli_query($con,$eq); 

					$egq = mysqli_fetch_object($efq);

					$sq1="SELECT * FROM coll_projflowloc WHERE master_id='".$master_id."' AND followup_date='".$flow_row2->followup_date."' ";
					$flow_sql=mysqli_query($con,$sq1);
					$a=0;
					while($flow_row = mysqli_fetch_object($flow_sql))
					{
					?>
						<tr>
							<td><?php echo ++$a;?></td>
							<td><?php echo $egq->fullname;echo "($egq->designation)";?></td>
							<td><?php echo $flow_row->projflowloc;?></td>
							<td><?php echo $flow_row->trgt_days;?></td>
							<td><?php echo $flow_row->remrks_gvn;?></td>
						</tr>
					<?php 
					}
					?>
					</tbody>
				</table>
			</div>
		<?php 
		}
	}
	?>
</div>

<script type="text/javascript">
  
  	var max_fields      = 20; //Maximum input boxes allowed

  	var x = 1; //initlal text box count
  	var y = 15;
  	var z = 60;
  	function adr(sl_no)//on add input button click
  	{ 
  		event.preventDefault();
	  	if(	x < max_fields )//max input box allowed
	  	{ 
	  		x++; //text box increment

	  		$(".input_fields_wrap"+sl_no).append("<div id='append"+sl_no+"' class='col-lg-12'><div class='col-lg-4'> <div class='form-group'> <label for='jccflowdept'>Project Flow Location</label> <input type='text' name='jccflowdept[]' id='jccflowdept' placeholder='Enter Project Flow Location' class='form-control' required autocomplete='off'> </div></div><div class='col-lg-3'> <div class='form-group'> <label for='trgt_days'>Target Days</label> <input type='text' name='trgt_days[]' id='trgt_days' placeholder='Enter Target Days' class='form-control' required autocomplete='off' onkeyup='return getValues();'> </div></div><div class='col-lg-3'></div><div class='col-lg-4'> <div class='form-group'> <label for='remrks_gvn'>Remarks</label> <textarea name='remrks_gvn[]' id='remrks_gvn' placeholder='Remarks' class='form-control' autocomplete='off'></textarea> </div></div><button class='btn btn-danger btn-xs remove_field"+sl_no+"' style='margin-top:3px;margin-bottom:5px;' onclick='return rdr(\""+sl_no+"\");'>X</button></div>"); //add input box
	  	}

  		y++;
  		z++;
  	};

  	function rdr(sl_no)//user click on remove text
  	{ 
  		event.preventDefault();
  		$('#append'+sl_no).remove(); x--;
  	}
</script>