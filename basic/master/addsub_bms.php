<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); 
error_reporting(0);
$re_id = $_GET['id'];
?>

<!-- 
::Page Nomenclature::o

# Module Name: Project Module <Module name for which is it used>
# Page Name: addsub_bms.php <self page name>
# About Page: This page is used to assign SUB BMS for each Main BMS.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-07-20

# Modification By: Jyotirani Panda
# Modification Date: 2022-08-16

# Linked Page(s): 
# Database Tables: prj_sub_bms

-->

<?php

if(isset($_GET['supply_id'])){
  $bm_id = $_GET['supply_id'];
   $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr` WHERE `id` = $bm_id");
    $ftch_bm = mysqli_fetch_object($bms);

     $get_res = $ftch_bm->bms_supply;
   }if(isset($_GET['work_id'])){
    $bm_id = $_GET['work_id'];
     $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr` WHERE `id` = $bm_id");
     $ftch_bm = mysqli_fetch_object($bms);
      $get_res = $ftch_bm->bms_work;
   }
   
  if(isset($_GET['edit_supply_id'])){
  $bm_id = $_GET['edit_supply_id'];
  $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr` WHERE `id` = $bm_id");
  $ftch_bm = mysqli_fetch_object($bms);
   $get_res = $ftch_bm->bms_supply;
  }if(isset($_GET['edit_work_id'])){
    $bm_id = $_GET['edit_work_id'];
    $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr` WHERE `id` = $bm_id");
   $ftch_bm = mysqli_fetch_object($bms);
    $get_res = $ftch_bm->bms_work;
 }

                                  
$history="-1";
if(isset($_POST['bms_sbmt'])) // Add query
{
 
 $project_id = $_POST['project_id'];
 $type = $_POST['bms_type'];
 $created_on = date('Y-m-d H:i:s');
 $random = rand(100000,999999); 

 if(isset($_GET['supply_id'])){
    $main_bms_id = $_GET['supply_id'];
 }else{
    $main_bms_id = $_GET['work_id'];
 }

$spj = count($_POST['sproject_id']);
 for($n = 0; $n < $spj; $n++){
    $spjd[] = $_POST['sproject_id'][$n];
 }

$im = implode(",",$spjd);
  if($im == '0'){

    $im = '';
   }else{
    $im;

   }

$nmt = count($_POST['sub_bms']);

for ($i=0; $i <$nmt ; $i++) {  

    $sub_bms = mysqli_real_escape_string($con,$_POST['sub_bms'][$i]);
    $sub_bms_alias = mysqli_real_escape_string($con,$_POST['sub_bms_alias'][$i]);
    $code = mysqli_real_escape_string($con,$_POST['code'][$i]);
    $uom = mysqli_real_escape_string($con,$_POST['uom'][$i]);

    $new_query = "INSERT INTO `prj_sub_bms` (`sub_bms`, `alias_name`, `code`, `uom`, `bms_type`, `main_bms_id`, `project_id`, `sproject_id`, `unique_id`, `created_on`) VALUES ('$sub_bms' , '$sub_bms_alias', '$code', '$uom',  '$type', '$main_bms_id', '$project_id', '$im', '$random', '$created_on')";

    $new_sql = mysqli_query($con, $new_query);
}

    //$last_id = mysqli_insert_id($con);
    //echo $last_id;


if($new_sql) { 
    $msg="Sub Billing Milestone Added Successfully."; 

      mysqli_query($con,"UPDATE `prj_manpower_tow` SET `sub_first_stage_aprrove`='0', `sub_sec_stage_approve`='0' WHERE project_id = '$project_id' AND  sproject_id ='$im'");
    $history="-2";?>

      <script>location.href="vw_subbms.php?vid=<?=$re_id?>&msg=add"</script> <?php
}
}
?>

