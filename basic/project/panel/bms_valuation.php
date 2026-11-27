<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: bms_valuation.php <self page name>
# About Page: This page is used to enter the valuation of BMS of a selected Project & Sub project.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-09-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-11

# Linked Page(s): 
# Database Tables: prj_bms_valuation, prj_bms_supply_valuation, prj_bms_work_valuation

-->

<?php
$history="-1";
if(isset($_POST['bmsval'])) // Add query
{
    $random = date('Ymdhis');
    $project_id = $_GET['prj_id'];
    $subprj_id = $_GET['sub_id'];
    $created_on = date('Y-m-d H:i:s');


    $sql = mysqli_query($con , "INSERT INTO `prj_bms_valuation`(`unique_id`, `project_id`, `subprj_id`, `created_on`, `status`) VALUES ('$random','$project_id','$subprj_id','$created_on','1')");

    if($sql){
        $spcst = $_POST['main_supply_cost'];
        $bms_supplyc = count($_POST['bms_supply']);
        if($spcst != 0){
        for($i=0; $i <$bms_supplyc ; $i++){

            $bms_supply = $_POST['bms_supply'][$i];
            $supply_prcnt = $_POST['supply_prcnt'][$i];
            $supply_vlu = $_POST['supply_vlu'][$i];
            $supply_gst = $_POST['supply_gst'][$i];
            $supply_basic = $_POST['supply_basic'][$i];
            $supply_gst_val = $_POST['supply_gst_val'][$i];

            $sql1 = mysqli_query($con,"INSERT INTO `prj_bms_supply_valuation`(`unique_id`, `bms_supply_id`, `supply_prcnt`, `supply_vlu`,`supply_gst`,`supply_basic`,`supply_gst_val`) VALUES ('$random','$bms_supply','$supply_prcnt','$supply_vlu','$supply_gst','$supply_basic','$supply_gst_val')");
        }
    }

        $bms_workc = count($_POST['bms_work']);

        for($j=0; $j <$bms_workc ; $j++){

            $bms_work = $_POST['bms_work'][$j];
            $work_prcnt = $_POST['work_prcnt'][$j];
            $work_vlu = $_POST['work_vlu'][$j];
            $trial_vlu = $_POST['trial_vlu'][$j];
            $comission_gst = $_POST['comission_gst'][$j];
            $comission_basic = $_POST['comission_basic'][$j];
            $comission_gst_val = $_POST['comission_gst_val'][$j];

            $sql2 = mysqli_query($con,"INSERT INTO `prj_bms_work_valuation`(`unique_id`, `bms_work_id`, `work_prcnt`, `work_vlu`,`trial_vlu`,`comission_gst`,`comission_basic`,`comission_gst_val`) VALUES ('$random','$bms_work','$work_prcnt','$work_vlu','$trial_vlu','$comission_gst','$comission_basic','$comission_gst_val')");
        }
    }


    if($sql) { 
        $msg="Billing Milestone Valuation Added Successfully."; 
        $history="-2";
    }
}
?>

<?php 
if(isset($_POST['upbmsval'])) // Update query
{
$unq = $_POST['unq'];
$prj_id = $_POST['prj_id'];
$sub_id = $_POST['sub_id'];
$created_on = date('Y-m-d H:i:s');

$updqry = mysqli_query($con,"UPDATE `prj_bms_valuation` SET `unique_id`='$unq',`project_id`='$prj_id',`subprj_id`='$sub_id',`created_on`='$created_on',`status`='1' WHERE `unique_id` = $unq ");
if($updqry){

    $delete1 = mysqli_query($con, "DELETE FROM `prj_bms_supply_valuation` WHERE `unique_id` = $unq");
    $delete2 = mysqli_query($con, "DELETE FROM `prj_bms_work_valuation` WHERE `unique_id` = $unq");

    $bms_supplyc = count($_POST['bms_supply']);

    for($i=0; $i <$bms_supplyc ; $i++){

        $bms_supply = $_POST['bms_supply'][$i];
        $supply_prcnt = $_POST['supply_prcnt'][$i];
        $supply_vlu = $_POST['supply_vlu'][$i];
        $supply_gst = $_POST['supply_gst'][$i];
        $supply_basic = $_POST['supply_basic'][$i];
        $supply_gst_val = $_POST['supply_gst_val'][$i];

        $sql1 = mysqli_query($con,"INSERT INTO `prj_bms_supply_valuation`(`unique_id`, `bms_supply_id`, `supply_prcnt`, `supply_vlu`,`supply_gst`,`supply_basic`,`supply_gst_val`) VALUES ('$unq','$bms_supply','$supply_prcnt','$supply_vlu','$supply_gst','$supply_basic','$supply_gst_val')");
    }

    $bms_workc = count($_POST['bms_work']);

    for($j=0; $j <$bms_workc ; $j++){

        $bms_work = $_POST['bms_work'][$j];
        $work_prcnt = $_POST['work_prcnt'][$j];
        $work_vlu = $_POST['work_vlu'][$j];
        $trial_vlu = $_POST['trial_vlu'][$j];
        $comission_gst = $_POST['comission_gst'][$j];
        $comission_basic = $_POST['comission_basic'][$j];
        $comission_gst_val = $_POST['comission_gst_val'][$j];

        $sql2 = mysqli_query($con,"INSERT INTO `prj_bms_work_valuation`(`unique_id`, `bms_work_id`, `work_prcnt`, `work_vlu`,`trial_vlu`,`comission_gst`,`comission_basic`,`comission_gst_val`) VALUES ('$unq','$bms_work','$work_prcnt','$work_vlu','$trial_vlu','$comission_gst','$comission_basic','$comission_gst_val')");
    }
}


if($updqry) { 
    $msg="Project Valuation Updated Successfully."; 
    $history="-2";
}
}
?>


