<?php require_once('../config.php'); ?>
<?php require_once('../auth.php'); ?>
<?php require_once ('../new_header.php'); ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
        position: relative;
        display: block;
    }
    .cursor{
        pointer-events: none;
        opacity: 0.4;
    }
</style>
<?php 
$sql = mysqli_query($con, "SELECT a.*,a.driver_altno as driverAltno,a.shipping_state as stateship,a.delivery_schedule as deliverySchedule,a.dispatch_status as dispatchStatus,a.tcs_id as tcsId,a.is_tcs as isTcs,tc.subtypenm as tcsName,a.tcs_per as tcsPer,a.tcs_amt as tcsAmt,a.transporter as trans,a.mode as mDe,a.vehicle_no as vehicleNo,a.lr_no as lrNo,a.driver_name as driverName,a.driver_contno as driverContno,a.customer as customerId,p.*,s.*,e.companynm,emp.fullname as createdBy,o.organisation as orgName,ad.addrs_1 as orgAddress1,ad.addrs_2 as orgAddress2,ad.addrs_3 as orgAddress3,ad.pin_code as orgpincode,st.sname as orgStatename,f.factory_name as factoryName,a.shipping_contperson as shippingContperson,a.shipping_country as shippingCountry,a.shipping_address as shippAddress,a.shipping_city as shippingCity,sta.sname as shipState,a.shipping_pin as shippingPin,a.shipping_phone as shippingPhone,a.shipping_fax as shippingFax,ste.sname as companyAddress,p.company_address as companyAdd
FROM crmwtp_dispatch_details as a 
LEFT JOIN crmwtp_po_details as p on a.direct_invoice_id = p.direct_invoice_id 
LEFT JOIN crmwtp_solist as s on a.direct_invoice_id = s.direct_invoice_id 
LEFT JOIN fin_customers as e on a.customer = e.id 
LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
LEFT JOIN prj_organisation AS o on p.organisation = o.id 
LEFT JOIN pur_address as ad on ad.org_id = o.id 
LEFT JOIN prj_state as st on st.id = ad.sid AND st.id = p.company_address
LEFT JOIN prj_state as sta on sta.id = a.shipping_state
LEFT JOIN prj_state as ste on ste.id = p.company_address
LEFT JOIN crmwtp_factory as f on f.id = s.factory 
LEFT JOIN fin_grouping_subtype as tc on a.tcs_id = tc.id
WHERE a.direct_invoice_id = '".$_GET['invoice_id']."'");
$res = mysqli_fetch_object($sql);
//echo"<pre>";print_r($res);exit;
/////////////////////////////////////////////////////////////////////////////

$getCustomerDetails = mysqli_query($con, "SELECT c.*,s.sname FROM fin_customers as c LEFT JOIN prj_state as s on c.bilstate = s.id WHERE c.id = '".$res->customerId."'");
$res_customer = mysqli_fetch_object($getCustomerDetails);

$companygstin = mysqli_query($con, "SELECT * FROM pur_address WHERE org_id = '".$res->organisation."' AND sid = '".$res->company_address."'");
$res_companygstin = mysqli_fetch_object($companygstin);
//echo"<pre>";print_r($res_customer);exit;
?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                  <h4 class="m-1">Manage Sales Invoice</h4>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <div class="list_icon text-right mt-1">
                     <a href="additional_invoice.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row" method="POST" action="direct_sales_function.php" enctype="multipart/form-data">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Date</label>
                                            <input class="form-control" name="date" value="<?php echo date('d-m-Y'); ?>" readonly>
                                            <input type="hidden" value="<?php echo $_GET['invoice_id']; ?>" name="additional_invoice_id">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Entered By</label>
                                            <input class="form-control" name="entered_by" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Choose Company</label>
                                            <select name="company_id" id="company_id" class="form-control">
                                                <option value="">--Select--</option>
                                                <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                                                    while ($roworg = mysqli_fetch_object($orgn)) { 
                                                ?>
                                                    <option value="<?php echo $roworg->id; ?>" <?php echo ($roworg->id == $res->organisation) ? "selected" : ""; ?>><?php echo $roworg->organisation; ?></option>
                                                <?php } ?>
                                            </select>
                                            <p class="error-msg-validation-company text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                         <label for="compny_addrss">Company Address</label>
                                         <input type="hidden" name="company_add" id="company_add" value="<?php echo $res->companyAdd; ?>">
                                         <input type="text" name="company_address" value="<?php echo $res->companyAddress; ?>" class="form-control hide-edit-company-address" readonly>
                                            <select name="company_address" id="company_address"  class="form-control hide-company-address">
                                            
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Company GST No</label>
                                            <input type="text" class="form-control" name="companygst" id="company-gston" value="<?php echo (isset($_GET['invoice_id'])) ? $res_companygstin->gst_no : ''; ?>" readonly>
                                        </div>
                                    </div> 
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Factory</label>
                                        <select class="form-control select2" name="factory" id="factory">
                                            <option>---Select---</option>
                                            <?php 
                                            $factory = mysqli_query($con,"SELECT * FROM `crmwtp_factory` WHERE `status` = '1' ");
                                            while($res_factory = mysqli_fetch_object($factory)) {
                                            ?>
                                            <option value="<?php echo $res_factory->id ?>" <?php echo ($res_factory->id == $res->factory) ? "selected" : ""; ?>><?php echo $res_factory->factory_name ?></option>
                                            <?php } ?>
                                        </select>
                                        <p class="error-msg-validation-factory text-danger"></p>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Factory Contact</label>
                                            <input class="form-control" id="factory_contact" name="factory_contact" value="<?php echo $res->factory_contact; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Factory Cell</label>
                                            <input class="form-control" id="factory_cell" name="factory_cell" value="<?php echo $res->factory_cell; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Customer Name</label>
                                        <select class="form-control select2" name="customer_id" id="customer_id">
                                            <option>---Select---</option>
                                            <?php 
                                                $sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1' and x.`group_subtype`='11'  ";
                                                $ress = mysqli_query($con, $sql);
                                                    if(mysqli_num_rows($ress) > 0) {
                                                    while($row = mysqli_fetch_object($ress)) {
                                                        ?>
                                                        <option value="<?php echo $row->id ?>" <?php echo ($row->id == $res->customerId) ? "selected" : ""; ?>><?php echo $row->companynm ?></option>; 
                                                        <?php
                                                    }
                                                } 
                                                ?>
                                        </select>
                                        <p class="error-msg-validation-customer text-danger"></p>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Contact</label>
                                            <input class="form-control" id="customer_contact" name="customer_contact" value="<?php echo $res_customer->prmcontnm; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Cell</label>
                                            <input class="form-control" id="customer_cell" name="customer_cell" value="<?php echo $res_customer->workph; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gstin_no">GSTIN  No</label>
                                            <input type="text" name="gstin_no" id="customer_gstin" value="<?php echo $res_customer->gstin; ?>" class="form-control" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Invoice No</label>
                                            <input class="form-control" name="invoice_no" id="invoice_no" value="<?php echo $res->invoice_no; ?>">
                                            <p class="error-msg-validation-invoiceno text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Invoice Date</label>
                                            <input type="date" name="invoice_date" value="<?php echo $res->invoice_date; ?>"  class="form-control dateinvoice" autocomplete="off">
                                            <p class="error-msg-validation-invoice-date text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 p-0">
                                            <div class="form-group">
                                                <label for="customer_id">DELIVERY SCHEDULE </label>
                                                    
                                            </div>
                                        </div>
                                        <div class="col-lg-9 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="delivery_schedule" value="<?php echo $res->deliverySchedule; ?>" id="delivery_schedule" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                                            <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Contact Person: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_contact_person"><?php echo $res_customer->prmcontnm; ?></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Country: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_country"><?php echo $res_customer->bilcntry; ?></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Address: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_address"><?php echo $res_customer->biladd; ?></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>City: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_city"><?php echo $res_customer->bilcity; ?></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>State: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_state"><?php echo $res_customer->sname; ?></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Zip Code: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_zip"><?php echo $res_customer->bilzip; ?></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Phone: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_phone"><?php echo $res_customer->bilphone; ?></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Fax: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_fax"><?php echo $res_customer->bilfax; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                                            <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Contact Person: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_contperson" class="form-control" id="customer_ship_person" value="<?php echo $res->shippingContperson; ?>">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Country: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_country" class="form-control" id="customer_ship_country" value="<?php echo $res->shippingCountry; ?>">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Address: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_address" class="form-control" id="customer_ship_address" value="<?php echo $res->shippAddress; ?>">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>City: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_city" class="form-control" id="customer_ship_city" value="<?php echo $res->shippingCity; ?>">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>State: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <select class="form-control selectized" name="shipping_state" id="customer_ship_state">
                                                        <option value="">--- Select ---</option>
                                                        <?php
                                                            $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                                            while($fthst = mysqli_fetch_object($splyqr)) {
                                                        ?>
                                                        <option value="<?php echo $fthst->id ?>" <?php echo ($fthst->id == $res->stateship) ? "selected" : ''; ?>><?php echo $fthst->sname ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Zip Code: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_pin" class="form-control" id="customer_ship_zip" value="<?php echo $res->shippingPin; ?>">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Phone: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_phone" class="form-control" id="customer_ship_phone" value="<?php echo $res->shippingPhone; ?>">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Fax: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_fax" class="form-control" id="customer_ship_fax" value="<?php echo $res->shippingFax; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12 mt-2">
                                        <div class="table-responsive" style="overflow: hidden;">
                                        <table class="table table-striped table-bordered table-hover order_teb" id="material-amount-change">
                                            <thead>
                                                <tr>
                                                    <th>Material</th>
                                                    <th>HSN</th>
                                                    <th>Quantity</th>
                                                    <th>UOM</th>
                                                    <th>Rate</th>
                                                    <th>IGST</th>
                                                    <th>CGST</th>
                                                    <th>SGST</th>
                                                    <th>GST Amount</th>
                                                    <th>Total Amount</th>
                                                    <th>
                                                    <button type="button" class="btn btn-primary btn-xs add_field_button">
                                                        <i class="fa fa-plus fa-fw"></i>
                                                    </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $k=1;
                                                $material = mysqli_query($con, "SELECT d.*,i.*,p.model_name,i.material_id as materialId FROM crmwtp_dispatch_details as d LEFT JOIN crmwtp_po_items as i on d.direct_invoice_id = i.direct_invoice_id LEFT JOIN crmwtp_product_details as p on i.material_id = p.id WHERE d.direct_invoice_id = '".$_GET['invoice_id']."' AND i.material_type = '1'");
                                                while($res_material=mysqli_fetch_object($material)) {

                                                    $total_amount+=$res_material->amount;

                                                    $total_igst+=$res_material->igst_amt;
                                                    $total_cgst+=$res_material->cgst_amt;
                                                    $total_sgst+=$res_material->sgst_amt;
                                                    $total_gst+=$res_material->total_gst;
                                                    $total_amt+=$res_material->total_amt;
                                                ?>
                                                <tr id="append">
                                                    <td>
                                                        <select class="form-control mat" name="material[]" id="material" style="width: 200px;" >
                                                        <option value="<?php echo $res_material->materialId; ?>"><?php echo ($res_material->material_type == 1) ? ($res_material->materialId) :($res_material->model_name); ?></option>
                                                            <option value="">--select--</option>
                                                            <?php
                                                                $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1' order by model_name ASC");
                                                                while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                    $select='';
                                                                
                                                                echo "<option value='".$fthplc->id."'".$select.">".$fthplc->model_name."</option>";
                                                                }
                                                                ?>
                                                        </select>
                                                    </td>
                                                    <td><input type="text" name="hsn[]" id="hsn"  value="<?php echo $res_material->hsn; ?>"  class="form-control" autocomplete="off" required></td>
                                                    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value="<?php echo $res_material->qty; ?>"  class="form-control" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                                    <td><input type="text" name="uom[]" id="uom"  value="<?php echo $res_material->uom; ?>"  class="form-control" autocomplete="off" required></td>
                                                    <td><input type="text" name="rate[]" id="rate"  value="<?php echo $res_material->rate; ?>" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control rate" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="minrate[]" id="minrate"    class="form-control minrateget" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    
                                                    </td>
                                                    <td>
                                                    <select class="form-control igst" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;">
                                                        <option value=""></option>
                                                        <option value="">--select--</option>
                                                            <?php
                                                                $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");
                                                                while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                            ?>
                                                                <option value="<?php echo $fthplc->intstrate; ?>" <?php if($fthplc->intstrate == $res_material->igst) {echo "selected";} ?>><?php echo $fthplc->gstslab; ?></option>
                                                            <?php } ?>
                                                    </select>
                                                    <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;">
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                            ?>
                                                            <option value="<?php echo $fthplc->intstrate; ?>" <?php if($fthplc->intstrate == $res_material->cgst) {echo "selected";} ?>><?php echo $fthplc->gstslab; ?></option>
                                                            <?php } ?>
                                                    </select>
                                                    <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;">
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and  `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                        ?>
                                                        <option value="<?php echo $fthplc->intstrate; ?>" <?php if($fthplc->intstrate == $res_material->sgst) {echo "selected";} ?>><?php echo $fthplc->gstslab; ?></option>

                                                        <?php } ?>
                                                    </select>
                                                    <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value="<?php echo $res_material->total_gst;; ?>"  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value="<?php echo $res_material->total_amt; ?>"  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                    <td><?php if(mysqli_num_rows($material) > 1) {?>
                                                        <button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                                <?php } 
                                                $trans = mysqli_query($con, "SELECT * FROM crmwtp_po_items WHERE material_type = '2' AND direct_invoice_id = '".$_GET['invoice_id']."' AND material_id = 'transport'");
                                                $fetch_transport = mysqli_fetch_object($trans);
                                                $total_trans_igst = $total_igst + $fetch_transport->igst_amt;
                                                $total_trans_cgst = $total_cgst + $fetch_transport->cgst_amt;
                                                $total_trans_sgst = $total_sgst + $fetch_transport->sgst_amt;
                                                $total_trans_gst = $total_gst + $fetch_transport->total_gst;
                                                $total_trans_amt = $total_amt + $fetch_transport->total_amt;
                                                ?>
                                                <tr class="input_fields_wrap">
                                                    <input type="hidden" id="available-trans" value="<?php echo ($fetch_transport->material_id) ? 'transport' : ''; ?>">
                                                    <input type="hidden" id="basic_total" name="basic_total" value="<?php echo $total_amount; ?>">
                                                    <td>TRANSPORTATION <input type="checkbox" name="material[]" class="checkbtntt" value="transport" <?php echo ($fetch_transport->material_id == 'transport') ? 'checked' : ''; ?>></td>
                                                    <td><input type="text" name="hsn[]" id="hsn"  value="<?php echo $fetch_transport->hsn; ?>"  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value="<?php echo $fetch_transport->qty; ?>"  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                                    <td><input type="text" name="uom[]" id="uom"  value="<?php echo $fetch_transport->uom; ?>"  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="rate[]" id="rate"  value="<?php echo $fetch_transport->rate; ?>" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="amnt[]" id="amnt"  value="<?php echo $fetch_transport->amount; ?>"  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_transport->igst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value="<?php echo $fetch_transport->igst_amt; ?>"  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_transport->cgst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value="<?php echo $fetch_transport->cgst_amt; ?>"  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();"  >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_transport->sgst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value="<?php echo $fetch_transport->sgst_amt; ?>"  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value="<?php echo $fetch_transport->total_gst; ?>"  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value="<?php echo $fetch_transport->total_amt; ?>"  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                </tr>
                                                <?php
                                                $insurance_query = mysqli_query($con, "SELECT * FROM crmwtp_po_items WHERE material_type = '2' AND direct_invoice_id = '".$_GET['invoice_id']."' AND material_id = 'insurance'");
                                                $fetch_insurance = mysqli_fetch_object($insurance_query);
                                                $total_insu_igst = $total_trans_igst + $fetch_insurance->igst_amt;
                                                $total_insu_cgst = $total_trans_cgst + $fetch_insurance->cgst_amt;
                                                $total_insu_sgst = $total_trans_sgst + $fetch_insurance->sgst_amt;
                                                $total_insu_gst = $total_trans_gst + $fetch_insurance->total_gst;
                                                $total_insu_amt = $total_trans_amt + $fetch_insurance->total_amt;
                                                ?>
                                                <tr>
                                                    <input type="hidden" id="available-insurance" value="<?php echo ($fetch_insurance->material_id) ? 'insurance' : ''; ?>">
                                                    <td>INSURANCE <input type="checkbox" name="material[]" class="checkbtntt" value="insurance" <?php echo ($fetch_insurance->material_id == 'insurance') ? 'checked' : ''; ?>></td>
                                                    <td><input type="text" name="hsn[]" id="hsn"  value="<?php echo $fetch_insurance->hsn; ?>"  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value="<?php echo $fetch_insurance->qty; ?>"  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                                    <td><input type="text" name="uom[]" id="uom"  value="<?php echo $fetch_insurance->uom; ?>"  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="rate[]" id="rate"  value="<?php echo $fetch_insurance->rate; ?>" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="amnt[]" id="amnt"  value="<?php echo $fetch_insurance->amount; ?>"  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_insurance->igst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value="<?php echo $fetch_insurance->igst_amt; ?>"  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" style="width: 80px;" readonly>
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" readonly >
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_insurance->cgst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value="<?php echo $fetch_insurance->cgst_amt; ?>"  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly >
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_insurance->sgst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value="<?php echo $fetch_insurance->sgst_amt; ?>"  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value="<?php echo $fetch_insurance->total_gst; ?>"  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""  style="width: 80px;" ></td>
                                                    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value="<?php echo $fetch_insurance->total_amt; ?>"  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                </tr>
                                                <?php
                                                $other_query = mysqli_query($con, "SELECT * FROM crmwtp_po_items WHERE material_type = '2' AND direct_invoice_id = '".$_GET['invoice_id']."' AND material_id != 'transport' AND material_id != 'insurance'");
                                                $fetch_other = mysqli_fetch_object($other_query);
                                                $total_other_igst = $total_insu_igst + $fetch_other->igst_amt;
                                                $total_other_cgst = $total_insu_cgst + $fetch_other->cgst_amt;
                                                $total_other_sgst = $total_insu_sgst + $fetch_other->sgst_amt;
                                                $total_other_gst = $total_insu_gst + $fetch_other->total_gst;
                                                $total_other_amt = $total_insu_amt + $fetch_other->total_amt;
                                                $half_gst = $total_other_gst / 2;
                                                //$total_others = 
                                                ?>
                                                <tr>
                                                    <input type="hidden" id="available-others" value="<?php echo ($fetch_other->material_id) ? 'others' : ''; ?>">
                                                    <td>OTHERS <input type="checkbox" name="material[]" class="checkbtntt" value="others" <?php echo ($fetch_other->material_id != 'transport' && $fetch_other->material_id != 'insurance' && $fetch_other->material_id != '') ? 'checked' : ''; ?>><input type="text" name="other_name" id=""  value="<?php echo $fetch_other->material_id; ?>"  class="form-control tcc" autocomplete="off" required>
                                                    </td>
                                                    <td><input type="text" name="hsn[]" id="hsn"  value="<?php echo $fetch_other->hsn; ?>"  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value="<?php echo $fetch_other->qty; ?>"  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                                    <td><input type="text" name="uom[]" id="uom"  value="<?php echo $fetch_other->uom; ?>"  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="rate[]" id="rate"  value="<?php echo $fetch_other->rate; ?>" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="amnt[]" id="amnt"  value="<?php echo $fetch_other->amount; ?>"  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_other->igst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value="<?php echo $fetch_other->igst_amt; ?>"  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and  `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_other->cgst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value="<?php echo $fetch_other->cgst_amt; ?>"  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly >
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select = ($fthplc->intstrate == $fetch_other->sgst) ? 'selected' : '';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value="<?php echo $fetch_other->sgst_amt; ?>"  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value="<?php echo $fetch_other->total_gst; ?>"  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value="<?php echo $fetch_other->total_amt; ?>"  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7" ><span style="float: right;">IGST </span>  </td>
                                                    <td></td>
                                                    <td><input type="text" name="totaligst_amnt" id="totaligst_amnt"  value="<?php echo number_format($total_trans_igst,2); ?>"  class="form-control totaligst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                    <td>
                                                    <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7" ><span style="float: right;">CGST </span>  </td>
                                                    <td></td>
                                                    <td><input type="text" name="totalcgst_amnt" id="totalcgst_amnt"  value="<?php echo number_format($half_gst,2); ?>"  class="form-control totalcgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                    <td>
                                                    <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7" ><span style="float: right;">SGST </span>  </td>
                                                    <td></td>
                                                    <td><input type="text" name="totalsgst_amnt" id="totalsgst_amnt"  value="<?php echo number_format($half_gst,2); ?>"  class="form-control totalsgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                    <td>
                                                    <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7" ><span style="float: right;">TOTAL</span>   </td>
                                                    <td></td>
                                                    <td><input type="text" name="grandgst_amnt" id="grandgst_amnt"  value="<?php echo number_format($total_other_gst,2); ?>"  class="form-control grandgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                    <td><input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value="<?php echo  number_format((float)$total_other_amt, 2, '.', ''); ?>"  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                            <table  class="table table-striped table-bordered table-hover order_teb">         
                                                <tr> 
                                                    <td>
                                                        <div class="row">
                                                            <div class="form-group">
                                                            <label for="istcs" class="col-sm-2 control-label" style="text-align:left;">Is TCS applicable:</label>
                                                                <div class="col-sm-4" style="padding-right:200px;">
                                                                    <div class="input-group">
                                                                        <select class="form-control " name="istcs" id="istcs" required onchange="getTcs()" >
                                                                            <option>---Select---</option> 
                                                                            <option value="1" <?php echo ($res->isTcs == 1) ? 'selected' : '' ?>>Yes</option>
                                                                            <option value="0" <?php echo ($res->isTcs == 0) ? 'selected' : '' ?>>No</option>
                                                                        </select>
                                                                        <div class="input-group-addon"><i class="ti-user"></i></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>    
                                            </table>
                                            <?php
                                            //if($res->isTcs == 0) {
                                            ?>
                                            <table id="tcs_list" class="table table-striped table-bordered table-hover order_teb">    
                                                <tr> 
                                                    <td width="20%">
                                                        <select name="subtypes" id="subtypes" class="form-control tcs-amount-change">
                                                            <option value="">---Select---</option> 
                                                            <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); 
                                                            while ($fthbms = mysqli_fetch_object($getbmsqr)) { 
                                                            ?> 
                                                            <option value="<?php echo $fthbms->id; ?>" <?php echo ($res->tcsId == $fthbms->id) ? 'selected' : ''; ?>><?php echo $fthbms->subtypenm; ?></option>
                                                            <?php } ?> 
                                                        </select>
                                                    </td> 
                                                    <td width="20%"> 
                                                        <div id="displayform" class="input-group">
                                                            <input type="text" name="tcsprcnt" id="tcsprcnt" value="<?php echo $res->tcsPer ?>" required class="form-control tcs-amount-change" onkeypress="return isNumberKey(event)">
                                                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                                        </div>
                                                    </td>
                                                    <td width="20%"> 
                                                        <input type="text" name="tcsDiscountAmnt" id="tcsDiscountAmnt" required class="form-control" value="<?php echo $res->tcsAmt ?>" readonly >
                                                    </td>
                                                </tr>
                                            </table>
                                            <?php //} ?>
                                            <table class="table table-striped table-bordered table-hover order_teb">
                                                <tr>
                                                    <td width="30" style="text-align:right;">Total Amount :</td>
                                                    <td width="20"><div>
                                                        <input type="text" readonly style="text-align: right;" class="form-control" name="totaltcsDiscountAmnt" id="totaltcsDiscountAmnt" value="">
                                                    <td width="30" style="text-align:right;">Grand Total :</td>
                                                    <td width="20">
                                                        <div>
                                                            <input type="text" readonly style="text-align: right;" class="form-control" name="grandTotalAmount" id="grandTotalAmount" value="<?php echo number_format($total_amt= $total_amt+$res->tcsAmt, 2); ?>">
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>    
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="compny_addrss">Transporter:</label>
                                            <input type="text" name="transporter" id="transporter" value="<?php echo $res->trans; ?>" class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-transporter text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gstin_no">GSTIN  No</label>
                                            <input type="text" name="gstin_no" id="gstin_no" class="form-control" autocomplete="off" value="<?php echo $res->gstin_no; ?>">
                                            <p class="error-msg-validation-gstin-no text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="lr_no">LR/RR  No</label>
                                            <input type="text" name="lr_no" id="lr_no" value="<?php echo $res->lrNo; ?>" class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-lrno text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="vehicle_no">Vehicle no</label>
                                            <input type="text" name="vehicle_no" id="vehicle_no"  value="<?php echo $res->vehicleNo; ?>"  class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-vehicleno text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="rc_status">RC Status</label>
                                            <select name="rc_status" id="rc_status"    class="form-control">
                                                <option value="<?php echo $res->rc_status; ?>"><?php echo $res->rc_status; ?></option>
                                                <option value="Active">Active</option>
                                                <option value="Inactive">Inactive</option>
                                            </select>
                                            <p class="error-msg-validation-rcstatus text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="mode">Mode</label>
                                            <select name="mode" id="mode" class="form-control">
                                                <option value="<?php echo $res->mDe; ?>"><?php echo $res->mDe; ?></option>
                                                <option value="By Road">By Road</option>
                                                <option value="By Rail">By Rail</option>
                                                <option value="By Ship">By Ship</option>
                                                <option value="By Air">By Air</option>
                                                <option value="By Others">By Others</option>
                                            </select>
                                            <p class="error-msg-validation-mode text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="driver_name">Driver Name</label>
                                            <input type="text" name="driver_name" id="driver_name" value="<?php echo $res->driverName; ?>" class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-drivername text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="driver_no">Driver No</label>
                                            <input type="text" name="driver_no" id="driver_no"  value="<?php echo $res->driverContno; ?>"  class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-drivername text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="alt_no">Alt NO:</label>
                                            <input type="text" name="alt_no" id="alt_no"  value="<?php echo $res->driverAltno; ?>"  class="form-control" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="dl_no">DL No</label>
                                            <input type="text" name="dl_no" id="dl_no" value="<?php echo $res->dl_no; ?>" class="form-control" autocomplete="off"> 
                                            <p class="error-msg-validation-dlno text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="dl_status">DL Status</label>
                                                <select name="dl_status" id="dl_status"   class="form-control">
                                                <option value="<?php echo $res->dl_status; ?>"><?php echo $res->dl_status; ?></option>
                                                <option value="Active">Active</option>
                                                <option value="Inactive">Inactive</option>
                                            </select>
                                            <p class="error-msg-validation-dlstatus text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="invoice_attach">Invoice</label>
                                            <input type="file" name="invoice_attach" id="invoice_attach" value="" class="form-control" autocomplete="off"  >
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="dl_status">Way Bill</label>
                                            <input type="file" name="way_bill" id="way_bill" value="" class="form-control" autocomplete="off"  >
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-4 col-sm-6 col-xs-12 pt-2 text-right">
                                        <div class="form-group">
                                            <input type="submit" name="update" id="add-invoice" value="UPDATE" class="btn btn-primary">
                                        </div>
                                    </div>
                                </form>
                            </div> 
                         </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
    <script>
        $(function() {
          $("#country").change(function() {
            let countryCode = $(this).find('option:selected').data('country-code');
            let value = "+" + $(this).val();
            $('#txtPhone').val(value).intlTelInput("setCountry", countryCode);
          });
          
          var code = "+91";
          $('#txtPhone').val(code).intlTelInput();
        });
