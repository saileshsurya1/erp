<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['usrsbmt'])){
	
	$aprv_form = mysqli_real_escape_string($con, $_POST['aprv_form']); //insert  query
	$frstgemp =  mysqli_real_escape_string($con, $_POST['frstgemp']);

  if ($aprv_form != "Searching") { // after submiting  value hidden files are not inserted in table so it insert 0 
    $scstgemp = mysqli_real_escape_string($con, $_POST['scstgemp']);
    $thstgemp = mysqli_real_escape_string($con, $_POST['thstgemp']);
  }
  else {
    $scstgemp = 0;
    $thstgemp = 0;
  }
	
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    
    $insquery ="INSERT INTO `asset_approval_matrix` ( `aprv_form`, `frstgemp`, `scstgemp`,`thstgemp`,`created_by`, `created_on`, `status`) VALUES ('$aprv_form', '$frstgemp', '$scstgemp', '$thstgemp', '$created_by','$created_on', '1')";
	 //echo $insquery;
	  $sqlap = mysqli_query($con, $insquery);
	  

    if ($sqlap) {
		$msg = "<p style='color:#1578a5;'><strong>Approval Stages Added Successfully</strong></p>";
		//echo $msgap;
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Approval Stages can't be added or Similar data already exist</strong></p>";
    }
  
}

?>
<?php
if (isset($_POST['upusrsbmt'])) // Update Query
  {
    $id=$_GET['id'];
	$aprv_form = mysqli_real_escape_string($con, $_POST['aprv_form']);
	$frstgemp =  mysqli_real_escape_string($con, $_POST['frstgemp']);
	$scstgemp = mysqli_real_escape_string($con, $_POST['scstgemp']);
	$thstgemp = mysqli_real_escape_string($con, $_POST['thstgemp']);
	$updqry = "UPDATE `asset_approval_matrix` SET `aprv_form`='$aprv_form',`frstgemp`='$frstgemp',`scstgemp`='$scstgemp',`thstgemp`='$thstgemp'WHERE `id`='$id'";

 $updsql = mysqli_query($con, $updqry);
 if ($updsql){
 $msg = "Approval updated successfully.";
    }
    else {
      $msg = "Problem occurs during updation of Approval.";
    }
  }
  

?>
<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php //if(isset($_GET['id'])) { echo "Update Costing : Suryam Group"; } else { echo "Add Costing : Suryam Group" ;} ?></title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
<!-- New added css by kalyani 1-9-22-->
<link href="../css/custom-menu.css" rel="stylesheet" type="text/css">
        <link href="../css/responcive.css" rel="stylesheet" type="text/css">
        <!-- New added css by kalyani 1-9-22-->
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
        <!-- Added by kalyani 1-9-22 -->
        <script src="../js/custom-menu.js"></script>
        <!-- Added by kalyani 1-9-22 -->
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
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
      
      var aprv_form = $("#aprv_form").val();
      var frstgemp = $("#frstgemp").val();
  	  var scstgemp = $("#scstgemp").val();
  	  var thstgemp = $("#thstgemp").val();
	  

      // Checking for Blank Fields.

      if( aprv_form =='' ){
        $('#aprv_form').css("border","2px solid #ec1313");
        alert("Provide The Form Name for Approval");
        $('#aprv_form').focus();
        return false;
      }

      else if( frstgemp =='') {
          $('#aprv_form').css("border","1px solid #D3D3D3");

          $('#frstgemp').css("border","2px solid #ec1313");
          alert("Mention first stage employee name");
          $('#frstgemp').focus();
          return false;
        }

      else if (aprv_form !='Searching') { 
        if( scstgemp =='') {
          $('#aprv_form,#frstgemp').css("border","1px solid #D3D3D3");

          $('#scstgemp').css("border","2px solid #ec1313");
          alert("Mention second stage employee name");
          $('#scstgemp').focus();
          return false;
        }
        // else if( thstgemp =='') {
        //   $('#aprv_form,#frstgemp,#scstgemp').css("border","1px solid #D3D3D3");

        //   $('#thstgemp').css("border","2px solid #ec1313");
        //   alert("Mention third stage employee name");
        //   $('#thstgemp').focus();
        //   return false;
        // }
      }

      else {
        return true;
      }
    });
  });
</script>
<!-- form validation end -->

<!-- This is used for both insert and update Approval For    -->
<script>
//$(document).ready(function(){
	//$('#Apm').show();
	 function display() {
   y = $('#aprv_form').val();
   if(y == 'Searching')
   {
   		$('#sst,#tst').hide();
		
   }else{
   		$('#sst,#tst').show();
   }
  }

