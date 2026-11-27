<?php require_once('../auth.php'); ?>

<?php require_once('authSadmin.php');?>

<?php require_once('../config.php'); ?>



<?php

if (isset($_POST['mobpoli'])) {

    $pname_id  = $_POST['pname_id'];

    $job_conf  = $_POST['job_conf'];

    $amount    = $_POST['amount'];

    $bank_name = mysqli_real_escape_string($con, $_POST['bank_name']);

    $check_no  = mysqli_real_escape_string($con, $_POST['check_no']);

    $handset   = mysqli_real_escape_string($con, $_POST['handset']);

    $bill_no   = mysqli_real_escape_string($con, $_POST['bill_no']);

    $created_on = date('Y-m-d H:i:s');





    $qry = "INSERT INTO hr_mobile_policy(pname_id,job_conf,amount,bank_name,check_no,handset,bill_no,created_on,status) VALUES('$pname_id','$job_conf','$amount','$bank_name','$check_no','$handset','$bill_no','$created_on','1')";

    $insqry = mysqli_query($con, $qry);



    if ($insqry) {

        $msg="Mobile Policy Added Successfully.";

    }

}





 ?>

 <?php 

if (isset($_POST['upmobpoli'])) { //update query



    $id = $_GET['id'];

    $job_conf  = $_POST['job_conf'];

       $amount = $_POST['amount'];

    $bank_name = mysqli_real_escape_string($con, $_POST['bank_name']);

    $check_no  = mysqli_real_escape_string($con, $_POST['check_no']);

    $handset   = mysqli_real_escape_string($con, $_POST['handset']);

    $bill_no   = mysqli_real_escape_string($con, $_POST['bill_no']);



    $qryy = "UPDATE hr_mobile_policy SET job_conf='$job_conf',amount='$amount',bank_name='$bank_name',check_no='$check_no',handset='$handset',bill_no='$bill_no' WHERE id=".$id;



    $upqry = mysqli_query($con, $qryy);



    if ($upqry) {

        

        $msg ="Mobile Policy Updated Successfully";

    }



    

}





?>

<?php 

if (isset($_GET['id'])){ //fetch query

    $id = $_GET['id'];



$ftqry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `hr_mobile_policy` x, `mstr_emp` y WHERE x.`pname_id` = y.`id` AND x.`id`='$id'");

$result = mysqli_fetch_object($ftqry);

}



?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Mobile Policy : : Suryam Group</title>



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

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

    

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>



<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>

   $(function () {

    $('#datetimepicker1').datetimepicker({



      format:'YYYY-MM-DD',

    });

  });

</script>



<script> // New One

    $(document).ready(function() {

      $("#pname_id").change(function() { 

        var emp = $(this).val();

      

        if(emp != "") {

          $.ajax({

            url:"check_mob.php",

            data:{emp_id:emp},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

             



              var data = resp.split("-");

              $("#emppp").html(data[0]);

              if(data[1]==1) {

                document.getElementById("job_conf").readOnly = true;

              document.getElementById("amount").readOnly = true;

              document.getElementById("bank_name").readOnly = true;

              document.getElementById("handset").readOnly = true;

              document.getElementById("bill_no").readOnly = true;

              document.getElementById("check_no").readOnly = true;

                            }

                            else

                            {

               document.getElementById("job_conf").readOnly = false;

              document.getElementById("amount").readOnly = false; 

              document.getElementById("bank_name").readOnly = false;

              document.getElementById("handset").readOnly = false;

              document.getElementById("bill_no").readOnly = false;

              document.getElementById("check_no").readOnly = false;              

                            }

            }

          });

        } //else {

          //$("#gid").html("No records");

        //}

     });

    });

</script>

