<?php 
  require_once('../../config.php');
  require_once ('../../new_header.php');
  include('../../approvalmatrixfunction.php'); 
  include('payfunction.php');
?>
<title>Pending for Payment</title>
<script src="<?php echo SITE_URL; ?>/basic/finance/payment/js/online_payment.js" type="text/javascript"></script>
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
                      <?php
                        $condition = "payreq_status = '1' AND payment_status = '0'";
                        $condition1 = "is_approve_show = '1' AND payment_status = '0'";
                      ?>
                      <li><a class="fancy-button px-2 py-2" data-attr="FINANCE"><span>FINANCE <span class="badge"><?php echo getalltablecount($con,'fin_all_pay_request',$condition);?></span></span></a></li>
                      <li><a class="fancy-button px-2 py-2" data-attr="EXPENSE"><span>EXPENSE</span><span class="badge"><?php echo getexpensetablecount($con,'exp_payment_request',$condition1);?></span></a></li>
                      <!-- <li><a class="fancy-button px-2 py-2" data-attr="HR"><span>HR</span><span class="badge">8</span></a></li> -->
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
                                <?php
                                  $condition = "payreq_status = '1' AND payment_status = '0'";
                                ?>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="ten-vertical">
                                      <ul class="nav nav-pills">
                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-supplier" role="tab"><span>Supplier <span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'Supplier');?></span></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-vender" role="tab"><span>Vendor <span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'Vendor');?></span></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-transport" role="tab"><span>Transporter <span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'Transporter');?></span></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-collection" role="tab"><span>Collection </span><span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'Collection');?></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-gst" role="tab"><span>Gst </span><span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'GST');?></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-withdraw" role="tab"><span>Cash Withdraw </span><span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'Withdraw');?></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-rent" role="tab"><span>Rent </span><span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'Rent');?></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-others" role="tab"><span>Others </span><span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'Others');?></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-others" role="tab"><span>Operator </span><span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'optrpy');?></span></a></li>
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-others" role="tab"><span>Charity </span><span class="badge"><?php echo gettablecount($con,'fin_all_pay_request',$condition,'charity');?></span></a></li>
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
                                                   $result = mysqli_query($con,"SELECT x.`payreqfor`,x.`created_on`,x.`id` as reqid, y.`fullname`,z.`id` as recordid,z.`organisation_id`,z.`payreq_by_id`,z.`is_multiple_prnum`,z.`payreq_dt`,z.`pr_num`,z.`party_name`,z.`order_num`,z.`sub_prj`,z.`bms`,z.`payreq_amt`,z.`payreq_status`,z.`payment_status`,k.`payreq_id`,k.`po_num`,k.`beneficiary_details`,k.`splrnm`,k.`prjctnm` FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z,`fin_payment_request_supplier` k WHERE x.`reqbyid`=y.`id` AND x.`id` = k.`payreq_id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'Supplier' AND z.`payment_status` != '1' ORDER BY x.`id` DESC");
                                                  $i = 1;
                                                  $counts = mysqli_num_rows($result);
                                                  if($counts > 0){
                                                    while($fetch=mysqli_fetch_object($result))
                                                    {
                                                      $stat = $fetch->payreq_status;
                                                      if($fetch->organisation_id == '0'){
                                                            $po_num = $fetch->po_num;
                                                            $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
                                                       }else{
                                                            $organisation_id = $fetch->organisation_id;
                                                       }
                                                       $organisation_name = getDtls($con,'organisation','prj_organisation','id',$organisation_id);//get organisation name
                                                     $cre_to = getDtls($con,'supplier_name','prj_supplier','id',$fetch->splrnm);//get Supplier name
                                                     $prjname = getDtls($con,'pname','prj_project','id',$fetch->prjctnm);//get project name
                                                     $date = $fetch->payreq_dt;
                                                     $format = getdateformat($con);
                                                      $payreq_dt = date($format, strtotime($date))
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
                                                        <td class="invoicenum"><?php echo $payreq_dt; ?></td>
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
                                                            <a class="btn btn-primary" data-toggle="modal" data-target="#payment_request_details"  onclick="paymentDetailsfunction('<?php echo $fetch->recordid; ?>','finance')"  style="cursor:pointer; font-size:12px">Pay Now</a>
                                                        </td>
                                                      </tr>
                                                      <?php 
                                                    $i++; 
                                                    }
                                                  }else{?>
                                                    <tr><td colspan="10"><span style="font-size:14px;font-weight: bold;text-align: center;">No Record Found</span></td></tr>
                                                  <?php }
                                                  ?>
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
                                                    <th class="text-center platform sorting">Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <?php
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname,z.`id` as recordid, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'Vendor'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                  $i = 1;
                                                  $counts = mysqli_num_rows($result);
                                                  if($counts > 0){
                                                    while($fetch=mysqli_fetch_object($result))
                                                    {
                                                      if($fetch->organisation_id == '0'){
                                                            $organisation_id = getDtls($con,'orgn','prj_joborder_req','jon',$fetch->order_num);
                                                       }else{
                                                            $organisation_id = $fetch->organisation_id;
                                                       }
                                                     $organisation_name = getDtls($con,'organisation','prj_organisation','id',$organisation_id);//get organisation name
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
                                                    <td style="vertical-align: middle;">
                                                      <a class="btn btn-primary" data-toggle="modal" data-target="#payment_request_details"  onclick="paymentDetailsfunction('<?php echo $fetch->recordid;?>','finance')"  style="cursor:pointer; font-size:12px">Pay Now</a>
                                                    </td>
                                                    </tr>
                                                    <?php 
                                                  $i++; 
                                                  }  }else{?>
                                                    <tr><td colspan="10" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                                  <?php }
                                                  ?>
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
                                                   $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname,z.`id` as recordid, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '3' AND z.`request_for` = 'Transporter'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                  
                                                  $i = 1;
                                                  $counts = mysqli_num_rows($result);
                                                  if($counts > 0){
                                                  while($fetch=mysqli_fetch_object($result))
                                                  {
                                                    if($fetch->organisation_id == '0'){
                                                            $po_num = $fetch->po_num;
                                                            $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
                                                       }else{
                                                            $organisation_id = $fetch->organisation_id;
                                                       }
                                                       $organisation_name = getDtls($con,'organisation','prj_organisation','id',$organisation_id);//get organisation name
                                                   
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
                                                    <a class="btn btn-primary" data-toggle="modal" data-target="#payment_request_details"  onclick="paymentDetailsfunction('<?php echo $fetch->recordid; ?>','finance')"  style="cursor:pointer; font-size:12px">Pay Now</a>
                                                  </td>
                                                    </tr>
                                                    <?php 
                                                  $i++; 
                                                  } }else{?>
                                                    <tr><td colspan="10" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                                  <?php }
                                                  ?>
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
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname,z.`id` as recordid,z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '3' AND z.`request_for` = 'Collection'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                $counts = mysqli_num_rows($result);
                                                  if($counts > 0){
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                  $organisation_id = $fetch->organisation_id;
                                                 $organisation_name = getDtls($con,'organisation','prj_organisation','id',$organisation_id);//get organisation name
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
                                                   <a class="btn btn-primary" data-toggle="modal" data-target="#payment_request_details"  onclick="paymentDetailsfunction('<?php echo $fetch->reqid; ?>','finance')"  style="cursor:pointer; font-size:12px">Pay Now</a>
                                                </td>
                                                  </tr>
                                                  <?php 
                                                $i++; 
                                                } }else{?>
                                                    <tr><td colspan="10" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                                  <?php }
                                                  ?>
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
                                                    <th class="text-center platform sorting">Operations</th>
                                                  </tr>
                                               </thead>
                                               <tbody>
                                                  <?php
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname,z.`id` as recordid, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'GST'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                $counts = mysqli_num_rows($result);
                                                  if($counts > 0){
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                  
                                                 $organisation_id = getDtls($con,'orgnstn','fin_payment_request_gst','payreq_id',$fetch->pay_request_id);
                                                 $organisation_name = getDtls($con,'organisation','prj_organisation','id',$organisation_id);//get organisation name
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
                                                <td style="vertical-align: middle;">
                                                  <a class="btn btn-primary" data-toggle="modal" data-target="#payment_request_details"  onclick="paymentDetailsfunction('<?php echo $fetch->reqid; ?>','finance')"  style="cursor:pointer; font-size:12px">Pay Now</a>
                                                </td>
                                                  </tr>
                                                  <?php 
                                                $i++; 
                                                }  }else{?>
                                                    <tr><td colspan="10" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                                  <?php }
                                                  ?>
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
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname,z.`id` as recordid, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'Withdraw'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                $counts = mysqli_num_rows($result);
                                                  if($counts > 0){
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
                                                  Pay
                                                </td>
                                                  </tr>
                                                  <?php 
                                                $i++; 
                                                }  }else{?>
                                                    <tr><td colspan="10" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                                  <?php }
                                                  ?>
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
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname,z.`id` as recordid, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'Rent'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                 $counts = mysqli_num_rows($result);
                                                  if($counts > 0){
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                  if($fetch->organisation_id == '0'){
                                                    $po_num = $fthsplr->po_num;
                                                    $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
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
                                                  Pay
                                                </td>
                                                  </tr>
                                                  <?php 
                                                $i++; 
                                                } }else{?>
                                                    <tr><td colspan="10" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                                  <?php }
                                                  ?>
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
                                                 $result = mysqli_query($con,"SELECT x.payreqfor,x.created_on,x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for` = 'Others'  AND z.`payment_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                 $counts = mysqli_num_rows($result);
                                                  if($counts > 0){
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
                                                  Pay
                                                </td>
                                                  </tr>
                                                  <?php 
                                                $i++; 
                                                } }else{?>
                                                    <tr><td colspan="10" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                                  <?php }
                                                  ?>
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
                       <div class="child-panel d-none" data-value="EXPENSE">
                           <div class="tender-sec">
                             <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                   <h5 class="m-0">EXPENSE</h5>
                                </div>
                              
                                <div class="col-lg-12 col-md-12">
                                   <div class="ten-vertical">
                                      <ul class="nav nav-pills">
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#expense-req" role="tab"><span>Expense Request</span><span class="badge"><?php echo getexpensetablecount($con,'exp_payment_request',$condition1);?></span></a></li>
                                      </ul>
                                   </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                   <div class="tab-content p-0">
                                    <div class="tab-pane fade" id="expense-req" role="tabpanel">
                                       <h5 class="bg-success p-1 text-center">Expense Approved Payment Request</h5>
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered" id="searchings">
                                             <thead>
                                                <tr>
                                                  <th class="text-center">Sl No#</th>
                                                  <th class="text-center">Request No</th>
                                                  <th class="text-center">Request By</th>
                                                  <th class="text-center">Request for</th>
                                                  <th class="text-center">Total Amount</th>
                                                  <th class="text-center">Purpose</th>
                                                  <th class="text-center">Request Date</th>
                                                  <th class="text-center">Transaction Date</th>
                                                  <th class="text-center">Payment From </th>
                                                  <th class="text-center">Payment Mode</th>
                                                  <th class="text-center">Payment Status</th>
                                                  <th class="text-center">Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                              <?php 
                                                $enteredid=$_SESSION['ERP_SESS_ID'];
                                                $result = mysqli_query($con,"SELECT x.`id` as mainid,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,  a.`fullname`,b.`pname`,x.`payment_status` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' AND x.`is_approve_show` = '3' AND x.`payment_status` != '1' order by x.`id` desc");
                                                 $total_results = mysqli_num_rows($result); 
                                                 $st=1;
                                                 if($total_results > 0){
                                                  while($fetch=mysqli_fetch_object($result))  
                                                  {
                                                    $req_by=$fetch->req_by;
                                                    $emp_id = getDtls($con,'id','mstr_emp','id',$req_by);
                                                    $emp_fullname = getDtls($con,'fullname','mstr_emp','id',$emp_id);
                                                    $datefomat = getDateFormat($con);
                                                    $dts = date($datefomat,strtotime($fetch->created_on));
                                                    $statusdetails = mysqli_query($con,"SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='".$fetch->mainid."'  and x.`request_for`= 'expense'");
                                                    $onlindeatils = mysqli_fetch_object($statusdetails);
                                                    $iblr = $onlindeatils->IBLRefNo;
                                                    $customer_id = $onlindeatils->customer_id;
                                                    $transactiondt = date($datefomat,strtotime($onlindeatils->transaction_date));
                                                    if(isset($onlindeatils->organisation_id)){
                                                      $organ_name = getDtls($con,'organisation','prj_organisation','id',$onlindeatils->organisation_id);
                                                      $paymentmode = $onlindeatils->payment_mode;
                                                    }else{
                                                      $organ_name = 'Not Available';
                                                      $paymentmode = 'Not Available';
                                                    }
                                                ?>
                                                <tr>
                                                  <td><?php echo $st; ?></td>
                                                  <td><?php echo $fetch->req_no; ?></td>
                                                  <td><?php  echo $emp_fullname; ?></td>
                                                  <td><?php echo $fetch->fullname; ?></td>
                                                  <td>&#x20B9; <?php echo $fetch->total_amount; ?></td>
                                                  <td><?php echo $fetch->purpose; ?></td>
                                                  <td><?php echo $dts; ?></td>
                                                  <td><?php echo $transactiondt;?></td>
                                                  <td><?php echo $organ_name ;?></td>
                                                  <td><?php echo $paymentmode;?></td>
                                                  <td><?php echo $onlindeatils->status_description ? $onlindeatils->status_description : 'Not Available';?></td>
                                                  <td nowrap style="vertical-align: middle;">
                                                    <?php if($fetch->payment_status == '0'){?>
                                                      <a class="btn btn-primary" data-toggle="modal" data-target="#payment_request_details"  onclick="paymentDetailsfunction('<?php echo $fetch->mainid; ?>','Expense')"  style="cursor:pointer; font-size:12px">Pay Now</a>
                                                    <?php }else{?>
                                                       <a class="btn btn-info" onclick="checkstatusfunction('<?php echo $iblr; ?>','<?php echo $customer_id; ?>')"  style="cursor:pointer; font-size:12px">Check Payment Status</a>
                                                    <?php }?>
                                                  </td>
                                                </tr>
                                              <?php $st++;} }else{?>
                                                <tr><td colspan="9" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                              <?php }?>
                                                
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                   </div>
                                </div>
                             </div>
                          </div>
                       </div>
                       <!----End EXPENSE-->
                       <!----HR-->
                       <div class="child-panel d-none" data-value="HR">
                           <div class="tender-sec">
                             <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                   <h5 class="m-0">HR</h5>
                                </div>
                              
                                <div class="col-lg-12 col-md-12">
                                   <div class="ten-vertical">
                                      <ul class="nav nav-pills">
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#salary-req" role="tab"><span>HR Request</span></a></li>
                                      </ul>
                                   </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                   <div class="tab-content p-0">
                                      <div class="tab-pane fade" id="salary-req" role="tabpanel">
                                       <h5 class="bg-success p-1 text-center">Salary payment</h5>
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered" id="searchings">
                                             <thead>
                                                <tr>
                                                  <th class="sn sorting">#</th>
                                                  <th class="text-center pi sorting">Organisation Name</th>
                                                  <th class="text-center pi sorting">Request Number</th>
                                                  <th class="invoicenum sorting">Request Date</th>
                                                  <th class="text-center piinvoicedate sorting">Request Amount</th>
                                                  <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                   </div>
                                </div>
                             </div>
                          </div>
                       </div>
                       <!----End HR-->
                    </div>
                 </div><!-- /.panel-body -->
              </div>
           </div>
        </div>
     </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!-- modal -->
  <div class="modal fade" id="payment_request_details" tabindex="-1" role="dialog">
     <div class="modal-dialog">
        <div class="modal-content">
           <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
              <h4 class="modal-title">Payment Details</h4>
           </div>
           <div class="modal-body payment_details_body">
            <div class="loader">
               Your request is processing.....please wait
            </div>
           </div>
        </div>
        <!-- /.modal-content -->
     </div>
     <!-- /.modal-dialog -->
  </div>
  <!-- payment modal -->
      <div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Payment Details</h4>
               </div>
               <div class="paymentmodal-body">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>

      <div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="bg-info modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title  text-center">Payment Alert</h4>
               </div>
               <div class="modal-body">
                    <p class="fw-bolder"> Please add Beneficiary details.</p>
               </div>
               <div class="modal-footer">
               </div>
            </div>
         </div>
      </div>
      <!-- confirmation modal -->
        <div class="modal fade" id="confirmationModal" role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="bg-info modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title text-center">confirmation</h4>
              </div>
              <div class="modal-body confirmationModal-body">
                <div class="loader">
                     Your request is processing.....please wait
                  </div>
              </div>
            </div>
          </div>
        </div>
      <!-- confirmation modal end -->
  <!-- Modal End -->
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
      function checkstatusfunction(iblrefno,customer_id){
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/Api/gettransactionresponse.php",
          type: "POST",
          data: {
              customer_id:customer_id,iblrefno:iblrefno,
          },
          success: function (response) {
            var data = jQuery.parseJSON(response);
            var CUSTOMERREFNO = data['CUSTOMERREFNO'];
            var IBLREFNO = data['IBLREFNO'];
            var STATUSCODE = data['STATUSCODE'];
            var STATUSDESC = data['STATUSDESC'];
            $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/Api/gettransactionresponse.php",
          type: "POST",
          data: {
              customer_id:customer_id,iblrefno:iblrefno,
          },
          success: function (response) {
            var data = jQuery.parseJSON(response);
            var CUSTOMERREFNO = data['CUSTOMERREFNO'];
            var IBLREFNO = data['IBLREFNO'];
            var STATUSCODE = data['STATUSCODE'];
            var STATUSDESC = data['STATUSDESC'];
            $.ajax({
              url: "<?php echo SITE_URL; ?>/basic/finance/payment/payment_online_update.php",
              type: "POST",
              data: {
                  CUSTOMERREFNO:CUSTOMERREFNO,IBLREFNO:IBLREFNO,STATUSCODE:STATUSCODE,STATUSDESC:STATUSDESC,parameter:'updatestatus',
              },
              success: function (response) {
                if(response == '1'){
                  alert(STATUSDESC);
                  setTimeout(function () {
                      window.location.reload(1);
                  }, 1000);
                }else{
                  alert(STATUSDESC);
                  setTimeout(function () {
                      window.location.reload(1);
                  }, 1000);
                }
              }
            });
          }
        });
          }
        });
      }
   </script>

