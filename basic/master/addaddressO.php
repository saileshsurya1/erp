<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

 <?php

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $org_id = $_POST['org_id'];
    $addrss_type = mysqli_real_escape_string($con,$_POST['addrss_type']);
    $sid =   $_POST['sid'];
    $did =   $_POST['did'];
    // $bid =   $_POST['bid'];
    $addrs_1 =  mysqli_real_escape_string($con, $_POST['addrs_1']);
    $addrs_2 =  mysqli_real_escape_string($con, $_POST['addrs_2']);
    $addrs_3 =  mysqli_real_escape_string($con, $_POST['addrs_3']);
    $pin_code =  mysqli_real_escape_string($con, $_POST['pin_code']);
    $gst_no =  mysqli_real_escape_string($con, $_POST['gst_no']);
    $created_on = date('Y-m-d H:i:s');
    
    $insquery = "INSERT INTO `pur_address`( `org_id`,`addrss_type`,`sid`, `did`, `addrs_1`, `addrs_2`, `addrs_3`,`pin_code`,`gst_no`, `created_on`, `status`) VALUES ('$org_id','$addrss_type','$sid', '$did', '$addrs_1', '$addrs_2', '$addrs_3','$pin_code','$gst_no', '$created_on', '1')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {
      $msg = "<p style='color:#1578a5;'><strong>Address added successfully</strong></p>";
    }
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Address Already added</strong></p>";
    }
  }
?>

