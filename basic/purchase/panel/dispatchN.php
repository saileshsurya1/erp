<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
 
 $_SESSION['UNQ']= date('Ymdhis');
 $random_id = $_SESSION['UNQ'];

 ?>

 <?php
if(isset($_POST['dissbmt'])){

	$ordr_dte = $_POST['ordr_dte'];
	$suplr_name_id = $_POST['suplr_name_id'];
	$org_name_id = $_POST['org_name_id'];
	$billing_state_id = $_POST['billing_state_id'];
	$project_type = $_POST['prj_type'];
	//$inv_no = mysqli_real_escape_string($con,$_POST['inv_no']);
	//$invc_dte = $_POST['invc_dte'];
	$prj_id = $_POST['prj_id'];
	$sp_id = $_POST['sprj_id'];
	$no_of_bags = mysqli_real_escape_string($con,$_POST['no_of_bags']);
	$transporter = mysqli_real_escape_string($con,$_POST['transporter']);
	$trpt_mode = mysqli_real_escape_string($con,$_POST['trpt_mode']);
	$vehicle = mysqli_real_escape_string($con,$_POST['vehicle']);
	$consgnmnt_no = mysqli_real_escape_string($con,$_POST['consgnmnt_no']);
	$dispatch_from = mysqli_real_escape_string($con,$_POST['dispatch_from']);
	$dispatch_date = mysqli_real_escape_string($con,$_POST['dispatch_date']);
	$dsptch_frm_cntct_no = mysqli_real_escape_string($con,$_POST['dsptch_frm_cntct_no']);
	$dispatch_to = mysqli_real_escape_string($con,$_POST['dispatch_to']);
	$expctd_arrvl_date = mysqli_real_escape_string($con,$_POST['expctd_arrvl_date']);
	$dsptch_to_cntct_no = mysqli_real_escape_string($con,$_POST['dsptch_to_cntct_no']);
	$freight_amnt = mysqli_real_escape_string($con,$_POST['freight_amnt']);
	$freight_type = mysqli_real_escape_string($con,$_POST['freight_type']);
	$advnce_amnt = mysqli_real_escape_string($con,$_POST['advnce_amnt']);
	$final_amnt = mysqli_real_escape_string($con,$_POST['final_amnt']);
	$arrval_date = mysqli_real_escape_string($con,$_POST['arrval_date']);
	$godwn_id = mysqli_real_escape_string($con,$_POST['godwn_id']);
	$ref_unq_id = $_POST['ref_unq_id'];
	$created_on = date('Y-m-d H:i:s');
    $unique_id = $_POST['random'];
    $arrvl_flag = 0;
	
	$inv_cnt = count($_POST['inv_no']);
    for ($j=0; $j <$inv_cnt; $j++){
	$inv_no = mysqli_real_escape_string($con,$_POST['inv_no'][$j]);
	$invc_dte = $_POST['invc_dte'][$j];
	
	$gt_mnth=date('m', strtotime($invc_dte));
	if($gt_mnth<=3) {
	$gt_yearzz = date('Y', strtotime($invc_dte));
	$gt_year=$gt_yearzz-1;
	}else{
	$gt_year=date('Y', strtotime($invc_dte));	
	}

	$result = mysqli_query($con,"SELECT `id` FROM `prj_dispatch` WHERE `status`='1' AND `suplr_name_id`=" . $suplr_name_id. " AND `inv_no` = '" .$inv_no."' AND YEAR(`invc_dte`) = '".$gt_year."'");
        $cnt1 = mysqli_num_rows($result);
   if($cnt1==0){
    $query = "INSERT INTO `prj_dispatch`(`ordr_dte`, `suplr_name_id`, `org_name_id`,`bill_addrss_id`, `inv_no`, `invc_dte`,`manuf_type`, `prj_id`,`no_of_bags`, `transporter`, `trpt_mode`, `vehicle`, `consgnmnt_no`, `dispatch_from`, `dispatch_date`, `dsptch_frm_cntct_no`, `dispatch_to`, `expctd_arrvl_date`, `dsptch_to_cntct_no`, `freight_amnt`, `freight_type`, `advnce_amnt`, `final_amnt`, `arrval_date`, `godwn_id`,`ref_unq_id` ,`created_on`, `unique_id`,`arrvl_flag`,`status`) VALUES ('$ordr_dte', '$suplr_name_id', '$org_name_id','$billing_state_id', '$inv_no', '$invc_dte','$project_type', '$prj_id','$no_of_bags', '$transporter', '$trpt_mode', '$vehicle', '$consgnmnt_no', '$dispatch_from', '$dispatch_date', '$dsptch_frm_cntct_no', '$dispatch_to', '$expctd_arrvl_date', '$dsptch_to_cntct_no', '$freight_amnt', '$freight_type', '$advnce_amnt', '$final_amnt', '$arrval_date', '$godwn_id','$ref_unq_id' ,'$created_on', '$unique_id','$arrvl_flag','1')";
	

	$sql = mysqli_query($con , $query);
     }
	}
	
	if($sql){
		$cnt = count($_POST['trnst_matid']);
    for ($i=0; $i <$cnt; $i++){
       $trnst_matid = $_POST['trnst_matid'][$i];
       $trnst_uom = $_POST['trnst_uom'][$i];
       $trnst_ordr_qty = $_POST['trnst_ordr_qty'][$i];
       $trnst_dip_qty = $_POST['trnst_dip_qty'][$i];
      
      

       $prqry = mysqli_query($con, "INSERT INTO `prj_dispatch_material`(`trnst_matid`, `trnst_uom`, `trnst_ordr_qty`, `trnst_dip_qty`, `unique_id`, `status`) VALUES ('$trnst_matid', '$trnst_uom', '$trnst_ordr_qty', '$trnst_dip_qty', '$unique_id', '1')");


    }
    $check = true;
	$follw_dte = date('Y-m-d');
	$po_qry_in = mysqli_query($con, "SELECT DISTINCT (x.`po_no`) FROM `prj_dispatch_initial_po_material` x, `prj_dispatch` y WHERE x.`unique_id` = y.`unique_id`  AND y.`status`='1' AND x.`unique_id`='$unique_id'");
	while ($ft_po = mysqli_fetch_object($po_qry_in)){
		 $po_qry = mysqli_query($con, "SELECT x.`modl_id`,x.`ordr_qty`as l FROM `prj_dispatch_initial_po_material` x, `prj_material` y,`prj_dispatch` z WHERE x.`modl_id`=y.`id` AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`po_no`='".$ft_po->po_no."' GROUP BY x.`modl_id`"); 
                    while($roww = mysqli_fetch_object($po_qry)) {
						$inv_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`po_no`='".$ft_po->po_no."' AND x.`modl_id` = ".$roww->modl_id." GROUP BY x.`unique_id`,x.`ref_inv_no`) AS o") ;					$disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);	
						if($roww->l == $disp_qty_qry->k) {
							
						}else{
							mysqli_query($con,"UPDATE `prj_po_order` SET `follow_up_status`='3',`followup_dte`='$follw_dte' WHERE `po_no`='".$ft_po->po_no."'");
							$check = false;
						}
						if($check){
							mysqli_query($con,"UPDATE `prj_po_order` SET `follow_up_status`='5',`followup_dte`='$follw_dte', `complt_dte`='$follw_dte' WHERE `po_no`='".$ft_po->po_no."'");
						}
					}						
	}
	
	}

