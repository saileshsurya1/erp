<?php 
require_once('../auth.php');
require_once('../config.php'); 
	
//$uniqs = $_GET['uniqs'];


$invno = $_GET['invno'];
$trans = $_GET['trans'];
$org = $_REQUEST['org'];




	$getinv = mysqli_query($con,"select * from transport_entry where invno='$invno' AND org='$org' AND transporter='$trans'") or die(mysqli_error($con));
	while($invobj = mysqli_fetch_object($getinv))
	{
	//$billstate = $invobj->billstate;
	$uniqs = $invobj->uniqids;
	//$project = $invobj->project;
	}
	

	
	/*$ss = mysqli_query($con,"select * from transport_entry where invno='$invno' and uniqids='$uniqs'") or die($con);
	while($rr = mysqli_fetch_object($ss))
	{ 
	$uniqid = $rr->uniqid;
	}*/
	?>
	
<div class="col-lg-12">
<div class="table-responsive">
<table id="aptbl" width="100%" class="table table-bordered" border="1">

<tr>
<th width="5%" style="text-align:center;">SL.</th>
<th width="10%" style="text-align:center;">Transporting</th>
<th width="9%" style="text-align:center;">HSN</th>
<th width="7%" style="text-align:center;">Qty</th>
<th width="6%" style="text-align:center;">Return</th>
<th width="7%" style="text-align:center;">Rate</th>
<th width="7%" style="text-align:center;">Amount</th>
<th width="3%" style="text-align:center;">IGST&nbsp;&nbsp; (%)</th>
<th width="3%" style="text-align:center;">CGST &nbsp;&nbsp; (%)</th>
<th width="3%" style="text-align:center;">SGST &nbsp;&nbsp; (%) </th>
<th width="8%" style="text-align:center;">Total GST</th>
<th width="8%" style="text-align:center;">TOTAL</th>
</tr>

<?php 
$cnt = 0;
$sqq = mysqli_query($con,"select * from transport_details where uniqids='$uniqs'") or die(mysqli_error($con));
while($row = mysqli_fetch_object($sqq))
{
	
/* `id`, `uniqids`, `transportig_charg`, `hsn`, `qty`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `totalamnt`, `edt`, `udt`, `eby`, `status`	*/

$cnt ++;
$idm = $row->id;
$transportig_charg = $row->transportig_charg;
$hsn = $row->hsn;
$qty = $row->qty;
$rt = $row->rt;
$amnt = $row->amnt;

$igst = $row->igst;
$igstamnt = $row->igstamnt;
$cgst = $row->cgst;
$cgstamnt = $row->cgstamnt;
$sgst = $row->sgst;
$sgstamnt = $row->sgstamnt;
$totl = $row->totalamnt;


	 if (is_numeric($transportig_charg)) {
   			$getbmsqr = mysqli_query($con, "Select * FROM `fin_grouping_subtype` where id='$transportig_charg'"); 
							while ($fthbms = mysqli_fetch_object($getbmsqr))
								{  
								$iid = $fthbms->id;
								$transportig_charg = $fthbms->subtypenm;
								} 
  }


?>			

<tr>
<td style="text-align:center;">   
<b><?php echo $cnt; ?>.</b>
</td>

<td style="text-align:left;">
<b><?php echo $transportig_charg; ?></b>
<input type="hidden" name="tptn[]" id="tptn" class="form-control" value="<?php echo $iid; ?>">
</td>

<td style="text-align:left;">
<b><?php echo $hsn; ?></b>
<input type="hidden" name="hsn[]" id="hsn" class="form-control" value="<?php echo $hsn; ?>">
</td>

<td>
<input type="text" name="qty[]" id="qty" class="form-control" value="<?php echo $qty; ?>" readonly >
</td>

<td>
<input type="text" name="return[]" id="return" class="form-control" onkeyup="getValues2()" onkeypress="return event.charCode >= 46 && event.charCode <= 57" required>
</td> 

<td>
<input type="text" name="rt[]" id="rt" class="form-control" value="<?php echo $rt; ?>" readonly >
</td>

<td>
<input type="text" name="amnt[]" id="amnt" class="form-control" readonly >
</td>


<td style="text-align:center;">
<b><?php echo $igst; ?></b>
<input type="hidden" name="igst[]" id="igst" readonly class="form-control" value="<?php echo $igst; ?>%">
<input type="hidden" name="igstamnt[]" id="igstamnt" class="form-control">
</td>

<td style="text-align:center;">
<b><?php echo $cgst; ?></b>
<input type="hidden" name="cgst[]" id="cgst" readonly class="form-control" value="<?php echo $cgst; ?>%">
<input type="hidden" name="cgstamnt[]" id="cgstamnt" class="form-control">
</td>

<td style="text-align:center;">
<b><?php echo $sgst; ?></b>
<input type="hidden" name="sgst[]" id="sgst" readonly class="form-control" value="<?php echo $sgst; ?>%">
<input type="hidden" name="sgstamnt[]" id="sgstamnt" class="form-control">
</td>


<td>
<input type="text" name="gstamnt[]" id="gstamnt" class="form-control" readonly>
</td>

<td>
<input type="text" name="totalamnt[]" id="totalamnt" class="form-control" readonly>
</td>

</tr>

<?php
}
?>

