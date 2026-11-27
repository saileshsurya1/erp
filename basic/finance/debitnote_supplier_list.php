<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
require_once('function.php'); 
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}
$edt = date('Y-m-d');
?>



<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
  </script>
<script>

function approveDbnt(dta)
{
	document.location ="supplier_debitnote_edit.php?uniq="+dta;
}

function getState()
{
	var supid = document.getElementById('nm').value;
	var invno = document.getElementById('invval').value;

	$('#loadstate').load('get_statefromgst.php?supid='+supid+'&invno='+invno).fadeIn('fast');
}

function getInvoice()
{
	var nms = document.getElementById('nm').value;
	
  $('#loadinv').load('get_inv.php?nms='+nms).fadeIn('fast');
  
  
    
}
function getTbl(val,va)
{
	if(va == 1)
	{
		
		$('#loadtb').load('debitnote_sup_table.php?invno='+val).fadeIn('fast');
		
	}
	else
	{
		$("#loadtb").hide();
	}
	
	
}

</script>


<script>
    $(function () {
        $('#ddt').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>
<!-- SELECTIZE CDNs -->
<font color="red"><b>*** Please click on the name for approve</b></font>
					<div class="col-lg-12">
                        <div class="panel panel-default">
                       
                          
                            <div class="panel-body">
                                <div class="table-responsive">
								
								
			<table id='proid' class="table table-striped" width="100%">
	      <thead> 
	      <tr> 
			<th style="text-align:center;">Sl.no</th>
			<th style="text-align:center;">Name</th>
			<th style="text-align:center;">Org</th>
			<th style="text-align:center;">Debit Note No.</th>
			<th style="text-align:center;">Inv No.</th>
			<th style="text-align:center;">State</th>  
			<th style="text-align:center;">Date</th>  
			
			<th style="text-align:center;">Action</th>
		   </tr> 
	       </thead> 
	       <tbody>


<?php	  
$result = mysqli_query($con,"select * from debitnote_supplier where status='1'"); 
		
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
   $cnt = 1;
   
   
   $orgs = "";
   $invnos = "";
   $suppl = "";
   
   
    while($fetchp=mysqli_fetch_object($result))
	    {
			//`refno`, `enterby`, `cdt`, `empcode`, `invtype`, `userdt`, `vendornm`, `projnm`, `joborder`, `uniqid`, `status`
			
			$idp = $fetchp->id;
			$did = $fetchp->did;
			$ddt = $fetchp->ddt;
			$org = $fetchp->org;
			$nm = $fetchp->nm;
			$st = $fetchp->st;
			$invno = $fetchp->invno;
			$descpp = $fetchp->descpp;
			$uniqid = $fetchp->uniqid;

			
			
			$orgs = getDtls($con,'organisation','prj_organisation','id',$org);
			//$sts = getDtls($con,'sname','prj_state','id',$st);
			$invnos = getDtls($con,'challan_no','fin_inv_proc_supplier','id',$invno);
			$suppl = getDtls($con,'supplier_name','prj_supplier','id',$nm);
			
?>
	<tr> 
	<td style="text-align:center;"><?php echo $cnt; ?></td> 
    <td style="text-align:center;"><font color="red"><b><a href="javascript:void(0)" onclick="approveDbnt('<?php echo $uniqid; ?>')"><?php echo $suppl; ?></b></a></font></td>
    <td style="text-align:center;"><?php echo $orgs; ?></td>
    <td style="text-align:center;"><?php echo $did; ?></td>
	<td style="text-align:center;"><?php echo $invnos; ?></td>
	<td style="text-align:center;"><?php echo $st; ?></td>
	<td style="text-align:center;"><?php echo date('d-m-Y', strtotime($ddt)); ?></td>
	
    <td style="text-align:center;">
	<a href="vw_suplr_debtnt.php?uid=<?php echo $uniqid; ?>" class="btn btn-info btn-xs">View</a>
	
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
								
								<div id="loadtb"></div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>	
							
	
<script>
$(document).ready(function() {  
  
  $('#proid').DataTable();
  
  $('#detls').click(function(){
   
   var userid = $(this).data('id');

   // AJAX request
   $.ajax({
    url: 'vw_details.php',
    type: 'post',
    data: {userid: userid},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);

      // Display Modal
      $('#empModal').modal('show'); 
    }
  });
 });
 


});

</script>			
<script type="text/javascript">
$(function() {
$("#nm").chosen();
$("#invno").chosen();
});
</script>

				

