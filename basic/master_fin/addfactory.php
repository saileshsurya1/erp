<?php require_once('../auth.php'); ?>
<?php 
    require_once('../config.php'); 
    include_once('../erp_reports/all_activity/function.php');
?>

<?php
    $session_id  = $_SESSION['ERP_SESS_ID'];
    $ip_address  = mysqli_real_escape_string($con,$_SERVER['REMOTE_ADDR']);
?>

<?php

  if(isset($_POST['usrsbmt'])) // Add query
  {

    $factory_name =  mysqli_real_escape_string($con, $_POST['factory_name']);
    $contact_person =  mysqli_real_escape_string($con, $_POST['contact_person']);
    $factory_incharge =  mysqli_real_escape_string($con, $_POST['factory_incharge']);
    $address1 =  mysqli_real_escape_string($con, $_POST['address1']);
    $address2 =  mysqli_real_escape_string($con, $_POST['address2']);
    $address3 =  mysqli_real_escape_string($con, $_POST['address3']);
    $location =  mysqli_real_escape_string($con, $_POST['location']);
    $contact =  mysqli_real_escape_string($con, $_POST['contact']);
    $email =  mysqli_real_escape_string($con, $_POST['email']);
    $country =  mysqli_real_escape_string($con, $_POST['country']);
    $state =  mysqli_real_escape_string($con, $_POST['state']);
    $city =  mysqli_real_escape_string($con, $_POST['city']);
    $zipcode =  mysqli_real_escape_string($con, $_POST['zipcode']);


    $created_on = date('Y-m-d H:i:s');
    
     $insquery = "INSERT INTO `crmwtp_factory` (`factory_name`,`factory_incharge`,`contact_person`, `address1`,`address2`,`address3`,`location`,`cell`,`email`,`country`,`state`,`city`,`zipcode`,`created_on`, `status`) VALUES ('$factory_name','$factory_incharge', '$contact_person', '$address1','$address2','$address3','$location','$contact','$email','$country','$state','$city','$zipcode', '$created_on', '1')"; 

    $sql = mysqli_query($con, $insquery);

    if ($sql) {
      $msg = "<p style='color:#1578a5;'><strong>Factory added successfully</strong></p>";
    }
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Factory can not be added</strong></p>";
    }
    
    $module = "Master Data";
    $sub_module = "General";
    $sub_sub_module = "Manage Factory";

    $sts_dtls = "INITIAL RAISE";

    $module_dtls ="master_fin/mngfactory.php";

    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id, $sub_sub_module, '');
  }
?>