////////////////////////////////////////////////////////////////////////////////
        function ValidateNumberOnly() {
            if ((event.keyCode < 48 || event.keyCode > 57)) {
                event.returnValue = false;
            }
        }

        $(document).ready(function () {
            setGST();
            var aval_trans = $("#available-trans").val();
            var aval_insu = $("#available-insurance").val();
            var aval_others = $("#available-others").val();
            
            var amm = $("#basic_total").val();
            var vv = document.getElementById('istcs').value;
            if(vv == 1) {
                $('#tcs_list').show();
            } else if(vv == 0) {
                $('#tcs_list').hide();
            }
            $('.hide-company-address').hide();
            // $('.igst').addClass('cursor');
            // $('.gst').addClass('cursor');
            $('.tcc').attr('readonly',true);
            $('.checkbtntt:checkbox:checked').each(function(){
                $(this).closest('tr').find('.tcc').attr('readonly',false);
            });
            
            $(document).on("click",".checkbtntt", function(e) { //user click on remove text
                if($(this).prop('checked')==true) {
                    $(this).closest('tr').find('.tcc').attr('readonly',false);
                    //$('.tcc').attr('required',false);
                } else {
                    $(this).closest('tr').find('.tcc').attr('readonly',true).val('');
                }
                getValues();
            });
            
            $(document).on("change",".gst", function(e) { //user click on remove text
                $(this).closest('tr').find('.gst').val($(this).val());
                $(this).closest('tr').find('#sgst').addClass('cursor');
                getValues();
            });
        });
