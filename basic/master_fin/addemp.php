<?php require_once('../auth.php'); ?>
<?php // Avoid to EDIT other employeee data For Normal User 
	if(isset($_GET['id'])) 
	{	
	 if ($_SESSION['ERP_SESS_ID']!=$_GET['id']) {
		require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible
	 }
	} 
?>
<?php if(!isset($_GET['id'])) { require_once('authSadmin.php'); } // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page. 

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $utype = $_POST['utype'];
    $fullname = mysqli_real_escape_string($con,$_POST['fullname']);
    $contact = $_POST['contact'];
    $uemail = $_POST['uemail'];
    $designation = mysqli_real_escape_string($con,$_POST['designation']);
    $gender = $_POST['gender'];
    $addr = $_POST['addr'];
    $uname = $_POST['uname'];
    $upass = md5($_POST['upass']);

    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `mstr_emp` (`fullname`, `contact`, `uemail`, `designation`, `gender`, `addr`, `uname`, `upass`, `utype`, `created_on`, `status`) 
    VALUES ('$fullname', '$contact', '$uemail', '$designation', '$gender', '$addr', '$uname', '$upass', '$utype', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    if($sql) { 
      unset($_SESSION['chkusrname']); // unset the session after insert bcoz this only use for checking the username exists or not.
      $msg="Employee Added Successfully."; 
      $history="-2";
    }
  }
?>