<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_valuation` where `id`=".$id);
        $rowfetch = mysqli_fetch_object($fetch);
    }else{
        $pid = $_GET['prj_id'];
        $sbid = $_GET['sub_id'];

        $fetch = mysqli_query($con,"SELECT * FROM `prj_valuation` where `project_id`= $pid AND subprj_id = $sbid");
        $rowfetch = mysqli_fetch_object($fetch);

    }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update BMS Valuation :"; } else { echo "Add BMS Valuation :" ;} ?> : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
    $(document).ready(function() { 
      startclock ();
    });
</script>


 

<?php
    if(isset($_GET['prj_id'])){
        $pide = $_GET['prj_id'];
        $spjd = $_GET['sub_id'];
        $que = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $pide AND x.`unique_id` = y.`unique_id` AND FIND_IN_SET('$spjd',x.`sproject_id`) ");
    }else{
        $ide = $_GET['id'];
        $que = mysqli_query($con,"SELECT z.* FROM `prj_manpower_tow` x, `prj_valuation` y, `prj_bms_supply_mstr` z WHERE y.`id` = $ide AND x.`project_id` = y.`project_id` AND x.`unique_id` = z.`unique_id` AND FIND_IN_SET(y.`subprj_id`,x.`sproject_id`) ");  
    } 
?>

<script>
    $(document).ready(function() {
    var max_fields      = 50; //Maximum input boxes allowed
    var wrapper         = $(".fieldapp"); //Fields wrapper
    var add_button      = $(".adds"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 1000;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-2"><div class="form-group"><select class="form-control " name="bms_supply[]" id="bms_supply"><option value="">Select BMS</option><?php while($row = mysqli_fetch_object($que)){ echo '<option value="' . $row->id .'">' . $row->bms_supply.'</option>'; }?></select></div></div><div class="col-lg-1"><div class="form-group"><input type="text" name="supply_prcnt[]" id="supply_prcnt'+y+'" placeholder="Enter Percent" data-id="'+y+'" class="form-control  splprcnt" onkeyup="getValues()"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="supply_vlu[]" id="supply_vlu'+y+'" placeholder="Enter Value" class="form-control" readonly></div></div><div class="col-lg-2"><div class="form-group"><select class="form-control " name="supply_gst[]" id="supply_gst'+y+'" onchange="getas()" data-id="'+y+'"><option value="">Select GST %</option><option value="5">5%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option></select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control " name="supply_basic[]" id="supply_basic'+y+'" placeholder="Basic Value" autocomplete="off" readonly></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control " name="supply_gst_val[]" id="supply_gst_val'+y+'" placeholder="GST Value" autocomplete="off" readonly></div></div><button id="remove_field" class="btn btn-danger btn-xs remove_field" style="margin-top:5px;">X</button></div>'); //add input box
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }

        
    $('#supply_prcnt'+y).keyup(function(){
        var dataId = $(this).attr("data-id");
            //alert(dataId);
            var prcnt = $(this).val();
            if(prcnt != 0){
                var main_supply_cost = $("#main_supply_cost").val();
                //var gt = y-2;
                //alert(y);
                //alert(gt);
                var suply_cst = ((prcnt*main_supply_cost)/100).toFixed(2);
                $("#supply_vlu"+dataId).val(suply_cst);

                var z = y-1;
                //var dataId = $('#supply_gst'+y).attr("data-id");
                var gst = parseFloat($('#supply_gst'+z).val());
                //var g = y-1;
                var mnvlu = parseFloat($('#supply_vlu'+z).val());
                //var gstvlu = ((gst*mnvlu)/100).toFixed(2);
                var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(3);
                
                var bsc = (mnvlu-gstvlu).toFixed(2);
                $('#supply_basic'+z).val(gstvlu);
                $('#supply_gst_val'+z).val(bsc);
            }else{
                //var gt = y-2;
                $("#supply_vlu"+dataId).val(0);
                $("#supply_basic"+dataId).val(0);
                $("#supply_gst_val"+dataId).val(0);
                $("#supply_gst"+dataId).val('');   
            }

            var spr = $("#supply_gst"+z).val();
            if(spr == ''){
                $('#supply_basic'+z).val(0);
                $('#supply_gst_val'+z).val(0);
            }
            
        });
         
        $('#supply_gst'+y).change(function(){
            var dataId = $(this).attr("data-id");
            var gst = parseFloat($(this).val());
            //var g = y-1;
            var mnvlu = parseFloat($('#supply_vlu'+dataId).val());
            //var gstvlu = ((gst*mnvlu)/100).toFixed(2);
            var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(3);
            
            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#supply_basic'+dataId).val(gstvlu);
            $('#supply_gst_val'+dataId).val(bsc);
        });

        y++;
    });

    
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.append').remove(); x--;
    });
});
    
</script>

<?php
    if(isset($_GET['prj_id'])){
        $pide = $_GET['prj_id'];
        $spjd = $_GET['sub_id'];
        $que = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $pide AND x.`unique_id` = y.`unique_id` AND FIND_IN_SET('$spjd',x.`sproject_id`) ");
    }else{
        $ide = $_GET['id'];
        $que = mysqli_query($con,"SELECT z.* FROM `prj_manpower_tow` x, `prj_valuation` y, `prj_bms_work_mstr` z WHERE y.`id` = $ide AND x.`project_id` = y.`project_id` AND x.`unique_id` = z.`unique_id` AND FIND_IN_SET(y.`subprj_id`,x.`sproject_id`) ");  
    } 
?>

<script>
    $(document).ready(function() {
    var max_fields      = 50; //Maximum input boxes allowed
    var wrapper         = $(".fieldnew"); //Fields wrapper
    var add_button      = $(".adds1"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 6500;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 append1"><div class="col-lg-2"><div class="form-group"><select class="form-control" name="bms_work[]" id="bms_work" required><option value="">Select BMS</option><?php while($row = mysqli_fetch_object($que)){ echo '<option value="' . $row->id .'">' . $row->bms_work.'</option>'; }?> </select></div></div><div class="col-lg-1"><div class="form-group"> <input type="text" name="work_prcnt[]" id="work_prcnt'+y+'" placeholder="Enter Percent" data-id="'+y+'" class="form-control wrkprcnt" onkeyup="getValueAll()" required></div></div><div class="col-lg-2"><div class="form-group"> <input type="text" name="work_vlu[]" id="work_vlu'+y+'" placeholder="Enter Value" class="form-control" readonly onkeyup="getValueAll()"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="trial_vlu[]" id="trial_vlu'+y+'" placeholder="Enter Value" class="form-control" readonly onkeyup="getValueAll()"></div></div><div class="col-lg-2"><div class="form-group"><select class="form-control" name="comission_gst[]" id="comission_gst'+y+'" data-id="'+y+'" required><option value="">Select GST %</option><option value="5">5%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option></select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="comission_basic[]" id="comission_basic'+y+'"  placeholder="Basic Value" autocomplete="off" readonly></div></div><div class="col-lg-2"><div class="form-group"><input type="text"class="form-control" name="comission_gst_val[]" id="comission_gst_val'+y+'" placeholder="GST Value" autocomplete="off" readonly></div></div><button id="remove_field1" class="btn btn-danger btn-xs remove_field1" style="margin-top:5px;">X</button></div>'); //add input box
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }

        $('#work_prcnt'+y).keyup(function(){
            var dataId = $(this).attr("data-id");
            var prcnt = $(this).val();
            if(prcnt != 0){
                var main_cmsn_cost = $("#main_cmsn_cost").val();
                var main_trial_cost = $("#main_trial_cost").val();
                //var ts = y-1;
                var cmsn_cst = ((prcnt*main_cmsn_cost)/100).toFixed(2);
                var trl_cst = ((prcnt*main_trial_cost)/100).toFixed(2);

                $("#work_vlu"+dataId).val(cmsn_cst);
                $("#trial_vlu"+dataId).val(trl_cst);
                var no = y-1;
                var gst = parseFloat($('#comission_gst'+no).val());
                var mnvlu = parseFloat($('#work_vlu'+no).val());
                //var gstvlu = ((gst*mnvlu)/100).toFixed(2);
                var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(3);
        
                var bsc = (mnvlu-gstvlu).toFixed(2);
                $('#comission_basic'+no).val(gstvlu);
                $('#comission_gst_val'+no).val(bsc);
            }else{
                $("#work_vlu"+dataId).val(0);
                $("#trial_vlu"+dataId).val(0);
                $("#comission_basic"+dataId).val(0);
                $("#comission_gst_val"+dataId).val(0);
                $("#comission_gst"+dataId).val('');
            }

            var cpr = $("#comission_gst"+no).val();
            //alert(cpr);
            if(cpr == ''){
                //var no = y-1;
                $('#comission_basic'+no).val(0);
                $('#comission_gst_val'+no).val(0);
            }
        });

        $('#comission_gst'+y).change(function(){
            var dataId = $(this).attr("data-id");
            var gst = parseFloat($(this).val());
            //var no = y-1;
            var mnvlu = parseFloat($('#work_vlu'+dataId).val());
            //var gstvlu = ((gst*mnvlu)/100).toFixed(2);
            var gstvlu = ((mnvlu*100)/(100+gst));
        
            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#comission_basic'+dataId).val(gstvlu);
            $('#comission_gst_val'+dataId).val(bsc);
        });
        y++;
    });
   
    $(wrapper).on("click","#remove_field1", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.append1').remove(); x--;
    });
});
    
</script>

<script>
    $(document).on("keyup", ".splprcnt", function() {
        var sum = 0;
        $(".splprcnt").each(function(){
           sum += +$(this).val();
        });
        $("#splprcnt").val(sum);
    });

    $(document).on("keyup", ".wrkprcnt", function() {
        var sum = 0;
        $(".wrkprcnt").each(function(){
           sum += +$(this).val();
        });
        $("#wrkprcnt").val(sum);
    });
</script>

<script>
    $(document).ready(function(){
        $("#bmsval").click(function(){
            var spl = parseFloat($("#splprcnt").val());
            var wrk = parseFloat($("#wrkprcnt").val());

            var spc = $('#main_supply_cost').val();

            if(spl != 100 && spc != 0){
                alert("BMS Supply Percent should equal with 100%");
                $('.splprcnt').focus();
                return false;
            }

            if(wrk != 100){
                alert("BMS Work Percent should equal with 100%");
                $('.wrkprcnt').focus();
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
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update BMS Valuation :"; } else { echo "Add BMS Valuation :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
<form name="form" method="post" class="forms-sample">
<fieldset>
<legend><h5><b>&nbsp;</b></h5></legend>	 
<div class="col-lg-12">

    <?php
        if(!isset($_GET['id'])){
            $pid = $_GET['prj_id'];
            $sbid = $_GET['sub_id'];
            $vw = mysqli_query($con,"SELECT x.`pname`, y.`spname`, y.`id` as spid FROM `prj_project` x, `prj_subproject` y WHERE x.`id` = $pid AND y.`id` = $sbid ");
            $ftch = mysqli_fetch_object($vw);

            $vw1 = mysqli_query($con,"SELECT DISTINCT x.`award_value` FROM `prj_order` x, `prj_order_details` y WHERE x.`project_name` = $pid AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = $sbid ");
            $ftch1 = mysqli_fetch_object($vw1);

            $vw12 = mysqli_query($con,"SELECT DISTINCT `unit_cost` FROM `prj_valuation` WHERE `project_id` = $pid AND `subprj_id` = $sbid ");
            $ftch12 = mysqli_fetch_object($vw12);
        }
    ?>

    <?php
        if(isset($_GET['id'])){
            $newid = $_GET['id'];
            $vwall = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `id` = $newid AND status = '1' ");
            $ftchall = mysqli_fetch_object($vwall);

            $bmsqry = mysqli_query($con,"SELECT * FROM `prj_bms_valuation` WHERE project_id = $ftchall->project_id AND subprj_id = $ftchall->subprj_id ");
            $ftchbms = mysqli_fetch_object($bmsqry);

            $vwnm = mysqli_query($con,"SELECT x.`pname`, y.`spname` FROM `prj_project` x, `prj_subproject` y WHERE x.`id` = $ftchbms->project_id AND y.`id` = $ftchbms->subprj_id ");
            $ftchqry = mysqli_fetch_object($vwnm); ?>
        

    <input type="hidden" name="unq" id="unq" value="<?php echo $ftchbms->unique_id;  ?>">

    <?php }
    ?>

    <div class="col-lg-3">				
        <div class="form-group">
            <label for="project_name">Project Name</label>
	        <input type="text" class="form-control" name="prj_name" id="prj_name" value="<?php if(isset($_GET['id'])) { echo $ftchqry->pname; }else{ echo $ftch->pname; } ?>" placeholder="Project Name" autocomplete='off' readonly>

            <?php if(isset($_GET['id'])){ ?>

                <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $ftchall->project_id; ?>">
                <input type="hidden" name="sub_id" id="sub_id" value="<?php echo $ftchall->subprj_id; ?>">
            <?php } ?>
        </div>
	</div>
    <div class="col-lg-3">              
        <div class="form-group">
            <label for="sp_name">Sub Project Name</label>
            <input type="text" class="form-control" name="sp_name" id="sp_name" value="<?php if(isset($_GET['id'])) { echo $ftchqry->spname; }else{ echo $ftch->spname; } ?>" placeholder="Sub Project Name" autocomplete='off' readonly>
        </div>
    </div>
    <div class="col-lg-3">              
        <div class="form-group">
            <label for="prjct_vlu">Project Value</label>
            <input type="text" class="form-control" name="project_value" id="project_value" value="<?php if(isset($_GET['id'])) { echo $ftchall->project_value; }else{ echo $ftch1->award_value; } ?>" placeholder="Project Value" autocomplete='off' readonly>
        </div>
    </div>
    <div class="col-lg-3">              
        <div class="form-group">
            <label for="prjct_vlu">Unit Cost</label>
            <input type="text" class="form-control" name="unit_cost" id="unit_cost" value="<?php if(isset($_GET['id'])) { echo $ftchall->unit_cost; }else{ echo $ftch12->unit_cost; } ?>" placeholder="Project Value" autocomplete='off' readonly>
        </div>
    </div>
</div>

<div class="col-lg-12">
    <div class="col-lg-3">
        <div class="form-group">
            <label>Supply Cost</label>
            <?php
        if(!isset($_GET['id'])){
    ?>
        <input type="text" name="main_supply_cost" id="main_supply_cost" class="form-control" readonly value="<?php if(isset($rowfetch->supply_vlu)){ echo $rowfetch->supply_vlu;}else{echo "0";} ?>">
    <?php } ?>

    <?php
        if(isset($_GET['id'])){ 
    ?>
        <input type="text" name="main_supply_cost" id="main_supply_cost" class="form-control" readonly value="<?php if(isset($ftchall->supply_vlu)){ echo $ftchall->supply_vlu;}else{echo "0";} ?>">
    <?php } ?>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="form-group">
            <label>Comission Cost</label>
            <?php
            if(!isset($_GET['id'])){
                $prid = $_GET['prj_id'];
                $sbid = $_GET['sub_id'];
                $nwqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE project_id = $prid AND subprj_id = $sbid AND status = '1' ");
                $ftchnew = mysqli_fetch_object($nwqry); 
            }else{

                $idnew = $_GET['id'];
                $nwqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE id = $idnew AND status = '1' ");
                $ftchnew = mysqli_fetch_object($nwqry);
            }
        ?>
        <input type="text" name="main_cmsn_cost" id="main_cmsn_cost" class="form-control" readonly value="<?php if(isset($ftchnew->comission_vlu)){ echo $ftchnew->comission_vlu;}else{echo "0";} ?>">
        
        </div>
    </div>

    <div class="col-lg-3">
        <div class="form-group">
            <label>Trial Run Cost</label>
            <?php
            if(!isset($_GET['id'])){
                $prid = $_GET['prj_id'];
                $sbid = $_GET['sub_id'];
                $nwqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE project_id = $prid AND subprj_id = $sbid AND status = '1' ");
                $ftchnew = mysqli_fetch_object($nwqry); 
            }else{

                $idnew = $_GET['id'];
                $nwqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE id = $idnew AND status = '1' ");
                $ftchnew = mysqli_fetch_object($nwqry);
            }
        ?>
        
        <input type="text" name="main_trial_cost" id="main_trial_cost" class="form-control" readonly value="<?php if(isset($ftchnew->trial_basic)){ echo $ftchnew->trial_basic;}else{echo "0";} ?>">
        </div>
    </div>
</div>
</fieldset>

<!-- <script type="text/javascript">
    $(document).ready(function(){
        $('#supply_prcnt').keyup(function(){
            var main_prcnt = $(this).val();
            var ttl = $('#main_supply_cost').val();
            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
            $('#supply_vlu').val(vlu);
        });

        $('#work_prcnt').keyup(function(){
            var main_prcnt = $(this).val();
            var ttl = $('#main_cmsn_cost').val();
            var nttl = $('#main_trial_cost').val();
            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
            var nvlu = ((main_prcnt*nttl)/100).toFixed(2);
            $('#work_vlu').val(vlu);
            $('#trial_vlu').val(nvlu);
        });
    });
</script> -->


<input type="hidden" name="splprcnt" id="splprcnt">
<input type="hidden" name="wrkprcnt" id="wrkprcnt">

<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_valuation` where `id`=".$id);
        $rowfetch = mysqli_fetch_object($fetch);
    }else{
        $pid = $_GET['prj_id'];
        $sbid = $_GET['sub_id'];

        $fetch = mysqli_query($con,"SELECT * FROM `prj_valuation` where `project_id`= $pid AND subprj_id = $sbid");
        $rowfetch = mysqli_fetch_object($fetch);

    }
