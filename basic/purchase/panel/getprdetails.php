<?php require_once ('../../auth.php'); ?>
<?php require_once ('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>PR Details : Suryam Group</title>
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
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
   </head>
   <body>
      <div id="wrapper">
         <div id="page-wrapper" style="margin-left: 0;">
            <div class="row">
               <div class="col-lg-12">
                  <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">PR Tracker : <?php echo $_GET['id'];?></h4>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here -->  
               <?php

$pr_id = $_GET['id'];
$unique_id = $_GET['u_id'];

?>
               
          <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>
                                       
                                       <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                       <th>Sl. No.</th>
                                       <th>Material</th>
                                       <th>UOM</th>
                                       <th>Qty</th>
                                       <?php
                                       $qrt4 = mysqli_query($con,"SELECT a.`po_no` FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_id' GROUP BY x.`unique_id` ORDER BY a.`created_on` DESC");
                                       if(mysqli_num_rows($qrt4) > 0) {
              while($ftc4 = mysqli_fetch_object($qrt4)){
                                       ?>
                                       <th>PO <?php echo $ftc4->po_no;?></th>
                                       <?php }}?>                       
                                       <th>Pending</th>
                                       </tr>
                                       

                                        </thead> 
                                       
                                       <tbody>
                                       <?php 
                                      $j=1; 
                                       $pr_qry = mysqli_query($con, "SELECT x.*, a.`material_name`, a.`id` as matid FROM prj_requisition_bom x, prj_requisition y, prj_material a WHERE x.`unique_id` = y.`unique_id`AND y.`project_type` in('EPC', 'Office')  AND x.`material_name` = a.`id` AND x.`unique_id` = '$unique_id' GROUP BY x.`material_name`  ");            
                                       
          while($roww = mysqli_fetch_object($pr_qry)) {
                      ?>             

                                         

                                               <tr>
                             
                             <td> <?php echo $j; ?></td>
                      <td><?php echo $roww->material_name; ?></td>
                      <td><?php echo $roww->uom; ?></td>
                      <td><?php echo $roww->final_qty; ?></td>
                      <?php
$num = 0;
                      $qrt4 = mysqli_query($con,"SELECT a.`po_no`, a.`unique_id`, a.`follow_up_status` FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_id' GROUP BY x.`unique_id` ORDER BY a.`created_on` DESC");
                                       if(mysqli_num_rows($qrt4) > 0) {
              while($ftc4 = mysqli_fetch_object($qrt4)){                
                                       $qrt5 = mysqli_query($con,"SELECT SUM(x.`qty`) AS qty FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_id' AND x.`material_id` = '$roww->matid' AND a.`unique_id` = $ftc4->unique_id  GROUP BY x.`material_id` ORDER BY a.`created_on` DESC");
                                       
                                       if(mysqli_num_rows($qrt5) > 0) {
                                        
              while($ftc5 = mysqli_fetch_object($qrt5)){               
                if($ftc4->follow_up_status== '3' || $ftc4->follow_up_status== '5' || $ftc4->follow_up_status== '7'){ $num = $num + $ftc5->qty;}
                                       ?>
                                       <td><?php echo $ftc5->qty;?></td>
                                       <?php }} else { ?><td>0</td><?php }}}?> 
                     

                      
                      <td><?php echo $roww->final_qty - $num; ?></td>
            
            </tr>

      <?php  $j++;} ?>

                                  <tr style="background-color:#ed7b88;"> 

                                       <td colspan="4"><strong>PO STATUS</strong></td>
                                       <?php
                                       $qrt4 = mysqli_query($con,"SELECT d.`sname`, a.`follow_up_status` FROM `prj_quote_material_vitual_table` x, `prj_po_order` a, `mstr_status` d WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`follow_up_status` =d.`id` AND x.`pr_no` = '$pr_id' GROUP BY x.`unique_id` ORDER BY a.`created_on` DESC");
                                       
              while($ftc4 = mysqli_fetch_object($qrt4)){
                                       ?>
                                       <td bgcolor="<?php if($ftc4->follow_up_status==3){echo 'orange';} else if($ftc4->follow_up_status==4){echo 'red';} else if($ftc4->follow_up_status==5){echo 'green';} if($ftc4->follow_up_status==7){echo 'blue';} ?>"><strong><font color="white"><?php echo $ftc4->sname ;?></font></strong></td>
                                       <?php }?>
                                       <td>&nbsp;</td>
                                       </tr>          
                                       

                                        </tbody>



                                            </table>    
            

		
												
                  
                 


                           
                              
               <!-- //Body Ends Here -->    	
            </div>
            <!-- /.row -->
         </div>
         <!-- /#page-wrapper -->       
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>