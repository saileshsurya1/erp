<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<?php //current salary fetch

$id = $_SESSION['ERP_SESS_ID'];

$fetc= mysqli_query($con, "SELECT current_salary FROM `hr_assign_department`  Where  empname_id ='$id' ");

$resu = mysqli_fetch_object($fetc);







?>

<?php 

if (isset($_POST['salaryadv'])) {   //insert query

  $person_id = $_SESSION['ERP_SESS_ID'];

  $month_name = $_POST['month_name'];

  

  $req_amt = $_POST['req_amt'];

  

  // $duration = $_POST['duration'];

  $bank_name = mysqli_real_escape_string($con,$_POST['bank_name']);

  $check_no = mysqli_real_escape_string($con,$_POST['check_no']);

  $created_on = date('Y-m-d H:i:s');





$query = "INSERT INTO hr_salary_advance (person_id,month_name,req_amt,bank_name,check_no,created_on,status) VALUES ('$person_id','$month_name','$req_amt','$bank_name','$check_no','$created_on','1')";

$sql = mysqli_query($con, $query);

if($sql){

    $msg="Salary Advance Added Successfully."; 



}

  

}



?>

<?php 

if (isset($_POST['upsalaryadv'])) {

 $id = $_GET['id'];

 $month_name = $_POST['month_name'];

  

  $req_amt = $_POST['req_amt'];

  $bank_name = mysqli_real_escape_string($con,$_POST['bank_name']);

  $check_no = mysqli_real_escape_string($con,$_POST['check_no']);



  $upquery = "UPDATE hr_salary_advance SET month_name='$month_name',req_amt='$req_amt',bank_name='$bank_name',check_no='$check_no' WHERE id=".$id;

  $upsql = mysqli_query($con, $upquery);

  if($upsql){

    $msg="Salary Advance Updated Successfully."; 



}



}







?>

<?php 

if(isset($_GET['id'])){  //fetch query

$id=$_GET['id'];

$fetchquery= mysqli_query($con, "SELECT x.*,y.`fullname` FROM `hr_salary_advance` x, `mstr_emp` y Where   x.`person_id`=y.`id`  and x.`id`='$id' AND x.status='1'");

$result = mysqli_fetch_object($fetchquery);

}

?>







<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Salary Advance Form :" ;} ?> : Suryam Group</title>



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

<!--//Clock-->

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

<!-- <script>

function sum()

{

//alert("hi");

var join = document.getElementById('joining_date').value; //12-06-2019

var today = '<?php echo date("Y-m-d"); ?>'; //12-06-2019



//var oTime = new Date();

//var reqd = oTime.getDate(); //12

  // if (join < today){

//alert(reqd);



let inTime = moment(join, 'YYYY-MM-DD');

let outTime = moment(today, 'YYYY-MM-DD');

let duration = moment.duration(outTime.diff(inTime));

 

//document.writeln("Time difference: ", duration.format("d [days], h [hrs], m [min]"));



 let diff = duration.format("y [years] M [month] d [days]");



document.getElementById('duration').value = diff;

 // }

 //  else {

 //     document.getElementById('duration').value = "";



 // }

 

}

</script> -->

