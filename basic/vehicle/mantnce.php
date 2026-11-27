<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<?php



if(!isset($_GET['id'])){



    $id = $_SESSION['ERP_SESS_ID'];



    $ownshpqry =  "SELECT emp_id FROM bike_ownership WHERE emp_id='$id' AND status='1' ";

    $ownrsql = mysqli_query($con, $ownshpqry);



    if(mysqli_num_rows($ownrsql) <= 0){



        echo '<script type="text/javascript">';



        echo 'alert("You Are Not Assigned To Any Bike");';



        echo 'window.location= "mngmntnce.php"';



        echo '</script>';



    }

    



}



?>

<?php 



if(isset($_POST['maintnc'])){

 $emp_by_id = $_POST['emp_by_id'];

 $byke_id = $_POST['byke_id'];

 $maint_type = mysqli_real_escape_string($con, $_POST['maint_type']);

 $resn_repir = mysqli_real_escape_string($con, $_POST['resn_repir']);

 $est_cost = mysqli_real_escape_string($con, $_POST['est_cost']);

 $actl_cost = mysqli_real_escape_string($con, $_POST['actl_cost']);



if($_FILES['voucher']['name']!='') { 



 $exto = pathinfo($_FILES['voucher']['name'], PATHINFO_EXTENSION);



$voucher= time().rand(1000,9999).'.'.$exto;



$vaupl = move_uploaded_file($_FILES["voucher"]["tmp_name"], 'voucher_pic/'.$voucher);

 }

 else {



    $voucher='';

 }

$apprvl_status = "Pending";

$created_on = date('Y-m-d H:i:s');





$insqry ="INSERT INTO bike_assign_mntc (emp_by_id,byke_id,maint_type,resn_repir,est_cost,actl_cost,voucher,apprvl_status,created_on,status) VALUES('$emp_by_id','$byke_id','$maint_type','$resn_repir','$est_cost','$actl_cost','$voucher','$apprvl_status','$created_on','1')";

$sql = mysqli_query($con, $insqry);



if($sql){



    $msg = "Maintenance Request Added Successfully";

}





}







 ?>



<?php

if(isset($_POST['upmaintnc'])){



$id = $_GET['id'];

$maint_type = mysqli_real_escape_string($con, $_POST['maint_type']);

$resn_repir = mysqli_real_escape_string($con, $_POST['resn_repir']);

$est_cost = mysqli_real_escape_string($con, $_POST['est_cost']);

$actl_cost = mysqli_real_escape_string($con, $_POST['actl_cost']);





 if($_POST['voucher_u']!='' && $_FILES['voucher']['name']== FALSE) //For File update with existing value



        {



            $voucher = $_POST['voucher_u']; // hidden value



        }











else{    



if($_FILES['voucher']['name']!='') { // for new file insert with previous data exist







    $exto = pathinfo($_FILES['voucher']['name'], PATHINFO_EXTENSION);



$voucher= time().rand(1000,9999).'.'.$exto;



$vaupl = move_uploaded_file($_FILES["voucher"]["tmp_name"], 'voucher_pic/'.$voucher);



}



else {







    $voucher = '';



 



}



}



$upqry = mysqli_query($con, "UPDATE bike_assign_mntc SET maint_type='$maint_type',resn_repir='$resn_repir',est_cost='$est_cost',actl_cost='$actl_cost',voucher='$voucher' WHERE id=".$id);



if($upqry){

    $msg="Maintenance Request Updated Successfully";

}







}





 ?>









 <?php  

 if(isset($_GET['id'])){



 $id = $_GET['id'];



 $ftqry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `bike_assign_mntc` x,`mstr_emp` y WHERE x.`emp_by_id`=y.`id` AND x.`status`='1' AND x.`id`=".$id);

 $result= mysqli_fetch_object($ftqry);

 }





  ?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Apply Maintenance :" ;} ?> Suryam Group</title>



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

 <script>

    $(document).ready(function(){

    $("#maintnc").click(function(){



        var maint_type = $("#maint_type").val();

        var resn_repir = $("#resn_repir").val();

        var est_cost = $("#est_cost").val();

        var actl_cost = $("#actl_cost").val();



    if (maint_type == ''){

$('#maint_type').css("border","2px solid #ec1313");

alert("Select Maintenance Type.");

$('#maint_type').focus();

return false;

}

else if (resn_repir == '' ) {

$('#maint_type').css("border","1px solid #D3D3D3");



$('#resn_repir').css("border","2px solid #ec1313");

alert("Enter Reason Repairing.");

$('#resn_repir').focus();

return false;

}    

else if (est_cost == '' || isNaN(est_cost)) {

$('#maint_type,#resn_repir').css("border","1px solid #D3D3D3");



$('#est_cost').css("border","2px solid #ec1313");

alert("Enter Estimated Cost of Repairing.");

$('#est_cost').focus();

return false;

}

else if (actl_cost == '' || isNaN(actl_cost)) {

$('#maint_type,#resn_repir,#est_cost').css("border","1px solid #D3D3D3");



$('#actl_cost').css("border","2px solid #ec1313");

alert("Enter Actual Cost of Repairing.");

$('#actl_cost').focus();

return false;

}







else{



    return true;

}





    })

    })

    







