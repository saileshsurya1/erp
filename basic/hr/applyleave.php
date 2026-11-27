<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>







<?php 

if(!isset($_GET['id']))    {

$id=$_SESSION['ERP_SESS_ID']; //fetch for leave alotted to respective employee

$ftqry= "SELECT * FROM `hr_leave_entitled` WHERE emp_id=$id AND status ='1'";

$fet = mysqli_query($con, $ftqry);

if(mysqli_num_rows($fet) <= 0)

{

         echo '<script type="text/javascript">';

        echo 'alert("No Leave Allotted");';

        echo 'window.location= "mngleave.php"';

        echo '</script>';

           }



     else{      

 $resu = mysqli_fetch_object($fet);

 }

}

?>

<?php 

if(!isset($_GET['id']))    {

$lvqry= "SELECT * FROM `hr_leave_application` WHERE l_status='Pending' AND status ='1'";

$lvsql = mysqli_query($con, $lvqry);

if(mysqli_num_rows($lvsql) > 0)

{

   echo '<script type="text/javascript">';

        echo 'alert("Youe Previous Leave Application Is Pending");';

        echo 'window.location= "mngleave.php"';

        echo '</script>';

}

else {

if (isset($_POST['leave'])) {



     $name_id = $_SESSION['ERP_SESS_ID'];

     

     $noof_paid_lv = $_POST['noof_paid_lv'];

     $noof_unpaid_lv = $_POST['noof_unpaid_lv'];

     $start_date = $_POST['start_date'];

     $end_date = $_POST['end_date'];

     $full_day = $_POST['full_day'];

     $half_day = $_POST['half_day'];

     $le_dura = $_POST['le_dura'];

     $le_reason =mysqli_real_escape_string($con , $_POST['le_reason']);

     $created_on = date('Y-m-d H:i:s');

     







     $query = "INSERT INTO hr_leave_application(name_id,noof_paid_lv,noof_unpaid_lv,start_date,end_date,full_day,half_day,le_dura,le_reason,created_on,l_status,status) VALUES ('$name_id','$noof_paid_lv','$noof_unpaid_lv','$start_date','$end_date','$full_day','$half_day','$le_dura','$le_reason','$created_on','Pending','1')";

     $insqry= mysqli_query($con, $query);

	 

	





     if($insqry){

         $msg="Levae Application Added Successfully";

         // header("refresh:1;url=mngleave.php");

     }

     else{

     	$msg = "Leave Application Already Added.";

     }

    

}



}

}



?>

<?php 

if (isset($_POST['upleave'])) {

    $id=$_GET['id'];

    $noof_paid_lv = $_POST['noof_paid_lv'];

    $noof_unpaid_lv = $_POST['noof_unpaid_lv'];

    $start_date = $_POST['start_date'];

     $end_date = $_POST['end_date'];

     $full_day = $_POST['full_day'];

     $half_day = $_POST['half_day'];

     $le_dura =  $_POST['le_dura'];

     $le_reason =mysqli_real_escape_string($con , $_POST['le_reason']);





     $quer= "UPDATE hr_leave_application SET noof_paid_lv='$noof_paid_lv',noof_unpaid_lv='$noof_unpaid_lv' ,start_date='$start_date',end_date='$end_date',full_day='$full_day',half_day='$half_day',le_dura='$le_dura',le_reason='$le_reason' WHERE id=".$id;

     $upquery=mysqli_query($con, $quer);

     if ($upquery) {

         $msg = "Levae Application Updated Successfully";

     }



  

}









?>

<?php 

if(isset($_GET['id'])){

$id=$_GET['id'];

$fetchquery= mysqli_query($con, "SELECT x.*,y.`fullname`,z.* FROM `hr_leave_application` x, `mstr_emp` y,hr_leave_entitled z Where x.`name_id`=y.`id`and x.name_id=z.emp_id and x.`id`='$id' ");

$result = mysqli_fetch_object($fetchquery);

}

?>









<!DOCTYPE html>

<html lang="en">

    <head>

         <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Leave Application :" ;} ?> : Suryam Group</title>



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

        <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css"

         rel = "stylesheet">

      <script src = "https://code.jquery.com/jquery-1.10.2.js"></script>

      <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>

        <script src="../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="../images/favicon.png" />

        

<!-- Calendar -->

<script type="text/javascript" src="calendar/datepicker.js"></script>

<link rel="stylesheet" type="text/css" href="calendar/datepicker.css"/>

<!-- //Calendar -->

        

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>

//var currentTime = new Date() 

//var minDate = new Date(currentTime.getFullYear(), currentTime.getMonth(), +1); //one day next before month