?>

<script>
    $(document).ready(function(){
        var spc = $('#main_supply_cost').val();
        if(spc == 0){
            $('#bmspl').hide();
        }else{
            $('#bmspl').show();
        }
    })
</script>
<fieldset style="margin-top: 20px;" id="bmspl">
    <legend><h5>BMS Supply</h5></legend>
    <?php
        if(!isset($_GET['id'])){
    ?>
        <input type="hidden" name="main_supply_cost" id="main_supply_cost" value="<?php if(isset($rowfetch->supply_vlu)){ echo $rowfetch->supply_vlu;}else{echo "0";} ?>">
    <?php } ?>

    <?php
        if(isset($_GET['id'])){ 
    ?>
        <input type="hidden" name="main_supply_cost" id="main_supply_cost" value="<?php if(isset($ftchall->supply_vlu)){ echo $ftchall->supply_vlu;}else{echo "0";} ?>">
    <?php } ?>


    <div class="fieldapp">
        <?php if(!isset($_GET['id'])){ ?>
        <div class="col-lg-12">
            <div class="col-lg-2">
                <div class="form-group">
                    <label for="lpp">BMS</label>
                    <select class="form-control" name="bms_supply[]" id="bms_supply">
                        <option value="">Select BMS</option>
                        <?php 
                            $pide = $_GET['prj_id'];
                            $que = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $pide AND x.`unique_id` = y.`unique_id` AND FIND_IN_SET('$ftch->spid',x.`sproject_id`) ");
                            while($row = mysqli_fetch_object($que)){
                                echo "<option value='" . $row->id ."'>" . $row->bms_supply."</option>";
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-lg-1">
                <div class="form-group">
                    <label>Percentage</label>
                    <input type="text" name="supply_prcnt[]" id="supply_prcnt"  placeholder="Enter Percent" class="form-control  splprcnt" onkeyup="getValues()">
                </div>
            </div>  
            <div class="col-lg-2">
                <div class="form-group">
                    <label>Supply Cost</label>
                    <input type="text" name="supply_vlu[]" id="supply_vlu"  placeholder="Enter Value" class="form-control " readonly>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>GST %</label>
                    <select class="form-control " name="supply_gst[]" id="supply_gst"  onchange= "getas()">
                        <?php if(isset($_GET['id'])){ echo "<option value='" . $row->supply_gst ."'>" . $row->supply_gst."</option>";}?>
                        <option value="">Select GST %</option>
                        <option value="5">5%</option>
                        <option value="12">12%</option>
                        <option value="18">18%</option>
                        <option value="28">28%</option>
                    </select>
                    <!-- <input type="text" name="supply_gst[]" id="supply_gst"  placeholder="Enter Value" class="form-control " onkeyup="getValues()"> -->
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>Basic Value</label>
                    <input type="text" class="form-control " name="supply_basic[]" id="supply_basic"  value="<?php if(isset($_GET['id'])) { echo $row->supply_basic; } ?>" placeholder="Basic Value" autocomplete='off' readonly>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>GST Value</label>
                    <input type="text" class="form-control " name="supply_gst_val[]" id="supply_gst_val"  value="<?php if(isset($_GET['id'])) { echo $row->supply_gst_val; } ?>" placeholder="GST Value" autocomplete='off' readonly>
                </div>
            </div>
            <button id="addrem" class="btn btn-xs btn-primary adds" style="margin-top: 25px;">+</button>
        </div>
        <?php } ?>
        <?php if(isset($_GET['id'])){ ?>
            <button id="addrem" class="btn btn-xs btn-primary adds" style="margin-top: 25px;">+</button>

            <?php
                $uni_id = $_GET['id'];
                $plan_add = mysqli_query($con, "SELECT z.`supply_prcnt`, z.`supply_vlu`, z.`supply_gst`,z.`supply_basic`,z.`supply_gst_val`, z.`unique_id`, a.`bms_supply`,a.`id` FROM `prj_valuation` x, `prj_bms_valuation` y, `prj_bms_supply_valuation` z, `prj_bms_supply_mstr` a WHERE x.`id` = $uni_id AND x.`project_id` = y.`project_id` AND x.`subprj_id` = y.`subprj_id` AND y.`unique_id` = z.`unique_id` AND z.`bms_supply_id` = a.`id` AND y.`status` = '1' ");
                $m = 1;
                $cntplan = mysqli_num_rows($plan_add);
                }

                if (isset($_GET['id'])){for ($i=0; $i<$cntplan; $i++) {
                    $fetchplan = mysqli_fetch_object($plan_add); 
            ?>

            <script>
                $(document).ready(function(){

                    $('#supply_prcnt<?php echo $i; ?>').keyup(function(){
                        var prcnt = $(this).val();
                        var main_supply_cost = $("#main_supply_cost").val();

                        var suply_cst = ((prcnt*main_supply_cost)/100).toFixed(2);
                        $("#supply_vlu<?php echo $i; ?>").val(suply_cst);
                    });

                    $('#supply_gst<?php echo $i; ?>').change(function(){
                        var gst = $(this).val();
                        var mnvlu = $('#supply_vlu<?php echo $i; ?>').val();
                        //var dvde = +100 + +gst;
                        //var gstvlu = ((gst*mnvlu)/dvde).toFixed(2);
                        var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);
                        $('#supply_gst_val<?php echo $i; ?>').val(gstvlu);

                        var bsc = (mnvlu-gstvlu).toFixed(2);
                        $('#supply_basic<?php echo $i; ?>').val(bsc);
                    });
                });
            </script>

            

            <div class="col-lg-12 append">
                <div class="col-lg-2">
                    <div class="form-group">
                        <label for="bms_supply">BMS</label>
                        <select name="bms_supply[]" id="bms_supply" class="form-control">
                            <?php
                            if(isset($_GET['id'])) { // Only for Update Purpose

                            echo '<option value="'. $fetchplan->id . '">' . $fetchplan->bms_supply .'</option>';
                            }
                            ?>
                            <option value="">--------</option>
                            <?php 
                            $ide = $_GET['id'];
                            $que = mysqli_query($con,"SELECT z.* FROM `prj_manpower_tow` x, `prj_valuation` y, `prj_bms_supply_mstr` z WHERE y.`id` = $ide AND x.`project_id` = y.`project_id` AND x.`unique_id` = z.`unique_id` AND FIND_IN_SET(y.`subprj_id`,x.`sproject_id`) ");
                            while ($row = mysqli_fetch_object($que)) { ?>
                                <?php echo "<option value='" . $row->id ."'>" . $row->bms_supply."</option>";
                            } ?>
                        </select>
                    </div>
                </div>

                <div class="col-lg-1">
                    <div class="form-group">
                        <label for="quantity">Percentage</label>
                        <input type="text" name="supply_prcnt[]" id="supply_prcnt<?php echo $i; ?>" class="form-control splprcnt" placeholder="Enter Quantity" value="<?php echo $fetchplan->supply_prcnt; ?>" onkeyup="getValues()">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label for="supply_vlu">Supply Cost</label>
                        <input type="text" name="supply_vlu[]" id="supply_vlu<?php echo $i; ?>" class="form-control" placeholder="in days" value="<?php echo $fetchplan->supply_vlu; ?>" readonly onkeyup="getValues()">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>GST %</label>
                        <select class="form-control " name="supply_gst[]" id="supply_gst<?php echo $i; ?>"  onchange= "getas()">
                            <?php if(isset($_GET['id'])){ echo "<option value='" . $fetchplan->supply_gst ."'>" . $fetchplan->supply_gst."</option>";}?>
                            <option value="">Select GST %</option>
                            <option value="5">5%</option>
                            <option value="12">12%</option>
                            <option value="18">18%</option>
                            <option value="28">28%</option>
                        </select>
                        <!-- <input type="text" name="supply_gst[]" id="supply_gst"  placeholder="Enter Value" class="form-control " onkeyup="getValues()"> -->
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>Basic Value</label>
                        <input type="text" class="form-control " name="supply_basic[]" id="supply_basic<?php echo $i; ?>"  value="<?php if(isset($_GET['id'])) { echo $fetchplan->supply_basic; } ?>" placeholder="Basic Value" autocomplete='off' readonly>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>GST Value</label>
                        <input type="text" class="form-control " name="supply_gst_val[]" id="supply_gst_val<?php echo $i; ?>"  value="<?php if(isset($_GET['id'])) { echo $fetchplan->supply_gst_val; } ?>" placeholder="GST Value" autocomplete='off' readonly>
                    </div>
                </div>
                <?php if($m>1) { ?>
                    <button id="remove_field" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button>
                <?php } ?>
            </div>

        <?php $m++; } } ?>
      
    </div>
    </fieldset>

    <fieldset style="margin-top: 20px;">
        <legend><h5>BMS Work</h5></legend>

        <?php
            if(!isset($_GET['id'])){
                $prid = $_GET['prj_id'];
                $sbid = $_GET['sub_id'];
                $nwqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE project_id = $prid AND subprj_id = $sbid AND status = '1' ");
                $ftchnew = mysqli_fetch_object($nwqry); 
            }else{

                $idnew = $_GET['id'];
                $nwqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE id = $idnew AND status = '1' ");
                $ftchnew = mysqli_fetch_object($nwqry);
            }
        ?>
        <input type="hidden" name="main_cmsn_cost" id="main_cmsn_cost" value="<?php if(isset($ftchnew->comission_vlu)){ echo $ftchnew->comission_vlu;}else{echo "0";} ?>">
        <input type="hidden" name="main_trial_cost" id="main_trial_cost" value="<?php if(isset($ftchnew->trial_basic)){ echo $ftchnew->trial_basic;}else{echo "0";} ?>">
    

    <div class="fieldnew">
        <?php if(!isset($_GET['id'])){ ?>
        <div class="col-lg-12">
            <div class="col-lg-2">
                <div class="form-group">
                    <label for="lpp">BMS</label>
                    <select class="form-control" name="bms_work[]" id="bms_work" required>
                        <option value="">Select BMS</option>
                        <?php 
                            $pide = $_GET['prj_id'];
                            $que = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $pide AND x.`unique_id` = y.`unique_id` AND FIND_IN_SET('$ftch->spid',x.`sproject_id`) ");
                            while($row = mysqli_fetch_object($que)){
                                echo "<option value='" . $row->id ."'>" . $row->bms_work."</option>";
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-lg-1">
                <div class="form-group">
                    <label>Percentage</label>
                    <input type="text" name="work_prcnt[]" id="work_prcnt" placeholder="Enter Percent" class="form-control wrkprcnt" onkeyup="getValueAll()" required>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>Comissioning Cost</label>
                    <input type="text" name="work_vlu[]" id="work_vlu" placeholder="Enter Value" class="form-control" readonly onkeyup="getValueAll()">
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>Trial Run Cost</label>
                    <input type="text" name="trial_vlu[]" id="trial_vlu" placeholder="Enter Value" class="form-control" readonly onkeyup="getValueAll()">
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>GST %</label>
                    <select class="form-control" name="comission_gst[]" id="comission_gst" required>
                        <?php if(isset($_GET['id'])){ echo "<option value='" . $row->comission_gst ."'>" . $row->comission_gst."</option>";}?>
                        <option value="">Select GST %</option>
                        <option value="5">5%</option>
                        <option value="12">12%</option>
                        <option value="18">18%</option>
                        <option value="28">28%</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>Basic Value</label>
                    <input type="text" class="form-control" name="comission_basic[]" id="comission_basic" value="<?php if(isset($_GET['id'])) { echo $row->comission_basic; } ?>" placeholder="Basic Value" autocomplete='off' readonly>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>GST Value</label>
                    <input type="text" class="form-control" name="comission_gst_val[]" id="comission_gst_val" value="<?php if(isset($_GET['id'])) { echo $row->comission_gst_val; } ?>" placeholder="GST Value" autocomplete='off' readonly>
                </div>
            </div>
            <button id="addrem1" class="btn btn-xs btn-primary adds1" style="margin-top: 25px;">+</button>
        </div>
    <?php } ?>

    <?php if(isset($_GET['id'])){ ?>
            <button id="addrem" class="btn btn-xs btn-primary adds1" style="margin-top: 25px;">+</button>

            <?php
                $uni_id = $_GET['id'];
                $plan_add1 = mysqli_query($con, "SELECT z.`work_prcnt`, z.`work_vlu`, z.`trial_vlu`, z.`comission_gst`, z.`comission_basic`, z.`comission_gst_val`, a.`bms_work`,a.`id` FROM `prj_valuation` x, `prj_bms_valuation` y, `prj_bms_work_valuation` z, `prj_bms_work_mstr` a WHERE x.`id` = $uni_id AND x.`project_id` = y.`project_id` AND x.`subprj_id` = y.`subprj_id` AND y.`unique_id` = z.`unique_id` AND z.`bms_work_id` = a.`id` AND y.`status` = '1' ");
                $dl = 1;
                $cntplan1 = mysqli_num_rows($plan_add1);
                }

                if (isset($_GET['id'])){for ($i=0; $i<$cntplan1; $i++) {
                    $fetchplan1 = mysqli_fetch_object($plan_add1); 
            ?>

            <script>
                $(document).ready(function(){

                    $('#work_prcnt<?php echo $i; ?>').keyup(function(){
                        var prcnt = $(this).val();
                        var main_cmsn_cost = $("#main_cmsn_cost").val();
                        var main_trial_cost = $("#main_trial_cost").val();

                        var cmsn_cst = ((prcnt*main_cmsn_cost)/100).toFixed(2);
                        var trl_cst = ((prcnt*main_trial_cost)/100).toFixed(2);

                        $("#work_vlu<?php echo $i; ?>").val(cmsn_cst);
                        $("#trial_vlu<?php echo $i; ?>").val(trl_cst);
                    });

                    $('#comission_gst<?php echo $i; ?>').change(function(){
                        var gst = $(this).val();
                        var mnvlu = $('#work_vlu<?php echo $i; ?>').val();
                        //var dve = +100 + +gst;
                        //var gstvlu = ((gst*mnvlu)/dve).toFixed(2);
                        var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);
                        $('#comission_gst_val<?php echo $i; ?>').val(gstvlu);

                        var bsc = (mnvlu-gstvlu).toFixed(2);
                        $('#comission_basic<?php echo $i; ?>').val(bsc);
                    });
                });
            </script>

            <div class="col-lg-12 append1">
                <div class="col-lg-2">
                    <div class="form-group">
                        <label for="bms_work">BMS</label>
                        <select name="bms_work[]" id="bms_work" class="form-control" required>
                            <?php
                            if(isset($_GET['id'])) { // Only for Update Purpose

                            echo '<option value="'. $fetchplan1->id . '">' . $fetchplan1->bms_work .'</option>';
                            }
                            ?>
                            <option value="">--------</option>
                            <?php 
                            $ide = $_GET['id'];
                            $que = mysqli_query($con,"SELECT z.* FROM `prj_manpower_tow` x, `prj_valuation` y, `prj_bms_work_mstr` z WHERE y.`id` = $ide AND x.`project_id` = y.`project_id` AND x.`unique_id` = z.`unique_id` AND FIND_IN_SET(y.`subprj_id`,x.`sproject_id`) ");
                            while ($row = mysqli_fetch_object($que)) { ?>
                                <?php echo "<option value='" . $row->id ."'>" . $row->bms_work."</option>";
                            } ?>
                        </select>
                    </div>
                </div>

                <div class="col-lg-1">
                    <div class="form-group">
                        <label for="work_prcnt">Percentage</label>
                        <input type="text" name="work_prcnt[]" id="work_prcnt<?php echo $i; ?>" class="form-control wrkprcnt" placeholder="Enter Quantity" value="<?php echo $fetchplan1->work_prcnt; ?>" onkeyup="getValueAll()" required>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label for="work_vlu">Comissioning Cost</label>
                        <input type="text" name="work_vlu[]" id="work_vlu<?php echo $i; ?>" class="form-control" placeholder="in days" value="<?php echo $fetchplan1->work_vlu; ?>" readonly onkeyup="getValueAll()">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label for="trial_vlu">Trial Run Cost</label>
                        <input type="text" name="trial_vlu[]" id="trial_vlu<?php echo $i; ?>" class="form-control" placeholder="in days" value="<?php echo $fetchplan1->trial_vlu; ?>" readonly onkeyup="getValueAll()">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>GST %</label>
                        <select class="form-control" name="comission_gst[]" id="comission_gst<?php echo $i; ?>" required>
                            <?php if(isset($_GET['id'])){ echo "<option value='" . $fetchplan1->comission_gst ."'>" . $fetchplan1->comission_gst."</option>";}?>
                            <option value="">Select GST %</option>
                            <option value="5">5%</option>
                            <option value="12">12%</option>
                            <option value="18">18%</option>
                            <option value="28">28%</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>Basic Value</label>
                        <input type="text" class="form-control" name="comission_basic[]" id="comission_basic<?php echo $i; ?>" value="<?php if(isset($_GET['id'])) { echo $fetchplan1->comission_basic; } ?>" placeholder="Basic Value" autocomplete='off' readonly>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>GST Value</label>
                        <input type="text" class="form-control" name="comission_gst_val[]" id="comission_gst_val<?php echo $i; ?>" value="<?php if(isset($_GET['id'])) { echo $fetchplan1->comission_gst_val; } ?>" placeholder="GST Value" autocomplete='off' readonly>
                    </div>
                </div>
                <?php if($dl>1) { ?>
                    <button id="remove_field1" class="btn btn-xs btn-danger remove_field1" style="margin-top: 25px;">X</button>
                <?php } ?>
            </div>

        <?php $dl++; } } ?>
    </div>
    </fieldset>

	<div class="col-lg-12">
        <div class="form-group">
            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upbmsval"; } else { echo "bmsval" ;} ?>" id="bmsval" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
        </div>     
    </div> 
