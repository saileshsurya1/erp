<?php require_once('../../config.php'); ?>



<?php 

          $id=$_GET['id'];

          $query = mysqli_query($con,"SELECT x.* , y.* from rtl_route x, prj_state y WHERE x.state=y.id AND  x.id=".$id);

          $fetch = mysqli_fetch_object($query);
?>
<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Details: Suryam Group</title>


        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <link href="../../css/timeline.css" rel="stylesheet">

        <link href="../../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

     <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

    

    <link rel="shortcut icon" href="images/favicon.png" />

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

        <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php');; // include Menu Portion ?>

              

            </nav>

<div id="page-wrapper">

				 <div class="row">

                    <div class="col-lg-12">

                       <h4 class="page-header">View Details</h4>

                        <span style="float:right;">

    <a href="mng_route_dtls.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

    </span>

                  </div>

                </div>


                <div class="row">

                <fieldset>

               <legend><h5><b>Basic info:-</b></h5></legend>
<div class="col-lg-12">

          <div class="col-lg-6"> 
            <div class="form-group">
              <label for="mnth">State: </label>
                <b><?php 
                echo $fetch->sname; ?></b>
            </div>
          </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Source [ From ]: </label>

                <?php echo $fetch->fr_om; ?> 
              </div>
          </div>

    </div>

        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Destination [ To ]: </label>

              <?php echo $fetch->to_to; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Distance To Be Travelled: </label>

                <?php echo $fetch->distance; ?> 

               </div>

             </div>

        </div>




        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">No Of Locations: </label>

              <?php echo $fetch->location; ?>

            </div>

           </div>

      </div>




        <div class="col-lg-12">



         <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Location No</th>

                                                <th>Mid-Locations</th>

                                                <th>Distance</th>

                                            </tr> 

                                            

                                        </thead> 

                                         <tbody>

                                           <?php 

                      

                      $eduquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `rtl_route` x , `rtl_mid_loc` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1' ORDER BY y.order_no");

                          $i=1;

                while($row = mysqli_fetch_object($eduquery)){

                     ?>                   

                                 <tr> 

                                                <td><?php echo $row->order_no;  ?></td>

                                                <td><?php echo $row->loc;  ?></td>

                                                <td><?php echo $row->dis;  ?></td>
         

                                        </tr> 



                                          <?php $i++;} ?> 

                                             </tbody>

                                            </table>

                                    </div>

                                  </div>



</div>


            </fieldset>

					    	

                </div>

              </div>


        </div>

    

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>