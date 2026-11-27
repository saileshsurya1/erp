<?php require_once('../auth.php'); ?>
<?php //require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['prjsbmt'])) // Add query
{
 $inventory_name = mysqli_real_escape_string($con,$_POST['inventory_name']);
 $godown_incharge = $_POST['godown_incharge'];
 $godown_mngr = $_POST['godown_mngr'];
 $godown_keeper = $_POST['godown_keeper'];
 $godown_type = $_POST['godown_type'];
 $created_on = date('Y-m-d H:i:s');

$query="INSERT INTO `prj_inventory` (`inventory_name`, `godown_incharge`, `godown_mngr`, `godown_keeper`, `godown_type`, `created_on`, `status`) 
                                    VALUES ('$inventory_name', '$godown_incharge', '$godown_mngr', '$godown_keeper', '$godown_type', '$created_on', '1')";

$sql = mysqli_query($con , $query);
if($sql) { 
$msg="Godown Name Added Successfully."; 
}
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
$id = $_GET['id'];
$inventory_name = mysqli_real_escape_string($con,$_POST['inventory_name']);
$godown_incharge = $_POST['godown_incharge'];
$godown_mngr = $_POST['godown_mngr'];
$godown_keeper = $_POST['godown_keeper'];
$godown_type = $_POST['godown_type'];

$up="UPDATE `prj_inventory` SET `inventory_name`='$inventory_name', `godown_incharge` = '$godown_incharge', `godown_mngr` = '$godown_mngr', `godown_type` = '$godown_type', `godown_keeper` = '$godown_keeper'  WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Godown Name Updated Successfully."; 
}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_inventory` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Inventory :"; } else { echo "Add Inventory :" ;} ?> : Suryam Group</title>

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

        <!-- Selectize -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- Selectize -->
		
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
	
$("#prjsbmt").click(function(){
	
var inventory_name = $("#inventory_name").val();

// Checking for Blank Fields.

if(inventory_name ==''){
$('#inventory_name').css("border","2px solid #ec1313");
alert("Enter the Inventory Name");
$('#inventory_name').focus();
return false;
}
else {
	return true;
}

});
});

</script>

<script>
    $(document).ready(function () {
        $('#godown_incharge,#godown_mngr,#godown_keeper,#godown_type').selectize({
          sortField: 'text'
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Inventory :"; } else { echo "Add Inventory :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mnginventory.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
				<div class="col-lg-12">
                    <div class="col-lg-3">				
    				    <div class="form-group">
                          <label for="inventory_name">Godown Name</label>
    					   <input type="text" class="form-control" name="inventory_name" id="inventory_name" value="<?php if(isset($_GET['id'])) { echo $row['inventory_name']; } ?>" placeholder="Inventory Name" autocomplete='off' <?php if(isset($_GET['id'])) { echo 'readonly'; } ?>>
                        </div>
					</div>
                    <?php
                        $sel = "SELECT * from mstr_emp WHERE status= '1'";
                        $res = mysqli_query($con,$sel);

                        $sel1 = "SELECT * from mstr_emp WHERE status= '1'";
                        $res1 = mysqli_query($con,$sel1);

                        $sel2 = "SELECT * from mstr_emp WHERE status= '1'";
                        $res2 = mysqli_query($con,$sel2); 
                    ?>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="godown_incharge">Godown Incharge</label>
                            <select name="godown_incharge" id="godown_incharge" class="form-control">
                                <?php
                                    if(isset($_GET['id'])){
                                        $ed_id = $_GET['id'];
                                        $sel_ed = mysqli_query($con,"SELECT y.`fullname`, y.`id` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id` = '$ed_id' AND x.`godown_incharge` = y.`id`");
                                        $res_ed = mysqli_fetch_object($sel_ed);

                                        echo "<option value='" . $res_ed->id ."'>" . $res_ed->fullname."</option>";
                                    } 
                                ?>
                                <option value="">Select Godown Incharge</option>
                                <?php while ($row = mysqli_fetch_object($res)) { ?>
                                    <?php echo "<option value='" . $row->id ."'>" . $row->fullname."</option>";
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="godown_mngr">Godown Manager</label>
                            <select name="godown_mngr" id="godown_mngr" class="form-control">
                                <?php
                                    if(isset($_GET['id'])){
                                        $ed_id = $_GET['id'];
                                        $sel_ed1 = mysqli_query($con,"SELECT y.`fullname`, y.`id` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id` = '$ed_id' AND x.`godown_mngr` = y.`id`");
                                        $res_ed1 = mysqli_fetch_object($sel_ed1);

                                        echo "<option value='" . $res_ed1->id ."'>" . $res_ed1->fullname."</option>";
                                    } 
                                ?>
                                <option value="">Select Godown Manager</option>
                                <?php while ($row1 = mysqli_fetch_object($res1)) { ?>
                                    <?php echo "<option value='" . $row1->id ."'>" . $row1->fullname."</option>";
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="godown_keeper">Storekeeper</label>
                            <select name="godown_keeper" id="godown_keeper" class="form-control">
                                <?php
                                    if(isset($_GET['id'])){
                                        $ed_id = $_GET['id'];
                                        $sel_ed2 = mysqli_query($con,"SELECT y.`fullname`, y.`id` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id` = '$ed_id' AND x.`godown_keeper` = y.`id`");
                                        $res_ed2 = mysqli_fetch_object($sel_ed2);

                                        echo "<option value='" . $res_ed2->id ."'>" . $res_ed2->fullname."</option>";
                                    } 
                                ?>
                                <option value="">Select Storekeeper</option>
                                <?php while ($row2 = mysqli_fetch_object($res2)) { ?>
                                    <?php echo "<option value='" . $row2->id ."'>" . $row2->fullname."</option>";
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                        <label for="godown_type"> Godown Type</label>
                            <select name="godown_type" id="godown_type" class="form-control">
                                
                                <option value="">Select Godown Type</option>
                                <?php 
                                $master_type_dtls_sql=mysqli_query($con,"SELECT id,mstr_type_name FROM master_type_dtls WHERE parent_name='master-godowntype'");
                                $mstr_type_dtls_num=mysqli_num_rows($master_type_dtls_sql);
                                if($mstr_type_dtls_num>0){
                                    while($mstr_type_dtls_row=mysqli_fetch_object($master_type_dtls_sql)){
                                        if(isset($_GET['id'])){
                                            $ed_id = $_GET['id'];
                                            $sel_godown = mysqli_query($con,"SELECT y.`mstr_type_name`, y.`id` FROM `prj_inventory` x, `master_type_dtls` y WHERE x.`id` = '$ed_id' AND x.`godown_type` = y.`id`");
                                            if(mysqli_num_rows($sel_godown)){
                                            $res_godown = mysqli_fetch_object($sel_godown);
                                            $mstrtype_id=$res_godown->id;
                                            }else{
                                            $mstrtype_id=0; 
                                            }
                                        }
                                ?>
                                    <option value="<?php echo $mstr_type_dtls_row->id;?>" <?php if($mstrtype_id==$mstr_type_dtls_row->id){echo "selected";}?>><?php echo $mstr_type_dtls_row->mstr_type_name;?></option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
					
				</div>
                <div class="col-lg-12">  
                        <div class="form-group">
                          <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
                            value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px;float: right;">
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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
