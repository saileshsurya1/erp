<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['bms_sbmt'])) // Add query
{
 
 $project_id = $_POST['project_id'];
 $created_on = date('Y-m-d H:i:s');
 $random = rand(100000,999999); 


$query="INSERT INTO `prj_manpower_tow` (`unique_id`, `project_id`, `created_on`, `status`) VALUES ('$random', '$project_id' , '$created_on', '1')";

$sql = mysqli_query($con , $query);

if($sql){

    $nmt = count($_POST['bms_supply']);
    for ($i=0; $i <$nmt ; $i++) {  

        $bms_supply = $_POST['bms_supply'][$i];
        $bms_supply_desc = $_POST['bms_supply_desc'][$i];
        $bms_supply_alias = $_POST['bms_supply_alias'][$i];

        $new_query = "INSERT INTO `prj_bms_supply_mstr` (`bms_supply`, `bms_supply_desc`, `bms_supply_alias`, `unique_id`) VALUES ('$bms_supply' , '$bms_supply_desc', '$bms_supply_alias', '$random')";

        $new_sql = mysqli_query($con, $new_query);
        $last_id = mysqli_insert_id($con); 
        echo $last_id;
        
    }

    
    
    $nmt1 = count($_POST['bms_work']);
    for ($j=0; $j <$nmt1 ; $j++) { 
        $bms_work = $_POST['bms_work'][$j];
        $bms_work_desc = $_POST['bms_work_desc'][$j];
        $bms_work_alias = $_POST['bms_work_alias'][$j];

        $new_query1 = "INSERT INTO `prj_bms_work_mstr` (`bms_work`, `bms_supply`, `bms_work_desc`, `bms_work_alias`, `unique_id`) VALUES ('$bms_work' , '$last_id', '$bms_work_desc', '$bms_work_alias', '$random')";

        $new_sql1 = mysqli_query($con, $new_query1);
    }
}

if($sql) { 
    $msg="Billing Milestone Added Successfully."; 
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

    $up = "UPDATE `prj_manpower_tow` SET `unique_id`='$random', `project_id`='$project_id', `created_on`='$created_on' WHERE `id`=".$id;
    $upsql = mysqli_query($con , $up);

    $unqi = mysqli_query($con,"SELECT unique_id FROM `prj_manpower_tow` WHERE id = $id ");
    $new_id = mysqli_fetch_object($unqi);
    $ftchid = $new_id->unique_id;

    if($upsql){

        $delete1 = mysqli_query($con, "DELETE FROM `prj_bms_supply_mstr` WHERE `unique_id` = $ftchid");
        $delete2 = mysqli_query($con, "DELETE FROM `prj_bms_work_mstr` WHERE `unique_id` = $ftchid");

        $nmt = count($_POST['bms_supply']);
        for ($i=0; $i <$nmt ; $i++) {  

            $bms_supply = $_POST['bms_supply'][$i];
            $bms_supply_id = $_POST['bms_supply_id'][$i];
            $bms_supply_desc = $_POST['bms_supply_desc'][$i];
            $bms_supply_alias = $_POST['bms_supply_alias'][$i];

            $new_query = "INSERT INTO `prj_bms_supply_mstr` (`bms_supply`, `id`, `bms_supply_desc`, `bms_supply_alias`, `unique_id`) VALUES ('$bms_supply' , '$bms_supply_id', '$bms_supply_desc', '$bms_supply_alias', '$random')";

            $new_sql = mysqli_query($con, $new_query);
        }

        $last_id = mysqli_insert_id($con);
        //echo $last_id;
        $nmt1 = count($_POST['bms_work']);
        for ($j=0; $j <$nmt1 ; $j++) {  

            $bms_work = $_POST['bms_work'][$j];
            $bms_work_id = $_POST['bms_work_id'][$j];
            $bms_work_desc = $_POST['bms_work_desc'][$j];
            $bms_work_alias = $_POST['bms_work_alias'][$j];

            $new_query1 = "INSERT INTO `prj_bms_work_mstr` (`bms_work`, `id`, `bms_work_desc`, `bms_work_alias`, `unique_id`) VALUES ('$bms_work' , '$bms_work_id', '$bms_work_desc', '$bms_work_alias', '$random')";

            $new_sql1 = mysqli_query($con, $new_query1);
        }
    }



    if($upsql) { 
        $msg="Billing Milestone Updated Successfully."; 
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
       
        <title><?php if(isset($_GET['id'])) { echo "Update Billing Milestone :"; } else { echo "Add Billing Milestone :" ;} ?> : Suryam Group</title>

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
    	
    var project_id = $("#project_id").val();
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
    else if( bms_supply ==''){
        $('#project_id').css("border","1px solid #D3D3D3");
        $('#bms_supply').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Supply");
        $('#bms_supply').focus();
        return false;
    }
    else if( bms_supply_desc ==''){
        alert(bms_supply);
        $('#project_id,#bms_supply').css("border","1px solid #D3D3D3");
        $('#bms_supply_desc').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Description");
        $('#bms_supply_desc').focus();
        return false;
    }
    else if( bms_supply_alias ==''){
        $('#project_id,#bms_supply,#bms_supply_desc').css("border","1px solid #D3D3D3");
        $('#bms_supply_alias').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Alias");
        $('#bms_supply_alias').focus();
        return false;
    }
    else if( bms_work ==''){
        $('#project_id,#bms_supply,#bms_supply_desc,#bms_supply_alias').css("border","1px solid #D3D3D3");
        $('#bms_work').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Work");
        $('#bms_work').focus();
        return false;
    }
    else if( bms_work_desc ==''){
      
        $('#project_id,#bms_supply,#bms_supply_desc,#bms_supply_alias,#bms_work').css("border","1px solid #D3D3D3");
        $('#bms_work_desc').css("border","2px solid #ec1313");
        alert("Enter Billing Milestone Description");
        $('#bms_work_desc').focus();
        return false;
    }
    else if( bms_work_alias ==''){
        
      
        $('#project_id,#bms_supply,#bms_supply_desc,#bms_supply_alias,#bms_work,#bms_work_desc').css("border","1px solid #D3D3D3");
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
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 appendv"><div class="col-lg-3"><div class="form-group"><input type="text" class="form-control" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" required></div></div><div class="col-lg-3"><div class="form-group"><textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-3"><div class="form-group"><input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><button id="remove_fieldv" class="btn btn-danger btn-xs remove_fieldv">X</button></div>');
          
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
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 appendp"><div class="col-lg-3"><div class="form-group"> <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete="off" required></div></div><div class="col-lg-3"><div class="form-group"><textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-3"><div class="form-group"><input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><button id="remove_fieldp" class="btn btn-danger btn-xs remove_fieldp">X</button></div>');
          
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Billing Milestone :"; } else { echo "Add Billing Milestone :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngtow.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset style="margin-top: 20px;">
                    <legend><h5><b>&nbsp;</b></h5></legend>
    				<div class="col-lg-12">
                        <div class="col-lg-3">
                        <?php
                            $sels = "SELECT * from prj_project WHERE status= '1'";
                            $ress = mysqli_query($con,$sels); 
                        ?>              
                            <div class="form-group">
                                <label for="project_name">Project Name</label>
                                <select name="project_id" id="project_id" class="form-control" <?php if(isset($_GET['id'])){echo 'readonly';} ?>>
                                    <?php
                                        if(isset($_GET['id'])) { // Only for Update Purpose
                                        $idp = $_GET['id'];
                                        $unitprj=mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_manpower_tow` x, `prj_project` y WHERE x.`id` = $idp AND x.`project_id` = y.`id` AND x.`status`='1'");
                                        $getunitprj = mysqli_fetch_object($unitprj);

                                        echo '<option value="'. $getunitprj->project_id . '">' . $getunitprj->pname .'</option>'; ?>
                                    <?php } ?>
                                    <?php if(!isset($_GET['id'])){ ?>
                                        <option value="">Select Project Name</option>
                                    <?php while ($rows = mysqli_fetch_array($ress)) { ?>
                                        <?php echo "<option value='" . $rows['id'] ."'>" . $rows['pname']."</option>";
                                    } ?>
                                <?php } ?>
                                </select>
                                <?php
                                        if(isset($_GET['id'])) { ?>
                                <input type="hidden" name="unq" id="unq" value="<?php echo $getunitprj-> unique_id;  ?>">
                            <?php } ?>
                            </div>
                        </div>
                    </div>    
				</fieldset> 

                <fieldset style="margin-top: 20px;">
                    <legend><h5><b>Supply</b></h5></legend>
                    <div class="bms_supply">
                        <?php if(!isset($_GET['id'])){ ?>
                        <div class="col-lg-12">
                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="bms_supply">BMS Name</label>
                                    <input type="text" class="form-control" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bms_desc">Description</label>
                                    <textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bms_alias">Alias</label>
                                    <input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-3" style="margin-top: 8px;">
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
                            $plan_add = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`id` = $uni_id AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
                            $m = 1;
                            $cntplan = mysqli_num_rows($plan_add);
                            }

                            if (isset($_GET['id'])){for ($i=0; $i<$cntplan; $i++) {
                                $fetchplan = mysqli_fetch_object($plan_add); 
                        ?>

                        <div class="col-lg-12 appendv">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bms_supply">BMS Name</label>
                                    <input type="text" class="form-control" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchplan->bms_supply; ?>">

                                    <input type="hidden" class="form-control" name="bms_supply_id[]" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchplan->id; ?>">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bms_desc">Description</label>
                                    <textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off"><?php echo $fetchplan->bms_supply_desc; ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bms_alias">Alias</label>
                                    <input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" value="<?php echo $fetchplan->bms_supply_alias; ?>">
                                </div>
                            </div>
                            <?php if($m>1) {?>
                                <button id="remove_fieldv" class="btn btn-xs btn-danger remove_fieldv" style="margin-top: 25px;">X</button>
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
                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="bms_work">BMS Name</label>
                                    <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete='off'>
                                </div>
                            </div>
                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="bms_desc">Description</label>
                                    <textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="bms_alias">Alias</label>
                                    <input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete='off'>
                                </div>
                            </div>
                            <div class="col-lg-3" style="margin-top: 8px;">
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
                                $plan_chng = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`id` = $uni_id AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
                                $m = 1;
                                $cntchng = mysqli_num_rows($plan_chng);
                        }

                                if (isset($_GET['id'])){for ($i=0; $i<$cntchng; $i++) {
                                    $fetchchng = mysqli_fetch_object($plan_chng);
                            ?>

                        <div class="col-lg-12 appendp">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bms_work">BMS Name</label>
                                    <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchchng->bms_work; ?>">

                                    <input type="hidden" class="form-control" name="bms_work_id[]" id="bms_work_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchchng->id; ?>">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bms_desc">Description</label>
                                    <textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off"><?php echo $fetchchng->bms_work_desc; ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bms_alias">Alias</label>
                                    <input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete="off" value="<?php echo $fetchchng->bms_work_alias; ?>">
                                </div>
                            </div>
                            <?php if($m>1) { ?>
                                <button id="remove_fieldp" class="btn btn-xs btn-danger remove_fieldp" style="margin-top: 25px;">X</button>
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

    </body>
</html>
