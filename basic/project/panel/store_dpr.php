<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); 
	error_reporting(0);
	$report_id = $_SESSION['ERP_SESS_ID'];
?>
<?php 
	$new_val = $_GET['value'];
	if($new_val == 'yes'){ ?>
<?php
if(isset($_POST['dailysbmt'])) // Add query
{
	
	$report = $_SESSION['ERP_SESS_ID'];
	$remarks = $_POST['remarks'];
	//$reason = $_POST['reason'];
	$dpr_value = $_GET['value'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100000,999999);

	$queryd = "INSERT INTO `prj_dpr_work` (`report_submit_by`, `dpr_value`, `remarks`, `created_on`, `status`, `unique_id`) VALUES ('$report', '$dpr_value',  '$remarks', '$created_on', '1', '$random')";

	$sqld = mysqli_query($con , $queryd);
	

	$pmngr = count($_POST['pmid']);
	for($n=0;$n<$pmngr;$n++){

		$pmid = $_POST['pmid'][$n];

		$query = "INSERT INTO `prj_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";

		$sql = mysqli_query($con , $query);
	}


	if ($sql) {

		$sub = count($_POST['project_name']);
		for($j=0;$j<$sub;$j++){

			$project_name = $_POST['project_name'][$j];
			$sp_id = $_POST['sub_project'];
			$did = $_POST['did'][$j];
			$bid = $_POST['bid'][$j];
			$gid = $_POST['gid'][$j];
			$vid = $_POST['vid'][$j];
			$habitat = $_POST['habitat'][$j];
			//$site_name = $_POST['site_name'][$j];
			$sub_work = $_POST['sub_work'][$j];
			$vendor_name = $_POST['vendor_name'][$j];
			$no_of_labour = mysqli_real_escape_string($con, $_POST['no_of_labour'][$j]);
			$compl_vendor = mysqli_real_escape_string($con, $_POST['compl_vendor'][$j]);
			$work_value = mysqli_real_escape_string($con, $_POST['work_value'][$j]);
			$work_percent = mysqli_real_escape_string($con, $_POST['work_percent'][$j]);
			$activity = $_POST['activity'][$j];
			$work_remark = mysqli_real_escape_string($con,$_POST['work_remark'][$j]);

			 //echo 'Sub-in-loop: '.$sub_work;

			$inssub = mysqli_query($con, "INSERT INTO `prj_dpr_subwork` (`project_name`, `sp_id`,`did`,`bid`,`gid`,`vid`,`habitat`,`sub_work`, `vendor_name`, `no_of_labour`, `compl_vendor`, `work_value`, `work_percent`, `activity`, `work_remark`, `unique_id`, `status`, `created_on`) VALUES ('$project_name', '$sp_id', '$did','$bid','$gid','$vid','$habitat', '$sub_work', '$vendor_name', '$no_of_labour', '$compl_vendor', '$work_value', '$work_percent', '$activity', '$work_remark', '$random', '1', '$created_on') ");

		// File upload configuration
	    $targetDir = "sitepic/";
	    $allowTypes = array('jpg','png','jpeg','gif');
	    
	    $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = '';
		
		//	$c = count($_FILES['site_pic'.$j]['name']);
		//	echo $c;
	
	    if(!empty(array_filter($_FILES['site_pic'.$j]['name']))){
	        foreach($_FILES['site_pic'.$j]['name'] as $key=>$val){
	            // File upload path
	            $fileName = basename($_FILES['site_pic'.$j]['name'][$key]);
	            $targetFilePath = $targetDir . $fileName;
	            
	            // Check whether file type is valid
	            $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);
	            $file_name = time().rand(10000,99999).'.'.$fileType;
	            if(in_array($fileType, $allowTypes)){
	                // Upload file to server
	                if(move_uploaded_file($_FILES["site_pic".$j]["tmp_name"][$key], 'sitepic/'.$file_name)){
	                    // Image db insert sql
	                   // $insertValuesSQL .= "('".$fileName."', NOW()),";
					   
					       $insertFile = $file_name;
	                }else{
	                    $errorUpload .= $_FILES['site_pic'.$j]['name'][$key].', ';
	                }
	            }else{
	                $errorUploadType .= $_FILES['site_pic'.$j]['name'][$key].', ';
	            }
	        //}
	        
	        if(!empty($insertFile)){
	            $insertFile = trim($insertFile,',');
	              //echo 'Sub-in-image: '.$sub_work;
	            // Insert image file name into database
	            $insert = mysqli_query($con,"INSERT INTO `prj_dpr_sitepic` (`project_name`,`site_name`,`site_pic`, `created_on`,`unique_id`,`status`) VALUES ('$project_name','$habitat','$insertFile','$created_on','$random','1')");
	            if($insert){
	                $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';
	                $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';
	                $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;
	                $statusMsg = "Files are uploaded successfully.".$errorMsg;
	            }else{
	                $statusMsg = "Sorry, there was an error uploading your file.";
	            }
	        }
			
	    } 
	 } 
	  else{
	         $statusMsg = 'Please select a file to upload.';
	     }

	     if($activity == 'Completed'){
	     	$material_name = mysqli_real_escape_string($con, $_POST['material_name'][$j]);
	        $consumption = mysqli_real_escape_string($con, $_POST['consumption'][$j]);
	        $uom = mysqli_real_escape_string($con, $_POST['uom'][$j]);
	        $quantity = mysqli_real_escape_string($con, $_POST['quantity'][$j]);
	        $quantity_actual = mysqli_real_escape_string($con, $_POST['quantity_actual'][$j]);
	        $damaged = mysqli_real_escape_string($con, $_POST['damaged'][$j]);
	        $variation = mysqli_real_escape_string($con, $_POST['variation'][$j]);
	        $variation_value = mysqli_real_escape_string($con, $_POST['variation_value'][$j]);

			$new_query = "INSERT INTO `prj_dpr_material` (`sub_work`,`material_name`, `consumption` , `uom`, `quantity`, `quantity_actual`, `damaged`, `variation`, `variation_value`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work','$material_name', '$consumption' , '$uom', '$quantity', '$quantity_actual', '$damaged', '$variation', '$variation_value', '$random', '1', '$created_on')"; 

	    	$new_sql = mysqli_query($con, $new_query);
	    	}
		}

		$issue = count($_POST['site_issue']);
		for($k=0; $k<$issue;$k++){

			$site_issue = mysqli_real_escape_string($con, $_POST['site_issue'][$k]);
			$issues = $_POST['issues'][$k];

			$new_issue = mysqli_query($con, "INSERT INTO `prj_dpr_site_issue` (`issues`,`site_issue`, `unique_id`, `status`, `created_on`) VALUES ('$issues', '$site_issue', '$random', '1', '$created_on') ");
		}

	}


	    $fuel_amount = mysqli_real_escape_string($con,$_POST['fuel_amount']);
		$distance_fuel = mysqli_real_escape_string($con,$_POST['distance_fuel']);
		$distance_from = mysqli_real_escape_string($con,$_POST['distance_from']);
		$distance_to = mysqli_real_escape_string($con,$_POST['distance_to']);
		$auto_amount = mysqli_real_escape_string($con,$_POST['auto_amount']);
		$distance_auto = mysqli_real_escape_string($con,$_POST['distance_auto']);
		$auto_distance_from = mysqli_real_escape_string($con,$_POST['auto_distance_from']);
		$auto_distance_to = mysqli_real_escape_string($con,$_POST['auto_distance_to']);
		$labour_no = mysqli_real_escape_string($con,$_POST['labour_no']);
		$labour_amount = mysqli_real_escape_string($con,$_POST['labour_amount']);
		$local_material_details = mysqli_real_escape_string($con,$_POST['local_material_details']);
		$local_material_qty = mysqli_real_escape_string($con,$_POST['local_material_qty']);
		$local_material_amt = mysqli_real_escape_string($con,$_POST['local_material_amt']);
		$file_name1 = $_FILES['local_material_file']['name'];
		$file_name2 = $_FILES['other_file']['name']; 
		$other_details = mysqli_real_escape_string($con,$_POST['other_details']);
		$other_amount = mysqli_real_escape_string($con,$_POST['other_amount']);

		$upl1 = move_uploaded_file($_FILES['local_material_file']['tmp_name'], 'local_material_receipt/'.$file_name1);
		$upl2 = move_uploaded_file($_FILES['other_file']['tmp_name'], 'other_receipt/'.$file_name2);

		$queryexp = "INSERT INTO `prj_dpr_expense` (`fuel_amount`,`distance_fuel`,`distance_from`,`distance_to`,`auto_amount`,`distance_auto`,`auto_distance_from`,`auto_distance_to`,`labour_no`,`labour_amount`,`local_material_details`,`local_material_qty`,`local_material_amt`,`local_material_file`,`other_details`,`other_amount`, `other_file`, `created_on`, `status`, `unique_id`) VALUES ('$fuel_amount','$distance_fuel','$distance_from','$distance_to','$auto_amount','$distance_auto','$auto_distance_from','$auto_distance_to','$labour_no','$labour_amount','$local_material_details','$local_material_qty','$local_material_amt', '$file_name1','$other_details','$other_amount', '$file_name2', '$created_on', '1', '$random')";

		$sqlexp = mysqli_query($con , $queryexp);

		$pm = count($_POST['pmid']);
		for($l=0;$l<$pm;$l++){

			$pmid = $_POST['pmid'][$l];

			$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
		}

	if ($sql) {
		$msg="Daily Progress Report Added Successfully.";
		//header( "refresh:2;url=view_report.php" );
	}
}
?>
<?php } ?>

