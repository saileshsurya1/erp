<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['bomsbmt'])) // Add query
{
	$id = $_GET['id'];
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	$sub_project = $_POST['sub_project'];
	// $site_name = $_POST['site_name'];
	$profit = $_POST['profit'];
	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");


    if($_FILES['tender_file']['name']!= ''){
    	$fname = pathinfo($_FILES['tender_file']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    	
    	$exto = pathinfo($_FILES['tender_file']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    	
		$file_name = $fname.'-'.time().date("Ymdhis").'.'.$exto;

		$faupl = move_uploaded_file($_FILES["tender_file"]["tmp_name"], 'tender/'.$file_name);
		
    }else{
    	$file_name = "";
    }

	$query = "INSERT INTO `prj_bill_material` (`project_name`, `sub_id`, `profit`, `tender_file` , `created_on`, `status`, `unique_id`) VALUES ('$id', '$sub_project', '$profit', '$file_name', '$created_on', '1', '$random')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$materials = count($_POST['material_name']);
		for($i=0; $i < $materials ; $i++) { 

	        $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
			$uom = $_POST['uom'][$i];
			$qty = $_POST['qty'][$i];
			$sub_work = $_POST['sub_work'][$i];
			$sub_work_new = $_POST['sub_work_new'][$i];
			$consumption = $_POST['consumption'][$i];
			$tech_spec = $_POST['tech_spec'][$i];
			$tech_req = $_POST['tech_req'][$i];
			$process_time = $_POST['process_time'][$i];
			$process_time_to = $_POST['process_time_to'][$i];
			$transport_time = $_POST['transport_time'][$i];
			$lead_time = $_POST['lead_time'][$i];

			$new_query = "INSERT INTO `prj_material_info` (`material_name`, `uom`, `qty`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`,`sub_work`, `sub_work_new`, `consumption`,`tech_spec`,`tech_req`,`process_time`,`process_time_to`,`transport_time`, `lead_time`) VALUES ('$material_name', '$uom', '$qty', '$id', '$sub_project', '$random', '1', '$created_on','$sub_work', '$sub_work_new', '$consumption','$tech_spec','$tech_req','$process_time','$process_time_to','$transport_time', '$lead_time')"; 

	    	$new_sql = mysqli_query($con, $new_query);
		}

		$lbr = count($_POST['work']);
		for ($j=0; $j < $lbr; $j++) { 
			
			$work = $_POST['work'][$j];
			$sub_work_lbr = $_POST['sub_work_lbr'][$j];
			$sub_work_supply = $_POST['sub_work_supply'][$j];
			$vendor_uom = $_POST['vendor_uom'][$j];
			$vendor_qty = $_POST['vendor_qty'][$j];
			$vendor_rate = $_POST['vendor_rate'][$j];
			$vendor_total = $_POST['vendor_total'][$j];

			$ins_labour = mysqli_query($con,"INSERT INTO `prj_bom_labour` (`work`, `sub_work_lbr`, `sub_work_supply`, `vendor_uom`, `vendor_qty`, `vendor_rate`, `vendor_total`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$work', '$sub_work_lbr', '$sub_work_supply', '$vendor_uom', '$vendor_qty', '$vendor_rate', '$vendor_total', '$id', '$sub_project', '$random', '1', '$created_on') ");
		}

		$site_transport_percent = $_POST['site_transport_percent'];
		$site_transport_amount = $_POST['site_transport_amount'];
		$dept_comision_percent = $_POST['dept_comision_percent'];
		$dept_comision_amount = $_POST['dept_comision_amount'];
		$tds_it_percent = $_POST['tds_it_percent'];
		$tds_it_amount = $_POST['tds_it_amount'];
		$gst_percent_other = $_POST['gst_percent_other'];
		$gst_amount = $_POST['gst_amount'];
		$management_exp_percent = $_POST['management_exp_percent'];
		$management_exp_amount = $_POST['management_exp_amount'];
		$security_deposit_percent = $_POST['security_deposit_percent'];
		$security_deposit_amount = $_POST['security_deposit_amount'];

		$ins_deduction = mysqli_query($con,"INSERT INTO `prj_bom_deduction` (`project_id`, `sub_id`,`site_transport_percent`,`site_transport_amount`,`dept_comision_percent`,`dept_comision_amount`,`tds_it_percent`,`tds_it_amount`,`gst_percent_other`,`gst_amount`,`management_exp_percent`,`management_exp_amount`,`security_deposit_percent`,`security_deposit_amount`,`unique_id`, `status`, `created_on`) VALUES ('$id', '$sub_project','$site_transport_percent','$site_transport_amount','$dept_comision_percent','$dept_comision_amount','$tds_it_percent','$tds_it_amount','$gst_percent_other','$gst_amount','$management_exp_percent','$management_exp_amount','$security_deposit_percent','$security_deposit_amount','$random', '1', '$created_on') ");
	}

	if ($sql) {
		$msg="BOM Details Added Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php
if(isset($_POST['upbomsbmt'])) // Add query
{
	$idt = $_GET['mat_id'];
	$bomf = mysqli_query($con,"SELECT * FROM `prj_material_info` WHERE `project_id` = '$idt' AND status = '1' ");
	$ftbom = mysqli_num_rows($bomf);

	$delete2 = mysqli_query($con, "DELETE FROM `prj_material_info` WHERE `project_id` = '$_GET[mat_id]'");
	$delete3 = mysqli_query($con, "DELETE FROM `prj_bom_labour` WHERE `project_id` = '$_GET[mat_id]'");
	$delete4 = mysqli_query($con, "DELETE FROM `prj_bom_deduction` WHERE `project_id` = '$_GET[mat_id]'");

	$id = $_GET['mat_id'];
	$sub_project = $_POST['sub_project'];
	$profit = $_POST['profit'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uniid'];

	if(isset($_POST['tender_file_u'])!='' && $_FILES['tender_file']['name']== FALSE) //For File update with existing value
        {
        	$file_name = $_POST['tender_file_u']; // hidden value
        }

	else if($_FILES['tender_file']['name'] != ''){

		$fname = pathinfo($_FILES['tender_file']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    	
    	$exto = pathinfo($_FILES['tender_file']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    	
		$file_name = $fname.'-'.time().date("Ymdhis").'.'.$exto;

		$faupl = move_uploaded_file($_FILES["tender_file"]["tmp_name"], 'tender/'.$file_name);
    }else{
    	$file_name = "";
    }

	$materialbom = count($_POST['material_name']);

	if($materialbom > $ftbom){
		$pr_sts = '0';
	}else{
		$pr_sts = '1';
	}

	$query = "UPDATE `prj_bill_material` SET `project_name`='$id',`sub_id`='$sub_project',`profit`='$profit', `tender_file` = '$file_name', `purchase_status`='0',`first_aprv_status`='0', `first_aprv_by`='', `second_aprv_status`='0',`second_aprv_by`='', `unique_id`='$random',`created_on`='$created_on',`status`='1' WHERE `project_name` = $id";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$materials = count($_POST['material_name']);
		for($i=0; $i < $materials ; $i++) { 

	        $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
	        $supplier_edit = $_POST['supplier_edit'][$i];
	        $bom_tat = $_POST['bom_tat'][$i];
	        $bom_kit = $_POST['bom_kit'][$i];
	        $bom_item_no = $_POST['bom_item_no'][$i];
	        $bom_part_no = $_POST['bom_part_no'][$i];
	        $update_status = $_POST['update_status'][$i];
			$uom = $_POST['uom'][$i];
			$qty = $_POST['qty'][$i];
			$per_pc = $_POST['per_pc_edit'][$i];
			$total_pc = $_POST['total_pc_edit'][$i];
			$gst_percent = $_POST['gst_percent_edit'][$i];
			$gst_value = $_POST['gst_value_edit'][$i];
			$total_amount = $_POST['total_amount_edit'][$i];
			$sub_work = $_POST['sub_work'][$i];
			$sub_work_new = $_POST['sub_work_new'][$i];
			$consumption = $_POST['consumption'][$i];
			$tech_spec = $_POST['tech_spec'][$i];
			$tech_req = $_POST['tech_req'][$i];
			$process_time = $_POST['process_time'][$i];
			$process_time_to = $_POST['process_time_to'][$i];
			$transport_time = $_POST['transport_time'][$i];
			$lead_time = $_POST['lead_time'][$i];
    		

			$new_query = "INSERT INTO `prj_material_info` (`bom_tat`, `bom_kit`, `bom_item_no`, `bom_part_no`, `material_name`, `supplier`, `uom`, `qty`, `per_pc`, `total_pc`, `gst_percent`, `gst_value`, `total_amount`, `project_id`, `sub_id`, `unique_id`, `status`, `update_status`, `created_on`,`sub_work`, `sub_work_new`, `consumption`,`tech_spec`,`tech_req`,`process_time`,`process_time_to`,`transport_time`, `lead_time`) VALUES ('$bom_tat','$bom_kit', '$bom_item_no', '$bom_part_no', '$material_name', '$supplier_edit', '$uom', '$qty', '$per_pc', '$total_pc', '$gst_percent', '$gst_value', '$total_amount', '$id', '$sub_project', '$random', '1', '$update_status', '$created_on','$sub_work', '$sub_work_new', '$consumption','$tech_spec','$tech_req','$process_time','$process_time_to','$transport_time', '$lead_time' )"; 

	    	$new_sql = mysqli_query($con, $new_query);
		}

		$lbr = count($_POST['work']);
		for ($j=0; $j < $lbr; $j++) { 
			
			$work = $_POST['work'][$j];
			$sub_work_lbr = $_POST['sub_work_lbr'][$j];
			$sub_work_supply = $_POST['sub_work_supply'][$j];
			$vendor_uom = $_POST['vendor_uom'][$j];
			$vendor_qty = $_POST['vendor_qty'][$j];
			$vendor_rate = $_POST['vendor_rate'][$j];
			$vendor_total = $_POST['vendor_total'][$j];

			$ins_labour = mysqli_query($con,"INSERT INTO `prj_bom_labour` (`work`, `sub_work_lbr`, `sub_work_supply`, `vendor_uom`, `vendor_qty`, `vendor_rate`, `vendor_total`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$work', '$sub_work_lbr', '$sub_work_supply', '$vendor_uom', '$vendor_qty', '$vendor_rate', '$vendor_total', '$id', '$sub_project', '$random', '1', '$created_on') ");
		}

		$site_transport_percent = $_POST['site_transport_percent'];
		$site_transport_amount = $_POST['site_transport_amount'];
		$dept_comision_percent = $_POST['dept_comision_percent'];
		$dept_comision_amount = $_POST['dept_comision_amount'];
		$tds_it_percent = $_POST['tds_it_percent'];
		$tds_it_amount = $_POST['tds_it_amount'];
		$gst_percent_other = $_POST['gst_percent_other'];
		$gst_amount = $_POST['gst_amount'];
		$management_exp_percent = $_POST['management_exp_percent'];
		$management_exp_amount = $_POST['management_exp_amount'];
		$security_deposit_percent = $_POST['security_deposit_percent'];
		$security_deposit_amount = $_POST['security_deposit_amount'];

		$ins_deduction = mysqli_query($con,"INSERT INTO `prj_bom_deduction` (`project_id`, `sub_id`,`site_transport_percent`,`site_transport_amount`,`dept_comision_percent`,`dept_comision_amount`,`tds_it_percent`,`tds_it_amount`,`gst_percent_other`,`gst_amount`,`management_exp_percent`,`management_exp_amount`,`security_deposit_percent`,`security_deposit_amount`,`unique_id`, `status`, `created_on`) VALUES ('$id', '$sub_project','$site_transport_percent','$site_transport_amount','$dept_comision_percent','$dept_comision_amount','$tds_it_percent','$tds_it_amount','$gst_percent_other','$gst_amount','$management_exp_percent','$management_exp_amount','$security_deposit_percent','$security_deposit_amount','$random', '1', '$created_on') ");
	}

	if ($sql) {
		$msg="BOM Details Updated Successfully.";
		//header( "refresh:2;url=vw_order.php?id=$idt" ); ?>

<script type="text/javascript">
	setTimeout(function(){location.href="vw_order.php?id=<?php echo $idt ?>"} , 3000);
</script>


<?php	}
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Bill Of Material : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
			h5{
				color: black;
				font-weight: 600;
			}
		</style>
		<!-- <script>
		  $(document).ready(function () {
		      $('#material_name').selectize({
		          sortField: 'text'
		      });
		  });
		</script> -->
		
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<script>
    $(document).ready(function() {
      $("[id='material_name']").change(function() { 
        var material_id = $(this).val();
        if(material_id != "") {
          $.ajax({
            url:"getuomnew.php",
            data:{m_id:material_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("[id='uom']").val(resp);
            }
          });
        }
      });
    });
</script>

<?php $sel = "SELECT * from prj_material WHERE status= '1'"; 
	$res = mysqli_query($con,$sel); 
?>
<?php
	$sels = "SELECT * from prj_supplier WHERE status= '1'";
	$ress = mysqli_query($con,$sels); 
?>
<?php
	if(isset($_GET['id'])){
	$uni = $_GET['id'];	
	$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' ORDER BY `sub_bms` ASC ");
	$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' ORDER BY `sub_bms` ASC "); 
}
?>

<?php
	if(isset($_GET['id'])){ ?>
<script>
	$(document).ready(function() {
    var max_field      = 100; //Maximum input boxes allowed
    var wrap         = $(".fieldGroup"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    var z = 10;
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 newappend" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><div class="col-lg-3" style="height:10px;"> <div class="form-group"> <label for="material_name">Material Name</label> <select name="material_name[]" id="material_name'+z+'" class="form-control" required> <option value="">Select Material Name</option> <?php while ($row=mysqli_fetch_object($res)){echo '<option value="'.$row->id.'">' . $row->material_name .'</option>';}?> </select> </div></div><div class="col-lg-3" style="display:none;"> <div class="form-group"> <label for="supplier">Supplier Name</label> <select name="supplier[]" id="supplier" class="form-control" readonly> <option value="">Select Supplier Name</option> <?php while ($rows=mysqli_fetch_object($ress)){echo '<option value="'.$rows->id.'">' . $rows->supplier_name .'</option>';}?> </select> </div></div><div class="col-lg-1"> <div class="form-group"> <label for="unit">UOM</label> <input type="text" name="uom[]" id="uom'+z+'" class="form-control" required readonly placeholder="Enter UOM"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="qty">Quantity</label> <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" required placeholder="Enter Qty"> </div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="per_pc">Basic Amount/Unit</label> <input type="text" name="per_pc[]" id="per_pc" class="form-control" onkeyup="getValues()" placeholder="Enter Basic Amount" readonly> </div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="total_pc">Total Basic Amount</label> <input type="text" name="total_pc[]" id="total_pc" class="form-control" readonly onkeyup="getValues()" placeholder="Enter Amount"> </div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="gst_percent">GST %</label> <input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()" placeholder="Enter GST %" readonly> </div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="gst_value">GST Value</label> <input type="text" name="gst_value[]" id="gst_value" class="form-control" readonly onkeyup="getValues()" placeholder="Enter GST Value"></div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="total_amount">Total Amount</label> <input type="text" name="total_amount[]" id="total_amount" class="form-control" readonly placeholder="Enter Total Amount"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">BMS (Supply)</label> <select name="sub_work[]" id="sub_work" class="form-control" required> <option value="">Select Billing Milestone</option> <?php while ($rowt=mysqli_fetch_object($rest)){echo '<option value="'.$rowt->sid.'">' . $rowt->sub_bms .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">BMS (Work)</label> <select name="sub_work_new[]" id="sub_work_new" class="form-control" required> <option value="">Select Billing Milestone</option> <?php while ($rowt1=mysqli_fetch_object($rest1)){echo '<option value="'.$rowt1->sid.'">' . $rowt1->sub_bms .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="consumption">Consumption</label> <select name="consumption[]" id="consumption" class="form-control" required> <option value="">Select</option> <option value="Fixed">Fixed</option> <option value="Variable">Variable</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_spec">Technical Specs</label> <textarea name="tech_spec[]" id="tech_spec" class="form-control" placeholder="Enter Technical Specs"></textarea> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_req">Technical Requirements</label><textarea name="tech_req[]" id="tech_req" class="form-control" required placeholder="Enter Technical Requirements"></textarea> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="process_time">Order Processing Time</label> <input type="text" name="process_time[]" id="process_time" class="form-control" placeholder="in Days" > </div></div><div class="col-lg-2"> <div class="form-group"> <label for="process_time_to">Processing Time To Dispatch</label> <input type="text" name="process_time_to[]" id="process_time_to" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="transport_time">Transportation Time</label> <input type="text" name="transport_time[]" id="transport_time" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="lead_time">Lead Time</label> <input type="text" name="lead_time[]" id="lead_time" class="form-control" placeholder="Enter Lead Time"> </div></div><div class="col-lg-12 remove"> <div class="form-group" id="remove"> <br><button id="addrem" class="btn btn-xs btn-danger remove" style="float:right;">X</button> </div></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}

		$('#material_name'+z).selectize({
	          sortField: 'text'
	      });

		
		$("#material_name"+z).change(function() { 
			var k = z-1;
        var material_id = $(this).val();
        if(material_id != "") {
          $.ajax({
            url:"getuomnew.php",
            data:{m_id:material_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#uom"+k).val(resp);
            }
          });
        }
      });
		z++;

    });
   
    $(wrap).on("click",".remove", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.newappend').remove(); y--;
    });
});
</script>
<?php } ?>

<?php
	if(!isset($_GET['mat_id'])){
		$uni = $_GET['id'];	
		$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' ORDER BY `sub_bms` ASC");
		$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' ORDER BY `sub_bms` ASC "); 
	}
	if(isset($_GET['mat_id'])){
		$uni = $_GET['mat_id'];	
	$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' ORDER BY `sub_bms` ASC ");
	$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' ORDER BY `sub_bms` ASC"); 
	}
?>

<script>
	$(document).ready(function() {
    var max_field      = 40; //Maximum input boxes allowed
    var wrap         = $(".fieldLabour"); //Fields wrapper
    var add_material      = $(".addnew"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="appendLabour col-lg-12"><div class="col-lg-2"><div class="form-group"><select name="sub_work_supply[]" id="sub_work_supply" class="form-control"><option value="">Select Billing Milestone</option><?php while ($rowt1=mysqli_fetch_object($rest)){echo '<option value="'.$rowt1->sid.'">' . $rowt1->sub_bms .'</option>';}?></select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="work[]" id="work" class="form-control" placeholder="Enter Work"></div></div><div class="col-lg-2"><div class="form-group"><select name="sub_work_lbr[]" id="sub_work_lbr" class="form-control"><option value="">Select Billing Milestone</option><?php while ($rowt=mysqli_fetch_object($rest1)){echo '<option value="'.$rowt->sid.'">' . $rowt->sub_bms .'</option>';}?></select></div></div><div class="col-lg-2"><div class="form-group"><select name="vendor_uom[]" id="vendor_uom" class="form-control"><option value="">Select Unit</option><option value="Nos">Nos</option><option value="Set">Set</option><option value="Mtr">Mtr</option><option value="Kg">Kg</option></select></div></div><div class="col-lg-1"><div class="form-group"><input type="text" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getCal()" placeholder="Enter Qty"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getCal()" placeholder="Enter Rate"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="vendor_total[]" id="vendor_total" class="form-control" readonly placeholder="Enter Total"></div></div><button id="addrem" class="btn btn-danger btn-xs removenew" style="margin-top:4px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}
    });
   
    $(wrap).on("click",".removenew", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.appendLabour').remove(); y--;
    });
});
</script>


<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<script>
  $(document).ready(function () {
      $('#material_name').selectize({
          sortField: 'text'
      });
  });
</script>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#bomsbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var material_name = $("#material_name").val();
	var spec = $("#tech_spec").val();
	var qty = $("#qty").val();
	var uom = $("#uom").val();
	var sub_work = $("#sub_work").val();
	var consumption = $("#consumption").val();
	//var tender_file = $("#tender_file").val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Project Name");
	$('#project_name').focus();
	return false;
	}
	
	else if( material_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");

	$('#material_name').css("border","2px solid #ec1313");
	alert("Select Material Name");
	$('#material_name').focus();
	return false;
	}
	else if( uom ==''){
	$('#project_name,#material_name').css("border","1px solid #D3D3D3");

	$('#uom').css("border","2px solid #ec1313");
	alert("Select UOM");
	$('#uom').focus();
	return false;
	}
	else if( qty ==''){
	$('#project_name,#material_name,#uom').css("border","1px solid #D3D3D3");

	$('#qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#qty').focus();
	return false;
	}
	else if( sub_work ==''){
	$('#project_name,#material_name,#uom,#qty').css("border","1px solid #D3D3D3");

	$('#sub_work').css("border","2px solid #ec1313");
	alert("Enter Billing Milestone");
	$('#sub_work').focus();
	return false;
	}
	else if( consumption ==''){
	$('#project_name,#material_name,#uom,#qty,#sub_work').css("border","1px solid #D3D3D3");

	$('#consumption').css("border","2px solid #ec1313");
	alert("Enter Consumption");
	$('#consumption').focus();
	return false;
	}
	else if( spec ==''){
	$('#project_name,#material_name,#uom,#qty,#sub_work,#consumption').css("border","1px solid #D3D3D3");

	$('#tech_spec').css("border","2px solid #ec1313");
	alert("Add Specification");
	$('#tech_spec').focus();
	return false;
	}

	else {
		return true;
	}

	});
	});