<script>

    

    $(document).ready(function(){

    $('#mobpoli').click(function(){



        var pname_id = $('#pname_id').val();

        var job_conf = $('#job_conf').val();

        var amount = $('#amount').val();

        var bank_name = $('#bank_name').val();

        // var check_no = $('#check_no').val();

        var handset =$('#handset').val();

        var bill_no = $('#bill_no').val();

        var no = /^-?\d*[.,]?\d{0,2}$/;



if (pname_id == '') {

$('#pname_id').css("border","1px solid #D3D3D3");



$('#pname_id').css("border","2px solid #ec1313");

alert("Select Employee");

$('#pname_id').focus();

return false;

}

else if (job_conf == '') {

$('#job_conf').css("border","1px solid #D3D3D3");



$('#job_conf').css("border","2px solid #ec1313");

alert("Enter Job Confirmation Date");

$('#job_conf').focus();

return false;

}

else if (amount == '') {

$('#pname_id,#job_conf').css("border","1px solid #D3D3D3");



$('#amount').css("border","2px solid #ec1313");

alert("Enter Amount");

$('#amount').focus();

return false;

}

else if (!amount.match(no)) {

$('#pname_id,#job_conf').css("border","1px solid #D3D3D3");



$('#amount').css("border","2px solid #ec1313");

alert("Enter Amount In Numbers");

$('#amount').focus();

return false;

}

else if (bank_name == '') {

$('#pname_id,#job_conf,#amount').css("border","1px solid #D3D3D3");



$('#bank_name').css("border","2px solid #ec1313");

alert("Enter Bank Name");

$('#bank_name').focus();

return false;

}

// else if (check_no == '') {

// $('#pname_id,#job_conf,#amount,#bank_name').css("border","1px solid #D3D3D3");



// $('#check_no').css("border","2px solid #ec1313");

// alert("Enter Check Number");

// $('#check_no').focus();

// return false;

// }

else if (handset == '') {

$('#pname_id,#job_conf,#amount,#bank_name').css("border","1px solid #D3D3D3");



$('#handset').css("border","2px solid #ec1313");

alert("Enter Handset Details");

$('#handset').focus();

return false;

}

else if (bill_no == '') {

$('#pname_id,#job_conf,#amount,#bank_name,#handset').css("border","1px solid #D3D3D3");



$('#bill_no').css("border","2px solid #ec1313");

alert("Enter Bill Number");

$('#bill_no').focus();

return false;

}

else

{

    return true;

}



});

});

</script>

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

                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Mobile Policy :" ;} ?></h4>

                         <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->   

                <span style="float:right;">

        <a href="mngmobpolicy.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

        </span>  

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                   <form name="form" method="post" class="forms-sample">

                    <fieldset>

                         <legend><h5><b>Basic:</b></h5></legend>





            <div class="col-lg-12">

                    

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="pname_id">Name</label>

                      <select name="pname_id" id="pname_id" class="form-control" >

                        <?php 

                          if (isset($_GET['id'])) {



                                                







                            echo '<option value="'. $result->pname_id .'">'. $result->fullname .'</option> ';

                            

                          }





                          ?>

                          <?php if(!isset($_GET['id'])){?>

                        

                                            

                            <option value="">--Select--</option>

                                    <?php

                                            $query = "SELECT * FROM mstr_emp WHERE status='1'";

                                            $resw = mysqli_query($con,$query);

                                            while ($resul = mysqli_fetch_object($resw))

                                            {

                                                 echo '<option value="'. $resul->id .'">'. $resul->fullname .'</option> ';

                                            }

                                   }?>

                        </select>

                       

                    </div>

                  </div>                  

                  <div class="col-lg-6">  

                    <div class="form-group"> 

                        <label for="job_conf">Date Of Job Confirmation</label>

                            <div class='input-group date' id='datetimepicker1'>

                              <input type="text" name="job_conf" id="job_conf" autocomplete="off" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->job_conf ;} ?>" class="form-control"  placeholder="YYYY-MM-DD">

                             <span class="input-group-addon">

                             <span class="glyphicon glyphicon-calendar"></span>

                        </span>

                      </div>

                    </div>

                  </div>



            </div>

            <div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="emppp"></p></b></div>

             <div class="col-lg-12">

                    

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="amount">Amount</label>

                      <div class="input-group">

                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                        <input type="text" name="amount" id="amount" value="<?php if(isset($_GET['id'])){ echo $result->amount ;} ?>"  class="form-control"  placeholder="Amount" autocomplete="off">

                      </div>

                       

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="bank_name">Bank Name</label>

                        <input type="text" name="bank_name" id="bank_name" value="<?php if(isset($_GET['id'])){ echo $result->bank_name ;} ?>" class="form-control"  placeholder="Bank Name" autocomplete="off"> 

                    </div>

                  </div>

            </div>

            <div class="col-lg-12">

                    

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="check_no">Security Cheque Number</label>

                        <input type="text" name="check_no" id="check_no" value="<?php if(isset($_GET['id'])){ echo $result->check_no ;} ?>" class="form-control"  placeholder="Security Cheque Number" autocomplete="off"> 

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="handset">Handset Details</label>

                        <input type="text" name="handset" id="handset" value="<?php if(isset($_GET['id'])){ echo $result->handset ;} ?>" class="form-control"  placeholder="Handset Details" autocomplete="off"> 

                    </div>

                  </div>

            </div>

            <div class="col-lg-12">

                    

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="bill_no">Bill Number</label>

                        <input type="text" name="bill_no" id="bill_no" value="<?php if(isset($_GET['id'])){ echo $result->bill_no ;} ?>" class="form-control"  placeholder="Bill Number" autocomplete="off"> 

                    </div>

                  </div>

                 

            </div>

        </fieldset> 



                <div class="col-lg-12">

                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upmobpoli"; } else { echo "mobpoli" ;} ?>" id="mobpoli"

                   value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">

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

