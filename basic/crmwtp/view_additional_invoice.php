<?php require_once('../auth.php'); 
require_once('../config.php'); ?>
<?php require_once '../new_header.php'; 

$sql = mysqli_query($con, "SELECT a.*,a.dispatch_status as dispatchStatus,a.is_tcs as isTcs,tc.subtypenm as tcsName,a.tcs_per as tcsPer,a.tcs_amt as tcsAmt,a.transporter as trans,a.mode as mDe,a.vehicle_no as vehicleNo,a.lr_no as lrNo,a.driver_name as driverName,a.driver_contno as driverContno,a.customer as customerId,p.*,s.*,e.companynm,emp.fullname as createdBy,o.organisation as orgName,ad.addrs_1 as orgAddress1,ad.addrs_2 as orgAddress2,ad.addrs_3 as orgAddress3,ad.pin_code as orgpincode,st.sname as orgStatename,f.factory_name as factoryName,a.shipping_contperson as shippingContperson,a.shipping_country as shippingCountry,a.shipping_address as shippAddress,a.shipping_city as shippingCity,sta.sname as shipState,a.shipping_pin as shippingPin,a.shipping_phone as shippingPhone,a.shipping_fax as shippingFax,ste.sname as companyAddress
FROM crmwtp_dispatch_details as a 
LEFT JOIN crmwtp_po_details as p on a.direct_invoice_id = p.direct_invoice_id 
LEFT JOIN crmwtp_solist as s on a.direct_invoice_id = s.direct_invoice_id 
LEFT JOIN fin_customers as e on a.customer = e.id 
LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
LEFT JOIN prj_organisation AS o on p.organisation = o.id 
LEFT JOIN pur_address as ad on ad.org_id = o.id 
LEFT JOIN prj_state as st on st.id = ad.sid
LEFT JOIN prj_state as sta on sta.id = a.shipping_state
LEFT JOIN prj_state as ste on ste.id = p.company_address
LEFT JOIN crmwtp_factory as f on f.id = s.factory 
LEFT JOIN fin_grouping_subtype as tc on a.tcs_id = tc.id
WHERE a.direct_invoice_id = '".$_GET['invoice_id']."'");
$res = mysqli_fetch_object($sql);
//echo"<pre>";print_r($res);

/////////////////////////////////////////////////////////////////////////////

$getCustomerDetails = mysqli_query($con, "SELECT c.*,s.sname FROM fin_customers as c LEFT JOIN prj_state as s on c.bilstate = s.id WHERE c.id = '".$res->customerId."'");
$res_customer = mysqli_fetch_object($getCustomerDetails);

///////////////////////////////////////////////////////////////////////////

function getIndianCurrency($number) {
  $no = round($number);
  $decimal = round($number - ($no = floor($number)), 2) * 100;    
  $digits_length = strlen($no);    
  $i = 0;
  $str = array();
  $words = array(
      0 => '',
      1 => 'One',
      2 => 'Two',
      3 => 'Three',
      4 => 'Four',
      5 => 'Five',
      6 => 'Six',
      7 => 'Seven',
      8 => 'Eight',
      9 => 'Nine',
      10 => 'Ten',
      11 => 'Eleven',
      12 => 'Twelve',
      13 => 'Thirteen',
      14 => 'Fourteen',
      15 => 'Fifteen',
      16 => 'Sixteen',
      17 => 'Seventeen',
      18 => 'Eighteen',
      19 => 'Nineteen',
      20 => 'Twenty',
      30 => 'Thirty',
      40 => 'Forty',
      50 => 'Fifty',
      60 => 'Sixty',
      70 => 'Seventy',
      80 => 'Eighty',
      90 => 'Ninety');
  $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
  while ($i < $digits_length) {
      $divider = ($i == 2) ? 10 : 100;
      $number = floor($no % $divider);
      $no = floor($no / $divider);
      $i += $divider == 10 ? 1 : 2;
      if ($number) {
          $plural = (($counter = count($str)) && $number > 9) ? '' : null;            
          $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
      } else {
          $str [] = null;
      }  
  }
  
  $Rupees = implode(' ', array_reverse($str));
  $paise = ($decimal) ? "And Paise " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])  : '';
  return ($Rupees ? 'Rupees ' . $Rupees : '') . $paise . " Only";
}
?>
<style>
  .chat-panel .panel-body {
    height: auto;
    overflow-y: inherit;
  }