$(function() {

$("#start_date,#end_date").datepicker({

 // minDate: "minDate", 

stepMonths: 0,

dateFormat:"yy-mm-dd",

});

});

</script>

<script>

 $(document).ready(function(){

    $('#leave').click(function(){

        var leave_balance =$('#leave_balance').val();

        var start_date =$('#start_date').val();

        var end_date = $('#end_date').val();

        var full_day = $('#full_day').val();

        var half_day = $('#half_day').val();

        var le_dura = $('#le_dura').val();

        var le_reason = $('#le_reason').val();



// if( leave_balance ==''){

// $('#leave_balance').css("border","2px solid #ec1313");

// alert("Your Are Not Allotted Any Leave");

// $('#leave_balance').focus();

// return false;

// }

// else  

if( leave_balance =='0.0'){

$('#leave_balance').css("border","2px solid #ec1313");

alert("Your Leave Quota Is Full");

$('#leave_balance').focus();

return false;

}

 

else if( start_date ==''){

$('#apply_date').css("border","1px solid #D3D3D3");



$('#start_date').css("border","2px solid #ec1313");

alert("Enter Start Date");

$('#start_date').focus();

return false;

}

else if( end_date ==''){

$('#apply_date,#start_date').css("border","1px solid #D3D3D3");



$('#end_date').css("border","2px solid #ec1313");

alert("Enter End Date");

$('#end_date').focus();

return false;

}

else if( end_date < start_date){

$('#apply_date,#start_date').css("border","1px solid #D3D3D3");



$('#end_date').css("border","2px solid #ec1313");

alert("End Date Should Be Greater Than Start Date");

$('#end_date').focus();

return false;

}

else if( full_day ==''){

$('#apply_date,#start_date,#end_date').css("border","1px solid #D3D3D3");



$('#full_day').css("border","2px solid #ec1313");

alert("Enter No. Of Full Days");

$('#full_day').focus();

return false;

}

else if( half_day ==''){

$('#apply_date,#start_date,#end_date,#full_day').css("border","1px solid #D3D3D3");



$('#half_day').css("border","2px solid #ec1313");

alert("Enter No. Of Half Days");

$('#half_day').focus();

return false;

}



else if( le_dura ==''){

$('#apply_date,#start_date,#end_date,#full_day,#half_day').css("border","1px solid #D3D3D3");



$('#le_dura').css("border","2px solid #ec1313");

alert("Enter Leave Duration");

$('#le_dura').focus();

return false;

}

// else if( parseInt(le_dura) > parseInt(leave_balance)){

// $('#apply_date,#start_date,#end_date,#full_day,#half_day').css("border","1px solid #D3D3D3");



// $('#le_dura').css("border","2px solid #ec1313");

// alert("Leave Duration Should Be Less Than Leave Balance");

// $('#le_dura').focus();

// return false;

// }

else if( le_reason ==''){

$('#apply_date,#start_date,#end_date,#full_day,#half_day,#le_dura').css("border","1px solid #D3D3D3");



$('#le_reason').css("border","2px solid #ec1313");

alert("Enter Leave Reason");

$('#le_reason').focus();

return false;

}









else {

    return true;

}









    });

 });   





</script>

<script>

    function sum()

{

//alert("hi");

var fTime = document.getElementById('full_day').value;

var hTime = document.getElementById('half_day').value;



var duration = +fTime + +hTime/2;

document.getElementById('le_dura').value = duration;

//document.writeln("Time difference: ", duration.format("d [days], h [hrs], m [min]"));

 // alert (duration);

}





  function leave_re(){

  

  var paid_leave = document.getElementById('paid_lv_balnc').value;

  var leave = document.getElementById('le_dura').value;



  



  if(leave >= paid_leave){



    var paid_leave_calculation =  paid_leave;

    var duration = leave - paid_leave;

   // var z = 0; 

document.getElementById('noof_paid_lv').value = paid_leave_calculation;

document.getElementById('noof_unpaid_lv').value = duration;

// document.getElementById('paid_lv_balnc').value = z;

  }

  if(leave < paid_leave ){



    

    var duration = 0;

    // document.getElementById('paid_lv_balnc').value = b;

document.getElementById('noof_unpaid_lv').value = duration;

document.getElementById('noof_paid_lv').value = leave;

  }

  





  }









</script> 

<script >

  

