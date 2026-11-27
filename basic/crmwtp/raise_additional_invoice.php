<?php require_once('../config.php'); ?>
<?php require_once('../auth.php'); ?>
<?php require_once '../new_header.php' ?>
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
                                                        echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                                                    } ?>
                                            </select>
                                            <p class="error-msg-validation-company text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                         <label for="compny_addrss">Company Address</label>
                                            <select name="company_address" id="company_address"  class="form-control">
                                            
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Company GST No</label>
                                            <input type="text" class="form-control" name="companygst" id="company-gston" value="" readonly>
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
                                            <option value="<?php echo $res_factory->id ?>"><?php echo $res_factory->factory_name ?></option>
                                            <?php } ?>
                                        </select>
                                        <p class="error-msg-validation-factory text-danger"></p>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Factory Contact</label>
                                            <input class="form-control" id="factory_contact" name="factory_contact" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Factory Cell</label>
                                            <input class="form-control" id="factory_cell" name="factory_cell" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Customer Name</label>
                                        <select class="form-control select2" name="customer_id" id="customer_id">
                                            <option>---Select---</option>
                                            <?php 
                                                $sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1' and x.`group_subtype`='11'  ";
                                                $res = mysqli_query($con, $sql);
                                                    if(mysqli_num_rows($res) > 0) {
                                                    while($row = mysqli_fetch_object($res)) {
                                                        echo "<option value='".$row->id."'>".$row->companynm."</option>"; 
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
                                            <input class="form-control" id="customer_contact" name="customer_contact" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Cell</label>
                                            <input class="form-control" id="customer_cell" name="customer_cell" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gstin_no">GSTIN  No</label>
                                            <input type="text" name="gstin_no" id="customer_gstin" value="" class="form-control" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Invoice No</label>
                                            <input class="form-control" name="invoice_no" id="invoice_no" placeholder="Enter Invoice No">
                                            <p class="error-msg-validation-invoiceno text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Invoice Date</label>
                                            <input type="date" name="invoice_date" id="datetimepicker3"  value=""  class="form-control dateinvoice" autocomplete="off">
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
                                                <input type="text" class="form-control" name="delivery_schedule" id="delivery_schedule" required>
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
                                                    <span id="customer_contact_person"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Country: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_country"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Address: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_address"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>City: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_city"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>State: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_state"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Zip Code: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_zip"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Phone: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_phone"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Fax: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <span id="customer_bill_fax"></span>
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
                                                    <input type="text" name="shipping_contperson" class="form-control" id="customer_ship_person">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Country: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_country" class="form-control" id="customer_ship_country">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Address: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_address" class="form-control" id="customer_ship_address">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>City: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_city" class="form-control" id="customer_ship_city">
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
                                                        <option value="<?php echo $fthst->id ?>"><?php echo $fthst->sname ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Zip Code: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_pin" class="form-control" id="customer_ship_zip">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Phone: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_phone" class="form-control" id="customer_ship_phone">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <label>Fax: </label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="shipping_fax" class="form-control" id="customer_ship_fax">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" id="basic_total" name="basic_total">
                                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12 mt-2">
                                        <div class="table-responsive" style="overflow: hidden;">
                                        <table class="table table-striped table-bordered table-hover order_teb">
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
                                                <tr id="append">
                                                    <td>
                                                        <select class="form-control select2 mat" name="material[]" id="material" style="width: 200px;" required="">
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
                                                    <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control" autocomplete="off" required></td>
                                                    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                                    <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control" autocomplete="off" required></td>
                                                    <td><input type="text" name="rate[]" id="rate"  value="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"  class="form-control rate" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="minrate[]" id="minrate"    class="form-control minrateget" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    
                                                    </td>
                                                    <td>
                                                    <select class="form-control igst" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;">
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;">
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;">
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and  `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                    <td>&nbsp;</td>
                                                </tr>
                                                <tr class="input_fields_wrap">
                                                    <td>TRANSPORTATION <input type="checkbox" name="material[]" class="checkbtntt" value="transport"></td>
                                                    <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                                    <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="rate[]" id="rate"  value="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();"  >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                </tr>
                                                <tr>
                                                    <td>INSURANCE <input type="checkbox" name="material[]" class="checkbtntt" value="insurance"></td>
                                                    <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                                    <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="rate[]" id="rate"  value="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" style="width: 80px;" readonly>
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" readonly >
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly >
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""  style="width: 80px;" ></td>
                                                    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                </tr>
                                                <tr>
                                                    <td>OTHERS <input type="checkbox" name="material[]" class="checkbtntt" value="others"><input type="text" name="other_name" id=""  value=""  class="form-control tcc" autocomplete="off" required>
                                                    </td>
                                                    <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                                    <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                                    <td><input type="text" name="rate[]" id="rate"  value="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                                    <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" readonly>
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and  `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td>
                                                    <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly >
                                                        <option value="">--select--</option>
                                                        <?php
                                                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                $select='';
                                                            
                                                            echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                                            }
                                                            ?>
                                                    </select>
                                                    <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                                    </td>
                                                    <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7" ><span style="float: right;">IGST </span>  </td>
                                                    <td></td>
                                                    <td><input type="text" name="totaligst_amnt" id="totaligst_amnt"  value=""  class="form-control totaligst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                    <td>
                                                    <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7" ><span style="float: right;">CGST </span>  </td>
                                                    <td></td>
                                                    <td><input type="text" name="totalcgst_amnt" id="totalcgst_amnt"  value=""  class="form-control totalcgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                    <td>
                                                    <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7" ><span style="float: right;">SGST </span>  </td>
                                                    <td></td>
                                                    <td><input type="text" name="totalsgst_amnt" id="totalsgst_amnt"  value=""  class="form-control totalsgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                    <td>
                                                    <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7" ><span style="float: right;">TOTAL</span>   </td>
                                                    <td></td>
                                                    <td><input type="text" name="grandgst_amnt" id="grandgst_amnt"  value=""  class="form-control grandgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                                    <td><input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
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
                                                                            <option value="">---Select---</option> 
                                                                            <option value="1">Yes</option>
                                                                            <option value="0">No</option>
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
                                            <table id="tcs_list" class="table table-striped table-bordered table-hover order_teb">    
                                                <tr> 
                                                    <td width="20%">
                                                        <select name="subtypes" id="subtypes" class="form-control">
                                                            <option value="">---Select---</option> 
                                                            <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); 
                                                            while ($fthbms = mysqli_fetch_object($getbmsqr)) 
                                                            { 
                                                            ?> 
                                                            <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option>
                                                            <?php 
                                                            } 
                                                            ?> 
                                                        </select>
                                                    </td> 
                                                    <td width="20%"> 
                                                        <div id="displayform" class="input-group">
                                                            <input type="text" name="tcsprcnt" id="tcsprcnt" value="" required class="form-control" onkeypress="return isNumberKey(event)">
                                                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                                        </div>
                                                    </td>
                                                    <td width="20%"> 
                                                        <input type="text" name="tcsDiscountAmnt" id="tcsDiscountAmnt" required class="form-control" readonly >
                                                    </td>
                                                </tr>
                                            </table>
                                            <table class="table table-striped table-bordered table-hover order_teb">
                                                <tr>
                                                    <td width="30" style="text-align:right;">Total Amount :</td>
                                                    <td width="20"><div>
                                                        <input type="text" readonly style="text-align: right;" class="form-control" name="totaltcsDiscountAmnt" id="totaltcsDiscountAmnt" >
                                                    <td width="30" style="text-align:right;">Grand Total :</td>
                                                    <td width="20">
                                                        <div>
                                                            <input type="text" readonly style="text-align: right;" class="form-control" name="grandTotalAmount" id="grandTotalAmount" value="">
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>    
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="compny_addrss">Transporter:</label>
                                            <input type="text" name="transporter" id="transporter" value="" class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-transporter text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gstin_no">GSTIN  No</label>
                                            <input type="text" name="gstin_no" id="gstin_no" value="" class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-gstin-no text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="lr_no">LR/RR  No</label>
                                            <input type="text" name="lr_no" id="lr_no" value="" class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-lrno text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="vehicle_no">Vehicle no</label>
                                            <input type="text" name="vehicle_no" id="vehicle_no"  value=""  class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-vehicleno text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="rc_status">RC Status</label>
                                            <select name="rc_status" id="rc_status"    class="form-control">
                                                <option value="">select</option>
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
                                                <option value="">select</option>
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
                                            <input type="text" name="driver_name" id="driver_name" value="" class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-drivername text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="driver_no">Driver No</label>
                                            <input type="text" name="driver_no" id="driver_no"  value="" pattern="[6789][0-9]{9}" title="Please enter valid phone number" class="form-control" autocomplete="off">
                                            <p class="error-msg-validation-drivername text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="alt_no">Alt NO:</label>
                                            <input type="text" name="alt_no" id="alt_no"  value=""  class="form-control" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="dl_no">DL No</label>
                                            <input type="text" name="dl_no" id="dl_no" value="" class="form-control" autocomplete="off"> 
                                            <p class="error-msg-validation-dlno text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="dl_status">DL Status</label>
                                                <select name="dl_status" id="dl_status"   class="form-control">
                                                <option value="">select</option>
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
                                            <input type="submit" name="submit" id="add-invoice" value="ADD" class="btn btn-primary">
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
//////////////////////////////////////////////////////////////////////////////
        function setGST() {
            var cu_sid=$('#customer_ship_state').val();
            var co_sid=$('#company_address').val();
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

////////////////////////////////////////////////////////////////////////////////
        function ValidateNumberOnly() {
            if ((event.keyCode < 48 || event.keyCode > 57)) {
                event.returnValue = false;
            }
        }

        $(document).ready(function () {
            $('.igst').addClass('cursor');
            $('.gst').addClass('cursor');
            $('.tcc').attr('readonly',true);
            $(document).on("click",".checkbtntt", function(e) { //user click on remove text
                if($(this).prop('checked')==true) {
                    $(this).closest('tr').find('.tcc').attr('readonly',false);
                } else {
                    $(this).closest('tr').find('.tcc').attr('readonly',true).val('');
                    $('.tcc').attr('required',false);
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
        $(document).on("keyup change", function() { //input type added due to multiple field key up......
            getTotal();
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
        
///////////////////////////////////////////////////////////////
        $(document).ready(function() {
            $('#tcs_list').hide();
            $('#aptbl').hide();
            var max_fields      = 50; //Maximum input boxes allowed
            var wrapper         = $(".input_fields_wrap"); //Fields wrapper
            var add_button      = $(".add_field_button"); //Add button ID
                     
            var x = 1; //initlal text box count
            $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
                if(x < max_fields) { //max input box allowed
                    x++; //text box increment
                $(wrapper).before('<tr id="append"><td>  <select class="form-control select2 mat" name="material[]" id="material'+x+'" required style="width: 200px;"> <option value="">--select--</option>  <?php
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
/////////////////////////////////////////////////////////////
        function getTcs() {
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
                    $("#tcsDiscountAmnt").val(vlls);
                    $("#totaltcsDiscountAmnt").val(totalTcsDiscount);
                    $("#grandTotalAmount").val(grandTotalWithtcsDiscount);
                    //getTotalAmount();
                });
            } else if(vv == 0) {
                $('#tcs_list').hide();
                document.getElementById('tcsprcnt').value=0;
                $('#tcstot').removeClass('totl_amnt');
                //getTotalAmount();
            }
        }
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


   
  