<?php 
  if(isset($_POST['upusrsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $utype = $_POST['utype'];
    $fullname = $_POST['fullname'];
    $contact = $_POST['contact'];
    $uemail = $_POST['uemail'];
    $designation = $_POST['designation'];
    $gender = $_POST['gender'];
    $addr = $_POST['addr'];

    $up="UPDATE `mstr_emp` SET `fullname`='$fullname',`contact`='$contact',`uemail`='$uemail',`designation`='$designation',`gender`='$gender',`addr`='$addr', `utype`='$utype' WHERE `id`=".$id;

    $upsql = mysqli_query($con , $up);
    if($upsql) {
      $msg="Employee Details Updated Successfully."; 
      $history="-2";
    }
  }
?>


<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `mstr_emp` where `id`=".$id);
    $row = mysqli_fetch_array($fetch);
  }
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Employee :" ;} ?> : Suryam Group</title>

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
      	
        $("#usrsbmt").click(function(){
        	
        var utype = $("#utype").val();
        var fullname = $("#fullname").val();
        var contact = $("#contact").val();
        var uname = $("#uname").val();
        var uemail = $("#uemail").val();
        var designation = $("#designation").val();
        var gender = $("#gender").val();
        var addr = $("#addr").val();
        var upass = $("#upass").val();
        var cpass = $("#cpass").val();

        // Checking for Blank Fields.

        if( utype ==''){
          $('#utype').css("border","2px solid #ec1313");
          alert("Select The Usertype");
          $('#utype').focus();
          return false;
        }
        else if( fullname ==''){
          $('#utype').css("border","1px solid #D3D3D3");

          $('#fullname').css("border","2px solid #ec1313");
          alert("Enter Full Name");
          $('#fullname').focus();
          return false;
        }
        else if(contact =='' || isNaN(contact) ){
          $('#utype, #fullname').css("border","1px solid #D3D3D3");

          $('#contact').css("border","2px solid #ec1313");
          alert("Enter Contact Number");
          $('#contact').focus();
          return false;
        }
        else if( uemail ==''){
          $('#utype, #fullname, #contact').css("border","1px solid #D3D3D3");

          $('#uemail').css("border","2px solid #ec1313");
          alert("Enter Email Address");
          $('#uemail').focus();
          return false;
        }

        else if( designation ==''){
          $('#utype, #fullname, #contact, #uemail').css("border","1px solid #D3D3D3");

          $('#designation').css("border","2px solid #ec1313");
          alert("Enter Designation");
          $('#designation').focus();
          return false;
        }

        else if (( document.getElementById("male").checked == false ) && ( document.getElementById("female").checked == false ))
        {
        alert ( "Select Gender" );
        return false;
        }

        else if( uname ==''){
          $('#utype, #fullname, #contact, #uemail, #designation').css("border","1px solid #D3D3D3");

          $('#uname').css("border","2px solid #ec1313");
          alert("Enter Username");
          $('#uname').focus();
          return false;
        }

        else if( upass ==''){
          $('#utype, #fullname, #contact, #uemail, #designation, #uname').css("border","1px solid #D3D3D3");

          $('#upass').css("border","2px solid #ec1313");
          alert("Enter Password");
          $('#upass').focus();
          return false;
        }

        else if( upass != cpass){	
          $('#utype, #fullname, #contact, #uemail, #designation, #uname, #upass').css("border","1px solid #D3D3D3");

          $('#cpass').css("border","2px solid #ec1313");
          alert("New Password and Confirm Password not Matched!");
          $('#cpass').focus();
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
            <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Employee :" ;} ?></h4>
          </div>
          <!-- /.col-lg-12 -->
				</div>
			   
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->  
  				<!-- <span style="float:right;">
  					<button onClick='javascript:history.go(<?php // echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
  				</span>	 -->
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
    				<?php if(!isset($_GET['id'])) { ?>				
    				<fieldset>
              <legend><h5><b>Login info:</b></h5></legend>
        			<div class="col-lg-12">
        			  <div class="col-lg-6">
        			    <div class="form-group">
                    <label for="uname">Username</label>
                    <input type="text" class="form-control" name="uname" id="uname" placeholder="Username" value="<?php if(isset($_SESSION['chkusrname'])) { echo $_SESSION['chkusrname']; } ?>" readonly>
        			      <button onClick='javascript:window.open("chkusername.php", "_self", "scrollbars=yes,resizable=yes,top=200,left=500,width=400,height=350"); return false;' class="btn btn-primary btn-xs" style="margin-top: 5px;">Check Username Availability</button>
        	        </div>
        			  </div>
        				<div class="col-lg-6">
        					<div class="form-group">
                    &nbsp;
                  </div>
                </div>
        			</div>
      				<div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="upass">Password</label>
                    <input type="password" class="form-control" name="upass" id="upass" placeholder="Password">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="cpass">Confirm Password</label>
                    <input type="password" class="form-control" name="cpass" id="cpass" placeholder="Confirm Password">
                  </div>
                </div>
      				</div>
				    </fieldset>
            <?php } ?>
					
				    <fieldset>
              <legend><h5><b>Basic info:</b></h5></legend>	
				      <div class="col-lg-12">
                <div class="col-lg-6">
				          <div class="form-group">
                    <label for="utype">Usertype</label>
                    <select name="utype" id="utype" class="form-control">
                    <?php if(isset($_GET['id']) && $_SESSION['ERP_SESS_ID']!='1') { // for normal user ?>
                      <option value="<?php echo $row['utype']; ?>"><?php if($row['utype'] == '1') { echo "ADMIN"; } else { echo "USER"; } ?></option>
                    <?php  } else if(isset($_GET['id']) && $_SESSION['ERP_SESS_ID']='1') { // for super admin user ?>
                      <option value="<?php echo $row['utype']; ?>"><?php if($row['utype'] == '1') { echo "ADMIN"; } else { echo "USER"; } ?></option>
                      <option value="">Select Usertype</option>
                      <option value="1">ADMIN</option>
                      <option value="0">USER</option>
          					<?php } else { // for general add employee?>
          						<option value="">Select Usertype</option>
                      <option value="1">ADMIN</option>
          						<option value="0">USER</option>
                    <?php } ?>
                    </select>
                  </div>
                </div>
      					<div class="col-lg-6">	
                  <div class="form-group">
                    <label for="fullname">Name</label>
                    <input type="text" class="form-control" name="fullname" id="fullname" value="<?php if(isset($_GET['id'])) { echo $row['fullname']; } ?>" placeholder="Full Name" <?php if(isset($_GET['id'])) { echo 'readonly'; } ?>>
                  </div>
      					</div>
				      </div>
      				<div class="col-lg-12">
      				  <div class="col-lg-6">
                  <div class="form-group">
                    <label for="contact">Contact Number</label>
                    <input type="text" class="form-control" name="contact" id="contact" value="<?php if(isset($_GET['id'])) { echo $row['contact']; } ?>" placeholder="Contact Number">
                  </div>
      				  </div>
      				  <div class="col-lg-6">
                  <div class="form-group">
                    <label for="uemail">Email Address</label>
                    <input type="email" class="form-control" name="uemail" id="uemail" value="<?php if(isset($_GET['id'])) { echo $row['uemail']; } ?>" placeholder="Email Address">
                  </div>
      				  </div>
      				</div>
				      <div class="col-lg-12">
				        <div class="col-lg-6">
                  <div class="form-group">
                    <label for="designation">Designation</label>
                    <input type="text" class="form-control" name="designation" id="designation" value="<?php if(isset($_GET['id'])) { echo $row['designation']; } ?>" placeholder="Designation">
                  </div>
				        </div>
				        <div class="col-lg-6">
                  <div class="form-group">
                    <label for="gender">Gender</label>
                    <div class="radio">
                      <label>
                        <input type="radio" name="gender" id="male" value="Male"
                        <?php if(isset($_GET['id']) && $row['gender'] == 'Male') { echo "checked"; } ?>> Male
                      </label>
                    </div>
                    <div class="radio">
                      <label>
                        <input type="radio" name="gender" id="female" value="Female"
                        <?php if(isset($_GET['id']) && $row['gender'] == 'Female') { echo "checked"; } ?>> Female
                      </label>
                    </div>                        
                  </div>
      				  </div>
      				</div>
      				<div class="col-lg-12">
      				  <div class="col-lg-6">
                  <div class="form-group">
                    <label for="addr">Address</label>
                    <textarea name="addr" id="addr" class="form-control" rows="3"><?php if(isset($_GET['id'])) { echo $row['addr']; } ?></textarea>
                  </div>
				        </div>
      				  <div class="col-lg-6">
                  <div class="form-group">
                    &nbsp;
                  </div>
                </div>
				      </div>
				    </fieldset>

    				<div class="col-lg-12">
              <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