</script>
<?php if(isset($_GET['id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      display();
       $("#aprv_form").change(function(){
        display();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
    $('#sst,#tst').show();
    $("#aprv_form").change(function(){
      display();
    });
  });
</script>
<?php } ?>
<!-- End Approval For -->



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
                <div  class="col-lg-12">
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php //if(isset($_GET['id'])) { echo "Update Testing Details"; } else { echo "Add Approval Details" ;} ?> Approval Matrix</h3>
                </div>
                <!-- /.col-lg-12 -->
				      </div>
                <!-- /.row -->
				<div class="row">
                <!-- Body Starts Here -->
				<span style="float:right;">
                  <a href="asset_mngaprvlmatrix.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
				      </span>
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?><!-- usefull for message-->
				 <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<div class="col-lg-12">
                              <div  class="col-lg-3" >
                                <div class="form-group">
                                  <label for="aprv_form" style="color: #bb7614;">Approval For </label>
                                  <select class="form-control" name="aprv_form" id="aprv_form">
								   <?php
                      if (isset($_GET['id'])) {
                        echo '<option value="'. $row->aprv_form . '">' . $row->aprv_form .'</option>';
                      }
                    ?>
                                    <option value="">--- Select Form ---</option>
                                    <option value="Item Details">Item Details</option>
									                  <option value="Field Details">Field Details</option>
                                    <option value="Stock Entry">Stock Entry</option>
                                    <option value="Stock Assignment">Stock Assignment</option>
                                    <option value="Procurement Request">Procurement Request</option>
                                    <option value="Maintenance Request">Maintenance Request</option>
                                    <option value="Maintenance Entry Accept">Maintenance Entry Accept</option>
                                    <option value="Recovery">Asset Recovery</option>
                                    <option value="Insurance update">Insurance update</option>
                                    <option value="Pollution update">Pollution update</option>
                                  </select>
                                </div>
                              </div>	  
					</div>		  
			
				
                <div  class="col-lg-12" style="margin-top: 10px;">
				 <legend><h5><b style="color: #076979;">Approval Stages </b></h5></legend>
				  <div class="col-lg-6">
                <div class="form-group">
                  <label for="frstgemp" style="color: #bb7614;">First Stage</label>
                                  <select class="form-control" name="frstgemp" id="frstgemp">
                                    <?php
								if (isset($_GET['id'])) {
                      $enggid = $row->frstgemp;
                      $fqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$enggid'");
                     $gqry = mysqli_fetch_object($fqry);
                      echo "<option value='".$gqry->id."'>".$gqry->fullname."</option>";
                    }	
                    
                  ?>
                    <option value="">--- Select Employee Name ---</option>
                  <?php
                      $fstqry = "SELECT * FROM `mstr_emp` where `status`='1' ORDER BY `fullname` ASC"; 
                      $fetbidqry=mysqli_query($con, $fstqry);

                      while ($getbid = mysqli_fetch_object($fetbidqry))
                      { 
                        echo '<option value="'. $getbid->id . '">' . $getbid->fullname .'</option>';
                      }
                   
                  ?>
                                  </select>  
                </div>
              </div>
			  
			  <div id="sst" class="col-lg-6">
                <div  class="form-group">
                  <label for="scstgemp" style="color: #bb7614;">Second Stage</label>
                                  <select class="form-control" name="scstgemp" id="scstgemp">
								  <?php
                    if (isset($_GET['id'])) {
                      $scengid = $row->scstgemp;
                      $sengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$scengid'");
                      $gtseng = mysqli_fetch_object($sengqr);
                      echo "<option value='".$gtseng->id."'>".$gtseng->fullname."</option>";
                    }
                  ?>
                   <option value="">--- Select Employee Name ---</option>
                  <?php
                    $scqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                    while ($getscd = mysqli_fetch_object($scqr)) {
                      echo "<option value='".$getscd->id."'>".$getscd->fullname."</option>";
                    }
                  ?>
                                  </select>  
                </div>
              </div>
			  <div id="tst" class="col-lg-6">
			  
                <div  class="form-group">
                  <label for="thstgemp" style="color: #bb7614;">Third Stage</label>
                                  <select class="form-control" name="thstgemp" id="thstgemp">
                                  
									 <?php
                    if (isset($_GET['id'])) {
                      $thdengid = $row->thstgemp;
                      $thqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$thdengid'");
                      $gtteng = mysqli_fetch_object($thqr);
                      echo "<option value='".$gtteng->id."'>".$gtteng->fullname."</option>";
                    }
                  ?>
                   <option value="">--- Select Employee Name ---</option>
                  <?php
                    $cstqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                    while ($getcst = mysqli_fetch_object($cstqr)) {
                      echo "<option value='".$getcst->id."'>".$getcst->fullname."</option>";
                    }
                  ?>
                                  </select>  
                </div>
             
			  
				</div><br><br>
				
				 <div class="col-lg-12">
				 
  				  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "submit";} ?>" class="btn btn-success mr-2" style="float:right;">
  				</div>
				
				</form>
       <?php 
      
                    if ( $_GET['id'] == 7) {
                     
                   
       ?>
        <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Raiser</th>
              <th scope="col">1st stage approver</th>
              <th scope="col">2nd stage approver</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">1</th>
              <td>HR</td>
              <td>Dept Head</td>
              <td>Sibun kumar prusty</td>
            </tr>
           
          </tbody>
        </table>
        <?php    
      }
      elseif ($_GET['id'] == 4) {
        // For stock assignment
        ?>
        <table class="table">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Raiser</th>
            <th scope="col">1st stage approver</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row">1</th>
            <td>Sibun kumar prusty</td>
            <td>Manoranjan prusti</td>
          </tr>
         
        </tbody>
      </table>
     <?php
      }
       ?>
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