<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PO Details : Suryam Group</title>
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

          <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!--   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->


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
<style type="text/css">
 .modal-body {
  overflow-y: auto;
}


</style>
<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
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
                        <h4 class="page-header" style="color: brown;">PO Details</h4>
                         <a href="mng_po_fllwp.php" class="btn btn-info btn-xs">ALL PO</a>
						<a href="live_po_fllwp.php" class="btn btn-info btn-xs">LIVE PO</a>							 
                            <a href="compltd_po_fllwp.php" class="btn btn-default btn-md active">CAN/CLS/COM</a>  
                            <a href="todays_po_fllwp.php" class="btn btn-info btn-xs">FOLLOWUP SCHEDULE</a> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
  
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" >

                                <form method="post" class="form-inline" style="text-align:right;" action="compltdpolistdetailsdownld_reprt.php"> 
                                    
                                    <input type="submit" name="podetaildown_freport" value="Download Details of PO" class="btn btn-warning btn-xs"> 
                                
                                </form>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#b49d12a3;"> 

                                      <th>Sl.no</th>
                                     
                                      <th>PO No</th>
                                      <th>PO Date</th>
                                      <th>Organisation</th>
                                      <th>Project</th> 
                                      <th>Supplier Name</th>
                                      <th>Contact</th>
                                      <th>Attach</th>
                                       <th>Status</th>
                                      <th>Operations</th>
                                           </tr> 

                                        </thead> 

                                         <tbody>

                                            