<?php 
	$new_val = $_GET['value'];
	if($new_val == 'no'){ ?>
	
	<?php
		if(isset($_POST['dailysbmt'])) // Add query
{
		$report = $_SESSION['ERP_SESS_ID'];
		$reason = $_POST['reason'];
		$dpr_value = $_GET['value'];
		$created_on = date('Y-m-d H:i:s');
		$random = rand(100000,999999);

		$queryd = "INSERT INTO `prj_dpr_work` (`report_submit_by`, `reason`, `dpr_value`, `created_on`, `status`, `unique_id`) VALUES ('$report', '$reason', '$dpr_value', '$created_on', '1', '$random')";

		$sqld = mysqli_query($con , $queryd);

		$pmngr = count($_POST['pmid']);
		for($n=0;$n<$pmngr;$n++){

			$pmid = $_POST['pmid'][$n];

			$query = "INSERT INTO `prj_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";

			$sql = mysqli_query($con , $query);
		}

		$project_name = $_POST['project_name'];
		$insprj = mysqli_query($con, "INSERT INTO `prj_dpr_subwork` (`project_name`, `unique_id`, `status`, `created_on`) VALUES ('$project_name', '$random', '1', '$created_on') ");

		$fuel_amount = mysqli_real_escape_string($con,$_POST['fuel_amount']);
		$distance_fuel = mysqli_real_escape_string($con,$_POST['distance_fuel']);
		$distance_from = mysqli_real_escape_string($con,$_POST['distance_from']);
		$distance_to = mysqli_real_escape_string($con,$_POST['distance_to']);
		$auto_amount = mysqli_real_escape_string($con,$_POST['auto_amount']);
		$distance_auto = mysqli_real_escape_string($con,$_POST['distance_auto']);
		$auto_distance_from = mysqli_real_escape_string($con,$_POST['auto_distance_from']);
		$auto_distance_to = mysqli_real_escape_string($con,$_POST['auto_distance_to']);
		$labour_no = mysqli_real_escape_string($con,$_POST['labour_no']);
		$labour_amount = mysqli_real_escape_string($con,$_POST['labour_amount']);
		$local_material_details = mysqli_real_escape_string($con,$_POST['local_material_details']);
		$local_material_qty = mysqli_real_escape_string($con,$_POST['local_material_qty']);
		$local_material_amt = mysqli_real_escape_string($con,$_POST['local_material_amt']);
		$file_name1 = $_FILES['local_material_file']['name'];
		$file_name2 = $_FILES['other_file']['name']; 
		$other_details = mysqli_real_escape_string($con,$_POST['other_details']);
		$other_amount = mysqli_real_escape_string($con,$_POST['other_amount']);

		$upl1 = move_uploaded_file($_FILES['local_material_file']['tmp_name'], 'local_material_receipt/'.$file_name1);
		$upl2 = move_uploaded_file($_FILES['other_file']['tmp_name'], 'other_receipt/'.$file_name2);

		$queryexp = "INSERT INTO `prj_dpr_expense` (`fuel_amount`,`distance_fuel`,`distance_from`,`distance_to`,`auto_amount`,`distance_auto`,`auto_distance_from`,`auto_distance_to`,`labour_no`,`labour_amount`,`local_material_details`,`local_material_qty`,`local_material_amt`,`local_material_file`,`other_details`,`other_amount`, `other_file`, `created_on`, `status`, `unique_id`) VALUES ('$fuel_amount','$distance_fuel','$distance_from','$distance_to','$auto_amount','$distance_auto','$auto_distance_from','$auto_distance_to','$labour_no','$labour_amount','$local_material_details','$local_material_qty','$local_material_amt', '$file_name1','$other_details','$other_amount', '$file_name2', '$created_on', '1', '$random')";

		$sqlexp = mysqli_query($con , $queryexp);

		$pm = count($_POST['pmid']);
			for($l=0;$l<$pm;$l++){

				$pmid = $_POST['pmid'][$l];

				$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
			}

		if ($sql) {
			$msg="Daily Progress Report Added Successfully.";
			//header( "refresh:2;url=view_report.php" );
		}
} 
	?>


<?php } ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>



		<script>
		    $(document).ready(function() {
		      $("#project_name").change(function() { 
		        var project_id = $("#project_name").val();
		        // var url = "daily_progress_report.php";
		        //   	window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
        		// 	history.replaceState({},'',url+'?id='+project_id);
		        if(project_id != "") {
		          $.ajax({
		           url:"getpmid.php", 
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#pmid").html(resp);
		            }
		          });
		        } else {
		          $("#pmid").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".fieldapp"); //Fields wrapper
    var add_button      = $(".add"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-3"><div class="form-group"><select name="issues[]" id="issues" class="form-control" required><option value="">Select Issue</option><option value="vendor">Vendor</option><option value="supply">Supply</option><option value="internal">Internal</option><option value="fundclient">Fund Client</option><option value="quality">Quality</option><option value="manpower">Manpower</option><option value="labour">Labour</option><option value="localotherissue">Local Other Issue</option><option value="noissue">No Issue</option></select></div></div><div class="col-lg-4"><div class="form-group"><textarea name="site_issue[]" id="site_issue" placeholder="Enter Site Issue" class="form-control" required></textarea></div></div><button id="remove_field" class="btn btn-danger btn-xs remove_field" style="margin-top:10px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.append').remove(); x--;
    });
});
	
