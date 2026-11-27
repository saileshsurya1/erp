<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>



<?php
//Code for resignation entry
 if(isset($_POST['resignsbmt'])) // Add query
  {
    $emp = $_POST['emp'];
    $srvc_reg_id = $_POST['srvc_reg_id'];
   
      $joindt = date("Y-m-d", strtotime($_POST['joindt']));
    $regndt = date("Y-m-d", strtotime($_POST['regndt']));
      
    $lastdt = date("Y-m-d", strtotime($_POST['lastdt']));
     
    $reg_type = $_POST['reg_type'];
    $termination_dt = $_POST['regndt'];
    $noticeprd = $_POST['noticeprd'];
    $totalprd = $_POST['totalprd'];
   
    $noticeprd_apc = $_POST['noticeprd_apc'];
    $leaversn = $_POST['leaversn'];
    $widrw_date = '';
    $widrw_msg = '';
    $extnsn_date = '';
    $extnsn_msg = '';
      $dsgntn = '';
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');
      if($regndt == $lastdt )
      {
         $closing_status = '0'; 
      }
      else if($regndt > $lastdt)
      {
         $closing_status = '0'; 
      }
      else if($created_on > $lastdt)
      {
         $closing_status = '0'; 
      }
      else{
          $closing_status = '1'; 
      }

    if($_FILES['attach_resig_file']['name']!="") {
// Upload the file on `uploads` folder
$path = "resignation_file/";  

   if( is_dir($path) === false ) { mkdir($path); }

	// Rename image name if same name exist
	$imgname = pathinfo($_FILES['attach_resig_file']['name'], PATHINFO_FILENAME);
    $extension = pathinfo($_FILES['attach_resig_file']['name'], PATHINFO_EXTENSION);

	 $k = 0; 
   $document_photos = $imgname . '.' . $extension;
		
    
   while(is_file($path.$document_photos)) 
    {
     $k++;
     $document_photos = $imgname . $k . '.' . $extension;
    }	

	move_uploaded_file($_FILES["attach_resig_file"]["tmp_name"], $path.$document_photos);  // Successfully Uploaded Files
} else { $document_photos = ""; }	
	

    $insquery = "INSERT INTO `fin_fnf` (`emp`, `joindt`, `reg_type`,`regndt`, `lastdt`,`noticeprd`,`dsgntn`, `totalprd`, `leaversn`, `created_by`, `created_on`, `status`,`srvc_reg_id`, `noticeprd_apc`, `attach_resig_file`, `widrw_date`, `widrw_msg`, `extnsn_date`, `extnsn_msg`, `closing_status`) VALUES ('$emp', '$joindt', '$reg_type', '$regndt', '$lastdt', '$noticeprd', '$dsgntn', '$totalprd', '$leaversn', '$empid','$created_on', '1', '$srvc_reg_id', '$noticeprd_apc', '$document_photos', '$widrw_date', '$widrw_msg', '$extnsn_date', '$extnsn_msg', '$closing_status')";
    $sql = mysqli_query($con, $insquery);
    $lstinid = mysqli_insert_id($con);

    if ($sql) {
       //Add approval details in hr_fin_fnf_appr.
        $apprinsert = mysqli_query($con,"INSERT INTO `hr_fin_fnf_appr` (`fin_fnf_id`, `appr_status`, `act_time`, `act_prsn`,`created_on`,`status`, `reject_msg`) VALUES ('$lstinid', '0', '', '', '$created_on', '1', '')");
       
      //$msg = "<p style='color:#1578a5;'><strong>Resignation details have been registered successfully</strong></p>";
        echo "<script>window.location.href='mng_resignation.php';</script>";
    }

    else {
      $msg = "<p style='color:#1578a5;'><strong>Unable register the resignation details</strong></p>";
    }
  }
?>