<?php
  if (isset($_POST['upusrsbmt'])) {

    $id=$_GET['id'];
        $org_id = $_POST['org_id'];
    $addrss_type = mysqli_real_escape_string($con,$_POST['addrss_type']);
       $sid =   $_POST['sid'];
    $did =   $_POST['did'];
    // $bid =   $_POST['bid'];
    $addrs_1 =  mysqli_real_escape_string($con, $_POST['addrs_1']);
    $addrs_2 =  mysqli_real_escape_string($con, $_POST['addrs_2']);
    $addrs_3 =  mysqli_real_escape_string($con, $_POST['addrs_3']);
    $pin_code =  mysqli_real_escape_string($con, $_POST['pin_code']);
    $gst_no =  mysqli_real_escape_string($con, $_POST['gst_no']);

    $updqry = "UPDATE `pur_address` SET `org_id`='$org_id',`addrss_type`='$addrss_type' ,`sid`='$sid',`did`='$did',`addrs_1`='$addrs_1',`addrs_2`='$addrs_2',`addrs_3`='$addrs_3',`pin_code`='$pin_code',`gst_no`='$gst_no' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {
      $msg = "<p style='color:#1578a5;'><strong>Address details updated successfully</strong></p>";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT x.*,y.`sname`,z.`distname`,a.`organisation` FROM `pur_address` x,`prj_state` y,`prj_district` z,`prj_organisation` a where x.`sid`=y.`id` AND x.`org_id`=a.`id` AND x.`did`=z.`id` AND x.`id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if (isset($_GET['id'])) { echo "Update Address : Suryam Group";} else { echo "Add Address : Suryam Group";} ?></title>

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
      
      var org_id = $("#org_id").val();
      var addrss_type = $("#addrss_type").val();
      var sid = $("#sid").val();
      var did = $("#did").val();
      var gst_no = $("#gst_no").val();
      var pin_code = $("#pin_code").val();
   

      // Checking for Blank Fields.

      if( org_id == ''){
         $('#org_id').css("border","2px solid #ec1313");
        alert("Select Organisation.");
        $('#org_id').focus();
        return false;

      }
            else if( addrss_type ==''){
         $('#org_id').css("border","1px solid #D3D3D3");



        $('#addrss_type').css("border","2px solid #ec1313");
        alert("Select Addres Type.");
        $('#addrss_type').focus();
        return false;
      }

      else if( sid ==''){
         $('#org_id,#addrss_type').css("border","1px solid #D3D3D3");



        $('#sid').css("border","2px solid #ec1313");
        alert("Select State Name.");
        $('#sid').focus();
        return false;
      }

      else if( did ==''){
        $('#org_id,#addrss_type,#sid').css("border","1px solid #D3D3D3");

        $('#did').css("border","2px solid #ec1313");
        alert("Select District Name.");
        $('#did').focus();
        return false;
      }
      // else if( bid ==''){
      //   $('#sid,#did').css("border","1px solid #D3D3D3");

      //   $('#bid').css("border","2px solid #ec1313");
      //   alert("Select Block Name.");
      //   $('#bid').focus();
      //   return false;
      // }
      // else if( addrs_1 ==''){
      //   $('#sid,#did,#bid').css("border","1px solid #D3D3D3");

      //   $('#addrs_1').css("border","2px solid #ec1313");
      //   alert("Enter Addres Line 1.");
      //   $('#addrs_1').focus();
      //   return false;
      // }
      // else if( addrs_2 ==''){
      //   $('#sid,#did,#bid,#addrs_1').css("border","1px solid #D3D3D3");

      //   $('#addrs_2').css("border","2px solid #ec1313");
      //   alert("Enter Addres Line 2.");
      //   $('#addrs_2').focus();
      //   return false;
      // }
      // else if( addrs_3 ==''){
      //   $('#sid,#did,#bid,#addrs_1,#addrs_2').css("border","1px solid #D3D3D3");

      //   $('#addrs_3').css("border","2px solid #ec1313");
      //   alert("Enter Addres Line 3.");
      //   $('#addrs_3').focus();
      //   return false;
      // }
      else if( gst_no ==''){
        $('#sid,#did,#bid,#addrs_1,#addrs_2,#addrs_3').css("border","1px solid #D3D3D3");

        $('#gst_no').css("border","2px solid #ec1313");
        alert("Enter GST No.");
        $('#gst_no').focus();
        return false;
      }
else if(isNaN(gst_no.charAt(0))){
      $('#sid,#did,#bid,#addrs_1,#addrs_2,#addrs_3').css("border","1px solid #D3D3D3");

        $('#gst_no').css("border","2px solid #ec1313");
        alert("First Two Characters Sholud Be In Numbers.");
        $('#gst_no').focus();
        return false;
}
else if(isNaN(gst_no.charAt(1))){
      $('#sid,#did,#bid,#addrs_1,#addrs_2,#addrs_3').css("border","1px solid #D3D3D3");

        $('#gst_no').css("border","2px solid #ec1313");
        alert("First Two Characters Sholud Be In Numbers.");
        $('#gst_no').focus();
        return false;
}
     else if( gst_no.length ==''){
        $('#sid,#did,#bid,#addrs_1,#addrs_2,#addrs_3').css("border","1px solid #D3D3D3");

        $('#gst_no').css("border","2px solid #ec1313");
        alert("Enter GST No.");
        $('#gst_no').focus();
        return false;
      }
      else if( gst_no.length != 15){
        $('#sid,#did,#bid,#addrs_1,#addrs_2,#addrs_3').css("border","1px solid #D3D3D3");

        $('#gst_no').css("border","2px solid #ec1313");
        alert("Maximum 15 Characters Are Allowed");
        $('#gst_no').focus();
        return false;
      }
            else if( pin_code.length != 6){
        $('#sid,#did,#bid,#addrs_1,#addrs_2,#addrs_3,#gst_no').css("border","1px solid #D3D3D3");

        $('#pin_code').css("border","2px solid #ec1313");
        alert("Pin Code Shoould be in 6 Numbers.");
        $('#pin_code').focus();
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
      $("#sid").change(function() { 
        var state_id = $(this).val();
        if(state_id != "") {
          $.ajax({
            url:"get_districts.php",
            data:{s_id:state_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#did").html(resp);
            }
          });
        } 
      });
    });
</script>

<!-- <script>
    $(document).ready(function() {
      $("#did").change(function() { 
        var district_id = $(this).val();
        if(district_id != "") {
          $.ajax({
            url:"get_blocks.php",
            data:{d_id:district_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#bid").html(resp);
            }
          });
        } 
      });
    });
</script> -->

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
                    <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Address Details :"; } else { echo "Add Address" ;} ?></h4>
                </div>
                <!-- /.col-lg-12 -->
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				      </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
        					<a href="mngaddress.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
        				</span><br><br>
               
					<form name="form" method="post" class="forms-sample">
            <!-- START OF ADDRESS DETAILS -->
            <fieldset style="margin-left: 10px;">

                            <div class="col-lg-12">
                                          <div class="col-lg-4">
              <div class="form-group">
                <label for="">Organisation</label>
         
              
                <select name="org_id" id="org_id" class="form-control">
                          <?php if(isset($_GET['id'])) { 

                                    echo '<option value="'. $row->org_id . '">' . $row->organisation .'</option>';
                                    }
                                    ?> 
                <option value="">--Select--</option>
                <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                 while ($roworg = mysqli_fetch_object($orgn)) { 
                     echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                  } ?>
              </select>
              </div>
            </div>
                                          <div class="col-lg-4">        
                    <div class="form-group">
                                <label for="addrss_type">Address Type</label>
                      <select name="addrss_type" id="addrss_type" class="form-control" >
                           <?php if(isset($_GET['id'])) { // Only for Update Purpose

                                    echo '<option value="'. $row->addrss_type . '">' . $row->addrss_type .'</option>';
                                    }
                                    ?> 
                   
                                    <option value="">--Select--</option> 
                                    <option value="Billing Address">Billing Address</option>              
                                    <option value="Shipping Address">Shipping Address</option>
                                </select>
                            </div>
              </div> 
                        <div class="col-lg-2">        
                    <div class="form-group"> 
                    <label for="sname">State Name</label>
                <select name="sid" class="form-control" id="sid" >
                  <?php
                                    if(isset($_GET['id'])) { // Only for Update Purpose

                                    echo '<option value="'. $row->sid . '">' . $row->sname .'</option>';
                                    }
                                    ?> 
                 
                                    <option value="">--Select State--</option>
                      <?php
                        $prjqry = "SELECT * FROM `prj_state` where `status`='1' ORDER BY `id`"; 
                        $fetprjqry=mysqli_query($con,$prjqry); 

                        while ($getprj = mysqli_fetch_object($fetprjqry))
                            { 
                            echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
                            }
                      ?>
                </select>
                            </div>
                        </div>

                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="distname">District Name</label>
                                <select name="did" class="form-control" id="did" >
                                   
                             <?php
                                    if(isset($_GET['id'])) { // Only for Update Purpose

                                    echo '<option value="'. $row->did . '">' . $row->distname .'</option>';
                                    }
                                    ?> 
                                 <option value="">--Select District--</option>                            
                                     
                                </select>
                            </div>
                        </div>
<!--               <div class="col-lg-4">        
                    <div class="form-group">
                                <label for="blockname">Block Name</label>
                      <select name="bid" id="bid" class="form-control" >
                                <?php
                                    //if(isset($_GET['id'])) { // Only for Update Purpose

                                    //echo '<option value="'. $getpname->id . '">' . $getpname->blockname .'</option>';
                                    //}
                                    ?> 

                                    <option value="">--Select Block--</option>               
                                </select>
                            </div>
              </div> -->

                    </div>
              <div class="col-lg-12">
                <div class="col-lg-4">        
                  <div class="form-group"> 
                    <label for="addrs_1">Addres Line 1</label>
                     <input type="text" name="addrs_1" value="<?php if(isset($_GET['id'])){ echo $row->addrs_1;} ?>" id="addrs_1" class="form-control" autocomplete="off" placeholder="Addres Line 1">

                  </div>
                </div>
                           <div class="col-lg-4">        
                  <div class="form-group"> 
                    <label for="addrs_2">Addres Line 2</label>
                     <input type="text" name="addrs_2" value="<?php if(isset($_GET['id'])){ echo $row->addrs_2;} ?>" id="addrs_2" class="form-control" autocomplete="off" placeholder="Addres Line 2">

                  </div>
                </div>
                <div class="col-lg-4">        
                  <div class="form-group"> 
                    <label for="addrs_3">Addres Line 3</label>
                     <input type="text" name="addrs_3" value="<?php if(isset($_GET['id'])){ echo $row->addrs_3;} ?>" id="addrs_3" class="form-control" autocomplete="off" placeholder="Addres Line 3">

                  </div>
                </div>
              </div>
                 <div class="col-lg-12">
                  <div class="col-lg-4">        
                  <div class="form-group"> 
                    <label for="pin_code">PIN Code</label>
                     <input type="text" name="pin_code" value="<?php if(isset($_GET['id'])){ echo $row->pin_code;} ?>" id="pin_code" class="form-control" autocomplete="off" placeholder="PIN Code">

                  </div>
                </div>
                <div class="col-lg-4">        
                  <div class="form-group"> 
                    <label for="gst_no">GST No.</label>
                     <input type="text" name="gst_no" value="<?php if(isset($_GET['id'])){ echo $row->gst_no;} ?>" id="gst_no" class="form-control" autocomplete="off" placeholder="GST No." style="text-transform:uppercase">

                  </div>
                </div>
              </div>
<!--  -->

              <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
            </fieldset>
            <!-- END OF ADDRESS DETAILS -->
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
