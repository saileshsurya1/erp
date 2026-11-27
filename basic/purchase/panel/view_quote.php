<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
      require_once "../../new_header.php";
 ?>

   <title>View Quotation Details: Suryam Group</title>
   <link rel="shortcut icon" href="images/favicon.png" />
<!--       <style>
         .glyphicon{
         line-height: 0 !important;
         }
         @media print {
         #printPageButton {
         display: none;
         }
         }
      </style> -->
   

      <script>
         $(function () {
          $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
         }); 
      </script>

         <div id="page-wrapper">
            <section class="top_sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h5 class="alert-success fw-bolder p-3 text-center">
                        QUOTATION DETAILS
                        <span class="pull-right">
                           <span>
                              <a class="btn" onclick="javascript:window.print();" id="printPageButton" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print"><i class="fa-duotone fa-print fa-lg" style="--fa-primary-color: #001c40; --fa-secondary-color: #001c40;"></i></a>
                           </a>
                           <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
                        </span>
                     </h5>
                  </div>
               </div>
       
        
               <div class="row">
                  
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <?php 
                        $quoteid = $_GET['id'];
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`created_on` as req_date, y.`sup_loc`, z.`pname`, a.`prj_type`, o.`organisation` as orgnm FROM `prj_cs_quotation_original` x, `prj_rfq` y, `prj_project` z, `prj_order` c,`mstr_rate_rqst_type` a,  `prj_organisation` o WHERE x.`id` = $quoteid AND x.`rfq_no` = y.`rfq_no` AND y.`prj_type`= a.`id` AND z.`ptype_org`=o.`id` AND  x.`prj_id` = z.`id` GROUP BY x.`id`");
                                  $i = 1;
                                  // $fetchs = mysqli_fetch_object($sql_fetchs);
                                  $fetchs = mysqli_fetch_object($sql_fetchs);
                                  $get_sup = mysqli_query($con,"SELECT  CASE  WHEN `supl_name` REGEXP '^[0-9]+$' THEN `pur_supplier`.`supplier_name` ELSE `supl_name` END AS getsup
                FROM `prj_cs_quotation_original`  LEFT JOIN `pur_supplier` ON `prj_cs_quotation_original`.`supl_name` = `pur_supplier`.`id` WHERE `prj_cs_quotation_original`.`supl_name` = '$fetchs->supl_name'");                
                $getsupres =  mysqli_fetch_object($get_sup);?>
                     <div class="table-responsive">            
                        <table class="table table-bordered w-100">
                           <!-- <thead> -->
                           <tr>
                              <th>RFQ No</th>
                              <td colspan="3">
                                 <?php echo $fetchs->rfq_no; ?>
                              </td>
                              <th>RFQ Date</th>
                              <td colspan="3">
                                 <?php 
                                    $dt=new DateTime($fetchs->req_date);
                                    
                                    echo $dt->format('d/m/Y'); 
                                    
                                    ?>
                              </td>
                              <th>Organisation</th>
                              <td colspan="3">
                                 <?php 
                                    
                                    
                                   echo $fetchs->orgnm; 
                                    ?>
                              </td>
                           </tr>
                           <tr>
                              <th colspan="2">Project Type</th>
                              <td colspan="4">
                                 <?php echo $fetchs->prj_type; ?>
                              </td>
                              <th colspan="2">Project Name</th>
                              <td colspan="4"><?php echo $fetchs->pname; ?></td>
                           </tr>
                           <tr>
                              <th colspan="2">Supply Location</th>
                              <td colspan="10"><?php echo $fetchs->sup_loc; ?></td>
                           </tr>
                           <tr>
                              <th colspan="2">Project GST No</th>
                              <td colspan="10"><?php echo $fetchs->gst_no; ?></td>
                           </tr>
                           <!--                   <tr>
                              <?php
                                 //$quoid = $_GET['id'];
                                 
                                 // $prjc = //mysqli_query($con,"SELECT a.`req_phone`, b.`fullname`, b.`uemail` FROM `prj_cs_quotation` x, `prj_rfq` y, `prj_requisition` a, `mstr_emp` b WHERE x.`id` = $quoid AND x.`rfq_no` = y.`rfq_no` AND y.`req_no` = a.`reqno` AND a.`req_person` = b.`id`");
                                 
                                 //   $fetch_ct = //mysqli_fetch_object($prjc);
                                 
                                 
                                 
                                 //        ?>
                              
                              
                              
                              <th colspan="2">Project Contact</th>
                              
                              <td colspan="2"><?php //echo $fetch_ct->fullname; ?></td>
                              
                              <th colspan="2">Phone No</th>
                              
                              <td><?php //echo $fetch_ct->req_phone; ?></td>
                              
                              <th>Email</th>
                              
                              <td colspan="2"><?php //echo $fetch_ct->uemail; ?></td>
                              
                              
                              
                              </tr>
                              
                              -->
                           <tr>
                              <th colspan="2">Supplier Name</th>
                              <td colspan="10"><?php echo $getsupres->getsup; ?></td>
                           </tr>
                           <tr>
                              <th colspan="2">Supplier Address</th>
                              <td colspan="10"><?php echo $fetchs->supl_address; ?></td>
                           </tr>
                           <tr>
                              <th colspan="2">Supplier GST No</th>
                              <td colspan="10"><?php echo $fetchs->supl_gst; ?></td>
                           </tr>
                           <tr>
                              <th colspan="2">Supplier Mail ID</th>
                              <td colspan="4"><?php echo $fetchs->supl_mail; ?></td>
                              <th colspan="2">Supplier Contact</th>
                              <td colspan="4"><?php echo $fetchs->supl_contact; ?></td>
                           </tr>
                           <tr>
                              <td colspan="12">
                              </td>
                           </tr>
                           <tr class="bg-dark">
                              <th>Sl. No</th>
                              <th colspan="2">Materials</th>
                              <th colspan="2">Specification</th>
                              <th>HSN Code</th>
                              <th>Qty</th>
                              <th>Rate</th>
                              <th>GST Rate</th>
                              <th>Amount</th>
                              <th>GST Amount</th>
                              <th>Total Amount</th>
                           </tr>
                           <?php 
                              $qid = $_GET['id'];
                              
                              $sql_fetchm = mysqli_query($con,"SELECT y.*,z.`material_name` FROM `prj_cs_quotation_original` x, `prj_cs_quotation_material_original` y, `prj_material` z WHERE x.`id`= $qid AND x.`unique_id` = y.`unique_id` AND y.`matid` = z.`id` AND y.`status`='1'");
                              
                                $j = 1;
                              
                              while($show = mysqli_fetch_object($sql_fetchm)){
                              
                              ?>
                           <tr>
                              <td><?php echo $j; ?></td>
                              <td colspan="2" style="width: 300px;"><?php echo $show->material_name; ?></td>
                              <td colspan="2"><?php echo $show->specs; ?></td>
                              <td><?php echo $show->hsn_code; ?></td>
                              <td><?php echo $show->qty." Nos"; ?></td>
                              <td><?php echo "Rs. ".$show->rate; ?></td>
                              <td><?php echo $show->gst_rate." %"; ?></td>
                              <td><?php echo "Rs. ".$show->amount; ?></td>
                              <td><?php echo "Rs. ".$show->gst_amount; ?></td>
                              <td><?php echo "Rs. ".$show->total_amount; ?></td>
                           </tr>
                           <?php $j++; } ?>
                           <tr>
                              <th>Transport</th>
                              <td><?php echo $fetchs->transport; ?></td>
                              <td colspan="5"></td>
                              <td><?php echo "Rs. ".$fetchs->transport_rate; ?></td>
                              <td><?php echo $fetchs->transport_gst_rate." %"; ?></td>
                              <td><?php echo "Rs. ".$fetchs->transport_amount; ?></td>
                              <td><?php echo "Rs. ".$fetchs->transport_gst_amount; ?></td>
                              <td><?php echo "Rs. ".$fetchs->transport_total; ?></td>
                           </tr>
                           <tr>
                              <th>Inspection</th>
                              <td><?php echo $fetchs->inspection; ?></td>
                              <td colspan="5"></td>
                              <td><?php echo "Rs. ".$fetchs->inspection_rate; ?></td>
                              <td><?php echo $fetchs->inspection_gst_rate." %"; ?></td>
                              <td><?php echo "Rs. ".$fetchs->inspection_amount; ?></td>
                              <td><?php echo "Rs. ".$fetchs->inspection_gst_amount; ?></td>
                              <td><?php echo "Rs. ".$fetchs->inspection_total; ?></td>
                           </tr>
                           <tr>
                              <th colspan="9">Total</th>
                              <td style="width: 95px;"><?php echo "Rs. ".$fetchs->total_sum_amount; ?></td>
                              <td><?php echo "Rs. ".$fetchs->total_sum_gst; ?></td>
                              <td><?php echo "Rs. ".$fetchs->total_sum_all; ?></td>
                           </tr>
                           <tr>
                              <td colspan="12">
                              </td>
                           </tr>
                           <tr>
                              <th>Warranty</th>
                              <td><?php echo $fetchs->warranty; ?></td>
                              <td colspan="10"><?php echo $fetchs->warranty_days." Years"; ?></td>
                           </tr>
                           <tr>
                              <th colspan="12">Pay Terms</th>
                           </tr>
                           <?php
                              $qid = $_GET['id'];
                              
                              $sql_fetchpay = mysqli_query($con,"SELECT z.`pay_terms` FROM `prj_cs_quotation_original` x, `prj_cs_quotation_payterm_original` z WHERE x.`id`= $qid AND x.`unique_id` = z.`unique_id` AND z.`status`='1'");
                              
                              $k = 1;
                              
                              while($showpay = mysqli_fetch_object($sql_fetchpay)){ 
                              
                              ?>
                           <td><?php echo $showpay->pay_terms; ?></td>
                           <?php $k++; } ?>
                           <tr>
                              <th colspan="2">Other Terms</th>
                              <td colspan="10"><?php echo $fetchs->other_terms; ?></td>
                           </tr>
                           <tr>
                              <th colspan="2">Delivery Schedule</th>
                              <td colspan="10"><?php echo $fetchs->delivery_schedule; ?></td>
                           </tr>
                        </table>
                     </div> 
                  </div>
               </div>
            </section>
         </div>
         <!-- //Body Ends Here -->      

      <!-- /#page-wrapper -->
      <?php require_once "../../new_footer.php"; ?>
      <script> 
          $(function () {
             $('[data-toggle="tooltip"]').tooltip()
          });
      </script>