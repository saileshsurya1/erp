<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<!--
    ::Page Nomenclature::
    # Module Name: Master
    # Page Name: Manage Project Type (mngproject_type.php)
    # About Page: This page is used manage Project types what are used in different modules.
    # Creation By: Satya
    # Creation Date: 25/03/2023
    # Modification By:    ---/.Not Yet./---
    # Modification Date: ---/.Not Yet./---
    # Linked Page(s): 
    # Database Tables: module_project_type.sql 
  -->

<?php
  $history="-1";                   // Variable set for History back to just 1 recent page.
  if(isset($_POST['prjtypesbmt'])){   // Add query
    $prj_type = mysqli_real_escape_string($con,$_POST['prj_type']);

    $query="INSERT INTO module_project_type (prj_type, created_on, status) VALUES ('$prj_type', NOW(), '1')";
    $sql = mysqli_query($con , $query);
    if($sql) { 
      $success="Project_Type_Added_Successfully.";
      echo"<script>";
      echo"document.location='mngproject_type.php?success=".$success."'";
      echo"</script>"; 
    }
  }
?>

<?php 
  if(isset($_POST['upprjtypesbmt'])) {    // Update query
    $id = $_GET['id'];
    $prj_type = mysqli_real_escape_string($con,$_POST['prj_type']);

    $up="UPDATE module_project_type SET prj_type='$prj_type' WHERE id=".$id;
    $upsql = mysqli_query($con , $up);
    if($upsql) { 
      $success="Project Name Updated Successfully.";
      echo"<script>";
      echo"document.location='mngproject_type.php?success=".$success."'";
      echo"</script>";
    }
  }
?>

<?php
  if(isset($_GET['id'])) { // Fetch query w.r.t id 
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM module_project_type where id=".$id);
    $row = mysqli_fetch_array($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(isset($_GET['id'])) { echo "Update Project :"; } else { echo "Add Project :" ;} ?> : Suryam Group</title>
    <!-- Bootstrap Core CSS -->      <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->          <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->          <link href="../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->           <link href="../css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->   <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->       <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- jQuery -->                       <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->   <script src="../js/bootstrap.min.js"></script>
    <!--Clock-->                        <script src="../js/clock.js" type="text/javascript"></script>

    <script>  $(document).ready(function() { startclock (); })  </script>

    <script>  // Form Validation
      $(document).ready(function(){
        $("#prjtypesbmt").click(function(){
          var prj_type = $("#prj_type").val();

          if(prj_type ==''){ // Checking for Blank Fields.
            $('#prj_type').css("border","2px solid #ec1313");
            alert("Enter the Project Type");
            $('#prj_type').focus();
            return false;
          }else {
            return true;
          }
        });
      });
    </script>
  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #1d4575;">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php');  // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Project Type:"; } else { echo "Add Project Type:" ;} ?></h4>
          </div>   <!-- /.col-lg-12 -->
        </div>    <!-- /.row -->
        <div class="row">       <!-- Body Starts Here -->
          <span style="float:right;">
            <button onClick='javascript:location.href="mngproject_type.php"' class="btn btn-warning mr-2">Back To List</button>
            <!-- <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button> -->
          </span>

					<form name="form" method="post" class="forms-sample">
				    <fieldset>
				      <div class="col-lg-12">
                <div class="col-lg-6">				
				          <div class="form-group">
                    <label for="prj_type">Project Type</label>
					          <input type="text" class="form-control" name="prj_type" id="prj_type" value="<?php if(isset($_GET['id'])) { echo $row['prj_type']; } ?>" placeholder="Project Type" autocomplete='off'>
                  </div>
					      </div>
					      <div class="col-lg-6">	
                  <div class="form-group">
                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjtypesbmt"; } else { echo "prjtypesbmt" ;} ?>" id="prjtypesbmt"	value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
				          </div>
					      </div>
				      </div>
				    </fieldset> 
					</form>
          <!-- //Body Ends Here -->  
        </div>           <!-- /.row -->
      </div>            <!-- /.page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>            <!-- /.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->        <script src="../js/startmin.js"></script>
  </body>
</html>