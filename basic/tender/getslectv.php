<?php  include("../config.php"); ?>
<?php
if(isset($_GET['p_id']))
	if(isset($_GET['p_id']))  {

$search = mysqli_real_escape_string($con,$_GET['p_id']); 

?>
<?php if($search =='tndrnum' ){
    $seltnd= mysqli_query($con,"SELECT * FROM `tend_techbid` WHERE `tndrnum`='$search'");
	?>

        <div>
		 <input type="text" name="slect_nm" id="slect_nm" placeholder="Tender Number">
             </div>

<?php } elseif($search== 'segment') {

	?>
	       <div>
		    <input type="text" name="slect_nm" id="slect_nm" placeholder="Segement">
             </div>
<?php } elseif($search=='tndvle'){ ?>
	<input type="text" name="slect_nm" id="slect_nm" placeholder="Cost">

<?php }elseif ($search =='tndorg') { ?>
	               <input type="text" name="slect_nm" id="slect_nm" placeholder="Department">

<?php }elseif ($search == 'qfist') { ?>
	                 <select name="slect_nm" id="slect_nm" style="width: 150px;height: 20px;">
                              
                              <option value="">--- Select ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
<?php }elseif ($search == 'qfistf') { ?>

    	               <select name="slect_nm" id="slect_nm" style="width: 150px;height: 20px;">
                              
                              <option value="">--- Select ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
	
<?php } elseif ($search == 'qfistnd') { ?>
	              <select name="slect_nm" id="slect_nm" style="width: 150px;height: 20px;">
                              
                              <option value="">--- Select ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
	
<?php } elseif ($search == 'chkbxval') { ?>
	<input type="text" name="slect_nm" id="slect_nm" placeholder="Position">
<?php } ?>
<?php	}

 ?>