</script>

<?php
	$report_id = $_SESSION['ERP_SESS_ID'];
	//$sit_id = $_GET['unique_id'];
	$sel = "SELECT DISTINCT y.`pname`,y.`id` as prid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z  WHERE z.`company_supervisor`= $report_id AND z.`project_id` = x.`id` AND x.`project_name` = y.`id` ";
	$res = mysqli_query($con,$sel); 
					
?>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".newAdd"); //Fields wrapper
    var add_button      = $(".adds"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
	var z = 0;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			z++;
			
           $(wrapper).append('<div class="col-lg-12 appends" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;margin-top:25px;"><div class="col-lg-2"><div class="form-group"><label for="project_name">Cost Center</label><select name="project_name[]" id="project_name'+y+'" class="form-control" required><option value="">Select Cost Center</option><?php while($row=mysqli_fetch_array($res)){echo '<option value="' . $row['prid'] .'">' . $row['pname'].'</option>';}?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="sub_project">Sub Project</label><select name="sub_project[]" id="sub_project'+y+'" class="form-control"><option value="">Select Sub Project</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="district">District Name</label><select name="did[]" id="did'+y+'" class="form-control" required><option value="">Select District</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="bid">Block Name</label><select name="bid[]" id="bid'+y+'" class="form-control" required><option value="">Select Block</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="gid">Gram Panchayat</label><select name="gid[]" id="gid'+y+'" class="form-control" required><option value="">Select Grampanchayat</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vid">Village Name</label><select name="vid[]" id="vid'+y+'" class="form-control" required><option value="">Select Village</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="habitat">Site / Habitat Name</label><select name="habitat[]" id="habitat'+y+'" class="form-control" required><option value="">Select Habitat</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="site_pic">Site Picture</label><input type="file" name="site_pic'+z+'[]" id="site_pic" class="form-control-file" multiple></div></div><div id="pmid"></div><div class="col-lg-2" id="sub_work_block'+y+'"><div class="form-group"> <label for="sub_work">Sub Work</label> <select name="sub_work[]" id="sub_work'+y+'" class="form-control" required><option value="">Select Sub Work</option> </select></div></div><div class="col-lg-2" id="vendor_name_block'+y+'"><div class="form-group"> <label for="vendor_name">Vendor Name</label> <select name="vendor_name[]" id="vendor_name'+y+'" class="form-control" required><option value="">Select Vendor</option> </select></div></div><div id="vendor_block"><div class="col-lg-2"><div class="form-group"> <label for="no_of_labour">No of Labours Used</label> <input type="text" name="no_of_labour[]" id="no_of_labour" class="form-control" required placeholder="Enter No of Labour"></div></div><div class="col-lg-2"><div class="form-group"> <label for="compl_vendor">Site Completed</label> <input type="text" name="compl_vendor[]" id="compl_vendor" class="form-control" required placeholder="Enter No of Site Completed"></div></div></div><div class="col-lg-2"><div class="form-group"> <label for="work_value">Value</label> <input type="text" name="work_value[]" id="work_value" class="form-control" placeholder="Enter Total Value" required></div></div><div class="col-lg-2"><div class="form-group"> <label for="work_percent">Percent of Work</label> <input type="text" name="work_percent[]" id="work_percent" class="form-control" placeholder="Enter Percent Of Work" required></div></div><div class="col-lg-2"><div class="form-group"> <label for="activity">Achievement</label> <select name="activity[]" id="activity'+y+'" class="form-control" required><option value="">Select</option><option value="Completed">Completed</option><option value="Partial">Partial</option> </select></div></div><div class="col-lg-2"><div class="form-group"><label for="work_remark">Remarks</label><textarea name="work_remark[]" id="work_remark" class="form-control" style="width: 300px;"></textarea></div></div><button id="remove_fields" class="btn btn-xs btn-danger" style="float:right;">X</button><div id="matid'+y+'"></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

		
    //$(document).ready(function() {
      $("#adds").click(function() {
      	var m = y-1;
      	$("#project_name"+m).change(function(){

	      	var sup_id = '<?php echo $report_id; ?>'
	      	//alert(sup_id);
	      	//alert(y);
	      	//alert(m);
	        var prj_id = $("#project_name"+m).val();
	        //alert(prj_id);

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_district.php",
	            data:{p_id:prj_id, sid:sup_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#did"+m).html(resp);
	            }
	          });
	        }

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_block.php",
	            data:{p_id:prj_id, sid:sup_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#bid"+m).html(resp);
	            }
	          });
	        }

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_gp.php",
	            data:{p_id:prj_id, sid:sup_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#gid"+m).html(resp);
	            }
	          });
	        }

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_vil.php",
	            data:{p_id:prj_id, sid:sup_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#vid"+m).html(resp);
	            }
	          });
	        }

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_habitat.php",
	            data:{p_id:prj_id, sid:sup_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#habitat"+m).html(resp);
	            }
	          });
	        }

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_site.php",
	            data:{p_id:prj_id, sid:sup_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#site_name"+m).html(resp);
	            }
	          });
	        }

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_subwork.php",
	            data:{p_id:prj_id, sid:sup_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#sub_work"+m).html(resp);
	            }
	          });
	        }

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_vendor.php",
	            data:{p_id:prj_id, sid:sup_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#vendor_name"+m).html(resp);
	            }
	          });
	        }

	        //$("#project_name"+m).change(function() { 
		        var p_id = $(this).val();
		        if(p_id != "") {
		          $.ajax({
		            url:"getsp.php",
		            data:{prid:p_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#sub_project"+m).html(resp);
		            }
		          });
		        }
		    //});
      	})
      });

      $("#adds").click(function() {
      	var z = y-1;
		      $("#activity"+z).change(function() { 
		      	//alert("HELLO");
		        var activity_name = $("#activity"+z).val();
				//alert(activity_name);
				//var site_name = $("[id='site_name']").val();
		        var sub_id = $("#sub_work"+z).val();
		      	var url = "daily_progress_report.php?value=yes";

				window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
		       	history.replaceState({},'',url+'&id='+sub_id);

		        if(activity_name == "Completed") {
		          $.ajax({
		            url:"getmaterial.php",
		            data:{s_id:sub_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#matid"+z).html(resp);
		            }
		          });
		        }
		      });
		    });
      y++;
    //});

    });
   
    $(wrapper).on("click","#remove_fields", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.appends').remove(); x--;
    });
});
	
