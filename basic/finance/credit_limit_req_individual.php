<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>
<?php
  if(isset($_POST['crdtsbmt'])) // Add query
  {
      $created_on = date('Y-m-d H:i:s');
      $random = date("Ymdhis");
      $created_by=$_SESSION['ERP_SESS_ID'];
      $mymsg=  $_POST['mymsg'];
      $emp_name_spcl=$_POST['emp_name_spcl'];   
      $crdt_amt_spcl=$_POST['crdt_amt_spcl'];
      $qryvndr = mysqli_query($con,"INSERT INTO `prj_credit_lmt_empl` (`unique_id`,`emp_name_spcl`,`crdt_amt_spcl`,`created_on`,`status`,`created_by`,`mymsg`) VALUES ('$random','$emp_name_spcl','$crdt_amt_spcl','$created_on','1','$created_by','$mymsg') ");
             $last_id = mysqli_insert_id($con);
                $squeryl = mysqli_query($con,"INSERT INTO `prj_credit_lmt_empl_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$last_id','$mymsg','$created_by','$created_on','0')");
       if($qryvndr){
                   $msg = "Employee Credit Limit Generated Successfully.";
                   echo "<script>window.location.href = 'vw_credit_limit_req_emp.php?msg=$msg';</script>";
                  }
        $last_id = mysqli_insert_id($con);
        $frstapprvr ="82";
        $status_type = "Added";
         $notmsg = "Employee Credit Limit " . $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Pending For First Stage Approval ";
     sendWfnotification($con,$notmsg,$last_id,"Employee Credit Limit","","",$frstapprvr,"finance/vw_credit_limit_req_emp.php",$created_by);
  }
?>
<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Credit Limit Request :"; } else { echo "Credit Limit Request :" ;} ?> : Suryam Group</title>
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
    <link rel="shortcut icon" href="images/favicon.png" />
    <style>
      label{
        text-align: center;
      }
      .glyphicon{
        line-height: 0 !important;
      }
    </style>
<!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->

<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
  $(document).ready(function() { 
    startclock ();
  })
</script>
<script>
  $(function () {
      $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<script>
  $(document).ready(function () {
      $('#vndr_id').selectize({
          sortField: 'text'
      });
      $('#suplr_id').selectize({
          sortField: 'text'
      });
      $('#emplr_id').selectize({
          sortField: 'text'
      });
  });
</script>
<!-- <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".addProblem"); //Fields wrapper
    var add_button      = $(".AddPrblm"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
        $(wrapper).append('<div class="col-lg-12" id= "append"><div class="col-lg-3"><div class="form-group"><label for="name">Select Employee Name</label><select name="emp_name_spcl[]" id="emp_name_spcl'+x+'"  data-id="'+x+'" class="form-control project"><option value="">------ SELECT ------</option><?php $efqs=mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1'");  while ($getqrys = mysqli_fetch_object($efqs)) { echo '<option value="'. $getqrys->id . '">' . $getqrys->fullname .'</option>'; }?></select></div></div><div class="col-lg-3"><div class="form-group"><label for="amount">Amount</label><input type="text" name="crdt_amt_spcl[]" onKeyPress="return validateNumber(event)"  id="crdt_amt_spcl'+x+'" placeholder="Amount" class="form-control" required autocomplete="off"></div></div><label>Action</label><br><button class="btn btn-danger remove_problem" style="margin-top:5px;">X</button></div></div>'); //add input box
      }
    });

    $(wrapper).on("click",".remove_problem", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    });
  });
</script> -->
</head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../header.php'); // include Header Portion ?>
         <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><b><?php if(isset($_GET['id'])) { echo "Update Employee Credit Limit Request Details :"; } else { echo "Employee Credit Limit Request Details:" ;} ?></b></h3>

            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the credit limit request form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

                <!-- /.row -->
      <div class="row">
        <span style="float:right;">
          <button onClick='javascript:location.href="vw_credit_limit_req_emp.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>
        <?php 
          if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
        ?>

      <form name="form" method="post" class="forms-sample">
        
  
      <fieldset id="vndr" style="margin-top: 20px;">
          <legend><h3><b>Employee Credit Limit</b></h3></legend>
          <div class="addProblem">
          <div class="col-lg-12 ">

            <div class="col-lg-3">
              <div class="form-group">
                <label for="name">Select Employee Name</label>
               <select id="emp_name_spcl" name="emp_name_spcl" class="form-control select2">
                    <option value="">---- Select ----</option>
                       <?php 
                          $pq = "SELECT * FROM mstr_emp WHERE status='1'";
                             $pfq=mysqli_query($con,$pq); 
                           while ($pgq = mysqli_fetch_object($pfq))
                            { 
                                $select='';
                                if($pgq->id==$_REQUEST['emp_name_spcl']){
                                    $select='selected';
                                }
                             echo '<option value="'. $pgq->id . '"'.$select.'>' . $pgq->fullname .'</option>';
                            }   
                           ?>
                 </select>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="amount">Amount</label>
                  <input type="text" name="crdt_amt_spcl" onKeyPress="return validateNumber(event)"  id="crdt_amt_spcl" placeholder="Amount" class="form-control" required autocomplete="off">
              </div>
            </div>
            <!-- <div class="col-lg-2">
              <div class="form-group">
                <label>Add More </label>
                <div id="AddPrblm">
                  <button class="btn btn-primary AddPrblm" id="addprblm">+</button>
                </div>
              </div>
            </div> -->
            </div>
          </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="amount">Message</label>
                   <textarea name="mymsg" id="mymsg" placeholder="Enter Message" class="form-control" autocomplete="off"></textarea>
              </div>
            </div>
          
          
        </fieldset>
               <script type="text/javascript">
                    function validateNumber(event) {
                    var key = window.event ? event.keyCode : event.which;
                    if (event.keyCode === 8 || event.keyCode === 46) {
                    return true;
                    } else if ( key < 48 || key > 57 ) {
                    return false;
                    } else {
                    return true;
                    }
                    };
               </script>
       <!--         <script type="text/javascript">
      $('#s_period').keypress(function(evt) {
  evt = (evt) ? evt : window.event;
  var charCode = (evt.which) ? evt.which : evt.keyCode;
  if (charCode == 8 || charCode == 37) {
    return true;
  } else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
    return false;
  } else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
    return false;
  }
  return true;
});
     </script>  -->
     <script type="text/javascript">
      $('#crdt_amt_spcl').keypress(function(evt) {
  evt = (evt) ? evt : window.event;
  var charCode = (evt.which) ? evt.which : evt.keyCode;
  if (charCode == 8 || charCode == 37) {
    return true;
  } else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
    return false;
  } else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
    return false;
  }
  return true;
});
     </script> 
                <div class="col-lg-12">
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "upcrdtsbmt";} else{echo "crdtsbmt";}?>" id="crdtsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
<script>

  // Initialize Select2 for the dropdowns

  $(document).ready(function() {

    $('.select2').select2();

  });

</script>
<script>
 $(function() 
 { 
      $( "#datepicker" ).datepicker({
      changeMonth:true,
      changeYear:true,
      yearRange:"-100:+0",
      dateFormat:"dd MM yy"
     });
 });
</script>




    </body>

</html>

