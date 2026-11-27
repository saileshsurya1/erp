<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
$id = $_GET['id'];

$query = mysqli_query($con,"SELECT x.*,y.`pname`,z.`sname`,a.`fullname`,b.`spname` FROM `coll_colctn_info` x,`coll_project` y,`crmwtp_state` z,`mstr_emp` a,`coll_subproject` b WHERE x.`project_id`=y.`id` AND x.`state_id`=z.`id` AND x.`sub_prjct_id` =b.`id` AND x.`coln_ex_id`=a.`id` AND x.`status`='1' AND x.`id`=".$id);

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>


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

	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

            <div id="page-wrapper">

            	<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">View Details</h4>

                        <span style="float:right;">

    <a href="mngcollctn.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

    </span>

    

                    </div>

                     

                    <!-- /.col-lg-12 -->

                </div>

 	   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

<script>
var nwbill = '<?php echo $fetch->bill_dt;?>'; 
var today = '<?php echo date("Y-m-d"); ?>'; 
var nwbill2 = '<?php echo $fetch->actual_bill_dt;?>'; 

  let inTime1 = moment(nwbill, 'YYYY-MM-DD');
  let inTime2 = moment(nwbill2, 'YYYY-MM-DD');
  let outTime1 = moment(today, 'YYYY-MM-DD');
  let duration1 = moment.duration(outTime1.diff(inTime1));
  let duration2 = moment.duration(outTime1.diff(inTime2));
 
let diff1 = duration1.format("d [days]");
let diff2 = duration2.format("d [days]");
</script> 		  

