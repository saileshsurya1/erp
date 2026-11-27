<?php
require_once('../auth.php');
require_once('../config.php'); 
$orgns = $_REQUEST['orgns'];  
$fdt = "";
$tdt = "";

$orgns = $_REQUEST['orgns'];  
 
if($_REQUEST['fdts'] !=null && $_REQUEST['tdts']!=null)
{
	$fdt = date('Y-m-d', strtotime($_REQUEST['fdts']));
    $tdt = date('Y-m-d', strtotime($_REQUEST['tdts']));
	$ddt = " and (`userdt` between '$fdt' and '$tdt')";
	
}
else
{
	$ddt = "";
	
}
?>




        <div class="row">	
		<div class="col-lg-12">		
<div class="panel-body" >	

<table id="trnstbl" class="table table-striped table-hover" width="100%">
<thead class="thead-dark"> 
	<tr> 
		<th width="2%"><b><u>#</u></b></th>
		<th width="18%"><b><u>Vendor</u></b></th>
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

  $gtot = 0;	 
  $debt = 0;	 
  $running_bal = 0;
  $opnbalamt = 0;
  

	$query = mysqli_query($con, "SELECT * FROM `transport_entry` WHERE org ='$orgns' AND status='3' group by transporter") or die(mysqli_error($con)); 
	
        $i=0;
        while($fetch=mysqli_fetch_object($query))
    	    {
				$idw = $fetch->id;
				$challan_dt = $fetch->userdate;
				$challan_no = $fetch->invno;
				$org_id = $fetch->org;
				$transporter = $fetch->transporter;
				$uniqid = $fetch->uniqids;


 
	$amt_type="";			
	$qus = mysqli_query($con, "SELECT * FROM fin_opening_balance WHERE opnbalfor ='Transporter' AND seltypname='$transporter'") or die(mysqli_error($con));			
	while($fes=mysqli_fetch_object($qus))
	{
	$opnbalamts = $fes->opnbalamt;
	$amt_type = $fes->amt_type;
	$opnbalamt = str_replace("-", " ", $opnbalamts);
	} 
 
				
$supplr = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `id`='$transporter' AND status ='1'") or die(mysqli_error($con)); 		
		while($ro=mysqli_fetch_object($supplr))
    	     {
				 $transport_name = $ro->transport_name;
				 $transport_contact = $ro->transport_contact;
				 //$tin_no = $ro->tin_no;
				 
				 
				 
			 }		
				
					
				
		
	 $supinvmetrl = mysqli_query($con, "SELECT sum(totalamnt) as tots,totalamnt FROM `transport_details` WHERE `uniqids`='$uniqid' AND status ='1'") or die(mysqli_error($con)); 		
		while($fetchmetrl=mysqli_fetch_object($supinvmetrl))
    	     {
				 $totl = $fetchmetrl->totalamnt;
				 $tots = $fetchmetrl->tots;
				 $gtot = $gtot + $tots;
				 
				 
			 }
			 
          if($amt_type == 'Debit')
			{
				$v = '<font color="red">(Dr)</font>';
			   $running_bal = ($opnbalamt + $debt) - $tots;
			}
			else if($amt_type == 'Credit')
			{
				$v = '<font color="green">(Cr)</font>';
			   $running_bal = ($opnbalamt + $tots) - $debt;
			}
			else
			{
			   $running_bal = ($tots - $debt);
			}
				
		
	  
		
	$i++;		
    ?>
        <tr>
			<td><b><?php echo $i; ?>.</b></td>
            <td><a href="trns.php?ids=<?php echo $idw; ?>&orgns=<?php echo $org_id; ?>"><?php echo $transport_name; ?></a></td>
            <td><?php echo $transport_contact; ?></td>
            <td><b>&#8377;<?php echo $opnbalamt; ?> <?php echo $v; ?></b></td>
            <td><b>&#8377;<?php echo $debt;//Debit ?></b></td>
			<td><b>&#8377;<?php echo $tots; //Credit?></b></td>
            <td><b>&#8377;<?php echo $running_bal; ?></b></td>
            <td><?php echo ""; ?></td>
		</tr>
<?php 

}
?>

                </tbody>
            </table>
			</div>
			</div>
			</div>
<script>
$(document).ready(function() {
   $('#trnstbl').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
});
</script>
