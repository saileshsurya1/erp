<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$history="-1";
if(isset($_POST['valuation'])) // Add query
{
    $random = date('Ymdhis');
    $project_id = $_GET['prj_id'];
    $subprj_id = $_GET['sub_id'];
    $project_value = $_POST['project_value'];
    $unit_cost = $_POST['unit_cost'];
    $maintenance = $_POST['maintenance'];
    $prcnt = $_POST['prcnt'];
    $main_vlu = $_POST['main_vlu'];
    $main_gst = $_POST['main_gst'];
    $main_basic = $_POST['main_basic'];
    $main_gst_val = $_POST['main_gst_val'];
    $main_time = $_POST['main_time'];
    $select_main = $_POST['select_main'];
    $select_main_mode = $_POST['select_main_mode'];
    $main_bill_name = $_POST['main_bill_name'];
    $db_prcnt = $_POST['db_prcnt'];
    $db_vlu = $_POST['db_vlu'];
    $supply = $_POST['supply'];
    $supply_prcnt = $_POST['supply_prcnt'];
    $supply_vlu = $_POST['supply_vlu'];
    $supl_bill_name = $_POST['supl_bill_name'];
    $trial_cost = $_POST['trial_cost'];
    $trial_prcnt = $_POST['trial_prcnt'];
    $trial_vlu = $_POST['trial_vlu'];
    $trial_gst = $_POST['trial_gst'];
    $trial_basic = $_POST['trial_basic'];
    $trial_gst_val = $_POST['trial_gst_val'];
    $trial_bill_name = $_POST['trial_bill_name'];
    $comission_prcnt = $_POST['comission_prcnt'];
    $comission_vlu = $_POST['comission_vlu'];
    $cmsn_bill_name = $_POST['cmsn_bill_name'];
    $created_on = date('Y-m-d H:i:s');


    $sql = mysqli_query($con , "INSERT INTO `prj_valuation`(`unique_id`, `project_id`, `subprj_id`, `project_value`, `unit_cost`, `maintenance`, `prcnt`, `main_vlu`, `main_gst`, `main_basic`, `main_gst_val`, `main_time`, `select_main`, `select_main_mode`, `main_bill_name`, `db_prcnt`, `db_vlu`, `supply`, `supply_prcnt`, `supply_vlu`, `supl_bill_name`, `trial_cost`, `trial_prcnt`, `trial_vlu`, `trial_gst`, `trial_basic`, `trial_gst_val`, `trial_bill_name`, `comission_prcnt`, `comission_vlu`, `cmsn_bill_name`,  `created_on`, `status`) VALUES ('$random','$project_id','$subprj_id','$project_value','$unit_cost','$maintenance','$prcnt','$main_vlu','$main_gst','$main_basic','$main_gst_val','$main_time','$select_main','$select_main_mode','$main_bill_name','$db_prcnt','$db_vlu','$supply','$supply_prcnt','$supply_vlu','$supl_bill_name','$trial_cost','$trial_prcnt','$trial_vlu','$trial_gst','$trial_basic','$trial_gst_val','$trial_bill_name','$comission_prcnt','$comission_vlu','$cmsn_bill_name','$created_on','1')");
    if($sql) { 
        $msg="Project Valuation Added Successfully."; 
        $history="-2";
    }
}
?>