</script>

   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
            	<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the BOM.</span><br><br><br>
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">
                        	Bill Of Material	
                        </h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->

                <span>
                	<?php 
						if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>"; }
					?>
				</span>
                <div class="row">
                <!-- Body Starts Here -->

                <span style="float:right;">
					<button onClick='javascript:location.href="view_orders.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
					<div class="col-lg-12">
	                    <div class="col-lg-4">
	                    	<?php
								$sel = "SELECT * from prj_project WHERE status= '1' ";
								$res = mysqli_query($con,$sel);

							if(isset($_GET['id'])){

								$uni = $_GET['id'];	
								$new = "SELECT x.*, y.pname,y.id as prid FROM `prj_order` x, `prj_project` y WHERE x.id = '$uni' AND x.project_name = y.id AND  x.status ='1' ";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_assoc($ress); 
							}else{

								$uni = $_GET['mat_id'];	
								$new = "SELECT x.*, y.pname,y.id as prid FROM `prj_order` x, `prj_project` y WHERE x.id = '$uni' AND x.project_name = y.id AND  x.status ='1' ";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_assoc($ress);
							}

							?>

							<div class="form-group">
		                      <label for="project_name">Project Name</label>
							  	<select name="project_name" id="project_name" class="form-control" readonly>
							  		<?php echo "<option value='" . $rows['prid'] ."'>" . $rows['pname']."</option>";
									?>
								</select>
		                    </div>
						</div>

						<div class="col-lg-4">
							<?php
							if(isset($_GET['id'])){
								$unit = $_GET['id'];	
								$new = "SELECT y.spname,y.id FROM `prj_order` x, `prj_subproject` y, `prj_order_details` z WHERE x.id = '$unit' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND  x.status ='1' ";
								$rest = mysqli_query($con,$new);
								$rowm = mysqli_fetch_assoc($rest);
								 
							}else{

								$uni = $_GET['mat_id'];	
								$new = "SELECT y.spname,y.id FROM `prj_order` x, `prj_subproject` y, `prj_order_details` z WHERE x.id = '$uni' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND x.status ='1' ";
								$rest = mysqli_query($con,$new);
								$rowm = mysqli_fetch_assoc($rest);
							}
							?>
							<div class="form-group">
		                      <label for="sub_project">Sub Project</label>
							  	<select name="sub_project" id="sub_project" class="form-control" readonly>
									<?php echo "<option value='" . $rowm['id'] ."'>" . $rowm['spname']."</option>";?>
								</select>
		                    </div>
						</div>

						<div class="col-lg-4">
							<div class="form-group">

								<label for="tender_file">Tender Document File</label>
								<input type="file" name="tender_file" id="tender_file" class="form-control-file">
								<?php
									if(isset($_GET['mat_id'])){
										$gtide = $_GET['mat_id'];
										$fle = mysqli_query($con,"SELECT tender_file FROM prj_bill_material WHERE project_name = '$gtide' ");
										//echo "SELECT tender_file FROM prj_bill_material WHERE id = '$gtide'";
										$ftch_fle = mysqli_fetch_object($fle);
										if(isset($ftch_fle->tender_file)){
											echo "<b>" .$ftch_fle->tender_file."</b>"; 
								?>
								<input type="hidden" name="tender_file_u" id="tender_file_u" class="form-control" value="<?php echo $ftch_fle->tender_file; ?>">

								<?php }
									}else{
								?>
								<input type="hidden" name="tender_file_u" id="tender_file_u" class="form-control" value="">
							<?php } ?>
							</div>
						</div>
					</div>
				</fieldset><br>

				<fieldset>
					<div class="fieldGroup">
					<?php if(!isset($_GET['mat_id'])){ ?>
					<div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;">
						<div class="col-lg-3" style="height: 10px;">
							<?php
								$sel = "SELECT * from prj_material WHERE status= '1' ORDER BY `material_name` ASC";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="material_name">Material Name</label>
								<select name="material_name[]" id="material_name" class="form-control">
							  		<option value="">Select Material Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['material_name']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-3" style="display:none;">
							<?php
								$sels = "SELECT * from prj_supplier WHERE status= '1' ORDER BY `supplier_name` ASC";
								$ress = mysqli_query($con,$sels);
							?>
							<div class="form-group">
								<label for="supplier">Supplier Name</label>
								<select name="supplier[]" id="supplier" class="form-control" readonly>
							  		<!-- <option value="">Select Supplier Name</option>
									<?php while ($rows = mysqli_fetch_array($ress)) { ?>
										<?php echo "<option value='" . $rows['id'] ."'>" . $rows['supplier_name']."</option>";
									} ?> -->
								</select>
							</div>
						</div>
						<div class="col-lg-1">
							<div class="form-group">
								<label for="unit">UOM</label>
								<input type="text" name="uom[]" id="uom" class="form-control" readonly placeholder="Enter UOM">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" placeholder="Enter Qty">
							</div>
						</div>
						<div class="col-lg-2" style="display:none;">
							<div class="form-group">
								<label for="per_pc">Basic Amount/Unit</label>
								<input type="text" name="per_pc[]" id="per_pc" class="form-control" onkeyup="getValues()" placeholder="Enter Basic Amount" readonly>
							</div>
						</div>

						<div class="col-lg-2" style="display:none;">
							<div class="form-group">
								<label for="total_pc">Total Basic Amount</label>
								<input type="text" name="total_pc[]" id="total_pc" class="form-control" readonly onkeyup="getValues()" placeholder="Enter Amount">
							</div>
						</div>
						<div class="col-lg-2" style="display:none;">
							<div class="form-group">
								<label for="gst_percent">GST %</label>
								<input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()" placeholder="Enter GST %" readonly>
							</div>
						</div>
						<div class="col-lg-2" style="display:none;">
							<div class="form-group">
								<label for="gst_value">GST Value</label>
								<input type="text" name="gst_value[]" id="gst_value" class="form-control" readonly onkeyup="getValues()" placeholder="Enter GST Value">
							</div>
						</div>
						<div class="col-lg-2" style="display:none;">
							<div class="form-group">
								<label for="total_amount">Total Amount</label>
								<input type="text" name="total_amount[]" id="total_amount" class="form-control" readonly placeholder="Enter Total Amount">
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$uni = $_GET['id'];	
								$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' ORDER BY `sub_bms` ASC "); 
							?>
							<div class="form-group">
								<label for="sub_work">BMS (Supply)</label>
								<select name="sub_work[]" id="sub_work" class="form-control">
							  		<option value="">Select Billing Milestone</option>
									<?php while ($rowt = mysqli_fetch_array($rest)) { ?>
										<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['sub_bms']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$uni = $_GET['id'];	
								$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' ORDER BY `sub_bms` ASC"); 
							?>
							<div class="form-group">
								<label for="sub_work_new">BMS (Work)</label>
								<select name="sub_work_new[]" id="sub_work_new" class="form-control">
							  		<option value="">Select Billing Milestone</option>
									<?php while ($rowt = mysqli_fetch_array($rest)) { ?>
										<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['sub_bms']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="consumption">Consumption</label>
								<select name="consumption[]" id="consumption" class="form-control">
									<option value="">Select</option>
									<option value="Fixed">Fixed</option>
									<option value="Variable">Variable</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="tech_spec">Technical Specs</label>
								<textarea name="tech_spec[]" id="tech_spec" class="form-control" placeholder="Enter Technical Specs"></textarea>
							</div>
						</div>
						<!-- <div class="col-lg-3">
							<div class="form-group">
								<label for="tender_file">Tender Document File</label>
								<input type="file" name="tender_file[]" id="tender_file" class="form-control-file">
							</div>
						</div> -->
						<div class="col-lg-2">
							<div class="form-group">
								<label for="tech_req">Technical Requirements</label>
								
								<textarea name="tech_req[]" id="tech_req" class="form-control" placeholder="Enter Technical Requirements"></textarea>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="process_time">Order Processing Time</label>
								<input type="text" name="process_time[]" id="process_time" class="form-control" placeholder="in Days">
								<!-- <span class="input-group-addon" id="basic-addon2">Days</span> -->
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="process_time_to">Processing Time To Dispatch</label>
								<input type="text" name="process_time_to[]" id="process_time_to" class="form-control" placeholder="in Days">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="transport_time">Transportation Time</label>
								<input type="text" name="transport_time[]" id="transport_time" class="form-control" placeholder="in Days">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="lead_time">Lead Time</label>
								<input type="text" name="lead_time[]" id="lead_time" class="form-control" placeholder="Enter Lead Time">
							</div>
						</div>
						
						<div class="col-lg-12">
							<div class="form-group" id="add"><br>
								<button id="addrem" class="btn btn-xs btn-primary add" style="float: right;">+</button>
							</div><br>
						</div>
					</div>
				<?php } ?>
				<?php if(isset($_GET['mat_id'])){ ?>
					<div class="form-group" id="add">
						<button id="addrem" class="btn btn-xs btn-primary add">+</button>
					</div>

<?php $sel = "SELECT * from prj_material WHERE status= '1'"; 
	$res = mysqli_query($con,$sel); 
?>
<?php
	$sels = "SELECT * from prj_supplier WHERE status= '1'";
	$ress = mysqli_query($con,$sels); 
?>
<?php
	if(isset($_GET['mat_id'])){
		$uni = $_GET['mat_id'];	
		$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' ORDER BY `sub_bms` ASC ");
	$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' ORDER BY `sub_bms` ASC "); 
	}
?>

<script>
	$(document).ready(function() {
    var max_field      = 100; //Maximum input boxes allowed
    var wrap         = $(".fieldGroup"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    var z = 9000;
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 newappend" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><input type="hidden" name="bom_tat[]" id="bom_tat" readonly> <input type="hidden" name="bom_kit[]" id="bom_kit" readonly> <input type="hidden" name="bom_item_no[]" id="bom_item_no" readonly> <input type="hidden" name="bom_part_no[]" id="bom_part_no" readonly> <input type="hidden" name="update_status[]" id="update_status" value="0" readonly><div class="col-lg-3" style="height:10px;"> <div class="form-group"> <label for="material_name">Material Name</label> <select name="material_name[]" id="material_name'+z+'" class="form-control" required> <option value="">Select Material Name</option> <?php while ($row=mysqli_fetch_object($res)){echo '<option value="'.$row->id.'">' . $row->material_name .'</option>';}?> </select> </div></div><div class="col-lg-1"> <div class="form-group"> <label for="unit">UOM</label> <input type="text" name="uom[]" id="uom'+z+'" class="form-control" required readonly placeholder="Enter UOM"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="qty">Quantity</label> <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" required placeholder="Enter Qty"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">BMS (Supply)</label> <select name="sub_work[]" id="sub_work" class="form-control" required> <option value="">Select Billing Milestone</option> <?php while ($rowt=mysqli_fetch_object($rest)){echo '<option value="'.$rowt->sid.'">' . $rowt->sub_bms .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">BMS (Work)</label> <select name="sub_work_new[]" id="sub_work_new" class="form-control" required> <option value="">Select Billing Milestone</option> <?php while ($rowt1=mysqli_fetch_object($rest1)){echo '<option value="'.$rowt1->sid.'">' . $rowt1->sub_bms .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="consumption">Consumption</label> <select name="consumption[]" id="consumption" class="form-control" required> <option value="">Select</option> <option value="Fixed">Fixed</option> <option value="Variable">Variable</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_spec">Technical Specs</label> <textarea name="tech_spec[]" id="tech_spec" class="form-control" placeholder="Enter Technical Specs"></textarea> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_req">Technical Requirements</label><textarea name="tech_req[]" id="tech_req" class="form-control" required placeholder="Enter Technical Requirements"></textarea></div></div><div class="col-lg-2"> <div class="form-group"> <label for="process_time">Order Processing Time</label> <input type="text" name="process_time[]" id="process_time" class="form-control" placeholder="in Days" > </div></div><div class="col-lg-2"> <div class="form-group"> <label for="process_time_to">Processing Time To Dispatch</label> <input type="text" name="process_time_to[]" id="process_time_to" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="transport_time">Transportation Time</label> <input type="text" name="transport_time[]" id="transport_time" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="lead_time">Lead Time</label> <input type="text" name="lead_time[]" id="lead_time" class="form-control" placeholder="Enter Lead Time"> </div></div><div class="col-lg-12 remove"> <div class="form-group" id="remove"> <br><button id="addrem" class="btn btn-xs btn-danger remove" style="float:right;">X</button> </div></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}

		$('#material_name'+z).selectize({
          sortField: 'text'
      	});

		
		$("#material_name"+z).change(function() { 
			var k = z-1;
        var material_id = $(this).val();
        if(material_id != "") {
          $.ajax({
            url:"getuomnew.php",
            data:{m_id:material_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#uom"+k).val(resp);
            }
          });
        }
      });
		z++;

    });
   
    $(wrap).on("click",".remove", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.newappend').remove(); y--;
    });
});
</script>

					

				<?php 
							
	
		$ide = $_GET['mat_id'];
		$fetch = mysqli_query($con,"SELECT x.*, TRIM('%' FROM x.gst_percent) AS gstnew , y.`material_name` as `material_namee`, y.`id` as mid, z.`supplier_name`, z.`id` as `sid`, a.`sub_bms`, a.`id` as `subid` FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_sub_bms` a WHERE x.`project_id` = $ide AND x.`material_name` = y.`id` AND x.`supplier` = z.`id` AND x.`sub_work` = a.`id` AND x.`status` = '1'");
											
			$m = 1;									
		$cnt_rows = mysqli_num_rows($fetch);

	}

	if (isset($_GET['mat_id'])){for ($i=0; $i<$cnt_rows; $i++) {	

		$fetchall = mysqli_fetch_object($fetch);						
?>

<script>
    $(document).ready(function() {
    	var pi = '<?php echo $i; ?>';
    	//alert(pi);
      $("#material_name"+pi).change(function() { 
      	//alert("HELLO");
        var material_id = $(this).val();
        if(material_id != "") {
          $.ajax({
            url:"getuomnew.php",
            data:{m_id:material_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#uom"+pi).val(resp);
            }
          });
        }
      });
    });
</script>

				
	<div class="col-lg-12 newappend" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;">
		<input type="hidden" name="uniid" id="uniid" value="<?php echo $fetchall-> unique_id;  ?>">
		
		<div class="col-lg-3" style="height: 10px;">
			<?php
				$sel = "SELECT * from prj_material WHERE status= '1'";
				$res = mysqli_query($con,$sel); 
			?>
			<div class="form-group">
				<label for="material_name">Material Name</label>
				<select name="material_name[]" id="material_name<?php echo $i; ?>" class="form-control">
					<?php echo "<option value='" . $fetchall->mid ."'>" . $fetchall->material_namee."</option>";
					?>
			  		<option value="">Select Material Name</option>
					<?php while ($row = mysqli_fetch_array($res)) { ?>
						<?php echo "<option value='" . $row['id'] ."'>" . $row['material_name']."</option>";
					} ?>
				</select>
			</div>
		</div>


<input type="hidden" name="per_pc_edit[]" id="per_pc_edit" value="<?php echo $fetchall->per_pc; ?>">
<input type="hidden" name="total_pc_edit[]" id="total_pc_edit" value="<?php echo $fetchall->total_pc; ?>">
<input type="hidden" name="gst_percent_edit[]" id="gst_percent_edit" value="<?php echo $fetchall->gst_percent; ?>">
<input type="hidden" name="gst_value_edit[]" id="gst_value_edit" value="<?php echo $fetchall->gst_value; ?>">
<input type="hidden" name="total_amount_edit[]" id="total_amount_edit" value="<?php echo $fetchall->total_amount; ?>">
<input type="hidden" name="supplier_edit[]" id="supplier_edit" value="<?php echo $fetchall->supplier;  ?>" readonly>
<input type="hidden" name="bom_tat[]" id="bom_tat" value="<?php echo $fetchall->bom_tat;  ?>" readonly>
<input type="hidden" name="bom_kit[]" id="bom_kit" value="<?php echo $fetchall->bom_kit;  ?>" readonly>
<input type="hidden" name="bom_item_no[]" id="bom_item_no" value="<?php echo $fetchall->bom_item_no;  ?>" readonly>
<input type="hidden" name="bom_part_no[]" id="bom_part_no" value="<?php echo $fetchall->bom_part_no;  ?>" readonly>
<input type="hidden" name="update_status[]" id="update_status" value="<?php echo $fetchall->update_status;  ?>" readonly>

<script>
  $(document).ready(function () {
      $('#material_name<?php echo $i; ?>').selectize({
          sortField: 'text'
      });
  });
</script>
						<div class="col-lg-3">
							<?php
								$sels = "SELECT * from prj_supplier WHERE status= '1'";
								$ress = mysqli_query($con,$sels); 
							?>
							<div class="form-group">
								<label for="supplier">Supplier Name</label>
								<select name="supplier[]" id="supplier" class="form-control" readonly>
									<?php echo "<option value='" . $fetchall->sid ."'>" . $fetchall->supplier_name."</option>";
									?>
							  		<option value="">Select Supplier Name</option>
									<?php while ($rows = mysqli_fetch_array($ress)) { ?>
										<?php echo "<option value='" . $rows['id'] ."'>" . $rows['supplier_name']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-1">
							<div class="form-group">
								<label for="unit">UOM</label>
								<input type="text" name="uom[]" id="uom<?php echo $i; ?>" class="form-control" value="<?php echo $fetchall->uom;  ?>" readonly>
							</div>
						</div>
						<div class="col-lg-1">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->qty;  ?>" required>
							</div>
						</div>
						
						<div class="col-lg-2">
							<div class="form-group">
								<label for="per_pc">Basic Amount/Unit</label>
								<input type="text" name="per_pc[]" id="per_pc" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->per_pc;  ?>" readonly>
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="total_pc">Total Basic Amount</label>
								<input type="text" name="total_pc[]" id="total_pc" class="form-control" readonly onkeyup="getValues()" value="<?php echo $fetchall->total_pc;  ?>" readonly>
							</div>
						</div>
						<div class="col-lg-1">
							<div class="form-group">
								<label for="gst_percent">GST %</label>
								<input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->gstnew;  ?>" readonly>
							</div>
						</div>
						<div class="col-lg-1">
							<div class="form-group">
								<label for="gst_value">GST Value</label>
								<input type="text" name="gst_value[]" id="gst_value" class="form-control" readonly onkeyup="getValues()" value="<?php echo $fetchall->gst_value;  ?>" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="total_amount">Total Amount</label>
								<input type="text" name="total_amount[]" id="total_amount" class="form-control" readonly value="<?php echo $fetchall->total_amount;  ?>" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$uni = $_GET['mat_id'];	
								$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' ORDER BY `sub_bms` ASC "); 
							?>
							<div class="form-group">
								<label for="sub_work">BMS (Supply)</label>
								<select name="sub_work[]" id="sub_work" class="form-control">
									<?php echo "<option value='" . $fetchall->subid ."'>" . $fetchall->sub_bms."</option>";
									?>
							  		<option value="">Select Billing Milestone</option>
									<?php while ($rowt = mysqli_fetch_array($rest)) { ?>
										<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['sub_bms']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$uni = $_GET['mat_id'];	
								$fetchsn = mysqli_query($con,"SELECT a.`sub_bms`, a.`id` as `subid` FROM `prj_material_info` x, `prj_sub_bms` a WHERE x.`project_id` = $uni AND x.`id` = $fetchall->id AND x.`sub_work_new` = a.`id` AND x.`status` = '1'");


								$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' ORDER BY `sub_bms` ASC "); 
							?>
							<div class="form-group">
								<label for="sub_work_new">BMS (Work)</label>
								<select name="sub_work_new[]" id="sub_work_new" class="form-control">
									<?php
										while ($ftchsn = mysqli_fetch_object($fetchsn)) {
											echo "<option value='" . $ftchsn->subid ."'>" . $ftchsn->sub_bms."</option>";
										} 
									?>
							  		<option value="">Select Billing Milestone</option>
									<?php while ($rowt = mysqli_fetch_array($rest)) { ?>
										<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['sub_bms']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="consumption">Consumption</label>
								<select name="consumption[]" id="consumption" class="form-control">
									<?php echo "<option value='" . $fetchall->consumption ."'>" . $fetchall->consumption."</option>";
									?>
									<option value="">Select</option>
									<option value="Fixed">Fixed</option>
									<option value="Variable">Variable</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="tech_spec">Technical Specs</label>
								<textarea name="tech_spec[]" id="tech_spec" class="form-control"><?php echo $fetchall->tech_spec;  ?></textarea>
							</div>
						</div>
						<!-- <div class="col-lg-3">
							<div class="form-group">
								<label for="tender_file">Tender Document File</label>
								<input type="file" name="tender_file[]" id="tender_file" class="form-control-file"><?php echo $fetchall->tender_file; ?>
							</div>
						</div> -->
						<div class="col-lg-2">
							<div class="form-group">
								<label for="tech_req">Technical Requirements</label>
								
								<textarea name="tech_req[]" id="tech_req" class="form-control"><?php echo $fetchall->tech_req;  ?></textarea>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="process_time">Order Processing Time</label>
								<input type="text" name="process_time[]" id="process_time" class="form-control" placeholder="in Days" value="<?php echo $fetchall->process_time;  ?>">
								<!-- <span class="input-group-addon" id="basic-addon2">Days</span> -->
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="process_time_to">Processing Time To Dispatch</label>
								<input type="text" name="process_time_to[]" id="process_time_to" class="form-control" placeholder="in Days" value="<?php echo $fetchall->process_time_to;  ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="transport_time">Transportation Time</label>
								<input type="text" name="transport_time[]" id="transport_time" class="form-control" placeholder="in Days" value="<?php echo $fetchall->transport_time;  ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="lead_time">Lead Time</label>
								<input type="text" name="lead_time[]" id="lead_time" class="form-control" placeholder="in Days" value="<?php echo $fetchall->lead_time;  ?>">
							</div>
						</div>
						<?php if($m>1) { ?>
							<button id="remove_field" class="btn btn-xs btn-danger remove" style="margin-top: 25px;float: right;">X</button>
						<?php } ?>
					</div>
					<?php $m++; } }  ?>
				</div>
				</fieldset>

				
				<fieldset>
					<legend><h6><b>Work Value / Labour Expenditure</b></h6></legend>

					<div class="fieldLabour">
						<?php if(!isset($_GET['mat_id'])){ ?>
						<div class="col-lg-12">
							<div class="col-lg-2">
								<?php
									$uni = $_GET['id'];	
									$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' ORDER BY `sub_bms` ASC"); 
								?>
								<div class="form-group">
									<label for="sub_work_lbr">BMS (Supply)</label>
									<select name="sub_work_supply[]" id="sub_work_supply" class="form-control">
								  		<option value="">Select Billing Milestone</option>
										<?php while ($rowt1 = mysqli_fetch_array($rest1)) { ?>
											<?php echo "<option value='" . $rowt1['sid'] ."'>" . $rowt1['sub_bms']."</option>";
										} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="work">Work</label>
									<input type="text" name="work[]" id="work" class="form-control" placeholder="Enter Work">
								</div>
							</div>
							<div class="col-lg-2">
								<?php
									$uni = $_GET['id'];	
									$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' ORDER BY `sub_bms` ASC"); 
								?>
								<div class="form-group">
									<label for="sub_work_lbr">BMS (Work)</label>
									<select name="sub_work_lbr[]" id="sub_work_lbr" class="form-control">
								  		<option value="">Select Billing Milestone</option>
										<?php while ($rowt = mysqli_fetch_array($rest)) { ?>
											<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['sub_bms']."</option>";
										} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_uom">UOM</label>
									<select name="vendor_uom[]" id="vendor_uom" class="form-control">
										<option value="">Select Unit</option>
										<option value="Nos">Nos</option>
										<option value="Set">Set</option>
										<option value="Mtr">Mtr</option>
										<option value="Kg">Kg</option>
									</select>
								</div>
							</div>
							<div class="col-lg-1">
								<div class="form-group">
									<label for="vendor_qty">Quantity</label>
									<input type="text" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getCal()" placeholder="Enter Qty">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_rate">Rate</label>
									<input type="text" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getCal()" placeholder="Enter Rate">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_total">Total</label>
									<input type="text" name="vendor_total[]" id="vendor_total" class="form-control" readonly placeholder="Enter Total">
								</div>
							</div>
							<div class="col-lg-1">
								<div class="form-group" id="addnew" style="margin-top: 5px;"><br>
									<button id="addrem" class="btn btn-primary btn-xs addnew">+</button>
								</div><br>
							</div>
						</div>
					<?php } ?>
					

					<?php if(isset($_GET['mat_id'])){ ?>
					<div class="form-group" id="addnew">
						<button id="addrem" class="btn btn-xs btn-primary addnew">+</button>
					</div>

					<?php 
							
	
		$ide = $_GET['mat_id'];
		$fetchvn = mysqli_query($con,"SELECT x.*,y.`sub_bms`, y.`id` as tid FROM `prj_bom_labour` x, `prj_sub_bms` y WHERE x.`project_id` = $ide AND x.`sub_work_lbr` = y.`id` AND x.`status` = '1'");
											
			$q = 1;									
		$cnt_rows = mysqli_num_rows($fetchvn);

	}

	if (isset($_GET['mat_id'])){for ($b=0; $b<$cnt_rows; $b++) {	

		$fetchvnd = mysqli_fetch_object($fetchvn);						
?>


					
						<div class="col-lg-12 appendLabour">
							<div class="col-lg-2">
							<?php
								$uni = $_GET['mat_id'];

								$fetchsb = mysqli_query($con,"SELECT y.`sub_bms`, y.`id` as tid FROM `prj_bom_labour` x, `prj_sub_bms` y WHERE x.`project_id` = $uni AND x.`id` = $fetchvnd->id AND x.`sub_work_supply` = y.`id` AND x.`status` = '1'");
								$fetsb = mysqli_fetch_object($fetchsb);

								$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' ORDER BY `sub_bms` ASC"); 
							?>
							<div class="form-group">
								<label for="sub_work_lbr">BMS (Supply)</label>
								<select name="sub_work_supply[]" id="sub_work_supply" class="form-control">
									<?php echo "<option value='" . $fetsb->tid ."'>" . $fetsb->sub_bms."</option>";
									?>
							  		<option value="">Select Billing Milestone</option>
									<?php while ($rowt = mysqli_fetch_array($rest)) { ?>
										<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['sub_bms']."</option>";
									} ?>
								</select>
							</div>
						</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="work">Work</label>
									<input type="text" name="work[]" id="work" class="form-control" value="<?php echo $fetchvnd->work; ?>">
								</div>
							</div>
							<div class="col-lg-2">
							<?php
								$uni = $_GET['mat_id'];	
								$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' ORDER BY `sub_bms` ASC "); 
							?>
							<div class="form-group">
								<label for="sub_work_lbr">BMS (Work)</label>
								<select name="sub_work_lbr[]" id="sub_work_lbr" class="form-control">
									<?php echo "<option value='" . $fetchvnd->tid ."'>" . $fetchvnd->sub_bms."</option>";
									?>
							  		<option value="">Select Billing Milestone</option>
									<?php while ($rowt = mysqli_fetch_array($rest)) { ?>
										<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['sub_bms']."</option>";
									} ?>
								</select>
							</div>
						</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_uom">UOM</label>
									<select name="vendor_uom[]" id="vendor_uom" class="form-control">
										<?php echo "<option value='" . $fetchvnd->vendor_uom ."'>" . $fetchvnd->vendor_uom."</option>";
										?>
										<option value="">Select Unit</option>
										<option value="Nos">Nos</option>
										<option value="Set">Set</option>
										<option value="Mtr">Mtr</option>
										<option value="Kg">Kg</option>
									</select>
								</div>
							</div>
							<div class="col-lg-1">
								<div class="form-group">
									<label for="vendor_qty">Quantity</label>
									<input type="text" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getCal()" value="<?php echo $fetchvnd->vendor_qty; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_rate">Rate</label>
									<input type="text" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getCal()" value="<?php echo $fetchvnd->vendor_rate; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_total">Total</label>
									<input type="text" name="vendor_total[]" id="vendor_total" class="form-control" readonly value="<?php echo $fetchvnd->vendor_total; ?>">
								</div>
							</div>
							
							<?php if($m>1) {?>
							<button id="remove_field" class="btn btn-xs btn-danger removenew" style="margin-top: 25px;">X</button>
						<?php } ?>
						</div>
						<?php $q++; } }  ?>
					
						
						</div>
						<?php 
						if (isset($_GET['mat_id'])) {
					
						
						$mti = $_GET['mat_id'];
							$prf = mysqli_query($con,"SELECT profit from prj_bill_material WHERE project_name =  $mti");
							$ftm = mysqli_fetch_object($prf);}
						?>
						<div class="col-lg-2" style="float: right;">
							<div class="form-group">
								<label for="profit">Profit %</label>
								<input type="text" name="profit" id="profit" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftm->profit; }?>">
							</div>
						</div>
				</fieldset>

				<fieldset>
					<?php 
						if(isset($_GET['mat_id'])){
						$mti = $_GET['mat_id'];
							$ddcti = mysqli_query($con,"SELECT * from prj_bom_deduction WHERE project_id =  $mti");
							$ftdd = mysqli_fetch_object($ddcti);
						}
						?>
					<legend><h6><b>Deduction Details</b></h6></legend>
					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Site Misc Transport Cost</h5>
						</div>
						<div class="col-lg-2"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="site_transport_percent">Percent</label>
								<input type="text" name="site_transport_percent" id="site_transport_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->site_transport_percent; }?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="site_transport_amount">Amount</label>
								<input type="text" name="site_transport_amount" id="site_transport_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->site_transport_amount; } ?>">
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Dept Comission</h5>
						</div>
						<div class="col-lg-2"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="dept_comision_percent">Percent</label>
								<input type="text" name="dept_comision_percent" id="dept_comision_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->dept_comision_percent; } ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="dept_comision_amount">Amount</label>
								<input type="text" name="dept_comision_amount" id="dept_comision_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->dept_comision_amount; } ?>">
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>TDS IT</h5>
						</div>
						<div class="col-lg-2"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="tds_it_percent">Percent</label>
								<input type="text" name="tds_it_percent" id="tds_it_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->tds_it_percent; } ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="tds_it_amount">Amount</label>
								<input type="text" name="tds_it_amount" id="tds_it_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->tds_it_amount; } ?>">
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>GST</h5>
						</div>
						<div class="col-lg-2"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gst_percent_other">Percent</label>
								<input type="text" name="gst_percent_other" id="gst_percent_other" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->gst_percent_other; } ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gst_amount">Amount</label>
								<input type="text" name="gst_amount" id="gst_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->gst_amount; } ?>">
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Management Exp</h5>
						</div>
						<div class="col-lg-2"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="management_exp_percent">Percent</label>
								<input type="text" name="management_exp_percent" id="management_exp_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->management_exp_percent; } ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="management_exp_amount">Amount</label>
								<input type="text" name="management_exp_amount" id="management_exp_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->management_exp_amount; } ?>">
							</div>
						</div>
					</div>
					
					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Security Deposit</h5>
						</div>
						<div class="col-lg-2"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="security_deposit_percent">Percent</label>
								<input type="text" name="security_deposit_percent" id="security_deposit_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->security_deposit_percent; } ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="security_deposit_amount">Amount</label>
								<input type="text" name="security_deposit_amount" id="security_deposit_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->security_deposit_amount; } ?>">
							</div>
						</div>
					</div>

					<div class="col-lg-12"><br>
						<div class="col-lg-3"><br>
							<?php
							if(isset($_GET['id'])){
								$idp = $_GET['id'];
								$tlqty = mysqli_query($con,"SELECT DISTINCT unit_cost FROM `prj_order_add` x, `prj_order` y WHERE x.`unique_id` = y.`unique_id` AND y.id = '$idp' AND x.status='1'");
								$fetch_qty = mysqli_fetch_object($tlqty);

								
								$unit_cal = $fetch_qty->unit_cost;
							}
							?>
							<?php
							if(isset($_GET['mat_id'])){
								$idp = $_GET['mat_id'];
								$tlqty = mysqli_query($con,"SELECT DISTINCT unit_cost FROM `prj_order_add` x, `prj_order` y WHERE x.`unique_id` = y.`unique_id` AND y.id = '$idp' AND x.status='1'");
								$fetch_qty = mysqli_fetch_object($tlqty);

								
								$unit_cal = $fetch_qty->unit_cost;
								
							}
							?>
							<label for="unit_cost">Total Bill Amount</label>
							
							<input type="text" name="unit_cost" id="unit_cost" value="<?php echo number_format((float)$unit_cal, 2, '.', '');?>" readonly class="form-control">
						</div><br>
					</div>
				</fieldset>

				<div class="col-lg-12">
					<input type="submit" name="<?php if(isset($_GET['mat_id'])){echo "upbomsbmt";} else{echo "bomsbmt";}?>" id="bomsbmt" value="<?php if(isset($_GET['mat_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div>
			</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

        <!-- <script src="js/project_bom.js"></script> -->

       

        <!-- <script>
        	
			$(document).ready(function(){
			  	$("#addrem").click(function(event){
			    	event.preventDefault();
			  	});
			});
        </script> -->

        <script>
          
          function getCal() {
            var qty = 0;
            var rate = 0;
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "vendor_qty[]"){ 
                var qty = obj[i].value;
              }

              if(obj[i].name == "vendor_rate[]"){
                var rate = obj[i].value;
              }

              if(obj[i].name == "vendor_total[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
            }
          }
        </script>

        <script>
          
          function getValues() {
            var qty = 0;
            var rate = 0;
            var gst_percent=0;
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "qty[]"){ 
                var qty = obj[i].value;
              }

              if(obj[i].name == "per_pc[]"){
                var rate = obj[i].value;
              }

              if(obj[i].name == "gst_percent[]"){
                var gst_percent= obj[i].value;
              }
              if(obj[i].name == "total_pc[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].name == "gst_value[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].name == "total_amount[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
            }
          }
        </script>

        <script>
        	$('#site_transport_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    var c = ((b*a)/100).toFixed(2);
			    $('#site_transport_amount').val(c);
			});
			$('#dept_comision_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    var c = ((b*a)/100).toFixed(2);
			    $('#dept_comision_amount').val(c);
			});
			$('#tds_it_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    var c = ((b*a)/100).toFixed(2);
			    $('#tds_it_amount').val(c);
			});
			$('#gst_percent_other').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    var c = ((b*a)/100).toFixed(2);
			    $('#gst_amount').val(c);
			});
			$('#management_exp_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    var c = ((b*a)/100).toFixed(2);
			    $('#management_exp_amount').val(c);
			});
			$('#security_deposit_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    var c = ((b*a)/100).toFixed(2);
			    $('#security_deposit_amount').val(c);
			});
        </script>

    </body>
</html>
