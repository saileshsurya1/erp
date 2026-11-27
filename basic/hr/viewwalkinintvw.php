<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<?php

if(isset($_GET['id'])){



    $id = $_GET['id'];





$qry = mysqli_query($con, "SELECT x.*,z.`fullname` as `tech_intvw_nm`, (select z.`fullname` from `mstr_emp` z  WHERE x.`final_intrvwr_id` = z.`id`) as `finl_intvw_nm` FROM `hr_walk_in_interview` x,`mstr_emp` z WHERE x.`techncl_intrvwr_id` = z.`id` AND x.`id`='$id'");



$fetch = mysqli_fetch_object($qry);

}





 ?>



<!DOCTYPE html>

<html lang="en">



<head>

	<meta charset="utf-8">



        <meta http-equiv="X-UA-Compatible" content="IE=edge">



        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Details: Suryam Group</title>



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



<script>

function showDiv(){

	//alert("Hi");

	var slctval = document.getElementById("intrvw_type").value;

	//alert (slctval);

	var slctval2 = document.getElementById("intrvw1").value;

            if((slctval2 == "fromcv") && (slctval == "1strnd")){		

			$.ajax({

            url:"mngintrvw_1strnd_walkin.php",

            type:'GET',

            success:function(data) {

              $('#cvshrtlst_1strnd').html(data);

            }

			});

		}

}

</script>



</head>



<body>



<div id="wrapper">



	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">



			   <?php //require_once('../header.php'); // include Header Portion ?>

			   <?php //require_once('../menu.php'); // include Menu Portion ?>         



            </nav>



            <div id="page-wrapper" style="margin-left: 2px">
            	<div class="row">
                <div class="col-lg-11">
                  <h4 class="page-header text-left">View Details</h4>
                </div>

                <div class="col-lg-1">
                  <h5 class="text-left"><a href="mngwalkinintvw.php" class="btn btn-xs btn-warning">Back</a></h5>
                </div>
              </div>


                <div class="row">



                <!-- Body Starts Here -->    



		<span style="float:right;">



		<!--<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>-->



		</span>	   



<fieldset>



	           <legend><h5><b>Basic info:-</b></h5></legend>



		<div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="jd_no">JD Number: </label>

				<?php echo $fetch->jd_no; ?>

			</div>

           </div>



           <div class="col-lg-6">        

            

           </div>



        </div>

        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="walkin_date">Walk In Date: </label>

				<?php echo $fetch->walkin_dte; ?>

			</div>

           </div>



           <div class="col-lg-6">        

            <div class="form-group">

              <label for="candidate_name">Candidate Name: </label>

				<?php echo $fetch->cndt_nme; ?>

			</div>

           </div>



        </div>

		

		<div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="father/spouse">Father/Spouse Name: </label>



              <?php echo $fetch->fa_sp_name; ?>



            </div>

           </div>



           <div class="col-lg-6">        

            <div class="form-group">

              <label for="address">Address: </label>

			  <?php echo $fetch->addrs; ?>

			</div>

           </div>

		</div>



        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="phone_no">Phone Number: </label>



              <?php echo $fetch->phone_no; ?>



            </div>

           </div>



           <div class="col-lg-6">        

            <div class="form-group">

              <label for="post_applied_for">Post Applied For: </label>



              <?php echo $fetch->job_title; ?>

			</div>

           </div>

		</div>

		

		<div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="email">Email: </label>



              <?php echo $fetch->email; ?>



            </div>

           </div>



           <div class="col-lg-6">        

            <div class="form-group">

              <label for="exp">Experience: </label>



              <?php echo $fetch->experience; ?>

			</div>

           </div>

		</div>

		<div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="location">Location: </label>

			  <?php 

			  $loctnsql = mysqli_query($con, "SELECT x.`lname` FROM  hr_location x, hr_walk_in_interview y WHERE x.id=y.location AND y.id=".$fetch->id);

			  $loctnqry = mysqli_fetch_object($loctnsql);

			  echo $loctnqry->lname;

			  ?>

			</div>

           </div>



           <div class="col-lg-6">        

            <div class="form-group">

              <label for="ctc">CTC: </label>

				<?php echo $fetch->ctc; ?>

			</div>

           </div>

		</div>



        <div class="col-lg-12">

          <div class="col-lg-10">        

            <div class="form-group">

              <label for="source">How Did You Get To Know About This Interview Schedule? (Eg. Naukri/Job Consultant/Other Sources): </label>

				<?php echo $fetch->job_infrmton; ?>

				</div>

           </div>

		</div>





        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="tech_intrvwer">Technical Interviewer: </label>



              <?php echo $fetch->tech_intvw_nm; ?>



            </div>

           </div>



           <div class="col-lg-6">        

            <div class="form-group">

              <label for="remark">Remarks: </label>



              <?php echo $fetch->techncl_intrvwr_rmrks; ?>



            </div>

           </div>



        </div>



        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="fnl_intrvw">Final Interviewer: </label>



              <?php echo $fetch->finl_intvw_nm; ?>



            </div>

           </div>



           <div class="col-lg-6">        

            <div class="form-group">

              <label for="remark">Remarks: </label>



              <?php echo $fetch->final_intrvwr_rmrks; ?>



            </div>

           </div>



        </div>

		<div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="status">Status: </label>



              <?php echo $fetch->intvw_stats; ?>



            </div>

           </div>

		   

		   <div class="col-lg-6">

			<div class="form-group">

              <label for="Department">Department: </label>



              <?php 

			  $deptsql = mysqli_query($con, "SELECT x.`dept_name` FROM  hr_department x, hr_walk_in_interview y WHERE x.id=y.dept_id AND y.id=". $fetch->id);

			  $deptqry = mysqli_fetch_object($deptsql);

			  echo $deptqry->dept_name;

			  ?>



            </div>

		   </div>





        </div>





	











	 

	







</fieldset>







 </div>







 <!--row ends here-->



            </div>



            <!-- /# page wrapper -->



	







<?php// require_once('../footer.php'); ?>







</div> 



<!-- /#wrapper -->











<!-- Metis Menu Plugin JavaScript -->



        <script src="../js/metisMenu.min.js"></script>







        <!-- Custom Theme JavaScript -->



        <script src="../js/startmin.js"></script>



</body>



</html>











         







          