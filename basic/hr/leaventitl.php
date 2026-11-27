<?php require_once('../auth.php'); ?>


<?php require_once('authSadmin.php'); ?>


<?php require_once('../config.php'); ?>


<?php 


if (isset($_POST['leaveent'])) { //insert query


    $emp_id = $_POST['emp_id'];


    $leave_allotted = $_POST['leave_allotted'];


    $leave_balance = $_POST['leave_allotted'];


    $leave_used = '0';


    $paid_lv_balnc=1.5;


    $financial_year = $_POST['financial_year'];





    $created_on = date('Y-m-d H:i:s');








   $query = "INSERT INTO hr_leave_entitled(emp_id,leave_allotted,leave_used,paid_lv_balnc,leave_balance,financial_year,created_on,status,l_flag) VALUES('$emp_id','$leave_allotted','$leave_used','$paid_lv_balnc','$leave_balance','$financial_year','$created_on','1','1')"; 





   $insquery = mysqli_query($con , $query);





   if ($insquery) 


   {


       $msg = "Leave Entitled Added Successfully";


   }


           


}








?>


<?php   // auto update of leave in every financial year


if (date('m') > 3) 


   { 


    $Fyear = date('Y')."-".(date('y') +1); 


   } 


   else 


   { 


    $Fyear = (date('Y')-1)."-".date('y'); 


   } 


   // echo $year; 





   


  $get_last_status_qry = mysqli_query($con,"SELECT * from `hr_leave_entitled` order by `id` desc");





  if(mysqli_num_rows($get_last_status_qry) >0){


  $fetch_last_status =  mysqli_fetch_object($get_last_status_qry);


  


  


  if($fetch_last_status->status==0 && $fetch_last_status->l_flag==1)


  {


      


    $qry = mysqli_query($con,"SELECT * from `hr_leave_entitled`");





  while($ftch = mysqli_fetch_object($qry))


    {


  $emp_id = $ftch->emp_id;


  $leave_allotted = $ftch->leave_allotted;


  $leave_used = $ftch->leave_used;


  $leave_balance = $ftch->leave_balance;


  $created_on = date('Y-m-d H:i:s');  


  $new_leave_balance = $ftch->leave_allotted+$ftch->leave_balance;


  


  $new_qry = mysqli_query($con,"INSERT INTO `hr_leave_entitled` (`emp_id`, `leave_allotted`, `leave_used`, `leave_balance`, `financial_year`, `created_on`, `status`,`l_flag`) VALUES ('$emp_id','$leave_allotted','0','$new_leave_balance','$Fyear','$created_on','1','1')");


    }


  


  } 


  }


?>





<?php 


if(isset($_POST['upleaveent'])){


 $id = $_GET['id'];


 $rpt_qry = mysqli_query($con, "SELECT * FROM hr_leave_entitled WHERE id=".$id);


 $fetch_qry = mysqli_fetch_object($rpt_qry);


 $leave = $fetch_qry->leave_allotted;


 $lea= $fetch_qry->leave_balance;











$leave_allotted = $_POST['leave_allotted'];


$leav = $_POST['leave_allotted']-$leave;


$leave_balance = $leav + $lea;





if ($leave_allotted > $leave ) {


   





$upquery=mysqli_query($con, "UPDATE hr_leave_entitled SET leave_allotted = '$leave_allotted' , leave_balance= '$leave_balance' WHERE id=".$id);


//echo  "UPDATE hr_leave_entitled SET leave_allotted = '$leave_allotted' And leave_balance= '$leave_balance' WHERE id=".$id;


# code...


 }


 else{


  $msg ="Updated Leave Entitled should be Greater Than Previous Leave Entitled";


 }


if($upquery){


  $msg = "Leave Entitled Updated Successfully";


}





}








?>


<?php 


if(isset($_GET['id'])){ //fetch query





$id=$_GET['id'];


$fetchquery= mysqli_query($con, "SELECT x.*,y.`fullname` FROM `hr_leave_entitled` x, `mstr_emp` y Where x.`emp_id`=y.`id` and x.`id`='$id' ");


$result = mysqli_fetch_object($fetchquery);


}