if($sql){
//include_once('mtrlmvntntfcn.php'); 
	$msg = "Transit Details Added Successfully.";
}

}

  ?>

  <?php
if(isset($_POST['updissbmt'])){

	$id = $_GET['id'];
	$prj_id = $_POST['prj_id'];
	$no_of_bags = mysqli_real_escape_string($con,$_POST['no_of_bags']);
	$transporter = mysqli_real_escape_string($con,$_POST['transporter']);
	$trpt_mode = mysqli_real_escape_string($con,$_POST['trpt_mode']);
	$vehicle = mysqli_real_escape_string($con,$_POST['vehicle']);
	$consgnmnt_no = mysqli_real_escape_string($con,$_POST['consgnmnt_no']);
	$dispatch_from = mysqli_real_escape_string($con,$_POST['dispatch_from']);
	$dispatch_date = mysqli_real_escape_string($con,$_POST['dispatch_date']);
	$dsptch_frm_cntct_no = mysqli_real_escape_string($con,$_POST['dsptch_frm_cntct_no']);
	$dispatch_to = mysqli_real_escape_string($con,$_POST['dispatch_to']);
	$expctd_arrvl_date = mysqli_real_escape_string($con,$_POST['expctd_arrvl_date']);
	$dsptch_to_cntct_no = mysqli_real_escape_string($con,$_POST['dsptch_to_cntct_no']);
	$freight_amnt = mysqli_real_escape_string($con,$_POST['freight_amnt']);
	$freight_type = mysqli_real_escape_string($con,$_POST['freight_type']);
	$advnce_amnt = mysqli_real_escape_string($con,$_POST['advnce_amnt']);
	$final_amnt = mysqli_real_escape_string($con,$_POST['final_amnt']);
	$arrval_date = mysqli_real_escape_string($con,$_POST['arrval_date']);
	$godwn_id = mysqli_real_escape_string($con,$_POST['godwn_id']);

	$upqry = "UPDATE `prj_dispatch` SET `prj_id`='$prj_id',`no_of_bags`='$no_of_bags',`transporter`='$transporter',`trpt_mode`='$trpt_mode',`vehicle`='$vehicle',`consgnmnt_no`='$consgnmnt_no',`dispatch_from`='$dispatch_from',`dispatch_date`='$dispatch_date',`dsptch_frm_cntct_no`='$dsptch_frm_cntct_no',`dispatch_to`='$dispatch_to',`expctd_arrvl_date`='$expctd_arrvl_date',`dsptch_to_cntct_no`='$dsptch_to_cntct_no',`freight_amnt`='$freight_amnt',`freight_type`='$freight_type',`advnce_amnt`='$advnce_amnt',`final_amnt`='$final_amnt',`arrval_date`='$arrval_date',`godwn_id`='$godwn_id' WHERE `unique_id`=".$id;

	$upsql = mysqli_query($con,$upqry);

	if($upsql){

		$msg = "Transit Details Updated Successfully.";
	}
}


   ?>
<?php

if(isset($_GET['id'])){

$id = $_GET['id'];

$ftqry = mysqli_query($con,"SELECT DISTINCT(x.unique_id),x.*,y.`supplier_name`,z.`inventory_name`,a.`organisation` FROM `prj_dispatch` x,`prj_supplier` y,`prj_inventory` z , `prj_organisation` a WHERE  x.`suplr_name_id`=y.`id` AND x.`godwn_id`=z.`id` AND x.`org_name_id`=a.`id` /*AND x.`status`='1'*/ AND x.`unique_id`=".$id." GROUP BY x.`unique_id`");
$result = mysqli_fetch_object($ftqry);

}
 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Dispatch Order :" ;} ?> : Suryam Group</title>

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
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
			.glyphicon{
				line-height: 0 !important;
			}
		</style>
		
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
		       <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
          <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>
 <script type="text/javascript">//serach option in select box
   $(document).ready(function () {
      $("#suplr_name_id").selectize({
          sortField: 'text'
      });	  
  });


