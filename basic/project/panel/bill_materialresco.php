<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
error_reporting(0);
?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: bill_material.php <self page name>
# About Page: This page is used for add BOM.
        


# Modification By: jyoti rani panda
# Modification Date: 2022-05-09

# Linked Page(s): getuomnew.php, get_del_bom.php, get_refresh_bom.php, get_bom_lbr_edit.php, input_sb_form_edit.php, get_bom_lbr.php, input_sb_form.php, ftch_bom_lbr.php, get_refresh_bom.php

# Database Tables: prj_bill_material, prj_bill_material_archive, prj_material_info, prj_bom_archive, prj_bom_labour, prj_bom_labour_archive, prj_bom_deduction, prj_bom_deduction_archive, prj_bom_lbr_temp

-->
<?php
$ssid = $_SESSION['ERP_SESS_ID'];
	$_SESSION['UNIQUE'] = date("Ymdhis");
?>

<?php
//print_r($_POST); exit();
if(isset($_POST['bomsbmt'])) // Add query
{
	$id = $_GET['id'];
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	$sub_project = $_POST['sub_project'];
	// $site_name = $_POST['site_name'];
	//$profit = $_POST['profit'];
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

	$query = "INSERT INTO `prj_bill_material` (`project_name`, `sub_id`, `tender_file`,`created_on`,`bom_type`,`v_type`,`status`, `unique_id`) VALUES ('$id', '$sub_project', '$file_name', '$created_on','1','1','1', '$random')";

	$sql = mysqli_query($con , $query);
	if ($sql) {
		$lstid = mysqli_insert_id($con);
	 

		$materials = count($_POST['material_name']);
		for($i=0; $i < $materials ; $i++) { 

	        $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
	        $habbitat_name = mysqli_real_escape_string($con, $_POST['habbitat_name'][$i]);
			$uom = $_POST['uom'][$i];
			$qty = $_POST['qty'][$i];
			$sub_work = $_POST['sub_work'][$i];
			$sub_work_new = $_POST['sub_work_new'][$i];
			$consumption = $_POST['consumption'][$i];
			$tech_spec = mysqli_real_escape_string($con,$_POST['tech_spec'][$i]);
			$tech_req = mysqli_real_escape_string($con,$_POST['tech_req'][$i]);
			$process_time = mysqli_real_escape_string($con,$_POST['process_time'][$i]);
			$process_time_to = mysqli_real_escape_string($con,$_POST['process_time_to'][$i]);
			$transport_time = mysqli_real_escape_string($con,$_POST['transport_time'][$i]);
			$lead_time = mysqli_real_escape_string($con,$_POST['lead_time'][$i]);

		
			$new_query = "INSERT INTO `prj_material_info` (`material_name`, `uom`, `qty`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`,`sub_work`, `sub_work_new`, `consumption`,`tech_spec`,`tech_req`,`process_time`,`process_time_to`,`transport_time`, `lead_time`,`habbitat`) VALUES ('$material_name', '$uom', '$qty', '$id', '$sub_project', '$random', '1', '$created_on','$sub_work', '$sub_work_new', '$consumption','$tech_spec','$tech_req','$process_time','$process_time_to','$transport_time', '$lead_time','$habbitat_name')"; 

	    	$new_sql = mysqli_query($con, $new_query);

		}

		$lbr = count($_POST['bms_work_upd']);
		for ($j=0; $j < $lbr; $j++) { 
			
			$bms_work_upd = mysqli_real_escape_string($con,$_POST['bms_work_upd'][$j]);
			$bms_supply_upd = $_POST['bms_supply_upd'][$j];
			$work_upd = $_POST['work_upd'][$j];
			$uom_upd = $_POST['uom_upd'][$j];
			$vendor_height_upd = mysqli_real_escape_string($con,$_POST['vendor_height_upd'][$j]);
			$vendor_length_upd = mysqli_real_escape_string($con,$_POST['vendor_length_upd'][$j]);
			$vendor_width_upd = mysqli_real_escape_string($con,$_POST['vendor_width_upd'][$j]);
			$vendor_qty_upd = $_POST['vendor_qty_upd'][$j];
			$vendor_rate_upd = $_POST['vendor_rate_upd'][$j];
			$vendor_total_upd = $_POST['vendor_total_upd'][$j];
			$vendor_prcnt_upd = $_POST['vendor_prcnt_upd'][$j];

			$ins_labour = mysqli_query($con,"INSERT INTO `prj_bom_labour` (`work`,`sub_work_lbr`, `sub_work_supply`, `vendor_uom`, `vendor_height`, `vendor_length`, `vendor_width`, `vendor_qty`, `vendor_rate`, `vendor_total`, `vendor_prcnt`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$work_upd', '$bms_work_upd', '$bms_supply_upd', '$uom_upd', '$vendor_height_upd', '$vendor_length_upd', '$vendor_width_upd', '$vendor_qty_upd', '$vendor_rate_upd', '$vendor_total_upd', '$vendor_prcnt_upd', '$id', '$sub_project', '$random', '1', '$created_on') ");
		}

		$del_tmp = mysqli_query($con,"DELETE FROM `prj_bom_lbr_temp`");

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

		$squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$lstid','created','$ssid','$created_on','0','1')");

		$msg="BOM Details Added Successfully.";
		//header( "refresh:3;url=view_orders.php" );
		  //header("Location: vw_order.php?id=$idt&msg=$msg");

		 ?>

		<script type="text/javascript">
			document.location="addbomdtlspage.php?msg=<?php echo $msg ?>";
			//setTimeout(function(){location.href="vw_order.php?id=<?php //echo $idt ?>"} , 1000);
		</script>
	<?php	
	}
	}
	?>