?>





<!DOCTYPE html>


<html lang="en">


    <head>


        <meta charset="utf-8">


        <meta http-equiv="X-UA-Compatible" content="IE=edge">


        <meta name="viewport" content="width=device-width, initial-scale=1">


       





        <title>Leave Entitled : : Suryam Group</title>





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


      $("#emp_id").change(function() { 


        var emp = $(this).val();


      


        if(emp != "") {


          $.ajax({


            url:"check_leave.php",


            data:{empname_id:emp},


            type:'POST',


            success:function(response) {


              var resp = $.trim(response);





              var data = resp.split("-");


              $("#emppp").html(data[0]);


              if(data[1]==1) {


              document.getElementById("leave_allotted").readOnly = true;


                            }


                            else


                            {


              document.getElementById("leave_allotted").readOnly = false;               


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


    $('#leaveent').click(function(){


        var emp_id =$('#emp_id').val();


        var leave_allotted =$('#leave_allotted').val();


        var no = /^[0-9]+\.?[0-9]*$/;


        








 if( emp_id ==''){


$('#emp_id').css("border","2px solid #ec1313");


alert("Select Employee Name");


$('#emp_id').focus();


return false;


}


else if( leave_allotted ==''){


$('#emp_id').css("border","1px solid #D3D3D3");





$('#leave_allotted').css("border","2px solid #ec1313");


alert("Enter Leave Entitled");


$('#leave_allotted').focus();


return false;


}


else if( !leave_allotted.match(no)){


$('#emp_id').css("border","1px solid #D3D3D3");





$('#leave_allotted').css("border","2px solid #ec1313");


alert("Enter Leave Entitled In Numbers");


$('#leave_allotted').focus();


return false;


}

















else {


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


                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Leave Entitled :" ;} ?></h4>


                         <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>


                    </div>


                    <!-- /.col-lg-12 -->


                </div>


			   


                <!-- /.row -->


                <div class="row">


                <!-- Body Starts Here -->


                <span style="float:right;">


        <a href="mngleaveentitl.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>


        </span>  


                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>


                   <form name="form" method="post" class="forms-sample">


                    <fieldset>


                         <legend><h5><b>Basic:</b></h5></legend> 





                <div class="col-lg-12">


                    


                  <div class="col-lg-5">


                    <div class="form-group">


                      <label for="emp_id">Employee Name</label>


                      <select name="emp_id" id="emp_id" class="form-control" >


                        <?php 


                          if (isset($_GET['id'])) {





                                                











                            echo '<option value="'. $result->emp_id .'">'. $result->fullname .'</option> ';


                            


                          }








                          ?>


                          <?php if (!isset($_GET['id'])) {


                           


                          ?>


                                            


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


                  <div class="col-lg-3">


                    <div class="form-group">


                      <label for="leave_allotted">Leave entitled</label>


                      <input type="number" name="leave_allotted" id="leave_allotted" value="<?php if(isset($_GET['id'])){ echo $result->leave_allotted ; } ?>" class="form-control" placeholder="Leave entitled" autocomplete="off">


                        


                        


                    </div>


                  </div>


                  


                  


                  


                  <div class="col-lg-3">


                    <div class="form-group">


                      <label for="financial_year">Financial Year</label>


                      <!-- financial year calculation -->


                      <input type="text" name="financial_year" id="financial_year" value="<?php if(isset($_GET['id '])) { echo $result->financial_year ;} else { if (date('m') > 3) { $year = date('Y')."-".(date('y') +1); } else { $year = (date('Y')-1)."-".date('y'); } echo $year; }?>" class="form-control" readonly="" autocomplete="off">


                        


                        


                    </div>


                  </div>





                </div>








<div class="col-lg-12" >


  


  <b><p style="color: darkred;" id="emppp"></p></b>


</div>








                         </fieldset>


                         <div class="col-lg-12">


                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upleaveent"; } else { echo "leaveent" ;} ?>" id="leaveent"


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