<?php require_once('../auth.php'); ?>

<?php require_once('authSadmin.php'); ?>

<?php require_once('../config.php'); ?>



<?php 

if(isset($_POST['salalloc'])){



    $emp_name_id = $_POST['emp_name_id'];

     $created_on = date('Y-m-d H:i:s');

    $unique_id = rand(10000,99999);



$sql = mysqli_query($con, "INSERT INTO hr_salary_allocation (emp_name_id,created_on,unique_id,status) VALUES ('$emp_name_id','$created_on','$unique_id','1')");





if($sql){

  $earning=count($_POST['earning_type']);



  for($i=0; $i<$earning; $i++){



   $earning_type =mysqli_real_escape_string($con, $_POST['earning_type'][$i]);

   $gross_earning =mysqli_real_escape_string($con, $_POST['gross_earning'][$i]);





   $insearn=mysqli_query($con, "INSERT INTO hr_salary_earning(earning_type,gross_earning,unique_id,status) VALUES('$earning_type','$gross_earning','$unique_id','1')");



  }

   $deduct=count($_POST['deduction_type']);



  for($i=0; $i<$deduct; $i++){



   $deduction_type =mysqli_real_escape_string($con, $_POST['deduction_type'][$i]);

   $gross_deduction =mysqli_real_escape_string($con, $_POST['gross_deduction'][$i]);





   $insearn=mysqli_query($con, "INSERT INTO hr_salary_deduction(deduction_type,gross_deduction,unique_id,status) VALUES('$deduction_type','$gross_deduction','$unique_id','1')");



  }





}



if($sql){



    $msg="Salary Allocation Added Successfully";

}







}





?>

<?php

 if(isset($_POST['upsalalloc'])){



   $id= $_GET['id'];

   $emp_name_id = $_POST['emp_name_id'];



   $upsql = mysqli_query($con, "UPDATE hr_salary_allocation SET emp_name_id='$emp_name_id' WHERE id=".$id);





   if($upsql){

    $delete_qry = mysqli_query($con , "DELETE from `hr_salary_earning` where `unique_id`='$_POST[unique_id]'"); 

    $delete_qry = mysqli_query($con , "DELETE from `hr_salary_deduction` where `unique_id`='$_POST[unique_id]'"); 



    $earning=count($_POST['earning_type']);



  for($i=0; $i<$earning; $i++){

    $unique_id = $_POST['unique_id'];

   $earning_type =mysqli_real_escape_string($con, $_POST['earning_type'][$i]);

   $gross_earning =mysqli_real_escape_string($con, $_POST['gross_earning'][$i]);





   $insearn=mysqli_query($con, "INSERT INTO hr_salary_earning(earning_type,gross_earning,unique_id,status) VALUES('$earning_type','$gross_earning','$unique_id','1')");



  }

   $deduct=count($_POST['deduction_type']);



  for($i=0; $i<$deduct; $i++){

    $unique_id = $_POST['unique_id'];

   $deduction_type =mysqli_real_escape_string($con, $_POST['deduction_type'][$i]);

   $gross_deduction =mysqli_real_escape_string($con, $_POST['gross_deduction'][$i]);





   $insearn=mysqli_query($con, "INSERT INTO hr_salary_deduction(deduction_type,gross_deduction,unique_id,status) VALUES('$deduction_type','$gross_deduction','$unique_id','1')");



  }











   }



   if($upsql){



    $msg="Salary Allocation Updated Successfully";

   }



 }



 ?>



<?php

 if (isset($_GET['id'])) {

     $id = $_GET['id'];



     $ftquery = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `hr_salary_allocation` x, `mstr_emp` y WHERE x.`emp_name_id`=y.`id` AND x.`status`='1' AND x.`id`=".$id);



     $result=mysqli_fetch_object($ftquery);

 }





 ?>







<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Salary Allocation :" ;} ?> Suryam Group</title>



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



<script> // New One

    $(document).ready(function() {

      $("#emp_name_id").change(function() { 

        var emp = $(this).val();

      

        if(emp != "") {

          $.ajax({

            url:"check_sal_emp.php",

            data:{emp_id:emp},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

             



              var data = resp.split("-");

              $("#employee").html(data[0]);

              if(data[1]==1) {

              document.getElementById("earning_type").disabled = true;

              document.getElementById("gross_earning").readOnly= true;

              document.getElementById("deduction_type").disabled = true;

              document.getElementById("gross_deduction").readOnly= true;

             

                            }

                            else

                            {

              document.getElementById("earning_type").disabled = false; 

               document.getElementById("gross_earning").readOnly = false;

               document.getElementById("deduction_type").disabled = false;

              document.getElementById("gross_deduction").readOnly= false;

                       

                            }

            }

          });

        } 

     });

    });

