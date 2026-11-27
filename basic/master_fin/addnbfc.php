<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['nbfcsbmt'])) // Add query
  {   
    $orgnm = mysqli_real_escape_string($con, $_POST['orgnm']);
    $nbfcname = mysqli_real_escape_string($con, $_POST['nbfcname']);
    $loanaccnum = mysqli_real_escape_string($con, $_POST['loanaccnum']);
    $locatn = mysqli_real_escape_string($con, $_POST['locatn']);
    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `fin_nbfc` (`orgnm`, `nbfcname`, `loanaccnum`, `locatn`, `created_on`, `status`) VALUES ('$orgnm', '$nbfcname', '$loanaccnum', '$locatn', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    if($sql) {
      $msg="NBFC/Other Name Added Successfully."; 
    }
  }
?>

<?php 
  if(isset($_POST['upnbfcsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $orgnm = mysqli_real_escape_string($con, $_POST['orgnm']);
    $nbfcname = mysqli_real_escape_string($con, $_POST['nbfcname']);
    $loanaccnum = mysqli_real_escape_string($con, $_POST['loanaccnum']);
    $locatn = mysqli_real_escape_string($con, $_POST['locatn']);

    $up="UPDATE `fin_nbfc` SET `orgnm`='$orgnm', `nbfcname`='$nbfcname', `loanaccnum`='$loanaccnum', `locatn`='$locatn' WHERE `id`=".$id;

    $upsql = mysqli_query($con , $up);
    if($upsql) { $msg="NBFC/Other Name Updated Successfully."; }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_nbfc` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update NBFC/Others"; } else { echo "Add NBFC/Others" ;} ?> : Suryam Group</title>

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
    	
      $("#nbfcsbmt").click(function(){
        	
        var orgnm = $("#orgnm").val();
        var nbfcname = $("#nbfcname").val();
        var loanaccnum = $("#loanaccnum").val();
        var locatn = $("#locatn").val();

        // Checking for Blank Fields.

        if(orgnm ==''){
          $('#orgnm').css("border","2px solid #ec1313");
          alert("Pick The Organisation Name");
          $('#orgnm').focus();
          return false;
        }

        else if(nbfcname ==''){
          $('#orgnm').css("border","1px solid #D3D3D3");

          $('#nbfcname').css("border","2px solid #ec1313");
          alert("Enter The NBFC/Other Name");
          $('#nbfcname').focus();
          return false;
        }

        else if (loanaccnum == '') {
          $('#orgnm, #nbfcname').css("border","1px solid #D3D3D3");

          $('#loanaccnum').css("border","2px solid #ec1313");
          alert("Provide The Account Number");
          $('#loanaccnum').focus();
          return false;
        }

        else if (locatn == '') {
          $('#orgnm, #nbfcname, #loanaccnum').css("border","1px solid #D3D3D3");

          $('#locatn').css("border","2px solid #ec1313");
          alert("Location of The NBFC/Other");
          $('#locatn').focus();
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
            <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update NBFC/Others Details :"; } else { echo "Add NBFC/Others Details :" ;} ?></h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
			  <!-- /.row -->

        <div class="row">
        <!-- Body Starts Here -->  
  				<span style="float:right;">
  					<button onClick='javascript:location.href="mngnbfc.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
  				</span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b>&nbsp;</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="orgnm">Organisation Name</label>
                    <select class="form-control" name="orgnm" id="orgnm">
                      <?php
                        if (isset($_GET['id'])) {
                          $org = $row->orgnm;
                          $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$org'");
                          $fchorg = mysqli_fetch_object($gtorg);
                          echo "<option value='".$fchorg->id."'>".$fchorg->organisation."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $getorgs = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                        while ($fthorg = mysqli_fetch_object($getorgs)) {
                          echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
              </div>
				      <div class="col-lg-12">
                <div class="col-lg-4">				
    				      <div class="form-group">
                    <label for="nbfcname">NBFC/Others Name</label>
                    <input list="nbfcs" class="form-control" name="nbfcname" id="nbfcname" value="<?php if(isset($_GET['id'])) { echo $row->nbfcname; } ?>" placeholder="Name of The NBFC/Other" autocomplete='off'>
                    <datalist id="nbfcs">
                      <?php
                        $qry = "SELECT distinct `nbfcname` FROM `fin_nbfc` where `status`='1' ORDER BY `id`";
                        $fqry = mysqli_query($con, $qry);

                        while ($getqry = mysqli_fetch_object($fqry)) {
                        echo '<option value="'. $getqry->nbfcname . '">';
                        }
                      ?>
                    </datalist>
                  </div>
                </div>
                <div class="col-lg-4">              
                  <div class="form-group">
                    <label for="loanaccnum">Account Number</label>
                    <input type="text" class="form-control" name="loanaccnum" id="loanaccnum" value="<?php if(isset($_GET['id'])) { echo $row->loanaccnum; } ?>" placeholder="NBFC/Other Account Number" autocomplete='off'>
                  </div>
                </div>
                <div class="col-lg-4">              
                  <div class="form-group">
                    <label for="locatn">Location</label>
                    <select name="locatn" class="form-control" id="locatn" required>
                    <?php
                      if(isset($_GET['id']) && isset($_GET['location'])) { // Only for Update Purpose
                        $lctn = $_GET['location'];
                        $locqry=mysqli_query($con,"SELECT * FROM `fin_location` WHERE `id` = '$lctn' and `status`='1'");
                        $getloc = mysqli_fetch_object($locqry);

                        echo "<option value='".$getloc->id."'>".$getloc->lname."</option>";
                      }
                    ?>

                      <option value="">--- Location of The NBFC ---</option>
                      <?php
                        $lctnqry = "SELECT * FROM `fin_location` where `status`='1' ORDER BY `id` DESC"; 
                        $fetlctnqry=mysqli_query($con,$lctnqry); 

                        while ($getlctn = mysqli_fetch_object($fetlctnqry))
                        { 
                            echo '<option value="'. $getlctn->id . '">' . $getlctn->lname .'</option>';
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-12">	
                  <div class="form-group">
    						    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upnbfcsbmt"; } else { echo "nbfcsbmt" ;} ?>" id="nbfcsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
