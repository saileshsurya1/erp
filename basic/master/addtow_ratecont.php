<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); 

error_reporting('1');
?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: addtow.php <self page name>
# About Page: This page is used for master BMS add.
        
# Creation By: Krushna ch sahoo 
# Creation Date: 2022-05-12


# Linked Page(s): get_sub_project.php
# Database Tables: prj_manpower_tow_rate, prj_bms_supply_mstr_rate, prj_bms_work_mstr_rate

-->

<?php
$date = date('Y/m/d H:i:s');
$history="-1";
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['bms_sbmt'])) // Add query
{
 
 $project_id = $_POST['project_id'];
 $created_on = date('Y-m-d H:i:s');
 $random = rand(100000,999999); 

 $spj = count($_POST['sproject_id']);

 for($n = 0; $n < $spj; $n++){

    $spjd[] = $_POST['sproject_id'][$n];
    //print_r($spjd);
    //exit();
 }

 $im = implode(",",$spjd);


$check=mysqli_query($con,"SELECT * from prj_manpower_tow_rate where project_id='$project_id' and sproject_id='$im' ");
  $checkrows=mysqli_num_rows($check);
   if($checkrows>0) {
    $msgs="Billing Milestone Already Exists....";
   } else {  

 //echo $im; 
 //exit();

$query="INSERT INTO `prj_manpower_tow_rate` (`unique_id`, `project_id`, `sproject_id`, `created_on`,`created_by`, `status`) VALUES ('$random','$project_id' , '$im', '$created_on','$prsnid','1')";

$sql = mysqli_query($con , $query);

if($sql){

    $nmt = count($_POST['bms_supply']);
    for ($i=0; $i <$nmt ; $i++) {  

        $bms_supply = $_POST['bms_supply'][$i];
        $bms_supply_desc = $_POST['bms_supply_desc'][$i];
        $bms_supply_alias = $_POST['bms_supply_alias'][$i];
        $bms_supply_ssc = $_POST['bms_supply_ssc'][$i];
        $bms_supply_uom = $_POST['bms_supply_uom'][$i];
        $created_date = $_POST['bms_supply_date'][$i];

        $new_query = "INSERT INTO `prj_bms_supply_mstr_rate`(`bms_supply`, `bms_supply_desc`, `bms_supply_alias`, `bms_supply_ssc`, `bms_supply_uom`, `unique_id`,`created_date`) VALUES ('$bms_supply' , '$bms_supply_desc', '$bms_supply_alias', '$bms_supply_ssc', '$bms_supply_uom', '$random','$created_date')";

        $new_sql = mysqli_query($con, $new_query);
        $last_id = mysqli_insert_id($con); 
        //echo $last_id;
        
     }
    
    $nmt1 = count($_POST['bms_work']);
    for ($j=0; $j <$nmt1 ; $j++) { 
        $bms_work = $_POST['bms_work'][$j];
        $bms_work_desc = $_POST['bms_work_desc'][$j];
        $bms_work_alias = $_POST['bms_work_alias'][$j];
        $bms_work_ssc = $_POST['bms_work_ssc'][$j];
        $bms_work_uom = $_POST['bms_work_uom'][$j];
       $created_date = $_POST['bms_work_date'][$j];

       $new_query1 = "INSERT INTO `prj_bms_work_mstr_rate`(`bms_work`, `bms_supply`, `bms_work_desc`, `bms_work_alias`, `bms_work_ssc`, `bms_work_uom`, `unique_id`,`created_date`) VALUES ('$bms_work' , '$last_id', '$bms_work_desc', '$bms_work_alias', '$bms_work_ssc', '$bms_work_uom', '$random','$created_date')";

        $new_sql1 = mysqli_query($con, $new_query1);
    }
}


if($sql) { 
    $msg="Billing Milestone Added Successfully."; 
    $history="-2";
}
}
}
?>