</script>



<script>

    $(document).ready(function(){

        $("#salalloc").click(function(){



            var emp_name_id = $("#emp_name_id").val();

            var earning_type =$("#earning_type").val();

            var gross_earning =$("#gross_earning").val();

            var deduction_type =$("#deduction_type").val();

            var gross_deduction = $("#gross_deduction").val();





 if( emp_name_id ==''){

$('#emp_name_id').css("border","2px solid #ec1313");

alert("Select Employee.");

$('#emp_name_id').focus();

return false;

}

else if( earning_type ==''){

$('#emp_name_id').css("border","1px solid #D3D3D3");



$('#earning_type').css("border","2px solid #ec1313");

alert("Select Earning Type.");

$('#earning_type').focus();

return false;

}

else if(gross_earning =='' || isNaN(gross_earning)){

$('#emp_name_id,#earning_type').css("border","1px solid #D3D3D3");



$('#gross_earning').css("border","2px solid #ec1313");

alert("Enter Gross Salary.");

$('#gross_earning').focus();

return false;

}

else if(deduction_type =='' ){

$('#emp_name_id,#earning_type,#gross_earning').css("border","1px solid #D3D3D3");



$('#deduction_type').css("border","2px solid #ec1313");

alert("Select Deduction Type.");

$('#deduction_type').focus();

return false;

}



else if(gross_deduction =='' || isNaN(gross_deduction)){

$('#emp_name_id,#earning_type,#gross_earning,#deduction_type').css("border","1px solid #D3D3D3");



$('#gross_deduction').css("border","2px solid #ec1313");

alert("Enter Gross Salary.");

$('#gross_deduction').focus();

return false;

}





else{



    return true;

}







        })

    })

    



</script>



<script type="text/javascript">

$(document).ready(function() {

    var max         = 5; //earning  Field

    var wrap        = $(".input_fields_wrap"); 

    var add         = $(".add_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="append" class="col-lg-12"> <div class="col-lg-4"> <div class="form-group">  <select name="earning_type[]" id="earnning_type" class="form-control" required="" > <option value="">--Select--</option> <option value="Basic Pay">Basic Pay</option> <option value="HRA">HRA</option>  <option value="Medical Allowance">Medical Allowance</option> <option value="Conveyance Allowance">Conveyance Allowance</option> <option value="Special Allowance">Special Allowance</option> </select> </div></div><div class="col-lg-3"> <div class="form-group">  <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span> <input type="text" name="gross_earning[]" id="gross_earning" value="" class="form-control" required="" autocomplete="off" placeholder="Gross Salary"> </div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 

          

        }



        

    });

   

    $(wrap).on("click",".remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#append').remove(); x--;

    })

});

</script>

<script>



$(document).ready(function() {

    var max         = 7; //deduct  Field

    var wrap        = $(".input_fields_wrapone"); 

    var add         = $(".addone_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendone" class="col-lg-12"> <div class="col-lg-4"> <div class="form-group"> <select name="deduction_type[]" id="deduction_type" class="form-control" required=""> <option value="">--Select--</option> <option value="Employeer Deduction EPF @12%">Employeer Deduction EPF @12%</option> <option value="Employee Deduction EPF @12%">Employee Deduction EPF @12%</option> <option value="Advance Salary">Advance Salary</option> <option value="Loan Advance">Loan Advance</option> <option value="Mobile Policy">Mobile Policy</option><option value="TDS">TDS</option><option value="Food Coupon">Food Coupon</option><option value="ESI Employers Contributions @3.25%">ESI Employers Contributions @3.25%</option><option value="ESI Employees Contributions @0.75%">ESI Employees Contributions @0.75%</option>  </select> </div></div><div class="col-lg-3"> <div class="form-group"> <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span> <input type="text" name="gross_deduction[]" id="gross_deduction" value="" class="form-control" required="" autocomplete="off" placeholder="Gross Salary"> </div></div></div><button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button></div>'); 

          

        }




  
                                                      

    });

   

    $(wrap).on("click",".removeone_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendone').remove(); x--;

    })

});

</script>

<script>



  $(document).ready(function() {

    $("#emp_name_id").change(function() { 

      var employee = $(this).val();

      

      if(employee != "") {

        $.ajax({

          url:"check_salary.php",

          data:{employee_id:employee},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var empinfo = str.split("-");

  

            document.getElementById("ctc_salary").value = empinfo[0];

            document.getElementById("dept").value = empinfo[1];

            document.getElementById("cost_cent").value = empinfo[2];



          }

        });

      } 



    });

  });

</script>