</style>
<div id="page-wrapper">
  <section class="top-sec">
    <div class="row">
      <div class="col-lg-4 col-md-4 col-sm-3 col-xs-3">
        <h4 class="">View Additional Invoice</h4>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      </div>
      <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
        <div class="list_icon text-right mt-1">
          <a href="additional_invoice.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h5 class="fw-bolder border-bottom">Basic:</h5>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"></div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-center">
        <h3>TAX INVOICE</h3>
        <h5><?php echo $res->orgName; ?></h5>
        <h6><?php echo $res->orgAddress1 . "," .$res->orgAddress2 . "," . $res->orgAddress3 . "," . $res->orgpincode . "" . $res->companyAddress; ?></h6>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"></div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <form name="form" method="post" class="forms-sample">
          <div class="form-row mt-3">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Enter By : </label>
                <?php echo $res->createdBy; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Factory Name : </label>
                <?php echo $res->factoryName; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Customer Name : </label>
                <?php echo $res->companynm; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="po_no">Transporter : </label>
                <?php echo $res->trans; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Date : </label>
                <?php echo date('d-m-Y',strtotime($res->created_at)); ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Contact Person : </label>
                <?php echo $res->factory_contact; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Contact Person : </label>
                <?php echo $res_customer->prmcontnm; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Mode :</label>
                <?php echo $res->mDe; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Invoice No :</label>
                <?php echo $res->invoice_no; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Factory Cell : </label>
                <?php echo $res->factory_cell; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Cell : </label>
                <?php echo $res_customer->workph; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Vehicle no : </label>
                <?php echo $res->vehicleNo; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Invoice Date : </label>
                <?php echo date('d-m-Y',strtotime($res->invoice_date)); ?>
              </div>
            </div>  
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">LR No : </label>
                <?php echo $res->lrNo; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">GSTIN : </label>
                <?php //echo $res->gstin_no; ?>
                <?php echo $res_customer->gstin; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Driver Name: </label>
                <?php echo $res->driverName; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">RC Status : </label>
                <?php echo $res->rc_status; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">DL No : </label>
                <?php echo $res->dl_no; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">DL Status : </label>
                <?php echo $res->dl_status; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="">Driver No : </label>
                <?php echo $res->driverContno; ?>
              </div>
            </div>
            <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <label for="">Images: </label><br>
              <div class="form-group mb-0" id="imgDiv">
                <img src="images/15724180671458.jpg" width="150" class="thumbnail" height="100">
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <label for="">Images: </label><br>
              <div class="form-group mb-0" id="imgDiv">
                <img src="images/15724180671458.jpg" width="150" class="thumbnail" height="100">
              </div>
            </div> -->
          </div>
        </form>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
          <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>
            <div class="row">
              <div class="col-lg-3">
                <label>Contact Person: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res_customer->prmcontnm; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Country: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res_customer->bilcntry; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Address: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res_customer->biladd; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>City: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res_customer->bilcity; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>State: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res_customer->sname; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Zip Code: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res_customer->bilzip; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Phone: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res_customer->bilphone; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Fax: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res_customer->bilfax; ?></span>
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
                <span><?php echo $res->shippingContperson; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Country: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res->shippingCountry; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Address: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res->shippAddress; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>City: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res->shippingCity; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>State: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res->shipState; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Zip Code: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res->shippingPin; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Phone: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res->shippingPhone; ?></span>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3">
                <label>Fax: </label>
              </div>
              <div class="col-lg-9">
                <span><?php echo $res->shippingFax; ?></span>
              </div>
            </div>
          </div>                              
        </div>
      </div>
      <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
        <div class="table-responsive">
          <table class="table table-bordered" >
            <thead>
              <tr class="bg-dark">
                <th>Material</th>
                <th>HSN</th>
                <th>Quantity</th>
                <th>UOM</th>
                <th>Rate</th>
                <th>Basic</th>
                <th>IGST</th>
                <th>CGST</th>
                <th>SGST</th>
                <th>GST Amount</th>
                <th>Total Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php
                   $material = mysqli_query($con, "SELECT d.*,i.*,p.model_name,i.material_id as materialId FROM crmwtp_dispatch_details as d LEFT JOIN crmwtp_po_items as i on d.direct_invoice_id = i.direct_invoice_id LEFT JOIN crmwtp_product_details as p on i.material_id = p.id WHERE d.direct_invoice_id = '".$_GET['invoice_id']."'");
                   while($res_material=mysqli_fetch_object($material)) {
                  ?>
              <tr>
                  <td><?php echo ($res_material->material_type == 2) ? ($res_material->materialId) : ($res_material->model_name);?></td>
                  <td><?php echo $res_material->hsn; ?></td>
                  <td><?php echo $res_material->qty; ?></td>
                  <td><?php echo $res_material->uom; ?></td>
                  <td><?php echo $res_material->rate; ?></td>
                  <td><?php echo $res_material->amount; ?></td>
                  <td><?php echo $res_material->igst; ?></td>
                  <td><?php echo $res_material->cgst; ?></td>
                  <td><?php echo $res_material->sgst; ?></td>
                  <td><?php echo $res_material->total_gst; ?></td>
                  <td><?php echo $res_material->total_amt; ?></td>
              </tr>
              <?php 
              $total_amount+=$res_material->amount;
              $total_igst+=$res_material->igst_amt;
              $total_cgst+=$res_material->cgst_amt;
              $total_sgst+=$res_material->sgst_amt;
              $total_gst+=$res_material->total_gst;
              $total_amt+=$res_material->total_amt;
            } ?>
              <tr>
                <td colspan="4" ><span style="float: right;"></span>   </td>
                <td align="right">TOTAL </td>
                <td align="right">INR <?php echo number_format($total_amount,2); ?></td>
                <td align="right">INR <?php echo number_format($total_igst,2); ?></td>
                <td align="right">INR <?php echo number_format($total_cgst,2); ?></td>
                <td align="right">INR <?php echo number_format($total_sgst,2); ?></td>
                <td align="right">INR <?php echo number_format($total_gst,2); ?></td>
                <td align="right">INR <?php echo number_format($total_amt,2); ?></td>
              </tr>
              <?php if($res->isTcs==1) { ?>
              <tr>
                  <td colspan="2" ><span style="float: right;">Tcs on sales @ <?php echo $res->tcsName ;?></span>   </td>
                  <td colspan="8"><?php echo $res->tcsPer ?> % </td>
                  <td align="right">INR <?php echo $res->tcsAmt ?> </td>
              </tr>
              <tr>
                  <td colspan="2" ><span style="float: right;">Grand Total</span>   </td>
                  <td colspan="8"></td>
                  <td align="right">INR <?php echo number_format($total_amt= $total_amt+$res->tcsAmt, 2); ?></td>
              </tr>
              <?php } ?>
              <tr>
                  <td colspan="2" ><span style="float: right;">AMOUNT IN WORDS</span>   </td>
                  <td colspan="9"><?php echo $convert=getIndianCurrency($total_amt); ?></td>
              </tr>
              <tr>
                  <td colspan="2" ><span style=" font-weight: 600;"> Company's Bank Details : </span>   </td>
                  <td colspan="5"> </td>
                  <td colspan="5" rowspan="5">  <img src="images/suryaupi.png"></td>
              </tr>
              <tr>
                  <td colspan="2" ><span style=" font-weight: 600;"> Bank Name : </span>   </td>
                  <td colspan="5">  </td>
              </tr>
              <tr>
                  <td colspan="2" ><span style=" font-weight: 600;"> A/c No. : </span>   </td>
                  <td colspan="5"></td>
              </tr>
              <tr>
                  <td colspan="2" ><span style=" font-weight: 600;"> Branch  : </span>   </td>
                  <td colspan="5"> </td>
              </tr>
              <tr>
                  <td colspan="2" ><span style=" font-weight: 600;">IFS CODE : </span>   </td>
                  <td colspan="5">  </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
        <div class="col-lg-7">
          <div class="form-group">
              <b>TERMS OF DELIVERY</b> <br>
              <?php //echo  $row->delivery_schedule; ?>
              <p>1. Payment should be made by crossed cheque, Demand Draft/RTGS/NEFT.</p>
              <p>2. Goods once sold will not be taken back.</p>
              <p>3. Our responsibility cases on delivery of materials to your Authorised  person or carrier</p>
              <p>4. Interest @24% PA will be charged if not paid on due date.</p>
              <p>5. Any dispute subject to the <b><?php echo $res->shipState; ?></b> Jurisdiction only.</p>
              <p>
                <b> Declaration</b><br>      
                "We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.
                "
              </p>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="form-group">
              <label for="customer_id">For <?php echo $res->orgName; ?> </label>
              <div>
                <br><br><br><br>
                Authorised Signatory
              </div>
          </div>
        </div>
      </div>
      <?php //if($res->dispatchStatus == '3') {?>
    <div class="col-lg-12">
      <div class="col-lg-3">
        <div class="form-group">
        </div>
      </div>
      <div class="col-lg-8">
        <div class="form-group" style="float: right;">
            <label for="customer_id">&nbsp; </label>
            <a href="download_attachfie.php?id=<?php echo $res->direct_invoice_id; ?>&download_file=<?php echo $res->invoice_attach;?>&str=invoice"><button  type="button" name="download" class="btn btn-info mt-1">DOWNLOAD INVOICE</button></a> 
            <a href="download_attachfie.php?id=<?php echo $res->direct_invoice_id; ?>&download_file=<?php echo $res->waybill_attach;?>&str=waybill"><button  type="button" name="download" class="btn btn-info ml-1 mt-1">DOWNLOAD WAYBILL</button></a>   
        </div>
      </div>
    </div>
    <?php //} ?>
    <div class="col-lg-12">
      <?php if($res->dispatchStatus == '1') { ?>
      <div class="col-lg-9">
        <div class="form-group" style="float: right;">
            <label for="customer_id">&nbsp; </label>
            <a href="download_additional_invoice.php?invoice_id=<?php echo $_GET['invoice_id']; ?>"><button  type="button" name="download" class="btn btn-success">DOWNLOAD INVOICE</button></a>
        </div>
      </div>
      <?php } 
        $empappfinID = array("1","12","2","215","216","74","316","219","528","352","611","72","765","42");
        if (in_array($_SESSION['ERP_SESS_ID'], $empappfinID)) { 
          if($res->dispatchStatus == '0') {
      ?>
      <form action="" method="POST">
        <input type="hidden" id="invoiceId" value="<?php echo $_GET['invoice_id']; ?>">
      <div class="col-lg-6">
					<div class="form-group hide hide-approval-form">
						<label for="message"> Message : </label>
		        <textarea name="message" id="message" class="form-control" rows="3"  placeholder="Enter Message Here" value="" style="resize:none" ></textarea>
            <p id="validationError text-danger"></p>
					</div>
      </div>
      <div class="col-lg-2">
        <div class="form-group mt-3 hide hide-approval-form">
          <label for="">  </label>
		      <input type="button" class="btn btn-info" name="approval" id="approvalRes" value="Submit">
        </div>
      </div>
      </form>
      <div class="col-lg-4">
        <div class="form-group" style="float: right;">
        <button type="button"  class="btn btn-warning" onclick="approval('accept')">Accept</button>
        <button type="button"  class="btn btn-danger" onclick="approval('reject')">Reject</button>
        <button type="button"  class="btn btn-linkedin" onclick="approval('recheck')">Recheck</button>
        </div>
      </div>
      <?php } } ?>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <div class="chat-panel panel panel-default">
        <div class="panel-heading bg-dark">
          <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
        </div>
        <div class="panel-body">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="table-responsive">
              <table class="table table-striped table-bordered table-hover">
                <thead>
                  <tr class="bg-success">
                    <th style="width: 73px;">Sl.NO</th>
                    <th>Status</th>
                    <th>By</th>
                    <th>Date</th>
                    <th>Message</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  $appr = mysqli_query($con, "SELECT h.*,e.fullname FROM crmwtp_additional_invoice_approval_history as h LEFT JOIN mstr_emp as e on h.updated_by = e.id WHERE h.direct_invoice_id = '".$_GET['invoice_id']."'");
                  while($appr_res = mysqli_fetch_object($appr)) {
                  ?>
                  <tr>
                    <td><?php echo $i++; ?></td>
                    <td class="text-warning2 fw-bolder">
                      <?php
                        echo (($appr_res->status == '0') ? 'Pending' : (($appr_res->status == '1') ? 'Approved' : (($appr_res->status == '2') ? 'Rejected' : (($appr_res->status == '4') ? 'Recheck' : '')))); 
                      ?>
                    </td>
                    <td><?php echo $appr_res->fullname; ?></td>
                    <td><?php echo $appr_res->updated_date; ?></td>
                    <td><?php echo $appr_res->message; ?></td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
              </div>
          </div>
        </div>
      </div>
      </div>
    </div>
  </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
<script type="text/javascript">
   $(function() {
    $('[data-toggle="tooltip"]').tooltip()
  });
  $(document).ready(function() {
    ezoom.onInit($('#imgDiv img'), {
      hideControlBtn: false,
      onClose: function(result) {
        console.log(result);
      },
      onRotate: function(result) {
        console.log(result);
      },
    });
  });

  function approval(string="") {
    $("#approvalRes").val(string);
    $(".hide-approval-form").removeClass('hide');
    $(".hide-approval-form").addClass('show');
  }
  $("#approvalRes").click(function() {
      var sub       = $("#approvalRes").val();
      var msg       = $("#message").val();
      var invoiceId = $("#invoiceId").val();
      if(msg == "") {
        $('#message').css("border","2px solid #ec1313");
        $('#validationError').html("Please write comment.");
        $('#message').focus();
        return false;
      } else {
        $.ajax({
            url:"direct_sales_function.php",
            data:{sub:sub,msg:msg,invoiceId:invoiceId},
            type:'POST',
            success:function(response) {
              console.log(response);
              window.location.href = "additional_invoice.php";
            }
        });
      } 
    });
</script>