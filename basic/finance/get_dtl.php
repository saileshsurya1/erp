<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$empid = $_SESSION['ERP_SESS_ID'];

$vl = $_REQUEST['vl'];


if($vl == '7')
{
	$v = " and NOT (c_status = '2')";
}
else if($vl == '1')
{
	$v = " and c_status='0'";
	
}
else if($vl == '2')
{
	if($empid=='216')
	{
	$v = " and status='1' and c_status in (0, 1) and a_status='0'";
	}
	elseif($empid=='215')
	{
	$v = " and status='1' and c_status='1' and a_status='1'";
	}
	elseif($empid=='219')
	{
	$v = " and status='1' and c_status='1' and a_status='2'";
	}
	else
	{
	$v = " and status='1'";	
	}
}
else if($vl == '3')
{
	$v = " and status='1' and c_status='1' and a_status='3'";
}
else if($vl == '4')
{
	$v = " and status='1' and c_status='2'";
}
?>

	<table id='proid' class="table table-striped" width="100%">
	      <thead> 
	      <tr> 
			<th style="text-align:center;">Sl.no</th>
			<th style="text-align:center;">LCR No.</th>
			<th style="text-align:center;">Date</th>  
			<th style="text-align:center;">Organization</th>
			<th style="text-align:center;">Project</th>
			<th style="text-align:center;">Supplier</th>
			<th style="text-align:center;">Credit Days</th>
			<th style="text-align:center;">Status</th>
			<th style="text-align:center;">View</th>
			<?php 
			if($empid == '216' or $empid == '215' or $empid == '219')
			{
				//216 - lalit
				//215 - prabhat
				//219 - abhishek
				?>
				<th style="text-align:center;">Action</th>
				<?php
				
				
			}
			?>
			
			
		   </tr> 
	       </thead> 
	       <tbody>