<?php




                $result = mysqli_query($con,"SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname` FROM `prj_po_order` y, `prj_project` z,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`mstr_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND y.`follow_up_status` IN(4,5,8) ORDER BY y.`id`");

                  

                  

                 



                        $i=1;

                    while($fetchp=mysqli_fetch_object($result))



                        {



                ?>


                                        <tr> 

                               
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetchp->po_no; ?></td>
                        <td><?php echo $fetchp->apprv_date; ?> </td>
                         <td><?php echo $fetchp->organisation; ?></td>
                       <td style="width:250px;"><?php echo $fetchp->pname; ?></td>
                       
                        <td><?php echo $fetchp->supplier_name; ?></td>
                        <td><?php echo $fetchp->supl_contact; ?></td>
                       
                       
                        <td>
                          <a href="dwld_po_accptnc.php?id=<?php echo $fetchp->id; ?>&&download_file=<?php echo $fetchp->po_attachment; ?>"><?php echo $fetchp->po_attachment; ?></a>
                        </td>
                        <td><?php echo $fetchp->sname; ?></td>
                
                        <td nowrap>
                          <button type="button" class="btn btn-primary" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalfollowup<?php echo $i; ?>">Follow Up</button>







<!-- Modal -->
<div class="modal fade" id="modalfollowup<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Follow Up</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>

  <div class="modal-body">

     <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

                                        <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                      <th>Sl.no</th>
                                     
                                      <th>Date</th>
                                      <th>Message</th>
                                      <th>Next Follow Up</th>
                                      <th>Follow Up By</th> 
                 
                                           </tr> 

                                        </thead> 
                                        <tbody>
<?php $ft_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_po_followup` x,`mstr_emp` y WHERE x.`followup_by_id` = y.`id` AND x.`po_tbl_id`=".$fetchp->id." ORDER BY `id` DESC");

$k =1;
while($ftch = mysqli_fetch_object($ft_qry)) {?>
                                         
                                          <tr>
                                            
                                            <td><?php echo $k; ?></td>
                                            <td><?php echo $ftch->follw_dte; ?></td>
                                            <td ><?php $str = $ftch->follow_msg; 
                                            echo wordwrap($str,50,"<br>\n");?></td>
                                           
                                            <td><?php echo $ftch->nxt_flw_up_dte; ?></td>
                                            <td><?php echo $ftch->fullname; ?></td>
                                          </tr>
                                         
                                         <?php $k++;}?>
                                         </tbody>

                                       </table>
									   <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>
									   
									   <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                       <th>Sl. No.</th>
									   <th>Material</th>
									   <th>UOM</th>
									   <th>Qty. Ordered</th>
									   <th>Dispatched</th>
									   <th>Pending</th>
									   </tr>
									   

                                        </thead> 
                                       
									   
									   <?php 
									   $k = 1; 
									   $po_qry_in = mysqli_query($con, "SELECT DISTINCT (x.`po_no`) FROM `prj_dispatch_initial_po_material` x, `prj_dispatch` y WHERE x.`unique_id` = y.`unique_id`  AND y.`status`='1' AND x.`po_no`='".$fetchp->po_no."'");

$ft_po = mysqli_fetch_object($po_qry_in);


 if(mysqli_num_rows($po_qry_in) > 0){
									   
									   ?>
									    <tbody>
										<?php $po_qry = mysqli_query($con, "SELECT x.`modl_id`,x.`uom`,sum(x.`dispatched_qty`) as k,x.`ordr_qty`as l,x.`pending`,y.`material_name` FROM `prj_dispatch_initial_po_material` x, `prj_material` y,`prj_dispatch` z WHERE x.`modl_id`=y.`id` AND z.`status`='1' AND x.`unique_id`= z.`unique_id`  AND x.`ref_inv_no` = z.`inv_no` AND x.`po_no`='".$fetchp->po_no."' GROUP BY x.`modl_id`"); 
                    while($roww = mysqli_fetch_object($po_qry)) {?>
					<tr>
					<td> <?php echo $k; ?></td>
					
					<td><?php echo $roww->material_name; ?></td>
					<td><?php echo $roww->uom; ?></td>
					<td><?php echo $roww->l; ?></td>
					<td><?php echo $roww->k; ?></td>
					<td><?php echo $roww->l - $roww->k; ?></td>
					</tr>
					 <?php $k++; }?>
										</tbody>
										<?php $pr_qry_in = mysqli_query($con, "SELECT DISTINCT (y.`pr_no`) FROM `prj_dispatch_initial_po_material` x,`prj_dispatch_initial_pr_material` y,`prj_dispatch` z WHERE x.`unique_id`=y.`unique_id` AND x.`unique_id` = z.`unique_id`  AND z.`status`='1' AND x.`po_no`='".$fetchp->po_no."' AND x.`status`='1' AND y.`status`='1' ");



       if(mysqli_num_rows($pr_qry_in) > 0) {
 
while($row_pr = mysqli_fetch_object($pr_qry_in)) { ?>

                                        
										<?php
  



                             $pr_nw_qry = mysqli_query($con, "SELECT x.`matrl_id_pr`,x.`uom_pr`,x.`ordr_qty_pr`,sum(x.`dispatched_qty_pr`) as `ttl_disp`,y.`material_name` FROM `prj_dispatch_initial_pr_material` x,`prj_material` y,`prj_dispatch` z  WHERE x.`matrl_id_pr`=y.`id` AND x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no`  AND x.`ref_po_no`='".$fetchp->po_no."' AND x.`status`='1' AND z.`status`='1' AND x.`pr_no`='".$row_pr->pr_no."' GROUP BY x.`matrl_id_pr`") ;
							 if(mysqli_num_rows( $pr_nw_qry) > 0){?>
                                <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                       <th colspan="6">PR: <?php echo $row_pr->pr_no;?></th>
                                       </tr>
                                       

                                        </thead>
<tbody>                                     
							 <?php   
                       $k=1;
                       while($row1 = mysqli_fetch_object($pr_nw_qry))  {  

?>

                                         

                                               <tr>
                       
                             <td> <?php echo $k; ?></td>
                       <td><?php echo $row1->material_name; ?></td>
                        
                      <td><?php echo $row1->uom_pr;  ?></td> 
                      <td><?php echo $row1->ordr_qty_pr;  ?></td>

                      <td><?php echo $row1->ttl_disp;  ?></td>
                      <td><?php echo $row1->ordr_qty_pr - $row1->ttl_disp;  ?></td>  




            </tr>

							 <?php  $k++; }} ?> 
                                           
                                        
										</tbody>
<?php }}?>
                                      
 <?php }  else {?><tbody>
<?php
                                  $po_qry = mysqli_query($con, "SELECT x.`po_no`,y.*,z.`material_name` FROM `prj_po_order` x,`prj_quotation_material` y,`prj_material` z WHERE x.`unique_id`=y.`unique_id` AND z.`id`=y.`matid` AND x.`po_no`='".$fetchp->po_no."' AND y.`status`='1'");
$j=1;
      if(mysqli_num_rows($po_qry) > 0) {
		  while($roww = mysqli_fetch_object($po_qry)) {
                      ?>             

                                         

                                               <tr>
                             
                             <td> <?php echo $j; ?></td>
                      <td><?php echo $roww->material_name; ?></td>
                      <td><?php echo $roww->uom; ?></td>
                      <td><?php echo $roww->qty; ?></td>

                     

                      <td>0</td>
                      <td><?php echo $roww->qty; ?></td>
            
			</tr>
	  <?php  $j++;} ?>
                   </tbody>
				   
 
 

 <?php $pr_qry = mysqli_query($con, "SELECT DISTINCT (y.`pr_no`) FROM `prj_po_order` x,`prj_quote_material_vitual_table` y WHERE x.`unique_id`=y.`unique_id` AND x.`po_no`='".$fetchp->po_no."'");

       if(mysqli_num_rows($pr_qry) > 0) {


while($row_pr = mysqli_fetch_object($pr_qry)) {;


     
 ?> <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                       <th colspan="6">PR: <?php echo $row_pr->pr_no;?></th>
									   </tr>
									   

                                        </thead>
<tbody>										       

                           <?php

                           $nw_pr =  $row_pr->pr_no;

                              $pr_nw_qry = mysqli_query($con, "SELECT x.*,z.`material_name`,z.`uom` FROM `prj_quote_material_vitual_table` x,`prj_material` z,`prj_po_order` a  WHERE x.`material_id` =z.`id` AND  a.`po_no` = '".$fetchp->po_no."' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '".$row_pr->pr_no."' ") ;

$k=1;
      while($row1 = mysqli_fetch_object($pr_nw_qry))  {  ?> 
                                               <tr>
                       
                             <td> <?php echo $k; ?></td>
                       <td><?php echo $row1->material_name; ?></td>                       
                      <td><?php echo $row1->uom;  ?></td> 
                      <td><?php echo $row1->qty;  ?></td>
                      <td>0</td>
                      <td><?php echo $row1->qty;  ?></td>  
					  </tr>
					  <?php  $k++; }?> 
					  </tbody>
 <?php  }}}}  ?>

                                            </table>
  </div>
</div>
</div>
</div>     
<!-- Modal -->

                        </td>
                    </tr>


<?php $i++; } ?>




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
