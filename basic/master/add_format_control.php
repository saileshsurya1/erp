<!-- <?php require_once('../auth.php'); ?> -->
<?php require_once('../config.php'); ?>

<?php

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $format_name =  mysqli_real_escape_string($con, $_POST['formatname']);
    

    $created_on = date('Y-m-d H:i:s');
    
    $insquery = "INSERT INTO `prj_format_control` (`format_name`, `created_on`, `status`) VALUES ('$format_name', '$created_on', '')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {
      $msg = "<p style='color:#1578a5;'><strong>format_name added successfully</strong></p>";
    }
    else {
      $msg = "<p style='color:#c40e0e;'><strong>format_name can not be added</strong></p>";
    }
  }
?>

<?php
  if (isset($_POST['upusrsbmt'])) {

    $id=$_GET['id'];
    $format_name =  mysqli_real_escape_string($con, $_POST['formatname']);
    

    $updqry = "UPDATE `prj_format_control` SET `format_name`='$format_name' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {
      $msg = "<p style='color:#1578a5;'><strong>format_name  updated successfully</strong></p>";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `prj_format_control` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if (isset($_GET['id'])) { echo "Update Business Organisation : Suryam Group";} else { echo "Add A Business Organisation : Suryam Group";} ?></title>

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
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/moment../js/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/../js/bootstrap.min.js"></script>
       <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../js/bootstrap-datetimepicker.min.js"></script> -->
     
        <script src="../js/test.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
    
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
  	
    $("#usrsbmt").click(function(){
      
      var format_name = $("#formatname").val();
     

      // Checking for Blank Fields.

      if( organisation ==''){
        $('#formatname').css("border","2px solid #ec1313");
        alert("Provide formatname Name");
        $('#formatname').focus();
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
                    <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Business Organisation Details :"; } else { echo "Add A Business Organisation" ;} ?></h4>
                </div>
                <!-- /.col-lg-12 -->
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				      </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
        					<a href="mng_format_control.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
        				</span>
               
					<form name="form" method="post" class="forms-sample">
            <!-- START OF DEPARTMENT DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">&nbsp;</b></h5></legend>
                <div class="col-lg-12">
                    <div class="col-lg-5 col-md-5 col-sm-5">
                    <div class="form-group">
                        <label for="organisation">Format Name</label>
                        <input type="text" class="form-control" name="formatname" id="formatname" placeholder="Name of The formatname" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->format_name; } ?>">
                    </div>
                    </div>
                </div>

              <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
              <?php
                // Check if the form has been submitted
                if(isset($_POST['usrsbmt']) || isset($_POST['upusrsbmt'])) {
                    // Process the form data and perform necessary database operations

                    // Redirect to mng_format_control.php
                    echo "<script>window.location.href = 'mng_format_control.php'</script>";
                    exit(); // Make sure to exit after the redirect
                }
              ?>

            </fieldset>
            <!-- END OF DEPARTMENT DETAILS -->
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
