<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $row= mysqli_query($con,"SELECT x.*,y.`sname`,z.`distname`,a.`organisation` FROM `pur_address` x,`prj_state` y,`prj_district` z,`prj_organisation` a where x.`sid`=y.`id` AND x.`org_id`=a.`id` AND x.`did`=z.`id` AND x.`id`=".$id);
    $fetch = mysqli_fetch_object($row);
  }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>Manage Address : View Details</title>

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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Details</h4>
<span style="float:right;">
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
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
                      <label for="Product">Organisation: </label>
                                  <?php echo $fetch->organisation; ?>
                    </div>
                        </div>
                    <div class="col-lg-4">  
                    <div class="form-group">
                      <label for="Price">Address Type: </label>
                      <?php echo $fetch->addrss_type; ?>
                     
                      </div>
                    </div>
          
                </div>

                            <div class="col-lg-12">
                    <div class="col-lg-4">              
                    <div class="form-group">
                      <label for="Product">State Name: </label>
                                  <?php echo $fetch->sname; ?>
                    </div>
                        </div>
                    <div class="col-lg-4">  
                    <div class="form-group">
                      <label for="Price">District Name: </label>
                      <?php echo $fetch->distname; ?>
                     
                      </div>
                    </div>
                     <div class="col-lg-4">  
                    <div class="form-group">
                      <label for="Price">GST No.: </label>
                      <?php echo $fetch->gst_no; ?>
                     
                      </div>
                    </div>
                </div>
                  <div class="col-lg-12">
                    <div class="col-lg-4">              
                    <div class="form-group">
                      <label for="Product">Addres Line 1: </label>
                                  <?php echo $fetch->addrs_1; ?>
                    </div>
                        </div>
                    <div class="col-lg-4">  
                    <div class="form-group">
                      <label for="Price">Addres Line 2: </label>
                      <?php echo $fetch->addrs_2; ?>
                     
                      </div>
                    </div>
                             <div class="col-lg-4">  
                    <div class="form-group">
                      <label for="Price">Addres Line 3: </label>
                      <?php echo $fetch->addrs_3; ?>
                     
                      </div>
                    </div>
                                            <div class="col-lg-4">  
                    <div class="form-group">
                      <label for="Price">PIN Code: </label>
                      <?php echo $fetch->pin_code; ?>
                     
                      </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-4">              
                    <div class="form-group">
                      <label for="Product">Created On: </label>
                                  <?php echo $fetch->created_on; ?>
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

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