<fieldset>

	           <legend><h5><b>Basic info:-</b></h5></legend>


        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Bucket: </label>

              <?php echo $fetch->bucket; ?>

        

            </div>

           </div>

           <div class="col-lg-3"> 

              <div class="form-group">

                <label for="fid">Project Name: </label>
                <?php echo $fetch->pname; ?>
                  </div>

             </div>
             <div class="col-lg-3"> 

              <div class="form-group">

                <label for="fid">Sub Project Name: </label>
                <?php echo $fetch->spname; ?>
                  </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">State: </label>

        <?php echo $fetch->sname; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Hold / Payment / Security / Statutory: </label>

                <?php echo $fetch->payment; ?>
               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Sub Type: </label>

              <?php echo $fetch->sub_type; ?>
        

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Bill No/ Instrument No / Ref No: </label>

                  <?php echo $fetch->bill_no; ?>
               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Bill Dt / Instrument Dt / Ref Dt: </label>

        <?php echo $fetch->bill_dt; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Actual (Bill Dt / Instrument Dt / Ref Dt): </label>

                <?php echo $fetch->actual_bill_dt; ?>

                   </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Issued To /Client Name: </label>

               <?php echo $fetch->client_name; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Unit: </label>

                <?php echo $fetch->unit; ?>

               </div>

             </div>


        </div>

      
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Amount: </label>

              <?php echo $fetch->amount; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Bank: </label>

                <?php echo $fetch->bank; ?>
               </div>

             </div>


        </div>
          <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Payment Date: </label>

        <?php echo $fetch->payment_dt; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Amount Credited In Bank: </label>

                 <?php echo $fetch->amnt_in_bank; ?>
               </div>

             </div>


        </div>



      





        </fieldset>

        <fieldset>

             <legend><h5><b>Deduction:-</b></h5></legend>

              <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">IT TDS Percentage: </label>

        <?php echo $fetch->it_tds_percent; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">IT TDS Amount: </label>

              <?php echo $fetch->it_tds_amount; ?>
               </div>

             </div>


        </div>
         <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">GST Percentage: </label>

        <?php echo $fetch->gst_percent; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">GST Amount: </label>
              
              <?php echo $fetch->gst_amount; ?>

               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">LC Percentage: </label>

        <?php echo $fetch->lc_percent; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">LC Amount: </label>

                <?php echo $fetch->lc_amount; ?>

               </div>

             </div>


        </div>
         <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">EOT Percentage: </label>

        <?php echo $fetch->eot_percent; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">EOT Amount: </label>

              <?php echo $fetch->eot_amount; ?>
               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Royality Percentage: </label>

        <?php echo $fetch->royality_percent; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Royality Amount: </label>

               <?php echo $fetch->royality_amount; ?>
               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Penalty Percentage: </label>

         <?php echo $fetch->penalty_percent; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Penalty Amount: </label>
                
              <?php echo $fetch->penalty_amount; ?>
               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">SD Percentage: </label>

        <?php echo $fetch->sd_percent; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">SD Amount: </label>

                        <?php echo $fetch->sd_amount; ?>
               </div>

             </div>


        </div>

        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">ADD SD Percentage: </label>

        <?php echo $fetch->add_sd_percent; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">ADD SD Amount: </label>

             <?php echo $fetch->add_sd_amount; ?>

               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Other Deduction: </label>

        <?php echo $fetch->oth_dedctn; ?>

            </div>

           </div>




        </div>

         </fieldset>    

     <fieldset>

             <legend><h5><b></b></h5></legend>
             <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Total Amount: </label>

        <?php echo $fetch->total_amnt; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Difference: </label>

               <?php echo $fetch->diffrnc; ?>

               </div>

             </div>


        </div>

         <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Ageing As Per Ins Date: </label>

                        <?php if($fetch->amnt_in_bank = '0.00'){

                                                                  echo "<script>document.writeln(diff1)</script>";
                                                               } 
                                                                else{
                                                                       echo $fetch->agng_ins_dt;
                                                                    } 
                        ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Ageing As Per Actual: </label>
               
                        <?php if($fetch->amnt_in_bank = '0.00'){

                                                                  echo "<script>document.writeln(diff2)</script>";
                                                               } 
                                                                else{
                                                                       echo $fetch->agng_actual;
                                                                    } 
                        ?>

                

               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Diff Actual Vs Print: </label>

        <?php echo $fetch->diff_actl_vs_prnt; ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Collection Executive: </label>

              <?php echo $fetch->fullname; ?>
               </div>

             </div>


        </div>

         <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Project Manager: </label>

        <?php 

                    $prj_mn=mysqli_query($con, "SELECT * from mstr_emp WHERE status='1' AND id=".$fetch->prjt_mngr_id); 

                    while($ftmngr = mysqli_fetch_object($prj_mn)){

                      echo $ftmngr->fullname;
                    }

                                    ?>

            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Reason For Delay: </label>
                
                 <?php echo $fetch->dely_resn; ?>

               </div>

             </div>


        </div>
        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="personname">Person Responsible For Late: </label>

        <?php echo $fetch->prsn_rsnbl; ?>

            </div>

           </div>




        </div>
      </fieldset>           
<fieldset>

             <legend><h5><b>Bill Follow Up Reminder:-</b></h5></legend>


             <div class="col-lg-12">



         <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Sl No.</th>

                                                <th>Letter No.</th>

                                                <th>Date</th>
                                                <th>File</th>

                                              

                                                

                                                

                                            </tr> 

                                            

                                        </thead> 

                                         <tbody>

                                           <?php 

                      

                      $othquery = mysqli_query($con , "SELECT x.*,y.unique_id FROM coll_colctn_follwup x, coll_colctn_info y WHERE y.id=$id AND y.unique_id = x.unique_id");

                          

                $i=1;

                     while($oth = mysqli_fetch_object($othquery)){

                   ?> 

                     <tr> 

                                                 <td><?php echo $i; ?></td> 

                                                <td> <?php echo $oth->lettr_no;  ?></td>

                                                <td> <?php echo $oth->follow_dt;  ?></td>

                                                

                                                 <td><a href="downloadlettr.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $oth->letter_pic; ?>"><?php echo $oth->letter_pic; ?></a> </td>

                                        </tr> 


                                           <?php $i++;} ?> 

                                             </tbody>

                                            </table>

                                    </div></div>

           

           

          



        </div>


</fieldset>             
	







 </div>



 <!--row ends here-->

            </div>

            <!-- /# page wrapper -->

	



<?php require_once('../footer.php'); ?>



</div> 

<!-- /#wrapper -->





<!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

</body>

</html>