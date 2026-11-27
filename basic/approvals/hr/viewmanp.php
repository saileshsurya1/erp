<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Details: Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

		

		<link rel="shortcut icon" href="../../images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

</head>

<body>

<div id="wrapper">

	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php //require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>

            <div id="page-wrapper" style="margin-left:0px;">

            	<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">View Details</h4>
					
                        <span style="float:right;">

						<p style="color:red; font-size:15px;"><b><i>** Close the Window to Go Back Previous Page</i></b></p>

						</span>  	

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

 	   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

<fieldset>

	           <legend><h5><b>Basic info:-</b></h5></legend>



	           <?php	

					$id=$_GET['id'];

					$query = mysqli_query($con,"SELECT * FROM `hr_manpower_requisition`  WHERE id=$id AND `status`='1' ");

					$fetch = mysqli_fetch_object($query);



				?>		


         <div class="col-lg-12">

        <div class="col-lg-6">				

				    <div class="form-group">

              <label for="jureq">Job Request No.: </label>

					    <?php echo $fetch->jrno; ?>

            </div>

		</div>

			<div class="col-lg-6">	

            <div class="form-group">

                <label for="inpro">Location: </label>

               <?php echo $fetch->location; ?> 

			</div>

			</div>

				</div>


	      <div class="col-lg-12">

        <div class="col-lg-6">				

				    <div class="form-group">

              <label for="jureq">Justification For The Requirement: </label>

					    <?php echo $fetch->justi_req; ?>

            </div>

		</div>

					 <div class="col-lg-6">	

              <div class="form-group">

                <label for="inpro">Interdepartmental promotion possible or not?: </label>

                <?php 
				 if($fetch->indept_prom == 'New'){
					 echo"No";
				 } else{
					 echo "Yes";
				 }
				?>

					     </div>

					   </div>

				</div>

        <?php $prom = $fetch->indept_prom; 
           if($prom == "New") {?>

            <div class="col-lg-12"> 

                  <div class="col-lg-6">  

              <div class="form-group">

                <label for="dept">Department: </label>

                <?php    
                                                $dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);


                                                $dept_ftch = mysqli_fetch_object($dept_qry);
                                                  echo $dept_ftch->dept_name; 
				?>

              </div>

            </div>

                      <div class="col-lg-6">        

            <div class="form-group">

              <label for="pname">Reporting Person:</label>

              <?php 
                                            $query1l = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1'  AND id=".$fetch->repo_person_id);

                                               

                                               $resul1l = mysqli_fetch_object($query1l);
                                                  echo $resul1l->fullname; 
				?>

            </div>

          </div>
        </div>


<div class="col-lg-12">
          <div class="col-lg-6">        

            <div class="form-group">

              <label for="jloca">Job Location:</label>

              <?php  $qryl = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->job_loc_id);

                                               

                                               $lc_ft = mysqli_fetch_object($qryl);

                                               echo $lc_ft->lname; ?>

            </div>

          </div>
          </div>


<?php } else{?>

              <div class="col-lg-12"> 
                          <div class="col-lg-6">        

            <div class="form-group">

              <label for="promo">Who Can Be Promote?:</label>

              <?php 

              $emp = $fetch->who_promotion;

        $ft_prm = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1'  AND id=".$fetch->who_promotion);

                                               

                                               $ec_prm = mysqli_fetch_object($ft_prm);
                                                  echo $ec_prm->fullname;

?>

            </div>

            </div>

        <div class="col-lg-6">  

            <div class="form-group">

                <label for="dept">Department: </label>

               <?php    
                                                $dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);


                                                $dept_ftch = mysqli_fetch_object($dept_qry);
                                                  echo $dept_ftch->dept_name; 
				?>

            </div>

        </div>


        </div>