function MyValidation(){

    sum();

    leave_re();

}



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

                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Leave Application :" ;} ?></h4>

                         <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

                <span style="float:right;">

                  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>

                </span> 

        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                   <form name="form" method="post" class="forms-sample">

                    <fieldset>

                         <legend><h5><b>Basic:</b></h5></legend> 







                <div class="col-lg-12">

                    

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="name_id">Name</label>

                      <input type="text" name="name_id" id="name_id" value="<?php if(isset($_GET['id'])){echo $result ->fullname;}else{ echo $_SESSION['ERP_SESS_FULLNAME'];} ?>" readonly="" class="form-control"> 

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="leave_balance">Leave Balance</label>

                      

                        <input type="text" name="leave_balance" id="leave_balance" autocomplete="off"  value="<?php if(isset($_GET['id'])){ echo $result->leave_balance;} else {echo $resu->leave_balance;}  ?>" class="form-control" readonly=""  >

                        

                    </div>

                  </div>

                </div>

               <div class="col-lg-12">

                    

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="paid_lv_balnc">Paid Leave Balance </label>

                      <input type="text" name="paid_lv_balnc" id="paid_lv_balnc" value="<?php if(isset($_GET['id'])){ echo $result->paid_lv_balnc;} else {echo $resu->paid_lv_balnc;}  ?>" readonly="" class="form-control"> 

                    </div>

                  </div>

                   <div class="col-lg-3">

                    <div class="form-group">

                      <label for="noof_paid_lv">No. Of Paid Leave</label>

                      

                        <input type="text" name="noof_paid_lv" id="noof_paid_lv" autocomplete="off"  value="<?php if(isset($_GET['id'])){ echo $result->noof_paid_lv;} else { echo '0' ;}   ?>" class="form-control" readonly=""  >

                        

                    </div>

                  </div> 

                  <div class="col-lg-3">

                    <div class="form-group">

                      <label for="noof_unpaid_lv">No. Of Unpaid Leave</label>

                      

                        <input type="text" name="noof_unpaid_lv" id="noof_unpaid_lv" autocomplete="off"  value="<?php if(isset($_GET['id'])){echo $result ->noof_unpaid_lv;} else { echo '0' ;} ?>" class="form-control" readonly=""  >

                        

                    </div>

                  </div>

                </div>



                <div class="col-lg-12">

                    <div class="col-lg-6">

                    <div class="form-group">

                        <label for="start_date">Start Date</label>

                      

                        <input type="text" name="start_date" id="start_date" autocomplete="off"  value="<?php if(isset($_GET['id'])){echo $result ->start_date;} ?>" class="form-control"  placeholder="YYYY-MM-DD">

                      

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="end_date">End Date</label>

                      

                        <input type="text" name="end_date" id="end_date" autocomplete="off"  value="<?php if(isset($_GET['id'])){echo $result ->end_date;} ?>" class="form-control"  placeholder="YYYY-MM-DD" >

                    </div>

                  </div>

                  <!-- <input type="text" name="datedur" id="datedur"> -->

                    

                </div>

                <div class="col-lg-12">

                    

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="full_day">No. Of Full Day</label>

                      <select name="full_day" id="full_day" class="form-control" onchange="return MyValidation();" >

                                            <?php 

                                                if(isset($_GET['id'])) {echo '<option value="'. $result->full_day .'">'. $result->full_day  .'</option> '; }

                                            ?>

                                            

                                            <option value="">Select</option>

                                            <option value="0">0</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            <option value="11">11</option>

                                            <option value="12">12</option>

                                            <option value="13">13</option>

                                            <option value="14">14</option>

                                            <option value="15">15</option>

                                            

                                            

                        </select> 

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="half_day">No. Of Half Day</label>

                      

                        <select name="half_day" id="half_day" class="form-control" onchange="return MyValidation();" >

                                            <?php 

                                                if(isset($_GET['id'])) {echo '<option value="'. $result->half_day .'">'. $result->half_day  .'</option> '; }

                                            ?>

                                            <option value="">Select</option>

                                            <option value="0">0</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            

                                            

                                            

                        </select>

                        

                    </div>

                  </div>

                </div>

                <div class="col-lg-12">

                    <div class="col-lg-6">

                    <div class="form-group">

                        <label for="le_dura">Leave Duration (In Days)</label>

                      

                        <input type="text" name="le_dura" id="le_dura" autocomplete="off"  value="<?php if(isset($_GET['id'])){echo $result ->le_dura;} ?>" class="form-control" readonly="" placeholder="Leave Duration">

                      

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="le_reason">Reason Of Leave</label>

                      

                        <input type="text" name="le_reason" id="le_reason" autocomplete="off"  value="<?php if(isset($_GET['id'])){echo $result ->le_reason;} ?>" class="form-control"  placeholder="Reason Of Leave" >

                    </div>

                  </div>

                    

                </div>

                







                     </fieldset>

                     <div class="col-lg-12">

                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upleave"; } else { echo "leave" ;} ?>" id="leave"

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

