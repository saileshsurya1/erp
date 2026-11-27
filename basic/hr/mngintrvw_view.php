<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php 

          $id=$_GET['id'];

          $query = mysqli_query($con,"SELECT x.lname,y.*  FROM `hr_cv_shortlisting_format` y , `hr_location` x  WHERE  y.pref_loc = x.id  AND y.status='1' AND y.id=".$id);

          $fetch = mysqli_fetch_object($query);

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
$('.backbtn').click(function() {
    alert("hi"); 
});​
</script>
<?php 
//$slno = $_GET['slctval'];
	//$pid1 = $_GET['slctval2'];
	//echo $slno;
	//echo $pid1;
?>
<script>
   function myFunction(){
	   
	alert("hi");
	var slctval = document.getElementById("intrvw_type").selected;	
	var slctval2 = document.getElementById("intrvw1").selected;	
	//var slctval2 = $("#intrvw_type").prop('checked', false);
	//var slctval = $("#intrvw_type").prop('checked', false);
	alert (slctval2);
	alert (slctval);
            if((slctval2 == "") && (slctval == "")){
               alert("welcome");				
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

               

			   <?php// require_once('../header.php'); // include Header Portion ?>

               

			   <?php //require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

            <div id="page-wrapper" style="margin-left: 2px">

            	<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">View Details</h4>

                        <span style="float:right;">

    <!--<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>-->

    </span>

    

                    </div>

                     

                    <!-- /.col-lg-12 -->

                </div>

 	   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

		  

<fieldset>

	           <legend><h5><b>Basic info:-</b></h5></legend>



	          	





	      <div class="col-lg-12">

          <div class="col-lg-4">				

				    <div class="form-group">

              <label for="personname">Name: </label>

					    <?php echo $fetch->per_name; ?>

            </div>

					 </div>

					 <div class="col-lg-4">	

              <div class="form-group">

                <label for="totalex">Total Experience(In Months): </label>

                <?php echo $fetch->total_exp; ?>

					     </div>

					   </div>

             <div class="col-lg-4"> 

              <div class="form-group">

                <label for="dob">Date Of Birth: </label>

                <?php echo $fetch->birth_date; ?>

               </div>

             </div>

				</div>

        <div class="col-lg-12">

          <div class="col-lg-4">        

            <div class="form-group">

              <label for="personname">Phone No.: </label>

              <?php echo $fetch->phone_no; ?>

            </div>

           </div>

           <div class="col-lg-4"> 

              <div class="form-group">

                <label for="totalex">Email: </label>

                <?php echo $fetch->email_id; ?>

               </div>

             </div>

             <div class="col-lg-4"> 

              <div class="form-group">

                <label for="posn_applied_fr">Position Applied For: </label>

                <?php echo $fetch->apply_pos; ?>

               </div>

             </div>

             

        </div>
		    <div class="col-lg-12">

			<div class="col-lg-4">        

            <div class="form-group">

              <label for="creation_dt">Creation Date.: </label>

              <?php echo $fetch->created_on; ?>

            </div>

           </div>

         </div>

        </fieldset>

        <fieldset><legend><h5><b>Family Details::-</b></h5></legend>

          <div class="col-lg-12">

          <div class="col-lg-4">        

            <div class="form-group">

              <label for="curlo">Current Location: </label>

              <?php echo $fetch->cur_loc; ?>

            </div>

           </div>

           <div class="col-lg-4"> 

              <div class="form-group">

                <label for="lname">Prefered Location: </label>

                <?php echo $fetch->lname; ?>

               </div>

             </div>

             <div class="col-lg-4"> 

              <div class="form-group">

                <label for="native">Native: </label>

                <?php echo $fetch->native; ?>

               </div>

             </div>

           </div>

           <div class="col-lg-12">

          <div class="col-lg-4">        

            <div class="form-group">

              <label for="palo">Parent's Location: </label>

              <?php echo $fetch->parent_loc; ?>

            </div>

           </div>

           <div class="col-lg-4"> 

              <div class="form-group">

                <label for="sppo">Spouse Profession: </label>

                <?php echo $fetch->spouse_prof; ?>

               </div>

             </div>

             <div class="col-lg-4"> 

              <div class="form-group">

                <label for="solo">Spouse Location: </label>

                <?php echo $fetch->spouse_loc; ?>

               </div>

             </div>

           </div>

           <div class="col-lg-12">

          <div class="col-lg-4">        

            <div class="form-group">

              <label for="nofc">Number Of Childdren: </label>

              <?php echo $fetch->nof_child; ?>

            </div>

           </div>

           <div class="col-lg-4"> 

              <div class="form-group">

                <label for="fath">Father's Profession: </label>

                <?php echo $fetch->father_prof; ?>

               </div>

             </div>

             <div class="col-lg-4"> 

              <div class="form-group">

                <label for="moth">Mother's Profession: </label>

                <?php echo $fetch->mother_prof; ?>

               </div>

             </div>

           </div>



        </fieldset>

        <fieldset><legend><h5><b>Educational Details:-</b></h5></legend>

           

                     <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>#</th>

                                                <th>Discipline</th>

                                                <th>Board</th>

                                                <th>Institution Name</th>

                                                <th>Marks(%)</th>

                                                

                                            </tr> 

                                            

                                        </thead> 

                                         <tbody>

                                          <?php 

                      

                      $eduquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_cv_shortlisting_format` x , `hr_cv_education` y WHERE x.unique_id = y.unique_id AND x.row_id = $id AND y.status = '1'");

                          $i=1;

                while($row = mysqli_fetch_object($eduquery)){

                     ?>                  

                     <tr> 

                                                <td><?php echo $i; ?></td> 

                                                <td><?php echo $row->displ_name;  ?></td>

                                                <td> <?php echo $row->board_name;  ?></td>

                                                <td><?php echo $row->insti_name;  ?></td> 

                                                <td><?php echo $row->mark_seq;  ?></td>

                                                

                                                

                                        </tr> 











                                          <?php $i++;} ?>

                                             </tbody>

                                            </table>

                                    </div>

                                  </div>

           



        </fieldset>

        <fieldset><legend><h5><b>Training Details:-</b></h5></legend>

          <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="training">Training Name: </label>

               <?php 

                      

                      $trainquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_cv_shortlisting_format` x , `hr_cv_training` y WHERE x.unique_id = y.unique_id AND x.row_id = $id AND y.status = '1'");

                          

               while($rows = mysqli_fetch_assoc($trainquery)){

                     

                    echo "<li>".$rows['training_name']."</li>";}?>

              

            </div>

           </div>

           

           </div>

        </fieldset>

        <fieldset><legend><h5><b>Joining Related:-</b></h5></legend>

          <div class="col-lg-12">

          <div class="col-lg-4">        

            <div class="form-group">

              <label for="notice_period">Notice Period (In Days): </label>

              <?php echo $fetch->notice_period; ?>

            </div>

           </div>

           <div class="col-lg-4">        

            <div class="form-group">

              <label for="exp_salay">Expected Salary: </label>

              &#8377; <?php echo $fetch->exp_salary; ?>

            </div>

           </div>

           <div class="col-lg-4">        

            <div class="form-group">

              <label for="minimum_days">Minimum Days Required To Join: </label>

              <?php echo $fetch->min_days; ?>

            </div>

           </div>

           

           </div>

           <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="joining">Why You Want To Join?: </label>

              <?php echo $fetch->join_reasn; ?>

            </div>

           </div>

           

           </div>



        </fieldset>

        <fieldset><legend><h5><b>Experience Details:-</b></h5></legend>

          <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>#</th>

                                                <th>Company Name</th>

                                                <th>Position</th>

                                                <th>Function</th>

                                                <th>Sub Function</th>

                                                <th>Salary</th>

                                                <th>Years</th>

                                                <th>Major Achivement</th>

                                                

                                            </tr> 

                                            

                                        </thead> 

                                         <tbody>

                                          <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_cv_shortlisting_format` x , `hr_cv_experience` y WHERE x.unique_id = y.unique_id AND x.row_id = $id AND y.status = '1'");

                          

                $i=1;

                     while($exp = mysqli_fetch_object($expquery)){

                   ?>

                     <tr> 

                                                <td><?php echo $i; ?></td> 

                                                <td><?php echo $exp->com_name;  ?></td>

                                                <td> <?php echo $exp->com_posit;  ?></td>

                                                <td><?php echo $exp->com_function;  ?></td> 

                                                <td><?php echo $exp->sub_function;  ?></td>

                                                <td>&#8377; <?php echo $exp->com_salary;  ?></td>

                                                <td><?php echo $exp->years;  ?></td>

                                                <td><?php echo $exp->maj_achive;  ?></td>

                                                

                                        </tr> 











                                          <?php $i++;} ?>

                                             </tbody>

                                            </table>

                                    </div></div>

         

         



        </fieldset>

        <fieldset><legend><h5><b>CV:-</b></h5></legend>

          <div class="col-lg-12">

          <div class="col-lg-4">        

            <div class="form-group">

              <a href="downloadcv.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->resume; ?>"><?php echo $fetch->resume; ?></a>

            </div>

           </div></div>

          



        </fieldset>

				

	







 </div>



 <!--row ends here-->

            </div>

            <!-- /# page wrapper -->

	



<?php //require_once('../footer.php'); ?>



</div> 

<!-- /#wrapper -->





<!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

</body>

</html>