<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>




        <div class="row">	
		<div class="col-lg-12">		
<div class="panel-body" >	

<table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%">
<thead class="thead-dark"> 
	<tr> 
		<th width="10%" style="background-color: #F4A695;color: white;">SL.</th>
		<th width="24%" style="background-color: #F4A695;color: white;">TRANSPORTt</th>
		<th width="15%" style="background-color: #F4A695;color: white;">CONTACT NO.</th>
		<th width="12%" style="background-color: #F4A695;color: white;">DEBIT</th>
		<th width="12%" style="background-color: #F4A695;color: white;">CREDIT	</th>
		<th width="12%" style="background-color: #F4A695;color: white;">CLOSIN</th>
		<th width="15%" style="background-color: #F4A695;color: white;">GSTIN</th>
	</tr>
</thead> 
<tbody>

<?php
// Pagination
  $orgns = $_REQUEST['orgns'];  
  
  
    $query = mysqli_query($con, "SELECT * from prj_transport WHERE status='1'");
	
        $i=1;
        while($fetch=mysqli_fetch_object($query))
    	    {
				$trans_id = $fetch->id;
				$transport_name = $fetch->transport_name;
				$transport_contact = $fetch->transport_contact;
				//$gstno = $fetch->tin_no;
				
				
		$opval = 0;		
		$opvals = 0;		
		$totmonyin = 0;
        $totmonyout = 0;	
        $closing = 0; 	
		
	
		$getimps = mysqli_query($con, "SELECT x.*, y.* FROM `fin_payment_entry` x, `fin_payment_entry_transporter` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`trnsprtr_name`='$trans_id' AND x.`orgnsn_name`='$orgns'") or die(mysqli_error($con));
     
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
					
			}		
			
    ?>
        <tr>
			<td><?php echo $i; ?></td>
            <td><a href="trns.php?ids=<?php echo $trans_id; ?>&orgns=<?php echo $orgns; ?>"><?php echo $transport_name; ?></a></td>
            <td><?php echo $transport_contact; ?></td>
            <td><b>&#8377; <?php echo $totmonyout; ?></b></td>
			<td><b>&#8377; <?php echo $totmonyin; ?></b></td>
            <td><b>&#8377; <?php echo $closing; ?></b></td>
            <td><?php echo "GST Here" //$gstno; ?></td>
           
			<!--
			<td>
			<input type="button" name="shwdtls" id="shwdtls" class="btn btn-success" value="Details" onclick="getDetails()">
			</td>
			-->
			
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
			$(document).ready(function () {
		  //Pagination numbers
		  $('#paginationSimpleNumbers').DataTable({
			"pagingType": "simple_numbers"
		  });
		});
	</script>
