<?php require_once('../auth.php'); ?>

<?php require_once('authSadmin.php'); ?>

<?php require_once('../config.php'); ?>

<?php 

if (isset($_POST['assigndept'])) {



$empname_id = $_POST['empname_id'];

$department_id = $_POST['department_id'];

$reporting_id = $_POST['reporting_id'];

$costcenter_id = $_POST['costcenter_id'];
$cost_center_name = mysqli_real_escape_string($con, $_POST['cost_center_name']);

$date_join = $_POST['date_join'];

$current_salary = $_POST['current_salary'];

$emp_cre_id = mysqli_real_escape_string($con, $_POST['emp_cre_id']);

$created_on =  date('Y-m-d H:i:s');



$insqry = "INSERT INTO hr_assign_department(empname_id,department_id,reporting_id,costcenter_id,cost_center_name,date_join,current_salary,emp_cre_id,created_on,status) VALUES('$empname_id','$department_id','$reporting_id','$costcenter_id','$cost_center_name','$date_join','$current_salary','$emp_cre_id','$created_on','1')";

$sql = mysqli_query($con, $insqry);

if ($sql) {

     $msg="Department Assigned Successfully."; 



 }

 

}

?>



<?php 

if (isset($_POST['upassigndept']))

{

	$id = $_GET['id'];

$empname_id = $_POST['empname_id'];

$department_id = $_POST['department_id'];

$reporting_id = $_POST['reporting_id'];

$costcenter_id = $_POST['costcenter_id'];

$cost_center_name = mysqli_real_escape_string($con, $_POST['cost_center_name']);

$emp_cre_id = $_POST['emp_cre_id'];

$current_salary = $_POST['current_salary'];

$emp_cre_id = mysqli_real_escape_string($con, $_POST['emp_cre_id']);





$upqry = "UPDATE hr_assign_department SET empname_id='$empname_id',department_id='$department_id',reporting_id='$reporting_id',costcenter_id='$costcenter_id',cost_center_name='$cost_center_name',current_salary='$current_salary',emp_cre_id='$emp_cre_id' WHERE id=".$id;





$upsql =mysqli_query($con, $upqry);



 if ($upsql) {

 	 

 $msg="Department Assigned Updated Successfully."; 

$history="-2";

 }



}







?>





 <?php 

    if (isset($_GET['id']))//fetch query 

    { 

        $id = $_GET['id'];

        $fetch = mysqli_query($con,"SELECT w.*,x.lname,y.fullname,z.dept_name FROM `hr_assign_department` w, `hr_location` x, `mstr_emp` y , `hr_department` z WHERE w.id = $id AND x.`id` = w.`costcenter_id` AND y.`id` = w.`empname_id` AND z.`id` = w.`department_id` AND w.`status`='1' ");

        $result = mysqli_fetch_object($fetch);



        $repo = $result->reporting_id;

        $rese = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE  `id` =".$repo);

        $fetchs = mysqli_fetch_object($rese);

    }

?>









