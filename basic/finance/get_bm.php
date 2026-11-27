<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		

<?php
require_once('function.php');
$sbpjvl = $_REQUEST['sbpjvl'];
$wrkstr = $_REQUEST['wrkstr'];
$uniqval = $_REQUEST['uniqval'];
$joborder_type = $_REQUEST['joborder_type'];

?>

<select name="bm[]" id="bm" class="bm form-control" required>
<option value="">Select B.M</option>
<?php

if($joborder_type==1){
	$matt = mysqli_query($con,"SELECT x.`bm`,y.`sub_bms`,y.`id` as bmid FROM `prj_joborder_req_dtls` x,`prj_sub_bms` y WHERE x.`sub_proj_id` = '$sbpjvl' AND x.`uniqcode`='$uniqval' AND x.`bm` = y.`id` AND y.`id`!='' group by x.`bm`");
}else{
	$matt = mysqli_query($con,"SELECT x.`bm`,y.`sub_bms`,y.`id` as bmid FROM `prj_joborder_req_dtls` x,`prj_sub_bms_rate` y WHERE x.`sub_proj_id` = '$sbpjvl' AND x.`uniqcode`='$uniqval' AND x.`bm` = y.`id` AND y.`id`!='' group by x.`bm`");
}


while ($rowms = mysqli_fetch_object($matt))
	   { 
       $bmid = $rowms->bmid;
       $bm = $rowms->bm;
	   $sub_bms = $rowms->sub_bms;

?>
<option value="<?php echo $bmid; ?>"><?php echo $sub_bms;?></option>
<?php 

} 

?>
</select>

<script type="text/javascript">
	$('.bm').on('change', function() {
		var rowid='<?=$wrkstr?>';
		var joborder_type='<?=$joborder_type?>';
		//alert("12121");
	  	var bm=$(this).val();
	  	//var rowid=$(this).attr('id');
	  	var jobreqid=$("#jobordr").val();
	  	var subprjid=$(this).parent().parent().parent().find('.subproj').val();
	  	
	  	//var bm=$(this).parent().parent().parent().find('.bm').val();
	  	$(this).parent().parent().parent().find('.workdiv').load('get_work.php?bmvl='+bm+'&joborder_type='+joborder_type).fadeIn('fast');

	  	if(joborder_type!=2){
	  		$.ajax({
	  			url: "util3.php",
	  			type: "POST",
	  			data: {action : "showAvlblQnty",bm:bm,jobreqid:jobreqid,subprjid:subprjid},
	  			success: function(res){
	  				var jsonarray = JSON.parse(res);
	  				var totqty=jsonarray["totqty"];
	  				//alert(totqty);
	  				$("#avqnty"+rowid).html("<strong>/ </strong><strong style='color:brown;' class='totqnty' id='totqnty"+rowid+"'>"+totqty+"</strong>");
	  			}
	  		});
	  	}
		  	
	});
</script>