/////////////////////////////////////////////////////////////////////
        function setGST() {
            var cu_sid=$('#customer_ship_state').val();
            var co_sid=$('#company_add').val();
            if(co_sid !='' || cu_sid !='') {
                if(cu_sid==co_sid) {
                    $('.igst').addClass('cursor').attr('required',false).val('');
                    $('.gst').removeClass('cursor').attr('required',true);
                } else if(cu_sid!=co_sid) {
                    $('.gst').addClass('cursor').attr('required',false).val('');
                    $('.igst').removeClass('cursor').attr('required',true);
                }
            } else {
                $('.gst').addClass('cursor').attr('required',false).val('');
                $('.igst').addClass('cursor').attr('required',false);
            }
        }
        $("#company_address").change(function() {
            setGST(); 
        });
//////////////////////////////////////////////////////////////////////////////
        function getValues() {
            var igst_amnt = 0;
            var cgst_amnt = 0;
            var sgst_amnt = 0;
            var totalgst_amnt = 0;
            var amount = 0;
            var obj = document.getElementsByTagName("*");
            for(var i=0; i<obj.length; i++) {
                if(obj[i].name == "ordr_qnty[]") { 
                    var ordr_qnty = obj[i].value;
                }
                
                if(obj[i].name == "rate[]") {
                    var rate = obj[i].value;
                }

                if(obj[i].name == "amnt[]") {
                    var amnt = obj[i].value;
                }

                if(obj[i].name == "igst[]") {
                    var igst = obj[i].value;
                }
                
                if(obj[i].name == "cgst[]") {
                    var cgst = obj[i].value; 
                }
                
                if(obj[i].name == "sgst[]") {
                    var sgst = obj[i].value; 
                }
                
                if(obj[i].name == "amnt[]") {
                    if(ordr_qnty > 0 && rate > 0) {
                        obj[i].value = (ordr_qnty * rate).toFixed(2);
                        var amount = obj[i].value;
                    } else {
                        obj[i].value =0 ;
                        var amount = 0;
                    }
                }
                console.log(amount);
                if(obj[i].name == "igst_amnt[]") {
                    if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && igst > 0 ) {
                        obj[i].value = (parseFloat(amount) * igst/100).toFixed(2);
                        var igst_amnt = obj[i].value;
                    } else {
                        obj[i].value = 0;
                    }
                }

                if(obj[i].name == "cgst_amnt[]") {
                    if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && cgst > 0 ) {
                        obj[i].value = (parseFloat(amount) * cgst/100).toFixed(2);
                        var cgst_amnt = obj[i].value;
                    } else {
                        obj[i].value = 0;
                    }
                }

                if(obj[i].name == "sgst_amnt[]") {
                    if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && sgst > 0 ) {
                        obj[i].value = (parseFloat(amount) * sgst/100).toFixed(2);
                        var sgst_amnt = obj[i].value;
                    } else {
                        obj[i].value = 0;
                    }
                }
                if(obj[i].name == "totalgst_amnt[]") {
                    if(rate > 0 &&  ordr_qnty > 0 && amount > 0 ) {
                        if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && cgst > 0 && sgst > 0 && cgst_amnt > 0 && sgst_amnt > 0) {
                            obj[i].value = (parseFloat(cgst_amnt)+parseFloat(sgst_amnt)).toFixed(2);
                            var totalgst_amnt = obj[i].value;
                        } else if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && igst > 0 && igst_amnt > 0) {
                            obj[i].value = (parseFloat(igst_amnt)).toFixed(2);
                            var totalgst_amnt = obj[i].value;
                        } else {
                            obj[i].value = 0;
                            var totalgst_amnt = 0;
                        }
                    } else {
                        obj[i].value = 0;
                    }
                }
            
                if(obj[i].name == "totl_amnt[]") {
                    if(amount > 0 && rate > 0) {  //&& totalgst_amnt > 0 && (cgst > 0 || sgst > 0 || igst > 0)
                        obj[i].value = (parseFloat(amount) + parseFloat(totalgst_amnt)).toFixed(2);
                    } else {
                        obj[i].value = 0;
                    }
                }
            }
            //getTotalAmount();
        }