<?php 
if(isset($_POST['upbms_sbmt'])) // Add query
    {
        if(isset($_GET['edit_supply_id'])){
            $ed = $_GET['edit_supply_id'];
            $tp = 'Supply';
        }if(isset($_GET['edit_work_id'])){
            $ed = $_GET['edit_work_id'];
            $tp = 'Work';
        }
     //$delete1 = mysqli_query($con, "DELETE FROM `prj_sub_bms` WHERE `main_bms_id` = $ed AND bms_type = '$tp'");
     $project_id = $_POST['project_id'];
     $type = $_POST['bms_type'];
     $created_on = date('Y-m-d H:i:s');
     $random = rand(100000,999999); 

     if(isset($_GET['edit_supply_id'])){
        $main_bms_id = $_GET['edit_supply_id'];
     }else{
        $main_bms_id = $_GET['edit_work_id'];
     }

     $spj = count($_POST['sproject_id']);
 for($n = 0; $n < $spj; $n++){
    $spjd[] = $_POST['sproject_id'][$n];
 }

   $im = implode(",",$spjd);

   if($im == '0'){

    $im = '';
   }else{
    $im;

   }

    $nmt = count($_POST['sub_bms']);
    for ($i=0; $i <$nmt ; $i++) {  

        $sub_bms = mysqli_real_escape_string($con,$_POST['sub_bms'][$i]);
        $sub_bms_alias = mysqli_real_escape_string($con,$_POST['sub_bms_alias'][$i]);
        $code = mysqli_real_escape_string($con,$_POST['code'][$i]);
        $uom = mysqli_real_escape_string($con,$_POST['uom'][$i]);
        $sub_bms_id = mysqli_real_escape_string($con,$_POST['sub_bms_id'][$i]);
        $uid = mysqli_real_escape_string($con,$_POST['uid'][$i]);


    if($uid!=""){

          $new_sql =  mysqli_query($con , "UPDATE `prj_sub_bms` SET `sub_bms`='$sub_bms', `alias_name`='$sub_bms_alias',`code`='$code',`uom`='$uom',`bms_type`='$type',`main_bms_id`='$main_bms_id',`project_id`='$project_id',`sproject_id`='$im',`unique_id`='$random',`created_on`='$created_on' WHERE `id`='$uid'");
           }else{

      $new_query = "INSERT INTO `prj_sub_bms` (`sub_bms`, `alias_name`, `code`, `uom`, `bms_type`, `main_bms_id`, `project_id`, `sproject_id`, `unique_id`, `created_on`) VALUES ('$sub_bms', '$sub_bms_alias' ,  '$code', '$uom', '$type', '$main_bms_id', '$project_id', '$im', '$random', '$created_on')";

        $new_sql = mysqli_query($con, $new_query);
        }
     
        }

        //$last_id = mysqli_insert_id($con);
        //echo $last

    if($new_sql) { 

        $msg="Sub Billing Milestone Updated Successfully.";
       

         mysqli_query($con,"UPDATE `prj_manpower_tow` SET `sub_first_stage_aprrove`='0', `sub_sec_stage_approve`='0' WHERE project_id = '$project_id' AND  sproject_id ='$im'");
        $history="-2";?>

        <script>location.href="vw_subbms.php?vid=<?=$re_id?>&msg=update"</script> 
<?php
    }
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_manpower_tow` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['edit_supply_id']) || isset($_GET['edit_work_id'])) { echo "Update Sub Billing Milestone :"; } else { echo "Add Sub Billing Milestone :" ;} ?> : Suryam Group</title>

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

            <link rel="stylesheet" href="../project/panel/chosen/chosen.css">
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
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
    	
    var sub_bms = $("#sub_bms").val();

    var counts = $("#counts").val();
    var countw = $("#countw").val();
   

    <?php if((isset($_GET['work_id'])) || (isset($_GET['edit_work_id']))) // Fetch query w.r.t `id` 
     {
    ?>
    var sup_cost = $("#supply_cost").val();
    <?php
    }else{
   ?>
  var sup_cost ='Yes';
   <?php  
    }
   ?> 


    // Checking for Blank Fields.

    if(sub_bms ==''){
    $('#sub_bms').css("border","2px solid #ec1313");
    alert("Enter Sub BMS");
    $('#sub_bms').focus();
    return false;
    }
    else if(sup_cost =='No' && counts!=countw){

        alert("work should be same with supply");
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
    var add_button      = $(".addv"); 

    var subbms          = "<?php  echo substr("$get_res",0,4);   ?>"; //Add button ID
  <?php if((isset($_GET['edit_supply_id'])) || (isset($_GET['edit_work_id']))) // Fetch query w.r.t `id` 
     {
    ?>
    var x = $("#contw").val(); //initlal text box count
    <?php
    }else{
   ?>
    var x = 1;
   <?php  
    }
   ?> 
  //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){

         //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 appendv"><?php if(isset($_GET['edit_supply_id']) || isset($_GET['edit_work_id'])) {?><?php } else {?><div class="col-lg-3"></div><?php }?><div class="col-lg-2"><div class="form-group"><input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS" value="'+subbms+''+x +'" required readonly></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias" required></div></div><div class="col-lg-2"><div class="form-group"><input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code" ></div></div><div class="col-lg-1"><div class="form-group"><input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM" ></div></div><button id="remove_fieldv" class="btn btn-danger btn-xs remove_fieldv">X</button></div>');
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }
         $("#countw").val(x);
    });
   
    $(wrapper).on("click","#remove_fieldv", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.appendv').remove(); x--;
         $("#countw").val(x);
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
                        <h4 class="page-header"><?php if(isset($_GET['edit_supply_id']) || isset($_GET['edit_work_id'])) { echo "Update Sub Billing Milestone :"; } else { echo "Add Sub Billing Milestone :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:history.go(<?php echo $history;?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
			<form name="form" method="post" class="forms-sample">
				<fieldset style="margin-top: 20px;">
                    <legend><h5><b>&nbsp;</b></h5></legend>
    				<div class="col-lg-12">
                        <div class="col-lg-3">             
                            <div class="form-group">
                                <label for="project_name">Project Name</label>
                                <?php
                                    if(isset($_GET['supply_id'])){
                                        $pi = $_GET['supply_id'];
                                        $pid = mysqli_query($con,"SELECT y.`project_id`,z.`pname` FROM `prj_bms_supply_mstr` x, `prj_manpower_tow` y, `prj_project` z WHERE x.`id` = $pi AND x.`unique_id` = y.`unique_id` AND y.`project_id` = z.`id` ");
                                        $ftchpr = mysqli_fetch_object($pid);
                                     } if(isset($_GET['work_id'])){
                                        $pi = $_GET['work_id'];
                                        $pid = mysqli_query($con,"SELECT y.`project_id`,z.`pname` FROM `prj_bms_work_mstr` x, `prj_manpower_tow` y, `prj_project` z WHERE x.`id` = $pi AND x.`unique_id` = y.`unique_id` AND y.`project_id` = z.`id` ");
                                        $ftchpr = mysqli_fetch_object($pid);    
                                     } if(isset($_GET['edit_supply_id'])){
                                        $pi = $_GET['edit_supply_id'];
                                        $pid = mysqli_query($con,"SELECT y.`project_id`,z.`pname` FROM `prj_bms_supply_mstr` x, `prj_manpower_tow` y, `prj_project` z WHERE x.`id` = $pi AND x.`unique_id` = y.`unique_id` AND y.`project_id` = z.`id` ");
                                        $ftchpr = mysqli_fetch_object($pid);
                                     }if(isset($_GET['edit_work_id'])){
                                        $pi = $_GET['edit_work_id'];
                                        $pid = mysqli_query($con,"SELECT y.`project_id`,z.`pname` FROM `prj_bms_work_mstr` x, `prj_manpower_tow` y, `prj_project` z WHERE x.`id` = $pi AND x.`unique_id` = y.`unique_id` AND y.`project_id` = z.`id` ");
                                        $ftchpr = mysqli_fetch_object($pid);
                                    }
                                    
                                ?>
                                <input type="text" name="project_name" id="project_name" class="form-control" value="<?php echo $ftchpr->pname; ?>" readonly>
                                <input type="hidden" name="project_id" id="project_id" class="form-control" value="<?php echo $ftchpr->project_id; ?>" readonly>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <?php
                                if(isset($_GET['supply_id'])){
                                    $pi = $_GET['supply_id'];
                                    $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` ,z.`pname` FROM `prj_bms_supply_mstr` x, `prj_manpower_tow` y, `prj_project` z WHERE x.`id` = $pi AND x.`unique_id` = y.`unique_id` AND y.`project_id` = z.`id` ");
                                    $ftchsb = mysqli_fetch_object($subqry);
                                } if(isset($_GET['work_id'])){
                                    $pi = $_GET['work_id'];
                                    $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` ,z.`pname` FROM `prj_bms_work_mstr` x, `prj_manpower_tow` y, `prj_project` z WHERE x.`id` = $pi AND x.`unique_id` = y.`unique_id` AND y.`project_id` = z.`id` ");
                                    $ftchsb = mysqli_fetch_object($subqry);    
                                } if(isset($_GET['edit_supply_id'])){
                                    $pi = $_GET['edit_supply_id'];
                                    $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` ,z.`pname` FROM `prj_bms_supply_mstr` x, `prj_manpower_tow` y, `prj_project` z WHERE x.`id` = $pi AND x.`unique_id` = y.`unique_id` AND y.`project_id` = z.`id` ");
                                    $ftchsb = mysqli_fetch_object($subqry);
                                }if(isset($_GET['edit_work_id'])){
                                    $pi = $_GET['edit_work_id'];
                                    $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` ,z.`pname` FROM `prj_bms_work_mstr` x, `prj_manpower_tow` y, `prj_project` z WHERE x.`id` = $pi AND x.`unique_id` = y.`unique_id` AND y.`project_id` = z.`id` ");
                                    $ftchsb = mysqli_fetch_object($subqry);
                                }
                            ?>

                            
                                <label for="spjct">Sub Project Name</label>
                                <select name="sproject_id[]" id="sproject_id" data-placeholder="Choose a Sub Project..."   class="chosen-select form-control" multiple>
                                    <?php
                                    if(isset($ftchsb->sproject_id)){
                                        $spj = $ftchsb->sproject_id;
                                        $exsp = explode(',',$spj);
                                        $cn  = count($exsp);

                                        for($nt = 0; $nt < $cn; $nt++){
                                            $spq = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$exsp[$nt]' ");
                                            $ftsq = mysqli_fetch_object($spq);
                                            echo "<option value='".$ftsq->id."' selected>".$ftsq->spname."</option>";
                                        }
                                    }

                                    if($ftchsb->sproject_id != ''){
                                            $spp = $ftchsb->sproject_id;
                                        
                                            $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $ftchsb->project_id AND !FIND_IN_SET('$spp') ";
                                            
                                            $res = mysqli_query($con, $sql);

                                            while($row = mysqli_fetch_object($res)) {
                                                echo "<option value='".$row->id."'>".$row->spname."</option>";
                                            }
                                        }else{
                                            $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $ftchsb->project_id ";
                                            
                                            $res = mysqli_query($con, $sql);

                                            while($row = mysqli_fetch_object($res)) {
                                                echo "<option value='".$row->id."'>".$row->spname."</option>";
                                            }
                                        }
                                        
                                        // $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $ftchsb->project_id";
                                        // $res = mysqli_query($con, $sql);

                                        // while($row = mysqli_fetch_object($res)) {
                                        //     echo "<option value='".$row->id."' selected>".$row->spname."</option>";
                                        // }
                                    ?>
                                </select>

                        </div>
                         <div class="col-lg-3">
                        <label for="supply_cost">Supply Cost</label></br>
                        <?php

                         $sql_sup = mysqli_query($con,"SELECT * FROM `prj_manpower_tow` WHERE `id` =".$_GET['id']);    
                         $res_supply = mysqli_fetch_object($sql_sup);  
                         
                        
                        ?>

                         <input type="hidden" name="supply_cost" id="supply_cost" value=<?=$res_supply->suply_cost;?>>
                         <?php echo  $res_supply->suply_cost; ?>
                    </div>  
                    </div> 
                    
				</fieldset> 

                <fieldset style="margin-top: 20px;">
                    <!-- <legend><h5><b>Sub Billing Milestone</b></h5></legend> -->
                    
                        <?php if(!isset($_GET['edit_supply_id']) && !isset($_GET['edit_work_id'])){ ?>
                        <div class="col-lg-12">
                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="bms_supply">Main BMS</label>
                                    <?php
                                        if(isset($_GET['supply_id'])){
                                            $bm_id = $_GET['supply_id'];
                                            $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr` WHERE `id` = $bm_id");
                                            $ftch_bm = mysqli_fetch_object($bms);
                                        }else{
                                            $bm_id = $_GET['work_id'];
                                            $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr` WHERE `id` = $bm_id");
                                            $ftch_bm = mysqli_fetch_object($bms);
                                        }
                                    ?>
                                    <input type="text" class="form-control" name="bms_supply" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>" readonly>

                                    <input type="hidden" class="form-control" name="bms_supply_id" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['supply_id'])){ echo $ftch_bm->id; }else{echo $ftch_bm->id;} ?>" readonly>

                                    <input type="hidden" class="form-control" name="bms_type" id="bms_type" autocomplete="off" value="<?php if(isset($_GET['supply_id'])){ echo "Supply"; }else{echo "Work";} ?>" readonly>
                                </div>
                            </div>
                            <div class="bms_supply">
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="bms_desc">Sub BMS</label>
                                        <input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS" value="<?php if(isset($_GET['supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>1" readonly>

                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="bms_desc">Alias</label>
                                        <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias" required>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="code">Code</label>
                                        <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code" required>
                                    </div>
                                </div>
                                <div class="col-lg-1">
                                    <div class="form-group">
                                        <label for="uom">UOM</label>
                                        <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM" required>
                                    </div>
                                </div>
                                <div class="col-lg-1" style="margin-top: 8px;">
                                    <div class="form-group"><br>
                                        <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                    </div><br>
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if(isset($_GET['edit_supply_id'])){ ?>
                        <div class="col-lg-12">
                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="bms_supply">Main BMS</label>
                                    <?php
                                        if(isset($_GET['edit_supply_id'])){
                                            $bm_id = $_GET['edit_supply_id'];
                                            $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr` WHERE `id` = $bm_id");
                                            $ftch_bm = mysqli_fetch_object($bms);
                                        }else{
                                            $bm_id = $_GET['edit_work_id'];
                                            $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr` WHERE `id` = $bm_id");
                                            $ftch_bm = mysqli_fetch_object($bms);
                                        }
                                    ?>
                                    <input type="text" class="form-control" name="bms_supply" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>" readonly>

                                    <input type="hidden" class="form-control" name="bms_supply_id" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->id; }else{echo $ftch_bm->id;} ?>" readonly>

                                    <input type="hidden" class="form-control" name="bms_type" id="bms_type" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo "Supply"; }else{echo "Work";} ?>" readonly>
                                </div>
                            </div>
                            <div class="bms_supply">
                                <?php if(!isset($_GET['edit_supply_id'])){ ?>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="bms_desc">Sub BMS</label>
                                        <input type="text" name="sub_bms[]" id="sub_bms" class="form-control"  value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>1" placeholder="Enter Sub BMS" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="bms_desc">Alias</label>
                                        <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias">
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="code">Code</label>
                                        <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code">
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="uom">UOM</label>
                                        <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM">
                                    </div>
                                </div>
                                <div class="col-lg-1" style="margin-top: 8px;">
                                    <div class="form-group"><br>
                                        <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                    </div><br>
                                </div>
                                <?php } ?>

                                <?php if(isset($_GET['edit_supply_id'])){ ?>

                                    <div class="col-lg-3" style="margin-top: 8px;">
                                        <div class="form-group"><br>
                                            <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                        </div><br>
                                    </div>

                                    <?php
                                        $uni_id = $_GET['edit_supply_id'];
                                        $plan_add = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `main_bms_id` = $uni_id AND bms_type = 'Supply'");
                                        $n = 1;
                                        $cntplan = mysqli_num_rows($plan_add);
                                        }
                                         ?>
                                 <input type="hidden" id="contw" value="<?=$cntplan;?>">
                                  <?php
                                        if (isset($_GET['edit_supply_id'])){for ($j=0; $j<$cntplan; $j++) {
                                            $fetchplan = mysqli_fetch_object($plan_add); 
                                          

                                    ?>
                                    
                                     <input type="hidden" name="uid[]" value="<?=$fetchplan->id?>">
                                   
                                    <div class="col-lg-12 appendv">
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label for="bms_desc">Sub BMS</label>
                                                <input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS" value="<?php echo $fetchplan->sub_bms; ?>" readonly>
                                                <input type="hidden" name="sub_bms_id[]" id="sub_bms_id" class="form-control" placeholder="Enter Sub BMS" value="<?php echo $fetchplan->id; ?>1">
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="bms_desc">Alias</label>
                                                <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias" value="<?php echo $fetchplan->alias_name; ?>"<?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?> >
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label for="code">Code</label>
                                                <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code" value="<?php echo $fetchplan->code; ?>"<?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?> >
                                            </div>
                                        </div>
                                        <div class="col-lg-1">
                                            <div class="form-group">
                                                <label for="uom">UOM</label>
                                                <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM" value="<?php echo $fetchplan->uom; ?>"<?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?> >
                                            </div>
                                        </div>
                                        <?php if($n>1) { ?>
                                            <!-- <button id="remove_fieldv" class="btn btn-xs btn-danger remove_fieldv" style="margin-top: 25px;">X</button> -->
                                        <?php } ?>
                                    </div>
                                <?php $n++; } ?>
                            </div>
                        </div>
                        <?php } } ?>

                        <?php if(isset($_GET['edit_work_id'])){ ?>
                        <div class="col-lg-12">
                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="bms_supply">Main BMS</label>
                                    <?php
                                        if(isset($_GET['edit_supply_id'])){
                                            $bm_id = $_GET['edit_supply_id'];
                                            $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr` WHERE `id` = $bm_id");
                                            $ftch_bm = mysqli_fetch_object($bms);
                                        }else{
                                            $bm_id = $_GET['edit_work_id'];
                                            $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr` WHERE `id` = $bm_id");
                                            $ftch_bm = mysqli_fetch_object($bms);
                                        }
                                    ?>
                                    <input type="text" class="form-control" name="bms_supply" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>" readonly>

                                    <input type="hidden" class="form-control" name="bms_supply_id" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->id; }else{echo $ftch_bm->id;} ?>" readonly>

                                    <input type="hidden" class="form-control" name="bms_type" id="bms_type" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo "Supply"; }else{echo "Work";} ?>" readonly>
                                </div>
                            </div>
                            <div class="bms_supply">
                                <?php if(!isset($_GET['edit_work_id'])){ ?>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="bms_desc">Sub BMS</label>
                                        <input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS"  value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>1" readonly >
                                          <input type="hidden" name="sub_bms[]" id="sub_bmss" class="form-control" placeholder="Enter Sub BMS"  value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>1" readonly >
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="bms_desc">Alias</label>
                                        <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias">
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="code">Code</label>
                                        <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code">
                                    </div>
                                </div>
                                <div class="col-lg-1">
                                    <div class="form-group">
                                        <label for="uom">UOM</label>
                                        <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM">
                                    </div>
                                </div>
                                <div class="col-lg-1" style="margin-top: 8px;">
                                    <div class="form-group"><br>
                                        <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                    </div><br>
                                </div>
                                <?php } ?>

                                <?php if(isset($_GET['edit_work_id'])){ ?>

                                    <div class="col-lg-3" style="margin-top: 8px;">
                                        <div class="form-group"><br>
                                            <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                        </div><br>
                                    </div>

                                    <?php
                                        $uni_id = $_GET['edit_work_id'];
                                        $plan_add = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `main_bms_id` = $uni_id AND bms_type = 'Work'");
                                        $n = 1;
                                        $cntplan = mysqli_num_rows($plan_add);
                                        }
                                        ?>
                                 <input type="hidden" id="contw" value="<?=$cntplan;?>">
                                  <?php

                                        if (isset($_GET['edit_work_id'])){for ($j=0; $j<$cntplan; $j++) {
                                            $fetchplan = mysqli_fetch_object($plan_add);
                                    ?>

                                       <input type="hidden" name="uid[]" value="<?=$fetchplan->id?>">


                                    <div class="col-lg-12 appendv">
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label for="bms_desc">Sub BMS</label>
                                                <input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS" value="<?php echo $fetchplan->sub_bms; ?>" readonly>
                                                <input type="hidden" name="sub_bms_id[]" id="sub_bms_id" class="form-control" placeholder="Enter Sub BMS" value="<?php echo $fetchplan->id?>1" >
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="bms_desc">Alias</label>
                                                <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias" value="<?php echo $fetchplan->alias_name; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?> >
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label for="code">Code</label>
                                                <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code" value="<?php echo $fetchplan->code; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?> >
                                            </div>
                                        </div>
                                        <div class="col-lg-1">
                                            <div class="form-group">
                                                <label for="uom">UOM</label>
                                                <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM" value="<?php echo $fetchplan->uom; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?> >
                                            </div>
                                        </div>
                                        <?php if($n>1) { ?>
                                            <!-- <button id="remove_fieldv" class="btn btn-xs btn-danger remove_fieldv" style="margin-top: 25px;">X</button> -->
                                        <?php } ?>
                                    </div>
                                <?php $n++; } ?>
                            </div>
                        </div>
                        <?php } } ?>

                        <?php 
                        $get_result = mysqli_query($con,"SELECT count(main_bms_id) as tot FROM  prj_sub_bms where bms_type='Supply' and  main_bms_id =".$_GET['sup']);

                            $restot = mysqli_fetch_object($get_result);
                            $get_tot = $restot->tot;
                        ?>
                        <input type="hidden" id="counts" value="<?php if(isset($_GET['sup'])){ echo $get_tot; } ?>">
                    <input type="hidden" id="countw" value="<?php if(isset($_GET['edit_work_id'])){ echo $cntplan; } else { echo "1" ;}?>">
                     
                </fieldset>

                <div class="col-lg-12">
                    <div class="form-group">
                        <?php if(isset($_GET['edit_supply_id']) || isset($_GET['supply_id'])){ ?>
                            <input type="submit" name="<?php if(isset($_GET['edit_supply_id'])) { echo "upbms_sbmt"; } else { echo "bms_sbmt" ;} ?>" id="bms_sbmt" value="<?php if(isset($_GET['edit_supply_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                        <?php } ?>
                        <?php if(isset($_GET['edit_work_id']) || isset($_GET['work_id'])){ ?>
                            <input type="submit" name="<?php if(isset($_GET['edit_work_id'])) { echo "upbms_sbmt"; } else { echo "bms_sbmt" ;} ?>" id="bms_sbmt" value="<?php if(isset($_GET['edit_work_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                        <?php } ?>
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