<?php 
if(isset($_POST['upvaluation'])) // Update query
{
    $id = $_GET['id'];

    $random = $_POST['unique'];
    $project_id = $_POST['prj_id'];
    $subprj_id = $_POST['sub_id'];
    $project_value = $_POST['project_value'];
    $unit_cost = $_POST['unit_cost'];
    $maintenance = $_POST['maintenance'];
    $prcnt = $_POST['prcnt'];
    $main_vlu = $_POST['main_vlu'];
    $main_gst = $_POST['main_gst'];
    $main_basic = $_POST['main_basic'];
    $main_gst_val = $_POST['main_gst_val'];
    $main_time = $_POST['main_time'];
    $select_main = $_POST['select_main'];
    $select_main_mode = $_POST['select_main_mode'];
    $db_prcnt = $_POST['db_prcnt'];
    $db_vlu = $_POST['db_vlu'];
    $supply = $_POST['supply'];
    $supply_prcnt = $_POST['supply_prcnt'];
    $supply_vlu = $_POST['supply_vlu'];
    
    $trial_cost = $_POST['trial_cost'];
    $trial_prcnt = $_POST['trial_prcnt'];
    $trial_vlu = $_POST['trial_vlu'];
    $trial_gst = $_POST['trial_gst'];
    $trial_basic = $_POST['trial_basic'];
    $trial_gst_val = $_POST['trial_gst_val'];
    $comission_prcnt = $_POST['comission_prcnt'];
    $comission_vlu = $_POST['comission_vlu'];
    
    $created_on = date('Y-m-d H:i:s');

$up="UPDATE `prj_valuation` SET `unique_id`='$random',`project_id`='$project_id',`subprj_id`='$subprj_id',`project_value`='$project_value', `unit_cost` = '$unit_cost', `maintenance`='$maintenance',`prcnt`='$prcnt',`main_vlu`='$main_vlu',`main_gst`='$main_gst',`main_basic`='$main_basic',`main_gst_val`='$main_gst_val',`main_time`='$main_time',`select_main`='$select_main',`select_main_mode`='$select_main_mode',`db_prcnt`='$db_prcnt',`db_vlu`='$db_vlu',`supply`='$supply',`supply_prcnt`='$supply_prcnt',`supply_vlu`='$supply_vlu',`trial_cost`='$trial_cost',`trial_prcnt`='$trial_prcnt',`trial_vlu`='$trial_vlu',`trial_gst`='$trial_gst',`trial_basic`='$trial_basic',`trial_gst_val`='$trial_gst_val',`comission_prcnt`='$comission_prcnt',`comission_vlu`='$comission_vlu',`created_on`='$created_on',`status`='1' WHERE id = $id ";

$upsql = mysqli_query($con , $up);
if($upsql) { 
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
        $row = mysqli_fetch_object($fetch);
    }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Project Valuation :"; } else { echo "Add Project Valuation :" ;} ?> : Suryam Group</title>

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


 <script>
    // Form Validation
    $(document).ready(function(){
        $("#valuation").click(function(){
            //alert($('.maint:checked').val());
            //var prcnt = $("#prcnt").val();
            var main_gst = $("#main_gst").val();
            var main_time = $("#main_time").val();
            var select_main = $("#select_main").val();
            var select_main_mode = $("#select_main_mode").val();

            var supply_prcnt = $("#supply_prcnt").val();

        	if($('.maint:checked').val()=="Yes"){
                if( main_gst ==''){
                    $('#main_gst').css("border","1px solid #D3D3D3");
                    $("#main_gst").css("border","2px solid #ec1313");
                    alert("Enter GST %");
                    $("#main_gst").focus();
                    return false;
                }

                if( main_time ==''){
                    $('#main_gst').css("border","1px solid #D3D3D3");
                    $("#main_time").css("border","2px solid #ec1313");
                    alert("Enter Time Period");
                    $("#main_time").focus();
                    return false;
                }

                if( select_main ==''){
                    $('#main_gst,#main_time').css("border","1px solid #D3D3D3");
                    $("#select_main").css("border","2px solid #ec1313");
                    alert("Enter Maintenance starting from");
                    $("#select_main").focus();
                    return false;
                }

                if( select_main_mode ==''){
                    $('#main_gst,#main_time,#select_main').css("border","1px solid #D3D3D3");
                    $("#select_main_mode").css("border","2px solid #ec1313");
                    alert("Select Mode");
                    $("#select_main_mode").focus();
                    return false;
                }
            }

            // if($('.splchs:checked').val()=="Yes"){

            //     if( supply_prcnt ==''){
            //         $('#supply_prcnt').css("border","1px solid #D3D3D3");
            //         $("#supply_prcnt").css("border","2px solid #ec1313");
            //         alert("Enter Supply Percent");
            //         $("#supply_prcnt").focus();
            //         return false;
            //     }
            // }
            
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Project Valuation :"; } else { echo "Add Project Valuation :" ;} ?></h4>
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
            $vw = mysqli_query($con,"SELECT x.`pname`, y.`spname` FROM `prj_project` x, `prj_subproject` y WHERE x.`id` = $pid AND y.`id` = $sbid ");
            $ftch = mysqli_fetch_object($vw);

            $vw1 = mysqli_query($con,"SELECT x.`award_value`,x.`unique_id` FROM `prj_order` x, `prj_order_details` y WHERE x.`project_name` = $pid AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = $sbid ");
            $ftch1 = mysqli_fetch_object($vw1);
        }
    ?>

    <?php
        if(isset($_GET['id'])){
            $newid = $_GET['id'];
            $vw1 = mysqli_query($con,"SELECT x.`pname`, y.`spname`, z.* FROM `prj_project` x, `prj_subproject` y, `prj_valuation` z WHERE z.`id` = $newid AND z.`project_id` = x.`id` AND z.`subprj_id` = y.`id` ");
            $ftchnew = mysqli_fetch_object($vw1);

            $vwawrd = mysqli_query($con,"SELECT z.`project_value` FROM `prj_valuation` z WHERE z.`id` = $newid AND z.`status` = '1' ");
            $ftchvlu = mysqli_fetch_object($vwawrd); ?>

            <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $ftchnew->project_id; ?>">
            <input type="hidden" name="sub_id" id="sub_id" value="<?php echo $ftchnew->subprj_id; ?>">
            <input type="hidden" name="unique" id="unique" value="<?php echo $ftchnew->unique_id; ?>">
    <?php    }
    ?>
    <div class="col-lg-3">				
        <div class="form-group">
            <label for="project_name">Project Name</label>
	        <input type="text" class="form-control" name="prj_name" id="prj_name" value="<?php if(isset($_GET['id'])) { echo $ftchnew->pname; }else{ echo $ftch->pname; } ?>" placeholder="Project Name" autocomplete='off' readonly>
        </div>
	</div>
    <div class="col-lg-3">              
        <div class="form-group">
            <label for="sp_name">Sub Project Name</label>
            <input type="text" class="form-control" name="sp_name" id="sp_name" value="<?php if(isset($_GET['id'])) { echo $ftchnew->spname; }else{ echo $ftch->spname; } ?>" placeholder="Sub Project Name" autocomplete='off' readonly>
        </div>
    </div>
    <div class="col-lg-3">              
        <div class="form-group">
            <label for="prjct_vlu">Project Value</label>
            <input type="text" class="form-control" name="project_value" id="project_value" value="<?php if(isset($_GET['id'])) { echo $ftchvlu->project_value; }else{ echo $ftch1->award_value; } ?>" placeholder="Project Value" autocomplete='off' readonly>
        </div>
    </div>
    <div class="col-lg-3">           
        <div class="form-group">
            <label for="unit_cost">Unit Cost</label>
            <input type="text" class="form-control" name="unit_cost" id="unit_cost" placeholder="Unit Cost" autocomplete='off' value="<?php if(isset($_GET['id'])) { echo $ftchnew->unit_cost; } ?>">
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        
        $("[id='maintenance']").click(function(){
            if($(this).val()=="Yes"){
                $("[id='displayform']").show();
            }
            else {
                $("[id='displayform']").hide();
                $("#prcnt,#main_vlu,#main_gst,#main_basic,#main_gst_val,#main_time,#select_main,#select_main_mode").val("0");
            }
        });

        $("[id='supply']").click(function(){
            if($(this).val()=="Yes"){
                $("[id='displayform1']").show();
            }
            else {
                $("[id='displayform1']").hide();
                $("#supply_prcnt,#supply_vlu,#supply_gst,#supply_basic,#supply_gst_val").val("0");
            }
        });

        $("[id='trial_cost']").click(function(){
            if($(this).val()=="Yes"){
                $("[id='displayform2']").show();
            }
            else {
                $("[id='displayform2']").hide();
                $("#trial_prcnt,#trial_vlu,#trial_gst,#trial_basic,#trial_gst_val").val("0");
            }
        });
    });
</script>


<?php if(isset($_GET['id'])){ ?>
<script type="text/javascript">
    $(document).ready(function(){
        //$("[id='maintenance']").click(function(){
            var mnt = $('input[name="maintenance"]:checked').val();
            var spl = $('input[name="supply"]:checked').val();
            var trl = $('input[name="trial_cost"]:checked').val();

            if(mnt=="Yes"){
                $("[id='displayform']").show();
            }
            else {
                $("[id='displayform']").hide();
            }
        //});

        //$("[id='supply']").click(function(){
            if(spl=="Yes"){
                $("[id='displayform1']").show();
            }
            else {
                $("[id='displayform1']").hide();
            }
        //});

        //$("[id='trial_cost']").click(function(){
            if(trl=="Yes"){
                $("[id='displayform2']").show();
            }
            else {
                $("[id='displayform2']").hide();
            }
        //});
    });
</script>
<?php } ?>

<?php if(!isset($_GET['id'])){ ?>
<script type="text/javascript">
    $(document).ready(function(){
        $("#unit_cost").keyup(function(){
            var untcst = $("#unit_cost").val();
            $('#db_prcnt').val(100);
            var ttl = $('#unit_cost').val();
            var vlu = ((100*ttl)/100).toFixed(2);
            $('#db_vlu').val(vlu);
        

            $('#comission_prcnt').val(100);
            var cmsnvlu = ((100*vlu)/100).toFixed(2);
            $('#comission_vlu').val(cmsnvlu);
        });

        $("[id='maintenance']").click(function(){
            var mnts = $(this).val();
            if(mnts == 'Yes'){
        $('#prcnt').keyup(function(){
            var main_prcnt = $(this).val();
            var ttl = $('#unit_cost').val();
            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
            $('#main_vlu').val(vlu);
            var dbp = 100-main_prcnt;
            $('#db_prcnt').val(dbp)
            var dbvlu = ((dbp*ttl)/100).toFixed(2);
            $('#db_vlu').val(dbvlu);

            var trlcst = $('.trial_cost:checked').val();
            var splcst = $('.splchs:checked').val();

            if(trlcst == 'No' && splcst == 'No' ){
                $('#comission_vlu').val(dbvlu);
            }

        });
    }else{
            var untcst = $("#unit_cost").val();
            $('#db_prcnt').val(100);
            var ttl = $('#unit_cost').val();
            var vlu = ((100*ttl)/100).toFixed(2);
            $('#db_vlu').val(vlu);

            $('#comission_prcnt').val(100);
            var cmsnvlu = ((100*vlu)/100).toFixed(2);
            $('#comission_vlu').val(cmsnvlu);
    }
        });

        $('#main_gst').change(function(){
            var gst = $(this).val();
            var mnvlu = $('#main_vlu').val();
            var dvd = +100+ +gst;
            var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);
            $('#main_gst_val').val(gstvlu);

            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#main_basic').val(bsc);
        });

        $("[id='supply']").click(function(){
            var spls = $(this).val();
            var trial_prcnt = $('.trial_cost:checked').val();
            if(spls == 'Yes' && trial_prcnt == 'No'){
        $('#supply_prcnt').keyup(function(){
            var main_prcnt = $(this).val();
            var ttl = $('#db_vlu').val();
            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
            $('#supply_vlu').val(vlu);

            var trlcst = $('.trial_cost:checked').val();
            //alert(trlcst);
            if(trlcst == 'No'){
                //alert('HELLO');
                var cmsnp = 100-main_prcnt;
                $('#comission_prcnt').val(cmsnp);
                var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                $('#comission_vlu').val(cmsnvlu);
            }else{
                $('#comission_prcnt').val('0');
            }
        });
    }else if(spls == 'No' && trial_prcnt == 'Yes'){
            var main_prcnt = parseInt($('#trial_prcnt').val());
            var ttl = $('#db_vlu').val();
            



            var cmsnp = 100-main_prcnt;
                $('#comission_prcnt').val(cmsnp);
                var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                $('#comission_vlu').val(cmsnvlu);


    }

    else if(spls == 'No' && trial_prcnt == 'No'){

            var ttl = $('#db_vlu').val();
            var vlu = ((100*ttl)/100).toFixed(2);
           // $('#db_vlu').val(vlu);

            $('#comission_prcnt').val(100);
            //var cmsnvlu = ((100*vlu)/100).toFixed(2);
            $('#comission_vlu').val(vlu);


    }
        });

        $("[id='trial_cost']").click(function(){
            var main_prcnt = parseInt($('#supply_prcnt').val());
            var ttl = $('#db_vlu').val();
            if($(this).val()=="Yes"){
                $('#trial_prcnt').keyup(function(){
                    var trlp = parseFloat($("#trial_prcnt").val());
                    var mxt = main_prcnt+trlp;
                    var cmsnp = 100-mxt;
                    $('#comission_prcnt').val(cmsnp);
                    var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                    $('#comission_vlu').val(cmsnvlu);
                });

            }else{

                var cmsnp = 100-main_prcnt;
                $('#comission_prcnt').val(cmsnp);
                var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                $('#comission_vlu').val(cmsnvlu);
                
            }
        });

        
        $('#trial_prcnt').keyup(function(){
            var main_prcnt = $(this).val();
            var ttl = $('#db_vlu').val();
            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
            $('#trial_vlu').val(vlu);
        });

        $('#trial_gst').change(function(){
            var gst = $(this).val();
            var mnvlu = $('#trial_vlu').val();
            var dvd1 = +100+ +gst;
            var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);
            $('#trial_gst_val').val(gstvlu);

            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#trial_basic').val(bsc);
        });
    });
</script>
<?php } ?>