<?php
//$emp = $fetch->who_promotion;		
//$sql = "SELECT x.*,y.dept_name,z.fullname,a.lname FROM `hr_assign_department` x, hr_department y, mstr_emp z, hr_location a WHERE //x.`empname_id`= '$emp' AND x.reporting_id=z.id AND x.costcenter_id=a.id AND x.department_id	=y.id AND x.status='1' ";

	

		//$res = mysqli_query($con, $sql);
		//$row = mysqli_fetch_object($res);
?>
<div class="col-lg-12">
        <div class="col-lg-6">        

            <div class="form-group">

              <label for="pname">Reporting Person:</label>

             <?php $query1l = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1'  AND id=".$fetch->repo_person_id);

                                               

                                               $resul1l = mysqli_fetch_object($query1l);
                                                  echo $resul1l->fullname; 
												  ?>

            </div>

        </div>
        <div class="col-lg-6">        

            <div class="form-group">

              <label for="jloca">Job Location:</label>

              <?php  $qryl = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->job_loc_id);

                                               

                                               $lc_ft = mysqli_fetch_object($qryl);

                                               echo $lc_ft->lname; ?>

            </div>

        </div>
</div>


<?php }?>

				<div class="col-lg-12">

                            <div class="col-lg-6">  

            <div class="form-group">

              <label for="jobt">Job Title: </label>

              <?php echo $fetch->job_title; ?>

            </div>

          </div>
                    <div class="col-lg-6">  

            <div class="form-group">

              <label for="pgrad">Pay Grade: </label>

              <?php echo $fetch->pay_grade; ?>

            </div>

          </div>
</div>
<div class="col-lg-12">
					<div class="col-lg-6">	

            <div class="form-group">

              <label for="hqual">Highest Qualification: </label>

              <?php echo $fetch->high_qual; ?>

					  </div>

					</div>

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="created_on">Created On:</label>

              <?php echo $fetch->created_on; ?>

            </div>

          </div>

				</div>

				<div class="col-lg-12">

          <div class="col-lg-6">				

				    <div class="form-group">

              <label for="expe">Experience:</label>

					    <?php echo $fetch->experience; ?>

            </div>

					</div>

					<div class="col-lg-6">	

            <div class="form-group">

              <label for="skill">Skills: </label>

                <?php 

                      $id = $_GET['id'];

                      $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` y , `hr_manpower_skill` x WHERE y.unique_id = x.unique_id AND y.id = $id AND x.status = '1' ");

                          while ($rows = mysqli_fetch_assoc($q)) {

			        	

			        	      echo "<li>".$rows['skill_name']."</li>";}?>                      

					  </div>

					</div>

				</div>

	<div class="col-lg-12">

        

		<div class="col-lg-6">	

            <div class="form-group">

              <label for="etise">Expertise: </label>

              <?php echo $fetch->expertise; ?>

			</div>

		</div>
		
		<div class="col-lg-6">				

		    <div class="form-group">

              <label for="tposi">Top 3 Goals For The Position:</label>

					    <?php 

                      $id = $_GET['id'];

					            $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` x , `hr_manpower_goal` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");

                          while ($rows = mysqli_fetch_assoc($q)) {

			        	

			        				echo "<li>".$rows['goal_name']."</li>";}?>

            </div>

		</div>

	</div>

	<div class="col-lg-12">

        <div class="col-lg-6">				

			<div class="form-group">

              <label for="hilev">Hierarchy Level:</label>

					    <?php echo $fetch->hier_level; ?>

            </div>

		</div>

		<div class="col-lg-6">	

            <div class="form-group">

              <label for="Roles">Roles: </label>

                <?php 

                      $id = $_GET['id'];

                      $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` x , `hr_manpower_role` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");

                          while ($rows = mysqli_fetch_assoc($q)) {

			        	

			        				echo "<li>".$rows['role_name']."</li>";}?>

			</div>

		</div>

	



</fieldset>



    </div>



 <!--row ends here-->

            </div>

            <!-- /# page wrapper -->

	



<?php require_once('../../footer.php'); ?>



</div> 

<!-- /#wrapper -->





<!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>

</body>

</html>