<?php
require_once('../auth.php');
require_once('../config.php');

$fdt = "";
$tdt = "";

	$firdt = date('Y-m-d');
    $firdts = date('Y-m-01', strtotime($firdt));

$orgns = $_REQUEST['orgns'];  

 	$ddt = "";
	$ddtsm = "";
	
	if(isset($_REQUEST['fdts']) && isset($_REQUEST['tdts']))
	{

	$fdt = date('Y-m-d', strtotime($_REQUEST['fdts']));
	$tdt = date('Y-m-d', strtotime($_REQUEST['tdts']));
	$ddt = " and (`main_table_inv_dt` between '$fdt' and '$tdt')";
	
	$rbcr = " and main_table_inv_dt < '$fdt'";
	
	}
	else
	{

	$ddt = " and (`main_table_inv_dt` between '$firdts' and '$firdt')";
	
	$rbcr = " and main_table_inv_dt < '$firdts'";
	
	}

?>

        <div class="row">	
		<div class="col-lg-12">		
<div class="panel-body" >	

<table id="supltbl" class="table table-striped table-hover" width="100%">
<thead class="thead-dark"> 
	<tr> 
		
		<th width="18%"><b><u>Supplier</u></b></th>
		<th width="10%"><b><u>Phone</u></b></th>
		<th width="14%"><b><u>Openning</u></b></th>
		<th width="14%"><b><u>Debit</u></b></th>
		<th width="14%"><b><u>Credit</u></b></th>
		<th width="14%"><b><u>Closing</u></b></th>
		<th width="14%"><b><u>Gstin</u></b></th>
	</tr>
</thead> 
<tbody>

<?php
// Pagination

 
  $debt = 0;	 
  $running_bal = 0;
  $totalamnt = 0;
  $opvalsp = 0;
  $vals = 0;


 
$query = mysqli_query($con, "SELECT * FROM fin_inv_proc_supplier WHERE org_id ='$orgns' AND status='3' group by suplr_id ") or die(mysqli_error($con));

        $i=1;
		
        while($fetch=mysqli_fetch_object($query))
    	    {
				$idw = $fetch->id;
				$challan_dt = $fetch->challan_dt;
				$challan_no = $fetch->challan_no;
				$po_no = $fetch->po_no;
				$suplr_id = $fetch->suplr_id;
				$org_id = $fetch->org_id;
				$suplr_ids = $fetch->suplr_id;
				
	$supplr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$suplr_id' AND status ='1'") or die(mysqli_error($con)); 		
		while($ro=mysqli_fetch_object($supplr))
    	     {
				 $supplier_name = $ro->supplier_name;
				 $supplier_contact = $ro->supplier_contact;
				 $sup_tin_no = $ro->sup_tin_no;
				 
				 
				 
			 }			
				
			
	$opnbalamts = 0;			
	$amt_type="";			
	$qus = mysqli_query($con, "SELECT * FROM fin_opening_balance WHERE opnbalfor ='Supplier' AND seltypname='$suplr_id'") or die(mysqli_error($con));			
	while($fes=mysqli_fetch_object($qus))
	{
	$opnbalamts = $fes->opnbalamt;
	$amt_type = $fes->amt_type;
	
	}		
 


	$runb = 0;
    $rb = 0;
	$totp = 0;
	$totps = 0;
	

	
	$getimp = mysqli_query($con, "SELECT sum(total_amnt) as totp FROM `fin_common_for_report` WHERE `type_nm_id` = '$suplr_id' AND `org`='$orgns' $rbcr") or die(mysqli_error($con));
	while( $row = mysqli_fetch_array($getimp))
	{
	$totp = $row['totp'];
	}
	
    $opvalsp = str_replace("-", " ", $opnbalamts);
	if($amt_type = 'Debit')
	{
		$totps = $totp - $opvalsp;
	}
	else
	{
		$totps = $totp + $opvalsp;
	}
	
	$getimp = mysqli_query($con, "SELECT sum(total_amnt) as totp FROM `fin_common_for_report` WHERE `type_nm_id` = '$suplr_id' AND `org`='$orgns' $ddt") or die(mysqli_error($con));
	while( $row = mysqli_fetch_array($getimp))
	{
	  $totpm = $row['totp'];
	}
	

	$getimps = mysqli_query($con, "SELECT * FROM `fin_common_for_report` WHERE `type_nm_id` = '$suplr_id' AND `org`='$orgns' $ddt") or die(mysqli_error($con)); 
	
	$i=1;
	while( $row = mysqli_fetch_array($getimps)){

	$idr = $row['id'];
	$challan_dt = $row['main_table_inv_dt'];
	$challan_no = $row['main_table_inv_no'];
	$po_no = $row['po_no'];
	$main_tbl_id = $row['main_tbl_id'];
	$cr_dr_typ = $row['cr_dr_typ'];
	$refno = $row['refno'];
	$total_amnt = $row['total_amnt'];
	



	$dtt = date('d-m-Y', strtotime($challan_dt));
	



	
	if($cr_dr_typ == "Debit")
	{

	$val = $total_amnt;
	$rb = $rb - $total_amnt;
	}

	
	if($cr_dr_typ == "Credit")
	{

	$vals = $totpm;
	$rb = $rb + $total_amnt;
	}

				

			 
	}

    ?>
        <tr>
			
            <td><a href="suplrs.php?ids=<?php echo $idw; ?>&orgns=<?php echo $org_id; ?>&fdt=<?php echo $_REQUEST['fdts']; ?>&tdt=<?php echo $_REQUEST['tdts']; ?>"><?php echo $supplier_name; ?></a></td>
            <td><?php echo $supplier_contact; ?></td>
            <td><b>&#8377;<?php echo $totps; ?></b></td>
            <td><b>&#8377;<?php echo $val;//debit ?></b></td>
			<td><b>&#8377;<?php echo $vals;//credit ?></b></td>
            <td><b>&#8377;<?php echo $rb + $totps; ?></b></td>
            <td><?php echo $sup_tin_no; ?></td>
		</tr>
<?php 
$i++;		
}
?>

                </tbody>
            </table>
			</div>
			</div>
			</div>

<script>
$(document).ready(function() {
   $('#supltbl').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
});
</script>