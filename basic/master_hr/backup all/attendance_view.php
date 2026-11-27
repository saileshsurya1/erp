<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['view_id'])){
  $hldy_id = $_GET['view_id'];
  $unique_id = $_GET['unique'];
  //echo  $hldy_id;
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Attendance View: Suryam Group</title>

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
        
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

 <!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />        
<!-- // Used For Auto Typing Search-->      
        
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="text-align: center;">Attendance View</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick="window.location.href='attendance_master.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                </span> 
                                        
                    
     
                    
                <div class="col-lg-12"  style="margin-top: 20px;">
                        <!-- <fieldset><legend><h5><b>Additional Holidays</b></h5></legend></fieldset> -->
                      
                            
                            <div class="row">
                              <div class="col-lg-4">
                                <?php
                                
                                $sql = mysqli_query($con,"SELECT x.year,y.lname FROM hr_holidays x,hr_location y WHERE x.id ='$hldy_id' AND x.office=y.id");
                                $fetch = mysqli_fetch_object($sql);
                                ?>
                                  <label>Year: <?php echo $fetch->year;?></label>
                              </div>
                              <div class="col-lg-4">
                                  <label>All Calender Sunday: </label>
                              </div>
                              <div class="col-lg-4">
                                  <label>Office: <?php echo $fetch->lname;?></label>
                              </div>
                            </div>
                        
                    
                    </div>  
                    
                          <div class="col-lg-12" style="margin-top: 20px;">
                            <fieldset><legend><h5><b>Common Holidays</b></h5></legend>
                              <table class="table table-bordered" style="width:50%;">
                                
                                        <thead>
                                          <tr>
                                          <th style="text-align: center;">DATE</th>
                                          <th style="text-align: center;">DAY</th>
                                          <th style="text-align: center;">PROGRAM</th>
                                         </tr>
                                        </thead>
                                      <tbody>
                                          <?php
                                          $sql_common = mysqli_query($con,"SELECT * FROM hr_common_holidays WHERE unique_id='$unique_id'");
                                          while($fetch_common = mysqli_fetch_object($sql_common)){
                                          ?>
                                          <tr>
                                              <td style="text-align: center;"><?php echo $fetch_common->dated;?></td>
                                              <td style="text-align: center;"><?php echo $fetch_common->day;?></td>
                                              <td style="text-align: center;"><?php echo $fetch_common->program;?></td>
                                          </tr>
                                      <?php } ?>
                                      </tbody>
                                  
                              </table>
                          </fieldset>
                          </div>

                        <div class="col-lg-12" style="margin-top: 20px;">
                                        <fieldset><legend><h5><b>Additional Holidays</b></h5></legend>
                                          <table class="table table-bordered" style="width:50%;">
                                            
                                                    <thead>
                                                      <tr>
                                                      <th style="text-align: center;">DATE</th>
                                                      <th style="text-align: center;">DAY</th>
                                                      <th style="text-align: center;">PROGRAM</th>
                                                     </tr>
                                                    </thead>
                                                  <tbody>
                                                      <?php
                                                      $sql_common = mysqli_query($con,"SELECT * FROM hr_addional_holidays WHERE holiday_id='$hldy_id'");
                                                      while($fetch_common = mysqli_fetch_object($sql_common)){
                                                      ?>
                                                      <tr>
                                                          <td style="text-align: center;"><?php echo $fetch_common->dated;?></td>
                                                          <td style="text-align: center;"><?php echo $fetch_common->day;?></td>
                                                          <td style="text-align: center;"><?php echo $fetch_common->program;?></td>
                                                      </tr>
                                                  <?php } ?>
                                                  </tbody>
                                              
                                          </table>
                                      </fieldset>
                                      </div>
                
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
