<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>





<?php 

    $id= $_GET['id'];

    $query = mysqli_query($con, "SELECT x.*,y.`reporting_id`,z.`dept_name`,a.`fullname`,q.`lname` FROM `hr_performance_review` x, `hr_assign_department` y, `hr_department` z, `mstr_emp` a,`hr_location` q WHERE x.`name_id` = y.`empname_id` AND y.`department_id` = z.`id` AND y.`costcenter_id`=q.`id` AND x.`name_id` = a.`id` AND  x.`status`= '1' AND x.`id`=".$id);

    $fetch =mysqli_fetch_object($query);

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

                       <h4 class="page-header">View Details</h4>

                        <span style="float:right;">

    <a href="mngperreview.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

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

                    <div class="col-lg-6">                

                        <div class="form-group">

                         <label for="personname">Name: </label>

                            <?php echo $fetch->fullname; ?>

                                                           

                        </div>

                    </div>

                    <div class="col-lg-6">  

                        <div class="form-group">

                         <label for="Department">Department: </label>

                                <?php echo $fetch->dept_name; ?>

                                                    

                        </div>

                    </div>

                </div>

                <div class="col-lg-12">

                    <div class="col-lg-6">                

                        <div class="form-group">

                         <label for="personname">Cost Center: </label>

                            <?php echo $fetch->lname; ?>

                                                           

                        </div>

                    </div>

                    <div class="col-lg-6">  

                        <div class="form-group">

                         <label for="Department">Department Head: </label>

                                <?php  

                                $results = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE  `id` =".$fetch->reporting_id);

                                                $fetchs = mysqli_fetch_object($results);

                                                echo $fetchs->fullname; 

                                 ?>

                                                    

                        </div>

                    </div>

                </div>

           </fieldset>

           <fieldset><legend><h5><b>Mandatory Attributes:</b></h5></legend>

                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Mandatory Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_mandatory` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->mand_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_ratings;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>





               </fieldset>

               <fieldset><legend><h5><b>Personality Attributes:</b></h5></legend>

                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Personality Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_personality` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->persn_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_persn_rating;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_persn_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings_persn;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments_persn;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings_persn;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments_persn;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>





               </fieldset>

               



               <fieldset><legend><h5><b>Job Requirement Attributes:</b></h5></legend>

                <?php 



                $val=$fetch->dept_name;







                if ($val == 'IT'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">IT Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $itquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_it` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fet = mysqli_fetch_object($itquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fet->it_traits;  ?></td>

                                                <td> <?php echo $fet->appraise_it_rating;  ?></td> 

                                                <td> <?php echo $fet->appraise_it_comments;  ?></td> 

                                                <td> <?php echo $fet->appraiser_ratings_it;  ?></td> 

                                                <td> <?php echo $fet->appraiser_comments_it;  ?></td> 

                                                <td> <?php echo $fet->reviewer_ratings_it;  ?></td> 

                                                <td> <?php echo $fet->reviewer_comments_it;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>



                        <?php 



                $val=$fetch->dept_name;

                



                if ($val == 'TENDER'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Tender Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $tendquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_tender` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($tend = mysqli_fetch_object($tendquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $tend->tender_traits;  ?></td>

                                                <td> <?php echo $tend->appraise_tend_rating;  ?></td> 

                                                <td> <?php echo $tend->appraise_tend_comments;  ?></td> 

                                                <td> <?php echo $tend->appraiser_ratings_tend;  ?></td> 

                                                <td> <?php echo $tend->appraiser_comments_tend;  ?></td> 

                                                <td> <?php echo $tend->reviewer_ratings_tend;  ?></td> 

                                                <td> <?php echo $tend->reviewer_comments_tend;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>



                        <?php 



               $val=$fetch->dept_name;

                



                if ($val == 'PURCHASE'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Purchase Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_purchase` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->purchase_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_purc_rating;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_purc_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings_purc;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments_purc;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings_purc;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments_purc;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>



                        <?php 



                $val=$fetch->dept_name;

                



                if ($val == 'COMMERCIAL'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Commercial Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_commercial` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->commercial_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_comm_rating;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_comm_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings_comm;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments_comm;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings_comm;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments_comm;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>



                        <?php 



                $val=$fetch->dept_name;

                



                if ($val == 'MAINTENANCE'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Maintenance Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_maintenance` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->maint_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_maint_rating;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_maint_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings_maint;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments_maint;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings_maint;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments_maint;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>



                        <?php 



               $val=$fetch->dept_name;

                



                if ($val == 'PROJECT'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Project Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_project` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->project_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_proj_rating;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_proj_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings_proj;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments_proj;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings_proj;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments_proj;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>



                        <?php 



               $val=$fetch->dept_name;

                



                if ($val == 'R&D'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">R&D Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_research` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->research_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_reas_rating;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_reas_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings_reas;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments_reas;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings_reas;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments_reas;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>



                        <?php 



                $val=$fetch->dept_name;

                



                if ($val == 'FINANCE'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Finance Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_finance` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->finance_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_finac_rating;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_finac_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings_finac;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments_finac;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings_finac;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments_finac;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>



                        <?php 



                $val=$fetch->dept_name;

                



                if ($val == 'MANAGEMENT'){





                ?>





                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 



                                            <tr> 

                                                <th rowspan="2">#</th>

                                                <th rowspan="2">Management Traits</th>

                                                <th colspan="2">Appraisee</th>

                                                <th colspan="2">Appraiser</th>

                                                <th colspan="2">Reviewer</th>

                                                

                                            </tr> 

                                             <tr> 

                                                

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                                <th style="color:#8c1f1f;">Ratings </th>

                                                <th style="color:#8c1f1f;">Review</th>

                                              

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                 <?php 

                      

                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_performance_review` x , `hr_performance_management` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                      $i=1;

                          

                

                     while($fetchs = mysqli_fetch_object($expquery)){



                   ?>                      <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchs->mangmnt_traits;  ?></td>

                                                <td> <?php echo $fetchs->appraise_mangmnt_rating;  ?></td> 

                                                <td> <?php echo $fetchs->appraise_mangmnt_comments;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_ratings_mangmnt;  ?></td> 

                                                <td> <?php echo $fetchs->appraiser_comments_mangmnt;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_ratings_mangmnt;  ?></td> 

                                                <td> <?php echo $fetchs->reviewer_comments_mangmnt;  ?></td> 

                                               

                                                

                                                

                                        </tr>  

                

                

                   <?php $i++;} ?> 

                                            </tbody>

                                            </table>

                                    </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                        <?php } ?>

                   



               </fieldset>

                

					

					

							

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