<?php if(isset($_GET['id'])){ ?>
    <script type="text/javascript">
    $(document).ready(function(){
        $("#unit_cost").keyup(function(){
            var untcst = $("#unit_cost").val();
            $('#db_prcnt').val(100);
            var ttl = $('#unit_cost').val();
            var vlu = ((100*ttl)/100).toFixed(2);
            $('#db_vlu').val(vlu);
        

            $('#comission_prcnt').val(100);
            var cmsnvlu = ((100*ttl)/100).toFixed(2);
            $('#comission_vlu').val(cmsnvlu);
        });

        $('#prcnt,#unit_cost').keyup(function(){
            var main_prcnt = $("#prcnt").val();
            var ttl = $('#unit_cost').val();
            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
            $('#main_vlu').val(vlu);
            var dbp = 100-main_prcnt;
            $('#db_prcnt').val(dbp)
            var dbvlu = ((dbp*ttl)/100).toFixed(2);
            $('#db_vlu').val(dbvlu);


            var trlcst = $('.trial_cost:checked').val();
            var splcst = $('.splchs:checked').val();

            if(trlcst == 'No' && splcst == 'No'){
                $('#comission_prcnt').val(100);
                //var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                $('#comission_vlu').val(dbvlu);
            }

            var main_prcnt1 = $("#supply_prcnt").val();
            var trls_prcnt1 = $("#trial_prcnt").val();
            var comission_prcnt1 = $("#comission_prcnt").val();
            var ttl1 = $('#db_vlu').val();
            var vlu1 = ((main_prcnt1*ttl1)/100).toFixed(2);
            var vlu2 = ((trls_prcnt1*ttl1)/100).toFixed(2);
            var vlu3 = ((comission_prcnt1*ttl1)/100).toFixed(2);
            $('#supply_vlu').val(vlu1);
            $('#trial_vlu').val(vlu1);
            $("#comission_vlu").val(vlu3);

            var gst = $("#main_gst").val();
            var mnvlu = $('#main_vlu').val();
            var dvd = +100+ +gst;
            var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);
            $('#main_gst_val').val(gstvlu);

            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#main_basic').val(bsc);


            var gst1 = $("#trial_gst").val();
            var mnvlu1 = $('#trial_vlu').val();
            var dvd1 = +100+ +gst;
            var gstvlu1 = ((gst1*mnvlu1)/dvd1).toFixed(2);
            $('#trial_gst_val').val(gstvlu1);

            var bsc1 = (mnvlu1-gstvlu1).toFixed(2);
            $('#trial_basic').val(bsc1);
        });

        $('#main_gst').change(function(){
            var gst = $(this).val();
            var mnvlu = $('#main_vlu').val();
            var dvd = +100+ +gst;
            var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);
            $('#main_gst_val').val(gstvlu);

            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#main_basic').val(bsc);
        });

        $('#unit_cost').keyup(function(){
            var gst = $("#main_gst").val();
            var mnvlu = $('#main_vlu').val();
            var dvd = +100+ +gst;
            var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);
            $('#main_gst_val').val(gstvlu);

            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#main_basic').val(bsc);
        });

        $('#supply_prcnt,#unit_cost').keyup(function(){
            var main_prcnt = $("#supply_prcnt").val();
            var trls_prcnt = $("#trial_prcnt").val();
            var ttl = $('#db_vlu').val();
            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
            $('#supply_vlu').val(vlu);

            var trlcst = $('.trial_cost:checked').val();
            var splcst = $('.splchs:checked').val();
            //alert(splcst);
            if(trlcst == 'No'){
                //alert('HELLO');
                var cmsnp = 100-main_prcnt;
                $('#comission_prcnt').val(cmsnp);
                var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                $('#comission_vlu').val(cmsnvlu);
            }else{
                var smal = +main_prcnt+ +trls_prcnt;
                var cmsnp = 100-smal;
                $('#comission_prcnt').val(cmsnp);
                var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                $('#comission_vlu').val(cmsnvlu);
            }
        });

        $("[id='trial_cost']").click(function(){
            var main_prcnt = parseInt($('#supply_prcnt').val());
            var ttl = $('#db_vlu').val();
            if($(this).val()=="Yes"){
                $('#trial_prcnt').keyup(function(){
                    var trlp = parseFloat($("#trial_prcnt").val());
                    var mxt = main_prcnt+trlp;
                    var cmsnp = 100-mxt;
                    $('#comission_prcnt').val(cmsnp);
                    var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                    $('#comission_vlu').val(cmsnvlu);
                });

            }else{

                var cmsnp = 100-main_prcnt;
                $('#comission_prcnt').val(cmsnp);
                var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                $('#comission_vlu').val(cmsnvlu);
                
            }
        });

        $("[id='supply']").click(function(){
            var main_prcnt = parseInt($('#trial_prcnt').val());
            var ttl = $('#db_vlu').val();
            if($(this).val()=="Yes"){
                $('#supply_prcnt').keyup(function(){
                    var trlp = parseFloat($("#supply_prcnt").val());
                    var mxt = main_prcnt+trlp;
                    var cmsnp = 100-mxt;
                    $('#comission_prcnt').val(cmsnp);
                    var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                    $('#comission_vlu').val(cmsnvlu);
                });

            }else{

                var cmsnp = 100-main_prcnt;
                $('#comission_prcnt').val(cmsnp);
                var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                $('#comission_vlu').val(cmsnvlu);
                
            }
        });

        
        $('#trial_prcnt,#unit_cost').keyup(function(){
            var main_prcnt = $("#trial_prcnt").val();
            var sp_prcnt = $("#supply_prcnt").val();
            var mxall = +main_prcnt+ +sp_prcnt;
            var rst = 100-mxall;
            var ttl = $('#db_vlu').val();
            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
            $('#trial_vlu').val(vlu);
            $('#comission_prcnt').val(rst);
            var cmsnvlu = ((rst*ttl)/100).toFixed(2);
            $('#comission_vlu').val(cmsnvlu);

            var gst = $("#trial_gst").val();
            var mnvlu = $('#trial_vlu').val();
            var dvd1 = +100+ +gst;
            var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);
            $('#trial_gst_val').val(gstvlu);

            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#trial_basic').val(bsc);

        });

        $('#trial_gst').change(function(){
            var gst = $(this).val();
            var mnvlu = $('#trial_vlu').val();
            var dvd1 = +100+ +gst;
            var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);
            $('#trial_gst_val').val(gstvlu);

            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#trial_basic').val(bsc);
        });

        $('#unit_cost').keyup(function(){
            var gst = $("#trial_gst").val();
            //alert(gst);
            var mnvlu = $('#trial_vlu').val();
            var dvd1 = +100+ +gst;
            var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);
            $('#trial_gst_val').val(gstvlu);

            var bsc = (mnvlu-gstvlu).toFixed(2);
            $('#trial_basic').val(bsc);
        });
    });
