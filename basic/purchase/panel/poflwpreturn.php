<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>



<?php $stats = array("4", "5", "8"); 

$ide = $_POST['poid'];
$result = mysqli_query($con,"SELECT `po_no`,`id` as po_id, `follow_up_status` FROM `prj_po_order` WHERE  `status` = '1' AND `id` = '$ide'");



$fetchp = mysqli_fetch_object($result);

if(!in_array($fetchp->follow_up_status , $stats)) {?>

       <form name="myflwp" method="post" id="myflwp">

        <div class="form-group col-lg-6 col-md-6">

          <label for="follw_dte">Follow Up Date</label>

<input type="text" name="follw_dte" id="follw_dte" value="<?php echo date('Y-m-d'); ?>" readonly class="form-control" >

<input type="hidden" name="po_id" value="<?php echo $ide; ?>"> 

        </div>

                <div class="form-group col-lg-6 col-md-6">

          <label for="follow_msg">Message</label>

<textarea name="follow_msg" id="follow_msg" class="form-control" placeholder="Message" required></textarea>

        </div>




                        <div class="form-group col-lg-6 col-md-6">

          <label for="nxt_flw_up_dte">Next Follow Up Date</label>



                <div class='input-group date' id='datetimepicker'>

                  <input type="text" class="form-control" name="nxt_flw_up_dte" id="nxt_flw_up_dte" autocomplete="off"  placeholder="Next Follow Up Date" value="">

                  <span class="input-group-addon">

                    <span class="glyphicon glyphicon-calendar"></span>

                  </span>

                </div>

  

  </div>





<div class="form-group col-lg-6 col-md-6">

          

                

                <input type="submit" name="sbmtflwp" value="ADD" class="btn btn-success" id="sbmtflwp">



  </div>

  <div class="col-lg-12">

  <input type="button"  onClick="if(confirm('Do you want to cancel the PO?')){ document.getElementById('myflwp').style.display = 'none'; document.getElementById('cancl_msg').style.display = 'block';}" value="CANCEL" class="btn btn-danger" id="canlpo">

        </div>



 </form>

 <div  id="cancl_msg" style="display:none;">

 <form method="post">

 <div class="form-group">

          <label for="follow_msg">Reason for Cancel</label>

<input type="hidden" name="po_id" value="<?php echo $ide; ?>">

<textarea name="cancl_msg"  class="form-control" placeholder="Cancel Reason" required></textarea>

</div>

<input type="submit" name="canlpo" value="SUBMIT" class="btn btn-success">  <input type="button" name="back_btn" value="BACK" class="btn btn-warning"  onClick="document.getElementById('myflwp').style.display = 'block'; document.getElementById('cancl_msg').style.display = 'none';"> 

</form>

        </div>

    

 

 

<?php }  else{?>



  <p style="font-size: 20px;color: #fc8403;"> Follow Up Completed</p>

<?php } ?>

        

<?php $result = mysqli_query($con,"SELECT `po_no`,`id` as po_id FROM `prj_po_order` WHERE  `status` = '1' AND `id` = '$ide'");

                  

                  

                 



                     

                    $fetchp=mysqli_fetch_object($result);       

?>

        

  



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

<?php $ft_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_po_followup` x,`mstr_emp` y WHERE x.`followup_by_id` = y.`id` AND x.`po_tbl_id`=".$ide." ORDER BY `id` DESC");



$k =1;

while($ftch = mysqli_fetch_object($ft_qry)) {?>

                                         

                                          <tr>

                                            

                                            <td><?php echo $k; ?></td>

                                            <td><?php echo date('d/m/Y', strtotime($ftch->follw_dte)); ?></td>

                                            <td ><?php $str = $ftch->follow_msg; 

                                            echo wordwrap($str,50,"<br>\n");?></td>

                                           

                                            <td><?php echo date('d/m/Y', strtotime($ftch->nxt_flw_up_dte)); ?></td>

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

                                        <?php $po_qry = mysqli_query($con, "SELECT x.`modl_id`,x.`uom`,sum(x.`dispatched_qty`) as k,x.`ordr_qty`as l,x.`pending`,y.`material_name` FROM `prj_dispatch_initial_po_material` x, `prj_material` y,`prj_dispatch` z WHERE x.`modl_id`=y.`id` AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`po_no`='".$fetchp->po_no."' GROUP BY x.`modl_id`"); 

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

                                        <?php $pr_qry_in = mysqli_query($con, "SELECT DISTINCT (y.`pr_no`) FROM `prj_dispatch_initial_po_material` x,`prj_dispatch_initial_pr_material` y,`prj_dispatch` z WHERE x.`unique_id`=y.`unique_id` AND x.`unique_id` = z.`unique_id` AND z.`status`='1' AND x.`po_no`='".$fetchp->po_no."' AND x.`status`='1' AND y.`status`='1' ");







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



                              $pr_nw_qry = mysqli_query($con, "SELECT x.*,z.`material_name`,z.`uom` FROM `prj_quote_material_vitual_table` x,`prj_material` z,`prj_po_order` a  WHERE x.`material_id` =z.`id` AND a.`status`='1' AND a.`po_no` = '".$fetchp->po_no."' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '".$row_pr->pr_no."' ") ;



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

                                            <script>

   $(function () {

    $('#datetimepicker').datetimepicker({

      format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
      

    });

  });

</script>