<?php
  if (isset($_POST['upusrsbmt'])) {

    $id=$_GET['id'];
    $factory_name =  mysqli_real_escape_string($con, $_POST['factory_name']);
    $contact_person =  mysqli_real_escape_string($con, $_POST['contact_person']);
    $factory_incharge =  mysqli_real_escape_string($con, $_POST['factory_incharge']);
    $address1 =  mysqli_real_escape_string($con, $_POST['address1']);
    $address2 =  mysqli_real_escape_string($con, $_POST['address2']);
    $address3 =  mysqli_real_escape_string($con, $_POST['address3']);
    $location =  mysqli_real_escape_string($con, $_POST['location']);
    $contact =  mysqli_real_escape_string($con, $_POST['contact']);
    $email =  mysqli_real_escape_string($con, $_POST['email']);
    $country =  mysqli_real_escape_string($con, $_POST['country']);
    $state =  mysqli_real_escape_string($con, $_POST['state']);
    $city =  mysqli_real_escape_string($con, $_POST['city']);
    $zipcode =  mysqli_real_escape_string($con, $_POST['zipcode']);


    $updqry = "UPDATE `crmwtp_factory` SET `factory_name`='$factory_name',`factory_incharge`='$factory_incharge',`contact_person`='$contact_person',`address1`='$address1',`address2`='$address2',`address3`='$address3',`location`='$location',`cell`='$contact',`email`='$email',`country`='$country',`state`='$state',`city`='$city',`zipcode`='$zipcode' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {
      $msg = "<p style='color:#1578a5;'><strong>Factory details updated successfully</strong></p>";
    }
    $module = "Master Data";
    $sub_module = "General";
    $sub_sub_module = "Manage Factory";

    $sts_dtls = "Edit Data";

    $module_dtls ="master_fin/mngfactory.php";

    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id, $sub_sub_module, '');
    
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `crmwtp_factory` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if (isset($_GET['id'])) { echo "Update Factory : Suryam Group";} else { echo "Add Factory : Suryam Group";} ?></title>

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
        
        var factory_name = $("#factory_name").val();
        var factory_incharge = $("#factory_incharge").val();
        var address1 = $("#address1").val();
        var contact = $("#contact").val();
        var email = $("#email").val();

        // Checking for Blank Fields.

        if( factory_name ==''){
          $('#factory_name').css("border","2px solid #ec1313");
          alert("Provide Factory Name");
          $('#factory_name').focus();
          return false;
        }

        else if( factory_incharge ==''){
          $('#factory_name').css("border","1px solid #D3D3D3");

          $('#factory_incharge').css("border","2px solid #ec1313");
          alert("Provide Contact Person of The Factory");
          $('#factory_incharge').focus();
          return false;
        }
        else if( address1 ==''){
          $('#factory_name,#factory_incharge').css("border","1px solid #D3D3D3");

          $('#address1').css("border","2px solid #ec1313");
          alert("Provide Address of The Factory");
          $('#address1').focus();
          return false;
        }
        else if( contact ==''){
          $('#factory_name,#factory_incharge,#address1').css("border","1px solid #D3D3D3");

          $('#contact').css("border","2px solid #ec1313");
          alert("Provide Contact No of The Factory");
          $('#contact').focus();
          return false;
        }
        else if( email ==''){
          $('#factory_name,#factory_incharge,#address1,#contact').css("border","1px solid #D3D3D3");

          $('#email').css("border","2px solid #ec1313");
          alert("Provide Email Id of The Factory");
          $('#email').focus();
          return false;
        }

        else {
          return true;
        }

      });

      $("#factory_incharge").change(function() { 
      var factory_incharge = $(this).val();

      if(factory_incharge != "") {
        $.ajax({
          url:"getemployeedetails.php",
          data:{contact_person:factory_incharge},
          type:'POST',

          success:function(response) {

            var resp = JSON.parse($.trim(response));

            $('#contact').val(resp['emp_contact']);
            $('#email').val(resp['emp_email']);
            $('#contact_person').val(resp['emp_name']);


          }

        });

      } 
      else if(contact_person ==''){
         
         $('#contact').val('');
         $('#email').val('');

      }

    });


    });

   /* function getContactdetails()
    {
      
    }*/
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
                  <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Factory :"; } else { echo "Add Factory" ;} ?></h4>
                </div>
                <!-- /.col-lg-12 -->
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				      </div>
			   
              <!-- /.row -->
              <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
        					<a href="mngfactory.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
        				</span>
               
                <form name="form" method="post" class="forms-sample">
                <!-- START OF DEPARTMENT DETAILS -->
                <fieldset style="margin-left: 10px;">
                  <legend><h5><b style="color: #752c2c;">Factory details</b></h5></legend>
                  <div class="col-lg-12">
                    <div class="col-lg-5 col-md-5 col-sm-5">
                      <div class="form-group">
                        <label for="factory_name">Factory Name</label>
                        <input type="text" class="form-control" name="factory_name" id="factory_name" placeholder="Name of The Factory" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->factory_name; } ?>">
                      </div>
                    </div>
                    
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-5 col-md-5 col-sm-5">
                      <div class="form-group">
                        <label for="address1">Address1</label>
                        <input type="text" class="form-control" name="address1" id="address1" placeholder="Eneter Address1" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->address1; } ?>">
                      </div>
                    </div>
                    <div class="col-lg-7 col-md-7 col-sm-7">
                      <div class="form-group">
                        <label for="address2">Address2</label>
                        <input type="text" class="form-control" name="address2" id="address2" placeholder="Eneter Address2" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->address2; } ?>">
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-5 col-md-5 col-sm-5">
                      <div class="form-group">
                        <label for="address3">Address3</label>
                        <input type="text" class="form-control" name="address3" id="address3" placeholder="Eneter Address3" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->address3; } ?>">
                      </div>
                    </div>
                    <div class="col-lg-7 col-md-7 col-sm-7">
                      <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" class="form-control" name="location" id="location" placeholder="Eneter Location" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->location; } ?>">
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-lg-12">
                    <div class="col-lg-5 col-md-5 col-sm-5">
                      <div class="form-group">
                        <label for="country">Country</label>
                        <select class="form-control" name="country" id="country">
                          <?php
                            if (isset($_GET['id'])) {
                              echo "<option value='".$row->country."'>".$row->country."</option>";
                            }
                          ?>
                          <option value="">Select</option>
                          <option value="India">India</option>
                         <!--  <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                          <option value="Sri Lanka">Sri Lanka</option>
                          <option value="Bangladesh">Bangladesh</option>
                          <option value="Thailand">Thailand</option> -->
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-7 col-md-7 col-sm-7">
                      <div class="form-group">
                        <label for="state">State</label>
                         <select class="form-control" name="state" id="state">
                          <?php
                            $blstid = $row->state;
                            $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$blstid'");
                            $fst = mysqli_fetch_object($sqr);
                            echo "<option value='".$fst->id."'>".$fst->sname."</option>";
                          ?>
                          <option value="">Select</option>
                          <?php
                            $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                            while ($fthst = mysqli_fetch_object($sqr)) {
                              echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-5 col-md-5 col-sm-5">
                      <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" class="form-control" name="city" id="city" placeholder="Eneter City" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->city; } ?>">
                      </div>
                    </div>
                    <div class="col-lg-7 col-md-7 col-sm-7">
                      <div class="form-group">
                        <label for="zipcode">Zipcode</label>
                        <input type="text" class="form-control" name="zipcode" id="zipcode" placeholder="Eneter Zipcode" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->zipcode; } ?>">
                      </div>
                    </div>
                  </div>
                  <legend><h5><b style="color: #752c2c;">Factory Incharge details</b></h5></legend>
                  <div class="col-lg-12">
                    <div class="col-lg-5 col-md-5 col-sm-5">
                      <div class="form-group">
                        <label for="description">Factory Incharge</label>
                        <?php 
                            $sql1 = "SELECT * FROM `mstr_emp` x  where x.`status`='1'";
                            $res1 = mysqli_query($con, $sql1);
                            if(mysqli_num_rows($res1) > 0) {
                              echo '<select class="form-control" name="factory_incharge" id="factory_incharge" required >';
                              echo "<option value=''>--Select--</option>";
                              $sel='';
                              while($row1 = mysqli_fetch_object($res1)) {
                                if(isset($_GET['id'])) { if($row1->id==$row->factory_incharge){ $sel='selected';}else{ $sel='';} }
                                echo "<option value='".$row1->id."'".$sel." >".$row1->fullname."</option>";
                              }
                              echo '</select>';
                            }
                         ?>
                       <input type="hidden" class="form-control" name="contact_person" id="contact_person" placeholder="Name of The Factory" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->contact_person; } ?>"> 
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-5 col-md-5 col-sm-5">
                      <div class="form-group">
                        <label for="contact">Contact</label>
                        <input type="text" class="form-control" name="contact" id="contact" placeholder="Eneter Contact no" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->cell; } ?>">
                      </div>
                    </div>
                    <div class="col-lg-7 col-md-7 col-sm-7">
                      <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" class="form-control" name="email" id="email" placeholder="Eneter Email Id" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->email; } ?>">
                      </div>
                    </div>
                  </div>

                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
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
