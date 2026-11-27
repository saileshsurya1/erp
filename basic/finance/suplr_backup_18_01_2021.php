<?php
require_once('../auth.php');
require_once('../config.php'); 
$orgns = $_REQUEST['orgns'];  

?>




        <div class="row">	
		<div class="col-lg-12">		
<div class="panel-body" >	
					<script>
			$(document).ready(function () {
		  //Pagination numbers
		  $('#paginationSimpleNumbers').DataTable({
			"pagingType": "simple_numbers"
		  });
		});
	</script>
<table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%">
<thead class="thead-dark"> 
	<tr> 
		<th width="10%" style="background-color: #85929E;color: white;">SL.</th>
		<th width="24%" style="background-color: #85929E;color: white;">SUPPLIER</th>
		<th width="15%" style="background-color: #85929E;color: white;">CONTACT NO.</th>
		<th width="12%" style="background-color: #85929E;color: white;">DEBIT</th>
		<th width="12%" style="background-color: #85929E;color: white;">CREDIT</th>
		<th width="12%" style="background-color: #85929E;color: white;">CLOSING</th>
		<th width="15%" style="background-color: #85929E;color: white;">GSTIN</th>
	</tr>
</thead> 
<tbody>

<?php
// Pagination

  $gtot = 0;	 
  $debt = 0;	 
  $running_bal = 0;
  $op_cnt = 0;
  
    //$query = mysqli_query($con, "SELECT * from prj_supplier WHERE status='1'");
	
	//echo "SELECT * FROM `fin_inv_proc_supplier` WHERE status='3' order by id";
	
	$query = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE org_id ='$orgns' AND status='3' order by id") or die(mysqli_error($con)); 
	
        $i=1;
        while($fetch=mysqli_fetch_object($query))
    	    {
				$idw = $fetch->id;
				$challan_dt = $fetch->challan_dt;
				$challan_no = $fetch->challan_no;
				$po_no = $fetch->po_no;
				$suplr_id = $fetch->suplr_id;
				$org_id = $fetch->org_id;


 		
				
$supplr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$suplr_id' AND status ='1'") or die(mysqli_error($con)); 		
		while($ro=mysqli_fetch_object($supplr))
    	     {
				 $supplier_name = $ro->supplier_name;
				 $supplier_contact = $ro->supplier_contact;
				 $sup_tin_no = $ro->sup_tin_no;
				 
				 
				 
			 }		
				
					
				
		
	 $supinvmetrl = mysqli_query($con, "SELECT * FROM `fin_inv_proc_meterial` WHERE `inv_supplier_id`='$idw' AND status ='1'") or die(mysqli_error($con)); 		
		while($fetchmetrl=mysqli_fetch_object($supinvmetrl))
    	     {
				 $totl = $fetchmetrl->totl;
				 $gtot = $gtot + $totl;
				 
				 
			 }

				
		
	  $running_bal = ($op_cnt + $gtot);
			
				
				
				
	 /* $opval = 0;		
		$opvals = 0;		
		$totmonyin = 0;
        $totmonyout = 0;	
        $closing = 0; 	
		$getimps = mysqli_query($con, "SELECT x.*, y.* FROM `fin_payment_entry` x, `fin_payment_entry_supplier` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`splrnm`='$supplier_id' AND x.`orgnsn_name`='$orgns'") or die(mysqli_error($con));
     
       	    while($fetch=mysqli_fetch_object($getimps))
    	    {
				$trnsc_type = $fetch->trnsc_type;
				$paidamt = $fetch->paidamt;
				
				if($trnsc_type == "Money In")
				{
					$opval = $opval + $paidamt;
					$totmonyin += $opval;
				}
				else if($trnsc_type == "Money Out")
				{
					$opvals = $opvals + $paidamt;
					$totmonyout += $opvals;
				}
			

				if(substr($totmonyout,0,1) == '-')
				{
					$totmonyout = substr($totmonyout,1);
					
				}
				
			 $closing = ($totmonyout - $totmonyin);
			 
			   if(substr($closing,0,1) == '-')
				{
					$closing = substr($closing,1);
					
				}
					
			} */		
	$i++;		
    ?>
        <tr>
			<td><?php echo $i; ?></td>
            <td><a href="suplrs.php?ids=<?php echo $suplr_id; ?>&orgns=<?php echo $org_id; ?>"><?php echo $supplier_name; ?></a></td>
            <td><?php echo $supplier_contact; ?></td>
            <td><b>&#8377;<?php echo $debt; ?></b></td>
			<td><b>&#8377;<?php echo $gtot; ?></b></td>
            <td><b>&#8377;<?php echo $running_bal; ?></b></td>
            <td><?php echo $sup_tin_no; ?></td>
           
			<!--
			<td>
			<input type="button" name="shwdtls" id="shwdtls" class="btn btn-success" value="Details" onclick="getDetails()">
			</td>
			-->
			
		</tr>
<?php 

}
?>

                </tbody>
            </table>
			</div>
			</div>
			</div>