</script> 
<script>
  $(document).keypress(
  function(event){
    if (event.which == '13') {
      event.preventDefault();
    }
});
</script>
<script>
   $(function () {
    //$('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({format:'YYYY-MM-DD'});
	 $('.datetimepicker').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
<script>

	$(document).ready(function(){

	$("#dissbmt").click(function(){
			
	var suplr_name_id = $("#suplr_name_id").val();
	var org_name_id = $("#org_name_id").val();
	var billing_state_id = $("#billing_state_id").val();
	//var inv_no =$("#inv_no").val();
	//var invc_dte = $("#invc_dte").val();
    var no_of_bags = $("#no_of_bags").val(); 
	var transporter =  $("#transporter").val();
	var trpt_mode = $("#trpt_mode").val(); 
	var vehicle =  $("#vehicle").val();
	var consgnmnt_no =  $("#consgnmnt_no").val();
	var dispatch_from =  $("#dispatch_from").val();
	var dispatch_date =  $("#dispatch_date").val();
	var dsptch_frm_cntct_no =  $("#dsptch_frm_cntct_no").val();
	var dispatch_to =  $("#dispatch_to").val();
	var expctd_arrvl_date =  $("#expctd_arrvl_date").val();
	var dsptch_to_cntct_no =  $("#dsptch_to_cntct_no").val();
	var freight_amnt =  $("#freight_amnt").val();
	var freight_type =  $("#freight_type").val();
	var advnce_amnt = $("#advnce_amnt").val();	
	var godwn_id = $("#godwn_id").val();


if (suplr_name_id == ''){
$('#suplr_name_id').css("border","2px solid #ec1313");

alert("Select Supplier Name.");
$('#suplr_name_id').focus();
$('#suplr_name_id-selectized').focus();
return false;

}

else if (org_name_id == ''){
$('#org_name_id').css("border","2px solid #ec1313");

alert("Select Organisation Name.");
$('#org_name_id').focus();

return false;

}

else if (billing_state_id == ''){
$('#billing_state_id').css("border","2px solid #ec1313");

alert("Select Billing State Name.");
$('#billing_state_id').focus();

return false;

}

/*else if (inv_no == '') {
$('#suplr_name_id').css("border","1px solid #D3D3D3");
$('#org_name_id').css("border","1px solid #D3D3D3");
$('#inv_no').css("border","2px solid #ec1313");
alert("Enter Invoice Number");
$('#inv_no').focus();
return false;

}
else if (invc_dte == '') {
$('#suplr_name_id,#org_name_id,#inv_no').css("border","1px solid #D3D3D3");

$('#invc_dte').css("border","2px solid #ec1313");
alert("Enter Invoice Date.");
$('#invc_dte').focus();
return false;

}*/
else if (no_of_bags == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte').css("border","1px solid #D3D3D3");

$('#no_of_bags').css("border","2px solid #ec1313");
alert("Enter No. Of Bags.");
$('#no_of_bags').focus();
return false;

}
else if (transporter == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags').css("border","1px solid #D3D3D3");

$('#transporter').css("border","2px solid #ec1313");
alert("Enter Transporter.");
$('#transporter').focus();
return false;

}
else if (transporter == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags').css("border","1px solid #D3D3D3");

$('#transporter').css("border","2px solid #ec1313");
alert("Enter Transporter.");
$('#transporter').focus();
return false;

}
else if (trpt_mode == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter').css("border","1px solid #D3D3D3");

$('#trpt_mode').css("border","2px solid #ec1313");
alert("Select Mode.");
$('#trpt_mode').focus();
return false;

}
else if (vehicle == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode').css("border","1px solid #D3D3D3");

$('#vehicle').css("border","2px solid #ec1313");
alert("Enter Vehicle.");
$('#vehicle').focus();
return false;

}
else if (consgnmnt_no == '') {
$('#suplr_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle').css("border","1px solid #D3D3D3");

$('#consgnmnt_no').css("border","2px solid #ec1313");
alert("Enter Consignment No.");
$('#consgnmnt_no').focus();
return false;

}
else if (dispatch_from == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no').css("border","1px solid #D3D3D3");

$('#dispatch_from').css("border","2px solid #ec1313");
alert("Enter Dispatch From.");
$('#dispatch_from').focus();
return false;

}
else if (dispatch_date == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from').css("border","1px solid #D3D3D3");

$('#dispatch_date').css("border","2px solid #ec1313");
alert("Enter Dispatch Date.");
$('#dispatch_date').focus();
return false;

}
else if (dsptch_frm_cntct_no == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date').css("border","1px solid #D3D3D3");

$('#dsptch_frm_cntct_no').css("border","2px solid #ec1313");
alert("Enter Contact No.");
$('#dsptch_frm_cntct_no').focus();
return false;

}
// else if (dsptch_frm_cntct_no.length != 10) {
// $('#suplr_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date').css("border","1px solid #D3D3D3");

// $('#dsptch_frm_cntct_no').css("border","2px solid #ec1313");
// alert("Contact No. Must Be 10 Digits.");
// $('#dsptch_frm_cntct_no').focus();
// return false;

// }
// else if (dsptch_frm_cntct_no != isNaN) {
// $('#suplr_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date').css("border","1px solid #D3D3D3");

// $('#dsptch_frm_cntct_no').css("border","2px solid #ec1313");
// alert("Contact No. Should Be Numbers Only.");
// $('#dsptch_frm_cntct_no').focus();
// return false;

// }
else if (dispatch_to == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date,#dsptch_frm_cntct_no').css("border","1px solid #D3D3D3");

$('#dispatch_to').css("border","2px solid #ec1313");
alert("Enter Dispatch To.");
$('#dispatch_to').focus();
return false;

}
else if (expctd_arrvl_date == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date,#dsptch_frm_cntct_no,#dispatch_to').css("border","1px solid #D3D3D3");

$('#expctd_arrvl_date').css("border","2px solid #ec1313");
alert("Enter Expected Arrival Date.");
$('#expctd_arrvl_date').focus();
return false;

}
else if (dsptch_to_cntct_no == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date,#dsptch_frm_cntct_no,#dispatch_to,#expctd_arrvl_date').css("border","1px solid #D3D3D3");

$('#dsptch_to_cntct_no').css("border","2px solid #ec1313");
alert("Enter Contact No.");
$('#dsptch_to_cntct_no').focus();
return false;

}

else if (freight_amnt == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date,#dsptch_frm_cntct_no,#dispatch_to,#expctd_arrvl_date,#dsptch_to_cntct_no').css("border","1px solid #D3D3D3");

$('#freight_amnt').css("border","2px solid #ec1313");
alert("Enter Freight Amount.");
$('#freight_amnt').focus();
return false;

} 
else if (freight_type == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date,#dsptch_frm_cntct_no,#dispatch_to,#expctd_arrvl_date,#dsptch_to_cntct_no,#freight_amnt').css("border","1px solid #D3D3D3");

$('#freight_type').css("border","2px solid #ec1313");
alert("Select Freight Type.");
$('#freight_type').focus();
return false;

} 
else if (godwn_id == '') {
$('#suplr_name_id,#org_name_id,#inv_no,#invc_dte,#no_of_bags,#transporter,#trpt_mode,#vehicle,#consgnmnt_no,#dispatch_from,#dispatch_date,#dsptch_frm_cntct_no,#dispatch_to,#expctd_arrvl_date,#dsptch_to_cntct_no,#freight_amnt,#freight_type').css("border","1px solid #D3D3D3");

$('#godwn_id').css("border","2px solid #ec1313");
alert("Select Godown Name.");
$('#godwn_id').focus();
return false;
} 

else{

	return true;
}
		})
	})
</script>
<script>
      $(document).ready(function() {
  var x = 1;        

        $("#add_inv").click(function(e){    
  
var dataId = parseFloat($(this).attr("data-id")); 
                   
          $('#nw_tbl').append('<div class="col-lg-4" style="clear: both; "><div class="form-group"><label for="inv_no">Invoice No.</label><input class="form-control" name="inv_no[]" id="inv_no'+dataId+'" placeholder="Invoice No." autocomplete="off" onChange="getInv('+dataId+');"></div></div><div class="col-lg-4"><label for="invc_dte">Invoice Date</label><input class="form-control" name="invc_dte[]" type="date" id="invc_dte'+dataId+'" placeholder="Enter Dispatch Date" autocomplete="off" onClick="datePicker('+dataId+')"></div></div><div class="col-lg-3" id="bttn'+dataId+'" style="display:none"><div class="form-group"><button type="button" id="po_entry'+dataId+'" class="btn btn-success btn-xs" onClick="getNewPo('+dataId+');">PO Entry</button></div></div>');
                                       
    }); 	 
	 
   x++;      
     
     });
	 
	function getNewPo(a) {
  	$('.selectize-control').css('pointer-events', 'none');
  	$('#inv_no'+a).attr('readonly', 'readonly');
  	$('#invc_dte'+a).attr('readonly', 'readonly');
    
    $("#bttn"+a).hide();
	        var suplr_id= $("#suplr_name_id").val();
		var org_id= $("#org_name_id").val();
		var bill_address_id= $("#billing_state_id").val();
		var inv_id= $("#ref_inv_id").val();
		var prj_type= $('input:radio[name="project_type"]:checked').val();
		var prj_id= $("#prj_id").val();
        var sp_id= $("#sprj_id").val();
        var have_lc= $('input:radio[name="have_lc"]:checked').val();
        var lc_rqst = $("#lc_rqst").val();
 			$.ajax({
                    url:"getmvpo.php",
                    data:{supl_id:suplr_id, org_id:org_id, bill_address_id:bill_address_id, inv_no:inv_id, prj_type:prj_type, prj_id:prj_id, sp_id:sp_id, have_lc:have_lc, lc_rqst:lc_rqst},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#po_no_id").html(resp);                      
 }
  });
  
	
    }
	
	 function getInv(b) {
		

     if($('#inv_no'+b).val() !=""){

        $("#bttn"+b).show();
		var inv_no = $('#inv_no'+b).val();
		$("#ref_inv_id").val(inv_no);
      }
      else{

      	 $("#bttn"+b).hide();
      } 

	var inputs = document.getElementsByName('inv_no[]');
		var ip = $('#inv_no'+b).val();		
        for(var k=0; k<inputs.length-1; k++) {		
			if(ip===inputs[k].value){			
			alert('Invoice number should not be the same.');
			$('#inv_no'+b).val('');
			 $("#bttn"+b).hide();
			}
		}		
     }
	 
	 
	 function getPo(){
  
$("#inv_bttn").hide();
var dataId = parseFloat($("#add_inv").attr("data-id"));
dataId = dataId + 1;
$('#add_inv').attr( 'data-id',dataId)
$("#po_no_id").html(''); 
 $("#matrl_bind").hide();
$("#pr_mtrl_bind").hide();


$("#view_mtrl").html('');                 
          
                                       
    }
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
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Dispatch Order :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the dispatch form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
<!-- -->
				<span style="float:right;">
					<button onClick='window.location.reload();' class="btn btn-warning btn-xs" style="font-weight: bold; margin-left: 10px;">Refresh</button>
				</span>
				<span style="float:right;">
					<button onClick='javascript:location.href="view_dispatch.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" style="clear: both;">
				<fieldset> 
					<legend><h5><b>Dispatch Details:</b></h5></legend>

					<div class="col-lg-12">
                    	<div class="col-lg-4">  
				        	<div class="form-group"> 
				        		<label for="ordr_dte">Date</label>
				        		<input type="text" class="form-control" name="ordr_dte" id="ordr_dte" readonly value="<?php if(isset($_GET['id'])){echo $result->ordr_dte; }else{ echo date('Y-m-d');} ?>">

				             </div>
				        </div>
				        		<div class="col-lg-4">
							<label for="suplr_name_id">Supplier Name</label>
							<select name="suplr_name_id" id="suplr_name_id" class="form-control">
								<?php 

								if(isset($_GET['id'])){

									echo "<option value='" . $result->suplr_name_id."'>" . $result->supplier_name."</option>";
								}

								if(!isset($_GET['id'])) {?>
                              		<option value="">Select Supplier Name</option>
                              		<?php   $sup_qry = mysqli_query($con, "SELECT * from prj_supplier WHERE status= '1' ORDER BY `supplier_name` ASC  ");
						                            
						                            while ($sup_ftch = mysqli_fetch_object($sup_qry)) { 
                                	echo "<option value='" . $sup_ftch->id."'>" . $sup_ftch->supplier_name."</option>";
                              		} }?>
                            	</select>
						</div>
						<div class="col-lg-4">
							<label for="suplr_name_id">Organisation Name</label>
							<select name="org_name_id" id="org_name_id" class="form-control">
								<?php 

								if(isset($_GET['id'])){

									echo "<option value='" . $result->org_name_id."'>" . $result->organisation."</option>";
								}

								if(!isset($_GET['id'])) {?>
                              		<option value="">Select Organisation Name</option>
									<?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' AND `id` NOT IN('0') ");
									 while ($roworg = mysqli_fetch_object($orgn)) { 
										 echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
									  } }?>                              		
                            	</select>
						</div>
						<div class="col-lg-4" style="clear: both;">  
				        	<div class="form-group"> 
				        		<label for="ordr_dte">Billing State</label>				        		
							<select name="billing_state_id" id="billing_state_id" class="form-control">
								<?php 

								if(isset($_GET['id'])){

									$bilqry = mysqli_query($con,"SELECT y.`sname` FROM `pur_address` x,`prj_state` y WHERE x.`sid`=y.`id` AND x.`id`=".$result->bill_addrss_id);

                    $bilfch = mysqli_fetch_object($bilqry);

                    echo "<option value='" . $result->bill_addrss_id ."'>" . $bilfch->sname."</option>";
								}

								if(!isset($_GET['id'])) {?>
                              		<option value="">Select Billing State</option>
									<?php }?>                              		
                            	</select>
				             </div>
				        </div>
				        <div class="col-lg-4">
                           <div class="form-group">
                              <label>Manufacturing Type</label>    
                              <fieldset class="form-group">
                                 <div class="form-check-inline">
                                    <label class="form-check-label">
                                    <input type="radio" class="form-check-input" name="project_type" value="1"> Yes
                                    </label>
                                 </div>
                                 <div class="form-check-inline">
                                    <label class="form-check-label">
                                    <input type="radio" class="form-check-input" name="project_type" value="0" checked> No
                                    </label>
                                 </div>
                              </fieldset> 
                              <input type="hidden" name="prj_type" id="prj_type" value="0" />
                           </div>
                        </div>
                        <div class="col-lg-4">
							<label for="prj_id">Project</label>
				                	
				              <select name="prj_id" id="prj_id" class="form-control" required="">
				              								<?php 
				              								if(isset($_GET['id'])){


$up_ft = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`='$result->prj_id' ");
							 $prj_up_ft = mysqli_fetch_object($up_ft); 
 echo "<option value='" . $prj_up_ft->prj_id."'>" . $prj_up_ft->pname."</option>";
 }?>
			
				              	<option value="">--SELECT--</option>
                              		<?php
                                    $prjct_qry = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`= '1' ORDER BY `pname` ASC");
                                    while($prj_ftch = mysqli_fetch_object($prjct_qry)){
                                               
                                   echo "<option value='" . $prj_ftch->id."'>" . $prj_ftch->pname."</option>";
                              		
                                    }
                                  ?>
                              	</select>
				                	
						</div>
						<div class="col-lg-4" style="clear: both;">
							<label for="prj_id">Sub Project</label>
				                	
				              <select name="sprj_id" id="sprj_id" class="form-control" required="">

				              								<?php 
				              								if(isset($_GET['id'])){

$sp_qry = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`=".$result->sp_id);

$sp_ft = mysqli_fetch_object($sp_qry); 
echo "<option value='" . $ftch->sp_id ."'>" . $sp_ft->spname."</option>";
} if(!isset($_GET['id'])){?>
                
			
				              	<option value="">--SELECT--</option>
                              		<?php }?>
                              	</select>
				                	
						</div>
						<div class="col-lg-4">
                           <div class="form-group">
                              <label>If this Invoice having LC?</label>    
                              <fieldset class="form-group">
                                 <div class="form-check-inline">
                                    <label class="form-check-label">
                                    <input type="radio" class="form-check-input" name="have_lc" value="1"> Yes
                                    </label>
                                 </div>
                                 <div class="form-check-inline">
                                    <label class="form-check-label">
                                    <input type="radio" class="form-check-input" name="have_lc" value="0" checked> No
                                    </label>
                                 </div>
                              </fieldset> 
                              <input type="hidden" name="have_lc" id="have_lc" value="0" />
                           </div>
                        </div>
                        <div class="col-lg-4" id="lc_rqst_div" style="display: none;">
							<label for="lc_rqst">LC Request No.</label>
				                	
				              <input name="lc_rqst" id="lc_rqst" class="form-control" type="text" />

				              								
				                	
						</div>
                        
				   
<?php 

								if(isset($_GET['id'])){
$fetqry = mysqli_query($con,"SELECT x.* FROM `prj_dispatch` x WHERE  x.`status`='1' AND x.`unique_id`=".$id);
while($fetres = mysqli_fetch_object($fetqry)){	?>	
<div class="col-lg-4" style="clear: both;">  
				        	<div class="form-group"> 
				        		<label for="inv_no">Invoice No.</label>
				        		<input type="text" class="form-control" name="inv_no[]" readonly placeholder="Invoice No." value="<?php echo $fetres->inv_no; ?>" autocomplete="off">

				             </div>
				        </div>
						<div class="col-lg-4">
							<label for="invc_dte">Invoice Date</label>
								            	<div class='input-group date' id='datetimepicker'>
				                	<input type="text" class="form-control datetimepicker" name="invc_dte[]" readonly placeholder="Enter Dispatch Date" value="<?php echo $fetres->invc_dte; ?>" autocomplete="off">
				                	<span class="input-group-addon">
				                   		<span class="glyphicon glyphicon-calendar"></span>
				                	</span>
				            	</div>
						
						</div>
<?php }} else{?>			

				    					</div><div class="col-lg-12">
						<div id="nw_tbl" class="row">				
                    	<div class="col-lg-4">  
				        	<div class="form-group"> 
				        		<label for="inv_no">Invoice No.</label>
				        		<input type="text" class="form-control" name="inv_no[]" id="inv_no1" readonly placeholder="Invoice No." value="<?php //if(isset($_GET['id'])){echo $result->inv_no; }?>" autocomplete="off">

				             </div>
				        </div>
				        		<div class="col-lg-4">
							<label for="invc_dte">Invoice Date</label>
								            	
				                	<input type="date" class="form-control" name="invc_dte[]" id="invc_dte1" readonly placeholder="Enter Dispatch Date" value="<?php //if(isset($_GET['id'])){echo $result->invc_dte; } ?>" autocomplete="off">		                	
				            	
						
						</div>
	
						<input type="hidden" name="ref_unq_id" id="ref_unq_id" value="">
						<input type="hidden" name="ref_inv_id" id="ref_inv_id" value="">
						
						
<script>

$(document).ready(function(){

$("#inv_no1").keyup(function() { 

     if($(this).val() !=""){

        $("#bttn1").show();
		var inv_no = $(this).val();
		$("#ref_inv_id").val(inv_no);
      }
      else{

      	 $("#bttn1").hide();
      }        
     });
     
     $('input:radio[name="project_type"]').change(function(){
var ptm_typ= $('input:radio[name="project_type"]:checked').val();

      $('#prj_type').val(ptm_typ);          
                  $.ajax({

                    url:"getmvpo.php",

                    data:{ptm_typ:ptm_typ},

                    type:'POST',

                    success:function(response) {
                     var resp = jQuery.parseJSON(response);
                     
                    // console.log(resp);
                      

                      $("#godwn_id").html(resp.gdnList);
                      
                       $("#prj_id").html(resp.prjList);
          }

    });
 });

     $('input:radio[name="have_lc"]').change(function(){
     	if($('input:radio[name="have_lc"]:checked').val() == '1'){
      $('#lc_rqst_div').css('display', 'block');
  }	else{
    $('#lc_rqst_div').css('display', 'none');
  }	

     });

     $("#prj_id").change(function(){          
                var prj = $("#prj_id").val();                
                  
                            $.ajax({
                    url:"get_sb_prj.php",
                    data:{p_id:prj},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#sprj_id").html(resp);
                                              }
                          });             

                                                });
	 
});
</script> 

<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>
<script>

$(document).ready(function(){
 $("#showdetail").hide();
$("#po_entry1").click(function() { 

  	$('.selectize-control').css('pointer-events', 'none');
  	$('#inv_no1').attr('readonly', 'readonly');
  	$('#invc_dte1').attr('readonly', 'readonly');
    $("#showdetail").show();
    $("#bttn1").hide();
	
	$('#org_name_id').css("pointer-events", "none");
	$('#billing_state_id').css("pointer-events", "none");
    $('.form-check-input').attr("disabled", "true");
    $('#prj_id').css("pointer-events", "none");
    $('#sprj_id').css("pointer-events", "none");
    $('#lc_rqst').css("pointer-events", "none");
    });
  
});

</script>  


<script>

$(document).ready(function(){

	$("#sprj_id").change(function() { 

	

 if($(this).val() !="" && $("#org_name_id").val()!="" && $("#billing_state_id").val()!="" && $("#suplr_name_id").val()!="" && $("#prj_id").val()!=""){

        	$('#inv_no1').removeAttr('readonly');
        	$('#invc_dte1').removeAttr('readonly');
      }
       else{

       	 $('#inv_no1').attr('readonly', 'readonly');
        	$('#invc_dte1').attr('readonly', 'readonly');
        	 $('#inv_no1').val('');
        	$('#invc_dte1').val('');
        	 $("#bttn1").hide();

       }
        
    });

    $("#prj_id").change(function() { 

	

 if($(this).val() !="" && $("#org_name_id").val()!="" && $("#billing_state_id").val()!="" && $("#suplr_name_id").val()!="" && $("#sprj_id").val()!=""){

        	$('#inv_no1').removeAttr('readonly');
        	$('#invc_dte1').removeAttr('readonly');
      }
       else{

       	 $('#inv_no1').attr('readonly', 'readonly');
        	$('#invc_dte1').attr('readonly', 'readonly');
        	 $('#inv_no1').val('');
        	$('#invc_dte1').val('');
        	 $("#bttn1").hide();

       }
        
    });

$("#billing_state_id").change(function() { 

	

 if($(this).val() !="" && $("#org_name_id").val() !="" && $("#suplr_name_id").val() !="" && $("#prj_id").val()!="" && $("#sprj_id").val()!=""){

        	$('#inv_no1').removeAttr('readonly');
        	$('#invc_dte1').removeAttr('readonly');
      }
       else{

       	 $('#inv_no1').attr('readonly', 'readonly');
        	$('#invc_dte1').attr('readonly', 'readonly');
        	 $('#inv_no1').val('');
        	$('#invc_dte1').val('');
        	 $("#bttn1").hide();

       }
        
    });
	
	$("#org_name_id").change(function() { 

	

 if($(this).val() !="" && $("#suplr_name_id").val()!="" && $("#billing_state_id").val()!="" && $("#prj_id").val()!="" && $("#sprj_id").val()!=""){

        	$('#inv_no1').removeAttr('readonly');
        	$('#invc_dte1').removeAttr('readonly');
      }
       else{

       	 $('#inv_no1').attr('readonly', 'readonly');
        	$('#invc_dte1').attr('readonly', 'readonly');
        	 $('#inv_no1').val('');
        	$('#invc_dte1').val('');
        	 $("#bttn1").hide();

       }
        
    });
    
    $("#suplr_name_id").change(function() { 	

 if($(this).val() !="" && $("#org_name_id").val()!="" && $("#billing_state_id").val()!="" && $("#prj_id").val()!="" && $("#sprj_id").val()!=""){

        	$('#inv_no1').removeAttr('readonly');
        	$('#invc_dte1').removeAttr('readonly');
      }
       else{

       	 $('#inv_no1').attr('readonly', 'readonly');
        	$('#invc_dte1').attr('readonly', 'readonly');
        	 $('#inv_no1').val('');
        	$('#invc_dte1').val('');
        	 $("#bttn1").hide();
        	

       }
        
    });	
 
$('input:radio[name="project_type"]').change(function(){	

 if($(this).val() !="" && $("#org_name_id").val()!="" && $("#billing_state_id").val()!="" && $("#suplr_name_id").val()!="" && $("#prj_id").val()!="" && $("#sprj_id").val()!=""){

        	$('#inv_no1').removeAttr('readonly');
        	$('#invc_dte1').removeAttr('readonly');
      }
       else{

       	 $('#inv_no1').attr('readonly', 'readonly');
        	$('#invc_dte1').attr('readonly', 'readonly');
        	 $('#inv_no1').val('');
        	$('#invc_dte1').val('');
        	 $("#bttn1").hide();
        	 

       }

        
    });  
$('input:radio[name="have_lc"]').change(function(){	

 if($(this).val() !="" && $("#org_name_id").val()!="" && $("#billing_state_id").val()!="" && $("#suplr_name_id").val()!="" && $("#prj_id").val()!="" && $("#sprj_id").val()!=""){

        	$('#inv_no1').removeAttr('readonly');
        	$('#invc_dte1').removeAttr('readonly');
      }
       else{

       	 $('#inv_no1').attr('readonly', 'readonly');
        	$('#invc_dte1').attr('readonly', 'readonly');
        	 $('#inv_no1').val('');
        	$('#invc_dte1').val('');
        	 $("#bttn1").hide();
        	 

       }

        
    });
  
});
    </script>  
<script>
    
    $("#org_name_id").change(function() { 
        var org = $("#org_name_id").val();
        if(org != "") {
          $.ajax({
            url:"check_addrs.php",
            data:{o_id:org},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#billing_state_id").html(resp);

            }
          });
        } 
          else if(org == ""){
          $("#billing_state_id").html('<option value="">--Select--</option>');

        }
    });
</script>


<script>
$(document).ready(function(){

	$("#po_entry1").click(function(){

		var suplr_id= $("#suplr_name_id").val();
		var org_id= $("#org_name_id").val();
		var bill_address_id= $("#billing_state_id").val();
        var inv_id = '';
        var prj_type= $('input:radio[name="project_type"]:checked').val();
        var prj_id= $("#prj_id").val();
        var sp_id= $("#sprj_id").val();
        var have_lc= $('input:radio[name="have_lc"]:checked').val();
        var lc_rqst = $("#lc_rqst").val();
		$.ajax({

			url:"getmvpo.php",
			data:{supl_id:suplr_id, org_id:org_id, bill_address_id:bill_address_id, inv_no:inv_id, prj_type:prj_type, prj_id:prj_id, sp_id:sp_id, have_lc:have_lc, lc_rqst:lc_rqst},
			type:'POST',
			
			           success:function(response) {
                      var resp = $.trim(response);
                      $("#po_no_id").html(resp);

                    }
		})
	})

})

	</script>
<script>
$(document).ready(function(){
	$("#po_no_id").change(function(){
		var po_no = $(this).val();
		var inv_no = $("#ref_inv_id").val();
		if(po_no != '' ){
					$.ajax({
			url:"getmvpo.php",
			data:{po_id:po_no, inv_no:inv_no},
			type:'POST',
			           success:function(response) {
                      var resp = $.trim(response);
					  
                      $("#matrl_bind").html(resp);
                    }
		})
		}
		else if(po_no == ''){
             $("#matrl_bind").html('');
		}
		 $("#dissbmt").hide();
	})
})
</script>

<script>

	$(document).ready(function(){
		$("#po_no_id").change(function(){

			var po = $(this).val();
			var inv_no = $("#ref_inv_id").val();
			if (po != ''){

				$.ajax({
					url:"getmvpo.php",
					data:{pono_id:po, inv_no:inv_no},
					type:'POST',
					success:function(response){
						var resp = $.trim(response);						
						$("#pr_mtrl_bind").html(resp);
						
					}
				})

			}
				else if(po == ''){
				 		$("#pr_mtrl_bind").html('');

								}
		})
	})
</script>
						  	<div class="col-lg-3" id="bttn1" style="display: none;">  
				        	<div class="form-group"> 
				        		
				        	  <button type="button" id="po_entry1" class="btn btn-success btn-xs">PO Entry</button>

				             </div>
				        </div>
						<div class="col-lg-1" id="inv_bttn" style="display: none;">
						<button type="button" class="btn btn-primary btn-xs" id="add_inv" data-id="1" onClick="getPo();"><strong>+</strong></button>
				    </div>	
					</div>
</div><?php }?>
 <div class="col-lg-12" id="showdetail" style="border:2px dotted #02132e ;border-radius: 24px;">
 	
				    <fieldset>
				    	
				    	 <div class="col-lg-12" style="margin-top: 20px;">

				    	 	
                    	<div class="col-lg-6">  
				        	<div class="form-group"> 
				            	<label for="po_no">PO Number</label>
				            	<select name="po_no_id" id="po_no_id" class="form-control">
                              		

                              	</select>

				            </div>
				         </div>
				      </div>   

				      <script type="text/javascript">
	$(document).ready(function(){

$("#po_no_id").change(function() { 

		var po= $(this).val();
			$.ajax({

			url:"unq_match.php",
			data:{po_id:po},
			type:'POST',
			
			           success:function(response) {
                      var resp = $.trim(response);
                      $("#ref_unq_id").val(resp);
//alert(resp);
                    }
		})

			    });
  
});
</script>
				      <div class="col-lg-12" id='matrl_bind'>				      	
				      	
				      </div> 
				      <div class="col-lg-12" id='pr_mtrl_bind'>				      	
				
				      </div>   
				 
              <div class="col-lg-12" id="bttn_mtrl" style="display: none;">  
                  <div class="form-group"> 
                    
                    <button type="button" id="add_matrl" name="add_matrl"  class="btn btn-success btn-xs" style="float: right;margin-bottom: 20px;">ADD</button>

                     </div>
                </div>
<script>

$(document).on('click','#add_matrl',function(e) {


 var prdt = $("#matrl_bind").find('input').serialize();

         $.ajax({
                    url:"addtransitpo.php",
                    data:prdt,
                    type:'POST',
                    success:function(e) {
                     // alert('Material Added Successfully.');
                    }
                  });
           });
</script> 
<script>

$(document).on('click','#add_matrl',function(f) {


 var prdt_pr = $("#pr_mtrl_bind").find('input').serialize();

         $.ajax({
                    url:"addtrnstpr.php",
                    data:prdt_pr,
                    type:'POST',
                    success:function(f) {
                     alert('Material Added Successfully.');
                    }
                  });
           });
</script> 



				    </fieldset>

</div>

    <script>
function ajaxRequest() {
		var suplr_id= $("#suplr_name_id").val();
		var org_id= $("#org_name_id").val();
		var inv_id= $("#ref_inv_id").val();
		var bill_address_id= $("#billing_state_id").val();
		var prj_type= $('input:radio[name="project_type"]:checked').val();
		var prj_id= $("#prj_id").val();
        var sp_id= $("#sprj_id").val();
        var have_lc= $('input:radio[name="have_lc"]:checked').val();
		$.ajax({

			url:"getmvpo.php",
			data:{supl_id:suplr_id, org_id:org_id, bill_address_id:bill_address_id, inv_no:inv_id,prj_type:prj_type, prj_id:prj_id, sp_id:sp_id, have_lc:have_lc},
			type:'POST',
			
			           success:function(response) {
                      var resp = $.trim(response);
                      $("#po_no_id").html(resp);

                    }
		});    
      
   }
$(document).ready(function(){


$("#add_matrl").click(function() { 

$("#matrl_bind").hide();
$("#pr_mtrl_bind").hide();
  //$('#prj_id').attr('readonly', 'readonly');

$("#bttn_mtrl").hide();
$("#nw_bttn").show();
$("#add_inv").show();
$("#inv_bttn").show();
$("#view_mtrl").html('');

//alert('hi');

  setTimeout(ajaxRequest, 1000);      
  });  
  
});
    </script> 

            <script>
            $(document).ready(function() {
              $("#po_no_id").change(function() { 

                var po_chng = $(this).val();

                if(po_chng != ''){
                  $("#matrl_bind").show();
                  $("#pr_mtrl_bind").show();
                 // $("#bttn_mtrl").show();

                }

                else if(po_chng == ''){
                   $("#matrl_bind").hide();
                   $("#pr_mtrl_bind").hide();
                   //$("#bttn_mtrl").hide();
                }
              });
            });
        </script>
		
		
<div class="col-lg-12" style="margin-top: 30px;">
              <div class="col-lg-4" id="nw_bttn" style="display: none;">  
                  <div class="form-group"> 
                    
                    <button type="button" id="show_matrl" name="show_matrl"  class="btn btn-info btn-xs">Show Material</button>

                     </div>
                </div>
</div>
<script>

  $(document).ready(function(){

$("#show_matrl").click(function(){
var random_id = '<?php echo $random_id; ?>';
            $.ajax({
                    url:"showdsptchmtrl.php",
                    data:{r_id:random_id},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#view_mtrl").html(resp);
                    }
                  });


            $("#dissbmt").show();
});
  });

  </script>

 <div class="col-lg-12" id="view_mtrl" >
 </div>
 <?php if(isset($_GET['id'])) {?>

 	<h5 style="clear: both;"><b>Material Details info:-</b></h5>
                     <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                                <th>Sl. No</th>
							    <th>Materials</th>
							    <th>UOM</th>
							    <th>Order Quantity</th>
							    <th>Dispatched Quantity</th>
                        </tr>
                      </thead>

                      <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_dispatch_material` x,`prj_material` y WHERE x.`trnst_matid`=y.`id` AND `unique_id`=".$result->unique_id);

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->trnst_uom; ?></td>
                                <td><?php echo $fetchs->trnst_ordr_qty; ?></td>
                                <td><?php echo $fetchs->trnst_dip_qty; ?></td>
                              </tr>
                            </tbody>

                        <?php
                          $i++; 
                          } ?>
                    
                    </table>
             
<?php } ?>
               <div class="col-lg-12" style="margin-top: 20px;">
               						      		
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="no_of_bags">No Of Bags</label>
						    	<input type="text" name="no_of_bags" id="no_of_bags" class="form-control" placeholder="No Of Bags" value="<?php if(isset($_GET['id'])){echo $result->no_of_bags; } ?>" autocomplete="off">
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="transporter">Transporter</label>
						    	<input type="text" name="transporter" id="transporter" class="form-control" placeholder="Transporter" value="<?php if(isset($_GET['id'])){echo $result->transporter; } ?>" autocomplete="off">
						    </div>
						</div>
								<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="trpt_mode">Mode</label>
						    	   <select name="trpt_mode" id="trpt_mode" class="form-control">
					          		<?php 

								if(isset($_GET['id'])){

									echo "<option value='" . $result->trpt_mode."'>" . $result->trpt_mode."</option>";


								}?>
					            	<option value="">--Select--</option>
					            	<option value="By Road">By Road</option>
					            	<option value="By Train">By Train</option>
					            	<option value="By Air">By Air</option>
					            	<option value="By Ship">By Ship</option>
					            </select>
						    </div>
						</div>

               </div> 
                
                               <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="vehicle">Vehicle</label>
						    	<input type="text" name="vehicle" id="vehicle" class="form-control" placeholder="Vehicle" value="<?php if(isset($_GET['id'])){echo $result->vehicle; } ?>" maxlength="10" autocomplete="off">
						    </div>
						</div>
								<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="consgnmnt_no">Consignment No.</label>
						    	  <input type="text" name="consgnmnt_no" id="consgnmnt_no" class="form-control" placeholder="Consignment No." value="<?php if(isset($_GET['id'])){echo $result->consgnmnt_no; } ?>" autocomplete="off">
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="dispatch_from">Dispatch From</label>
						    	<input type="text" name="dispatch_from" id="dispatch_from" class="form-control" placeholder="Dispatch From" value="<?php if(isset($_GET['id'])){echo $result->dispatch_from; } ?>" autocomplete="off">
						    </div>
						</div>

               </div>  
                 <div class="col-lg-12">
                 		
						<div class="col-lg-4">  
				        	<div class="form-group"> 
				            	<label for="dispatch_date">Dispatch Date</label>
				            	<div class='input-group date' id='datetimepicker2'>
				                	<input type="text" class="form-control datetimepicker" name="dispatch_date" id="dispatch_date"  placeholder="Enter Dispatch Date" value="<?php if(isset($_GET['id'])){echo $result->dispatch_date; } ?>" autocomplete="off">
				                	<span class="input-group-addon">
				                   		<span class="glyphicon glyphicon-calendar"></span>
				                	</span>
				            	</div>
				        	</div>
				    	</div>
				    	<div class="col-lg-4">
	                        <div class="form-group">
	                            <label for="dsptch_frm_cntct_no">Contact No</label>
	                            <input type="text" name="dsptch_frm_cntct_no" id="dsptch_frm_cntct_no" class="form-control" placeholder="Enter Contact No" value="<?php if(isset($_GET['id'])){echo $result->dsptch_frm_cntct_no; } ?>" autocomplete="off">
	                        </div>
	                    </div>
	                    <div class="col-lg-4">
						    <div class="form-group">
						    	<label for="dispatch_to">Dispatch To</label>
						    	<input type="text" name="dispatch_to" id="dispatch_to" class="form-control" placeholder="Dispatch To" value="<?php if(isset($_GET['id'])){echo $result->dispatch_to; } ?>" autocomplete="off">
						    </div>
						</div>
                 	
                 </div> 
                         <div class="col-lg-12">
                 		
						<div class="col-lg-4">  
				        	<div class="form-group"> 
				            	<label for="expctd_arrvl_date">Expected Arrival Date</label>
				            	<div class='input-group date' id='datetimepicker4'>
				                	<input type="text" class="form-control datetimepicker" name="expctd_arrvl_date" id="expctd_arrvl_date"  placeholder="Expected Arrival Date" value="<?php if(isset($_GET['id'])){echo $result->expctd_arrvl_date; } ?>" autocomplete="off">
				                	<span class="input-group-addon">
				                   		<span class="glyphicon glyphicon-calendar"></span>
				                	</span>
				            	</div>
				        	</div>
				    	</div>
				    	<div class="col-lg-4">
	                        <div class="form-group">
	                            <label for="dsptch_to_cntct_no">Contact No</label>
	                            <input type="text" name="dsptch_to_cntct_no" id="dsptch_to_cntct_no" class="form-control" placeholder="Enter Contact No" value="<?php if(isset($_GET['id'])){echo $result->dsptch_to_cntct_no; } ?>" autocomplete="off">
	                        </div>
	                    </div>
	                    <div class="col-lg-4">
	                        <div class="form-group">
	                            <label for="freight_amnt">Freight Amount</label>
	                             <input type="text" name="freight_amnt" id="freight_amnt" class="form-control" placeholder="Freight Amount" value="<?php if(isset($_GET['id'])){echo $result->freight_amnt; } ?>" autocomplete="off">
	       
	                        </div>
	                    </div>
                 	
                 </div>
                  <div class="col-lg-12">
                  		   
	                     <div class="col-lg-4">
	                        <div class="form-group">
	                            <label for="freight_type">Freight Type</label>
	                             <select name="freight_type" id="freight_type" class="form-control">
	                                      		<?php 

								if(isset($_GET['id'])){

									echo "<option value='" . $result->freight_type."'>" . $result->freight_type."</option>";


								}if(!isset($_GET['id'])){?>
	                            	<option value="">--Select--</option>
	                            	<option value="To Pay">To Pay</option>
	                            	<option value="Paid">Paid</option>
	                            <?php } ?>
	                            </select>
	      
	                        </div>
	                    </div>
	                        		   <div class="col-lg-4">
	                        <div class="form-group">
	                            <label for="advnce_amnt">Advance Amount</label>
	                             <input type="text" name="advnce_amnt" id="advnce_amnt" class="form-control" placeholder="Advance Amount" value="<?php if(isset($_GET['id'])){echo $result->advnce_amnt; } ?>" readonly="" autocomplete="off">
	       
	                        </div>
	                    </div>
	                        		   <div class="col-lg-4">
	                        <div class="form-group">
	                            <label for="final_amnt">Final Amount</label>
	                             <input type="text" name="final_amnt" id="final_amnt" class="form-control" placeholder="Final Amount" value="<?php if(isset($_GET['id'])){echo $result->final_amnt; } ?>" readonly="" autocomplete="off">
	       
	                        </div>
	                    </div>


	                    <script>
	                    	$(document).ready(function(){
	                    		$("#freight_type").change(function(){

	                    			if($(this).val() == 'To Pay'){

	                    				$('#advnce_amnt').removeAttr('readonly');
	                    			}

	                    			else{

	                    				$('#advnce_amnt').attr('readonly','readonly');
	                    				
	                    		$("#advnce_amnt").val('');
	                    		$("#final_amnt").val('');
	                    			}

	                    		})
	                    	})

	                    </script>
	                    <script>
	                    	$(document).ready(function(){
	                    		$("#advnce_amnt,#freight_amnt").keyup(function(){
	                    			// $("#freight_type").css("pointer-events","none");
	                    			// $('#freight_amnt').attr('readonly','readonly');
                          
	                    		var f_amnt = $("#freight_amnt").val();
	                    		var a_amnt = $("#advnce_amnt").val();
	                    		var fnl_amnt = f_amnt - a_amnt;	

	                    		if(a_amnt != ''){

	                    		$("#final_amnt").val(fnl_amnt);

	                    	}
	                    	else {
	                    		$("#final_amnt").val('');
	                    	}

	                    		})
	                    	})

	                    </script>                   
	                    
                  </div>   
                  <div class="col-lg-12">
                  		<div class="col-lg-4">  
				        	<div class="form-group"> 
				            	<label for="arrval_date">Arrival Date</label>
				            	<div class='input-group date' id='datetimepicker'>
				                	<input type="text" class="form-control datetimepicker" name="arrval_date" id="arrval_date"  placeholder="Enter Arrival Date" readonly="" value="<?php if(isset($_GET['id'])){echo $result->arrval_date; } ?>" autocomplete="off">
				                	<span class="input-group-addon">
				                   		<span class="glyphicon glyphicon-calendar"></span>
				                	</span>
				            	</div>
				        	</div>
				    	</div>
				    	<div class="col-lg-4">
						
							<div class="form-group">
								<label for="godwn_id">Godown Name</label>
								<select name="godwn_id" id="godwn_id" class="form-control">
									                        		<?php 

								if(isset($_GET['id'])){

									echo "<option value='" . $result->godwn_id."'>" . $result->inventory_name."</option>";


								}?>
									<option value="">--Select--</option>
									<?php $sel = "SELECT * from `prj_inventory` WHERE `status`= '1' ORDER BY `inventory_name` ASC";
								$res = mysqli_query($con,$sel); 
								while ($rowt = mysqli_fetch_object($res)) { 
										echo "<option value='" . $rowt->id ."'>" . $rowt->inventory_name."</option>";
									} ?>
								</select>
							</div>
						</div>
                  </div>  
				</fieldset>
				<?php if(isset($_GET['id'])) {?>
					<script>
						$(document).ready(function(){
							 $("#dissbmt").show();
						})
				
				</script>
				<?php } ?>


				<div class="col-lg-12" id="sbmfrm">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "updissbmt";} else{echo "dissbmt";}?>" id="dissbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;display: none;">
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
    </body>
</html>