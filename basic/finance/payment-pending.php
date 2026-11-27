
<?php require_once('../config.php'); ?>
<?php require_once ('../new_header.php');include('../approvalmatrixfunction.php'); ?>
 <link href="<?php echo SITE_URL; ?>/basic/css/pending-actions.css" rel="stylesheet">
    <div id="page-wrapper"> 
     <section class="top-sec">
        <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="p-approvals float-left">
                    <h3 class="fw-bolder">Payment Pending</h3>
                </div>
                <div class="float-right">
                  <div class="backto-top-menu"><i class="fa fa-chevron-down"></i></div>
               </div>
           </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="pending_panel">
                 <div class="pending-heading">
                    <!-- Nav tabs -->
                    <ul class="nav nav-pills parent-panel">
                       <li><a class="fancy-button px-2 py-2" data-attr="FINANCE"><span>FINANCE <span class="badge"></span></span></a></li>
                      <!-- <li><a class="fancy-button px-2 py-2" data-attr="EXPENSE"><span>EXPENSE</span><span class="badge">8</span></a></li> -->
                    </ul>
                    <!-- Tab panes -->
                 </div>
                 <!-- /.panel-heading -->
                 <div class="panel-body p-1">
                    <div class="tab-content p-0">
                       <!----Finance-->
                       <div class="child-panel d-none" data-value="FINANCE">
                          <div class="tender-sec">
                             <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                   <h5 class="m-0">FINANCE</h5>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="ten-vertical">
                                      <ul class="nav nav-pills">
                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-supplier" role="tab"><span>Supplier <span class="badge"></span></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-vender" role="tab"><span>Vendor <span class="badge"></span></span></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-transport" role="tab"><span>Transporter <span class="badge"></span></span></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-collection" role="tab"><span>Collection </span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-gst" role="tab"><span>Gst </span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-withdraw" role="tab"><span>Cash Withdraw </span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-rent" role="tab"><span>Rent </span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-others" role="tab"><span>Others </span></a></li>
                                      </ul>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                   <div class="tab-content p-0">
                                      <div class="tab-pane fade" id="finance-supplier" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">Supplier Pending payment</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                    <th class="sn sorting">#</th>
                                                    <th class="text-center pi sorting">Organisation Name</th>
                                                    <th class="text-center pi sorting">Request Number</th>
                                                    <th class="invoicenum sorting">Request Date</th>
                                                    <th class="text-center piinvoicedate sorting">Request Amount</th>
                                                    <th class="text-center status sorting">Request By</th>
                                                    <th class="text-center platform sorting">Creditor Name</th>
                                                    <th class="text-center engineversion sorting">Project Name</th>
                                                    <th class="text-center operations sorting">Status</th>
                                                    <th>Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <?php
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'Supplier'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                  $stat = $fetch->payreq_status; 
                                                  if($fetch->organisation_id == '0'){
                                                    $organisation_name = "Not Available";
                                                  }else{
                                                    $organisationdetails = mysqli_query($con, "SELECT x FROM `prj_organisation` AND id ='".$fetch->organisation_id."'");
                                                    $organisdetails = mysqli_fetch_object($organisationdetails);
                                                    $organisation_name = $organisdetails->organisation;
                                                  }
                                                  $requestfor = $fetch->payreqfor;
                                                  if($requestfor == "Supplier"){
                                                      $url = 'finance/payapproval_supplier.php';//for menu_link
                                                      $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                     $fthsplr = mysqli_fetch_object($splrqr);
                                                     $cre_to = $fthsplr->supplier_name;
                                                     $prjname = $fthsplr->pname;
                                                  }
                                                  ?>
                                                  <tr>
                                                    <td class="sn"><?php echo $i; ?></td>
                                                    <td><?php echo $organisation_name;?></td>
                                                    <td class="pi">
                                                        <?php 
                                                            if ($fetch->is_multiple_prnum == 0) {
                                                              echo $fetch->pr_num;
                                                            }
                                                            else {
                                                              $prnums = explode('#', $fetch->pr_num);
                                                              echo $prnums[0].' - '.end($prnums);
                                                            }?>
                                                    </td>
                                                    <td class="invoicenum"><?php echo $fetch->payreqdt; ?></td>
                                                    <td class="piinvoicedate"><?php echo "&#8377; ".$fetch->payreq_amt; ?></td>
                                                    <td class="status"><?php echo $fetch->fullname; ?></td>
                                                    <td class="platform"><?php echo $cre_to; ?></td>
                                                    <td class="engineversion"><?php echo $prjname; ?></td>
                                                    <td class="operations">
                                                        <?php 
                                                            if($stat == '0'){
                                                                $status = 'Request Raised';
                                                                $color = 'color:Orange';
                                                            }elseif($stat == '2'){
                                                                $status =  getstatus($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,'stage_remark');
                                                                $color = 'color:blue';
                                                            }else{
                                                                $arrayde =  getstatusdetails($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stage_remark');
                                                                $status = $arrayde[0];
                                                                $color = $arrayde[1];
                                                            }
                                                        ?>
                                                        <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                    </td>
                                                    <td nowrap style="vertical-align: middle;">
                                                        <?php 
                                                            echo "<a href='vwpayrequest.php?id=$fetch->reqid&types=online_payments' style='text-decoration:none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                                                        ?>
                                                    </td>
                                                  </tr>
                                                  <?php 
                                                $i++; 
                                                } ?>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                      <div class="tab-pane fade" id="finance-vender" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">Vendor Payment Pending</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                    <th class="sn sorting">#</th>
                                                    <th class="text-center pi sorting">Organisation Name</th>
                                                    <th class="text-center pi sorting">Request No</th>
                                                    <th class="invoicenum sorting">Request By</th>
                                                    <th class="text-center platform sorting">Request Date</th>
                                                    <th class="text-center platform sorting">Request Amount</th>
                                                    <th class="text-center platform sorting">Amount Type</th>
                                                    <th class="text-center platform sorting">Party Name</th>
                                                    <th class="text-center platform sorting">Sub-Project</th>
                                                    <th class="text-center platform sorting">Order No</th>
                                                    <th class="text-center platform sorting">Status</th>
                                                    <th class="text-center platform sorting">Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <?php
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'Vendor'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                  if($fetch->organisation_id == '0'){
                                                    $organisation_name = "Not Available";
                                                  }else{
                                                    $organisationdetails = mysqli_query($con, "SELECT x FROM `prj_organisation` AND id ='".$fetch->organisation_id."'");
                                                    $organisdetails = mysqli_fetch_object($organisationdetails);
                                                    $organisation_name = $organisdetails->organisation;
                                                  }
                                                 
                                                  ?>
                                                  <tr>
                                                    <td class="sn"><?php echo $i; ?></td>
                                                    <td class="sn"><?php echo $organisation_name; ?></td>
                                                    <td style="vertical-align: middle;">
                                                    <?php 
                                                        if ($fetch->is_multiple_prnum == 0) {
                                                          echo $fetch->pr_num;
                                                        }
                                                        else {
                                                          $prnums = explode('#', $fetch->pr_num);
                                                          foreach ($prnums as $key => $value) {
                                                            echo "<li>".$value."</li>";
                                                          }
                                                        }
                                                        ?>
                                                </td>
                                                <td style="vertical-align: middle;">
                                                    <?php 
                                                        $rbid = $fetch->payreq_by_id;
                                                        $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
                                                        $empnm = mysqli_fetch_object($empqr);
                                                        echo $empnm->fullname;
                                                        ?>
                                                </td>
                                                <td style="vertical-align: middle;"><?php echo $fetch->payreq_dt; ?></td>
                                                <td style="vertical-align: middle;">&#x20B9; <?php echo $fetch->payreq_amt; ?></td>
                                                <td style="vertical-align: middle;"><?php echo $fetch->amt_type; ?></td>
                                                <td style="vertical-align: middle;">
                                                    <?php 
                                                        $partynm = $fetch->party_name;
                                                        if ($fetch->request_for == "Vendor") {
                                                          $getpnm = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$partynm'");
                                                          $pnm = mysqli_fetch_object($getpnm);
                                                          echo $pnm->vendor_name;
                                                        }
                                                        ?>
                                                </td>
                                                <td style="vertical-align: middle;">
                                                    <?php 
                                                        $spnmid = $fetch->sub_prj;
                                                        $getspnm = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spnmid'");
                                                        $spnm = mysqli_fetch_object($getspnm);
                                                        echo $spnm->spname;
                                                        ?>
                                                </td>
                                                <td style="vertical-align: middle;"><?php echo $fetch->order_num; ?></td>
                                                <td style="font-weight: bolder; vertical-align: middle;">
                                                    <?php
                                                      $stat = $fetch->payreq_status;
                                                      $url = 'finance/payapproval_vender.php';
                                                      $menuid = getMenuById($con,$url);//provide menu id
                                                      $stage_no = $fetch->stage_no;
                                                      $request_amount = $fetch->payreq_amt;
                                                      $array =  payliststatus($con,$menuid,$stage_no,$stat,$request_amount);
                                                      $status = $array[0];
                                                      $color = $array[1];?>
                                                   <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td style="vertical-align: middle;">
                                                   <?php 
                                                            echo "<a href='vwpayrequest.php?id=$fetch->reqid&types=online_payments' style='text-decoration:none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                                                        ?>
                                                </td>
                                                  </tr>
                                                  <?php 
                                                $i++; 
                                                } ?>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                      <div class="tab-pane fade" id="finance-transport" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">Transport Payment pending</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                     <th>#</th>
                                                     <th>Tender Number</th>
                                                     <th>Segment Type</th>
                                                     <th>Estimated Cost (INR)</th>
                                                     <th>Pre-Bid Meeting Date &amp; Time</th>
                                                     <th>Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <tr class="text-center">
                                                     <td colspan="6">No Records Found</td>
                                                  </tr>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                      <div class="tab-pane fade" id="finance-collection" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">Collection Payment pending</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                     <th>#</th>
                                                     <th>Tender Number</th>
                                                     <th>Segment Type</th>
                                                     <th>Estimated Cost (INR)</th>
                                                     <th>Pre-Bid Meeting Date &amp; Time</th>
                                                     <th>Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <tr class="text-center">
                                                     <td colspan="6">No Records Found</td>
                                                  </tr>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                      <div class="tab-pane fade" id="finance-gst" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">GST Payment Pending</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                     <th>#</th>
                                                     <th>Organisation Name </th>
                                                      <th>Request No</th>
                                                      <th>Request By</th>
                                                      <th>Request Date</th>
                                                      <th>Request Amount</th>
                                                      <th>Amount Type</th>
                                                      <th>BMS</th>
                                                      <th>Order No</th>
                                                      <th>Status</th>
                                                  <th>Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <?php
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'GST'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                  if($fetch->organisation_id == '0'){
                                                    $organisation_name = "Not Available";
                                                  }else{
                                                    $organisationdetails = mysqli_query($con, "SELECT x FROM `prj_organisation` AND id ='".$fetch->organisation_id."'");
                                                    $organisdetails = mysqli_fetch_object($organisationdetails);
                                                    $organisation_name = $organisdetails->organisation;
                                                  }
                                                 
                                                  ?>
                                                  <tr>
                                                    <td class="sn"><?php echo $i; ?></td>
                                                    <td class="sn"><?php echo $organisation_name; ?></td>
                                                    <td style="vertical-align: middle;">
                                                      <?php 
                                                        if ($row->is_multiple_prnum == 0) {
                                                          echo $row->pr_num;
                                                        }
                                                        else {
                                                          $prnums = explode('#', $row->pr_num);
                                                          foreach ($prnums as $key => $value) {
                                                            echo "<li>".$value."</li>";
                                                          }
                                                        }
                                                      ?>
                                                    </td>
                                                    <td style="vertical-align: middle;">
                                                      <?php 
                                                        $rbid = $row->payreq_by_id;
                                                        $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
                                                        $empnm = mysqli_fetch_object($empqr);
                                                        echo $empnm->fullname;
                                                      ?>
                                                    </td>
                                                <td style="vertical-align: middle;"><?php echo $fetch->payreq_dt; ?></td>
                                                <td style="vertical-align: middle;">&#x20B9; <?php echo $fetch->payreq_amt; ?></td>
                                                <td style="vertical-align: middle;"><?php echo $fetch->amt_type; ?></td>
                                                <td style="vertical-align: middle;">
                                                  <?php 
                                                    $partynm = $row->party_name ? $row->party_name : 'Not Available';
                                                  ?>
                                                </td>
                                                <td style="vertical-align: middle;">
                                                  <?php 
                                                    if ($row->is_multiple_prnum == 0) {
                                                      echo $row->sub_prj;
                                                    }
                                                    else {
                                                      $sbprjs = explode('#', $row->sub_prj);
                                                      foreach ($sbprjs as $key => $value) {
                                                        echo "<li>".$value."</li>";
                                                      }
                                                    }
                                                  ?>
                                                </td>
                                                <td style="vertical-align: middle;">
                                                  <?php 
                                                    if ($row->is_multiple_prnum == 0) {
                                                      echo $row->bms;
                                                    }
                                                    else {
                                                      $bmss = explode('#', $row->bms);
                                                      foreach ($bmss as $key => $value) {
                                                        echo "<li>".$value."</li>";
                                                      }
                                                    }
                                                  ?>
                                                </td>
                                                <td style="vertical-align: middle;"><?php echo $row->order_num; ?></td>
                                                <td style="font-weight: bolder; vertical-align: middle;">
                                                    <?php
                                                      $stat = $fetch->payreq_status;
                                                      $url = 'finance/payapproval_gst.php';
                                                      $menuid = getMenuById($con,$url);//provide menu id
                                                      $stage_no = $fetch->stage_no;
                                                      $request_amount = $fetch->payreq_amt;
                                                      $array =  payliststatus($con,$menuid,$stage_no,$stat,$request_amount);
                                                      $status = $array[0];
                                                      $color = $array[1];?>
                                                   <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td style="vertical-align: middle;">
                                                   <?php 
                                                            echo "<a href='vwpayrequest.php?id=$fetch->reqid&types=online_payments' style='text-decoration:none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                                                        ?>
                                                </td>
                                                  </tr>
                                                  <?php 
                                                $i++; 
                                                } ?>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                      <div class="tab-pane fade" id="finance-withdraw" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">Cash Withdraw</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                     <th>#</th>
                                                     <th>Tender Number</th>
                                                     <th>Segment Type</th>
                                                     <th>Estimated Cost (INR)</th>
                                                     <th>Pre-Bid Meeting Date &amp; Time</th>
                                                     <th>Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <tr class="text-center">
                                                     <td colspan="6">No Records Found</td>
                                                  </tr>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                      <div class="tab-pane fade" id="finance-rent" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">Rent Pending Payment</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                     <th>#</th>
                                                     <th>Tender Number</th>
                                                     <th>Segment Type</th>
                                                     <th>Estimated Cost (INR)</th>
                                                     <th>Pre-Bid Meeting Date &amp; Time</th>
                                                     <th>Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <tr class="text-center">
                                                     <td colspan="6">No Records Found</td>
                                                  </tr>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                      <div class="tab-pane fade" id="finance-others" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">Others Payment Pending</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                     <th>#</th>
                                                     <th>Tender Number</th>
                                                     <th>Segment Type</th>
                                                     <th>Estimated Cost (INR)</th>
                                                     <th>Pre-Bid Meeting Date &amp; Time</th>
                                                     <th>Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <tr class="text-center">
                                                     <td colspan="6">No Records Found</td>
                                                  </tr>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                   </div>
                                </div>
                             </div>
                          </div>
                       </div>
                       <!----End Finance-->
                       <!----EXPENSE-->
                       <!--
                       <div class="child-panel d-none" data-value="EXPENSE">
                           <div class="tender-sec">
                             <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                   <h5 class="m-0">EXPENSE</h5>
                                </div>
                              
                                <div class="col-lg-12 col-md-12">
                                   <div class="ten-vertical">
                                      <ul class="nav nav-pills">
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#project-pro" role="tab"><span>Expense Request</span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#project-rate" role="tab"><span>Expense Rate Request </span></a></li>
                                      </ul>
                                   </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                   <div class="tab-content p-0">
                                      <div class="tab-pane fade" id="project-pro" role="tabpanel">
                                        <div class="tender-sec">
                                            <div class="row">
                                               <div class="col-lg-12 col-md-12">
                                                  <h5 class="m-1">Procurment Request</h5>
                                                  <div class="ten-vertical">
                                                     <ul class="nav nav-pills">
                                                        <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#epc-project" role="tab"><span>EPC Requisitions</span></a></li>
                                                        <li><a href="#" class=" btn btn-outline" data-toggle="pill" data-target="#office-project" role="tab"><span>Office Requisitions</span></a></li>
                                                     </ul>
                                                  </div>
                                               </div>
                                               <div class="col-lg-12 col-md-12 col-sm-12">
                                                  <div class="tab-content p-0">
                                                     <div class="tab-pane fade px-2" id="epc-project" role="tabpanel">
                                                        <h5 class="bg-success p-1 text-center">Vendor</h5>
                                                        <div class="table-responsive">
                                                           <table class="table table-striped table-bordered" id="searchings">
                                                              <thead>
                                                                 <tr>
                                                                    <th>#</th>
                                                                    <th>Tender Number</th>
                                                                    <th>Segment Type</th>
                                                                    <th>Estimated Cost (INR)</th>
                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>
                                                                    <th>Operations</th>
                                                                 </tr>
                                                              </thead>
                                                              <tbody>
                                                                 <tr class="text-center">
                                                                    <td colspan="6">No Records Found</td>
                                                                 </tr>
                                                              </tbody>
                                                           </table>
                                                        </div>
                                                     </div>
                                                     <div class="tab-pane fade px-2" id="office-project" role="tabpanel">
                                                        <h5 class="bg-success p-1 text-center">Supplier</h5>
                                                        <div class="table-responsive">
                                                           <table class="table table-striped table-bordered" id="searchings">
                                                              <thead>
                                                                 <tr>
                                                                    <th>#</th>
                                                                    <th>Tender Number</th>
                                                                    <th>Segment Type</th>
                                                                    <th>Estimated Cost (INR)</th>
                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>
                                                                    <th>Operations</th>
                                                                 </tr>
                                                              </thead>
                                                              <tbody>
                                                                 <tr class="text-center">
                                                                    <td colspan="6">No Records Found</td>
                                                                 </tr>
                                                              </tbody>
                                                           </table>
                                                        </div>
                                                     </div>
                                                  </div>
                                               </div>
                                            </div>
                                         </div>
                                      </div>
                                      <div class="tab-pane fade" id="project-rate" role="tabpanel">
                                         <h5 class="bg-success p-1 text-center">Vendor Rate Request/ All</h5>
                                         <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="searchings">
                                               <thead>
                                                  <tr>
                                                     <th>#</th>
                                                     <th>Tender Number</th>
                                                     <th>Segment Type</th>
                                                     <th>Estimated Cost (INR)</th>
                                                     <th>Pre-Bid Meeting Date &amp; Time</th>
                                                     <th>Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <tr class="text-center">
                                                     <td colspan="6">No Records Found</td>
                                                  </tr>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                   </div>
                                </div>
                             </div>
                          </div>
                       </div>
                       -->
                       <!----End EXPENSE-->
                    </div>
                 </div><!-- /.panel-body -->
              </div>
           </div>
        </div>
     </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
 <script>
      // Top Right button hide and show (Deenabandhu -4-7-23)
      $(document).ready(function(){
        $(".backto-top-menu").click(function(){
           $(".pending-heading").slideToggle("slow");
              if ($('.backto-top-menu i').hasClass('fa-chevron-down')) {
               $('.backto-top-menu i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
              } else {
               $('.backto-top-menu i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
              }
           });

         // payment pending nav-pills button for closing another table (Deenabandhu -4-7-23)
         $('.parent-panel li a').click(function() {
            const parentThis = $(this);
            const dataAttr = parentThis.data('attr').toLowerCase();
            $('.parent-panel li').removeClass('active');
            parentThis.parent().addClass('active');
            $('.panel-body .child-panel').each(function() {
               if($(this).data('value').toLowerCase() == dataAttr) {
                  $(this).slideToggle();
                  setTimeout(() => {
                     if ($(this).css('display') == 'none') {
                        parentThis.parent().removeClass('active');
                     }
                  }, 1000)
               } else {
                  $(this).slideUp();
               }
            });
         }); 
      });
   </script>