</script> 

    </head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

				 <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Apply Maintenance :" ;} ?> </h4>

                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

               <span style="float:right;">

                             <a href="mngmntnce.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

                         </span> 

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

                      <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                               <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

                                    <fieldset><legend><h5><b>Basic:</b></h5></legend>



                          <div class="col-lg-12">

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="emp_name">Employee</label>

                                   <input type="text" name="emp_name" id="emp_name" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->fullname; } else { echo $_SESSION['ERP_SESS_FULLNAME']; }?>" placeholder="" autocomplete="off" readonly="">

                                   <input type="hidden" name="emp_by_id" id="emp_by_id" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->emp_by_id; } else { echo $_SESSION['ERP_SESS_ID']; } ?>" placeholder="" autocomplete="off" readonly="">

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="bike_no">Vehicle Number</label>

                                    <input type="text" name="bike_no" id="bike_no" class="form-control" value="" placeholder="Bike Number" autocomplete="off" readonly="">

                                    <input type="hidden" name="byke_id" id="byke_id" class="form-control" value="" placeholder="" autocomplete="off" readonly="">

                                </div>

                            </div>

                          </div>

                          <div class="col-lg-12">

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="maint_type">Maintenance Type</label>

                                    <select name="maint_type" id="maint_type" class="form-control">

                                       <?php 

                                           

                                           if(isset($_GET['id'])){



                                            echo '<option value="'.$result->maint_type.'">'.$result->maint_type.'</option>';

                                           }



                                       ?>

                                        <option value="">--Select--</option>

                                        <option value="Engine oil">Engine oil</option>

                                        <option value="Air filter">Air filter</option>

                                        <option value="Tyre and Tube">Tyre and Tube</option>

                                        <option value="Chain Spoket">Chain Spoket</option>

                                        <option value="Engine Repair">Engine Repair</option>

                                        <option value="Others">Others</option>

                                        

                                    </select>

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="resn_repir">Reason Repairing</label>

                                    <textarea name="resn_repir" id="resn_repir" class="form-control" col="3" placeholder="Reason Repairing" autocomplete="off" ><?php if(isset($_GET['id'])){ echo $result->resn_repir; } ?></textarea>

                                </div>

                            </div>

                          </div>

                          <div class="col-lg-12">

                              <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="est_cost">Estimated Cost of Repairing</label>

                                     <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                    <input type="text" name="est_cost" id="est_cost" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->est_cost ; } ?>" placeholder="Estimated Cost of Repairing" autocomplete="off" ></div>

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="actl_cost">Actual Cost Of Repairing</label>

                                     

                                    <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                    <input type="text" name="actl_cost" id="actl_cost" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->actl_cost ; } ?>" placeholder="Actual Cost Of Repairing" autocomplete="off" ></div>

                                </div>

                            </div>

            </div>

            <div class="col-lg-12">

                              <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="voucher">Voucher Upload</label>

                                   

                                    <input type="file" name="voucher" id="voucher" class="form-control" value=""  autocomplete="off" >



                                    <?php



                                        if(isset($_GET['id'])){







                                        if($result->voucher!='')



                                                { 



                                                ?>



                                                <img src="<?php echo 'voucher_pic/'.$result->voucher; ?>" height=120 width=150>



                                                <input type="hidden" name="voucher_u" value="<?php  echo $result->voucher;  ?>"class= "form-control">



                                        <?php    }  else {  ?>

                                        <input type="hidden" name="voucher_u" value=""class= "form-control">

                                    <?php }} ?>

                                </div>

                            </div>

                          

            </div>





                                    </fieldset>

                                     <div class="col-lg-12">



                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upmaintnc"; } else { echo "maintnc" ;} ?>" id="maintnc"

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



       <script>



  $(document).ready(function() {



      var employe = $("#emp_by_id").val();

      

      if(employe != "") {

        $.ajax({

          url:"check_owner.php",

          data:{employe_id:employe},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var bykinfo = str.split("*");

           

            document.getElementById("bike_no").value = bykinfo[0];

             document.getElementById("byke_id").value = bykinfo[1];

         

            

           

            

            // alert(str);

          }

        });

      } 



  

  });

</script>



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



    </body>

</html>