</script>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#dailysbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var did = $("#did").val();
	var bid = $("#bid").val();
	var gid = $("#gid").val();
	var vid = $("#vid").val();
	var habitat = $("#habitat").val();
	//var site_name = $("#site_name").val();
	//var site_pic = $("#site_pic").val();
	var sub_work = $("#sub_work").val();
	var vendor_name = $("#vendor_name").val();
	var work_value = $("#work_value").val();
	var work_percent = $("#work_percent").val();
	var activity = $("#activity").val();
	var issues = $("#issues").val();
	var site_issue = $("#site_issue").val();
	var remarks = $("#remarks").val();
	

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Cost Center");
	$('#project_name').focus();
	return false;
	}
	else if( did ==''){
	$('#project_name').css("border","1px solid #D3D3D3");

	$('#did').css("border","2px solid #ec1313");
	alert("Select District");
	$('#did').focus();
	return false;
	}
	else if( bid ==''){
	$('#project_name,#did').css("border","1px solid #D3D3D3");

	$('#bid').css("border","2px solid #ec1313");
	alert("Select Block");
	$('#bid').focus();
	return false;
	}
	else if( gid ==''){
	$('#project_name,#did,#bid').css("border","1px solid #D3D3D3");

	$('#gid').css("border","2px solid #ec1313");
	alert("Select Grampanchayat");
	$('#gid').focus();
	return false;
	}
	else if( vid ==''){
	$('#project_name,#did,#bid,#gid').css("border","1px solid #D3D3D3");

	$('#vid').css("border","2px solid #ec1313");
	alert("Select Village");
	$('#vid').focus();
	return false;
	}
	else if( habitat ==''){
	$('#project_name,#did,#bid,#gid,#vid').css("border","1px solid #D3D3D3");

	$('#habitat').css("border","2px solid #ec1313");
	alert("Select Habitat");
	$('#habitat').focus();
	return false;
	}
	// else if( site_name ==''){
	// $('#project_name,#did,#bid,#gid,#vid,#habitat').css("border","1px solid #D3D3D3");

	// $('#site_name').css("border","2px solid #ec1313");
	// alert("Select Site Name");
	// $('#site_name').focus();
	// return false;
	// }
	// else if( site_pic ==''){
	// $('#project_name,#did,#bid,#gid,#vid,#habitat,#site_name').css("border","1px solid #D3D3D3");

	// $('#site_pic').css("border","2px solid #ec1313");
	// alert("Select Site Picture");
	// $('#site_pic').focus();
	// return false;
	// }
	else if( sub_work ==''){
	$('#project_name,#did,#bid,#gid,#vid,#habitat').css("border","1px solid #D3D3D3");

	$('#sub_work').css("border","2px solid #ec1313");
	alert("Select Sub Work");
	$('#sub_work').focus();
	return false;
	}
	else if( vendor_name ==''){
	$('#project_name,#did,#bid,#gid,#vid,#habitat,#sub_work').css("border","1px solid #D3D3D3");

	$('#vendor_name').css("border","2px solid #ec1313");
	alert("Select Vendor");
	$('#vendor_name').focus();
	return false;
	}
	else if( work_value ==''){
	$('#project_name,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name').css("border","1px solid #D3D3D3");

	$('#work_value').css("border","2px solid #ec1313");
	alert("Enter Work Value");
	$('#work_value').focus();
	return false;
	}
	else if( work_percent ==''){
	$('#project_name,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_value').css("border","1px solid #D3D3D3");

	$('#work_percent').css("border","2px solid #ec1313");
	alert("Enter Work Percent");
	$('#work_percent').focus();
	return false;
	}
	else if( activity ==''){
	$('#project_name,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_value,#work_percent').css("border","1px solid #D3D3D3");

	$('#activity').css("border","2px solid #ec1313");
	alert("Select Achievement");
	$('#activity').focus();
	return false;
	}
	else if( issues ==''){
	$('#project_name,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_value,#work_percent,#activity').css("border","1px solid #D3D3D3");

	$('#issues').css("border","2px solid #ec1313");
	alert("Select Type of Issue");
	$('#issues').focus();
	return false;
	}
	else if( site_issue ==''){
	$('#project_name,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_value,#work_percent,#activity,#issues').css("border","1px solid #D3D3D3");

	$('#site_issue').css("border","2px solid #ec1313");
	alert("Enter Issues");
	$('#site_issue').focus();
	return false;
	}
	else if( remarks ==''){
	$('#project_name,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_value,#work_percent,#activity,#issues,#site_issue').css("border","1px solid #D3D3D3");

	$('#remarks').css("border","2px solid #ec1313");
	alert("Enter Remarks");
	$('#remarks').focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('#site_pic').change(function(){
      var fp = $("#site_pic");
      var lg = fp[0].files.length; // get length
      var items = fp[0].files;
      var fileSize = 0;
       
      if (lg > 0) {
        for (var i = 0; i < lg; i++) {
          fileSize = fileSize+items[i].size; // get file size
        }
        if(fileSize > 600000) {
          alert('Image size must not be more than 600 KB');
          $('#site_pic').val('');
        }
      }
    });
  });
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
      	var sup_id = '<?php echo $report_id; ?>'
      	//alert(sup_id);
        var prj_id = $(this).val();
        
        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_district.php",
            data:{p_id:prj_id, sid:sup_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#did").html(resp);
            }
          });
        }

        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_block.php",
            data:{p_id:prj_id, sid:sup_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#bid").html(resp);
            }
          });
        }

        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_gp.php",
            data:{p_id:prj_id, sid:sup_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#gid").html(resp);
            }
          });
        }

        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_vil.php",
            data:{p_id:prj_id, sid:sup_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vid").html(resp);
            }
          });
        }

        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_habitat.php",
            data:{p_id:prj_id, sid:sup_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#habitat").html(resp);
            }
          });
        }

        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_site.php",
            data:{p_id:prj_id, sid:sup_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#site_name").html(resp);
            }
          });
        }

        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_subwork.php",
            data:{p_id:prj_id, sid:sup_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_work").html(resp);
            }
          });
        }

        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_vendor.php",
            data:{p_id:prj_id, sid:sup_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vendor_name").html(resp);
            }
          });
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getsp.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_project").html(resp);
            }
          });
        } else {
          $("#sub_project").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the daily report.</span><br>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
					<legend><h5><b>Work Details</b></h5></legend>
				</fieldset>

				<?php
					$report_id = $_SESSION['ERP_SESS_ID'];
					//$sit_id = $_GET['unique_id'];
					$sel = "SELECT DISTINCT y.`pname`,y.`id` as prid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z  WHERE z.`company_supervisor`= $report_id AND z.`project_id` = x.`id` AND x.`project_name` = y.`id` ";
					$res = mysqli_query($con,$sel); 
					
				?>

				<?php 
					$new = $_GET['value'];
					if($new == 'yes'){
				?>

				<div class="newAdd">
					<div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;">

				<!-- <div class="col-lg-12"> -->
					<div class="col-lg-2">
						<div class="form-group">
							<label for="project_name">Cost Center</label>
							<select name="project_name[]" id="project_name" class="form-control">
								<option value="">Select Cost Center</option>
								<?php  
									while($row = mysqli_fetch_array($res)){
										echo "<option value='" . $row['prid'] ."'>" . $row['pname']."</option>";
									}
								 ?>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="sub_project">Sub Project</label>
							<select name="sub_project[]" id="sub_project" class="form-control">
								<option value="">Select Sub Project</option>
								
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="did">District Name</label>
							<select name="did[]" id="did" class="form-control">
								<option value="">Select District</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="bid">Block Name</label>
							<select name="bid[]" id="bid" class="form-control">
								<option value="">Select Block</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="gid">Gram Panchayat</label>
							<select name="gid[]" id="gid" class="form-control">
								<option value="">Select Grampanchayat</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="vid">Village Name</label>
							<select name="vid[]" id="vid" class="form-control">
								<option value="">Select Village</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="habitat">Site / Habitat Name</label>
							<select name="habitat[]" id="habitat" class="form-control">
								<option value="">Select Habitat</option>
							</select>
						</div>
					</div>
				<!-- </div> -->

				<!-- <div class="col-lg-12"> -->
					<!-- <div class="col-lg-2">
						<div class="form-group">
							<label for="site_name">Site Name</label>
							<select name="site_name[]" id="site_name" class="form-control">
								<option value="">Select Site Name</option>
							</select>
						</div>
					</div> -->
					<div class="col-lg-2">
						<div class="form-group">
							<label for="site_pic">Site Picture</label>
							<?php $i = 0; ?>
							<input type="file" name="site_pic<?php echo $i; ?>[]" id="site_pic" class="form-control-file" multiple>
						</div>
					</div>
					<div id="pmid">
						
					</div>
				<!-- </div> -->

<script>
		    $(document).ready(function() {
		      $("#activity").change(function() { 
		      	//alert("HELLO");
		        var activity_name = $("[id='activity']").val();
//alert(activity_name);
				//var site_name = $("[id='site_name']").val();
		        var sub_id = $("[id='sub_work']").val();
		      	var url = "daily_progress_report.php?value=yes";

				window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
		       	history.replaceState({},'',url+'&id='+sub_id);

		        if(activity_name == "Completed") {
		          $.ajax({
		            url:"getmaterial.php",
		            data:{s_id:sub_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("[id='matid']").html(resp);
		            }
		          });
		        } else{
		        	$("#mat_id").hide();
		        }
		      });
		    });
		</script>

				
					
					<div class="col-lg-2" id="sub_work_block">
						<div class="form-group">
							<label for="sub_work">Sub Work</label>
							<select name="sub_work[]" id="sub_work" class="form-control">
								<option value="">Select Sub Work</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="vendor_name_block">
						<div class="form-group">
							<label for="vendor_name">Vendor Name</label>
							<select name="vendor_name[]" id="vendor_name" class="form-control">
								<option value="">Select Vendor</option>
							</select>
						</div>
					</div>
					<div id="vendor_block">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="no_of_labour">No of Labour Used</label>
								<input type="text" name="no_of_labour[]" id="no_of_labour" class="form-control" placeholder="Enter No of Labour">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="compl_vendor">Site Completed</label>
								<input type="text" name="compl_vendor[]" id="compl_vendor" class="form-control" placeholder="Enter No of Site Completed">
							</div>
						</div>
					</div>
				
					<div class="col-lg-2">
						<div class="form-group">
							<label for="work_value">Value</label>
							<input type="text" name="work_value[]" id="work_value" class="form-control" placeholder="Enter Total  Value">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="work_percent">Percent of Work</label>
							<input type="text" name="work_percent[]" id="work_percent" class="form-control" placeholder="Enter Percent Of Work">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="activity">Achievement</label>
							<select name="activity[]" id="activity" class="form-control">
								<option value="">Select</option>
								<option value="Completed">Completed</option>
								<option value="Partial">Partial</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="work_remark">Remarks</label>
							<textarea name="work_remark[]" id="work_remark" class="form-control" style="width: 300px;"></textarea>
						</div>
					</div>
					<div class="col-lg-2" style="margin-top: 25px;float: right;">
						<div class="form-group" id="adds">
							<button id="addrem" class="btn btn-xs btn-primary adds">+</button>
						</div>
					</div>
					<div id="matid">
					<!-- <fieldset>
						<legend><h5><b>Material Consumption</b></h5></legend>
					</fieldset> -->
				</div>
				</div><br>

				</div>

				

				<div class="fieldapp">
					<div class="col-lg-12" style="margin-top: 55px;">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="site_issue">Issues</label>
								<select name="issues[]" id="issues" class="form-control">
									<option value="">Select Issue</option>
									<option value="vendor">Vendor</option>
									<option value="supply">Supply</option>
									<option value="internal">Internal</option>
									<option value="fundclient">Fund Client</option>
									<option value="quality">Quality</option>
									<option value="manpower">Manpower</option>
									<option value="labour">Labour</option>
									<option value="localotherissue">Local Other Issue</option>
									<option value="noissue">No Issue</option>
								</select>
							</div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
								<label for="site_issue">Enter Issue</label>
								<textarea name="site_issue[]" id="site_issue" placeholder="Enter Site Issue" class="form-control" required></textarea>
							</div>
						</div>
						<div class="col-lg-2" style="margin-top: 25px;">
							<div class="form-group" id="add">
								<button id="addrem" class="btn btn-xs btn-primary add">+</button>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<fieldset>
						<legend><h5><b>Expenses</b></h5></legend>
					</fieldset>
					<h5 style="text-decoration: underline;">Fuel</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="fuel_amount">Amount</label>
							<input type="text" class="form-control" name="fuel_amount" id="fuel_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_fuel">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_fuel" id="distance_fuel" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_from" id="distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_to" id="distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Auto</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="auto_amount">Amount</label>
							<input type="text" class="form-control" name="auto_amount" id="auto_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_auto">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_auto" id="distance_auto" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_from" id="auto_distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_to" id="auto_distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Labour</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_no">Quantity</label>
							<input type="text" class="form-control" name="labour_no" id="labour_no" placeholder="in Nos">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_amount">Amount</label>
							<input type="text" class="form-control" name="labour_amount" id="labour_amount" placeholder="Amount">
						</div>	
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Local Material Purchase</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_details">Details</label>
							<textarea name="local_material_details" id="local_material_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_qty">Quantity</label>
							<input type="text" class="form-control" name="local_material_qty" id="local_material_qty" placeholder="in Nos">
						</div>	
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_amt">Amount</label>
							<input type="text" class="form-control" name="local_material_amt" id="local_material_amt" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_file">Attach File</label>
							<input type="file" class="form-control-file" name="local_material_file" id="local_material_file">
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Others</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_details">Details</label>
							<textarea name="other_details" id="other_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_amount">Amount</label>
							<input type="text" class="form-control" name="other_amount" id="other_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_file">Attach File</label>
							<input type="file" class="form-control-file" name="other_file" id="other_file">
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<fieldset>
						<legend><h5><b>Remarks</b></h5></legend>
					</fieldset>
					<div class="col-lg-6">
						<div class="form-group">
							<label for="remarks">Employee Remarks</label>
							<textarea name="remarks" id="remarks" class="form-control" placeholder="Mention your remarks"></textarea>
						</div>
					</div>
				</div>
			<?php } ?>

					<?php
					$new = $_GET['value'];
					if ($new == 'no') { ?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="project_name">Cost Center</label>
								<select name="project_name" id="project_name" class="form-control" required>
									<option value="">Select Cost Center</option>
									<?php  
										while($row = mysqli_fetch_array($res)){
											echo "<option value='" . $row['prid'] ."'>" . $row['pname']."</option>";
										}
									 ?>
								</select>
							</div>
						</div>
					
						<div class="col-lg-2">
							<div class="form-group">
								<label for="reason">Enter Reason</label>
								<textarea name="reason" id="reason" placeholder="Enter Reason" class="form-control" style="width: 300px;" required></textarea>
							</div>
						</div>
						<div id="pmid">
						
						</div>

						<div class="col-lg-12">
					<fieldset>
						<legend><h5><b>Expenses</b></h5></legend>
					</fieldset>
					<h5 style="text-decoration: underline;">Fuel</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="fuel_amount">Amount</label>
							<input type="text" class="form-control" name="fuel_amount" id="fuel_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_fuel">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_fuel" id="distance_fuel" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_from" id="distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_to" id="distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Auto</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="auto_amount">Amount</label>
							<input type="text" class="form-control" name="auto_amount" id="auto_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_auto">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_auto" id="distance_auto" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_from" id="auto_distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_to" id="auto_distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Labour</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_no">Quantity</label>
							<input type="text" class="form-control" name="labour_no" id="labour_no" placeholder="in Nos">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_amount">Amount</label>
							<input type="text" class="form-control" name="labour_amount" id="labour_amount" placeholder="Amount">
						</div>	
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Local Material Purchase</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_details">Details</label>
							<textarea name="local_material_details" id="local_material_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_qty">Quantity</label>
							<input type="text" class="form-control" name="local_material_qty" id="local_material_qty" placeholder="in Nos">
						</div>	
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_amt">Amount</label>
							<input type="text" class="form-control" name="local_material_amt" id="local_material_amt" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_file">Attach File</label>
							<input type="file" class="form-control-file" name="local_material_file" id="local_material_file">
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Others</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_details">Details</label>
							<textarea name="other_details" id="other_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_amount">Amount</label>
							<input type="text" class="form-control" name="other_amount" id="other_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_file">Attach File</label>
							<input type="file" class="form-control-file" name="other_file" id="other_file">
						</div>
					</div>
				</div>
					<?php } ?>

				<div class="col-lg-12">
				   <input type="submit" name="dailysbmt" id="dailysbmt"
				   value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <!-- Check both the address same as billing_details -->

		<!-- <script>
           	$(document).ready(function(){
			    //group add limit
			    var maxGroup = 10;
			    
			    //add more fields group
			    $(".add").click(function(){
			        if($('body').find('.fieldGroup').length < maxGroup){
			            var fieldHTML = '<div class="col-lg-12 fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
			            $('body').find('.fieldGroup:last').after(fieldHTML);
			        }else{
			            alert('Maximum '+maxGroup+' groups are allowed.');
			        }
			    });
			    
			    //remove fields group
			    $("body").on("click",".remove",function(){ 
			        $(this).parents(".fieldGroup").remove();
			    });
			});
		</script> -->

        <script>
 $(function() 
 { 
      $( "#datepicker" ).datepicker({
      changeMonth:true,
      changeYear:true,
      yearRange:"-100:+0",
      dateFormat:"dd MM yy"
     });
 });
</script>

<!-- <script>
	$(document).ready(function(){
  $("#addDays").click(function(event){
    event.preventDefault();
  });
});
</script>  -->

    </body>
</html>