/////////////////////////////////////////////////////////////////////////////
        $("#material-amount-change").on("keyup change", function() { //input type added due to multiple field key up......
            getTotal();
            //getTcs();
           // getTotalAmount();
        });

        function getTotal() {
            var totaligst   = 0;
            var totalcgst   = 0;
            var totalsgst   = 0;
            var grandgst    = 0;
            var grandtotal  = 0;
            var withoutgsttotal = 0;

            $(".igst_amnt").each(function() {
                totaligst += +$(this).val();
            });
            
            $(".cgst_amnt").each(function() {
                totalcgst += +$(this).val();
            });

            $(".sgst_amnt").each(function() {
                totalsgst += +$(this).val();
            });

            $(".totalgst_amnt").each(function() {
                grandgst += +$(this).val();
            });

            $(".totl_amnt").each(function() {
                grandtotal += +$(this).val();
            });
            
            $(".amnt").each(function() {
                withoutgsttotal += +$(this).val();
            });
            $(".totaligst_amnt").val(totaligst.toFixed(2));
            $(".totalcgst_amnt").val(totalcgst.toFixed(2));
            $(".totalsgst_amnt").val(totalsgst.toFixed(2));
            $(".grandgst_amnt").val(grandgst.toFixed(2));
            $(".grandtotal_amnt").val(grandtotal.toFixed(2));
            $("#basic_total").val(withoutgsttotal.toFixed(2));

            var vv = document.getElementById('istcs').value;
            if(vv == 1) {
                var grandTotal = $(".grandtotal_amnt").val();
                var amm = $("#basic_total").val();
                var tcsprcnt =$("#tcsprcnt").val();
                vlls = (amm * tcsprcnt)/100;
                totalTcsDiscount = (parseFloat(amm) + parseFloat(vlls)).toFixed(2);
                grandTotalWithtcsDiscount = (parseFloat(grandTotal) + parseFloat(vlls)).toFixed(2);
                $("#tcsDiscountAmnt").val(vlls.toFixed(2));
                $("#totaltcsDiscountAmnt").val(totalTcsDiscount);
                $("#grandTotalAmount").val(grandTotalWithtcsDiscount);
            }
        }

        /////////////////////////////////////////////////////////////
        $(".tcs-amount-change").on("keyup change", function() {
            getTcs();
        });
        function getTcs() {
            //alert('hh');
            var vv = document.getElementById('istcs').value;
            if(vv == 1) {
                $('#tcs_list').show();
                
                var grandTotal = $(".grandtotal_amnt").val();
                var amm = $("#basic_total").val();
                $("#tcsprcnt").keyup(function() {
                    var tcsprcnt =$(this).val();
                    vlls = (amm * tcsprcnt)/100;
                    totalTcsDiscount = (parseFloat(amm) + parseFloat(vlls)).toFixed(2);
                    grandTotalWithtcsDiscount = (parseFloat(grandTotal) + parseFloat(vlls)).toFixed(2);
                    $("#tcsDiscountAmnt").val(vlls.toFixed(2));
                    $("#totaltcsDiscountAmnt").val(totalTcsDiscount);
                    $("#grandTotalAmount").val(grandTotalWithtcsDiscount);
                    //getTotalAmount();
                }); 
            } else if(vv == 0) {
                $('#tcs_list').hide();
                document.getElementById('tcsprcnt').value=0;
                $("#tcsDiscountAmnt").val('0');
                $("#totaltcsDiscountAmnt").val('0');
                $("#grandTotalAmount").val('0');
                $("#subtypes").val('');
                //$('#tcstot').removeClass('totl_amnt');
                //getTotalAmount();
            }
        }
        
