<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];
$userid = $_POST['userid'];

?>

<!DOCTYPE html>
<html lang="en">
    <body>



            <div class="table-responsive">
								
								
								
			<table id='proids' class="table table-striped" cellspacing="0" width="100%" style="overflow-x: scroll;max-width:100%;display: block;white-space: nowrap;">
	      <thead> 
	      <tr> 

			<th style="text-align:center;">Sl.no</th>
			<th style="text-align:center;">Transporting Charge</th>
			<th style="text-align:center;">HSN</th>
			<th style="text-align:center;">Quantity</th>
			<th style="text-align:center;">Rate</th>  
			<th style="text-align:center;">Amount</th>  
			<th style="text-align:center;">IGST</th>
			<th style="text-align:center;">IGST Amount</th>
			<th style="text-align:center;">CGST</th>
			<th style="text-align:center;">CGST Amount</th>
			<th style="text-align:center;">SGST</th>
			<th style="text-align:center;">SGST Amount</th>
			<th style="text-align:center;">Total</th>
			<th style="text-align:center;">Action</th>
		   </tr> 
	       </thead> 
	       <tbody>


<?php	  
$result = mysqli_query($con,"select * from transport_details where uniqids='$userid' and status='1'"); 
		
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
	    {
			//`uniqids`, `transportig_charg`, `hsn`, `qty`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `totalamnt`, `edt`, `udt`, `eby`, `status` 
			
			$did = $fetchp->id;
			$transportig_charg = $fetchp->transportig_charg;
			$hsn = $fetchp->hsn;
			$qty = $fetchp->qty;
			$rt = $fetchp->rt;
			$amnt = $fetchp->amnt;
			$igst = $fetchp->igst;
			$igstamnt = $fetchp->igstamnt;
			$cgst = $fetchp->cgst;
			$cgstamnt = $fetchp->cgstamnt;
			$sgst = $fetchp->sgst;
			$sgstamnt = $fetchp->sgstamnt;
			$totl = $fetchp->totalamnt;

			
			//$projnm = getDtls($con,'pname','prj_project','id',$projnm);
			//$subproj = getDtls($con,'spname','prj_subproject','id',$subproj);
			
?>
	<tr id="dd" > 
	<td style="text-align:center;"><?php echo $cnt; ?></td> 
	<td style="text-align:center;"><?php echo $transportig_charg; ?></td>
    <td style="text-align:center;"><?php echo $hsn; ?></td>
    <td style="text-align:center;"><?php echo $qty; ?></td>
    <td style="text-align:center;"><?php echo $rt; ?></td>
	<td style="text-align:center;"><?php echo $amnt; ?></td>
	<td style="text-align:center;"><?php echo $igst; ?></td>
	<td style="text-align:center;"><?php echo $igstamnt; ?></td>
	<td style="text-align:center;"><?php echo $cgst; ?></td>
	<td style="text-align:center;"><?php echo $cgstamnt; ?></td>
	<td style="text-align:center;"><?php echo $sgst; ?></td>
	<td style="text-align:center;"><?php echo $sgstamnt; ?></td>
	<td style="text-align:center;"><?php echo $totl; ?></td>
	<td style="text-align:center;">
	<button id='<?php echo $did; ?>' class="btn btn-danger btn-xs delete_class">Delete</button>
	</td>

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

                                </div>
<script>
$(document).ready(function() {  
  
  $('#proids').DataTable();
  


        $('.delete_class').click(function(){
            var del_id= $(this).attr('id');
            $.ajax({
                url:"delete_rec_transport.php?delete_id="+del_id,
                cache:false,
                success:function(result){
					
                    $(function () {
   $('#empModal').modal('toggle');

});
                        
                }
            });
        });

  
});

</script>
    </body>
</html>
