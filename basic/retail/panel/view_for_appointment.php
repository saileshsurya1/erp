<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: search_all_task_type.php <self page name>
# About Page: This page is used for product add page.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-08-07 <page creation date>

# Modification By: Sushmita Bhadra<who recently modified this page>
# Modification Date:<page modification date>

# Linked Page(s): mng_activities_dtls.php<pages name that link with this page>
# Database Tables:  rtl_add_activity_task, mstr_emp, rtl_add_retailer <tables name that link with this page>

-->


<?php 

          $id=$_GET['id'];

          $query = mysqli_query($con,"SELECT x.*,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_appointment x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client= z.id and x.status='1' and x.id=".$id);

          $fetch = mysqli_fetch_object($query);
  ?>
  <?php 

          if(isset($_POST['submit_appoint_comments']))
          {

            $nw_id= $_GET['id'];
            $comment=mysqli_real_escape_string($con,$_POST['comment']);

            $outcome=mysqli_real_escape_string($con,$_POST['outcome_status']);
             $appoint_cmpltd_dt=mysqli_real_escape_string($con,$_POST['appoint_cmpltd_dt']);

            $update_query=mysqli_query($con,"UPDATE rtl_add_appointment set comments='$comment', outcome='$outcome',appoint_cmpltd_dt='$appoint_cmpltd_dt', appointment_status='1' where id=".$nw_id);

            if($update_query)
            {
              $msg="Your Comment is added successfully.";
            }
          }
?>
<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Appointment Details: Suryam Group</title>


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

<!-- <script>
  $(document).ready(function(){
    $('#info_table').hide();
  })
</script> -->
<?php 
 if($fetch->appointment_status=='1')
    {
      ?>
      <script>
        $(document).ready(function(){
          $('#seperate_form').hide();
               $('#info_table').show();
        });
      </script>
   <?php
    }
    
    ?>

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

                       <h4 class="page-header">View Appointment Details</h4>

                  
      <span style="float:right"><button onClick='javascript:location.href="mng_activities_dtls.php"' class="btn btn-warning btn-xs" style="font-weight: bold;"> BACK  </button></span><br><br>

   

                  </div>

                </div>


                <div class="row">

                <fieldset>

               <legend><h5><b>Basic info:-</b></h5></legend>
<div class="col-lg-12">

          <div class="col-lg-6"> 
            <div class="form-group">
              <label >Sales Executive : </label>
                <b><?php 
                echo $fetch->Sales_executive; ?></b>
            </div>
          </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label>Appointment Title : </label>

                <?php echo $fetch->title; ?> 
              </div>
          </div>

    </div>

        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label >Appointment Description : </label>

              <p><?php echo $fetch->description;?></p>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label >Client/Retailer : </label>

                <?php echo $fetch->retailer_firm; ?> 

               </div>

             </div>

        </div>




        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label>Full Day Appointment [ yes / no ] : </label>

              <?php echo $fetch->f_day; ?>

            </div>

           </div>

      </div>


       <div class="col-lg-12">

        <div class="col-lg-6">        

            <div class="form-group">

              <label >From Date : </label>

              <?php echo $fetch->from_date; ?>

            </div>

           </div>

          <div class="col-lg-6">        

            <div class="form-group">

              <label >Start Time For Appointment : </label>

              <?php echo $fetch->need_time; ?>

            </div>

           </div>

      </div>

       <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label >To Date: </label>

              <?php echo $fetch->to_date; ?>

            </div>

           </div>

           <div class="col-lg-6">        

            <div class="form-group">

              <label >End Time For Appointment: </label>

              <?php echo $fetch->need_time1; ?>

            </div>

           </div>

      </div>


    <div class="col-lg-12">

           <div class="col-lg-6">        

            <div class="form-group">

              <label >Where : </label>

              <?php echo $fetch->wher_e; ?>

            </div>

           </div>


      </div>
    </fieldset>

    <div class= "col-lg-12" id="seperate_form">

        <legend><h5><b>Provide Comment and Outcome :-</b></h5></legend>
<form method="post">
      <div class="row">
       <span><?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?></span>

        <div class="col-lg-12">
          <div class="col-lg-5">
                          <div class="form-group">
                               <label for="retailer">Comments </label>
                                   <input type="text" id="comment" name="comment" placeholder="Enter Comments" class="form-control" autocomplete="off">
                                    
                            </div>
                   </div>

            <div class="col-lg-5">
                        <div class="form-group">
                            <label>Outcome</label>
                            <select name="outcome_status" id="outcome_status" class="form-control">
                              <option value="">--Select Outcome--</option>
                              <option value="INTERESTED">INTERESTED</option>
                              <option value="NOT INTERESTED">NOT INTERESTED</option>
                              <option value="LEFT MESSAGE">LEFT MESSAGE</option>
                              <option value="NO RESPONSE">NO RESPONSE</option>
                            </select>
                        </div>
                    </div>

         </div>
          <div class="col-lg-5" style="display:none" >
                          <div class="form-group">
                               <label for="t_date1">Today's Date </label>
                                   <input type="text" id="appoint_cmpltd_dt" name="appoint_cmpltd_dt" value="<?php echo date('y-m-d');?>" class="form-control" autocomplete="off" readonly >
                                    
                            </div>
                   </div>


          <div class="col-lg-11" >
           <input type="submit" name="submit_appoint_comments" id="submit_appoint_comments" value="SUBMIT"  class="btn btn-success mr-2" style="float:right;">
        </div> 

</form>
</div>
  

					    	

                </div>

              </div>
 <div class= "col-lg-8" id="info_table" style="display:none;">


                   
               
                    <label >Comments : </label>

                      

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Sl No</th>

                                                <th>Comments</th>
                                                <th>Outcome</th>
                                              

                                            </tr> 

                                        </thead> 

                                         <tbody>
                            <?php

                       
                             $query2=mysqli_query($con,"SELECT * from rtl_add_appointment WHERE id=".$id);
                             $i=1;
 //SELECT x.*, y.firm as `firmname` , w.sname as `statename` , e.uname as `username` from rtl_add_visitor x, rtl_add_retailer y, rtl_route z, prj_state w, mstr_emp e where x.retailer= y.id and x.route=z.id and z.state = w.id and x.visitor_id=e.id and x.status='1' and x.id='7' 


                    while($fet=mysqli_fetch_object($query2))

                        {
                                        ?>
                                        <tr>
    
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fet->comments ;?></td>
                                                    <td><?php echo $fet->outcome;?></td>
                                                  
                            <?php 
                       $i++; }
                            ?>
                               </tbody>

                                            </table>

                       

                             


</div>


        </div>
        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>
