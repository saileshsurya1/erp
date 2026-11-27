<?php require_once('../auth.php'); ?>

<?php require_once('authSadmin.php'); ?>

<?php require_once('../config.php'); ?>

<?php



if (isset($_POST['salaslip'])) {

   $employee_name_id = $_POST['employee_name_id'];

   $month_name = mysqli_real_escape_string($con, $_POST['month_name']);

   $total_days = $_POST['total_days'];

   $present_days = $_POST['present_days'];

   $total_gross_earn =$_POST['total_gross_earn'];

   $total_earn_amnt = $_POST['total_earn_amnt'];

   $net_amnt = $_POST['net_amnt'];

   $created_on =  date('Y-m-d H:i:s');



   $insqry = "INSERT INTO hr_salary_slip(employee_name_id,month_name,total_days,present_days,total_gross_earn,total_earn_amnt,net_amnt,created_on,status) VALUES('$employee_name_id','$month_name','$total_days','$present_days','$total_gross_earn','$total_earn_amnt','$net_amnt','$created_on','1')";



   $sql=mysqli_query($con, $insqry);



   if($sql){

    $msg = "Salary Slip Generated Successfully For The Employee";

   }

}





 ?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Salary Slip :" ;} ?> : Suryam Group</title>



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

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>

   $(function () {

    $('#datetimepicker1').datetimepicker({



        format:'YYYY,MMM',

    });

  });

</script>

<script>

function sum()

{



var month = document.getElementById('month_name').value;





let nofdays = moment(month, 'YYYY-MMM').daysInMonth();



 document.getElementById('total_days').value = nofdays;





}

</script>



<script>



  $(document).ready(function() {

    $("#employee_name_id").change(function() { 



      var employee = $(this).val();

      

      

      if(employee != "") {

        $.ajax({

          url:"check_salslip.php",

          data:{employee_id:employee},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var empinfo = str.split("*");

           

            document.getElementById("com_emp_id").value = empinfo[0];

            document.getElementById("pan_no").value = empinfo[1];

            document.getElementById("pf_acc_no").value = empinfo[2];

            document.getElementById("uan_no").value = empinfo[3];

            document.getElementById("department").value = empinfo[4];

            document.getElementById("designation").value = empinfo[5];

            document.getElementById("location").value = empinfo[6];

            document.getElementById("join_date").value = empinfo[7];

            

           

            

            // alert(str);

          }

        });

      } 

           

    });

  });

</script>



<script>



  $(document).ready(function() {

    $("#present_days").keyup(function() { 

      var employee = $("#employee_name_id").val();

      var total =  $("#total_days").val();

      var present =  $("#present_days").val();

      //var present = $("#present_days").val();

      if(employee != "") {

        $.ajax({

          url:"check_sal_earn.php",

          data:{employee_id:employee, tid:total, pid:present},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $("#earn").html(resp);

            

            // alert(str);

          }

        });

      }  



    });

  });

</script>



<script>



  $(document).ready(function() {

    $("#present_days").keyup(function() {  

      var employee = $("#employee_name_id").val();

      var total =  $("#total_days").val();

      var present =  $("#present_days").val();

      

      if(employee != "") {

        $.ajax({

          url:"check_sal_deduct.php",

          data:{employee_id:employee, tid:total, pid:present},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $("#deduct").html(resp);

           

            

           

            

            // alert(str);

          }

        });

      } 



    });

  });

</script>

<script> // New One

    $(document).ready(function() {

      $("#employee_name_id").change(function() { 

        var emp = $(this).val();

      

        if(emp != "") {

          $.ajax({

            url:"check_alloc.php",

            data:{emp_id:emp},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

             



              var data = resp.split("-");

              $("#allocation").html(data[0]);

              if(data[1]==1) {

                document.getElementById("month_name").readOnly = false; 

               document.getElementById("present_days").readOnly = false;

                            }

                            else

                            {

               document.getElementById("month_name").readOnly = true;

              document.getElementById("present_days").readOnly= true;



                            }

            }

          });

        } 

     });

    });

</script>