/////////////////////////////////////////////////////////////////////////////
        $(document).on("change",".mat", function(e){ //user click on remove text
            var matid= $(this).val();
            var wrwp=$(this);
            var transpt= 3;
            var distns= '';
            var type= 'dis';
            if(matid!='') {
                $.ajax ({
                    url:"getmaterialdetails.php",
                    data:{matid:matid,transpt:transpt,distns:distns,type:type},
                    type:'POST',
                    success:function(response) {
                        var resp = JSON.parse($.trim(response));
                        $(wrwp).closest('#append').find('#hsn').val(resp['hsn']);
                        $(wrwp).closest('#append').find('#uom').val(resp['uom']);
                        $(wrwp).closest('#append').find('#rate').val(resp['rate']);
                        $(wrwp).closest('#append').find('#minrate').val(resp['minrate']);
                    }
                });
                getValues();
            }
        });
//////////////////////////////////////////////////////////////////////////////////////////
        $(document).on("blur",".rate", function(e){ //user click on remove text
            var rate=parseFloat($(this).val());
            var minrate  =  parseFloat($(this).closest('#append').find('#minrate').val());
            if(rate<minrate) {
                alert('Rate Should not less than minimum rate.  Special approval must be needed for this rate');
                $('#no_approval').val(2);
                $(this).closest('#append').find('#rate').val('');
            }
        });
