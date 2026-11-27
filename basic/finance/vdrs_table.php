<?php 
require_once('../auth.php');
require_once('../config.php');

$fdt = "";
$tdt = "";

$vendor_id = $_REQUEST['vendor_id'];
$orgns = $_REQUEST['orgns'];



if(isset($_REQUEST['fdt']) && isset($_REQUEST['tdt']))
{
	$fdt = date('Y-m-d', strtotime($_REQUEST['fdt']));
    $tdt = date('Y-m-d', strtotime($_REQUEST['tdt']));
}


if($fdt =="" && $tdt == "")
{
	$ddt ="";
	$ddts ="";
	$pbal =0;
}
else
{
	
	$ddt = " and (cdt between '$fdt' and '$tdt')";
	$ddts = " and cdt < '$fdt'";
	$pbal =1;
}



?>
<script>
  function myFunction(xv) {
      //document.location = "vw_statement.php?id="+x;
	  window.location = 'vw_vendor_translate.php?vl='+xv;
  }
</script>
      <table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%" style="margin-top: 2px;">
   <thead class="thead-dark"> 
	<tr> 
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">SL.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Date</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">INV No.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Job No.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Dr.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Cr.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Running Balance</th>
		<th width="15%" style="background-color: #566573;color: white;text-align:center;">Project</th>
		
	</tr>
</thead> 
<tbody>

<?php
$op_cnt = 0;
	 $getimps = mysqli_query($con, "SELECT * FROM `fin_voucher` WHERE `vendornm`='$vendor_id' AND org='$orgns' AND status='3' $ddt order by cdt") or die(mysqli_error($con)); 	  
		  
        $i=1;
        while($fetch=mysqli_fetch_object($getimps))
    	    {
				$idw = $fetch->id;
				$challan_dt = $fetch->cdt;
				$challan_no = $fetch->invno;
				$joborder = $fetch->joborder;	
				$uniqid = $fetch->uniqid;	
				$projnm = $fetch->projnm;	


$matt = "SELECT * FROM `prj_joborder_req` WHERE id='$joborder' AND `status`= '1'";
$ftchmatt = mysqli_query($con,$matt);
while ($rowms = mysqli_fetch_object($ftchmatt))
	{ 
       $joid = $rowms->id;
       $jon = $rowms->jon;
	}	   
				
 $getprjs = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$projnm' AND status ='1'") or die(mysqli_error($con)); 		
		while($fetchprjs=mysqli_fetch_object($getprjs))
    	     {
				 $pname = $fetchprjs->pname;
			 }				
				
	

	
		$gtot = 0;	 
	 $supinvmetrl = mysqli_query($con, "SELECT * FROM `fin_voucher_details` WHERE `voucher_uniqid`='$uniqid' AND status ='1'") or die(mysqli_error($con)); 		
		while($fetchmetrl=mysqli_fetch_object($supinvmetrl))
    	     {
				 $totl = $fetchmetrl->totl;
				 $gtot = $gtot + $totl;
			 }

				
		$challan_dt = date('d-m-Y', strtotime($challan_dt));
		$running_bal = ($op_cnt + $gtot);	



				
				
    ?>
        <tr onclick="myFunction('<?php echo $idw; ?>')" style="cursor: pointer;">
			<td align="center"><?php echo $i; ?></td>
            <td align="center"><?php echo $challan_dt; ?></td>
            <td align="center"><?php echo $challan_no; ?></td>
            <td align="center"><?php echo $jon; ?></td>
            <td><?php echo ""; ?></td>
            <td align="center"><?php echo $gtot; ?></td>
            <td align="center"><?php echo $running_bal; ?></td>
            <td align="left"><?php echo $pname; ?></td>
			
		</tr>
<?php 
$i++;
}



?>
<font color="red"><b>Opening Balance : &#8377; <?php echo $op_cnt;  ?></b></font>

  				<div class="row">
             		        <div class="col-lg-8" style="text-align:right;">
            

          </div>
		<div class="col-lg-4" style="text-align:right;margin-bottom:5px;"> 
        <span style="float:right;">
		<button onClick='back()' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span>	 
          </div>
          <!-- /.col-lg-12 -->
        </div>
                </tbody>
            </table>
			
			
			<script>
			function back()
			{
				javascript:history.go(-1);
				
			}
			</script>