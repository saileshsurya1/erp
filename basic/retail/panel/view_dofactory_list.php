<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: view_dofactory_list.php <self page name>
# About Page: This page is used for showing details of each approved DO that were approved in the DO Details part
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-09-14 <page creation date>

# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>

# Linked Page(s): raise_dipatch.php, dofactory_list.php<pages name that link with this page>
# Database Tables:rtl_doitems, rtl_dolist, rtl_dispatch_items,`mstr_emp` ,fin_customers ,rtl_add_so  <tables name that link with this page>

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
    
        <link rel="shortcut icon" href="images/favicon.png" />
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
  $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,c.`cusmail`,y.`shipping_contperson`,y.`shipping_phone`,y.`organisation`,f.`factory_name`,f.`email`,x.`factory_contact`,f.`factory_incharge`,x.`factory_cell`,y.`ref_id`,y.`po_date` FROM `rtl_dolist` x,`mstr_emp` z,fin_customers c,rtl_add_so y,crmwtp_factory f WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` AND x.`customer_id`=y.`customer` and x.`id`='$id' and x.`po_no`=y.`po_no` and x.`factory`=f.`id`");
  $row=mysqli_fetch_object($result);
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "View DO Details :"; } else { echo "Add DO Details :" ;} ?> <span style="float:right;">
                            <a href="dofactory_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                          </h4>
                        
               
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset>
                           <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">Organisation : </label>
                                      <?php echo getCompanyName($con,$row->organisation); ?>
                                    
                                </div>
                            </div>
                             
                            
                           <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_no">Customer PO : </label>
                                       <?php echo $row->po_no; ?>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">Factory Name : </label>
                                      <?php echo $row->factory_name; ?>
                                    
                                </div>
                            </div>
                            
                            
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">Date : </label>

                                       <?php echo $row->date; ?>


                                </div>
                            </div>
                            
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name : </label>
                                     <?php echo $row->companynm; ?>
                                    
                                </div>
                            </div>
                          
                            
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_date">Contact person : </label>
                                        <?php echo $row->factory_contact; ?>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="enter_by">Enter By :</label>
                                      <?php echo $row->fullname; ?>
                                    
                                </div>
                            </div>
                            
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Contact Person : </label>

                                        <?php echo $row->shipping_contperson; ?>


                                </div>
                            </div>
                            
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="group_subtype">Cell : </label>
                                      <?php echo $row->factory_cell; ?>
                                    
                                </div>
                            </div>
                            
                          </div>
                          <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">DO No : </label>

                                       <?php echo $row->so_no; ?>


                                </div>
                            </div>
                            
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="group_subtype">Cell : </label>
                                      <?php  echo $row->shipping_phone; ?>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">Email: </label>

                                       <?php echo $row->email; ?>


                                </div>
                            </div>
                            
                              
                          </div>
                          <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="enter_by">DO Date : </label>
                                      <?php echo $row->so_date; ?>
                                    
                                </div>
                            </div>
                             
                          
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">Email: </label>

                                       <?php echo $row->cusmail; ?>


                                </div>
                            </div>
                              
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="enter_by">SO NO : </label>
                                      <?php echo $row->ref_id; ?>
                                    
                                </div>
                            </div>
                            
                             
                          
                            
                              
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">SO Date : </label>

                                       <?php echo $row->po_date; ?>


                                </div>
                            </div>
                            
                             
                          
                             
                              
                          </div>
                         
                         
                            <div class="col-lg-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 
                                               <th>SlNo</th>
                                              <th>Material</th>
                                              <th>UOM</th>
                                              <th>HSN</th>
                                              <th>Qty Ord</th>
                                              <th>DO Issued(Total)</th>
                                              <th>DO QTY</th>
                                              <th>DISP</th>
                                              <th>Pending</th>

                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>
                                          <?php
                                          $po_no=$row->po_no;
                                          $ref_id=$row->ref_id;
                                          $soid=$row->id;
                                          $cusid=$row->customer_id;
                                         $result = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv` FROM `rtl_add_so` x,rtl_so_items c,crmwtp_product_details m, rtl_doitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` AND x.`customer`='$cusid' and s.`so_id`='$soid' ORDER BY x.`id` DESC ");
                                        $i=1;
                                        $tot_pending=0;
                                         while ($row3=mysqli_fetch_object($result)) {

                                        $matid=$row3->material_id;
                                            $sql2 = "SELECT SUM(x.qty_apprv) as total_issue FROM `rtl_doitems` x, rtl_dolist y  WHERE x.`po_no`='$po_no' and x.material_id='$matid' and x.so_id='$soid' and y.id=x.so_id  and y.so_status!='2' ";
                                            $res2 = mysqli_query($con, $sql2);
                                            $row2 = mysqli_fetch_object($res2);

                                            $sql34 = "SELECT SUM(x.dispatch_qty) as total_disp FROM `rtl_dispatch_items` x,rtl_dispatch_details y  WHERE x.`do_id`='$soid' and x.`dispatch_id`=y.`id` and x.material_id='$matid'  and y.dispatch_status!='2' ";
                                            $res34 = mysqli_query($con, $sql34);
                                            $row34 = mysqli_fetch_object($res34);

                                          

                                        ?>


                                        <tr>
                                            <td><?php echo $i; ?></td>

                                             <td> 
                                              <?php echo $row3->model_name ?>
                                             </td>
                                             
                                             <td><?php echo $row3->uom ?></td>
                                             <td><?php echo $row3->hsn ?></td>
                                             <td><?php echo $row3->qty ?><input type="hidden" name="qty_ord[]" id="qty_ord" class="form-control" value=""></td>
                                            <td><?php echo $row2->total_issue ?><input type="hidden" name="qty_issue[]" id="qty_issue" class="form-control" style="width: 100px;"></td>
                                           
                                           <!--  <td><?php echo $qty_pend= $row3->qty-$row2->total_issue; ?> 
                                            <input type="hidden" name="qty_pend[]" id="qty_pend<?php echo $i;?>" class="form-control" value="<?php echo $qty_pend; ?>"></td> -->
                                            <td><?php echo $row3->qty_apprv; ?></td>
                                            <td><?php echo $row34->total_disp; ?></td>
                                            <td><?php echo $pending=$row3->qty_apprv-$row34->total_disp; ?></td>

                                        </tr>
                                        <?php 
                                        $tot_pending+=$pending;
                                        $i++; } ?>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div> 
                            
                            
                            <div class="col-lg-12">
                              <div class="col-lg-10">
                                <div class="form-group">
                                    <label for="customer_id">DELIVERY SCHEDULE:  </label>
                                    <?php echo  $row->delivery_schdl; ?>
                                </div>
                            </div>
                            
                            </div>
                           
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">
                                  <div class="col-lg-4">
                                     
                                  </div>
                                 
                             
                                
                                <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                  <?php
                                     $empappID = array("1", "2","215","216","74","316","219","292","6","351","352","353","382","397","358");
                                     array_push($empappID, $row->factory_incharge);
                                  if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) { 
                                     if($row->so_status==1 and $tot_pending>0){ ?>
                                            <a href="raise_dipatch.php?so_id=<?php echo $row->id; ?>"> <button type="button"  class="btn btn-success" onclick="return confirm('Are you sure to Raise dispatch for  this DO?');">Raise dispatch</button></a>
                                          <?php } }?>
                                    </div>
                                </div>
                            
                                 
                                  
                            </div>
                    </form>

    
      


					

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); 
        function getMaterialName($con,$id)
        {

            $query = mysqli_query($con,"SELECT model_name  FROM crmwtp_product_details WHERE id='$id' order by id DESC limit 1;");

          $row = mysqli_fetch_object($query);
          return $row->model_name;

        }
        function getStateName($con,$stid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->sname;
          }
          function getCompanyName($con,$comid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->organisation;
          }
          function getCompanyAddress($con,$addrid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id`='$addrid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->addrs_1.' ,'.$fthst->addrs_2.' ,'.$fthst->addrs_2;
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