///////////////////////////////////////////////////////////////
        $(document).ready(function() {
            //$('#tcs_list').hide();
            $('#aptbl').hide();
            var max_fields      = 50; //Maximum input boxes allowed
            var wrapper         = $(".input_fields_wrap"); //Fields wrapper
            var add_button      = $(".add_field_button"); //Add button ID
                     
            var x = 1; //initlal text box count
            $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
                if(x < max_fields) { //max input box allowed
                    x++; //text box increment
                $(wrapper).before('<tr id="append"><td>  <select class="form-control mat" name="material[]" id="material'+x+'" required style="width: 200px;"> <option value="">--select--</option>  <?php
                $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1' order by model_name ASC");
                while ($fthplc = mysqli_fetch_object($plcqr)) {
                ?>  <option value="<?php echo $fthplc->id ?>"><?php echo $fthplc->model_name ?></option> <?php }    ?>  </select>  </td>         <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control" autocomplete="off" required></td>    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td> <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control" autocomplete="off" required></td>  <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">    <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >  <input type="hidden" name="minrate[]" id="minrate"  value=""  class="form-control minrate tcc minrateget" autocomplete="off" required onkeyup="return getValues();"></td>    <td>     <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" >         <option value="">--select--</option>  <?php     $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");   while ($fthplc = mysqli_fetch_object($plcqr)) { ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }      ?>   </select>       <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >  </td>  <td> <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" >            <option value="">--select--</option>     <?php $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");  while ($fthplc = mysqli_fetch_object($plcqr)) { ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }  ?>  </select>   <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >    </td> <td>  <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;"  > <option value="">--select--</option>   <?php $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");    while ($fthplc = mysqli_fetch_object($plcqr)) {     ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }  ?>  </select>   <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >     </td>  <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" style="width: 80px;"  readonly=""></td> <td><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td>  </tr>'); //add input box
                } 
                //setmatvalue();
                setGST();
                //$('select[name="sgst[]"]').addClass('cursor');
                    
            });
                     
            $(document).on("click",".remove_field", function(e){ //user click on remove text
                e.preventDefault(); 
                $(this).closest('#append').remove();
                getTotal();
                x--;
            })
            
            
            //////////////////////////////////////////////////////////////////////
            $("#compny_addrss").change(function() { 
                var customeradid = $(this).val();
                if(customeradid != "") {
                    $.ajax({
                        url:"getgst_state.php",
                        data:{custmrad_id:customeradid},
                        type:'POST',
                        success:function(response) {
                            var resp = $.trim(response);
                            $('#co_sid').val(resp);
                            setGST();
                        }
                    });
                } else if(customeradid =='') {
                    $('#co_sid').val(resp);
                }
           });
        });

