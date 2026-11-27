<?php require_once('../auth.php'); ?>



<?php require_once('authSadmin.php'); ?>



<?php require_once('../config.php'); ?>



<?php 



          $id=$_GET['id'];



          $query = mysqli_query($con,"SELECT w.*,x.lname,y.fullname,z.dept_name,a.* FROM `hr_employee_service_register` w, `hr_location` x, `mstr_emp` y , `hr_department` z,`hr_assign_department` a WHERE w.`employee_id`=a.`empname_id` AND x.`id` = a.`costcenter_id` AND y.`id` = a.`empname_id` AND z.`id` = a.`department_id` AND w.`status`='1' AND a.`status`='1' AND w.id=".$id);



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







<link href="../css/lightbox.css" rel="stylesheet">



    <script src="../js/lightbox.js"></script>



    <script>



        lightbox.option({



          'resizeDuration': 200,



          'wrapAround': true



        })



    </script>



<script>



$(document).ready(function() { 



  startclock ();



})



</script>



</head>



<body>



<div id="wrapper">



	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">



               



			   <?php require_once('../header.php'); // include Header Portion ?>



               



			   <?php require_once('../menu.php'); // include Menu Portion ?>



              



            </nav>



            <div id="page-wrapper">



            	<div class="row">



                    <div class="col-lg-12">



                        <h4 class="page-header">View Details</h4>



                        <span style="float:right;">



    <a href="mngempsrvc.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>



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



              <?php echo $fetch->fullname; ?>



            </div>



           </div>



           <div class="col-lg-4"> 



              <div class="form-group">



                <label for="fid">Date Of Birth: </label>



                <?php echo $fetch->date_of_birth; ?> 



               </div>



             </div>



           <div class="col-lg-4"> 



              <div class="form-group">



                <label for="Contact">Contact No.: </label>



                <?php echo $fetch->contact_no; ?> 



               </div>



             </div>



             



             



        </div>



       



        <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Alternative">Alternative Contact No.: </label>



                <?php echo $fetch->alt_contact; ?> 



               </div>



             </div>



             <div class="col-lg-6">        



            <div class="form-group">



              <label for="Email">Email Id: </label>



              <?php echo $fetch->mail_id; ?> 



            </div>



           </div>



          







        </div>



        <div class="col-lg-12">



          



           <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Id">Id Proof: </label>



                <?php echo $fetch->id_proof; ?> 



               </div>



             </div>



             <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Image">Image: </label>



                <?php $img = $fetch->id_proof_pic; 



                echo '<a href="photo_id/'.$img.'" data-lightbox="idproof"><img src="photo_id/'.$img.'" width="260" class="thumbnail" height="150"></a>';











                ?> 



               </div>



             </div>



             



        </div>



        <div class="col-lg-12">



          <div class="col-lg-6">        



            <div class="form-group">



              <label for="fname">Father's/Spouse Name: </label>



              <?php echo $fetch->fa_name; ?>



            </div>



           </div>



           <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Fatherno">Father's/Spouse Contact Number: </label>



                <?php echo $fetch->fa_contact; ?>



               </div>



             </div>



             



        </div>



       <div class="col-lg-12">



         <div class="col-lg-6"> 



              <div class="form-group">



                <label for="fContact">Father's/Spouse's Alternative Contact Number: </label>



                 <?php echo $fetch->fa_alt_contact; ?> 



               </div>



             </div>



             <div class="col-lg-4"> 



              <div class="form-group">



                <label for="Fatherno">Father's / Spouse's Occupation: </label>



              <?php echo $fetch->fa_occup; ?> 



               </div>



             </div>



             







       </div>



       <div class="col-lg-12">



         <div class="col-lg-6"> 



              <div class="form-group">



                <label for="fid">Father's/Spouse ID Proof: </label>



                <?php echo $fetch->fa_id_proof; ?> 



               </div>



             </div>



             <div class="col-lg-4"> 



              <div class="form-group">



                <label for="Fimage">Image: </label>



               <?php $imgs = $fetch->fa_id_pic; 



                echo '<a href="father_photo_id/'.$imgs.'" data-lightbox="fa_idproof"><img src="father_photo_id/'.$imgs.'" width="260" class="thumbnail" height="150"></a>';











                ?> 



               </div>



             </div>



             







       </div>



       <div class="col-lg-12">



         <div class="col-lg-6"> 



              <div class="form-group">



                <label for="fid">Presesnt Address: </label>



                <?php echo $fetch->present_adss; ?>



             </div>



            </div>



             <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Fimage">Permanent Address: </label>



                 <?php echo $fetch->per_addss; ?>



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



                                                <th>Marks(%)</th>



                                                <th>Institution Name</th>



                                                <th>Year</th>



                                                



                                            </tr> 



                                            



                                        </thead> 



                                         <tbody>



                                           <?php 



                      



                      $eduquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_employee_service_register` x , `hr_employee_education` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                          $i=1;



                while($row = mysqli_fetch_object($eduquery)){



                     ?>                   



                     <tr> 



                                                 <td><?php echo $i; ?></td> 



                                                <td><?php echo $row->displ_name;  ?></td>



                                                <td> <?php echo $row->mark_seq;  ?></td>



                                                <td><?php echo $row->insti_name;  ?></td> 



                                                <td><?php echo $row->year_pass;  ?></td>



                                                



                                                



                                        </tr> 























                                          <?php $i++;} ?> 



                                             </tbody>



                                            </table>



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



                                                <th>Designation</th>



                                                <th>Duration (In Months)</th>



                                                <th>No. Of Promotions</th>



                                                <th>Salary</th>



                                                



                                                



                                            </tr> 



                                            



                                        </thead> 



                                         <tbody>



                                          <?php 



                      



                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_employee_service_register` x , `hr_employee_experience` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                          



                $i=1;



                     while($exp = mysqli_fetch_object($expquery)){



                   ?> 



                     <tr> 



                                                <td><?php echo $i; ?></td> 



                                                <td><?php echo $exp->com_name;  ?></td>



                                                <td> <?php echo $exp->designation;  ?></td>



                                                <td><?php echo $exp->duration;  ?></td> 



                                                <td><?php echo $exp->promo_nos;  ?></td>



                                                <td>&#8377; <?php echo $exp->com_salary;  ?></td>



                                                 



                                                



                                        </tr> 























                                         <?php $i++;} ?> 



                                             </tbody>



                                            </table>



                                    </div></div>



         



         







        </fieldset>



				<fieldset><legend><h5><b>Current Employeer:-</b></h5></legend>







          <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">Employee ID: </label>



                 <?php echo $fetch->emp_cre_id; ?> 



               </div>



             </div>



             <div class="col-lg-6">        



            <div class="form-group">



              <label for="Cost">Cost Center: </label>



              <?php echo $fetch->lname; ?> 



            </div>



           </div>



          







        </div>



        <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">Date Of Issue Of Offer Letter: </label>



                 <?php echo $fetch->off_lett; ?> 



               </div>



             </div>



             <div class="col-lg-6">        



            <div class="form-group">



              <label for="Email">File: </label>



              <!-- <?php echo $fetch->per_name; ?> -->



              <a href="downloadofflett.php?id=<?php echo $fetch->id; ?>&&down_offlet=<?php echo $fetch->off_let_pic; ?>"><?php echo $fetch->off_let_pic; ?></a>



            </div>



           </div>



          







        </div>



        <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">Date Of Issue Of Appointment Letter: </label>



                <?php echo $fetch->appnt_lett; ?> 



               </div>



             </div>



             <div class="col-lg-6">        



            <div class="form-group">



              <label for="Email">File: </label>



              <!-- <?php echo $fetch->per_name; ?> -->



              <a href="downloadappntlett.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->appnt_let_pic; ?>"><?php echo $fetch->appnt_let_pic; ?></a>



            </div>



           </div>



          







        </div>



        <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">Department: </label>



                <?php echo $fetch->dept_name; ?> 



               </div>



             </div>



             <div class="col-lg-6">        



            <div class="form-group">



              <label for="Email">Department Head: </label>



