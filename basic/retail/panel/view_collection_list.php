<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: view_collection_list.php <self page name>
# About Page: This page is used for viewing each collection.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-08-31 <page creation date>

# Modification By: <who recently modified this page>
# Modification Date:<page modification date>

# Linked Page(s): collection_list.php<pages name that link with this page>
# Database Tables:  rtl_collection_list, mstr_emp, fin_customers <tables name that link with this page>

-->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "View Details :"; } else { echo "Add DO Details :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
   

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">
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
<?php 
$id=$_GET['id'];
  $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm` FROM `rtl_collection_list` x,`mstr_emp` z,fin_customers c WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` and x.`unique_code`='$id' ");
  $row=mysqli_fetch_object($result);
  $unique_code=$row->unique_code;
  //$po_no=$row->po_no;
  //$sql21 = "SELECT SUM(collected_amount) as total_amount FROM `rtl_collection_list`  WHERE `unique_code`='$unique_code'  ";// need to ask?
  //$res21 = mysqli_query($con, $sql21);
  //$row = mysqli_fetch_object($res21);
 ?>
  <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "View Collection Details :"; } else { echo "Add Collection Details :" ;} ?> <span style="float:right;">
                            <a href="collection_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                          </h4>
                        
               
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                        <fieldset>
                           <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="enter_by">Enter By :</label>
                                      <?php echo $row->fullname; ?>
                                    
                                </div>
                            </div>
                           
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="cmpny_nme">Date : </label>
                                      <?php echo $row->date; ?>
                                    
                                </div>
                            </div>
                           
                            
                          </div>

                          <div class="col-lg-12">

                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name : </label>
                                     <?php echo $row->companynm; ?>
                                    
                                </div>
                            </div>
                               <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="po_no">Total Amount : </label>
                                       <?php echo $row->collected_amount; ?>

                                    
                                </div>
                            </div>
                            
                          </div>


                          <div class="col-lg-12">
                          <!--  <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="po_no">Total Amount : </label>
                                       <?php //echo $row->total_amount; ?>

                                    
                                </div>
                            </div>
                          -->
                            
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="compny_addrss">Collection Date : </label>

                                        <?php echo $row->coll_date; ?>


                                </div>
                            </div>
                          
                           <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="po_date">UTR No : </label>
                                    <?php

                                 if($row->utr_no=='')//if utr no is not present
                                   { ?>
                                    <input type="text" name="utr_no" form="acceptcol" value="<?php echo $row->utr_no; ?>" required>
                                  <?php 
                                }
                                  else
                                  { 
                                    ?>
                                    <?php echo $row->utr_no; ?>
                                    <input type="hidden" name="utr_no" form="acceptcol" value="<?php echo $row->utr_no; ?>" >
                                  <?php 
                                } ?>
                                        

                                    
                                </div>
                            </div>

                        </div>


                         <div class="col-lg-12">
                           
                            <?php if($row->attachment!=''){ ?>
                              <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="po_date">Attachment : </label>
                                    
                                    <a href="download_colattachment.php?id=<?php echo $row->id; ?>&download_file=<?php echo $row->attachment;?>" target="_blank"><?php echo $row->attachment; ?></a>
                                  
                                        

                                    
                                </div>
                            </div>
                          <?php } ?>


                          <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="compny_addrss">Factory : </label>

                                        <?php echo getFactoryName($con,$row->factory); ?>


                                </div>
                            </div>
                            
                            
                          </div>


                         
                         
                            <!-- <div class="col-lg-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 
                                               <th>SlNo</th>
                                              <th>Amount</th>
                                              <th>PO NO</th>

                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>
                                          <?php
                                          $po_no=$row->po_no;
                                          $soid=$row->id;
                                         $result = mysqli_query($con,"SELECT x.* FROM `rtl_collection_list` x  WHERE  x.`status`='1'  AND x.`unique_code`='$unique_code' ORDER BY x.`id` DESC ");
                                        $i=1;
                                         while ($row3=mysqli_fetch_object($result)) {

                                      

                                          

                                        ?>


                                        <tr>
                                            <td><?php echo $i; ?></td>

                                             <td> 
                                              <?php echo $row3->collected_amount ?>
                                             </td>
                                             
                                             <td><?php echo $row3->po_no ?></td>
                                             

                                        </tr>
                                        <?php $i++; } ?>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div>  -->
                                  <?php 
                           $empappID = array("1", "2","215","216","74","316","219","358","8","43","352");
                            if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) { 
                           if($row->finance_status==0){ ?>
                          <div class="col-lg-12">
                            <div class="col-lg-1">
                              <form action="collection_list.php" method="get" id="acceptcol">
                                <input type="hidden" name="po_apprv" value="<?php echo $row->unique_code?>">
                              <button type="submit"  class="btn btn-warning" onclick="return confirm('Are you sure to accept this Amount?');">Accept</button>
                            </form>
                            </div>
                            <div class="col-lg-1">
                              <a href="collection_list.php?po_cancel=<?php echo $row->unique_code?>">  <button type="button"  class="btn btn-danger" onclick="return confirm('Are you sure to reject this Amount?');">Reject</button></a>
                              </div>
                          </div>
                         <?php }  } ?>
                            
                            
                           
                           
                    
</fieldset>

					

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); 
         function getFactoryName($con,$factid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `crmwtp_factory` WHERE `id`='$factid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->factory_name;
          }
        ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
        
    </body>
</html>