//////////////////////////////////////////////////////////////////
        $("#factory").change(function() { 
            var factory = $(this).val();
            if(factory != "") {
            $.ajax({
                url:"getfactorydetails.php",
                data:{factory:factory},
                type:'POST',
                success:function(response) {
                    var resp = JSON.parse($.trim(response));
                    $('#factory_contact').val(resp['factory_contact']);
                    $('#factory_cell').val(resp['factory_cell']);
                }
            });
            }  else if (factory =='') {
                $('#factory_contact').val('');
                $('#factory_cell').val('');
            }
        });
////////////////////////////////////////////////////////////////////////////////
        $("#customer_id").change(function() {
            var customer = $(this).val();
            if(customer != "") {
            $.ajax({
                url:"get_additional_invoice_customer_details.php",
                data:{customer:customer},
                type:'POST',
                success:function(response) {
                    var resp = JSON.parse($.trim(response));
                    $('#customer_contact').val(resp['title']);
                    $('#customer_cell').val(resp['cell']);
                    $('#customer_contact_person').html(resp['title']);
                    $('#customer_bill_address').html(resp['address']);
                    $('#customer_bill_country').html(resp['billcountry']);
                    $('#customer_bill_city').html(resp['billcity']);
                    $('#customer_bill_state').html(resp['billstate']);
                    $('#customer_bill_zip').html(resp['billzip']);
                    $('#customer_bill_phone').html(resp['billphone']);
                    $('#customer_bill_fax').html(resp['billfax']);

                    $('#customer_ship_person').val(resp['title']);
                    $('#customer_ship_address').val(resp['shpaddress']);
                    $('#customer_ship_country').val(resp['shpcountry']);
                    $('#customer_ship_city').val(resp['shpcity']);
                    $('#customer_ship_state').val(resp['shpstate']);
                    $('#customer_ship_zip').val(resp['shpzip']);
                    $('#customer_ship_phone').val(resp['shpphone']);
                    $('#customer_ship_fax').val(resp['shpfax']);
                    $('#customer_gstin').val(resp['gstin']);
                    setGST();
                }
            });
            }  else if (factory =='') {
                $('#customer_contact').val('');
                $('#customer_cell').val('');
            }
        });