</table>


<table width="100%" class="table table-bordered" border="1">
<tr>

<td style="text-align:right;width:280px;">
<b>GRAND TOTAL :</b>
</td>

<td style="text-align:right;width:10px;">
<div>
<input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam">
</div>
</td>

</tr>
</table>


</div>
</div>  

							   
							   
							   
							   
		 <script>
		 
		 function getValues2()
		 {
			getValues(); 
		 }
        
          function getValues() {
			  
            var returns = 0;
            var rate = 0;
            var igsts = 0;
            var cgsts = 0;
            var sgsts = 0;
            var igval = 0;
            var cgval = 0;
            var sgval = 0;
            var gsttot = 0;
            var gdtot = 0;
            var amnts = 0;
            var tams = 0;
            
            var obj = document.getElementsByTagName("*");
            
			
			var tams = 0;
			
            for(var i=0; i<obj.length; i++) {
				
			if(obj[i].name == "rt[]"){
             var rate = obj[i].value;
			  
              } 
				
              if(obj[i].name == "return[]"){ 
                var returns = obj[i].value;
				
              }

          

              if(obj[i].name == "amnt[]") {
                if(returns > 0 && rate > 0){
                  obj[i].value = (returns*rate).toFixed(2);
				  var amnts = obj[i].value;
				  
				  
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			   if(obj[i].name == "igst[]"){ 
                var igsts = obj[i].value;  
				
              }
			  
			    if(obj[i].name == "cgst[]"){ 
                var cgsts = obj[i].value;  
				
              }  
			  
			  if(obj[i].name == "sgst[]"){ 
                var sgsts = obj[i].value;  
				
              }
			  
			     if(obj[i].name == "igstamnt[]"){ 
 
				 var igval = (parseFloat(amnts) * parseFloat(igsts))/100;
				
				 
				 if(returns > 0 && igval > 0)
				 {
					obj[i].value = igval; 
				 }
				 else
				 {
					 obj[i].value = 0;
				 }

                }
				
				if(obj[i].name == "cgstamnt[]"){ 
 
				 var cgval = (parseFloat(amnts) * parseFloat(cgsts))/100;
				 
				 if(returns > 0 && cgval > 0)
				 {
					obj[i].value = cgval; 
				 }
				 else
				 {
					 obj[i].value = 0;
				 }

                }
				
				if(obj[i].name == "sgstamnt[]"){ 
 
				 var sgval = (parseFloat(amnts) * parseFloat(sgsts))/100;
				 
				 if(returns > 0 && sgval > 0)
				 {
					obj[i].value = sgval; 
				 }
				 else
				 {
					 obj[i].value = 0;
				 }

                }
				
				if(obj[i].name == "gstamnt[]"){ 
 
				 var gsttot = (parseFloat(igval) + parseFloat(cgval) + parseFloat(sgval));
				 
				 if(returns > 0 && gsttot > 0)
				 {
					obj[i].value = gsttot; 
				 }
				 else
				 {
					 obj[i].value = 0;
				 }

                }
				
				if(obj[i].name == "totalamnt[]"){ 
 
				 var gdtot = (parseFloat(gsttot) + parseFloat(amnts));
				 
				 if(returns > 0 && gdtot > 0)
				 {
					obj[i].value = gdtot; 
					tams += gdtot;
			        document.getElementById('tam').value = tams;
				 }
				 else
				 {
					 obj[i].value = 0;
				 }

                }

            }
			
			
			//tams = tams + gdtot;
	        //document.getElementById('tam').value = tams;
			
          }
		  

        </script>