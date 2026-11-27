<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>



<?php 

          $id=$_GET['id'];

          $query = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`ltr_ctg_nm` FROM `hr_letter_management` x , `mstr_emp` y, `hr_letter_category` z WHERE x.`ltr_issud_by_id` = y.`id` AND x.`ltr_catgry_id`= z.`id` AND x.`status`='1' AND x.`id`=".$id);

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

    <a href="mngltrmgmt.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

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

              <label for="mnth">Letter Creation Date: </label>

            <?php echo $fetch->created_on; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Letter Issued By: </label>

                <?php echo $fetch->fullname; ?>

               </div>

             </div>

          

             

        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Letter Number: </label>

            <?php echo $fetch->lttr_no; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Letter From: </label>

                <?php echo $fetch->ltr_from; ?>

               </div>

             </div>

          

             

        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Letter To: </label>

            <?php echo $fetch->ltr_to; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">From Organisation: </label>

                <?php echo $fetch->frm_organztn; ?>

               </div>

             </div>

          

             

        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">To Organisation: </label>

            <?php echo $fetch->to_organztn; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Letter Type: </label>

               <?php echo $fetch->ltr_typ; ?> 

               </div>

             </div>

          

             

        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Letter Title: </label>

            <?php echo $fetch->ltr_title; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Letter Category: </label>

                 <?php echo $fetch->ltr_ctg_nm; ?>

               </div>

             </div>

          

             

        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Sent Date: </label>

            <?php echo $fetch->sent_date; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Received Date: </label>

                 <?php echo $fetch->recv_date; ?>

               </div>

             </div>

          

             

        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Sent Through: </label>

            <?php echo $fetch->snt_thrgh; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Courier Name: </label>

              <?php echo $fetch->curir_name; ?>  

               </div>

             </div>

          

             

        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Tracking Number: </label>

            <?php echo $fetch->trckng_no; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Letter Status: </label>

               <?php echo $fetch->ltr_status; ?> 

               </div>

             </div>

          

             

        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Letter Description: </label>

            <?php echo $fetch->ltr_desc; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Letter Attachment: </label>

            
              <a href="downldltrmgnt.php?id=<?php echo $fetch->id; ?>&&download_ltr_mngt=<?php echo $fetch->ltr_attch; ?>"><?php echo $fetch->ltr_attch; ?></a>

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