<?php



              $results = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE  `id` =".$fetch->reporting_id);



                        $fetchs = mysqli_fetch_object($results);



               echo $fetchs->fullname; ?>



            </div>



           </div>



          







        </div>



        <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">Position: </label>



               <?php echo $fetch->position; ?>



             </div></div>



             <div class="col-lg-6">        



            <div class="form-group">



              <label for="Email">Salary: </label>



              &#8377; <?php echo $fetch->current_salary; ?>



           </div>



          







        </div></div>



        <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">Date Of Joining: </label>



                <?php echo $fetch->date_join; ?> 



               </div>



             </div>



             <div class="col-lg-6">        



            <div class="form-group">



              <label for="Email">Date Of Job Confirmation: </label>



               <?php echo $fetch->job_confrm; ?>



            </div>



           </div>



          







        </div>



        <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">No Of Traing Attained: </label>



                <?php echo $fetch->training_no; ?> 



               </div>



             </div>



           <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">PF Account Number: </label>



                <?php echo $fetch->pf_accnt; ?> 



               </div>



             </div>



          







        </div>



        <div class="col-lg-12">







          <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">Income Tax Number ( PAN): </label>



                <?php echo $fetch->itax_pan; ?> 



               </div>



             </div>



           <div class="col-lg-6"> 



              <div class="form-group">



                <label for="Employee">Universal Account Number (UAN): </label>



                <?php echo $fetch->uan_no; ?> 



               </div>



             </div>



          







        </div>



        <div class="col-lg-12"><h5> <b>Other Letters:</b></h5>







         <div class="panel-body">



                                 <div class="table-responsive">



                                    <table class="table table-bordered">



                                        <thead> 



                                            <tr> 



                                                <th>#</th>



                                                <th>Date</th>



                                                <th>File</th>



                                              



                                                



                                                



                                            </tr> 



                                            



                                        </thead> 



                                         <tbody>



                                           <?php 



                      



                      $othquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_employee_service_register` x , `hr_employee_other_letter` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                          



                $i=1;



                     while($oth = mysqli_fetch_object($othquery)){



                   ?> 



                     <tr> 



                                                 <td><?php echo $i; ?></td> 



                                                <td> <?php echo $oth->oth_lett;  ?></td>



                                                



                                                 <td><a href="downloadothlett.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $oth->oth_let_pic; ?>"><?php echo $oth->oth_let_pic; ?></a> </td>



                                        </tr> 























                                           <?php $i++;} ?> 



                                             </tbody>



                                            </table>



                                    </div></div>



           



           



          







        </div>



      



      











        </fieldset>



	















 </div>







 <!--row ends here-->



            </div>



            <!-- /# page wrapper -->



	







<?php require_once('../footer.php'); ?>







</div> 



<!-- /#wrapper -->











<!-- Metis Menu Plugin JavaScript -->



        <script src="../js/metisMenu.min.js"></script>







        <!-- Custom Theme JavaScript -->



        <script src="../js/startmin.js"></script>



</body>



</html>