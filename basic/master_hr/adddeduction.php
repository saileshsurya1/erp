<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['addeduction'])) //--------------------------------------- Add query
{
$deduction_type = $_POST['deduction_type'];
   
$sub_type = $_POST['subtype_id'];
    
$created_on = date('Y-m-d H:i:s');
    
$query="INSERT INTO `hr_mstr_deductions` (`deduction_type`,`subtype_id`, `created_on`, `status`) 
VALUES ('$deduction_type','$sub_type', '$created_on', '1')";

$sql = mysqli_query($con , $query);
        
if($sql) {
$msg="Deduction Added Successfully."; 
}
}
?>

<?php
  if (isset($_POST['updeduction'])) {

    $uid=$_GET['id'];
    $dedoc_type =  mysqli_real_escape_string($con, $_POST['deduction_type']);
    $sub_type =  mysqli_real_escape_string($con, $_POST['subtype_id']);
    

    $updddocqry = "UPDATE `hr_mstr_deductions` SET `deduction_type`='$dedoc_type', `subtype_id`='$sub_type' WHERE `id`=".$uid;

    $updddocsql = mysqli_query($con, $updddocqry);

    if ($updddocsql) {
      $msg = "<p style='color:#1578a5;'><strong>Deduction updated successfully</strong></p>";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Deduction :"; } else { echo "Add Deduction :" ;} ?> : Suryam Group</title>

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
	
$("#deductionsbmt").click(function(){
	
var deduction_type = $("#deduction_type").val();

// Checking for Blank Fields.

if(deduction_type ==''){
$('#deduction_type').css("border","2px solid #ec1313");
alert("Enter the Deduction Type");
$('#deduction_type').focus();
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
       <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Deductions :"; } else { echo "Add Deductions :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick='javascript:location.href="mngdeductions.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                </span>                 
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>  
                <div class="col-lg-12">
                    <div class="col-lg-4">              
                    <div class="form-group">
                      <label for="deduction_type">Deduction Type</label>
                        <?php
                        if(isset($_GET['id'])) { // Only for Update Purpose
                        $idd = $_GET['id'];
                        $getdeduc=mysqli_query($con,"SELECT x.deduction_type FROM `hr_mstr_deductions` x WHERE x.`id` = '$idd'");
                        $getdeducrs = mysqli_fetch_object($getdeduc);}
                            ?>
                       <input type="text" class="form-control" name="deduction_type" id="deduction_type" value="<?php if(isset($_GET['id'])) { echo $getdeducrs->deduction_type; } ?>" placeholder="Deduction Type" autocomplete='off'>
                    </div>
                    </div>
                    <div class="col-lg-4" style="padding-bottom:7px;">
						
                  <div class="form-group">
                      <label for="organisation">Sub Type</label>
                      <select name="subtype_id" id="subtype_id" class="form-control">
                        <?php
                        if(isset($_GET['id'])) { // Only for Update Purpose
                        $idp = $_GET['id'];
                        $unitprj=mysqli_query($con,"SELECT x.subtype_id, y.subtypenm FROM `hr_mstr_deductions` x, `fin_grouping_subtype` y WHERE x.`id` = '$idp' AND x.subtype_id = y.id ");
                        $getunitprj = mysqli_fetch_object($unitprj);

                        echo '<option value="'. $getunitprj->subtype_id . '">' . $getunitprj->subtypenm .'</option>';
                        }
                      ?>
                        <option value="">Select Sub Type</option>
                      <?php 
                          $sel = "SELECT * from fin_grouping_subtype WHERE status= '1' ORDER BY `id` ASC  ";
                    $res = mysqli_query($con,$sel); 
                          while ($row = mysqli_fetch_array($res)) { ?>
                        <?php echo "<option value='" . $row['id'] ."'>" . $row['subtypenm']."</option>";
                      } ?>
                    </select>
                  </div>
                 
					</div>
                    <div class="col-lg-4">  
                    <div class="form-group">
                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updeduction"; } else { echo "addeduction" ;} ?>" id="deductionsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
                    </div>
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