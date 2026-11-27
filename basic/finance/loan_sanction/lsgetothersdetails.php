<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>		                         
<?php

if(isset($_REQUEST['docid']) && isset($_REQUEST['sectype']) && isset($_REQUEST['rowid']) && isset($_REQUEST['organisation']))
{
	$docid = $_REQUEST['docid'];
	$secrytpe = $_REQUEST['sectype'];
	$id = $_REQUEST['rowid'];
	$organisation = $_REQUEST['organisation'];
	if($secrytpe == 'EMD'){
		$sqs = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE  `emd_id`='".$docid."'"); 
	}elseif($secrytpe == 'CPBG'){
		$sqs = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE  `cpbg_id`='".$docid."'"); 
	}elseif($secrytpe == 'SPBG'){
		$sqs = mysqli_query($con, "SELECT * FROM `fin_spbgapndtls` WHERE  `spbg_id`='".$docid."'"); 
	}elseif($secrytpe == 'APS'){
		$sqs = mysqli_query($con, "SELECT * FROM `fin_spbgapndtls` WHERE  `spbg_id`='".$docid."'"); 
	}  
?>		<thead>
            <tr style="background-color:#e0dbdb;">
                <th>#</th>
                <th>Security Type.</th>
                <th>Doc Number</th>
                <th>Amount</th>
                <th>Used Amount</th>
            </tr>
        </thead>
		<tbody>
            <?php 
                $i=1;
                while($fetch=mysqli_fetch_object($sqs))
    			{            
                ?>  
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetch->secrytpe; ?></td>
                    <td><?php if($fetch->secrytpe == 'FD'){echo $fetch->fdno_emd;}elseif($fetch->secrytpe == 'TC'){echo $fetch->tc_no;}elseif($fetch->secrytpe == 'TD'){echo $fetch->td_no;}elseif($fetch->secrytpe == 'RTGS'){echo $fetch->rtgs_amt;}?></td>
                    <td><?php if($fetch->secrytpe == 'FD'){echo $fetch->amtfd_emd;}elseif($fetch->secrytpe == 'TC'){echo $fetch->tc_amt;}elseif($fetch->secrytpe == 'TD'){echo $fetch->td_amt;}elseif($fetch->secrytpe == 'RTGS'){echo $fetch->rtgs_amt;}?></td>
                    <td><input type="number" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" autocomplete="off" required=""></td>
                </tr>
            <?php  $i++;} ?>
        </tbody>
<?php }?>