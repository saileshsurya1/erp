<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PR Tracker : Suryam Group</title>
  <!-- Bootstrap Core CSS -->

    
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

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>




<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>

             <script>
$(document).ready(function() {
   
   
   $('#pro_id').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>
 
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color: brown;">Pending PR Tracker</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">                                
                                        <a href="pr_tracker.php" class="btn btn-info btn-xs">All PR</a>
                                        <a href="pending_pr_tracker.php" class="btn btn-default btn-md active">Pending PR</a>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
                                                                                <thead> 
                                            <tr style="background-color:#a2fc8b;">
                                      <th>Sl. No.</th>
                                      <th>PR No.</th>
                                      <th>PR Date</th>
                                      <th>PR Type</th>
                                      <th>Request By</th>
                                      <th>Approved Date</th>
                                      <th>Complete Date</th>
                                      <th>Status</th>
                                      <th>Ageing</th>
                                      <th>Operation</th>             
                                           </tr> 
                                        </thead> 
<tbody>
    <?php
    $i=1;
$result = mysqli_query($con,"SELECT x.*, a.`approval_date`, b.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `mstr_emp` b WHERE x.`unique_id` = a.`unique_id` AND x.`req_person` = b.`id` AND x.`project_type` = 'EPC' AND x.`req_type` = 'BM (Supply)' GROUP BY x.`reqno` ORDER BY x.`reqno` asc");
                        
                    while($fetch=mysqli_fetch_object($result))
                        {
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM prj_requisition_bom x, prj_requisition y WHERE x.`unique_id` = y.`unique_id`AND y.`req_type` = 'BM (Supply)' AND x.`unique_id` = '$fetch->unique_id' ");
            $ftc2 = mysqli_fetch_object($qrt1);
            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'EPC' AND y.`pr_no` = '$fetch->reqno'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);
            if($ftc1->dsq<$ftc2->fnq){
                ?>

    <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $fetch->reqno;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>
    <td><?php echo $fetch->project_type;?></td>
    <td><?php echo $fetch->fullname;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->approval_date));?></td>   
    <td>
        <?php
        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'EPC' AND x.`pr_no` = '$fetch->reqno' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                echo date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                echo '';
              }  
        ?>
    </td>
    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>" ."Pending"; }  else{ echo "<b style='color:orange;font-weight:bold;'>" ."In Progress"."</b>"; } ?></td>
    <td>
        <?php
        
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
           
        ?>
    </td>    
    <td nowrap>
         <a onClick="window.open('getprdetails.php?id=<?php echo $fetch->reqno; ?>&u_id=<?php echo $fetch->unique_id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>
                          
                      </td>
</tr>
<?php $i++; }} 
$result = mysqli_query($con,"SELECT x.*, b.`fullname` FROM `main_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` AND x.`approval` = '2' GROUP BY x.`cmcpr_no` ORDER BY x.`cmcpr_no` asc");               


                    

                    while($fetch=mysqli_fetch_object($result))

                        {
$qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM main_pr_req_detail x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`rel_id` = '$fetch->id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'CMC' AND y.`pr_no` = '$fetch->cmcpr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

                            $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM main_approval_accept x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
            $ftc4 = mysqli_fetch_object($qrt4);
            if($ftc1->dsq<$ftc2->fnq){
                ?>
    <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $fetch->cmcpr_no;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->present_date));?></td>
    <td>CMC</td>
    <td><?php echo $fetch->fullname;?></td>
    <td><?php echo date('d-m-Y',strtotime($ftc4->approve_date));?></td>   
    <td>
        <?php
            

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'CMC' AND x.`pr_no` = '$fetch->cmcpr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                echo date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                echo '';
              }
            
        ?>
    </td>
    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>" ."Pending"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>" ."Completed"."</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>" ."In Progress"."</b>"; } ?></td>
    <td>
        <?php
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($ftc4->approval_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc4->approval_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
        ?>
    </td>    <td nowrap>
        <a onClick="window.open('getcmcprdetails.php?id=<?php echo $fetch->cmcpr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>
                         
                         
                      </td>
</tr>
<?php $i++; } }
$result = mysqli_query($con,"SELECT x.*,  b.`fullname` FROM `resco_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` AND x.`approval` = '2' GROUP BY x.`rescopr_no` ORDER BY x.`rescopr_no` asc");               


                    

                    while($fetch=mysqli_fetch_object($result))

                        {
                            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM resco_pr_req_details x, resco_pr_req y WHERE x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'RESCO CMC' AND y.`pr_no` = '$fetch->rescopr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

                            $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM resco_approval_accept x, resco_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
            $ftc4 = mysqli_fetch_object($qrt4);
            if($ftc1->dsq<$ftc2->fnq){
                            
                ?>
    <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $fetch->rescopr_no;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->present_date));?></td>
    <td>CMC</td>
    <td><?php echo $fetch->fullname;?></td>
    <td><?php echo date('d-m-Y',strtotime($ftc4->approve_date));?></td>   
    <td>
        <?php
            
            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'RESCO CMC' AND x.`pr_no` = '$fetch->rescopr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                echo date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                echo '';
              }
            
        ?>
    </td>
    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>" ."Pending"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>" ."Completed"."</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>" ."In Progress"."</b>"; } ?></td>
    <td>
        <?php
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($ftc4->approval_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc4->approval_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
        ?>
    </td>    <td nowrap>
        <a onClick="window.open('getrescocmcprdetails.php?id=<?php echo $fetch->rescopr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>
                         
                         
                      </td>
</tr>
<?php $i++; }}
$result = mysqli_query($con,"SELECT x.*, y.`date` as approve_date,  b.`fullname` FROM `aset_pr` x, `aset_req_details` y, `mstr_emp` b WHERE x.`req_by` = b.`id` AND x.`status` = '1' AND x.id = y.asset_id GROUP BY x.`aset_pr_no` ORDER BY x.`aset_pr_no` asc");               


                    

                    while($fetch=mysqli_fetch_object($result))

                        {

                   $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM aset_pr_detail x, aset_pr y WHERE x.`last_id` = y.`id` AND x.`id` = '$fetch->id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'ASSETS' AND y.`pr_no` = '$fetch->aset_pr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);         
                           
             if($ftc1->dsq<$ftc2->fnq){               
                ?>
    <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $fetch->aset_pr_no;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>
    <td>CMC</td>
    <td><?php echo $fetch->fullname;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->approve_date));?></td>   
    <td>
        <?php
            

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'ASSETS' AND x.`pr_no` = '$fetch->aset_pr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                echo date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                echo '';
              }
            
        ?>
    </td>
    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>" ."Pending"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>" ."Completed"."</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>" ."In Progress"."</b>"; } ?></td>
    <td>
        <?php
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
        ?>
    </td>    <td nowrap>
        <a onClick="window.open('getassetsprdetails.php?id=<?php echo $fetch->aset_pr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>
                         
                         
                      </td>
</tr>
<?php $i++; }}
 ?>
</tbody>
                                

                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