</form>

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


        <script>
            $(document).ready(function(){
                $('#supply_prcnt').keyup(function(){
                    var prcnt = $(this).val();
                    if(prcnt != 0){
                        var main_supply_cost = $("#main_supply_cost").val();
                        var suply_cst = ((prcnt*main_supply_cost)/100);
                        $("#supply_vlu").val(suply_cst);
                        var gst = parseFloat($("#supply_gst").val());
                        var mnvlu = parseFloat($('#supply_vlu').val());
                        //alert(mnvlu);
                        //alert(100+gst);
                        var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);
                       
                        var bsc = (mnvlu-gstvlu).toFixed(2);
                        $('#supply_basic').val(gstvlu);
                        $('#supply_gst_val').val(bsc);
                    }else{
                        $("#supply_vlu").val(0);
                        $("#supply_basic").val(0);
                        $("#supply_gst_val").val(0);
                        $("#supply_gst").val('');   
                    }
                });

                $('#supply_gst').change(function(){
                    var gst = parseFloat($(this).val());
                    var mnvlu = parseFloat($('#supply_vlu').val());
                    //alert(mnvlu);
                    var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);
                    
                    var bsc = (mnvlu-gstvlu).toFixed(2);
                    $('#supply_basic').val(gstvlu);
                    $('#supply_gst_val').val(bsc);
                });

                $('#work_prcnt').keyup(function(){
                    var prcnt = $(this).val();
                    if(prcnt != 0){
                        var main_cmsn_cost = $("#main_cmsn_cost").val();
                        var main_trial_cost = $("#main_trial_cost").val();
                        var cmsn_cst = ((prcnt*main_cmsn_cost)/100).toFixed(2);
                        var trl_cst = ((prcnt*main_trial_cost)/100).toFixed(2);

                        $("#work_vlu").val(cmsn_cst);
                        $("#trial_vlu").val(trl_cst);

                        var gst = parseFloat($("#comission_gst").val());
                        var mnvlu = parseFloat($('#work_vlu').val());
                        //var gstvlu = ((gst*mnvlu)/100).toFixed(2);
                        var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);
                        
                        var bsc = (mnvlu-gstvlu).toFixed(2);
                        $('#comission_basic').val(gstvlu);
                        $('#comission_gst_val').val(bsc);
                    }else{
                        $("#work_vlu").val(0);
                        $("#trial_vlu").val(0);
                        $('#comission_gst_val').val(0);
                        $('#comission_basic').val(0);
                        $('#comission_gst').val('');
                    }
                });

                $('#comission_gst').change(function(){
                    var gst = parseFloat($(this).val());
                    var mnvlu = parseFloat($('#work_vlu').val());
                    //var gstvlu = ((gst*mnvlu)/100).toFixed(2);
                    var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);
                    
                    var bsc = (mnvlu-gstvlu).toFixed(2);
                    $('#comission_basic').val(gstvlu);
                    $('#comission_gst_val').val(bsc);
                });
            });
        </script>

    </body>
</html>