<script>

    <?php if(isset($_GET['id'])) {?>

 $(document).ready(function() {

   

      var employee = $("#emp_name_id").val();

      

      if(employee != "") {

        $.ajax({

          url:"check_salary.php",

          data:{employee_id:employee},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var empinfo = str.split("-");

  

            document.getElementById("ctc_salary").value = empinfo[0];

            document.getElementById("dept").value = empinfo[1];

            document.getElementById("cost_cent").value = empinfo[2];



          }

        });

      } 



    });

 

<?php }?>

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

                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Salary Allocation Form :" ;} ?></h4>

                     <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->   

                <span style="float:right;">

        <a href="mngsalalloc.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

        </span> 



                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                   <form name="form" method="post" class="forms-sample">

                    <fieldset>

                         <legend><h5><b>Basic:</b></h5></legend> 



                 <div class="col-lg-12">

                        <div class="col-lg-6">  

                        <div class="form-group">

                          <label for="emp_name_id">Employee Name</label>

                           <select name="emp_name_id" id="emp_name_id" class="form-control" >

                                        <?php    

                                            if(isset($_GET['id'])){

                                                 echo '<option value="'.$result->emp_name_id.'">'.$result->fullname.'</option>';

                                            }

                                         ?>

                                         <?php if(!isset($_GET['id'])) {?>

                                           <option value="">--Select--</option>

                                                <?php

                                                    $query = "SELECT * FROM mstr_emp WHERE status='1'";

                                                    $resw = mysqli_query($con,$query);

                                                    while ($resul = mysqli_fetch_object($resw))

                                                    {

                                                        echo '<option value="'. $resul->id .'">'. $resul->fullname .'</option> ';

                                                    }

                                               } ?>

                            </select> 

                        </div>

                        </div>

                        <div class="col-lg-6">  

                        <div class="form-group"> <!-- binding -->

                          <label for="ctc_salary">Salary (CTC)</label>

                            <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                          <input type="text" name="ctc_salary" id="ctc_salary" value="" class="form-control" readonly="" autocomplete="off">

                          </div>

                            

                        </div>

                        </div>

                </div>

                 <div class="col-lg-12">

                            <b><p style="color: darkred;" id="employee"></p></b> 

                            </div>



                <div class="col-lg-12">

                     <div class="col-lg-6">

                    <div class="form-group">

                        <label for="dept">Department</label>

                        <input type="text" name="dept" id="dept" value="" class="form-control" readonly="" autocomplete="off">



                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="form-group">

                        <label for="cost_cent">Cost Center</label>

                        <input type="text" name="cost_cent" id="cost_cent" value="" class="form-control" readonly="" autocomplete="off">



                    </div>

                </div>

                    

                </div>

