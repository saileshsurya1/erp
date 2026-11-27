<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$secrettype = $_REQUEST['sectype'];
$id = $_REQUEST['docid'];

if($_REQUEST['sectype'] == 'BG'){
	$tdatel= date('Y-m-d');
   	$sqss = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE  `status`='2' AND `id`='$id' ORDER BY `id` DESC"); 
	$details = mysqli_fetch_array($sqss);
	$expiry = $details['bgexpr_dt'];
	$bankname = $details['bg_bnknm'];
}else if($_REQUEST['sectype'] == 'EMD'){
	$tdatel= date('Y-m-d');
   	$sqss = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE  `status`='2' AND `id`='$id' ORDER BY `id` DESC"); 
   	$details = mysqli_fetch_array($sqss);
   	$expiry = $details['expiry_date'];
   	$bankname = '';
}else if($_REQUEST['sectype'] == 'CPBG'){
	$tdatel= date('Y-m-d');
   	$sqss = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE  `status`='2' AND `id`='$id' ORDER BY `id` DESC"); 
   	$details = mysqli_fetch_array($sqss);
   	$expiry = $details['return_dt'];
   	$bankname = '';
}else if($_REQUEST['sectype'] == 'SPBG'){
	$tdatel= date('Y-m-d');
   	$sqss = mysqli_query($con, "SELECT * FROM `fin_spbgdtls` WHERE  `status`='2' AND `id`='$id' ORDER BY `id` DESC"); 
   	$details = mysqli_fetch_array($sqss);
   	$expiry = $details['return_dt'];
   	$bankname = '';
}
?>
<table id="aptbl" width="100%" class="table table-bordered" border="1">
	<tr>
		<th width="11%">Doc No</th>
		<th width="11%">Amount</th>
		<th width="11%">Actual Remaining Amt</th>
		<th width="5%">Used Amount</th>
		<th width="8%">Remaining Amt</th>
		<th width="8%">Expiry Date</th>
		<th width="8%">Bank Name</th>
	</tr>
	<tr id="loadalldeatils<?php echo $id;?>">
		<td>
			<div class="loadsub1">
			<input type="text" readonly name="doc_no[]" id="doc_no" class="form-control detailsamt" required placeholder="Amount" value="<?php echo $secrettype.$id; ?>">				
			</div>
		</td>
		<td>
			<div>
				<input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" required placeholder="Amount" value="<?php echo $details['totl_amnt']; ?>">
			</div>
		</td>
		<td>
			<div>
				<input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $details['totl_amnt']; ?>">
			</div>
		</td>
		<td>
		  	<div>
				<input type="number" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" autocomplete="off" required>
			</div>
		</td>
		<td>
		  	<div>
				<input type="text" name="ramtfd_emd[]" id="ramtfd_emd" class="form-control"  placeholder="Remaining Amount" autocomplete="off" readonly value="<?php if($secrettype =='BG' || $secrettype == 'EMD' || $secrettype == 'CPBG' || $secrettype == 'SPBG' || $secrettype == 'APS'){ echo $details['totl_amnt']; }?>">
			</div>
		</td>
		<td>
		  	<div>
				<input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control"  placeholder="Expiry Date" autocomplete="off" readonly value="<?php echo $expiry; ?>">
			</div>
		</td>
		<td>
		  	<div>
				<input type="text" name="bank_name[]" id="bank_name" class="form-control"  placeholder="Bank Name" autocomplete="off" readonly  value="<?php echo $bankname; ?>">
				</div>
		</td>
	</tr>
</table>
<?php
if(isset($_REQUEST['docid']) && isset($_REQUEST['sectype']) && isset($_REQUEST['rowid']) && isset($_REQUEST['organisation']))
{
    $docid = $_REQUEST['docid'];
    $secrytpe = $_REQUEST['sectype'];
    $id = $_REQUEST['rowid'];
    $organisation = $_REQUEST['organisation'];
    if($secrytpe == 'BG'){
        $table = 'fin_bgapndtls';
        $sqs = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE   `bg_id`='$docid' ORDER BY `id` DESC"); 
    }elseif($secrytpe == 'EMD'){
        $table = 'fin_emdapndtls';
        $sqs = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE  `emd_id`='$docid' ORDER BY `id` DESC"); 
    }else if($secrytpe == 'CPBG'){
        $table = 'fin_cpbgapndtls';
        $sqs = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE  `cpbg_id`='$docid' ORDER BY `id` DESC"); 
    }else if($secrytpe == 'SPBG'){
        $tdatel= date('Y-m-d');
        $sqs = mysqli_query($con, "SELECT * FROM `fin_spbgapndtls` WHERE  `spbg_id`='$docid' ORDER BY `id` DESC"); 

    }
?>
<table id="aptbl" width="100%" class="table table-bordered" border="1">
    <tr>
      <th width="11%">Security Type</th>
      <th width="11%">Amount</th>
      <th width="5%">Used Amount</th>
      <th width="8%">Expiry Date</th>
      <th width="8%">Bank Name</th>
    </tr>
    <?php while($detailss = mysqli_fetch_array($sqs)){?>
	   <tr id="loadalldeatils<?php echo $id;?>">
	   		<td >
	         <div>
	            <input type="text" readonly class="form-control" value="<?php echo $detailss['secrytpe'];?>" >
	         </div>
	      </td>
	      <td >
	         <div>
	            <input type="text" readonly  class="form-control"  value="<?php if($secrytpe == 'BG'){ echo $detailss['fd_amount'];}else{ echo $detailss['amtfd_emd']; }?>">
	         </div>
	      </td>
	      <td>
	         <div>
	            <input type="text" class="form-control" readonly value="<?php if($secrytpe == 'BG'){ echo $detailss['amount_used'];}else{ echo $detailss['fdamt_usdg']; }?>">
	         </div>
	      </td>
	      <td>
	         <div>
	            <input type="text" class="form-control"  readonly value="<?php echo $detailss['expiry_date'];?>">
	         </div>
	      </td>
	      <td>
	         <div>
	            <input type="text" class="form-control"  readonly value="<?php echo $detailss['bnknm'];?>">
	         </div>
	      </td>
	   </tr>
	<?php }?>
</table>
<?php }?>