<?php 
  if(isset($_POST['upresigsbmt'])) // Update query
  {
    $id = $_POST['row_id'];
   // $emp = $_POST['emp'];
    
    $lastdt = date("Y-m-d", strtotime($_POST['lastdt']));
    $ntcprd = $_POST['noticeprd'];
    $totalprd = $_POST['totalprd'];
   

   $updsql=mysqli_query($con,"UPDATE `fin_fnf` SET `lastdt`='$lastdt', `noticeprd`='$ntcprd', `totalprd`='$totalprd' WHERE `id`='$id'");

    
      //$errod = mysqli_error($con);
   if($updsql) { 
      $msg="Resignation Details Updated Successfully.";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_fnf` WHERE `id`=".$id);
    $row = mysqli_fetch_array($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
		<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: resignation_entry.php
            # About Page: This page is used for enter resignation details to database.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-08-06 

            # Modification By: Sradha Suman Behera
            # Modification Date: 2021-08-23,2022-08-09,2022-11-14

            # Linked Page(s): mng_resignation.php,get_empdata_resign.php(AJAX)
            # Database Tables: mstr_emp,hr_employee_service_register,fin_fnf,hr_department,hr_location

        -->
       
      
        <title>Add FnF : Suryam Group</title>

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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <script src="js/test.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <!-- moment.js CDNs -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
        <!-- moment.js CDNs -->
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>//Script code for clock 
        $(document).ready(function() { 
          startclock ();
        })
        </script>

        <script src="https://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
		<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>  

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!------script for submit form validation--------->
<script>

  // Form Validation
  $(document).ready(function(){
  	
    $("#resignsbmt").click(function(){
      
      var emp = $("#emp").val();
      //var joindt = $("#joindt").val();
      var regndt = $("#regndt").val();
      var lastdt = $("#lastdt").val();
      //var totalamt = $("#totalamt").val();
      // var noticeprd = $("#noticeprd").val();
      var noticeprd_apc = $("#noticeprd_apc").val();
      //var docsub = $("#docsub").val();
      var leaversn = $("#leaversn").val();

      // Checking for number Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( emp ==''){
        $('#emp').css("border","2px solid #ec1313");
        alert("Select the Employee name");
        $('#emp').focus();
        return false;
      }

      /*else if( joindt ==''){
        $('#emp').css("border","1px solid #D3D3D3");

        $('#joindt').css("border","2px solid #ec1313");
        alert("Provide The Joining Date of The Employee");
        $('#joindt').focus();
        return false;
      }*/

      else if( regndt ==''){
        $('#emp').css("border","1px solid #D3D3D3");

        $('#regndt').css("border","2px solid #ec1313");
        alert("Provide The Resignation Date of The Employee");
        $('#regndt').focus();
        return false;
      }

      else if( lastdt ==''){
        $('#emp, #regndt').css("border","1px solid #D3D3D3");

        $('#lastdt').css("border","2px solid #ec1313");
        alert("Provide The Last Working Date of The Employee");
        $('#lastdt').focus();
        return false;
      }
        else if(new Date(lastdt) < new Date(regndt)){
        $('#emp, #regndt').css("border","1px solid #D3D3D3");

        $('#lastdt').css("border","2px solid #ec1313");
        alert("Last Working Date should be equal and greater than resignation date.");
        $('#lastdt').focus();
        return false;
      }

      /*else if( totalamt ==''){
        $('#emp, #joindt, #regndt, #lastdt').css("border","1px solid #D3D3D3");

        $('#totalamt').css("border","2px solid #ec1313");
        alert("Provide Total Amount To Be Paid To The Employee");
        $('#totalamt').focus();
        return false;
      }*/

      /*else if( !totalamt.match(numbers)){
        $('#totalamt').css("border","2px solid #ec1313");
        alert("Provide Total Amount In Numbers or Decimals");
        $('#totalamt').focus();
        return false;
      }
*/
      // else if( noticeprd ==''){
      //   $('#emp, #joindt, #regndt, #lastdt, #totalamt').css("border","1px solid #D3D3D3");

      //   $('#noticeprd').css("border","2px solid #ec1313");
      //   alert("Provide The Notice Period of The Employee");
      //   $('#noticeprd').focus();
      //   return false;
      // }

      /*else if( dsgntn ==''){
        $('#emp, #joindt, #regndt, #lastdt, #totalamt').css("border","1px solid #D3D3D3");

        $('#dsgntn').css("border","2px solid #ec1313");
        alert("Mention The Designation of The Employee");
        $('#dsgntn').focus();
        return false;
      }

      else if( docsub ==''){
        $('#emp, #joindt, #regndt, #lastdt, #totalamt, #dsgntn').css("border","1px solid #D3D3D3");

        $('#docsub').css("border","2px solid #ec1313");
        alert("Select Whether All The Documents Have Been Submitted Or Not");
        $('#docsub').focus();
        return false;
      }*/
        else if( noticeprd_apc ==''){
        $('#emp, #regndt, #lastdt').css("border","1px solid #D3D3D3");

        $('#noticeprd_apc').css("border","2px solid #ec1313");
        alert("Provide Company Notice Period for The Employee.");
        $('#noticeprd_apc').focus();
        return false;
      }


      else if( leaversn ==''){
        $('#emp, #regndt, #lastdt, #noticeprd_apc').css("border","1px solid #D3D3D3");

        $('#leaversn').css("border","2px solid #ec1313");
        alert("Briefly Explain The Reason of Employee's Resignation");
        $('#leaversn').focus();
        return false;
      }

      else {
        return true;
      }

    });
  });

</script>
<!------script for Update form validation--------->
<script>

  // Form Validation
  $(document).ready(function(){
  	
    $("#upresigsbmt").click(function(){
      
     /*var regndt = moment($("#regndt").val()).format('Y-D-M');
     var regndt = moment($("#lastdt").val()).format('Y-D-M');
     var regndt = moment($("#plastdt").val()).format('Y-D-M');*/
      var regndt = $("#regndt").val();
      date1 = regndt.split("-").reverse().join("-");
      var lastdt = $("#lastdt").val();
      date2 = lastdt.split("-").reverse().join("-");
      var plastdt = $("#plastdt").val();
      date3 = plastdt.split("-").reverse().join("-");
        alert(date1);
        alert(date2);
        alert(date3);
      
     
      var noticeprd_apc = $("#noticeprd_apc").val();
      
      if((date2 < date1) || (date2 >= date3)){
        $('#lastdt').css("border","2px solid #ec1313");
        alert("Last working date should be in between your resignation date and privious last working date.");
        $('#lastdt').focus();
        return false;
      }
        else {
        return true;
      }

     
     /*if(regndt =< lastdt || lastdt < plastdt){
        $('#emp').css("border","2px solid #ec1313");
        alert("Last working date should be in between your resignation date and privious last working date.");
        $('#emp').focus();
        return false;
      }
    else {
        return true;
      }
*/
    });
  });

</script>

<script>//Code for date time picker. 
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({
      format:'DD-MM-YYYY',
    });
  });
    
</script>

<script type="text/javascript">//Code for notice period calculation . 

  function dfrnc()
  {
  
  var jnDate = document.getElementById('joindt').value;
  var rsgnDate = document.getElementById('regndt').value;
  var lstDate = document.getElementById('lastdt').value;
 
  let joindt = moment(jnDate, 'DD-MM-YYYY');
  let regndt = moment(rsgnDate, 'DD-MM-YYYY');
  let lastdt = moment(lstDate, 'DD-MM-YYYY');
//alert (jnDate);
//alert (lastdt);

  let ntcPeriod = moment.duration(lastdt.diff(regndt));
  let duration = moment.duration(lastdt.diff(joindt));

  let ntctime = ntcPeriod.format("d");
  let durtime = duration.format("y [Years] M [Months] d [Days]");

  document.getElementById('noticeprd').value = ntctime;
  document.getElementById('totalprd').value = durtime;

  }
</script>

<script type="text/javascript">//AJAX code for get employee data from database. 
 function loaddata()
{
    
 
	var name = document.getElementById("emp").value;
        //alert(name);
 if(name)
 {
	 //alert(name);
  $.ajax({
  type: "post",
  url: "get_empdata_resign.php",
  data: {
   user_name:name,
  },
       dataType: "json",
  success: function (echo) {
    //We get the element having id of display_info and put the response inside it
      $('#srvc_reg_id').val(echo.srvcreg_id);
      //alert(echo.doj);
      $('#joindt').val(echo.doj);
	  $('#dept_id').val(echo.dept_id);
      
	  $('#loc_id').val(echo.loc_id);
	  $('#department').val(echo.department);
	  $('#location').val(echo.location);
  }
  });
 } 
else
 {
  $( '#display_info' ).html("Please Enter Some Words");
 }	
 
} 
    
/* function loaddata()
{
    
 
	var name = document.getElementById("emp").value;
        alert(name);
 if(name)
 {
  $.ajax({
  type: "post",
  url: "get_empdata_resign.php",
  data: {
   user_name:name,
  },
       dataType: "json",
  success: function (echo) {
   // We get the element having id of display_info and put the response inside it
   $('#emp1').val(echo.name);
      $('#emp2').val(echo.price);
  }
  });
 }
	
 else
 {
  $( '#display_info' ).html("Please Enter Some Words");
 }
}
     */

</script>
<script>

  // Script for show and hide resignation type lable.
  $(document).ready(function(){
      $("#tplbt").hide();
$('#rtype').on('change', function() {
  var test = $(this).val();
       
        //$("#option" + test).show();
        if ( test == '1')
         {
                                                                                  
         $("#tplb").show();
           $("#tplbt").hide();
        }
             
        else{
        $("#tplbt").show();
           $("#tplb").hide();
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
                                                     <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Resignation Details :"; } else { echo "Add Resignation Details" ;} ?></h4>
                                               </div>
                                               <!-- /.col-lg-12 -->
				                         </div>
			   
                                            <!-- /.row -->
                                     <div class="row">
                                     <!-- Body Starts Here -->
		                                               <span style="float:right;">
        					                                 <a href="mng_resignation.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>
        				                               </span>
                                                       <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					                                   <form name="form" method="post" action="resignation_entry.php" class="forms-sample" enctype="multipart/form-data">
                                                        <!-- START OF Employee DETAILS -->
                                                          <fieldset style="margin-left: 10px;">
                                                              <legend><h5><b style="color: #752c2c;">Employee Details:</b></h5></legend>
                                                                  <div class="col-lg-12">
                                                                         <!-- Used For Auto Typing Search -->				
                                                                         <script type="text/javascript">
                                                                              $(document).ready(function () {
                                                                                 $('#emp').selectize({
                                                                                    sortField: 'text'
                                                                                 });
                                                                                });
                                                                          </script>	
                                                                          <!-- //Used For Auto Typing Search -->	
                                                                            <div class="col-lg-3 col-md-6">
                                                                                  <div class="form-group">
                                                                                       <label for="emp">Employee Name</label>
                                                                                       <?php
                                                                                                if(isset($_GET['id'])) { // Only for Update Purpose

                                                                                                 $enameqry=mysqli_query($con,"SELECT x.fullname,y.emp FROM `mstr_emp` x, `fin_fnf` y WHERE x.`id`= y.`emp` AND x.`status`='1' AND y.`id`=".$_GET['id']." AND x.`id`!= ".$_SESSION['ERP_SESS_ID']);

                                                                                                 $getename = mysqli_fetch_object($enameqry);
                                                                                                  ?>
                                                                                                 <input type="text" name="" id="" class="form-control" value="<?php echo $getename->fullname; ?>" readonly>
                                                                                                 <input type="hidden" name="row_id" value="<?php echo $_GET['id']; ?>">
                                                                                                 <?php }
                                                                                               else{
                                                                                            ?>
                                                                                       <select name="emp" id="emp" class="form-control" onchange="loaddata();" required>
                                                                                          
                                                                                       <option value=''>Type to Select Name</option>
                                                                                            <?php

                                                                                                 
                                                                                          $qry = "SELECT `id`, `fullname` FROM `mstr_emp` WHERE `id` <> ".$_SESSION['ERP_SESS_ID']." AND `status`='1' AND `id` NOT IN(SELECT `emp` FROM `fin_fnf` WHERE id IN (SELECT MAX(`id`) FROM `fin_fnf` GROUP BY `emp` ) AND `closing_status` IN ('1', '0', '4')) ORDER BY `fullname` ASC";

                                                                                                  $fqry = mysqli_query($con, $qry);

                                                                                                   while ($getqry = mysqli_fetch_object($fqry)) {
                                                                                            echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'</option>';
                                                                                                   }
                                                                                                 ?>
                                                                                           </select>
                                                                                      <?php } ?>
                                                                                            <input type="hidden" name="srvc_reg_id" id="srvc_reg_id" class="form-control" placeholder="dd-mm-yyyy"  value="<?php if(isset($_GET['id'])) { echo $row['srvc_reg_id']; } ?>" >
                                                                                            </div>
                                                                                            </div>
				                                                        
                                                                                          <div class="col-lg-3 col-md-6">
                                                                                              <div class="form-group">
                                                                                                  <label for="joindt">Date of Joining</label>
                      
                                                                                                  <input type="text" name="joindt" id="joindt" class="form-control" placeholder="dd-mm-yyyy"  value="<?php if(isset($_GET['id'])) { $jdt=$row['joindt']; echo $jodt = date('d-m-Y', strtotime($jdt)); } ?>" readonly>
                        
                                                                                               </div> 
                                                                                          </div>
              
				                                                                          <div class="col-lg-3 col-md-6">
                                                                                             <div class="form-group">
                                                                                                <label for="dept_id">Department</label>
                                                                                                 <?php if(isset($_GET['id'])) { $ftchdept = mysqli_query($con, "SELECT x.dept_name FROM hr_department x,fin_fnf y WHERE x.id = y.dept_id AND y.id =" .$row['id']);
                                                                                                        $dept= mysqli_fetch_object($ftchdept);} ?>
                                                                                                    <input type="text" name="department" id="department" placeholder="Department"class="form-control" value="<?php if(isset($_GET['id'])) { echo $dept['dept_name']; } ?>" readonly>
					                                                                                <input type="hidden" name="dept_id" id="dept_id" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row['dept_id']; } ?>" >
                                                                                             </div>
                                                                                           </div>
				                                                                           <div class="col-lg-3 col-md-6">
                                                                                              <div class="form-group">
                                                                                                 <label for="loc_id">Location</label>
                                                                                                  <?php if(isset($_GET['id'])) { $ftchlname = mysqli_query($con, "SELECT x.lname FROM hr_location x,fin_fnf y WHERE x.id = y.loc_id AND y.id =" .$row['id']);
                                                                                                        $loc= mysqli_fetch_object($ftchlname);} ?>
                                                                                                 <input type="text" name="location" id="location" placeholder="Location"class="form-control" value="<?php if(isset($_GET['id'])) { echo $loc['lname']; } ?>" readonly>
					                                                                             <input type="hidden" name="loc_id" id="loc_id" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row['loc_id']; } ?>">
                                                                                              </div>
                                                                                           </div>
               
				                                                    </div>
				  
				  
				  
				  
				                                                    <div class="col-lg-12">
                                                                        
                                                                        
                                                                        
                                                                                 <div class="col-lg-3 col-md-6">
                                                                                  <div class="form-group">
                                                                                       <label for="type">Type of Resignation</label>
                                                                                      
                                                                                       <select name="reg_type" id="rtype" class="form-control" required>
                                                                                           <?php if(isset($_GET['id'])){ ?> 
                                                                                            <option value="<?php echo $row['reg_type']; ?>"><?php if($row['reg_type'] == '1'){ echo 'Self Resigned'; }else if($row['reg_type'] == '2'){ echo 'Terminate'; }else{ echo'hi'; }  ?></option>
                                                                                           <?php }else{ ?>
                                                                                       <option value=''>Select Type</option>
                                                                                           <option value='1'>Self Resigned</option>
                                                                                           <option value='2'>Terminate</option>
                                                                                           <?php } ?>
                                                                                      </select>
                                                                                           
                                                                                            </div>
                                                                                            </div>                                                               
                                                                             <div class="col-lg-3 col-md-6">
                                                                                  <div class="form-group">
                                                                                      <label for="regndt" id="tplb">Date of Resignation</label>
                                                                                      <label for="regndt" id="tplbt">Date of Termination</label>
                                                                                    <div class='input-group date' id='datetimepicker2'>
                                                                                      <input type="text" name="regndt" id="regndt" class="form-control datepicker" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row['regndt'])); } ?>" onblur="return dfrnc();" <?php if(isset($_GET['id'])) { echo 'readonly';}?>>
                                                                                       <span class="input-group-addon">
                                                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                                                       </span>
                                                                                     </div> 
                                                                                     </div>
                                                                               </div>
                                                                               <div class="col-lg-3 col-md-6">
                                                                                  <div class="form-group">
                                                                                     <label for="lastdt">Last Date of Working</label>
                                                                                     <div class='input-group date' id='datetimepicker3'>
                                                                                       <input type="text" name="lastdt" id="lastdt" class="form-control datepicker" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row['lastdt'])); } ?>" onblur="return dfrnc();">
                                                                                     <span class="input-group-addon">
                                                                                       <span class="glyphicon glyphicon-calendar"></span>
                                                                                     </span>
                                                                                     </div> 
                                                                                  </div>
                                                                                </div>
                                                                               <?php if(isset($_GET['id'])) { ?>
                                                                               <input type="hidden" name="" id="plastdt" class="form-control datepicker" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row['lastdt'])); } ?>">
                                                                                <?php } ?>
                                                                                <div class="col-lg-3 col-md-6">
                                                                                    <div class="form-group">
                                                                                    <label for="totalprd">Total Working Period</label>
                                                                                      <input type="text" name="totalprd" id="totalprd" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row['totalprd']; } ?>" readonly>
                                                                                   </div>
                                                                                </div>
              
				
				                                                    </div>
           
                                         </fieldset>
                                          <!-- END OF BANK DETAILS -->

            <!-- START OF OFFICIAL DETAILS -->
    				<fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Official Details:</b></h5></legend>
    				  
              <div class="col-lg-12">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                      <label for="noticeprd">Notice Period</label>
                      <div class="input-group">
                        <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row['noticeprd']; } ?>" readonly>
						
                        <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                      </div>
                  </div>
                </div>
				<div class="col-lg-3 col-md-6">
                  <div class="form-group">
                      <label for="noticeprd_apc">Notice Period As Per Company</label>
                      <input type="text" name="noticeprd_apc" id="noticeprd_apc" class="form-control" placeholder="Notice period as per company" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row['noticeprd_apc']; } ?>" <?php if(isset($_GET['id'])) { echo readonly; }  ?>>
                  </div>
                </div>
                
                <div class="col-lg-5 col-md-8">
                    <div class="form-group">
                         <label for="attach_resig_file">File Attachment</label>
                         <input type="file" name="attach_resig_file" id="attach_resig_file" class="form-control" <?php if(isset($_GET['id'])){ echo readonly; } ?> >
				    </div>
                  
                </div>
               
              </div>   
              <div class="col-lg-12">
                <div class="col-lg-5 col-md-8">
                    <div class="form-group">
                        <label for="leaversn">Reason of Leave</label>
                        <textarea name="leaversn" id="leaversn" class="form-control" rows="4" placeholder="Explain the reason of leave" style="resize: none;" <?php if(isset($_GET['id'])) { echo readonly; }  ?>><?php if(isset($_GET['id'])) { echo $row['leaversn']; } ?></textarea>
                   </div>
                 </div>
               </div>
                       
    				</fieldset>
            <!-- END OF OFFICIAL DETAILS -->

            <div class="col-lg-12">
    				  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upresigsbmt"; } else { echo "resignsbmt" ;} ?>" id="<?php if(isset($_GET['id'])) { echo "upresigsbmt"; } else { echo "resignsbmt" ;} ?>" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