///////////////////////////////////////////////////////////////////
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }
//////////////////////////////////////////////////////////////////////
        $("#company_id").change(function() {
            $('.hide-company-address').show();
            $('.hide-edit-company-address').hide();
            var gstno = $('#company-gston').val();
            var company_id = $(this).val();
            if (gstno != '') {
                $('input[name="companygst"]').val("");
            }
            $.ajax({
                url:"getcompanystateaddress.php",
                data:{company_id:company_id},
                type:'POST',
                success:function(response) {
                     $('#company_address').html(response);
                }
            });
        });

//////////////////////////////////////////////////////////////////////
        $("#company_address").change(function() {
            var stateId = $(this).val();
            var companyId = $('#company_id').val();
            $.ajax({
                url:"getcompanygstno.php",
                type:'POST',
                data:{stateId:stateId,companyId:companyId},
                success:function(response) {
                    var resp = JSON.parse($.trim(response));
                     $('#company-gston').val(resp.gstno);
                }
            });
        });
//////////////////Validation////////////////////////////////////////////////////
        $("#add-invoice").click(function() {
            if($('#company_id').val() == '') {
                $('#company_id').css("border","2px solid #ec1313");
                $('.error-msg-validation-company').html("Select Organization.");
                $('#company_id').focus(); 
                return false;
            } else {
                $('#company_id').css("border","2px solid #cccccc");
                $('.error-msg-validation-company').hide(); 
            }
            if($('#factory').val() == '' || $('#factory').val() == '---Select---') {
                $('#factory').css("border","2px solid #ec1313");
                $('.error-msg-validation-factory').html("Select Factory.");
                $('#factory').focus();
                return false;
            } else {
                $('#factory').css("border","2px solid #cccccc");
                $('.error-msg-validation-factory').hide();
            }
            if($('#customer_id').val() == '' || $('#customer_id').val() == '---Select---') {
                $('#customer_id').css("border","2px solid #ec1313");
                $('.error-msg-validation-customer').html("Select Customer.");
                $('#customer_id').focus();
                return false;
            } else {
                $('#customer_id').css("border","2px solid #cccccc");
                $('.error-msg-validation-customer').hide();
            }
            if($('#invoice_no').val() == '') {
                $('#invoice_no').css("border","2px solid #ec1313");
                $('.error-msg-validation-invoiceno').html("Enter Invoice No");
                $('#invoice_no').focus();
                return false;
            } else {
                $('#invoice_no').css("border","2px solid #cccccc");
                $('.error-msg-validation-invoiceno').hide();
            }
            if($('.dateinvoice').val() == '') {
                $('.dateinvoice').css("border","2px solid #ec1313");
                $('.error-msg-validation-invoice-date').html("Enter Invoice Date");
                $('.dateinvoice').focus();
                return false;
            } else {
                $('input[name="invoice_date').css("border","2px solid #cccccc");
                $('.error-msg-validation-invoice-date').hide();
            }

            if($('#transporter').val() == '') {
                $('#transporter').css("border","2px solid #ec1313");
                $('.error-msg-validation-transporter').html("Enter Transporter");
                $('#transporter').focus();
                return false;
            } else {
                $('#transporter').css("border","2px solid #cccccc");
                $('.error-msg-validation-transporter').hide();
            }

            if($('#gstin_no').val() == '') {
                $('#gstin_no').css("border","2px solid #ec1313");
                $('.error-msg-validation-gstin-no').html("Enter GSTIN");
                $('#gstin_no').focus();
                return false;
            } else {
                $('#gstin_no').css("border","2px solid #cccccc");
                $('.error-msg-validation-gstin-no').hide();
            }

            if($('#lr_no').val() == '') {
                $('#lr_no').css("border","2px solid #ec1313");
                $('.error-msg-validation-lrno').html("Enter LR No");
                $('#lr_no').focus();
                return false;
            } else {
                $('#lr_no').css("border","2px solid #cccccc");
                $('.error-msg-validation-lrno').hide();
            }

            if($('#vehicle_no').val() == '') {
                $('#vehicle_no').css("border","2px solid #ec1313");
                $('.error-msg-validation-vehicleno').html("Enter vehicle no");
                $('#vehicle_no').focus();
                return false;
            } else {
                $('#vehicle_no').css("border","2px solid #cccccc");
                $('.error-msg-validation-vehicleno').hide();
            }

            if($('#rc_status').val() == '') {
                $('#rc_status').css("border","2px solid #ec1313");
                $('.error-msg-validation-rcstatus').html("Enter RC status");
                $('#rc_status').focus();
                return false;
            } else {
                $('#rc_status').css("border","2px solid #cccccc");
                $('.error-msg-validation-rcstatus').hide();
            }

            if($('#mode').val() == '') {
                $('#mode').css("border","2px solid #ec1313");
                $('.error-msg-validation-mode').html("Enter Mode");
                $('#mode').focus();
                return false;
            } else {
                $('#mode').css("border","2px solid #cccccc");
                $('.error-msg-validation-mode').hide();
            }

            if($('#driver_name').val() == '') {
                $('#driver_name').css("border","2px solid #ec1313");
                $('.error-msg-validation-drivername').html("Enter driver name");
                $('#driver_name').focus();
                return false;
            } else {
                $('#driver_name').css("border","2px solid #cccccc");
                $('.error-msg-validation-drivername').hide();
            }

            if($('#driver_no').val() == '') {
                $('#driver_no').css("border","2px solid #ec1313");
                $('.error-msg-validation-driverno').html("Enter driver no");
                $('#driver_no').focus();
                return false;
            } else {
                $('#driver_no').css("border","2px solid #cccccc");
                $('.error-msg-validation-driverno').hide();
            }

            if($('#dl_no').val() == '') {
                $('#dl_no').css("border","2px solid #ec1313");
                $('.error-msg-validation-dlno').html("Enter DL no");
                $('#dl_no').focus();
                return false;
            } else {
                $('#dl_no').css("border","2px solid #cccccc");
                $('.error-msg-validation-dlno').hide();
            }

            if($('#dl_status').val() == '') {
                $('#dl_status').css("border","2px solid #ec1313");
                $('.error-msg-validation-dlstatus').html("Enter DL status");
                $('#dl_status').focus();
                return false;
            } else {
                $('#dl_status').css("border","2px solid #cccccc");
                $('.error-msg-validation-dlstatus').hide();
            }
        });
    </script>