<?php
if(isset($_POST['upbomsbmt'])) // Add query
{
    $idt = $_GET['mat_id'];
	$bomf = mysqli_query($con,"SELECT * FROM `prj_material_info` WHERE `project_id` = '$idt' AND status = '1' ");
	$ftbom = mysqli_num_rows($bomf);

	//$delete2 = mysqli_query($con, "DELETE FROM `prj_material_info` WHERE `project_id` = '$_GET[mat_id]'");
	$delete3 = mysqli_query($con, "DELETE FROM `prj_bom_labour` WHERE `project_id` = '$_GET[mat_id]'");
	$delete4 = mysqli_query($con, "DELETE FROM `prj_bom_deduction` WHERE `project_id` = '$_GET[mat_id]'");

	$id = $_GET['mat_id'];
	$sub_project = $_POST['sub_project'];
	//$profit = $_POST['profit'];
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

$sqlg = mysqli_query($con,"SELECT * FROM `prj_bill_material` WHERE `project_name` = '$idt' AND sub_id ='$sub_project' AND status = '1'");
$getvtype = mysqli_fetch_object($sqlg);


$bom_bill = mysqli_query($con,"SELECT * FROM `prj_bill_material` WHERE `project_name` = '$idt' AND sub_id ='$sub_project' AND status = '1' AND (first_aprv_status='1'  AND  second_aprv_status='1')");

$ftbom_bill = mysqli_num_rows($bom_bill);

 $vtype = $getvtype->v_type;
  $v_types =$vtype+1;

if($ftbom_bill>0){

$query = "UPDATE `prj_bill_material` SET `project_name`='$id',`sub_id`='$sub_project', `tender_file` = '$file_name', `purchase_status`='0',`first_aprv_status`='0', `first_aprv_by`='', `second_aprv_status`='0',`second_aprv_by`='', `unique_id`='$random',`created_on`='$created_on',`v_type`='$v_types',`status`='1' WHERE `project_name` = $id";

}else{


$query = "UPDATE `prj_bill_material` SET `project_name`='$id',`sub_id`='$sub_project', `tender_file` = '$file_name', `purchase_status`='0',`first_aprv_status`='0', `first_aprv_by`='', `second_aprv_status`='0',`second_aprv_by`='', `unique_id`='$random',`created_on`='$created_on',`status`='1' WHERE `project_name` = $id";


}

	$sql = mysqli_query($con , $query);

	if($sql) {

		$materials = count($_POST['material_name']);
		for($i=0; $i < $materials ; $i++) { 

			$mtrl_upd = $_POST['mtrl_upd'][$i];
			$qty_upd = $_POST['qty_upd'][$i];
			$bms_supl_upd = $_POST['bms_supl_upd'][$i];
			$bms_work_upd = $_POST['bms_work_upd'][$i];
        	$material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
        	$habbitat_name = mysqli_real_escape_string($con, $_POST['habbitat_name'][$i]);
        	$supplier_edit = $_POST['supplier_edit'][$i];
        	$bom_tat = $_POST['bom_tat'][$i];
        	$bom_kit = $_POST['bom_kit'][$i];
        	$bom_item_no = $_POST['bom_item_no'][$i];
        	$bom_part_no = $_POST['bom_part_no'][$i];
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
			$mid = $_POST['mid'][$i];

			if(($mtrl_upd == $material_name) || ($qty_upd == $qty) || ($bms_supl_upd == $sub_work) || ($bms_work_upd == $sub_work_new) ){
				$update_status = $_POST['update_status'][$i];
			}else{
				$update_status = '0';
			}
    		
        if($mid!=""){

			$new_query = "UPDATE `prj_material_info` SET `bom_tat`='$bom_tat',`bom_kit`='$bom_kit',`bom_item_no`='$bom_item_no',`bom_part_no`='$bom_part_no',`material_name`='$material_name',`supplier`='$supplier_edit',`uom`='$uom',`qty`='$qty',`per_pc`='$per_pc',`total_pc`='$total_pc',`gst_percent`='$gst_percent', `gst_value`='$gst_value', `total_amount`='$total_amount', `project_id`='$id', `sub_id`='$sub_project', `unique_id`='$random', `status`='1', `update_status`='$update_status', `created_on`='$created_on',`sub_work`='$sub_work', `sub_work_new`='$sub_work_new', `consumption`='$consumption',`tech_spec`='$tech_spec',`tech_req`='$tech_req',`process_time`='$process_time',`process_time_to`='$process_time_to',`transport_time`='$transport_time',`lead_time`='$lead_time',`habbitat`='$habbitat_name' where id='$mid'";
			    
	    	$new_sql = mysqli_query($con, $new_query);
		}else{

			$new_query = "INSERT INTO `prj_material_info` (`bom_tat`, `bom_kit`, `bom_item_no`, `bom_part_no`, `material_name`, `supplier`, `uom`, `qty`, `per_pc`, `total_pc`, `gst_percent`, `gst_value`, `total_amount`, `project_id`, `sub_id`, `unique_id`, `status`, `update_status`, `created_on`,`sub_work`, `sub_work_new`, `consumption`,`tech_spec`,`tech_req`,`process_time`,`process_time_to`,`transport_time`, `lead_time`,`habbitat`) VALUES ('$bom_tat','$bom_kit', '$bom_item_no', '$bom_part_no', '$material_name', '$supplier_edit', '$uom', '$qty', '$per_pc', '$total_pc', '$gst_percent', '$gst_value', '$total_amount', '$id', '$sub_project', '$random', '1', '$update_status', '$created_on','$sub_work', '$sub_work_new', '$consumption','$tech_spec','$tech_req','$process_time','$process_time_to','$transport_time','$lead_time','$habbitat_name')"; 

	    	$new_sql = mysqli_query($con, $new_query);

		}
	}

		$lbr = count($_POST['bms_work_upd1']);
		for ($j=0; $j < $lbr; $j++) { 
			
			$work = $_POST['work1'][$j];
			$sub_work_lbr = $_POST['bms_work_upd1'][$j];
			$sub_work_supply = $_POST['bms_supply_upd1'][$j];
			$vendor_uom = $_POST['uom1'][$j];
			$vendor_height = $_POST['height1'][$j];
			$vendor_length = $_POST['length1'][$j];
			$vendor_width = $_POST['width1'][$j];
			$vendor_qty = $_POST['qty1'][$j];
			$vendor_rate = $_POST['rate1'][$j];
			$vendor_total = $_POST['total1'][$j];
			$vndr_prcnt = $_POST['prcnt1'][$j];

			$ins_labour = mysqli_query($con,"INSERT INTO `prj_bom_labour` (`work`, `sub_work_lbr`, `sub_work_supply`, `vendor_uom`, `vendor_height`, `vendor_length`, `vendor_width`, `vendor_qty`, `vendor_rate`, `vendor_total`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$work', '$sub_work_lbr', '$sub_work_supply', '$vendor_uom', '$vendor_height', '$vendor_length', '$vendor_width', '$vendor_qty', '$vendor_rate', '$vendor_total', '$id', '$sub_project', '$random', '1', '$created_on') ");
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
		//header( "refresh:2;url=vw_order.php?id=$idt" ); 
		//exit(); 
		//header("Location: vw_order.php?id=$idt&msg=$msg");

?>

<script type="text/javascript">
	document.location="addbomdtlspage.php?msg=<?php echo $msg ?>";
	//setTimeout(function(){location.href="vw_order.php?id=<?php //echo $idt ?>"} , 3000);
</script>


<?php	
}
}
?>
<?php

if(isset($_GET['id'])){

$uni = $_GET['id'];	
$new = "SELECT x.*, y.pname,y.id as prid,y.ptype as ptype FROM `prj_order` x, `prj_project` y WHERE x.id = '$uni' AND x.project_name = y.id AND  x.status ='1' ";
$ress = mysqli_query($con,$new);
$rows = mysqli_fetch_assoc($ress); 
 $prjid=$rows['prid'];
 $ptype=$rows['ptype'];



}else{
$uni = $_GET['mat_id'];	
$new = "SELECT x.*, y.pname,y.id as prid,y.ptype as ptype FROM `prj_order` x, `prj_project` y WHERE x.id = '$uni' AND x.project_name = y.id AND  x.status ='1'";
$ress = mysqli_query($con,$new);
$rows = mysqli_fetch_assoc($ress);
 $prjid=$rows['prid'];
 $ptype=$rows['ptype'];

}

?>

<?php
if(isset($_GET['id'])){
$unit = $_GET['id'];	
$new = "SELECT y.spname,y.id FROM `prj_order` x, `prj_subproject` y, `prj_order_details` z WHERE x.id = '$unit' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND  x.status ='1' ";
$rest = mysqli_query($con,$new);
$rowm = mysqli_fetch_assoc($rest);
 $subprjid =$rowm['id'];
								 
}else{

$uni = $_GET['mat_id'];	
$new = "SELECT y.spname,y.id FROM `prj_order` x, `prj_subproject` y, `prj_order_details` z WHERE x.id = '$uni' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND x.status ='1' ";
$rest = mysqli_query($con,$new);
$rowm = mysqli_fetch_assoc($rest);
$subprjid =$rowm['id'];
}
?>
<?php 
$get_suuply = mysqli_query($con,"SELECT suply_cost From prj_manpower_tow where project_id='$prjid' and sproject_id IN ('$subprjid') ");

$get_supplyres = mysqli_fetch_object($get_suuply);

 $supply_cost = $get_supplyres->suply_cost;

 $get_hab = mysqli_query($con,"SELECT  x.project_id,x.subprj_id,y.habbitat,y.id FROM prj_village_qty x,prj_village_qty_detail y where project_id='$prjid' and subprj_id='$subprjid' and x.id = y.prj_vill_id group BY y.habbitat");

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
			th {
    background: white;
    position: sticky;
    top: 50px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
  }
  
  .fxtbl thead tr {
    background: aliceblue;
    position: sticky;
    top: 50px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
  }

  .focus:focus
    {
        background:black;
        color: white;
    }
    .focus{
      color: brown;
      text-decoration: none;
      font-size: 10px;
      font-weight: bolder;
    }
    
    a:focus{
        color:green;
        font-size:11px;
        font-weight:bolder;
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
<style type="text/css">
  .cursor{
    pointer-events: none;
    opacity: 0.4;
  }
</style>
<script>
    $(document).ready(function() {
      $("[id='material_name1']").change(function() { 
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
	$bmq = mysqli_query($con,"SELECT sub_id FROM prj_bill_material WHERE project_name = '$uni' ");
	$ftbmq = mysqli_fetch_object($bmq);
	$spji = $ftbmq->sub_id;

	$newsub = mysqli_query($con,"SELECT y.spname,y.id FROM `prj_order` x, `prj_subproject` y, `prj_order_details` z WHERE x.id = '$uni' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND x.status ='1' ");
	$ftsub = mysqli_fetch_object($newsub);
	$spji = $ftsub->id;

	$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC ");
	$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC "); 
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
    var z = $('.newappend').length+2;
;
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
          $(wrap).append('<div class="col-lg-12 newappend" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><div class="col-lg-3" style="height:10px;"> <div class="form-group"> <label for="habbitat_name">Habbitat</label> <select name="habbitat_name[]" id="habbitat_name'+z+'"  class="form-control" required> <option value="">Select Habbitat Name</option> <?php while ($gat_hab = mysqli_fetch_object($get_hab)){echo '<option value="'.$gat_hab->id.'">'.$gat_hab->habbitat .'</option>';}?> </select> </div></div><div class="col-lg-3" style="height:10px;"> <div class="form-group"> <label for="material_name">Material Name</label> <select name="material_name[]" id="material_name'+z+'" data-id="'+z+'" class="form-control" required> <option value="">Select Material Name</option> <?php while ($row=mysqli_fetch_object($res)){echo '<option value="'.$row->id.'">'.mysqli_real_escape_string($con,$row->material_name) .'</option>';}?> </select> </div></div><div class="col-lg-3" style="display:none;"> <div class="form-group"> <label for="supplier">Supplier Name</label> <select name="supplier[]" id="supplier" class="form-control" readonly> <option value="">Select Supplier Name</option> <?php while ($rows=mysqli_fetch_object($ress)){echo '<option value="'.$rows->id.'">' . mysqli_real_escape_string($con,$rows->supplier_name) .'</option>';}?> </select> </div></div><div class="col-lg-1"> <div class="form-group"> <label for="unit">UOM</label> <input type="text" name="uom[]" id="uom'+z+'" class="form-control" required readonly placeholder="Enter UOM"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="qty">Quantity</label> <input type="text" name="qty[]" id="qty'+z+'" class="form-control" onkeyup="getValues()" required placeholder="Enter Qty"> </div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="per_pc">Basic Amount/Unit</label> <input type="text" name="per_pc[]" id="per_pc" class="form-control" onkeyup="getValues()" placeholder="Enter Basic Amount" readonly> </div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="total_pc">Total Basic Amount</label> <input type="text" name="total_pc[]" id="total_pc" class="form-control" readonly onkeyup="getValues()" placeholder="Enter Amount"> </div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="gst_percent">GST %</label> <input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()" placeholder="Enter GST %" readonly> </div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="gst_value">GST Value</label> <input type="text" name="gst_value[]" id="gst_value" class="form-control" readonly onkeyup="getValues()" placeholder="Enter GST Value"></div></div><div class="col-lg-2" style="display:none;"> <div class="form-group"> <label for="total_amount">Total Amount</label> <input type="text" name="total_amount[]" id="total_amount" class="form-control" readonly placeholder="Enter Total Amount"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">BMS (Supply)</label> <select name="sub_work[]" id="sub_work'+z+'" data-id="'+z+'" class="form-control" required> <option value="">Select Billing Milestone</option> <?php while ($rowt=mysqli_fetch_object($rest)){echo '<option value="'.$rowt->sid.'">' . $rowt->sub_bms .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">BMS (Work)</label> <select name="sub_work_new[]" id="sub_work_new'+z+'" class="form-control" required> <option value="">Select Billing Milestone</option> <?php while ($rowt1=mysqli_fetch_object($rest1)){echo '<option value="'.$rowt1->sid.'">' . $rowt1->sub_bms .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="consumption">Consumption</label> <select name="consumption[]" id="consumption" class="form-control" required> <option value="">Select</option> <option value="Fixed">Fixed</option> <option value="Variable">Variable</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_spec">Technical Specs</label> <textarea name="tech_spec[]" id="tech_spec" class="form-control" placeholder="Enter Technical Specs"></textarea> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_req">Technical Requirements</label><textarea name="tech_req[]" id="tech_req" class="form-control" required placeholder="Enter Technical Requirements"></textarea> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="process_time">Order Processing Time</label> <input type="text" name="process_time[]" id="process_time" class="form-control" placeholder="in Days" > </div></div><div class="col-lg-2"> <div class="form-group"> <label for="process_time_to">Processing Time To Dispatch</label> <input type="text" name="process_time_to[]" id="process_time_to" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="transport_time">Transportation Time</label> <input type="text" name="transport_time[]" id="transport_time" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="lead_time">Lead Time</label> <input type="text" name="lead_time[]" id="lead_time" class="form-control" placeholder="Enter Lead Time"> </div></div><button id="addrem" class="btn btn-danger btn-xs remove"  style="float:right;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}

		$('#material_name'+z).selectize({
	          sortField: 'text'
	      });


		$("#material_name"+z).change(function() { 
			var k = $(this).attr('data-id');  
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

<?php

     if($supply_cost =='No'){
 ?>

		 $("#sub_work"+z).change(function() { 
		  
             var subwrk = $(this).val();    
             var dataId = $(this).attr('data-id');  
             var subwrkindex = $(this).prop('selectedIndex');
            if(subwrk!=''){
              $("#sub_work_new"+dataId).prop('selectedIndex', subwrkindex).addClass("cursor");
            }
            else{
              $("#sub_work_new"+dataId).val('');
            }
         });
<?php } ?>
			$("#qty"+z).keyup(function(){
				var kq = z-1;
				var qty = $(this).val();
				if(/^[A-Za-z0-9\-\s]+$/.test(qty) == false) {
	        alert('Special Characters are not allowed.');
	        $('#qty'+kq).focus();
	        return false;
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
		$bmq = mysqli_query($con,"SELECT sub_id FROM prj_bill_material WHERE project_name = '$uni' ");
		$ftbmq = mysqli_fetch_object($bmq);
		$spji = $ftbmq->sub_id;
		$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND  `bms_type` = 'Supply' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC");

		$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC "); 

	}
	if(isset($_GET['mat_id'])){
		$uni = $_GET['mat_id'];	
		$bmq = mysqli_query($con,"SELECT sub_id FROM prj_bill_material WHERE project_name = '$uni' ");
		$ftbmq = mysqli_fetch_object($bmq);
		$spji = $ftbmq->sub_id;
		$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC ");

		$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC"); 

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
      $('#material_name1,#sb_ids,#sb_id').selectize({
          sortField: 'text'
      });
  });
</script>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#bomsbmt").click(function(){


		var wrapper = $(".newappend"); //Fields wrapper
		<?php if(isset($_GET['id'])){ ?>
            var q = wrapper.length+1;
        <?php }else{?>
           var q = wrapper.length;     
        <?php  } ?>

            var myarray = [];
            for(var i=0; i<q; i++)
            {
             
              var k =i+1;
              var a = $('#material_name' + k).val();

              var b = $('#sub_work' + k).val();
              var c = $('#sub_work_new' + k).val();
              var test = a+"/"+b+"/"+c;
              //alert(test);
             
              myarray[i] = test;

            }

            for (i = 0; i < q; i++) {
              var k =i+1;
              var flag = false;
              for (j = 0; j < q; j++) {
              var x =j+1;
                if (i == j || myarray[i] == "" || myarray[j] == "")
                continue;
                if (myarray[i] == myarray[j]) {
                  flag = true;

                  $("#material_name"+k).siblings().css("border","2px solid #ebd834");
                  $("#sub_work"+k).css("border","2px solid #ebd834");
                  $("#sub_work_new"+k).css("border","2px solid #ebd834");
                  $("#material_name"+x).siblings().css("border","2px solid #ebd834");
                  $("#sub_work"+x).css("border","2px solid #ebd834");
                  $("#sub_work_new"+x).css("border","2px solid #ebd834");
                  alert("Duplicate Record Entry");
                  return false; 
                } 

                if (flag == false)
                $("#material_name"+k).siblings().css("border","");
                $("#sub_work"+k).css("border","");
                $("#sub_work_new"+k).css("border","");
                $("#material_name"+x).siblings().css("border","");
                $("#sub_work"+x).css("border","");
                $("#sub_work_new"+x).css("border","");
              }
            }


	var contbms = $("#contbms").val();
	
	var restcoun =$("#restcoun").val();
	var project_name = $("#project_name").val();
	var material_name = $("#material_name1").val();
	var habbitat_name = $("#habbitat_name").val();
	var spec = $("#tech_spec").val();
	var qty = $("#qty").val();
	var uom = $("#uom").val();
	var sub_work = $("#sub_work1").val();
	var consumption = $("#consumption").val();
	var sb_ids     = $("#sb_ids").val();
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
	else if( habbitat_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");
	
	alert("Select habbitat Name");
	$('#habbitat_name').focus();
	return false;
	}
	
	else if( material_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");
	$('#material_name1').css("border","2px solid #ec1313");
	alert("Select Material Name");
	$('#material_name1').focus();
	return false;
	}
	else if( uom ==''){
	$('#project_name,#material_name1').css("border","1px solid #D3D3D3");

	$('#uom').css("border","2px solid #ec1313");
	alert("Select UOM");
	$('#uom').focus();
	return false;
	}
	else if( qty ==''){
	$('#project_name,#material_name1,#uom').css("border","1px solid #D3D3D3");

	$('#qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#qty').focus();
	return false;
	}
	else if(/^[A-Za-z0-9\-\s]+$/.test(qty) == false) {
    alert('Special Characters are not allowed.');
    $('#qty').focus();
    return false;
	}
	else if( sub_work ==''){
	$('#project_name,#material_name1,#uom,#qty').css("border","1px solid #D3D3D3");

	$('#sub_work1').css("border","2px solid #ec1313");
	alert("Enter Billing Milestone");
	$('#sub_work1').focus();
	return false;
	}
	else if( consumption ==''){
	$('#project_name,#material_name1,#uom,#qty,#sub_work1').css("border","1px solid #D3D3D3");

	$('#consumption').css("border","2px solid #ec1313");
	alert("Enter Consumption");
	$('#consumption').focus();
	return false;
	}
	else if( spec ==''){
	$('#project_name,#material_name1,#uom,#qty,#sub_work1,#consumption').css("border","1px solid #D3D3D3");

	$('#tech_spec').css("border","2px solid #ec1313");
	alert("Add Specification");
	$('#tech_spec').focus();
	return false;
	}
	else if(restcoun != contbms){
	//$('#sb_id').css("border","2px solid #ec1313");
	//alert("Enter Work value of all Billing Milestone");
	//$('#sb_id').focus();
	//return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script>
	$(document).ready(function(){
		$("#qty").keyup(function(){
			var qty = $(this).val();
			if(/^[A-Za-z0-9\-\s]+$/.test(qty) == false) {
        alert('Special Characters are not allowed.');
        $('#qty').focus();
        return false;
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
					<button onClick='javascript:location.href="addbomdtlspage.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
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
								$prjid=$rows['prid'];
							}else{

								$uni = $_GET['mat_id'];	
								$new = "SELECT x.*, y.pname,y.id as prid FROM `prj_order` x, `prj_project` y WHERE x.id = '$uni' AND x.project_name = y.id AND  x.status ='1'";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_assoc($ress);
								$prjid=$rows['prid'];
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
								 $subprjid =$rowm['id'];
								 
							}else{

								$uni = $_GET['mat_id'];	
								$new = "SELECT y.spname,y.id FROM `prj_order` x, `prj_subproject` y, `prj_order_details` z WHERE x.id = '$uni' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND x.status ='1' ";
								$rest = mysqli_query($con,$new);
								$rowm = mysqli_fetch_assoc($rest);
								$subprjid =$rowm['id'];
							}
							?>
							<div class="form-group">
		                      <label for="sub_project">Sub Project</label>
							  	<select name="sub_project" id="sub_project" class="form-control" readonly>
									<?php echo "<option value='" . $rowm['id'] ."'>" . $rowm['spname']."</option>";?>
								</select>
		                    </div>
						</div>
						<!-- get supply cost-->

						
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
						<?php 
					$get_hab = mysqli_query($con,"SELECT  x.project_id,x.subprj_id,y.habbitat,y.id FROM prj_village_qty x,prj_village_qty_detail y where project_id='$prjid' and subprj_id='$subprjid' and x.id = y.prj_vill_id group BY y.habbitat");
							
							?>
						<div class="col-lg-3" style="height: 10px;">
								<div class="form-group">
								<label for="habbitat_name">Habbitat</label>
								<select name="habbitat_name[]" id="habbitat_name" class="form-control">
							  		<option value="">Select Habbitat Name</option>
									<?php while ($gat_hab = mysqli_fetch_array($get_hab)) { ?>
										<?php echo "<option value='" . $gat_hab['id'] ."'>" . $gat_hab['habbitat']."</option>";
									} ?>
									
								</select>
							</div>
						</div>
						<div class="col-lg-3" style="height: 10px;">
							<?php
								$sel = "SELECT * from prj_material WHERE status= '1' ORDER BY `material_name` ASC";
								$res = mysqli_query($con,$sel); 
							?>

						
							<div class="form-group">
								<label for="material_name">Material Name</label>
								<select name="material_name[]" id="material_name1" class="form-control">
							  		<option value="">Select Material Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . mysqli_real_escape_string($con,$row['material_name'])."</option>";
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
								<input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()">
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
								 $spji = $rowm['id'];
								$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC ");


							?>
							<div class="form-group">
								<label for="sub_work">BMS (Supply)</label>
								<select name="sub_work[]" id="sub_work1" class="form-control">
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
								$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC"); 
							?>
							<div class="form-group">
								<label for="sub_work_new">BMS (Work)</label>
								<select name="sub_work_new[]" id="sub_work_new1" class="form-control">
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
		$bmq = mysqli_query($con,"SELECT sub_id FROM prj_bill_material WHERE project_name = '$uni' ");
	$ftbmq = mysqli_fetch_object($bmq);
	$spji = $ftbmq->sub_id;
		$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC ");
	$rest1 = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY `sub_bms` ASC "); 
	}
?>

<script>
	$(document).ready(function() {
    var max_field      = 100; //Maximum input boxes allowed
    var wrap         = $(".fieldGroup"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    var z = $('.newappend').length+1;
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 newappend" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><input type="hidden" name="bom_tat[]" id="bom_tat" readonly> <input type="hidden" name="bom_kit[]" id="bom_kit" readonly> <input type="hidden" name="bom_item_no[]" id="bom_item_no" readonly> <input type="hidden" name="bom_part_no[]" id="bom_part_no" readonly> <input type="hidden" name="update_status[]" id="update_status" value="0" readonly><div class="col-lg-3" style="height:10px;"> <div class="form-group"> <label for="habbitat_name">Habbitat</label> <select name="habbitat_name[]" id="habbitat_name'+z+'" class="form-control" required> <option value="">Select Habbitat Name</option> <?php while ($gat_hab = mysqli_fetch_object($get_hab)){echo '<option value="'.$gat_hab->id.'">'.$gat_hab->habbitat .'</option>';}?> </select> </div></div><div class="col-lg-3" style="height:10px;"> <div class="form-group"> <label for="material_name">Material Name</label> <select name="material_name[]" id="material_name'+z+'" data-id="'+z+'" class="form-control" required> <option value="">Select Material Name</option> <?php while ($row=mysqli_fetch_object($res)){echo '<option value="'.$row->id.'">' . mysqli_real_escape_string($con,$row->material_name) .'</option>';}?> </select> </div></div><div class="col-lg-1"> <div class="form-group"> <label for="unit">UOM</label> <input type="text" name="uom[]" id="uom'+z+'" class="form-control" required readonly placeholder="Enter UOM"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="qty">Quantity</label> <input type="text" name="qty[]" id="qty'+z+'" class="form-control" onkeyup="getValues()" required placeholder="Enter Qty"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">BMS (Supply)</label> <select name="sub_work[]" id="sub_work'+z+'" data-id="'+z+'" class="form-control" required> <option value="">Select Billing Milestone</option> <?php while ($rowt=mysqli_fetch_object($rest)){echo '<option value="'.$rowt->sid.'">' . $rowt->sub_bms .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">BMS (Work)</label> <select name="sub_work_new[]" id="sub_work_new'+z+'" class="form-control" required> <option value="">Select Billing Milestone</option> <?php while ($rowt1=mysqli_fetch_object($rest1)){echo '<option value="'.$rowt1->sid.'">' . $rowt1->sub_bms .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="consumption">Consumption</label> <select name="consumption[]" id="consumption" class="form-control" required> <option value="">Select</option> <option value="Fixed">Fixed</option> <option value="Variable">Variable</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_spec">Technical Specs</label> <textarea name="tech_spec[]" id="tech_spec" class="form-control" placeholder="Enter Technical Specs"></textarea> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_req">Technical Requirements</label><textarea name="tech_req[]" id="tech_req" class="form-control" required placeholder="Enter Technical Requirements"></textarea></div></div><div class="col-lg-2"> <div class="form-group"> <label for="process_time">Order Processing Time</label> <input type="text" name="process_time[]" id="process_time" class="form-control" placeholder="in Days" > </div></div><div class="col-lg-2"> <div class="form-group"> <label for="process_time_to">Processing Time To Dispatch</label> <input type="text" name="process_time_to[]" id="process_time_to" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="transport_time">Transportation Time</label> <input type="text" name="transport_time[]" id="transport_time" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="lead_time">Lead Time</label> <input type="text" name="lead_time[]" id="lead_time" class="form-control" placeholder="Enter Lead Time"> </div></div><div class="form-group remove" id="remove"> <br><button id="addrem" class="btn btn-xs btn-danger remove" style="float:right;">X</button> </div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}

		$('#material_name'+z).selectize({
          sortField: 'text'
      	});

		
		$("#material_name"+z).change(function() { 
			var k =  $(this).attr('data-id');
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
     <?php

     if($supply_cost =='No'){
     ?>
      	$("#sub_work"+z).change(function() { 
		  
             var subwrk = $(this).val();    
             var dataId = $(this).attr('data-id');  
             var subwrkindex = $(this).prop('selectedIndex');
            if(subwrk!=''){
              $("#sub_work_new"+dataId).prop('selectedIndex', subwrkindex).addClass("cursor");
            }
            else{
              $("#sub_work_new"+dataId).val('');
            }
         });

      <?php } ?>

		$("#qty"+z).keyup(function(){
			var ku = z-1;
			var qty = $(this).val();
			if(/^[A-Za-z0-9\-\s]+$/.test(qty) == false) {
        alert('Special Characters are not allowed.');
        $('#qty'+ku).focus();
        return false;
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
		$fetch = mysqli_query($con,"SELECT x.*, TRIM('%' FROM x.`gst_percent`) AS gstnew , y.`material_name` as `material_namee`, y.`id` as mid, z.`supplier_name`, z.`id` as `sid`, a.`sub_bms`, a.`id` as `subid`,b.`habbitat` as `habname`,b.`id` as `vid` FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_sub_bms` a ,`prj_village_qty_detail` b WHERE x.`project_id` = $ide AND x.`material_name` = y.`id` AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND x.`supplier` = z.`id` AND x.`sub_work` = a.`id` AND x.`status` = '1' AND  x.`aprv_status`!= '2' AND b.`id`=x.`habbitat`");
											
			$m = 1;									
		$cnt_rows = mysqli_num_rows($fetch);

	}

	if (isset($_GET['mat_id'])){for ($i=1; $i<=$cnt_rows; $i++) {	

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
		<input type="hidden" name="uniid" id="uniid" value="<?php echo $fetchall-> unique_id; ?>">

	    <input type="hidden" name="mid[]" value="<?=$fetchall->id?>">

	    <div class="col-lg-3" style="height: 10px;">
	    	<?php $get_habs = mysqli_query($con,"SELECT  x.project_id,x.subprj_id,y.habbitat,y.id FROM prj_village_qty x,prj_village_qty_detail y where project_id='$prjid' and subprj_id='$subprjid' and x.id = y.prj_vill_id group BY y.habbitat"); ?>
								<div class="form-group">
								<label for="habbitat_name">Habbitat</label>
								<select name="habbitat_name[]" id="habbitat_name" class="form-control">
									<?php 
						      echo "<option value='" . $fetchall->habbitat ."'>" . $fetchall->habname."</option>";
									?>
					 		  		<option value="">Select Habbitat Name</option>
									<?php while ($gat_hb = mysqli_fetch_array($get_habs)) { ?>
										<?php echo "<option value='" . $gat_hb['id'] ."'>" . $gat_hb['habbitat']."</option>";
									} ?>
									
								</select>
							</div>
						</div>
		
		<div class="col-lg-3" style="height: 10px;">
			<?php
				$sel = "SELECT * from prj_material WHERE status= '1'";
				$res = mysqli_query($con,$sel);
			?>
			<div class="form-group">
				<label for="material_name">Material Name</label>
				<select name="material_name[]" id="material_name<?php echo $i;?>" class="form-control">
					<?php 
							echo "<option value='" . $fetchall->mid ."'>" . $fetchall->material_namee."</option>";
					?>
			  <option value="">Select Material Name</option> -->
					<?php while ($row = mysqli_fetch_array($res)) { ?>
						<?php echo "<option value='" . $row['id'] ."'>" . $row['material_name']."</option>";
					} ?>
				</select>
			</div>
		</div>


<input type="hidden" name="mtrl_upd[]" id="mtrl_upd" value="<?php echo $fetchall->material_name; ?>">
<input type="hidden" name="qty_upd[]" id="qty_upd" value="<?php echo $fetchall->qty; ?>">
<input type="hidden" name="bms_supl_upd[]" id="bms_supl_upd" value="<?php echo $fetchall->sub_work; ?>">
<input type="hidden" name="bms_work_upd[]" id="bms_work_upd" value="<?php echo $fetchall->sub_work_new; ?>">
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
					<input type="text" name="qty[]" id="qty<?php echo $i; ?>" class="form-control" onkeyup="getValues()"  value="<?php echo $fetchall->qty;  ?>" required>
				</div>
			</div>

			<script>
				$(document).ready(function(){
					$("#qty<?php echo $i; ?>").keyup(function(){
						var qty = $(this).val();
						if(/^[A-Za-z0-9\-\s]+$/.test(qty) == false) {
			        		alert('Special Characters are not allowed.');
			        		$('#qty<?php echo $i; ?>').focus();
			        		return false;
			    		}
					});
				});
			</script>
			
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
					<input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->gstnew; ?>" readonly>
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
					<input type="text" name="total_amount[]" id="total_amount" class="form-control" readonly value="<?php echo $fetchall->total_amount;?>" readonly>
				</div>
			</div>
			<div class="col-lg-2">
				<?php
					$uni = $_GET['mat_id'];	
					$spji = $rowm['id'];
					$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY a.`id` ASC "); 
				?>
				<div class="form-group">
					<label for="sub_work">BMS (Supply)</label>
					<select name="sub_work[]" id="sub_work<?php echo $i; ?>" class="form-control">
						<?php echo "<option value='" . $fetchall->subid ."'>" . $fetchall->sub_bms."</option>";
						?>
				  		<option value="">Select Billing Milestone</option> -->
						<?php  while ($rowt = mysqli_fetch_array($rest)) { ?>
							<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['sub_bms']."</option>";
						} ?>
					</select>
				</div>
			</div>
			<div class="col-lg-2">
				<?php
					$uni = $_GET['mat_id'];	
					$fetchsn = mysqli_query($con,"SELECT a.`sub_bms`, a.`id` as `subid` FROM `prj_material_info` x, `prj_sub_bms` a WHERE x.`project_id` = $uni AND x.`id` = $fetchall->id AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND x.`sub_work_new` = a.`id` AND x.`status` = '1'");

					$rest = mysqli_query($con,"SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY a.`id` ASC "); 
				?>
				<div class="form-group">
					<label for="sub_work_new">BMS (Work)</label>
					<select name="sub_work_new[]" id="sub_work_new<?php echo $i; ?>" class="form-control">
						<?php
							while ($ftchsn = mysqli_fetch_object($fetchsn)) {
								echo "<option value='" . $ftchsn->subid ."'>" . $ftchsn->sub_bms."</option>";
							}
						?>
				  		<option value="">Select Billing Milestone</option> -->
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
						<?php 
							echo "<option value='" . $fetchall->consumption ."'>" . $fetchall->consumption."</option>";
						?>
						<option value="">Select</option>
						<option value="Fixed">Fixed</option>
						<option value="Variable">Variable</option>
					</select>
				</div>
			</div>
<?php

     if($supply_cost =='No'){
 ?>
	<script>
	        $(document).ready(function() {
	    	var pi = '<?php echo $i; ?>';
	      $("#sub_work"+pi).change(function() { 
	      	var subwrk=$(this).val();
	    	//alert(subwrk);
	      	//alert("HELLO");
	        var subwrkindex=$("#sub_work"+pi).prop('selectedIndex');
	            if(subwrk!=''){
	              $("#sub_work_new"+pi).prop('selectedIndex', subwrkindex).addClass("cursor");
	            }
	            else{
	              $("#sub_work_new"+pi).val('');
	            }
	      });
	    });
	        </script>
        <?php
        } 
        ?>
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
				<!--<button id="remove_field" class="btn btn-xs btn-danger remove" style="margin-top: 25px;float: right;">X</button>-->
			<?php } ?>
		</div>
		<?php $m++; } }  ?>
	</div>
	</fieldset>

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
				
				<fieldset>
					<legend><h6><b>Work Value / Labour Expenditure</b></h6></legend>

					<div class="fieldLabour">
						<?php if(!isset($_GET['mat_id'])){ ?>
							<!-- <div class="col-lg-12"> -->
								<?php
									$uni = $_GET['id'];	
									$spji = $rowm['id'];
									$rest = mysqli_query($con,"SELECT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND a.`bms_type` = 'Work' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY a.`sub_bms` ASC");

									$restcoun = mysqli_num_rows($rest);

									$uni = $_GET['id'];	
									$spji = $rowm['id'];
									$rest1 = mysqli_query($con,"SELECT a.`sub_bms`,a.`id` as spid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND a.`bms_type` = 'Supply' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY a.`sub_bms` ASC");
									
								?>

								<div class="col-lg-12">
									<input type="hidden" name="unqt" id="unqt" value="<?php echo $_SESSION['UNIQUE']; ?>">
									<input type="hidden" name="restcoun" id="restcoun" value="<?php echo $restcoun;?>">
									<div class="col-lg-3">
										<div class="form-group">
											<label>BMS (Supply)</label>
											<select class="form-control" name="sb_ids" id="sb_ids">
												<option value="">Select BMS</option>
												<?php  
													while($rtw1 = mysqli_fetch_object($rest1)){
														echo "<option value='$rtw1->spid'>$rtw1->sub_bms</option>";
													}
												?>
											</select>
										</div>
									</div>

									<div class="col-lg-3">
										<div class="form-group">
											<label>BMS (Work)</label>
											<select class="form-control" name="sb_id" id="sb_id">
												<option value="">Select BMS</option>
												<?php  
													while($rtw = mysqli_fetch_object($rest)){
														echo "<option value='$rtw->sid'>$rtw->sub_bms</option>";
													}
												?>
											</select>
										</div>
									</div>
								</div>

								<script>
								    $(document).ready(function() {
								      $("#sb_id").change(function() { 
								        var sbm = $(this).val();
								        var sbmsp = $('#sb_ids').val();
								        var unqt = $('#unqt').val();
								        var pname = $("#project_name").val();
								        var spnm = $("#sub_project").val();
								   		//alert(sbm);
								        if(sbm != "") {
								          $.ajax({
								            url:"get_bom_lbr.php",
								            data:{sb_no:sbm,sb_spl:sbmsp,unqno:unqt,spj:spnm,prjname:pname},
								            type:'POST',
								            success:function(response) {
								              var resp = $.trim(response);
								              //alert(resp);
								              $("#sbdtl").html(resp);
								            }
								          });
								        } else {
								          $("#sbdtl").html("No Details Found");
								        }
								      });
								    });
								</script>

				        		<script>
								    $("#sb_id").change(function(){
								    	//$("#reqsbmt").hide();
								    	var sb_id = $(this).val();

								    	if(sb_id != ''){
								    		$("#sbdtl").show();
								    		$("#addMat").show();
								    	}else{
								    		$("#addMat").hide();
								    	}
								    });
								</script>

								

								<script>
									$(document).on('click','#addMat',function(e) {
										$("#sbdtl").hide();
								      	$("#addMat").hide();
								      	$("#vw_dtls").show();
								      	$("#isid1").removeAttr('style');
									    var data = $("#sbdtl").find('*').serialize();
									    $.ajax({
									        data: data,
									        type: "POST",
									        url: "input_sb_form.php",
									        success: function(e){
									            alert("Data Submitted Successfully");
									        }
										});
									});
								</script>

								<script>
								    $(document).ready(function() {
								      	$("#vw_dtls").click(function() { 
								      		//$("#reqsbmt").show();
								        	var unq = $("#unqt").val();
											//alert(unq);
								        
									        if(unq != "") {
									        	$.ajax({
									          		url:"ftch_bom_lbr.php", 
									            	data:{unqi:unq},
									            	type:'POST',
									            	success:function(response) {
									              		var resp = $.trim(response);
									              		//alert(response);
									              		$("#view_all").html(resp);
									            	}
									          	});
									        } 
								      	});
								    });
								</script>

								<script>
									$(document).on("keyup", ".qtyunit", function() {
										var sum = 0;
										$(".qtyunitm").each(function() {
											sum += +$(this).val();
										});
										$("#ttl").val(sum);
									});
								</script>

				        	<!-- </div> -->
				        	<!-- <div class="accordion"> -->
          						
				        		<div id="sbdtl"></div>
				        		<input type="button" name="addMat" id="addMat" style="float: right;display: none;font-weight: bolder;" class="btn btn-success mr-2" value="ADD">

				        		<div class="col-lg-12" id="vw_mat" style="margin-top: 20px;">
									<div class="col-lg-4">
										<input type="button" class="btn btn-warning" name="vw_dtls" id="vw_dtls" style="display: none;" value="VIEW DETAILS">
									</div>
								</div>

								<div class="col-lg-12" id="view_all" style="margin-top: 15px;">
									
								</div>
						
						<?php }  ?>
					</div>

					<?php if(isset($_GET['mat_id'])){ ?>

						<?php
							$prid = $_GET['mat_id'];
							$try = mysqli_query($con,"SELECT unique_id FROM prj_bill_material WHERE project_name = '$prid' ");
							$ftr = mysqli_fetch_object($try); 
						?>

						<script type="text/javascript">
							function getedtdtls2()
								{
									if (document.getElementById('unqt') != null) {
								    	var unqidd = document.getElementById('unqt').value;
								    }
									//alert(unqidd);
									$('#isid1').load('get_refresh_bom.php?unq='+unqidd).fadeIn('fast');
								}
						</script>

						<input type="hidden" name="unqt" id="unqt" value="<?php echo $ftr->unique_id; ?>">

						<input type="button" name="refresh" id="refresh" style="float: right;margin-top: 10px;font-weight: bolder;" class="btn btn-warning mr-2" value="REFRESH">
						<div id="isid1" class="isid1">
						<div class="col-lg-12" style="border:3px double cadetblue;margin-top: 10px;">

							<?php   
                          
                
                $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`sub_bms` FROM `prj_bom_labour` x, `prj_sub_bms` y WHERE x.`project_id`= $prid AND x.`sub_work_lbr` = y.`id` AND y.first_stage_aprrove='1' AND y.sec_stage_approve='1' AND x.`status`='1' GROUP BY y.`sub_bms` ");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
            
            <table class="table table-bordered table-hover" style="margin-top: 10px;">
              <thead>
                <tr>
                  <th>Billing Milestone</th>
                  <th>Sl. No</th>
                  <th>Vendor Work</th>
                  <th>UOM</th>
                  <th>Height</th>
                  <th>Length</th>
                  <th>Width</th>
                  <th>Quantity</th>
                  <th>Rate</th>
                  <th>Total Cost</th>
                  <th>Percentage</th>
                  <th>Action</th>
                </tr>
              </thead>

              
                              
                  <tbody>

                    <?php
                      $sql_fetch1 = mysqli_query($con,"SELECT x.*,y.`sub_bms` FROM `prj_bom_labour` x, `prj_sub_bms` y WHERE x.`project_id`= $prid AND x.`sub_work_lbr` = y.`id` AND x.`status`='1' AND y.first_stage_aprrove='1' AND y.sec_stage_approve='1' AND x.`sub_work_lbr` = '$fetchs->sub_work_lbr' "); 
                      $cntu = mysqli_num_rows($sql_fetch1);
                      
                    ?>

                    <td rowspan="<?php echo $cntu+1; ?>" style="background: lightgreen;font-weight: bold;">
                      <?php if (isset($fetchs->sub_bms)) { echo $fetchs->sub_bms; } ?>
                    </td>

                    <?php
                      $jk = 1;
                      while ($fetchs1 = mysqli_fetch_object($sql_fetch1)) {
                    ?>

                    <tr>
                    	
                      <td><?php echo $jk; ?>
                      	<input type="hidden" name="bms_work_upd1[]" id="bms_work_upd1" value="<?php echo $fetchs1->sub_work_lbr; ?>">
                				<input type="hidden" name="bms_supply_upd1[]" id="bms_supply_upd1" value="<?php echo $fetchs1->sub_work_supply; ?>">
                  	  </td>
                      <td><?php if (isset($fetchs1->work)) { echo $fetchs1->work; } ?>
                      	<input type="hidden" name="work1[]" id="work1" value="<?php echo $fetchs1->work; ?>">
                      </td>
                      <td><?php if (isset($fetchs1->vendor_uom)) { echo $fetchs1->vendor_uom; } ?>
                      	<input type="hidden" name="uom1[]" id="uom1" value="<?php echo $fetchs1->vendor_uom; ?>">
                  	  </td>
                  	  <td><?php if (isset($fetchs1->vendor_height)) { echo $fetchs1->vendor_height; } ?>
                      	<input type="hidden" name="height1[]" id="height1" value="<?php echo $fetchs1->vendor_height; ?>">
                  	  </td>
                  	  <td><?php if (isset($fetchs1->vendor_length)) { echo $fetchs1->vendor_length; } ?>
                      	<input type="hidden" name="length1[]" id="length1" value="<?php echo $fetchs1->vendor_length; ?>">
                  	  </td>
                  	  <td><?php if (isset($fetchs1->vendor_width)) { echo $fetchs1->vendor_width; } ?>
                      	<input type="hidden" name="width1[]" id="width1" value="<?php echo $fetchs1->vendor_width; ?>">
                  	  </td>
                      <td><?php echo $fetchs1->vendor_qty." Nos"; ?>
		                  	<input type="hidden" name="qty1[]" id="qty1" value="<?php echo $fetchs1->vendor_qty; ?>">
		              		</td>
                      <td><?php echo "Rs. ".$fetchs1->vendor_rate; ?>
                      		<input type="hidden" name="rate1[]" id="rate1" value="<?php echo $fetchs1->vendor_rate; ?>">
                  	  </td>
                      <td><?php echo "Rs. ".$fetchs1->vendor_total; ?>
                      		<input type="hidden" name="total1[]" id="total1" value="<?php echo $fetchs1->vendor_total; ?>">
                  	  </td>
                      <td>
                      	<?php 
                      		$sql_fetchmx = mysqli_query($con,"SELECT *,SUM(vendor_total) as ttv FROM `prj_bom_labour`  WHERE `unique_id` = '$ftr->unique_id' AND sub_work_lbr = '$fetchs1->sub_work_lbr'");
		                    $ftmx = mysqli_fetch_object($sql_fetchmx);
		                    $str = $ftmx->ttv;
		                    $ttl = $fetchs1->vendor_total;

		                    $prct = round(($ttl/$str)*100,3);
		                    echo $prct;

                      		// if (isset($fetchs1->vendor_prcnt)) { echo $fetchs1->vendor_prcnt; }  
                      	?>
                      		<input type="hidden" name="prcnt1[]" id="prcnt1" value="<?php echo $prct; ?>">
                  	  </td>
                      <td align="center">
		                <a href="javascript:rcDelete('<?php echo $fetchs1->id; ?>','<?php echo $fetchs1->unique_id; ?>')" >
							<i class="fa fa-close" aria-hidden="true" style="color:red;"></i>
						</a>
		              </td>
                    </tr>
                    <script type="text/javascript">
		            	function rcDelete(rcid,unq)
						{
							$('#isid1').load('get_del_bom.php?rcid='+rcid).fadeIn('fast');
						}
		            </script>

                  <?php $jk++; } ?>
                  </tbody>
                
                <tr>
                  <td><b>Total</b></td>
                  <td colspan="5"></td>
                  <td>
                    <?php
                      $resultmat= mysqli_query($con,"SELECT SUM(vendor_total) AS totalvndr FROM prj_bom_labour WHERE `project_id`=$prid AND sub_work_lbr = '$fetchs->sub_work_lbr' ");
                      $rowto = mysqli_fetch_assoc($resultmat); 
                      $sumtotalv = $rowto['totalvndr'];
                    ?>
                      <h5><b></b><?php echo "<b>Rs. " .number_format($sumtotalv). "</b>" ?></h5>
                  </td>
                </tr>
              </table>

              <?php $i++;} ?>
						</div>
</div>

<script>
    $(document).ready(function() {
      	$("#refresh").click(function() { 
        	var unq = $("#unqt").val();
        	if(unq != "") {
          		$.ajax({
           			url:"get_refresh_bom.php",
            		data:{unqd:unq},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		$("#isid1").html(resp);
	            	}
          		});
        	} else {
          		$("#isid1").html("<p>NO RECORDS FOUND</p>");
        	}
      	});
    });
</script>



<?php
	$uni = $_GET['mat_id'];	
	$spji = $rowm['id'];
	$rest = mysqli_query($con,"SELECT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND a.`bms_type` = 'Work' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY a.`sub_bms` ASC");



	$uni = $_GET['mat_id'];
	$spji = $rowm['id'];	
	$rest1 = mysqli_query($con,"SELECT a.`sub_bms`,a.`id` as spid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND a.`bms_type` = 'Supply' AND a.first_stage_aprrove='1' AND a.sec_stage_approve='1' AND FIND_IN_SET('$spji',a.`sproject_id`) ORDER BY a.`sub_bms` ASC");
?>



			<div class="col-lg-12" style="margin-top: 20px;">
				
				<div class="col-lg-3">
					<div class="form-group">
						<label>BMS (Supply)</label>
						<select class="form-control" name="sb_ids" id="sb_ids">
							<option value="">Select BMS</option>
							<?php  
								while($rtw1 = mysqli_fetch_object($rest1)){
									echo "<option value='$rtw1->spid'>$rtw1->sub_bms</option>";
								}
							?>
						</select>
					</div>
				</div>

				<div class="col-lg-3">
					<div class="form-group">
						<label>BMS (Work)</label>
						<select class="form-control" name="sb_id" id="sb_id">
							<option value="">Select BMS</option>
							<?php  
								while($rtw = mysqli_fetch_object($rest)){
									echo "<option value='$rtw->sid'>$rtw->sub_bms</option>";
								}
							?>
						</select>
					</div>
				</div>

				<div class="col-lg-3">
					<div class="form-group">
						
					</div>
				</div>
			</div>


				<script>
				    $(document).ready(function() {
				      $("#sb_id").change(function() { 
				        var sbm = $(this).val();
				        var sbmsp = $('#sb_ids').val();
				        var unqt = $('#unqt').val();
				        var prj = '<?php echo $_GET['mat_id']; ?>';
				        //alert(prj);
				        var pname = $("#project_name").val();
				        var spnm = $("#sub_project").val();
				   		//alert(sbm);
				        if(sbm != "") {
				          $.ajax({
				            url:"get_bom_lbr_edit.php",
				            data:{sb_no:sbm,sb_spl:sbmsp,unqno:unqt,pnm:prj,spj:spnm,prjname:pname},
				            type:'POST',
				            success:function(response) {
				              var resp = $.trim(response);
				              //alert(resp);
				              $("#sbdtl").html(resp);
				            }
				          });
				        } else {
				          $("#sbdtl").html("No Details Found");
				        }
				      });
				    });
				</script>

          		<script>
				    $("#sb_id").change(function(){
				    	//$("#reqsbmt").hide();
				    	var sb_id = $(this).val();

				    	if(sb_id != ''){
				    		$("#sbdtl").show();
				    		$("#addMat").show();
				    	}else{
				    		$("#addMat").hide();
				    	}
				    });
				</script>

				<script>
					$(document).on('click','#addMat',function(e) {
						$("#sbdtl").hide();
				      	$("#addMat").hide();
				      	//$("#vw_dtls").show();
				      	$("#isid1").removeAttr('style');
					    var data = $("#sbdtl").find('*').serialize();
					    $.ajax({
					        data: data,
					        type: "POST",
					        url: "input_sb_form_edit.php",
					        success: function(e){
					            alert("Data Submitted Successfully");
					        }
						});
					});
				</script>

				<script>
					$(document).on("keyup", ".qtyunit", function() {
						var sum = 0;
						$(".qtyunitm").each(function() {
							sum += +$(this).val();
						});
						$("#ttl").val(sum);
					});
				</script>

				        	<!-- </div> -->
				        	<!-- <div class="accordion"> -->
          						
				        		<div id="sbdtl"></div>
				        		<input type="button" name="addMat" id="addMat" style="float: right;display: none;font-weight: bolder;" class="btn btn-success mr-2" value="ADD">

				        		<!-- <div class="col-lg-12" id="vw_mat" style="margin-top: 20px;">
									<div class="col-lg-4">
										<input type="button" class="btn btn-warning" name="vw_dtls" id="vw_dtls" style="display: none;" value="VIEW DETAILS">
									</div>
								</div>

								<div class="col-lg-12" id="view_all" style="margin-top: 15px;">
									
								</div> -->

							
					<?php } ?>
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
					   <div class="col-lg-2">
							
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="site_transport_percent">Percent</label>
								<input type="text" name="site_transport_percent" id="site_transport_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->site_transport_percent; }?>">
							</div>
						</div>
						<?php  if($ptype=='Powerplant'){?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="site_transport_amount">Amount</label>
								<input type="text" name="site_transport_amount" id="site_transport_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->site_transport_amount; } ?>">
							</div>
						</div>
					<?php } ?>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Dept Comission</h5>
						</div>
						<div class="col-lg-2">
							
						</div>
						
						<div class="col-lg-2">

							<div class="form-group">
								<label for="dept_comision_percent">Percent</label>
								<input type="text" name="dept_comision_percent" id="dept_comision_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->dept_comision_percent; } ?>">
							</div>
						</div>
						<?php  if($ptype=='Powerplant'){?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="dept_comision_amount">Amount</label>
								<input type="text" name="dept_comision_amount" id="dept_comision_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->dept_comision_amount; } ?>">
							</div>
						</div>
					<?php } ?>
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
						<?php  if($ptype=='Powerplant'){?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="tds_it_amount">Amount</label>
								<input type="text" name="tds_it_amount" id="tds_it_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->tds_it_amount; } ?>">
							</div>
						</div>
					<?php } ?>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>GST</h5>
						</div>
						
						<div class="col-lg-2">
							
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gst_percent_other">Percent</label>
								<input type="text" name="gst_percent_other" id="gst_percent_other" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->gst_percent_other; } ?>">
							</div>
						</div>
						<?php  if($ptype=='Powerplant'){?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gst_amount">Amount</label>
								<input type="text" name="gst_amount" id="gst_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->gst_amount; } ?>">
							</div>
						</div>
					<?php }?>
					</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Management Exp</h5>
						</div>
						
						<div class="col-lg-2">
							
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="management_exp_percent">Percent</label>
								<input type="text" name="management_exp_percent" id="management_exp_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->management_exp_percent; } ?>">
							</div>
						</div>
						<?php  if($ptype=='Powerplant'){?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="management_exp_amount">Amount</label>
								<input type="text" name="management_exp_amount" id="management_exp_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->management_exp_amount; } ?>">
							</div>
						</div>
					<?php } ?>
					</div>
					
					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Security Deposit</h5>
						</div>
						
						<div class="col-lg-2">
							
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="security_deposit_percent">Percent</label>
								<input type="text" name="security_deposit_percent" id="security_deposit_percent" class="form-control" value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->security_deposit_percent; } ?>">
							</div>
						</div>
						<?php  if($ptype=='Powerplant'){?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="security_deposit_amount">Amount</label>
								<input type="text" name="security_deposit_amount" id="security_deposit_amount" class="form-control" readonly value="<?php if(isset($_GET['mat_id'])){ echo $ftdd->security_deposit_amount; } ?>">
							</div>
						</div>
					<?php } ?>
					</div>

					<div class="col-lg-12"><br>
						<div class="col-lg-3"><br>
					    <?php 
					    
							$getpval = mysqli_query($con,"SELECT project_value,unit_cost from prj_valuation WHERE project_id='$prjid' and subprj_id='$subprjid' AND first_stage_aprrove ='1' AND second_stage_aprrove ='1' ");
				                 $respval =mysqli_fetch_object($getpval);

				                  $project_value = $respval->project_value;
				                   $unitvalue = $respval->unit_cost;
                            
				  
				                $getqty = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,id from prj_village_qty where project_id='$prjid' and subprj_id='$subprjid'");

				                   $countvillage = mysqli_num_rows($getqty);
                                     if($countvillage>0)
				                   {
				                    $res = mysqli_fetch_object($getqty);
				                    $bmqtyallv = $res->bmqty_allvill;
				                     $bmqtyallb = $res->allbill_smqty;

				                   if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
				                  $unit_cal = $unitvalue;

				                    }
				                  elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
				                   
				                   $unit_cal = $project_value;
				                  }
				                  elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
				                   $unit_cal = $unitvalue;
				                  }
				                  elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
				                   $unit_cal = $project_value;
				                  }
				                  }else{
				                	 $unit_cal = $unitvalue;
				                }

				              
                              ?>
							<?php
							/*if(isset($_GET['id'])){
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
								
							}*/
							?>
							<?php  if($ptype=='Powerplant'){?>
							<label for="unit_cost">Total Bill Amount</label>
							
							<input type="text" name="unit_cost" id="unit_cost" value="<?php echo number_format((float)$unit_cal, 2, '.', '');?>" readonly class="form-control"> 
						<?php } ?>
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
<?php

     if($supply_cost =='No'){
 ?>

        <script>
        $(document).on("change","#sub_work1", function(e){ 
             var subwrk=$(this).val();
             var subwrkindex=$("#sub_work1").prop('selectedIndex');
            if(subwrk!=''){
              $('#sub_work_new1').prop('selectedIndex', subwrkindex).addClass("cursor");
            }
            else{
              $('#sub_work_new1').val('');
            }
          });
        </script>
<?php 
} 
?>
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