<script> // New One

    $(document).ready(function() {

   $("#month_name").focusout(function() { 

       var emp = $("#employee_name_id").val();

        var mnth = $("#month_name").val();

   

      

        if(emp != "") {

          $.ajax({

            url:"check_alloc.php",

            data:{employee:emp,month:mnth},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

             



              var data = resp.split("-");

              $("#allocation").html(data[0]);

              if(data[1]==1) {

               

               document.getElementById("present_days").readOnly = true;

                            }

                            else

                            {

               

              document.getElementById("present_days").readOnly=false;



                            }

            }

          });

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

                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Salary Slip :" ;} ?></h4>

               <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

               <span style="float:right;">

                            <a href="mngsalslip.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

                         </span>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

         

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->   



                 <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

                    <fieldset>

                         <legend><h5><b>Basic:</b></h5></legend>

               



                           <div class="col-lg-12"> 





                                      <div class="col-lg-6">  

                                                <div class="form-group">

                                                 <label for="employee_name_id">Employee Name</label>

                                                <select name="employee_name_id" id="employee_name_id"  class="form-control" >

                                                   



                                                      <option value="">--Select--</option>



                                                      <?php

                                                            $empqry = "SELECT x.`empname_id`,y.`fullname` FROM `hr_assign_department` x,`mstr_emp` y WHERE x.`empname_id`=y.`id` AND x.`status`='1' order by `fullname` ASC ";

                                                            $reemp= mysqli_query($con, $empqry);

                                                            while ($emp = mysqli_fetch_object($reemp))

                                                            {

                                                                echo '<option value="'. $emp->empname_id .'">'. $emp->fullname .'</option> ';

                                                            }

                                                         ?>

                                                  </select>

                                                                

                                                </div>

                                            </div>

                                                <div class="col-lg-6">  

                                                <div class="form-group">

                                                <label for="month_name">Month</label>

                                        <div class='input-group date' id='datetimepicker1'>

                                                <input type="text" name="month_name" id="month_name" placeholder="YYYY-MM" value="" class="form-control datepicker" autocomplete="off" onblur="return sum();">

                                            <span class="input-group-addon">

                                                                      <span class="glyphicon glyphicon-calendar"></span>

                                                                    </span>

                                      </div>

                                                                

                                                </div>

                                            </div>  

                                           





                            </div>

                         <div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="allocation"></p></b>

                        </div>

                            <div class="col-lg-12">  

                                   <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="com_emp_id">Employee ID</label>

                                          <input type="text" name="com_emp_id" id="com_emp_id" placeholder="Employee ID" value="" class="form-control" autocomplete="off" readonly="">          

                                    </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                    <label for="pan_no">Income Tax Number (PAN)</label>

                                             <input type="text" name="pan_no" id="pan_no" placeholder="Income Tax Number (PAN)" value="" class="form-control" autocomplete="off" readonly="">         

                                    </div>

                                </div>

                            

                            </div>

                            <div class="col-lg-12">  

                                   <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="pf_acc_no">PF Account Number</label>

                                          <input type="text" name="pf_acc_no" id="pf_acc_no" placeholder="PF Account Number" value="" class="form-control" autocomplete="off" readonly="">          

                                    </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                    <label for="uan_no">Universal Account Number (UAN)</label>

                                             <input type="text" name="uan_no" id="uan_no" placeholder="Universal Account Number (UAN)" value="" class="form-control" autocomplete="off" readonly="">         

                                    </div>

                                </div>

                            

                            </div>

                            <div class="col-lg-12">  

                                   <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="department">Department</label>

                                          <input type="text" name="department" id="department" placeholder="Department" value="" class="form-control" autocomplete="off" readonly="">          

                                    </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                    <label for="designation">Designation</label>

                                             <input type="text" name="designation" id="designation" placeholder="Designation" value="" class="form-control" autocomplete="off" readonly="">         

                                    </div>

                                </div>

                            

                            </div>

                            <div class="col-lg-12">  

                                   <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="location">Location</label>

                                          <input type="text" name="location" id="location" placeholder="Location" value="" class="form-control" autocomplete="off" readonly="">          

                                    </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                    <label for="join_date">Date Of Joining</label>

                                             <input type="text" name="join_date" id="join_date" placeholder="Date Of Joining" value="" class="form-control" autocomplete="off" readonly="">         

                                    </div>

                                </div>

                            

                            </div>





                         </fieldset>

                         <fieldset>

                         <legend><h5><b>Attendance Details:</b></h5></legend>



                         <div class="col-lg-12">  

                                   <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="total_days">Total Days</label>

                                          <input type="text" name="total_days" id="total_days" placeholder="Total Days" value="" class="form-control" autocomplete="off" readonly="">          

                                    </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                    <label for="present_days">Present Days</label>

                                             <input type="text" name="present_days" id="present_days" placeholder="Present Days" value="" class="form-control" autocomplete="off" >         

                                    </div>

                                </div>

                            

                            </div>

                        </fieldset>

                        <fieldset>

                         <legend><h5><b>Earnings:</b></h5></legend>

                         <div class="col-lg-12" id="earn">

                           

                         </div>



<div class="col-lg-12">  

                                   <div class="col-lg-4">  

                                    <div class="form-group">

                                     <label for="total_earning" style="margin-top: 25px;">Total Earnings:-</label>

                                        <!--  <input type="hidden" name="total_earning" id="total_earning" placeholder="Earning Type" value="Total Earnings" class="form-control" autocomplete="off" readonly="">  -->         

                                    </div>

                                </div>

                                <div class="col-lg-4">  

                                    <div class="form-group">

                                    <label for="total_earn_gross">Gross Salary</label>

                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                             <input type="text" name="total_gross_earn" id="total_gross_earn" placeholder="Gross Salary" value="" class="form-control totaladd" autocomplete="off" readonly="">  </div>       

                                    </div>

                                </div>

                                <div class="col-lg-4">  

                                    <div class="form-group">

                                    <label for="total_earn_amnt">Amount</label>

                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                             <input type="text" name="total_earn_amnt" id="total_earn_amnt" placeholder="Amount" value="" class="form-control totalamt" autocomplete="off" readonly="">   </div>      

                                    </div>

                                </div>

                            

                            </div>



                        </fieldset>

                         <fieldset>

                         <legend><h5><b>Deductions:</b></h5></legend>

                         <div class="col-lg-12" id="deduct">

                             

                         </div>

                         <div class="col-lg-12">  

                                   <div class="col-lg-4">  

                                    <div class="form-group">

                                     <label for="total_deduct" style="margin-top: 25px;">Total Deductions:-</label>

                                                 

                                    </div>

                                </div>

                                <div class="col-lg-4">  

                                    <div class="form-group">

                                    <label for="total_gross_deduct">Gross Salary</label>

                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                             <input type="text" name="total_gross_deduct" id="total_gross_deduct" placeholder="Gross Salary" value="" class="form-control totalgross" autocomplete="off" readonly="">  </div>       

                                    </div>

                                </div>

                                <div class="col-lg-4">  

                                    <div class="form-group">

                                    <label for="total_deduct_amnt">Amount</label>

                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                             <input type="text" name="total_deduct_amnt" id="total_deduct_amnt" placeholder="Amount" value="" class="form-control totaldeduct" autocomplete="off" readonly="">   </div>      

                                    </div>

                                </div>

                            

                            </div>





                        </fieldset>

                         <fieldset>

                         <legend><h5><b>Net Amount:</b></h5></legend>





                     <div class="col-lg-12">  

                                   <div class="col-lg-4">  

                                    <div class="form-group">

                                     <label for="total_deduct" style="margin-top: 25px;">Net Amount:-</label>

                                       

                                    </div>

                                </div>

                                <div class="col-lg-4">  

                                    <div class="form-group">

                                    <label for="net_gross_salary">Gross Salary</label>

                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                             <input type="text" name="net_gross_amnt" id="net_gross_amnt" placeholder="Gross Salary" value="" class="form-control" autocomplete="off" readonly="" onmouseout="return sum1();">  </div>       

                                    </div>

                                </div>

                                <div class="col-lg-4">  

                                    <div class="form-group">

                                    <label for="net_amnt">Amount</label>

                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                             <input type="text" name="net_amnt" id="net_amnt" placeholder="Amount" value="" class="form-control" autocomplete="off" readonly="" onmouseover="return sum1();">   </div>      

                                    </div>

                                </div>

                            

                            </div>

</fieldset>

<script>

    



    function sum1(){

         var a = $("#total_gross_earn").val();

      var b =  $("#total_earn_amnt").val();

       var c = $("#total_gross_deduct").val();

      var d =  $("#total_deduct_amnt").val();



      var e = (b-d).toFixed(2);

      var f = (a-c).toFixed(2);

      document.getElementById("net_gross_amnt").value=f;

        document.getElementById("net_amnt").value=e;





}





    



</script>

<script type="text/javascript">

    

$(document).ready(function(){



$("#salaslip").click(function(){



    var employee_name_id = $("#employee_name_id").val();

    var month_name = $("#month_name").val();

    var total_days = $("#total_days").val();

    var present_days =$("#present_days").val();



if (employee_name_id == ''){

$('#employee_name_id').css("border","2px solid #ec1313");

alert("Select Employee Name.");

$('#employee_name_id').focus();

return false;

}

else if (month_name == '') {

$('#employee_name_id').css("border","1px solid #D3D3D3");



$('#month_name').css("border","2px solid #ec1313");

alert("Enter Month Name.");

$('#month_name').focus();

return false;

}

else if (present_days == '') {

$('#employee_name_id,#month_name,#present_days').css("border","1px solid #D3D3D3");



$('#present_days').css("border","2px solid #ec1313");

alert("Enter Present Days.");

$('#present_days').focus();

return false;

}

else if (parseInt(present_days) > parseInt(total_days)) {

$('#employee_name_id,#month_name,#present_days').css("border","1px solid #D3D3D3");



$('#present_days').css("border","2px solid #ec1313");

alert("Present Days Can't be Greater Than Total Days.");

$('#present_days').focus();

return false;

}

else{



    return true;

}



});



});

</script>

<div class="col-lg-12">

                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upsalaslip"; } else { echo "salaslip" ;} ?>" id="salaslip"

                   value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">

                </div> 



                     </form> 

      

          

              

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