<?php 
if(isset($_POST['upbms_sbmt'])) // Update query
{

    $project_id = $_POST['project_id'];
    $created_on = date('Y-m-d H:i:s');
    $random = $_POST['unq'];
    $id = $_GET['id'];

    $spj = count($_POST['sproject_id']);

    for($n = 0; $n < $spj; $n++){

        $spjd[] = $_POST['sproject_id'][$n];
        //print_r($spjd);
        //exit();
    }

    $im = implode(",",$spjd);

    $up = "UPDATE `prj_manpower_tow_rate` SET `unique_id`='$random', `project_id`='$project_id', `sproject_id`='$im', `created_on`='$created_on' WHERE `id`=".$id;
    $upsql = mysqli_query($con , $up);

    $unqi = mysqli_query($con,"SELECT unique_id FROM `prj_manpower_tow_rate` WHERE id ='$id' ");
    $new_id = mysqli_fetch_object($unqi);
    $ftchid = $new_id->unique_id;

    if($upsql){

        //$delete1 = mysqli_query($con, "DELETE FROM `prj_bms_supply_mstr_rate` WHERE `unique_id` = $ftchid");
       // $delete2 = mysqli_query($con, "DELETE FROM `prj_bms_work_mstr_rate` WHERE `unique_id` = $ftchid");

        $nmt = count($_POST['bms_supply']);
        for ($i=0; $i <$nmt ; $i++) {  

            $bms_supply = $_POST['bms_supply'][$i];
            $bms_supply_id = $_POST['bms_supply_id'][$i];
            $bms_supply_desc = $_POST['bms_supply_desc'][$i];
            $bms_supply_alias = $_POST['bms_supply_alias'][$i];
            $bms_supply_ssc = $_POST['bms_supply_ssc'][$i];
            $bms_supply_uom = $_POST['bms_supply_uom'][$i];
            $sid = $_POST['sid'][$i];
           if($sid!=""){

           mysqli_query($con , "UPDATE `prj_bms_supply_mstr_rate` SET `bms_supply`='$bms_supply', `bms_supply_desc`='$bms_supply_desc',`bms_supply_alias`='$bms_supply_alias',`bms_supply_ssc`='$bms_supply_ssc',`bms_supply_uom`='$bms_supply_uom',`created_on`='$created_on' WHERE `id`='$sid'");
           }else{

          $new_query = "INSERT INTO `prj_bms_supply_mstr_rate`(`bms_supply`, `id`, `bms_supply_desc`, `bms_supply_alias`, `bms_supply_ssc`, `bms_supply_uom`, `unique_id`) VALUES ('$bms_supply' , '$bms_supply_id', '$bms_supply_desc', '$bms_supply_alias', '$bms_supply_ssc', '$bms_supply_uom', '$random')";

           $new_sql = mysqli_query($con, $new_query);
        }
     }


        $last_id = mysqli_insert_id($con);
        //echo $last_id;
        $nmt1 = count($_POST['bms_work']);
        for ($j=0; $j <$nmt1 ; $j++) {  

            $bms_work = $_POST['bms_work'][$j];
            $bms_work_id = $_POST['bms_work_id'][$j];
            $bms_work_desc = $_POST['bms_work_desc'][$j];
            $bms_work_alias = $_POST['bms_work_alias'][$j];
            $bms_work_ssc = $_POST['bms_work_ssc'][$j];
            $bms_work_uom = $_POST['bms_work_uom'][$j];
            $wid = $_POST['wid'][$j];
            if($wid!=""){

     mysqli_query($con , "UPDATE `prj_bms_work_mstr_rate` SET `bms_work`='$bms_work', `bms_work_desc`='$bms_work_desc',`bms_work_alias`='$bms_work_alias',`bms_work_ssc`='$bms_work_ssc',`bms_work_uom`='$bms_work_uom',`created_on`='$created_on' WHERE `id`='$wid'");

            }else{

               

           $new_query1 = "INSERT INTO `prj_bms_work_mstr_rate`(`bms_work`, `id`, `bms_work_desc`, `bms_work_alias`, `bms_work_ssc`, `bms_work_uom`, `unique_id`) VALUES ('$bms_work' , '$bms_work_id', '$bms_work_desc', '$bms_work_alias', '$bms_work_ssc', '$bms_work_uom', '$random')";

            $new_sql1 = mysqli_query($con, $new_query1);
        }
    }

    if($upsql) { 
        $msg="Billing Milestone Updated Successfully."; 
        $history="-2";
    }

    if($new_sql){

        mysqli_query($con,"UPDATE `prj_manpower_tow_rate` SET `first_stage_aprrove`='0', `sec_stage_approve`='0' WHERE `id`=".$id);
    }
     if($new_sql1){

        mysqli_query($con,"UPDATE `prj_manpower_tow_rate` SET `first_stage_aprrove`='0', `sec_stage_approve`='0' WHERE `id`=".$id); 
    }

}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_manpower_tow_rate` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Billing Milestone :"; } else { echo "Add Rate contract Billing Milestone :" ;} ?> : Suryam Group</title>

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
        <script src="../js/jquery-3.2.1.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <link rel="stylesheet" href="../project/panel/chosen/chosen.css">
        
        <link rel="shortcut icon" href="../images/favicon.png" />

        <!-- SELECTIZE CDNs -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- SELECTIZE CDNs -->
<style>
    .form-control {
    display: block;
    width: 110% !important;
</style>

<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>


<script>
    // Form Validation
    $(document).ready(function(){
        
    $("#bms_sbmt").click(function(){
        
    var project_id = $("#project_id").val();
    var spjct_id = $("#sproject_id").val();
    var bms_supply = $("#bms_supply").val();
    var bms_supply_desc = $("#bms_supply_desc").val();
    var bms_supply_alias = $("#bms_supply_alias").val();
    var bms_work = $("#bms_work").val();
    var bms_work_desc = $("#bms_work_desc").val();
    var bms_work_alias = $("#bms_work_alias").val();

    // Checking for Blank Fields.

    if(project_id ==''){
    $('#project_id').css("border","2px solid #ec1313");
    alert("Select Project");
    $('#project_id').focus();
    return false;
    }
    else if( spjct_id ==''){
        $('#project_id').css("border","1px solid #D3D3D3");
        $('#sproject_id').css("border","2px solid #ec1313");
        alert("Select Sub Project");
        $('#sproject_id').focus();
        return false;
    }
    else if( bms_supply ==''){
        $('#project_id,#sproject_id').css("border","1px solid #D3D3D3");
        $('#bms_supply').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Supply");
        $('#bms_supply').focus();
        return false;
    }
    else if( bms_supply_desc ==''){
        alert(bms_supply);
        $('#project_id,#sproject_id,#bms_supply').css("border","1px solid #D3D3D3");
        $('#bms_supply_desc').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Description");
        $('#bms_supply_desc').focus();
        return false;
    }
    else if( bms_supply_alias ==''){
        $('#project_id,#sproject_id,#bms_supply,#bms_supply_desc').css("border","1px solid #D3D3D3");
        $('#bms_supply_alias').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Alias");
        $('#bms_supply_alias').focus();
        return false;
    }
    else if( bms_work ==''){
        $('#project_id,#sproject_id,#bms_supply,#bms_supply_desc,#bms_supply_alias').css("border","1px solid #D3D3D3");
        $('#bms_work').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Work");
        $('#bms_work').focus();
        return false;
    }
    else if( bms_work_desc ==''){
      
        $('#project_id,#sproject_id,#bms_supply,#bms_supply_desc,#bms_supply_alias,#bms_work').css("border","1px solid #D3D3D3");
        $('#bms_work_desc').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Description");
        $('#bms_work_desc').focus();
        return false;
    }
    else if( bms_work_alias ==''){
        
      
        $('#project_id,#sproject_id,#bms_supply,#bms_supply_desc,#bms_supply_alias,#bms_work,#bms_work_desc').css("border","1px solid #D3D3D3");
        $('#bms_work_alias').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Alias");
        $('#bms_work_alias').focus();
        return false;
    }
    
    else {
        return true;
    }

    });
    });

</script>

<script>
    $(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".bms_supply"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   <?php if(isset($_GET['id'])) // Fetch query w.r.t `id` 
     {
    ?>
    var x = $("#conts").val(); //initlal text box count
    <?php
    }else{
   ?>
    var x = 1;
   <?php
    }
   ?>
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 appendv"><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'S" required readonly></div></div><div class="col-lg-2"><div class="form-group"><textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off" required></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off" required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_supply_date[]" id="bms_supply_date" autocomplete="off" value="<?=$date;?>" readonly></div></div><button id="remove_fieldv" style="margin-left:10px;" class="btn btn-danger btn-xs remove_fieldv">X</button></div>');
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }
    });
   
    $(wrapper).on("click","#remove_fieldv", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.appendv').remove(); x--;
    });
});
    
</script>

<script>
    $(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".bms_work"); //Fields wrapper
    var add_button      = $(".addp"); //Add button ID
   
  <?php if(isset($_GET['id'])) // Fetch query w.r.t `id` 
     {
    ?>
    var x = $("#contw").val(); //initlal text box count
    <?php
    }else{
   ?>
    var x = 1;
   <?php  
    }
   ?> //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 appendp"><div class="col-lg-2"><div class="form-group"> <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'W" required readonly></div></div><div class="col-lg-2"><div class="form-group"><textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_work_ssc[]" id="bms_work_ssc" placeholder="Enter SAC Code" autocomplete="off" required></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control" name="bms_work_uom[]" id="bms_work_uom" placeholder="Enter UOM" autocomplete="off" required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_work_date[]" id="bms_work_date" autocomplete="off" value="<?=$date;?>" readonly></div></div><button style="margin-left:10px;" id="remove_fieldp" class="btn btn-danger btn-xs remove_fieldp">X</button></div>');
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }
    });
   
    $(wrapper).on("click","#remove_fieldp", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.appendp').remove(); x--;
    });
});
    
</script>

<script>
    $(document).ready(function () {
        $('#project_id').selectize({
            sortField: 'text'
        });
    });
</script>

<script>
    $(document).ready(function() {
      $("#project_id").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"get_sub_project.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#spnm").html(resp);
            }
          });
        } else {
          $("#spnm").html("<option value=''>------- Select --------</option>");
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
                    <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Billing Milestone :"; } else { echo "Add Rate contract Billing Milestone :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick='javascript:location.href="mngtow_ratecont.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                </span>                 
                <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
                <?php if(isset($msgs)) { echo "<b style=color:#FF0000;>".$msgs."</b>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                

                <fieldset style="margin-top: 20px;">
                    <legend><h5><b>Supply</b></h5></legend>
                    <div class="bms_supply">
                        <?php if(!isset($_GET['id'])){ ?>
                        <div class="col-lg-12">
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="bms_supply">BMS Name</label>
                                    <input type="text" class="form-control" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="BM1S" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_desc">Description</label>
                                    <textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_alias">Alias</label>
                                    <input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_ssc">HSN Code</label>
                                    <input type="text" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-1">
                                <div class="form-group">
                                    <label for="bms_uom">UOM</label>
                                    <input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_uom">DT.& TIME</label>
                                    <input type="text" class="form-control" name="bms_supply_date[]" id="bms_supply_date"  autocomplete="off" value="<?=$date;?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-1" style="margin-top: 8px;">
                                <div class="form-group"><br>
                                    <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                </div><br>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if(isset($_GET['id'])){ ?>
                        <div class="col-lg-1" style="margin-top: 8px;">
                            <div class="form-group"><br>
                                <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                            </div><br>
                        </div>
                        <?php
                            $uni_id = $_GET['id'];
                            $plan_add = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow_rate` x, `prj_bms_supply_mstr_rate` y WHERE x.`id` = $uni_id AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
                            $m = 1;
                            $cntplan = mysqli_num_rows($plan_add);
                            }
                            ?>
                             <input type="hidden" id="conts" value="<?=$cntplan;?>">
                            <?php
                            if (isset($_GET['id'])){for ($i=0; $i<$cntplan; $i++) {
                                $fetchplan = mysqli_fetch_object($plan_add); 
                           ?>
                       

                        <div class="col-lg-12 appendv">
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_supply">BMS Name</label>
                                    <input type="text" class="form-control" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchplan->bms_supply; ?>" readonly>

                                    <input type="hidden" class="form-control" name="bms_supply_id[]" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchplan->id; ?>">
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_desc">Description</label>
                                    <textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off"  <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?> ><?php echo $fetchplan->bms_supply_desc; ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_alias">Alias</label>
                                    <input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" value="<?php echo $fetchplan->bms_supply_alias; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_ssc">HSN Code</label>
                                    <input type="text" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off" value="<?php echo $fetchplan->bms_supply_ssc; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                </div>
                            </div>
                            
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_uom">UOM</label>
                                    <input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off" value="<?php echo $fetchplan->bms_supply_uom; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_uom">Status</label><br>
                                    
                                    <input type="hidden" name="sid[]" value="<?=$fetchplan->id?>">
                                   <?php if($fetchplan->first_stage_aprrove == '1' && $fetchplan->sec_stage_approve == '1'){
                                              echo "<b style='color:green;'>Approved</b>";
                                            }
                                              if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){
                                              echo "<b style='color:orange;'>Recheck</b>";
                                            }
                                            if($fetchplan->first_stage_aprrove == '0' && $fetchplan->sec_stage_approve == '0'){
                                              echo "<b style='color:orange;'>Pending</b>";
                                            }
                                             if($fetchplan->first_stage_aprrove == '1' && $fetchplan->sec_stage_approve == '0'){
                                              echo "<b style='color:orange;'>PASSED</b>";
                                            }
                                            if($fetchplan->first_stage_aprrove == '3' || $fetchplan->sec_stage_approve == '3'){
                                              echo "<b style='color:red;'>Rejected </b>";
                                    }
                                    ?>
                                </div>
                            </div>
                            <?php if($m>1) { ?>
                                <!-- <button id="remove_fieldv" class="btn btn-xs btn-danger remove_fieldv" style="margin-top: 25px;">X</button> -->
                            <?php } ?>
                        </div>

                    <?php $m++; } } ?>

                    </div> 
                </fieldset>

                <fieldset>
                    <legend><h5><b>Work</b></h5></legend>
                    <div class="bms_work">
                        <?php if(!isset($_GET['id'])){ ?>
                        <div class="col-lg-12">
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="bms_work">BMS Name</label>
                                    <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete='off' value="BM1W" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="bms_desc">Description</label>
                                    <textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="bms_alias">Alias</label>
                                    <input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete='off'>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_ssc">SAC Code</label>
                                    <input type="text" class="form-control" name="bms_work_ssc[]" id="bms_work_ssc" placeholder="Enter SAC Code" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-1">
                                <div class="form-group">
                                    <label for="bms_uom">UOM</label>
                                    <input type="text" class="form-control" name="bms_work_uom[]" id="bms_work_uom" placeholder="Enter UOM" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_uom">DT.& TIME</label>
                                    <input type="text" class="form-control" name="bms_work_date[]" id="bms_work_date"  autocomplete="off" value="<?=$date;?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-1" style="margin-top: 8px;">
                                <div class="form-group"><br>
                                    <button id="addrem" class="btn btn-primary btn-xs addp">+</button>
                                </div><br>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if(isset($_GET['id'])){ ?>
                            <div class="col-lg-1" style="margin-top: 8px;">
                                <div class="form-group"><br>
                                    <button id="addrem" class="btn btn-primary btn-xs addp">+</button>
                                </div><br>
                            </div>
                            <?php
                                $uni_id = $_GET['id'];
                                $plan_chng = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow_rate` x, `prj_bms_work_mstr_rate` y WHERE x.`id` = $uni_id AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
                                $m = 1;
                                $cntchng = mysqli_num_rows($plan_chng);
                                }
                                ?>
                                 <input type="hidden" id="contw" value="<?=$cntchng;?>">
                                <?php
                                if (isset($_GET['id'])){for ($i=0; $i<$cntchng; $i++) {
                                    $fetchchng = mysqli_fetch_object($plan_chng);
                                ?>

                        <div class="col-lg-12 appendp">
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_work">BMS Name</label>
                                    <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchchng->bms_work; ?>" readonly>

                                    <input type="hidden" class="form-control" name="bms_work_id[]" id="bms_work_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchchng->id; ?>" <?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_desc">Description</label>
                                    <textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off" <?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>><?php echo $fetchchng->bms_work_desc; ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_alias">Alias</label>
                                    <input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete="off" value="<?php echo $fetchchng->bms_work_alias; ?>" <?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_ssc">SAC Code</label>
                                    <input type="text" class="form-control" name="bms_work_ssc[]" id="bms_work_ssc" placeholder="Enter SAC Code" autocomplete="off" value="<?php echo $fetchchng->bms_work_ssc; ?>" <?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_uom">UOM</label>
                                    <input type="text" class="form-control" name="bms_work_uom[]" id="bms_work_uom" placeholder="Enter UOM" autocomplete="off" value="<?php echo $fetchchng->bms_work_uom; ?>"<?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                </div>
                            </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="bms_uom">Status</label><br>
                                  <input type="hidden" name="wid[]" value="<?=$fetchchng->id?>">
                                   <?php 
                                   if($fetchchng->first_stage_aprrove == '1' && $fetchchng->sec_stage_approve == '1'){
                                              echo "<b style='color:green;'>Approved</b>";
                                            }
                                              if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){
                                              echo "<b style='color:orange;'>Recheck</b>";
                                            }
                                            if($fetchchng->first_stage_aprrove == '0' && $fetchchng->sec_stage_approve == '0'){
                                              echo "<b style='color:orange;'>Pending</b>";
                                            }
                                             if($fetchchng->first_stage_aprrove == '1' && $fetchchng->sec_stage_approve == '0'){
                                              echo "<b style='color:orange;'>PASSED</b>";
                                            }
                                            if($fetchchng->first_stage_aprrove == '3' || $fetchchng->sec_stage_approve == '3'){
                                              echo "<b style='color:red;'>Rejected </b>";
                                    }
                                    ?>
                                </div>
                            </div>
                            <?php if($m > 1) { ?>
                                <!-- <button id="remove_fieldp" class="btn btn-xs btn-danger remove_fieldp" style="margin-top: 25px;">X</button> -->
                            <?php } ?>
                        </div>

                        <?php $m++; } } ?>
                    </div> 
                </fieldset>

                <div class="col-lg-12">
                    <div class="form-group">
                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upbms_sbmt"; } else { echo "bms_sbmt" ;} ?>" id="bms_sbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                    </div>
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

        <script src="../project/panel/chosen/chosen.jquery.js" type="text/javascript"></script>
<!-- init.js called after the DOM load -->
<script src="../project/panel/chosen/init.js" type="text/javascript" charset="utf-8"></script>

    </body>
</html>
