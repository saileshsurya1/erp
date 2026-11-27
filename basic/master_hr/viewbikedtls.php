<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT *  FROM `bike_details`  WHERE  status='1' AND id=".$id);
          $fetch = mysqli_fetch_object($query);
?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Vehicle Details: Suryam Group</title>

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

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Details</h4>
                         <span style="float:right;">
    <a href="mngbikedtls.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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
                      <label for="Bike">Vehicle Name: </label>
                     <?php echo $fetch->bike_name; ?>
                </div>
              </div>
              <div class="col-lg-6">  
                  <div class="form-group">
                      <label for="Price">Vehicle Number: </label>
                       <?php echo $fetch->bike_number; ?>
                </div>
              </div>
            </div>
            <div class="col-lg-12">
                    <div class="col-lg-6">        
              <div class="form-group">
                      <label for="Engine Number">Engine Number: </label>
                     <?php echo $fetch->engine_number; ?>
                </div>
              </div>
              <div class="col-lg-6">  
                  <div class="form-group">
                      <label for="Price">Date: </label>
                       <?php echo $fetch->created_on; ?>
                </div>
              </div>
            </div>
            
                <div class="col-lg-12"><h5> <b>Vehicle Papers:</b></h5>

         <div class="panel-body">
                                 <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead> 
                                            <tr> 
                                                <th>#</th>
                                                <th>Document</th>
                                                <th>Images</th>
                                                <th>Expiry Date</th>
                                              
                                                
                                                
                                            </tr> 
                                            
                                        </thead> 
                                         <tbody>
                                           <?php 
                      
                      $othquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `bike_details` x , `bike_paper_image` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $id AND y.`status` = '1'");
                          
                $i=1;
                     while($oth = mysqli_fetch_object($othquery)){
                      $imgs = $oth->bike_paper_pic;
                   ?> 
                     <tr> 
                                                 <td><?php echo $i; ?></td> 
                                                <td> <?php echo $oth->bike_paper;  ?></td>
                                                
                                                 <td><?php  echo '<a href="bike_paper_img/'.$imgs.'" data-lightbox="bike_paper_pic"><img src="bike_paper_img/'.$imgs.'" width="260" class="thumbnail" height="150"></a>'; ?></td>
                                                 <td> <?php if($oth->expry_date == "0000-00-00"){ echo ' ' ;} else {echo $oth->expry_date; } ?></td>
                                        </tr> 





                                           <?php $i++;} ?> 
                                             </tbody>
                                            </table>
                                    </div></div>
           
           
          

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
