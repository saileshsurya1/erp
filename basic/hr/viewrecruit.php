<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.`dept_name`,z.`fullname` FROM `hr_recruitment_tracker` x,`hr_department` y,`mstr_emp` z WHERE x.`dept_id`=y.`id` AND x.`authority_id`=z.`id` AND x.`status`='1' AND x.id=".$id);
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
    <a href="mngrecmnt.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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
              <label for="mnth">MONTH: </label>
              <b><?php echo $fetch->month_name; ?></b>
            </div>
           </div>
           <div class="col-lg-6"> 
              <div class="form-group">
                <label for="fid">Year: </label>
                <?php echo $fetch->year; ?> 
               </div>
             </div>
          
             
        </div>
        <div class="col-lg-12">
          <div class="col-lg-6">        
            <div class="form-group">
              <label for="mnth">Required Department: </label>
              <?php echo $fetch->dept_name; ?>
            </div>
           </div>
           <div class="col-lg-6"> 
              <div class="form-group">
                <label for="fid">Required Position: </label>
                <?php echo $fetch->reqd_pos; ?> 
               </div>
             </div>
          
             
        </div>
        <div class="col-lg-12">
          <div class="col-lg-6">        
            <div class="form-group">
              <label for="mnth">Reporting Authority: </label>
              <?php echo $fetch->fullname; ?>
            </div>
           </div>
           <div class="col-lg-6"> 
              <div class="form-group">
                <label for="fid">Request Date: </label>
                <?php echo $fetch->reqst_date; ?> 
               </div>
             </div>
          
             
        </div>
        <div class="col-lg-12">
          <div class="col-lg-6">        
            <div class="form-group">
              <label for="mnth">No. Of CV Shortlisted: </label>
              <?php echo $fetch->cv_nos; ?>
            </div>
           </div>
           <div class="col-lg-6"> 
              <div class="form-group">
                <label for="fid">No. Person Contacted (Call): </label>
                <?php echo $fetch->cont_persn; ?> 
               </div>
             </div>
          
             
        </div>
        <div class="col-lg-12">
          <div class="col-lg-6">        
            <div class="form-group">
              <label for="mnth">No. Of Interview: </label>
              <?php echo $fetch->intvw_nos; ?>
            </div>
           </div>
           <div class="col-lg-6"> 
              <div class="form-group">
                <label for="fid">No. Of Candidate Shortlisted: </label>
                <?php echo $fetch->candidate_shrtlst; ?> 
               </div>
             </div>
          
             
        </div>
<div class="col-lg-6">

         <div class="panel-body">
                                 <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead> 
                                            <tr> 
                                                <th>#</th>
                                                <th>Name Of Interviewer</th>
                                               
                                                
                                            </tr> 
                                            
                                        </thead> 
                                         <tbody>
                                           <?php 
                      
                      $eduquery = mysqli_query($con , "SELECT x.unique_id,y.*,z.fullname FROM `hr_recruitment_tracker` x , `hr_recruitment_intvw` y,`mstr_emp` z WHERE x.unique_id = y.unique_id AND y.interviewer_id=z.id AND x.id = $id AND y.status = '1'");
                          $i=1;
                while($row = mysqli_fetch_object($eduquery)){
                     ?>                   
                     <tr> 
                                                 <td><?php echo $i; ?></td> 
                                                <td><?php echo $row->fullname;  ?></td>
                                               
                                                
                                                
                                        </tr> 





                                          <?php $i++;} ?> 
                                             </tbody>
                                            </table>
                                    </div>
                                  </div>

</div>
<div class="col-lg-12">
          <div class="col-lg-6">        
            <div class="form-group">
              <label for="mnth">Management Interview: </label>
              <?php echo $fetch->mngmt_intvw; ?>
            </div>
           </div>
           <div class="col-lg-6"> 
              <div class="form-group">
                <label for="fid">No. of Candidate Finalised: </label>
                <?php echo $fetch->final_cndate; ?> 
               </div>
             </div>
          
             
        </div>
        <div class="col-lg-12">

         <div class="panel-body">
                                 <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead> 
                                            <tr> 
                                                <th>#</th>
                                                <th>Candidate Name</th>
                                                <th>Candidate Finalisation Date</th>
                                                <th>Date Of offer release</th>
                                                <th>Date Of Appointment Letter Release</th>
                                               
                                                
                                            </tr> 
                                            
                                        </thead> 
                                         <tbody>
                                           <?php 
                      
                      $eduquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_recruitment_tracker` x , `hr_recruitment_finalise` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                          $i=1;
                while($row = mysqli_fetch_object($eduquery)){
                     ?>                   
                     <tr> 
                                                 <td><?php echo $i; ?></td> 
                                                <td><?php echo $row->cnd_name;  ?></td>
                                                <td><?php echo $row->fianlise_date;  ?></td>
                                                <td><?php echo $row->offer_date;  ?></td>
                                                <td><?php echo $row->appnt_date;  ?></td>
                                               
                                                
                                                
                                        </tr> 





                                          <?php $i++;} ?> 
                                             </tbody>
                                            </table>
                                    </div>
                                  </div>

</div>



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
