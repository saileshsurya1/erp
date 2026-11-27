<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Supplier Show: Suryam Group</title>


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
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
   <!-- jQuery -->
   <script src="../js/jquery.min.js"></script>
   <!-- Bootstrap Core JavaScript -->
   <script src="../js/bootstrap.min.js"></script>
   <link rel="shortcut icon" href="images/favicon.png" />
   <!--Clock-->
   <script src="../js/clock.js" type="text/javascript"></script>
   <!--//Clock-->

   <style>
      #disp th {
         text-align: center;
      }
   </style>
</head>

<body>
   <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../header.php'); // include Header Portion 
         ?>
         <?php require_once('../menu.php'); // include Menu Portion 
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">

            <?php
            $joid = $_GET['id'];
            // $stat=$_GET['stat'];
            $previous = $_POST['prv'];

            include_once('../finance/pfr/dbFuncation.php');
            $db = new dbFuncation($con);

            $result = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id`='$joid'");
            while ($fet = mysqli_fetch_object($result)) {
               $mymrn = $fet->mrnid;
               $idp = $fet->id;
               $org_id = $fet->org_id;
               $invno = $fet->challan_no;
               $po_no = $fet->po_no;
               $userdt = $fet->created_on;
               $suplr_id = $fet->suplr_id;
               $challan_dt = $fet->challan_dt;
               $dispatch_dt = $fet->dispatch_dt;
               $is_tcs = $fet->is_tcs;
               $subtypes = $fet->subtypes;
               $tcstot = $fet->tcstot;
               $tcsprcnt = $fet->tcsprcnt;
               $created = $fet->created_by;
               $old_crname = $db->getFullName('mstr_emp', "id=$created");

               $status = $fet->status;
               $descp_commer = $fet->descp_for_commercial;
               $descp_finance = $fet->descp_for_finance;
               $modify_dt_commer = $fet->descp_commer_dt;
               $modify_dt_financ = $fet->descp_finance_dt;
               $modify_by_finance = $fet->modify_by_finance;
               // echo "<script>alert('$modify_by_finance')</script>";
               $old_crname2 = $db->getFullName('mstr_emp', "id=$modify_by_finance");
               $voucher_doc = $fet->voucher_doc;

               $supplier_name = "";
               $results = mysqli_query($con, "SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'");
               while ($fets = mysqli_fetch_object($results)) {
                  $supplier_name = $fets->supplier_name;
               }

               $orgs = "";
               $ors = mysqli_query($con, "SELECT * FROM prj_organisation WHERE id = '$org_id' AND status='1'");
               while ($fr = mysqli_fetch_object($ors)) {
                  $orgs = $fr->organisation;
               }

               //$vendornm = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);

            }

            ?>
            <div class="row mt-1">
               <div class="col-lg-11">
                  <h5 class="float-left">
                     <div class="form-group">
                        <font size="4"><b><?php echo $orgs; ?></b></font>
                     </div>
                  </h5>
               </div>
               <div class="col-lg-1">
                  <div class="float-right">
                     <!--<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>-->
                     <button id="backButton" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                  </div>
               </div>
            </div>

            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="panel-body p-2">
                     <div class="col-lg-12">
                        <div class="form-group" style="text-align:center;margin-bottom:30px;">
                           <font size="4"><b><?php echo $supplier_name; ?></b></font>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="invtype">Invoice Type: </label>
                           <?php echo "Supplier"; ?>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="invno">Invoice No. : </label>
                           <?php echo $invno; ?>
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="invno">PO No. : </label>
                           <?php echo $po_no; ?>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="cdt">Invoice Date: </label>
                           <?php echo date('d-m-Y', strtotime($challan_dt)); ?>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="cdt">Initial Date: </label>
                           <?php echo date('d-m-Y', strtotime($dispatch_dt)); ?>
                        </div>
                     </div>
                     <?php if ($status == 2) { ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="joborder">Commercial Date: </label>
                              <?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?>
                           </div>
                        </div>
                     <?php } else if ($status == 3) { ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="joborder">Commercial Date: </label>
                              <?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="joborder">Finance Date: </label>
                              <?php echo date('d-m-Y', strtotime($modify_dt_financ)); ?>
                           </div>
                        </div>
                     <?php } ?>
                  </div>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel-heading bg-dark">
                     <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Voucher Details:</h5>
                  </div>
                  <div class="panel-body p-1">
                     <div class="table-responsive ">
                        <table class="table table-bordered table-hover">
                           <thead>
                              <tr id="disp">
                                 <th>Sl</th>
                                 <th>Type</th>
                                 <th>Description</th>
                                 <th>HSN</th>
                                 <th>UOM</th>
                                 <th>QTY Billed</th>
                                 <th>QTY Actual</th>
                                 <th>Rate</th>
                                 <th>Amount</th>
                                 <th>IGST (%)</th>
                                 <th>CGST (%)</th>
                                 <th>SGST (%)</th>
                                 <th>GST Amount</th>
                                 <th>Total</th>
                              </tr>
                           </thead>
                           <?php
                           $i = 1;
                           $gsttot = 0;
                           $totam = 0;
                           $totacttotal = 0;
                           $totactgst = 0;
                           $totls = 0;
                           $igst = 0;
                           $cgst = 0;
                           $sgst = 0;
                           $qbilled_val = 0;
                           $qbilled_vals = 0;
                           $qactual_val = 0;
                           $qactual_vals = 0;
                           $qbilled_gst = 0;
                           $qbilled_gsts = 0;
                           $qactual_gsts = 0;
                           $gstotls = 0;
                           $otherdeduction = 0;

                           $sql = mysqli_query($con, "select * from fin_inv_proc_meterial where status='1' and inv_supplier_id='$idp' and qty_billed > '0'") or die(mysqli_error($con));
                           while ($row = mysqli_fetch_object($sql)) {
                              $rcid = $row->id;
                              $descp = $row->descp;
                              $type  = $row->type;
                              $hsn = $row->hsn;
                              $uom = $row->uom;
                              $qty_billed = $row->qty_billed;
                              $qty_actual = $row->qty_actual;
                              $rate = $row->rate;
                              $total = $row->total;
                              $acttotal = $qty_actual * $rate;
                              $totacttotal += $acttotal;
                              $igst = $row->igst;
                              $cgst = $row->cgst;
                              $sgst = $row->sgst;
                              $igstamnt = $row->igstamnt;
                              $cgstamnt = $row->cgstamnt;
                              $sgstamnt = $row->sgstamnt;
                              //$gstamnt = $row->gstamnt;   
                              $gstamntw = $row->gstamnt;
                              $totl = $row->totl;

                              if ($igst > 0) {
                                 $totgst = $acttotal * $igst / 100;
                              } else if ($cgst > 0 && $sgst > 0) {
                                 $totgst = $acttotal * ($cgst + $sgst) / 100;
                              } else $totgst = 0;

                              $totactgst += $totgst;

                              if (is_numeric($descp)) {

                                 $sqlq = mysqli_query($con, "select * from fin_grouping_subtype where status='1' and id='$descp'") or die(mysqli_error($con));
                                 while ($rowq = mysqli_fetch_object($sqlq)) {
                                    $descp = $rowq->subtypenm;
                                 }
                              }

                              $gstamnt = $igstamnt + $cgstamnt + $sgstamnt;
                              $gst_rate = $igst + $cgst + $sgst;
                              if ($type == 0) {
                                 if ($igst != 0 || $cgst != 0 || $sgst != 0) {
                                    $totam -= $total;
                                    $totls -= $totl;
                                    $gstotls -= $gstamntw;
                                 } else {
                                    $otherdeduction += $total;
                                 }
                              } else if ($type == 1) {
                                 $gstotls += $gstamntw;
                                 $totam += $total;
                                 $totls += $totl;
                              } else {
                                 $gstotls += $gstamntw;
                                 $totam += $total;
                                 $totls += $totl;
                              }



                           ?>
                              <tbody>
                                 <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php if ($type == 1) {
                                             echo 'CR';
                                          } else if ($type == 0) {
                                             echo 'DR';
                                          }; ?></td>
                                    <td><?php echo $descp; ?></td>
                                    <td><?php echo $hsn; ?></td>
                                    <td><?php echo $uom; ?></td>
                                    <td><?php echo $qty_billed; ?></td>
                                    <td><?php echo $qty_actual; ?></td>
                                    <td><?php echo $rate; ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td><?php echo $igst; ?></td>
                                    <td><?php echo $cgst; ?></td>
                                    <td><?php echo $sgst; ?></td>
                                    <td><?php echo $gstamnt; ?></td>
                                    <td><?php echo $totl; ?></td>
                                 </tr>
                              </tbody>
                           <?php
                              $i++;
                           }

                           $netactualtotl = $totacttotal + $totactgst;

                           $totls -= $otherdeduction;
                           ?>
                           <tr>
                              <td style="text-align:right;" colspan="8"><b>Total Amount :- </b></td>
                              <td style="text-align:left;" colspan="1"><?php echo number_format($totam, 2); ?></td>
                              <td style="text-align:right;" colspan="3"><b>Grand Total & GST Total :- </b></td>
                              <td style="text-align:left;" colspan="1"><?php echo number_format($gstotls, 2); ?></td>
                              <td style="text-align:left;" colspan=""><?php echo number_format($totls, 2); ?></td>
                           </tr>
                        </table>
                     </div>
                  </div>

                  <div class="clearfix"></div>
                  <table class="table table-bordered" border="1">
                     <tr>
                        <td>
                           <div class="row">
                              <div class="form-group">
                                 <div class="col-sm-6">
                                    <div class="input-group">
                                       <b>Is TCS Applicable : </b>
                                       <b><?php if ($is_tcs == '1') {
                                             echo 'Yes';
                                          } else {
                                             echo 'No';
                                          } ?></b>
                                    </div>
                                 </div>
                                 <div class="col-sm-6">
                                    <div class="input-group">
                                       <?php
                                       $filpath = "../purchase/panel/mrn_acceptance_attachment/";
                                       if ($voucher_doc != '' && file_exists($filpath . $voucher_doc)) {
                                       ?>
                                          <input type="hidden" name="voucher_doc" value="<?= $voucher_doc ?>">
                                          <strong>Attachment : </strong> <a href="<?= $filpath . $voucher_doc ?>" target="_blank" style="font-weight: 600;text-decoration: none;color: brown;"> Voucher</a>
                                       <?php
                                       } else { ?>
                                          <strong>Attachment : </strong> Not-Available
                                       <?php } ?>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </td>
                     </tr>
                  </table>

                  <?php
                  if ($is_tcs == '1') {
                  ?>
                     <table id="tcstable" class="table table-bordered" border="1" style="pointer-events:none;">
                        <tr class="text-center">
                           <td>
                              <b>
                                 <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and id='$subtypes'");
                                 while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                    echo $fthbms->subtypenm;
                                 }
                                 ?>
                              </b>
                           </td>
                           <td>
                              <b>TCS Percentage : <?= $tcsprcnt ?> </b>
                           </td>
                           <td>
                              <b>TCS Value : <?php echo $tcstot; ?> </b>
                           </td>
                        </tr>
                     </table>
                  <?php
                  }

                  ?>
                  <?php
                  $billed_val = 0;
                  $billed_gst = 0;
                  $billed_tcs = 0;
                  $billed_tot = 0;
                  $actl_val = 0;
                  $actl_gst = 0;
                  $actl_tcs = 0;
                  $actl_tot = 0;
                  $diff_val = 0;
                  $diff_gst = 0;
                  $diff_tcs = 0;
                  $diff_tot = 0;
                  $sqz = mysqli_query($con, "select * from fin_inv_proc_supplier_tcs where status='1' and sup_id='$idp'") or die(mysqli_error($con));
                  while ($rz = mysqli_fetch_object($sqz)) {


                     $billed_val = $rz->billed_val;
                     $billed_gst = $rz->billed_gst;
                     $billed_tcs = $rz->billed_tcs;
                     $billed_tot = $rz->billed_tot;
                     $actl_val = $rz->actl_val;
                     $actl_gst = $rz->actl_gst;
                     $actl_tcs = $rz->actl_tcs;
                     $actl_tot = $rz->actl_tot;
                     $diff_val = $rz->diff_val;
                     $diff_gst = $rz->diff_gst;
                     $diff_tcs = $rz->diff_tcs;
                     $diff_tot = $rz->diff_tot;
                  }

                  ?>
                  </table>

               </div>

               <div class="col-lg-12 col-md-12 col-sm-12">
                  <table class="table table-bordered " border="1">
                     <tr style="background-color:#A5918C;" class="text-center">
                        <th></th>
                        <th>Value</th>
                        <th>GST</th>
                        <?php
                        if ($is_tcs == '1') {
                        ?>
                           <th>TCS</th>
                        <?php
                        }
                        ?>
                        <th>Total</th>
                     </tr>
                     <!-- updated -->
                     <tr class="text-center">
                        <td><b>Billed</b></td>
                        <td><?php echo number_format($billed_val, 2); ?></td>
                        <td><?php echo number_format($billed_gst, 2); ?></td>
                        <?php if ($is_tcs == '1') {
                           // $totls+=$billed_tcs;
                        ?>
                           <td><?php echo number_format($billed_tcs, 2); ?></td>
                        <?php } ?>
                        <td><?php echo number_format($billed_tot, 2); ?></td>
                     </tr>
                     <tr class="text-center">
                        <td><b>Actual</b></td>
                        <td><?php echo number_format($actl_val, 2); ?></td>
                        <td><?php echo number_format($actl_gst, 2); ?></td>
                        <?php if ($is_tcs == '1') {
                           // $netactualtotl+=$actl_tcs;
                        ?>
                           <td><?php echo number_format($actl_tcs, 2); ?></td>
                        <?php } ?>
                        <td><?php echo number_format($actl_tot, 2); ?></td>
                     </tr>
                     <?php
                     // $diff_val=abs($totam-$totacttotal);
                     // $diff_val=abs($gstotls-$totactgst);
                     // $diff_val=abs($billed_tcs-$actl_tcs);
                     // $diff_val=abs($totls-$netactualtotl);
                     ?>
                     <tr class="text-center">
                        <td><b>Difference</b></td>
                        <td><?php echo number_format($diff_val, 2); ?></td>
                        <td><?php echo number_format($diff_gst, 2); ?></td>
                        <?php if ($is_tcs == '1') { ?>
                           <td><?php echo number_format($diff_tcs, 2); ?></td>
                        <?php } ?>
                        <td><?php echo number_format($diff_tot, 2); ?></td>
                     </tr>
                     <!-- updated -->
                     <!-- old -->
                     <!-- <tr>
                           <td style="text-align:center;"><b>Billed</b></td>
                           <td style="text-align:center;"><?php echo number_format($billed_val, 2); ?></td>
                           <td style="text-align:center;"><?php echo number_format($billed_gst, 2); ?></td>
                           <?php if ($is_tcs == '1') { ?>
                           	<td style="text-align:center;"><?php echo number_format($billed_tcs, 2); ?></td>
                           <?php } ?>				
                           <td style="text-align:center;"><?php echo number_format($billed_tot, 2); ?></td>			
                           </tr>
                           
                           <tr>
                           <td style="text-align:center;"><b>Actual</b></td>
                           <td style="text-align:center;"><?php echo number_format($actl_val, 2); ?></td>
                           <td style="text-align:center;"><?php echo number_format($actl_gst, 2); ?></td>
                           <?php if ($is_tcs == '1') { ?>
                           	<td style="text-align:center;"><?php echo number_format($actl_tcs, 2); ?></td>
                           <?php } ?>
                           <td style="text-align:center;"><?php echo number_format($actl_tot, 2); ?></td>
                           </tr>	
                           
                           <tr>
                           <td style="text-align:center;"><b>Difference</b></td>
                           <td style="text-align:center;"><?php echo number_format($diff_val, 2); ?></td>
                           <td style="text-align:center;"><?php echo number_format($diff_gst, 2); ?></td>
                           <?php if ($is_tcs == '1') { ?>
                           	<td style="text-align:center;"><?php echo number_format($diff_tcs, 2); ?></td>
                           <?php } ?>				
                           <td style="text-align:center;"><?php echo number_format($diff_tot, 2); ?></td>
                           </tr> -->
                     <!-- old -->
                  </table>
               </div>



               <!-- //------------Sreedhar New Code for the approval msg history--------------- -->
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel-heading bg-dark">
                     <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval History:</h5>
                  </div>
                  <div class="panel-body p-1">
                     <div class="table-responsive" style="height:200px">
                        <table class="table table-striped table-bordered table-hover">
                           <thead>
                              <tr class="bg-success">
                                 <th style="width: 73px;">Sl.NO</th>
                                 <th>Status</th>
                                 <th>By</th>
                                 <th>Date</th>
                                 <th>Remark</th>
                                 <th>Message</th>
                              </tr>
                           </thead>
                           <?php  //------------Sreedhar New Code for the approval msg history---------------
                           $sl = 1;
                           if ($descp_commer != '') {
                           ?>
                              <tbody>
                                 <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td>Request Raised</td>
                                    <td><?php echo $old_crname; ?></td>
                                    <td><?php echo $modify_dt_commer; ?></td>
                                    <td>-----</td>
                                    <td><?php echo $descp_commer; ?></td>
                                 </tr>
                              <?php }
                           if ($descp_finance != '') {
                              ?>
                              <tbody>
                                 <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td>Approved</td>
                                    <td><?php echo $old_crname2; ?></td>
                                    <td><?php echo $modify_dt_financ; ?></td>
                                    <td>-----</td>
                                    <td><?php echo $descp_finance; ?></td>
                                 </tr>
                              <?php }
                           $getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM fin_inv_proc_supplier_history b LEFT JOIN mstr_emp a ON a.id=b.created_by WHERE b.fin_inv_sup_id='$joid' AND b.mrn_id = '$mymrn' ORDER BY b.id ASC");
                           $sl = 0;
                           while ($row4 = mysqli_fetch_assoc($getbmsqr)) {
                              $message = $row4['message'];
                              $created_at = $row4['created_at'];
                              $created_by =  $row4['created_by'];
                              $remarks = $row4['remarks'];
                              $act_status = $row4['act_status'];
                              if ($act_status == 1) {
                                 $messg = "Finally Approved";
                                 $color = "Green";
                              } else if ($act_status == 0) {
                                 $messg =  "Raised";
                                 $color = "#ffb019";
                              } else if ($act_status == 3) {
                                 $messg = "Recheked";
                                 $color = "darkred";
                              } else if ($act_status == 4) {
                                 $messg = "Hold";
                                 $color = "#fb506e";
                              } else {
                                 $messg = "passed";
                                 $color = "darkblue";
                              }
                              $sl++;
                              ?>
                              <tbody>
                                 <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td style="color:<?= $color ?>"><b><i><?php echo $messg; ?></i></b></td>
                                    <td><?php echo $created_by = $db->getFullName('mstr_emp', "id=$created_by"); ?></td>
                                    <td><?php echo $created_at; ?></td>
                                    <td><?php echo $remarks; ?></td>
                                    <td><?php echo $message; ?></td>
                                 </tr>
                              <?php } ?>
                              </tbody>
                        </table>
                     </div>
                  </div>

               </div> <!--------------------------- End of Sreedhar code for the approval msg history ----------->





               <!-- //Body Ends Here -->
            </div>
         </section>
      </div><!-- /#page-wrapper -->

      <?php require_once('../footer.php'); ?>
   </div>
   <!-- /#wrapper -->

   <!-- Metis Menu Plugin JavaScript -->
   <script src="../js/metisMenu.min.js"></script>
   <!-- Custom Theme JavaScript -->
   <script src="../js/startmin.js"></script>
</body>

<script>
   $(document).ready(function() {
      $('#backButton').on('click', navigateBack);
     
      document.addEventListener('contextmenu', function(e) {
         // alert('Right Cliks Not Allowed')
         e.preventDefault();
      });
   });

   function navigateBack(event) {
      event.preventDefault();
      var previousPageURLs = sessionStorage.getItem('previousPageURLsSupinv');
      if (previousPageURLs) {
         window.location.href = previousPageURLs;
      } else {
         <?php
         $redirectUrl = '';
         if ($previous == 'lst1') {
            $redirectUrl = 'supplier_entrylist.php';
         } else if ($previous == 'lst01') {
            $redirectUrl = 'supplierAll/supplier_entrylist.php';
         } else if ($previous == 'lst2') {
            $redirectUrl = 'mngsplrinvproc.php?tab_type=pending';
         } else if ($previous == 'lst02') {
            $redirectUrl = 'supplierAll/mngsplrinvproc.php';
         } else if ($previous == 'lst3') { // not implemented in pending approval
            $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
         } else {
            $redirectUrl = SITE_URL . "/basic/index.php";
         }
         echo "window.location.href = '" . addslashes($redirectUrl) . "';";
         ?>
      }
   }
</script>

</html>