</fieldset>                     

                         <fieldset>

                         <legend><h5><b>Earning Structure:</b></h5></legend>



 <div class="input_fields_wrap">

                                <div class="col-lg-12">                                                              

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                         <label for="earning_type">Earning Type</label>

                                       <?php if(!isset($_GET['id'])) {?>  

                                     <select name="earning_type[]" id="earning_type" class="form-control" >

                                                

                                                <option value="">--Select--</option>

                                                <option value="Basic Pay">Basic Pay</option>

                                                <option value="HRA">HRA</option>

                                               

                                                <option value="Medical Allowance">Medical Allowance</option>

                                                <option value="Conveyance Allowance">Conveyance Allowance</option>

                                                <option value="Special Allowance">Special Allowance</option>

                                                

                                          </select> 

                                      <?php } ?>

                                       </div> 

                                    </div>  

                                    <div class="col-lg-3">

                                     <div class="form-group">

                                        <label for="gross_earning">Gross Salary</label>

                                        <?php if(!isset($_GET['id'])) {?>

                                        <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                           

                                       <input type="text" name="gross_earning[]" id="gross_earning" value="" class="form-control"  autocomplete="off" placeholder="Gross Salary">

                                   

                                          </div>

                                  <?php } ?>

                                     </div>

                                </div>                   

                                   <div class="col-lg-2">

                                     <div class="form-group">

                                    <button class="btn btn-primary btn-xs add_field_button">+</button>

                                     </div>

                                    </div> 

                                 

                        </div>

                        <?php 

                        if(isset($_GET['id'])){

                      

                      $earnquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_salary_allocation` x , `hr_salary_earning` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");

                          $i=1;

                while($row = mysqli_fetch_object($earnquery)){

                     ?>                  

                        <div id="append" class="col-lg-12">

                             <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id;?>">

                            <div class="col-lg-4">

                                <div class="form-group">

                                    <select name="earning_type[]" id="earnning_type" class="form-control" required="">

                                        <?php echo '<option value="'.$row->earning_type.'">'.$row->earning_type.'</option>'; ?>

                                        <option value="">--Select--</option>

                                        <option value="Basic Pay">Basic Pay</option>

                                        <option value="HRA">HRA</option>

                                  

                                        <option value="Medical Allowance">Medical Allowance</option>

                                        <option value="Conveyance Allowance">Conveyance Allowance</option>

                                        <option value="Special Allowance">Special Allowance</option>

                                    </select>

                                </div>

                            </div>

                            <div class="col-lg-3">

                                <div class="form-group">

                                    <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                        <input type="text" name="gross_earning[]" id="gross_earning" value="<?php echo $row->gross_earning; ?>" class="form-control" required="" autocomplete="off" placeholder="Gross Salary"> </div>

                                </div>

                            </div>

                            <?php if($i>1) {?>

                            <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>

                        <?php }?>

                        </div>

                        <?php $i++; } } ?>

                                                 

</div>









                         </fieldset>

                           <fieldset>

                         <legend><h5><b>Deduction Structure:</b></h5></legend>

<div class="input_fields_wrapone">

              <div class="col-lg-12">                                                              

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                         <label for="deduction_type">Deduction Type</label>

                                         <?php if(!isset($_GET['id'])) {?>

                                     <select name="deduction_type[]" id="deduction_type" class="form-control" >

                                                

                                                <option value="">--Select--</option>

                                                <option value="Employeer Deduction EPF @12%">Employeer Deduction EPF @12%</option>

                                                <option value="Employee Deduction EPF @12%">Employee Deduction EPF @12%</option>

                                                <option value="Advance Salary">Advance Salary</option>

                                                <option value="Loan Advance">Loan Advance</option>

                                                <option value="Mobile Policy">Mobile Policy</option>

                                                 <option value="TDS">TDS</option>

                                                  <option value="Food Coupon">Food Coupon</option>
                                                  <option value="ESI Employers Contributions @3.25%">ESI Employers Contributions @3.25%</option>
                                                  <option value="ESI Employees Contributions @0.75%">ESI Employees Contributions @0.75%</option>

   

                                          </select> 

                                      <?php } ?>

                                       </div> 

                                    </div>  

                                    <div class="col-lg-3">

                                     <div class="form-group">

                                        <label for="gross_deduction">Gross Salary</label>

                                        <?php if(!isset($_GET['id'])) {?>

                                        <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                       <input type="text" name="gross_deduction[]" id="gross_deduction" value="" class="form-control"  autocomplete="off" placeholder="Gross Salary">

                                          </div>

                                  <?php } ?>

                                     </div>

                                </div>                   

                                   <div class="col-lg-2">

                                     <div class="form-group">

                                    <button class="btn btn-primary btn-xs addone_field_button">+</button>

                                     </div>

                                    </div> 

                                 

                        </div>

                        <?php 

                      if(isset($_GET['id'])){

                      $deductquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_salary_allocation` x , `hr_salary_deduction` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");

                          $j=1;

                while($res = mysqli_fetch_object($deductquery)){

                     ?>                  

                        <div id="appendone" class="col-lg-12">

                                <div class="col-lg-4">

                                    <div class="form-group">

                                        <select name="deduction_type[]" id="deduction_type" class="form-control" required="">

                                            <?php echo '<option value="'.$res->deduction_type.'">'.$res->deduction_type.'</option>'; ?>

                                            <option value="">--Select--</option>

                                            <option value="Employeer Deduction EPF @12%">Employeer Deduction EPF @12%</option>

                                            <option value="Employee Deduction EPF @12%">Employee Deduction EPF @12%</option>

                                            <option value="Advance Salary">Advance Salary</option>

                                            <option value="Loan Advance">Loan Advance</option>

                                            <option value="Mobile Policy">Mobile Policy</option>

                                            <option value="TDS">TDS</option>

                                                  <option value="Food Coupon">Food Coupon</option>
                                                  <option value="ESI Employers Contributions @3.25%">ESI Employers Contributions @3.25%</option>
                                                  <option value="ESI Employees Contributions @0.75%">ESI Employees Contributions @0.75%</option>

                                        </select>

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                            <input type="text" name="gross_deduction[]" id="gross_deduction" value="<?php echo $res->gross_deduction; ?>" class="form-control" required="" autocomplete="off" placeholder="Gross Salary"> </div>

                                    </div>

                                </div>

                                <?php if($j>1) {?>

                                <button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button>

                            <?php } ?>

                        </div>

    

<?php $j++; } } ?>







</div>



</fieldset>







<div class="col-lg-12">

                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upsalalloc"; } else { echo "salalloc" ;} ?>" id="salalloc"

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