<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Assign Department : Suryam Group</title>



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

      $("#empname_id").change(function() { 

        var emp = $(this).val();

      

        if(emp != "") {

          $.ajax({

            url:"check_dept.php",

            data:{emp_id:emp},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

             



              var data = resp.split("-");

              $("#emppp").html(data[0]);

              if(data[1]==1) {

              document.getElementById("department_id").disabled = true;

              document.getElementById("reporting_id").disabled = true;

              document.getElementById("costcenter_id").disabled = true;

              document.getElementById("date_join").readOnly = true;

              document.getElementById("current_salary").readOnly = true;

               document.getElementById("emp_cre_id").readOnly = true;

                            }

                            else

                            {

              document.getElementById("department_id").disabled = false; 

               document.getElementById("reporting_id").disabled = false;

              document.getElementById("costcenter_id").disabled = false;

              document.getElementById("date_join").readOnly = false;

              document.getElementById("current_salary").readOnly = false;

               document.getElementById("emp_cre_id").readOnly = false;              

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

    $("#assigndept").click(function(){

    	var empname_id = $("#empname_id").val();

    	var department_id = $("#department_id").val();

    	var reporting_id = $("#reporting_id").val();

    	var costcenter_id = $("#costcenter_id").val();

      var cost_center_name =$("#cost_center_name").val();

      var date_join = $("#date_join").val();

      var current_salary = $("#current_salary").val();

      var emp_cre_id = $("#emp_cre_id").val();

      var no = /^-?\d*[.,]?\d{0,2}$/;



if(empname_id == ''){

   $('#empname_id').css("border","2px solid #ec1313");

   alert("Select Employee Name ");

   $('#empname_id').focus();

   return false;

}

if (department_id == '') {

$('#empname_id').css("border","1px solid #D3D3D3");



$('#department_id').css("border","2px solid #ec1313");

alert("Select Department Name");

$('#department_id').focus();

return false;

}

if (reporting_id == '') {

$('#empname_id,#department_id').css("border","1px solid #D3D3D3");



$('#reporting_id').css("border","2px solid #ec1313");

alert("Select Reporting/Department Head");

$('#reporting_id').focus();

return false;

}

if (costcenter_id == '') {

$('#empname_id,#department_id,#reporting_id').css("border","1px solid #D3D3D3");



$('#costcenter_id').css("border","2px solid #ec1313");

alert("Select Location");

$('#costcenter_id').focus();

return false;

}
if (cost_center_name == '') {

$('#empname_id,#department_id,#reporting_id,#costcenter_id').css("border","1px solid #D3D3D3");



$('#cost_center_name').css("border","2px solid #ec1313");

alert("Enter Cost Center Name");

$('#cost_center_name').focus();

return false;

}

if (date_join == '') {

$('#empname_id,#department_id,#reporting_id,#costcenter_id,#cost_center_name').css("border","1px solid #D3D3D3");



$('#date_join').css("border","2px solid #ec1313");

alert("Enter Joining Date");

$('#date_join').focus();

return false;

}

if (current_salary == '') {

$('#empname_id,#department_id,#reporting_id,#costcenter_id,#cost_center_name,#date_join').css("border","1px solid #D3D3D3");



$('#current_salary').css("border","2px solid #ec1313");

alert("Enter Current Salary");

$('#current_salary').focus();

return false;

}

if (!current_salary.match(no)) {

$('#empname_id,#department_id,#reporting_id,#costcenter_id,#cost_center_name,#date_join').css("border","1px solid #D3D3D3");



$('#current_salary').css("border","2px solid #ec1313");

alert("Enter Current Salary In Numbers");

$('#current_salary').focus();

return false;

}

if (emp_cre_id == '') {

$('#empname_id,#department_id,#reporting_id,#costcenter_id,#cost_center_name,#date_join,#current_salary').css("border","1px solid #D3D3D3");



$('#emp_cre_id').css("border","2px solid #ec1313");

alert("Enter Employee ID");

$('#emp_cre_id').focus();

return false;

}



else{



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

                        <h4 class="page-header">Assign Department</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

                 <div class="row">

                    <span style="float:right;">

        <a href="mngassigndept.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

        </span>

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                   <form name="form" method="post" class="forms-sample">

                    <fieldset>

                         <legend><h5><b>Basic:</b></h5></legend>

                         <div class="col-lg-12">

								<div class="col-lg-6">				

									<div class="form-group">

									    <label for="empname_id">Employee Name </label>

									      <select name="empname_id" id="empname_id"  class="form-control" >

									      	<?php 

									      	if (isset($_GET['id'])) {



                                                







									      		echo '<option value="'. $result->empname_id .'">'. $result->fullname .'</option> ';

									      		

									      	}





									      	?>

                                            <?php if (!isset($_GET['id'])) {

                                                

                                             ?>



                                            

                                            <option value="">--Select--</option>

                                            <?php

                                                $empqry = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $req = mysqli_query($con,$empqry );

                                                while ($ret = mysqli_fetch_object($req))

                                                {

                                                    echo '<option value="'. $ret->id .'">'. $ret->fullname .'</option> ';

                                                }

                                           } ?>



                                            </select> 

														    

									     </div>

								</div>

								<div class="col-lg-6">	

									<div class="form-group">

									 <label for="department_id">Department Name </label>

									 <select name="department_id" id="department_id" class="form-control" >

									 	<?php 

									      	if (isset($_GET['id'])) {



									      		echo '<option value="'. $result->department_id .'">'. $result->dept_name .'</option> ';

									      		

									      	}





									      	?>

                                            

                                            <option value="">--Select--</option>

                                            <?php

                                                $deptqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $res = mysqli_query($con,$deptqry );

                                                while ($redept = mysqli_fetch_object($res))

                                                {

                                                    echo '<option value="'. $redept->id .'">'. $redept->dept_name .'</option> ';

                                                }

                                            ?>

                                            </select> 

									                

									</div>

								</div>





						</div>





                            <div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="emppp"></p></b>

                        </div>

						<div class="col-lg-12">

								<div class="col-lg-6">				

									<div class="form-group">

									    <label for="reporting_id">Reporting/Department Head </label>

									      <select name="reporting_id" id="reporting_id" class="form-control" >



									      	



											<?php 

									      	if (isset($_GET['id'])) {



									      	echo '<option value="'. $result->reporting_id .'">'. $fetchs->fullname .'</option>';

									      		

									      	}





									      	?>

                                            

                                            <option value="">--Select--</option>

                                            <?php

                                                $repqry = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $rep = mysqli_query($con,$repqry );

                                                while ($repo = mysqli_fetch_object($rep))

                                                {

                                                    echo '<option value="'. $repo->id .'">'. $repo->fullname .'</option> ';

                                                }

                                            ?>

                                            </select> 

														    

									     </div>

								</div>

								<div class="col-lg-6">	

									<div class="form-group">

									 <label for="costcenter_id">Location </label>

									 <select name="costcenter_id" id="costcenter_id" class="form-control" >

									 	<?php 

									      	if (isset($_GET['id'])) {



									      		echo '<option value="'. $result->costcenter_id .'">'. $result->lname .'</option> ';

									      		

									      	}





									      	?>

                                            

                                            <option value="">--Select--</option>

                                            <?php

                                                $locqry = "SELECT * FROM hr_location WHERE status='1' ";

                                                $loc = mysqli_query($con,$locqry );

                                                while ($reloc = mysqli_fetch_object($loc))

                                                {

                                                    echo '<option value="'. $reloc->id .'">'. $reloc->lname .'</option> ';

                                                }

                                            ?>

                                            </select> 

									                

									</div>

								</div>





						</div>
            <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">
                                       <label for="cost_center_name">Cost Center</label>

                                            <input type="text" name="cost_center_name" id="cost_center_name" autocomplete="off" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->cost_center_name ; } ?>" class="form-control"  placeholder="Cost Center">

                                    </div>

                                  </div>
                                  <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="reporting_id">Date Of Joining</label>

                                        <div class='input-group date' id='datetimepicker1'>



                                            <input type="text" name="date_join" id="date_join" autocomplete="off" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->date_join ; } ?>" class="form-control" <?php if (isset($_GET['id'])) { echo "readonly";} ?> placeholder="YYYY-MM-DD">

                                            

                                            <span class="input-group-addon">

                                                <?php if (!isset($_GET['id'])) {

                                               

                                             ?>

                                                  <span class="glyphicon glyphicon-calendar"></span>

                                                   <?php } ?>

                                            </span>

                                       



                                        </div>

                                          

                                                            

                                         </div>

                                </div>


                </div>

                        <div class="col-lg-12">

                                

                                <div class="col-lg-6">

                             <div class="form-group">

                                <label for="current_salary">Current Salary (CTC)</label>

                                <div class="input-group">

                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                       <input type="text" name="current_salary" id="current_salary" value="<?php if(isset($_GET['id'])){ echo $result->current_salary ; } ?>"  class="form-control" autocomplete="off"  placeholder="Current Salary"> </div>

                               



                             </div> 

                          </div>
                          <div class="col-lg-6">

                             <div class="form-group">

                                <label for="emp_cre_id">Employee ID</label>

                                

                                       <input type="text" name="emp_cre_id" id="emp_cre_id" value="<?php if(isset($_GET['id'])){ echo $result->emp_cre_id ; } ?>"  class="form-control" autocomplete="off"  placeholder="Employee ID"> 

                               



                             </div> 

                          </div>





                        </div>

            











                     </fieldset>

                     <div class="col-lg-12">

                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upassigndept"; } else { echo "assigndept" ;} ?>" id="assigndept"

                   value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">

                </div>

                 </form>



<p style="padding-top:20px;">&nbsp;</p>





                </div>















            </div><!--pagewrapper -->

            <?php require_once('../footer.php'); ?>



</div><!--wrapper -->



<!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



</body>

</html>