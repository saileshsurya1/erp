

<?php require_once('../../config.php'); ?>



<?php 

          $id=$_GET['id'];

          $query = mysqli_query($con,"SELECT x.*,y.`id` as `rt_no` , z.`loc` as `name` FROM rtl_add_retailer x,rtl_route y, rtl_mid_loc z where x.route=y.unique_id and x.location=z.id and x.status='1' and x.id=".$id);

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

                       <h4 class="page-header">View Retailer/Distributer Details</h4>

                  
     <span style="float:right"><button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;"> BACK </button></span>

   

                  </div>

                </div>


                <div class="row">

                <fieldset>

               <legend><h5><b>Basic info:-</b></h5></legend>
<div class="col-lg-12">

          <div class="col-lg-6"> 
            <div class="form-group">
              <label >Time and Date: </label>
                <b><?php 
                echo $fetch->date_time; ?></b>
            </div>
          </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label>Firm Name: </label>

                <?php echo $fetch->firm; ?> 
              </div>
          </div>

    </div>

        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label >Route No: </label>

              <?php echo "Route No- ".$fetch->rt_no;?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label >Location: </label>

                <?php echo $fetch->name; ?> 

               </div>

             </div>

        </div>




        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label>Contact Person: </label>

              <?php echo $fetch->contact_person; ?>

            </div>

           </div>

           <div class="col-lg-6">        

            <div class="form-group">

              <label >Contact No: </label>

              <?php echo $fetch->contact_no; ?>

            </div>

           </div>

      </div>


       <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label >Mail Id: </label>

              <?php echo $fetch->e_mail; ?>

            </div>

           </div>

      </div>

       <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label >Owner: </label>

              <?php echo $fetch->owner; ?>

            </div>

           </div>

           <div class="col-lg-6">        

            <div class="form-group">

              <label >Contact No: </label>

              <?php echo $fetch->owner_cont_no; ?>

            </div>

           </div>

      </div>


    <div class="col-lg-12">

           <div class="col-lg-6">        

            <div class="form-group">

              <label >Mail Id(of Owner): </label>

              <?php echo $fetch->mail; ?>

            </div>

           </div>


      </div>


        <div class="col-lg-12">

           <div class="col-lg-6">        

            <div class="form-group">

              <label >Image: </label>
            <?php 

                echo '<a href="image_store/'.$fetch->img.'" data-lightbox="idproof"><img src="image_store/'.$fetch->img.'" width="220" class="thumbnail" height="150"></a>';?>
            </div>

           </div>



              <div class="col-lg-6">

                   <label >Products: </label>
         <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Sl No</th>

                                                <th>Product Name</th>

                                            </tr> 

                                        </thead> 

                                         <tbody>

                                           <?php 

                      

                      $eduquery = mysqli_query($con , "SELECT z.model_name, z.id as i_d FROM `rtl_add_retailer` x ,`rtl_retailer_product` y, `crmwtp_product_details` z WHERE x.id='$id' AND y.prod_uni_id=x.prod_uni_id AND y.products= z.id AND x.status='1' ORDER BY y.id ");

                          $i=1;

                while($row = mysqli_fetch_object($eduquery)){

                     ?>                   

                                 <tr> 

                                                <td><?php echo $i;  ?></td>

                                                <td><?php echo $row->model_name;  ?></td>
                                     </tr> 



                                          <?php $i++;} ?> 

                                             </tbody>

                                            </table>

                                    </div>

                                  </div>

              </div>
             
    

</div>
<div class="col-lg-12"> 
    <div class="col-lg-6">        

            <div class="form-group">

              <label >Product Brand: </label>

              <?php echo $fetch->brand; ?>

            </div>

           </div>
            <div class="col-lg-6">        

            <div class="form-group">

              <label >Demand: </label>

              <?php echo $fetch->demand; ?>

            </div>

           </div>

  </div>
  <div class="col-lg-12">
 <div class="col-lg-6">        

            <div class="form-group">

              <label >Others: </label>

              <?php echo $fetch->others; ?>

            </div>

           </div>
           
    <span style="float:right;">
    <a href="mng_retailer_dtls.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Manage List</a>
  </span><br><br>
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
