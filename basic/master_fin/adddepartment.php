<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<?php



  if(isset($_POST['usrsbmt'])) // Add query

  {

    $department =  mysqli_real_escape_string($con, $_POST['department']);

    $address =  mysqli_real_escape_string($con, $_POST['address']);

    $contprsn =  mysqli_real_escape_string($con, $_POST['contprsn']);

    $contnum =  mysqli_real_escape_string($con, $_POST['contnum']);

    $conmail =  mysqli_real_escape_string($con, $_POST['conmail']);



    $created_on = date('Y-m-d H:i:s');

    

    $insquery = "INSERT INTO `tend_department` (`department`, `address`, `contprsn`, `contnum`, `conmail`, `created_on`, `status`) VALUES ('$department', '$address', '$contprsn', '$contnum', '$conmail', '$created_on', '1')";



    $sql = mysqli_query($con, $insquery);



    if ($sql) {

      $msg = "<p style='color:#1578a5;'><strong>Department has been added successfully</strong></p>";

    }

    else {

      $msg = "<p style='color:#c40e0e;'><strong>Department can not be added</strong></p>";

    }

  }

?>



<?php

  if (isset($_POST['upusrsbmt'])) {



    $id=$_GET['id'];

    $department =  mysqli_real_escape_string($con, $_POST['department']);

    $address =  mysqli_real_escape_string($con, $_POST['address']);

    $contprsn =  mysqli_real_escape_string($con, $_POST['contprsn']);

    $contnum =  mysqli_real_escape_string($con, $_POST['contnum']);

    $conmail =  mysqli_real_escape_string($con, $_POST['conmail']);



    $updqry = "UPDATE `tend_department` SET `department`='$department',`address`='$address',`contprsn`='$contprsn',`contnum`='$contnum',`conmail`='$conmail' WHERE `id`=".$id;



    $updsql = mysqli_query($con, $updqry);



    if ($updsql) {

      $msg = "<p style='color:#1578a5;'><strong>Department details updated successfully</strong></p>";

    }

  }

?>



<?php

  if(isset($_GET['id'])) // Fetch query w.r.t `id` 

  {

    $id = $_GET['id'];

    $fetch = mysqli_query($con,"SELECT * FROM `tend_department` where `id`=".$id);

    $row = mysqli_fetch_object($fetch);

  }

?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title><?php if (isset($_GET['id'])) { echo "Update Department : Suryam Group";} else { echo "Add A Department : Suryam Group";} ?></title>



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

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->

    

        <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <!-- <script src="../js/bootstrap.min.js"></script> -->



        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script> -->

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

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

      

      var department = $("#department").val();

      var address = $("#address").val();

      var contprsn = $("#contprsn").val();

      var contnum = $("#contnum").val();

      var conmail = $("#conmail").val();



      // Checking for Blank Fields.



      if( department ==''){

        $('#department').css("border","2px solid #ec1313");

        alert("Provide Department Name");

        $('#department').focus();

        return false;

      }



      else if( address ==''){

        $('#department').css("border","1px solid #D3D3D3");



        $('#address').css("border","2px solid #ec1313");

        alert("Provide Address Details of The Department");

        $('#address').focus();

        return false;

      }



      else if( contprsn ==''){

        $('#department, #address').css("border","1px solid #D3D3D3");



        $('#contprsn').css("border","2px solid #ec1313");

        alert("Provide The Name of The Contact Person");

        $('#contprsn').focus();

        return false;

      }



      /*else if( contnum =='' || isNaN(contnum)){

        $('#department, #address, #contprsn').css("border","1px solid #D3D3D3");



        $('#contnum').css("border","2px solid #ec1313");

        alert("Provide The Contact Number of The Person");

        $('#contnum').focus();

        return false;

      }



      else if( conmail ==''){

        $('#department, #address, #contprsn, #contnum').css("border","1px solid #D3D3D3");



        $('#conmail').css("border","2px solid #ec1313");

        alert("Provide The Email ID of The Person");

        $('#conmail').focus();

        return false;

      }*/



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

                    <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Department Details :"; } else { echo "Add A Department Details" ;} ?></h4>

                </div>

                <!-- /.col-lg-12 -->

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

				      </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->

		            <span style="float:right;">

        					<a href="mngdepartment.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>

        				</span>

               

					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">



            <!-- START OF DEPARTMENT DETAILS -->

            <fieldset style="margin-left: 10px;">

              <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>

              <div class="col-lg-12">

                <div class="col-lg-5 col-md-5 col-sm-5">

                  <div class="form-group">

                    <label for="department">Department Name</label>

                    <input type="text" class="form-control" name="department" id="department" placeholder="Name of The Department" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->department; } ?>">

                  </div>

                </div>

                <div class="col-lg-7 col-md-7 col-sm-7">

                  <div class="form-group">

                      <label for="address">Address</label>

                      <textarea class="form-control" name="address" id="address" rows="3" style="resize: none;" placeholder="Address of The Department"><?php if(isset($_GET['id'])) { echo $row->address; } ?></textarea>

                  </div>

                </div>

                <div class="col-lg-4 col-md-6">

                  <div class="form-group">

                      <label for="contprsn">Contact Person</label>

                      <input type="text" class="form-control" name="contprsn" id="contprsn" placeholder="Name of The Contact Person" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->contprsn; } ?>">

                  </div>

                </div>

                <div class="col-lg-4 col-md-6">

                  <div class="form-group">

                      <label for="contnum">Contact Number</label>

                        <input type="text" name="contnum" id="contnum" class="form-control" maxlength="100" placeholder="9876543210" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->contnum; } ?>">

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                      <label for="conmail">Email ID</label>

                      <input type="email" name="conmail" id="conmail" class="form-control" placeholder="example@mail.com" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->conmail; } ?>">

                  </div>

                </div>

              </div>



              <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">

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

