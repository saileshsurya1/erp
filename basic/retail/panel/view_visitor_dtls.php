<?php require_once('../../config.php'); ?>



<?php //how many people visited a partivular firm
//and x.visitor_id='".$_SESSION['ERP_SESS_ID']."'
          $id=$_GET['id'];
         

          $query=mysqli_query($con,"SELECT x.*, y.firm as `firmname` , w.sname as `statename` from rtl_add_visitor x, rtl_add_retailer y, rtl_route z, prj_state  w where x.retailer= y.id and x.route=z.id and z.state = w.id  and x.status='1' and x.id=".$id);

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

                       <h4 class="page-header">View Visitor Details</h4>

                  
     <span style="float:right;">
    <a href="mng_visitor_dtls.php" class="btn btn-warning btn-xs" style="font-weight: bold;">BACK</a>
  </span><br><br>

   

                  </div>

                </div>


                <div class="row">

                <fieldset>

               <legend><h5><b>Basic info:-</b></h5></legend>
<div class="col-lg-12">


           <div class="col-lg-6"> 

              <div class="form-group">

                <label>Firm Name: </label>

                <?php echo $fetch->firmname; ?> 
              </div>
          </div>

    </div>

        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label >Route No : </label>

              <?php echo $fetch->route." [ ".$fetch->statename." ] "; ?>

            </div>

           </div>
        </div>

 
           <div class="col-lg-12">
            <div class="col-lg-6"> 

              <div class="form-group">

                <label >Location: </label>

                <?php   echo $fetch->loc;  ?> 

               </div>

             </div>

        </div>


      <div class= "col-lg-12">


                   
                  <div class="panel-body">
                    <label >Total Visit: </label>

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Sl No</th>

                                                <th>Visit Date & Time</th>
                                                <th>S.Executive</th>
                                                <th>Point discussed</th>
                                                <th>Demands</th>

                                            </tr> 

                                        </thead> 

                                         <tbody>
                            <?php

                             $retailer=$_GET['retail'];
                             $query2=mysqli_query($con,"SELECT x.*, y.firm , e.fullname as `username` FROM rtl_add_visitor x , rtl_add_retailer y , mstr_emp e  where  x.retailer=y.id  and x.visitor_id=e.id and x.retailer=".$retailer);
                             $i=1;
 //SELECT x.*, y.firm as `firmname` , w.sname as `statename` , e.uname as `username` from rtl_add_visitor x, rtl_add_retailer y, rtl_route z, prj_state w, mstr_emp e where x.retailer= y.id and x.route=z.id and z.state = w.id and x.visitor_id=e.id and x.status='1' and x.id='7' 


                    while($fet=mysqli_fetch_object($query2))

                        {
                                        ?>
                                        <tr>
    
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fet->visitor_date ;?></td>
                                                    <td><?php echo $fet->username;?></td>
                                                    <td><?php echo $fet->points_discussed ;?></td>
                                                    <td><?php echo $fet->demands ;?></td>

                            <?php 
                       $i++; }
                            ?>
                               </tbody>

                                            </table>

                                    </div>

                                  </div>


</div>

  </fieldset>

					    	

                </div>

              </div>


        </div>
        <script src="../../js/metisMenu.min.js"></script>-->



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>