<script>

    $(document).ready(function(){

        $("#salaryadv").click(function(){



            var month_name = $("#month_name").val();

            var current_salary = $("#current_salary").val();

            var req_amt = $("#req_amt").val();

            var joining_date = $("#joining_date").val();

            var duration = $("#duration").val();

            var bank_name =$("#bank_name").val();

            var check_no =$("#check_no").val();    

            var no = /^-?\d*[.,]?\d{0,2}$/;

           //  var today = $("#today").val();

           // var endDate= new Date(Date.parse($("#joining_date").val()));





// join_date = new Date(joining_date); // For validating which date is greater than.

// today_date = new Date(today); // For validating which date is greater than.



//alert(join_date);

//alert(today_date);



if (month_name == ''){

        $('#month_name').css("border","2px solid #ec1313");

        alert("Select Month");

        $('#month_name').focus();

        return false;

}

// if (curent_salary == '') {

//         $('#month_name').css("border","1px solid #D3D3D3");



//         $('#curent_salary').css("border","2px solid #ec1313");

//         alert("Enter Current Salary");

//         $('#curent_salary').focus();

//         return false;

// }

// if (!curent_salary.match(no)) {

//         $('#month_name').css("border","1px solid #D3D3D3");



//         $('#curent_salary').css("border","2px solid #ec1313");

//         alert("Enter Current Salary In Numbers");

//         $('#curent_salary').focus();

//         return false;

// }

if (req_amt == '') {

        $('#month_name').css("border","1px solid #D3D3D3");



        $('#req_amt').css("border","2px solid #ec1313");

        alert("Enter Requested Amount");

        $('#req_amt').focus();

        return false;

}

if (!req_amt.match(no)) {

        $('#month_name').css("border","1px solid #D3D3D3");



        $('#req_amt').css("border","2px solid #ec1313");

        alert("Enter Requested Amount In Numbers");

        $('#req_amt').focus();

        return false;

}

//alert(req_amt);



//alert(curent_salary);



if (parseInt(req_amt) > parseInt(current_salary)) {

  

        $('#month_name').css("border","1px solid #D3D3D3");



        $('#req_amt').css("border","2px solid #ec1313");

        alert("Requested Amount Should be Less Than Current Salary");

        $('#req_amt').focus();

        return false;

}

/*

if (req_amt > curent_salary ) {

        $('#month_name,#curent_salary').css("border","1px solid #D3D3D3");



        $('#req_amt').css("border","2px solid #ec1313");

        alert("Requested Amount Should be Less Than Current Salary");

        $('#req_amt').focus();

        return false;

} */



// if (joining_date == '') {

//         $('#month_name,#curent_salary,#req_amt').css("border","1px solid #D3D3D3");



//         $('#joining_date').css("border","2px solid #ec1313");

//         alert("Enter Joining Date");

//         $('#joining_date').focus();

//         return false;

// }

// if (join_date > today_date ) {

//         $('#month_name,#curent_salary,#req_amt').css("border","1px solid #D3D3D3");



//         $('#joining_date').css("border","2px solid #ec1313");

//         alert("Joining Date Should be Less Than Today's Date");

//         $('#joining_date').focus();

//         return false;

// }

// if (duration == '') {

//         $('#month_name,#curent_salary,#req_amt,#joining_date').css("border","1px solid #D3D3D3");



//         $('#duration').css("border","2px solid #ec1313");

//         alert("Enter Duration");

//         $('#duration').focus();

//         return false;

// }

if (bank_name == '') {

        $('#month_name,#req_amt').css("border","1px solid #D3D3D3");



        $('#bank_name').css("border","2px solid #ec1313");

        alert("Enter Bank Name");

        $('#bank_name').focus();

        return false;

}

if (check_no == '') {

        $('#month_name,#req_amt,#bank_name').css("border","1px solid #D3D3D3");



        $('#check_no').css("border","2px solid #ec1313");

        alert("Enter Check Number");

        $('#check_no').focus();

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

                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Salary Advance Form :" ;} ?></h4>

                     <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

                <span style="float:right;">

        <a href="mngsalaryadv.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

        </span> 



                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                   <form name="form" method="post" class="forms-sample">

                    <fieldset>

                         <legend><h5><b>Basic:</b></h5></legend> 

                    <div class="col-lg-12">

                    

                          <div class="col-lg-6">

                            <div class="form-group">

                              <label for="person_id">Name</label>

                              <input type="text" name="person_id" id="person_id" value="<?php if(isset($_GET['id'])){echo $result ->fullname ;}else{ echo $_SESSION['ERP_SESS_FULLNAME'];} ?>" class="form-control" readonly="" placeholder="Name" autocomplete="off">  

                            </div>

                          </div>

                          <div class="col-lg-6">

                            <div class="form-group">

                              <label for="month_name">Salary Advance for the month of ?</label>

                              





                              <select name="month_name" id="month_name" class="form-control">

                                <?php if(isset($_GET['id'])) {echo '<option value="'. $result->month_name .'">'. $result->month_name .'</option> '; }?>





                                <option value="">--Select--</option>

                                <option value="January">January</option>

                                <option value="February">February</option>

                                <option value="March">March</option>

                                <option value="April">April</option>

                                <option value="May">May</option>

                                <option value="June">June</option>

                                <option value="July">July</option>

                                <option value="August">August</option>

                                <option value="September">September</option>

                                <option value="October">October</option>

                                <option value="November">November</option>

                                <option value="December">December</option>

                                  



                              </select>

                               

                            </div>

                          </div>

                    </div>



                     









                    <div class="col-lg-12">

                    

                          <div class="col-lg-6" >

                            <div class="form-group">

                              <label for="current_salary">Current Salary</label>

                              <div class="input-group">

                              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                              <input type="text" name="current_salary" id="current_salary" value="<?php echo $resu->current_salary ?>" readonly class="form-control" placeholder="Current Salary" autocomplete="off">  </div>

                            </div>

                          </div>

                          <div class="col-lg-6">

                            <div class="form-group">

                              <label for="req_amt">Requested Amount</label>

                              <div class="input-group">

                              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                              <input type="text" name="req_amt" id="req_amt" value="<?php if(isset($_GET['id'])){echo $result ->req_amt ;} ?>" class="form-control" placeholder="Requested Amount" autocomplete="off">  

                            </div>

                            </div>

                          </div>

                      </div>

                      <!-- <div class="col-lg-12">

                    

                          <div class="col-lg-6" >

                            <div class="form-group" >

                              <label for="joining_date">Date of Joining</label>

                                 <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" name="joining_date" id="joining_date" autocomplete="off" class="form-control" value="" class="form-control"  placeholder="YYYY-MM-DD"  >

                                    <span class="input-group-addon">

                                      <span class="glyphicon glyphicon-calendar"></span>

                                    </span>

                                  </div>  

                            </div>

                          </div>

                          

                            

                              

                                 

                                   

                                    

                                    

                            

                          

                          <div class="col-lg-6">

                            <div class="form-group">

                              <label for="duration">Duration in the company till date</label>

                              <input type="text" name="duration" id="duration" value="<" class="form-control" placeholder="Duration in the company till date"  autocomplete="off" >  

                            </div>

                          </div>

                      </div> -->

                      <div class="col-lg-12">

                    

                          <div class="col-lg-6" >

                            <div class="form-group">

                              <label for="bank_name">Bank Name</label>

                              <input type="text" name="bank_name" id="bank_name" value="<?php if(isset($_GET['id'])){echo $result ->bank_name ;} ?>" class="form-control" placeholder="Bank Name" autocomplete="off">  

                            </div>

                          </div>

                          <div class="col-lg-6">

                            <div class="form-group">

                              <label for="check_no">Security Cheque Number</label>

                              <input type="text" name="check_no" id="check_no" value="<?php if(isset($_GET['id'])){echo $result ->check_no ;} ?>" class="form-control" placeholder="Security Cheque Number" autocomplete="off">  

                            </div>

                          </div>

                      </div>



                   

                      













                     </fieldset>

                     <div class="col-lg-12">

                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upsalaryadv"; } else { echo "salaryadv" ;} ?>" id="salaryadv"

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