</script>
<?php } ?>

    <div class="col-lg-12" style="margin-top: 30px;border: 3px double coral;border-radius: 15px 40px;">
        <div class="col-lg-6" style="margin-top: 20px;">
            <div class="form-group">
                <label for="lpp" style="font-size: 13px;color: coral;">Maintenance</label>
            </div>
        </div>
        <div class="col-lg-6" style="margin-top: 20px;">
            <div class="form-group">
                <?php
                    if(!isset($_GET['id'])){ 
                ?>
                    <input type="radio" name="maintenance" id="maintenance" value="Yes" class="maint"> Yes &nbsp; &nbsp;
                    <input type="radio" name="maintenance" id="maintenance" value="No"  class="maint" checked> No
                <?php } ?>

                <?php
                    if(isset($_GET['id'])){ 
                ?>
                    <input type="radio" name="maintenance" id="maintenance" class="maint" value="Yes" <?php if($row->maintenance=="Yes") {echo "checked";}?>> <b>Yes</b>&nbsp;&nbsp; 
                    <input type="radio" name="maintenance" id="maintenance" class="maint" value="No" <?php if($row->maintenance=="No") {echo "checked";}?>> <b>No</b>
                <?php } ?>
            </div>
        </div>
    
        <div id="displayform" style="display: none;margin-top: 70px;">
            <div class="col-lg-2">
            <div class="form-group">
                <label>Percent</label>
                <input type="text" class="form-control" name="prcnt" id="prcnt" value="<?php if(isset($_GET['id'])) { echo $row->prcnt; }else{echo '0';} ?>" placeholder="Enter Percentage" autocomplete='off'>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>Value</label>
                <input type="text" class="form-control" name="main_vlu" id="main_vlu" value="<?php if(isset($_GET['id'])) { echo $row->main_vlu; } ?>" placeholder="Value" autocomplete='off' readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>GST %</label>
                <select class="form-control" name="main_gst" id="main_gst">
                    <?php if(isset($_GET['id'])){ echo "<option value='" . $row->main_gst ."'>" . $row->main_gst."</option>";}?>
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
                <input type="text" class="form-control" name="main_basic" id="main_basic" value="<?php if(isset($_GET['id'])) { echo $row->main_basic; } ?>" placeholder="Basic Value" autocomplete='off' readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>GST Value</label>
                <input type="text" class="form-control" name="main_gst_val" id="main_gst_val" value="<?php if(isset($_GET['id'])) { echo $row->main_gst_val; } ?>" placeholder="GST Value" autocomplete='off' readonly>
            </div>
        </div>

        <div class="col-lg-2">
            <div class="form-group">
                <label>Maintenance Period (in Yrs)</label>
                <input type="text" class="form-control" name="main_time" id="main_time" value="<?php if(isset($_GET['id'])) { echo $row->main_time; } ?>" placeholder="Maintenance Period" autocomplete='off'>
            </div>
        </div>

        <div class="col-lg-2">
            <div class="form-group">
                <label>Maintenance Period</label>
                <select class="form-control" name="select_main" id="select_main">
                    <?php if(isset($_GET['id'])){ echo "<option value='" . $row->select_main ."'>" . $row->select_main."</option>";}?>
                    <option value="">Select</option>
                    <option value="From Comission">From Comission</option>
                    <option value="From Trial Run">From Trial Run</option>
                </select>
            </div>
        </div>

        <div class="col-lg-2">
            <div class="form-group">
                <label>Mode</label>
                <select class="form-control" name="select_main_mode" id="select_main_mode">
                    <?php if(isset($_GET['id'])){ echo "<option value='" . $row->select_main_mode ."'>" . $row->select_main_mode."</option>";}?>
                    <option value="">Select</option>
                    <option value="Monthly">Monthly</option>
                    <option value="Quarterly">Quarterly</option>
                    <option value="Half Yearly">Half Yearly</option>
                    <option value="Yearly">Yearly</option>
                </select>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group">
                <label>Bill Name</label>
                <input type="text" class="form-control" name="main_bill_name" id="main_bill_name" value="<?php if(isset($_GET['id'])) { echo $row->main_bill_name; } ?>" placeholder="Bill Name" autocomplete='off'>
            </div>
        </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 20px;">
        <div class="col-lg-2">
            <div class="form-group">
                <label for="lpp" style="font-size: 13px;color: coral;">DB Cost</label>
            </div>
        </div>
        
        <div class="col-lg-2">
            <div class="form-group">
                <label>Percent</label>
                <input type="text" class="form-control" name="db_prcnt" id="db_prcnt" value="<?php if(isset($_GET['id'])) { echo $row->db_prcnt; } ?>" placeholder="Enter Percentage" autocomplete='off' readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>Value</label>
                <input type="text" class="form-control" name="db_vlu" id="db_vlu" value="<?php if(isset($_GET['id'])) { echo $row->db_vlu; } ?>" placeholder="Value" autocomplete='off' readonly>
            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 20px;border: 3px double coral;border-radius: 15px 40px;">
        <div class="col-lg-6" style="margin-top: 20px;">
            <div class="form-group">
                <label for="lpp" style="font-size: 13px;color: coral;">Supply Cost</label>
            </div>
        </div>
        <div class="col-lg-6" style="margin-top: 20px;">
            <div class="form-group">
                <?php
                    if(!isset($_GET['id'])){ 
                ?>
                    <input type="radio" name="supply" id="supply" value="Yes" class="splchs"> Yes &nbsp; &nbsp;
                    <input type="radio" name="supply" id="supply" value="No" class="splchs" checked> No
                <?php } ?>

                <?php
                    if(isset($_GET['id'])){ 
                ?>
                    <input type="radio" name="supply" id="supply" value="Yes" class="splchs" <?php if($row->supply=="Yes") {echo "checked";}?>> <b>Yes</b>&nbsp;&nbsp; 
                    <input type="radio" name="supply" id="supply" value="No" class="splchs" <?php if($row->supply=="No") {echo "checked";}?>> <b>No</b>
                <?php } ?>
            </div>
        </div>
    
        <div id="displayform1" style="display: none;margin-top: 70px;">
            <div class="col-lg-2">
                <div class="form-group">
                    <label>Percent</label>
                    <input type="text" class="form-control" name="supply_prcnt" id="supply_prcnt" value="<?php if(isset($_GET['id'])) { echo $row->supply_prcnt; }else{echo '0';} ?>" placeholder="Enter Percentage" autocomplete='off'>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>Value</label>
                    <input type="text" class="form-control" name="supply_vlu" id="supply_vlu" value="<?php if(isset($_GET['id'])) { echo $row->supply_vlu; } ?>" placeholder="Value" autocomplete='off' readonly>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Bill Name</label>
                    <input type="text" class="form-control" name="supl_bill_name" id="supl_bill_name" value="<?php if(isset($_GET['id'])) { echo $row->supl_bill_name; } ?>" placeholder="Bill Name" autocomplete='off'>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 20px;border: 3px double coral;border-radius: 15px 40px;">
        <div class="col-lg-6" style="margin-top: 20px;">
            <div class="form-group">
                <label for="lpp" style="font-size: 13px;color: coral;">Trial Run Cost</label>
            </div>
        </div>
        <div class="col-lg-6" style="margin-top: 20px;">
            <div class="form-group">
                <?php
                    if(!isset($_GET['id'])){ 
                ?>
                    <input type="radio" name="trial_cost" id="trial_cost" class="trial_cost" value="Yes"> Yes &nbsp; &nbsp;
                    <input type="radio" name="trial_cost" id="trial_cost" class="trial_cost" value="No" checked> No
                <?php } ?>

                <?php
                    if(isset($_GET['id'])){ 
                ?>
                    <input type="radio" name="trial_cost" id="trial_cost" class="trial_cost" value="Yes" <?php if($row->trial_cost=="Yes") {echo "checked";}?>> <b>Yes</b>&nbsp;&nbsp; 
                    <input type="radio" name="trial_cost" id="trial_cost" class="trial_cost" value="No" <?php if($row->trial_cost=="No") {echo "checked";}?>> <b>No</b>
                <?php } ?>
            </div>
        </div>
    
        <div id="displayform2" style="display: none;margin-top: 70px;">
            <div class="col-lg-2">
            <div class="form-group">
                <label>Percent</label>
                <input type="text" class="form-control" name="trial_prcnt" id="trial_prcnt" value="<?php if(isset($_GET['id'])) { echo $row->trial_prcnt; } ?>" placeholder="Enter Percentage" autocomplete='off'>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>Value</label>
                <input type="text" class="form-control" name="trial_vlu" id="trial_vlu" value="<?php if(isset($_GET['id'])) { echo $row->trial_vlu; } ?>" placeholder="Value" autocomplete='off' readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>GST %</label>
                <select class="form-control" name="trial_gst" id="trial_gst">
                    
                    <?php if(isset($_GET['id'])){ echo "<option value='" . $row->trial_gst ."'>" . $row->trial_gst."</option>";}?>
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
                <input type="text" class="form-control" name="trial_basic" id="trial_basic" value="<?php if(isset($_GET['id'])) { echo $row->trial_basic; } ?>" placeholder="Basic Value" autocomplete='off' readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>GST Value</label>
                <input type="text" class="form-control" name="trial_gst_val" id="trial_gst_val" value="<?php if(isset($_GET['id'])) { echo $row->trial_gst_val; } ?>" placeholder="GST Value" autocomplete='off' readonly>
            </div>
        </div>
        <div class="col-lg-2">
                <div class="form-group">
                    <label>Bill Name</label>
                    <input type="text" class="form-control" name="trial_bill_name" id="trial_bill_name" value="<?php if(isset($_GET['id'])) { echo $row->trial_bill_name; } ?>" placeholder="Bill Name" autocomplete='off'>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 20px;">
        <div class="col-lg-2">
            <div class="form-group">
                <label for="lpp" style="font-size: 13px;color: coral;">Commissioning Cost</label>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>Percent</label>
                <input type="text" class="form-control" name="comission_prcnt" id="comission_prcnt" value="<?php if(isset($_GET['id'])) { echo $row->comission_prcnt; } ?>" placeholder="Enter Percentage" autocomplete='off' readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label>Value</label>
                <input type="text" class="form-control" name="comission_vlu" id="comission_vlu" value="<?php if(isset($_GET['id'])) { echo $row->comission_vlu; } ?>" placeholder="Value" autocomplete='off' readonly>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group">
                <label>Bill Name</label>
                <input type="text" class="form-control" name="cmsn_bill_name" id="cmsn_bill_name" value="<?php if(isset($_GET['id'])) { echo $row->cmsn_bill_name; } ?>" placeholder="Bill Name" autocomplete='off'>
            </div>
        </div>
    </div>
    

	<div class="col-lg-12">
        <div class="form-group">
            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upvaluation"; } else { echo "valuation" ;} ?>" id="valuation" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float: right;">
        </div>     
    </div>

</fieldset> 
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