<?php	  
if($empid =='216' or $empid =='215' or $empid =='219')
{
    //$result = mysqli_query($con,"SELECT * FROM lcr WHERE id > '0' AND c_status IN (0, 1) $v"); 
	
      $result = mysqli_query($con,"SELECT * FROM lcr WHERE id > '0' $v"); 	
}
else
{
	 
	$result = mysqli_query($con,"select * from lcr where id > '0' $v"); 	
}


		
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
	    {
			//`org`, `perpose`, `lcrno`, `lcrdt`, `party`, `pr_id`, `cday`, `esd`, `eed`, `descpp`,
			
			$lcid = $fetchp->id;
			$org = $fetchp->org;
			$perpose = $fetchp->perpose;
			$lcrno = $fetchp->lcrno;
			$lcrdt = $fetchp->lcrdt;
			$party = $fetchp->party;
			$pr_id = $fetchp->pr_id;
			$cday = $fetchp->cday;
			$esd = $fetchp->esd;
			$eed = $fetchp->eed;
			$descpp = $fetchp->descpp;
			$status = $fetchp->status;
			$c_status = $fetchp->c_status;
			$a_status = $fetchp->a_status;
			
			       if($c_status =='0' and $a_status == '0' and $status !='0')
					{
						$bg = 'Raise';
					}
					if($c_status =='1' and $a_status == '0' and $status !='0')
					{
						$bg = 'Rechecked 1st Stage';
					}
					elseif($c_status =='1' and $a_status == '1' and $status !='0')
					{
						$bg = 'Passed(1st Stage)';
					}
					elseif($c_status =='1' and $a_status == '2' and $status !='0')
					{
						$bg = 'Approved(2nd Stage)';
					}
					elseif($c_status =='1' and $a_status == '3' and $status !='0')
					{
						$bg = 'Granted(3rd Stage)';
					}
					elseif($c_status =='2' and $a_status == '0' and $status !='0')
					{
						$bg = "<a href='javascript:chk($lcid)'>Re-check(1st Stage)</a>";
					}
					elseif($c_status =='2' and $a_status == '1' and $status !='0')
					{
						$bg = "<a href='javascript:chk($lcid)'>Re-check(2nd Stage)</a>";
					}	
					elseif($c_status =='2' and $a_status == '2' and $status !='0')
					{
						$bg = "<a href='javascript:chk($lcid)'>Re-check(3rd Stage)</a>";
					}	
					elseif($c_status =='4' and $a_status == '0' and $status !='0')
					{
						$bg = 'Hold(1st Stage)';
					}
					elseif($c_status =='4' and $a_status == '1' and $status !='0')
					{
						$bg = 'Hold(2nd Stage)';
					}
					elseif($c_status =='4' and $a_status == '2' and $status !='0')
					{
						$bg = 'Hold(3rd Stage)';
					}
					elseif($status =='0')
					{
						$bg = 'Canceled';
					}
			
			

			
            $lcrdt = date('d-m-Y',strtotime($lcrdt));
            $userdt = date('d-m-Y',strtotime($userdt));
			
			//$projnm = getDtls($con,'pname','prj_project','id',$projnm);
			//$vendor = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
			
			$matt = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE id='$org'");
			while ($rowms = mysqli_fetch_object($matt))
			{ 
			$organisation = $rowms->organisation;
			}
			
			$matts = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id='$pr_id'");
			while ($rowmss = mysqli_fetch_object($matts))
			{ 
			$pname = $rowmss->pname;
			}
			
			$mattss = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE id='$party'");
			while ($rowmsss = mysqli_fetch_object($mattss))
			{ 
			$supplier_name = $rowmsss->supplier_name;
			}
			
			
			
			
			
?>

	<tr>
	<td style="text-align:center;"><?php echo $cnt; ?></td> 
	<td style="text-align:center;"><?php echo $lcrno; ?></td>
	<td style="text-align:center;"><?php echo $lcrdt; ?></td>
    <td style="text-align:center;"><?php echo $organisation; ?></td>
    <td style="text-align:center;"><?php echo $pname; ?></td>
	<td style="text-align:center;"><?php echo $supplier_name; ?></td>
	<td style="text-align:center;"><?php echo $cday; ?></td>
	<td style="text-align:center;"><?php echo $bg; ?></td>
	<td style="text-align:center;"><button class="btn btn-success btn-xs" onclick="showDtls('<?php echo $lcid; ?>')">Show</button></td>

	<?php 
	if($empid == '216' or $empid == '215' or $empid == '219')
	{
	?>
	<td style="text-align:center;">
	<select name="ast" id="ast" class="btn btn-success btn-xs" onchange="check(this.value,<?php echo $lcid; ?>)">
	<option value="">---Select---</option>
	<?php 
	if($empid == '216' and $a_status=='0' and $c_status =='0')
	{
		?>
		<option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php
	}
	else if($empid == '216' and $a_status=='0' and $c_status =='1')
	{
		?>
	    <option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php
	}

	else if($empid == '216' and $a_status=='0' and $c_status =='4')
	{
		?>
	    <option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php
	}
	else if($empid == '216' and $a_status=='1' and $c_status =='1')
	{
	    /*?>
		<option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php*/	
	}
	else if($empid == '215' and $a_status=='1' and $c_status =='1')
	{
	    ?>
		<option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php	
	}
	else if($empid == '215' and $a_status=='2' and $c_status =='1')
	{
	    /*?>
		<option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php*/	
	}
	else if($empid == '215' and $a_status=='1' and $c_status =='4')
	{
	    ?>
		<option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php	
	}	
		else if($empid == '219' and $a_status=='2' and $c_status =='1')
	{
	    ?>
		<option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php	
	}
	else if($empid == '219' and $a_status=='2' and $c_status =='4')
	{
	    ?>
		<option value="1">Passed</option>
		<option value="2">Recheck</option>
	    <option value="3">Cancel</option>
	    <option value="4">Hold</option>
		<?php	
	}
	?>
	
	
	</select>
	</td>
	<?php
	}
	?>
	<?php 
	
	/*<td style="text-align:center;">
	<a href="vw_voucher.php?uid=<?php echo $uniqid; ?>" class="btn btn-info btn-xs">View</a>
	</td> */
	?>
	
	</tr> 
<?php 
	$cnt++;
	}
?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>