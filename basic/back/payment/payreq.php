<?php 
  include("../../config.php"); 
  require_once('../../config.php'); 
  include("payment_ajax.php");
  $type = $_GET['type'];
  ?>
<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>
<style>
.field_mandatory{
  color:red;
}
  </style>
<!-- end -->
<!-- Start of Scripts Form Validation-->
<script type="text/javascript">
    $(document).ready(function(){
      $("#paysbmt").click(function(){
        <?php if($type == 'Vendor'){?>
        var vendornm = $("#vendornm").val();
        var prjnm = $("#prjnm").val();
        var jobodrnum = $("#jobodrnum").val();
        var subprjid = $("#subprjid").val();
        var bmsid = $("#bmsid").val();
        var reqmsg = $("#reqmsg").val();
        <?php }else if($type == 'charity'){?>
        var orgnstn = $("#org_id").val();
        var year = $("#year").val();
        var message = $("#message").val();
        <?php }else if($type == 'Supplier'){ ?>
        var splrnm = $("#splrnm").val();
        var prjctnm = $("#prjctnm").val();
        var po_num = $("#po_num").val();
        var reqmsg = $("#reqmsg").val();
        <?php }else if($type == 'Transporter'){?>
        var orgnstn = $("#orgnstn").val();
        var trnsprtnm = $("#trnsprtnm").val();
        var prjid = $("#prjid").val();
        var plc_from = $("#plc_from").val();
        var place_to = $("#place_to").val();
        var distance = $("#distance").val();
        var material = $("#material").val();
        var mat_weight = $("#mat_weight").val();
        var srvc_typ = $("#srvc_typ").val();
        var lorry_model = $("#lorry_model").val();
        var carry_cap = $("#carry_cap").val();
        var amount = $("#amount").val();
        var adv_cent = $("#adv_cent").val();
        var rqst_amnt = $("#rqst_amnt").val();
        var reqmsg = $("#reqmsg").val();
        <?php }else if($type == 'GST'){ ?>
        var orgnstn = $("#orgnstn").val();
        var statenm = $("#statenm").val();
        var gstin = $("#gstin").val();
        var amnt = $("#amnt").val();
        var fromdt = $("#fromdt").val();
        var todt = $("#todt").val();
        var reqmsg = $("#reqmsg").val();
        <?php }else if($type == 'Withdraw'){ ?>
          var orgnstn = $("#orgnstn").val();
        var drwrnm = $("#drwrnm").val();
        var req_amnt = $("#req_amnt").val();
        var reqmsg = $("#reqmsg").val();
        <?php }else if($type == 'Collection'){ ?>
           var orgnstn = $("#orgnstn").val();
        var dbtr_typ = $("#dbtr_typ").val();
        var client_nm = $("#client_nm").val();
        var rqst_amnt = $("#rqst_amnt").val();
        var reqmsg = $("#reqmsg").val();
        <?php }else if($type == 'Rent'){ ?>
        var org_id = $("#org_id").val();
        var year = $("#year").val();
        var month = $("#month").val();
        var type = $("#type").val();
        var purpose = $("#purpose").val();
        <?php }else if($type == 'Others'){ ?>
        var orgnstn = $("#orgnstn").val();
        var othrhead = $("#othrhead").val();
        var prtclr = $("#prtclr").val();
        var prjid = $("#prjid").val();
        var subprj_id = $("#subprj_id").val();
        var reqst_amt = $("#reqst_amt").val();
        var reqmsg = $("#reqmsg").val(); 
        var res_person= $("#res_person").val();
        var pfr_comp_time= $("#pfr_comp_time").val();
        <?php } ?>
        var numbers = /^[0-9]+\.?[0-9]*$/;
        <?php if($type == 'Vendor'){?>
        if(vendornm =='') {
          $("#vendornmmsg").html("! Pick The Vendor Name");
          $("#errorvendornm").show().delay(6000).fadeOut();
          $('#vendornm').css("border","1px solid #ec1313");
          $('#vendornm').focus();
          return false;
        }else if (prjnm =='') {
          $("#prjnmmsg").html("! Pick A Project Name");
          $("#errorprjnm").show().delay(6000).fadeOut();
          $('#prjnm').css("border","1px solid #ec1313");
          $('#prjnm').focus();
          return false;
        }else if (jobodrnum =='') {
          $("#jobodrnummsg").html("! Pick A Job Order Number"); 
          $("#errorjobodrnum").show().delay(6000).fadeOut();
          $('#jobodrnum').css("border","1px solid #ec1313");
          $('#jobodrnum').focus();
          return false;
        }else if (subprjid =='') {
          $("#subprjidmsg").html("! Pick A Sub Project");
          $("#errorsubprjid").show().delay(6000).fadeOut();
          $('#subprjid').css("border","1px solid #ec1313");
          $('#subprjid').focus();
          return false;
        }else if (bmsid =='') {
          $("#bmsidmsg").html("! Pick A BMS");
          $("#errorbmsid").show().delay(6000).fadeOut();
          $('#bmsid').css("border","1px solid #ec1313");
          $('#bmsid').focus();
          return false;
        }else if (reqmsg =='') {
          $("#req_vendormsg").html("! Message Requerd");
          $("#errorreq_msg").show().delay(6000).fadeOut();
          $('#reqmsg').css("border","1px solid #ec1313");
          $('#reqmsg').focus();
          return false;
        }
        <?php }else if($type == 'charity'){ ?>
          if (orgnstn == '') {
          $("#org_idmsg").html("! Select Organisation");
          $("#errororg_id").show().delay(6000).fadeOut();
          $('#org_id').css("border", "1px solid #ec1313");
          $('#org_id').focus();
          return false;
          } else if (year == '') {
          $("#yearmsg").html("! Select year");
          $("#erroryear").show().delay(6000).fadeOut();
          $('#year').css("border", "1px solid #ec1313");
          $('#year').focus();
          return false;
          }
          else if (message == '') {
          $("#rent_bindmsg").html("Remarks Not to be Blank");
          $("#errorrent_bind").show().delay(6000).fadeOut();
          $('#rent_bind').focus();
          return false
          }
          else if ($('input[type=checkbox]:checked').length == 0) {
          $("#rent_bindmsg").html("! Select One Charity option Atleast");
          $("#errorrent_bind").show().delay(6000).fadeOut();
          $('#rent_bind').focus();
          return false;
          }
          <?php }else if($type == 'Supplier'){  ?>
          if(splrnm =='') {
          $("#splrnmmsg").html("! Please Select The Supplier Name");
          $("#errorsplrnm").show().delay(6000).fadeOut();
          $('#splrnm').css("border","1px solid #ec1313");
          $('#splrnm').focus();
          return false;
        }else if (prjctnm =='') {
          $("#prjctnmmsg").html("! Please Select Project Name");
          $("#errorprjctnm").show().delay(6000).fadeOut();
          $('#prjctnm').css("border","1px solid #ec1313");
          $('#prjctnm').focus();
          return false;
        }else if (po_num =='') {
          $("#po_nummsg").html("! Please Select PO Number");
          $("#errorpo_num").show().delay(6000).fadeOut();
          $('#po_num').css("border","1px solid #ec1313");
          $('#po_num').focus();
          return false;
        }
        <?php }else if($type == 'Transporter'){  ?>
          if(orgnstn =='') {
          $("#orgnstnmsg").html("! Select Organisation");
          $("#errororgnstn").show().delay(6000).fadeOut();
          $('#orgnstn').css("border","1px solid #ec1313");
          $('#orgnstn').focus();
          return false;
        }else if(trnsprtnm =='') {
          $('#trnsprtnm').css("border","1px solid #ec1313");
          $("#tnsmsg").html("! Pick The Transporter Name");
          $("#errortns").show().delay(6000).fadeOut();
          $('#trnsprtnm').focus();
          return false;
        }
        else if (prjid =='') {
          $('#prjid').css("border","2px solid #ec1313");
          $("#tnsmsgp").html("! Pick A Project Name");
          $("#errortnsp").show().delay(6000).fadeOut();
          $('#prjid').focus();
          return false;
        }
        else if (plc_from =='') {
          $('#plc_from').css("border","2px solid #ec1313");
          $("#tnsmsgf").html("! Mention The Source Place Name");
          $("#errortnsf").show().delay(6000).fadeOut();
          $('#plc_from').focus();
          return false;
        }
        else if (place_to =='') {
          $('#place_to').css("border","2px solid #ec1313");
          $("#tnsmsgt").html("! Mention The Destination Place Name");
          $("#errortnst").show().delay(6000).fadeOut();
          $('#place_to').focus();
          return false;
        }
        else if (distance =='') {
          $('#distance').css("border","2px solid #ec1313");
          $("#tnsmsgd").html("! Mention Total Distance");
          $("#errortnsd").show().delay(6000).fadeOut();
          $('#distance').focus();
          return false;
        }
        else if (material =='') {
          $('#material').css("border","2px solid #ec1313");
          $("#tnsmsgm").html("! Mention The Material Name");
          $("#errortnsm").show().delay(6000).fadeOut();
          $('#material').focus();
          return false;
        }
        else if (mat_weight =='') {
          $('#mat_weight').css("border","2px solid #ec1313");
          $("#tnsmsgw").html("! Provide Material Weight");
          $("#errortnw").show().delay(6000).fadeOut();
          $('#mat_weight').focus();
          return false;
        }
        else if (srvc_typ =='') {
          $('#srvc_typ').css("border","2px solid #ec1313");
          $("#tnsmsgser").html("! Select Service Type");
          $("#errortnsser").show().delay(6000).fadeOut();
          $('#srvc_typ').focus();
          return false;
        }
        else if (lorry_model =='') {
          $('#lorry_model').css("border","2px solid #ec1313");
          $("#tnsmsgl").html("! Mention The Lorry Model");
          $("#errortnsl").show().delay(6000).fadeOut();
          $('#lorry_model').focus();
          return false;
        }
        else if (carry_cap =='') {
          $('#carry_cap').css("border","2px solid #ec1313");
          $("#tnsmsgc").html("! Mention The Lorry Carrying Capacity");
          $("#errortnsc").show().delay(6000).fadeOut();
          $('#carry_cap').focus();
          return false;
        }
        else if (amount =='') {
          $('#amount').css("border","2px solid #ec1313");
          $("#tnsmsga").html("! Mention The Total Amount");
          $("#errortnsa").show().delay(6000).fadeOut();
          $('#amount').focus();
          return false;
        }
        else if (adv_cent =='') {
          $('#adv_cent').css("border","2px solid #ec1313");
          $("#tnsmsgadv").html("! Mention The Advance Percentage");
          $("#errortnsadv").show().delay(6000).fadeOut();
          $('#adv_cent').focus();
          return false;
        }
        else if (rqst_amnt =='') {
          $('#rqst_amnt').css("border","2px solid #ec1313");
          $("#tnsmsgr").html("! Mention The Request Amount");
          $("#errortnsr").show().delay(6000).fadeOut();
          $('#rqst_amnt').focus();
          return false;
        }
        else if (reqmsg =='') {
          $('#reqmsg').css("border","2px solid #ec1313");
          $("#tnsmsgmsg").html("! Mention The Message");
          $("#errortnsmsg").show().delay(6000).fadeOut();
          $('#reqmsg').focus();
          return false;
        }
          <?php }else if($type == 'GST'){ ?>
          if(orgnstn =='') {
          $("#orgnstnmsg").html("! Select Organisation");
          $("#errororgnstn").show().delay(6000).fadeOut();
          $('#orgnstn').css("border","1px solid #ec1313");
          $('#orgnstn').focus();
          return false;
        }else if(statenm =='') {
          $("#statenmmsg").html("! Select State");
          $("#errorstatenm").show().delay(6000).fadeOut();
          $('#statenm').css("border","1px solid #ec1313");
          $('#statenm').focus();
          return false;
        }else if(gstin =='') {
          $("#gstinmsg").html("! GST Can't Be Blank");
          $("#errorgstin").show().delay(6000).fadeOut();
          $('#gstin').css("border","1px solid #ec1313");
          $('#gstin').focus();
          return false;
        }else if(amnt =='') {
          $("#amntmsg").html("! Provide The Final Request Amount");
          $("#erroramnt").show().delay(6000).fadeOut();
          $('#amnt').css("border","1px solid #ec1313");
          $('#amnt').focus();
          return false;
        }else if(fromdt =='') {
          $("#fromdtmsg").html("! Pick The From Date");
          $("#errorfromdt").show().delay(6000).fadeOut();
          $('#fromdt').css("border","1px solid #ec1313");
          $('#fromdt').focus();
          return false;
        }else if(todt =='') {
          $("#todtmsg").html("! Pick The To Date");
          $("#errortodt").show().delay(6000).fadeOut();
          $('#todt').css("border","1px solid #ec1313");
          $('#todt').focus();
          return false;
        }else if(Date.parse(fromdt) > Date.parse(todt)){
            $("#todtmsg").html("! To Date Should be greater than Form Date");
            $("#errortodt").show().delay(6000).fadeOut();
            $('#todt').css("border","1px solid #ec1313");
            $('#todt').focus();
            return false;
        }else if(reqmsg =='') {
          $("#reqmsgmsg").html("! Please enter Reqquest Message");
          $("#errorreqmsg").show().delay(6000).fadeOut();
          $('#reqmsg').css("border","1px solid #ec1313");
          $('#reqmsg').focus();
          return false;
        }
          <?php }else if($type == 'Withdraw'){ ?>
          if(orgnstn =='') {
          $("#orgnstnmsg").html("! Select Organisation");
          $("#errororgnstn").show().delay(6000).fadeOut();
          $('#orgnstn').css("border","1px solid #ec1313");
          $('#orgnstn').focus();
          return false;
        }else if(drwrnm =='') {
          $("#reqmsgwn").html("! Select Owner's Name");
          $("#errorreqwn").show().delay(6000).fadeOut();
          $('#drwrnm').css("border","1px solid #ec1313");
          $('#drwrnm').focus();
          return false;
        }else if(req_amnt =='') {
          $("#reqmsgwa").html("! Kindly Provide Request Amount");
          $("#errorreqwa").show().delay(6000).fadeOut();
          $('#req_amnt').css("border","1px solid #ec1313");
          $('#req_amnt').focus();
          return false;
        }else if(reqmsg =='') {
          $("#reqmsgwmsg").html("! Message Con't Be Blank");
          $("#errorreqwmsg").show().delay(6000).fadeOut();
          $('#reqmsg').css("border","1px solid #ec1313");
          $('#reqmsg').focus();
          return false;
        }
        <?php }else if($type == 'Collection'){ ?>
          if (orgnstn == '') {
          $("#org_idmsg").html("! Select Organisation");
          $("#errororg_id").show().delay(6000).fadeOut();
          $('#org_id').css("border", "1px solid #ec1313");
          $('#org_id').focus();
          return false;
          } else if(dbtr_typ =='') {
          $("#dbtr_typmsg").html("! Select Debtor Type");
          $("#errordbtr_typ").show().delay(6000).fadeOut();
          $('#dbtr_typ').css("border","1px solid #ec1313");
          $('#dbtr_typ').focus();
          return false;
        }else if(client_nm =='') {
          $("#client_nmmsg").html("! Select Client Name");
          $("#errorclient_nm").show().delay(6000).fadeOut();
          $('#client_nm').css("border","1px solid #ec1313");
          $('#client_nm').focus();
          return false;
        }else if (rqst_amnt =='') {
          $("#rqst_amntmsg").html("! Provide Request Amount");
          $("#errorrqst_amnt").show().delay(6000).fadeOut();
          $('#rqst_amnt').css("border","1px solid #ec1313");
          $('#rqst_amnt').focus();
          return false;
        }else if (reqmsg =='') {
          $("#reqmsgmsg").html("! Provide Request Message");
          $("#errorreqmsg").show().delay(6000).fadeOut();
          $('#reqmsg').css("border","1px solid #ec1313");
          $('#reqmsg').focus();
          return false;
        }
        <?php }else if($type == 'Rent'){ ?>
          if(org_id =='') {
          $("#org_idmsg").html("! Select Organisation");
          $("#errororg_id").show().delay(6000).fadeOut();
          $('#org_id').css("border","1px solid #ec1313");
          $('#org_id').focus();
          return false;
        }else if(year =='') {
          $("#yearmsg").html("! Select year");
          $("#erroryear").show().delay(6000).fadeOut();
          $('#year').css("border","1px solid #ec1313");
          $('#year').focus();
          return false;
        }else if (month =='') {
          $("#monthmsg").html("! Select Month");
          $("#errormonth").show().delay(6000).fadeOut();
          $('#month').css("border","1px solid #ec1313");
          $('#month').focus();
          return false;
        }else if (type =='') {
          $("#typemsg").html("! Select Type");
          $("#errortype").show().delay(6000).fadeOut();
          $('#type').css("border","1px solid #ec1313");
          $('#type').focus();
          return false;
        }else if (purpose =='') {
          $("#purposemsg").html("! Select Purpose");
          $("#errorpurpose").show().delay(6000).fadeOut();
          $('#purpose').css("border","1px solid #ec1313");
          $('#purpose').focus();
          return false;
        }else if($('input[type=checkbox]:checked').length == 0){
          $("#rent_bindmsg").html("! Select One Rent option Atleast");
          $("#errorrent_bind").show().delay(6000).fadeOut();
          $('#rent_bind').focus();
          return false;
        }
        <?php }else if($type == 'Others'){ ?>
          if(orgnstn==""){
            $("#orgnstnmsg").html("! Select Organisation");
            $("#errororgnstn").show().delay(2000).fadeOut();
            $('select[name="orgnstn"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
            $('#orgnstn').focus();
            return false;
          }
          else if(othrhead =='') {
            $("#othrheadmsg").html("! Please Select Head");
            $("#errorothrhead").show().delay(2000).fadeOut();
            $('select[name="othrhead"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
            $('#othrhead').focus();
            return false;
          }else if (prtclr =='') {
            $("#prtclrmsg").html("! Select The Particular Name");
            $("#errorprtclr").show().delay(2000).fadeOut();
            $('select[name="prtclr"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
            $('#prtclr').focus();
            return false;
          }else if (prjid =='') {
            $("#prjidmsg").html("! Select The Project Name");
            $("#errorprjid").show().delay(2000).fadeOut();
            $('select[name="prjid"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
            $('#prjid').focus();
            return false;
          }else if (subprj_id =='') {
            $("#subprj_idmsg").html("! Select The Sub Projects");
            $("#errorsubprj_id").show().delay(2000).fadeOut();
            $('#subprj_id').css("border","1px solid #ec1313");
            $('#subprj_id').focus();
            return false;
          }else if (reqst_amt =='') {
            $("#reqst_amtmsg").html("! Enter Request Amount");
            $("#errorreqst_amt").show().delay(2000).fadeOut();
            $('#reqst_amt').css("border","1px solid #ec1313");
            $('#reqst_amt').focus();
            return false;
          } 
          if (res_person == '') {
              $('select[name="res_person"]').select2('focus');
              $('select[name="res_person"]').select2('open');
              $("#errorreqst_per").show().delay(8000).fadeOut();
              $('select[name="res_person"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
              $("#reqst_permsg").html("! Select PFR Responsible Person");
              return false;
          }else if(pfr_comp_time== ''){
            $("#reqst_pfrcomptime").html("! Please Select PFR Completion Date");
            $("#errorreqst_pfrcomptime").show().delay(2000).fadeOut();
            $('#pfr_comp_time').css("border","1px solid #ec1313");
            $('#pfr_comp_time').focus();
            return false;
          }else if (reqmsg =='') {
            $("#reqmsgmsg").html("! Enter Request Message");
            $("#errorreqmsg").show().delay(2000).fadeOut();
            $('#reqmsg').css("border","1px solid #ec1313");
            $('#reqmsg').focus();
            return false;
          }
          <?php } ?>
        else {
          return true;
        }
      });
    });
</script>
 <script>
      $(document).ready(function() {
        $('.select2').select2();
      });
  </script>
<?php
  if($type == 'Vendor'){
    if(isset($_GET['prid'])) // Fetch query 
    {
      $prid = $_GET['prid'];
      $fthvndr = mysqli_query($con,"SELECT * FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
      $vrow = mysqli_fetch_object($fthvndr);
    }
    if(isset($_GET['prid'])) { ?>
    <script>
      $(document).ready(function(){
        showSbPrj();
      });
    </script>
<?php } ?>
  <div class="row mt-2">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
     <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Vendor Payment Details</h4>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="vendornm">Vendor Name <span class="field_mandatory">*</span></label>
        <select class="form-control select2" name="vendornm" id="vendornm" onchange="creditdebitfunction($(this).val(),'Vendor')";>
           <?php
              if (isset($_GET['prid'])) {
                $vndrid = $vrow->vendornm;
                $gtvnm = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$vndrid'");
                $fthvnm = mysqli_fetch_object($gtvnm);
              
                echo "<option value='".$vrow->vendornm."'>".$fthvnm->vendor_name."</option>";
              }
              ?>
           <option value="">--- Select Vendor Name ---</option>
           <?php
              $vndrqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` asc");
              while ($fthvndr = mysqli_fetch_object($vndrqr)) {
                echo "<option value='".$fthvndr->id."'>".$fthvndr->vendor_name."</option>";
              }
              ?>
        </select>
        <div class="col-md-12" id="errorvendornm" style="display:none;" align="center">
           <strong style="color:red;font-size: 10px;" id="vendornmmsg"></strong>
        </div>
     </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="crlimit">Credit Limit</label>
        <div class="input-group">
           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
           <input type="text" name="crlimit" id="crlimit" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $vrow->crlimit; } ?>" readonly>
        </div>
     </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="dtcrbal">Debit/Credit Balance</label>
        <div class="input-group">
           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
           <!-- <input type="text" name="dtcrbal" id="dtcrbal" class="form-control" placeholder="9999.99" value="<?php //if (isset($_GET['prid'])) { echo $vrow->dtcrbal; } ?>" readonly> -->
           <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $vrow->dtcrbal; } ?>" readonly onclick="showsupplierdetails('Vendor')">
        </div>
     </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="prjnm">Project Name <span class="field_mandatory">*</span></label>
        <select class="form-control select2" name="prjnm" id="prjnm">
           <?php
              if (isset($_GET['prid'])) {
                $prjid = $vrow->prjnm;
                $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
                $fthpnm = mysqli_fetch_object($gtpnm);
              
                echo "<option value='".$vrow->prjnm."'>".$fthpnm->pname."</option>";
              }
              ?>
           <option value="">--- Select Project ---</option>
        </select>
        <div class="col-md-12" id="errorprjnm" style="display:none;" align="center">
           <strong style="color:red;font-size: 10px;" id="prjnmmsg"></strong>
        </div>
     </div>
  </div>
  <div id="getdetails" class="getdetails"></div>
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="jobodrnum">Job Order Number <span class="field_mandatory">*</span></label>
        <select class="form-control select2" name="jobodrnum" id="jobodrnum">
           <?php
              if (isset($_GET['prid'])) {
                echo "<option value='".$vrow->jobodrnum."'>".$vrow->jobodrnum."</option>";
              }
              ?>
           <option value="">--- Select Job Order ---</option>
        </select>
        <div class="col-md-12" id="errorjobodrnum" style="display:none;" align="center">
           <strong style="color:red;font-size: 10px;" id="jobodrnummsg"></strong>
        </div>
     </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="jobodrval">Job Order Value</label>
        <div class="input-group">
           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
           <input type="text" class="form-control" name="jobodrval" id="jobodrval" value="<?php if (isset($_GET['prid'])) { echo $vrow->jobodrval; } ?>" placeholder="Job Order Amount" readonly>
        </div>
     </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="workval">Work Value</label>
        <div class="input-group">
           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
           <input type="text" name="workval" id="workval" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $vrow->workval; } ?>" readonly>
        </div>
     </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="invcval">Invoice Value</label>
        <div class="input-group">
           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
           <input type="text" name="invcval" id="invcval" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $vrow->invcval; } ?>" readonly>
        </div>
     </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="paidamt">Amount Paid</label>
        <div class="input-group">
           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
           <input type="text" name="paidamt" id="paidamt" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $vrow->paidamt; } ?>" placeholder="9999.99" readonly>
        </div>
     </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
     <div class="form-group">
        <label for="amtpend">Amount Pending</label>
        <div class="input-group">
           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
           <input type="text" name="amtpend" id="amtpend" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $vrow->amtpend; } ?>" placeholder="9999.99" readonly>
        </div>
     </div>
  </div>
  <div id="showSubPrj"></div>
  <!-- modal type -->
  <div class="modal fade" id="myModal" role="dialog">
     <div class="modal-dialog modal-lg">
        <div class="modal-content">
           <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Vendor Details</h4>
           </div>
           <div class="modal-body" style="padding-top:0px;">
              <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
                 <div class="panel-body" id="showledgerstmtdiv">
                    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                       <thead>
                          <tr class="warning">
                             <td colspan="4">
                                <strong>Vendor Name : </strong><span id="requester_name"><span><br>
                                <strong>Organisation : </strong>ALL             
                             </td>
                             <td colspan="3">
                                <strong>Opening Balance : </strong>₹<span id="opening_balance"><span>             
                             </td>
                          </tr>
                          <tr class="info">
                             <th style="text-align: left;">S/N</th>
                             <th style="text-align: left;">Created Date</th>
                             <th style="text-align:left;">Invoice No</th>
                             <th style="text-align: left;">Organisation</th>
                             <th style="text-align: left;">Dr.</th>
                             <th style="text-align: left;">Cr.</th>
                          </tr>
                       </thead>
                       <tbody id="tabledetails">
                       </tbody>
                    </table>
                 </div>
              </div>
           </div>
           <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
           </div>
        </div>
     </div>
  </div>
<?php }else if($type == 'charity'){ ?>
  <center>
     <h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Charity Payment Details</h4>
  </center>
  <div class="col-lg-12">
     <div class="col-lg-4">
        <div class="form-group">
           <label for="org_id">Name of Person/Organization<span style="color:red">*</span></label>
           <select name="org_id[]" class="form-control rentdetails" id="org_id">
              <?php if (isset($_GET['prid'])) {
                 echo "<option value='" . $srow->org_id . "'>" . $srow->organisation . "</option>";
                 
                 
                 
                 }
                 if (!isset($_GET['prid'])) { ?>
              <option value="">--Select--</option>
              <?php $orgn = mysqli_query($con, "SELECT p.*
                 FROM   prj_creditor p, fin_charity_details od
                 WHERE p.group_subtype='109' AND p.cred_status = '1' AND p.id = od.creditor_id AND od.status = 1 AND od.charity_type = 1 AND NOT EXISTS (SELECT * FROM fin_payment_request_charity ch WHERE od.creditor_id = ch.org_id);");
                 
                 while ($roworg = mysqli_fetch_object($orgn)) {
                 
                 echo "<option value='" . $roworg->id . "'>" . $roworg->companynm . "</option>";
                 
                 }
                 } ?>
           </select>
           <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
              <strong style="color:red;font-size: 12px;" id="org_idmsg"></strong>
           </div>
        </div>
     </div>
     <div class="col-lg-4">
        <label for="year">Select Date<span style="color:red">*</span></label>
        <input type="date" class="form-control rentdetails" name="year" id="year" disabled="">
        </select>
        <div class="col-md-12" id="erroryear" style="display:none;" align="center">
           <strong style="color:red;font-size: 12px;" id="yearmsg"></strong>
        </div>
     </div>
     <div class="col-md-12" id="errorrent_bind" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="rent_bindmsg"></strong>
     </div>
     </br></br>
     <div class="col-lg-12" id="rent_bind"></div>
  </div>
<?php }else if($type == 'Supplier'){?>
  <div class="row mt-2">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Supplier Payment Details</h4>
     </div>
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="splrnm">Supplier Name <span class="field_mandatory">*</span></label>
              <select class="form-control select2" name="splrnm" id="splrnm">
                 <?php
                    if (isset($_GET['prid'])) {
                      $splid = $srow->splrnm;
                      $gtsplm = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$splid' ORDER BY `supplier_name` ASC");
                      $fthsplm = mysqli_fetch_object($gtsplm);
                    
                      echo "<option value='".$fthsplm->id."'>".$fthsplm->supplier_name."</option>";
                    }
                    ?>
                 <option value="">--- Supplier Name ---</option>
                 <?php
                    $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
                    while ($fthsplr = mysqli_fetch_object($splrqr)) {
                      echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
                    }
                    ?>
              </select>
           </div>
           <div class="col-md-12" id="errorsplrnm" style="display:none;" align="center">
              <strong style="color:red;font-size: 10px;" id="splrnmmsg"></strong>
           </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="dcbal">Debit/Credit Balance</label>
              <div class="input-group">
                 <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                 <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php if(isset($_GET['prid'])) { echo $srow->dcbal; } ?>" placeholder="" autocomplete="off" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="crlim">Credit Limit</label>
              <div class="input-group">
                 <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                 <input type="text" class="form-control" name="crlim" id="crlim" value="<?php if(isset($_GET['prid'])) { echo $srow->crlim; } ?>" placeholder="" autocomplete="off" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="prjctnm">Project Name <span class="field_mandatory">*</span></label>
              <select class="form-control select2" name="prjctnm" id="prjctnm">
                 <?php
                    if (isset($_GET['prid'])) {
                      $prjid = $srow->prjctnm;
                      $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
                      $fthpnm = mysqli_fetch_object($gtpnm);
                    
                      echo "<option value='".$srow->prjctnm."'>".$fthpnm->pname."</option>";
                    }
                    ?>
                 <option value="">--- Select Project ---</option>
              </select>
           </div>
           <div class="col-md-12" id="errorprjctnm" style="display:none;" align="center">
              <strong style="color:red;font-size: 10px;" id="prjctnmmsg"></strong>
           </div>
        </div>
        <div id="getdetails" class="getdetails"></div>
     </div>
     <div class="clearfix"></div>
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="po_num">PO Number <span class="field_mandatory">*</span></label>
              <select class="form-control select2" name="po_num" id="po_num">
                 <?php 
                    if (isset($_GET['prid'])) {
                      echo "<option value='".$srow->po_num."'>".$srow->po_num."</option>";
                    }
                    ?>
                 <option value="">--- Purchase Order ---</option>
              </select>
           </div>
           <div class="col-md-12" id="errorpo_num" style="display:none;" align="center">
              <strong style="color:red;font-size: 10px;" id="po_nummsg"></strong>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="podt">organisation Name</label>
              <input type="text" name="organname" id="organname" class="form-control" value="<?php if(isset($_GET['prid'])) { echo $srow->organname; } ?>" readonly>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="podt">PO Date</label>
              <input type="text" name="podt" id="podt" class="form-control" value="<?php if(isset($_GET['prid'])) { echo $srow->podt; } ?>" placeholder="yyyy-mm-dd" readonly>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="poamt">PO Amount</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="poamt" id="poamt" value="<?php if(isset($_GET['prid'])) { echo $srow->poamt; } ?>" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="trnsprtamt">Transportation Amount</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="trnsprtamt" id="trnsprtamt" value="<?php if(isset($_GET['prid'])) { echo $srow->trnsprtamt; } ?>" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="inspcamt">Inspection Amount</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="inspcamt" id="inspcamt" value="<?php if(isset($_GET['prid'])) { echo $srow->inspcamt; } ?>" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-lg-12" id="prDtls"></div>
     </div>
  </div>
<?php }else if($type == 'Transporter'){         
  if(isset($_GET['prid'])) // Fetch query 
      {
        $prid = $_GET['prid'];
        $fthtrns = mysqli_query($con,"SELECT * FROM `fin_payment_request_transporter` WHERE `payreq_id`='$prid'");
        $trow = mysqli_fetch_object($fthtrns);
      }
  ?>
  <div class="row mt-2">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
       <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Transporter Payment Details</h4>
    </div>

    <div class="form-row">
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="orgnstn">Organisation <span style="color:red">*</span></label>
        <select class="form-control select2" name="orgnstn" id="orgnstn">
          <?php
            if (isset($_GET['prid'])) {
              $orgid = $gstrow->orgnstn;
              $gtorgnm = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
              $fthorgnm = mysqli_fetch_object($gtorgnm);

              echo "<option value='".$fthorgnm->id."'>".$fthorgnm->organisation."</option>";
            }
          ?>
          <option value="">--- Select Organisation ---</option>
          <?php
            $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
            while ($fthorg = mysqli_fetch_object($orgqr)) {
              echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
            }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errororgnstn" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="orgnstnmsg"></span>
      </div>
    </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="trnsprtnm">Transporter Name <span style="color:red">*</span></label>
          <select class="form-control select2" name="trnsprtnm" id="trnsprtnm">
            <?php
              if (isset($_GET['prid'])) {
                $trnsprtid = $trow->trnsprtnm;
                $gttnm = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `id`='$trnsprtid'");
                $fthtnm = mysqli_fetch_object($gttnm);

                echo "<option value='".$trow->trnsprtnm."'>".$fthtnm->transport_name."</option>";
              }
            ?>
            <option value="">--- Select Transporter Name ---</option>
            <?php
              $vndrqr = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `status`='1' ORDER BY `transport_name` ASC");
              while ($fthvndr = mysqli_fetch_object($vndrqr)) {
                echo "<option value='".$fthvndr->id."'>".$fthvndr->transport_name."</option>";
              }
            ?>
          </select>
        </div>
        <div class="col-md-12" id="errortns" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsg"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="cr_lmt">Credit Limit</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" name="cr_lmt" id="cr_lmt" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $trow->cr_lmt; } ?>" readonly>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="dt_cr_bal">Debit/Credit Balance</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $trow->dt_cr_bal; } ?>" readonly>
          </div>
        </div>
      </div>
    </div>
    <div class="clearfix"></div>
    <div id="getdetails" class="getdetails"></div>
    <div class="form-row">
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="prjid">Project Name <span style="color:red">*</span></label>
          <select class="form-control select2" name="prjid" id="prjid">
          <?php
            if (isset($_GET['prid'])) {
              $prjid = $trow->prjid;
              $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
              $fthpnm = mysqli_fetch_object($gtpnm);

              echo "<option value='".$trow->prjid."'>".$fthpnm->pname."</option>";
            }
          ?>
            <option value="">--- Select Project ---</option>
          <?php
            $prjqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1'");
            while ($prjnm = mysqli_fetch_object($prjqr)) {
              echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
            }
          ?>
          </select>
        </div>
        <div class="col-md-12" id="errortnsp" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgp"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="subprj_id">Sub Project Name </label>
          <select class="form-control select2" name="subprj_id" id="subprj_id">
          <?php
            if (isset($_GET['prid'])) {
              $spid = $trow->subprj_id;
              $spqr = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spid'");
              $sprjnm = mysqli_fetch_object($spqr);
              echo "<option value='".$trow->subprj_id."'>".$sprjnm->spname."</option>";
            }
          ?>
            <option value="">--- Select Sub Project ---</option>
          </select>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="bms_id">Billing Milestone </label>
          <select class="form-control select2" name="bms_id" id="bms_id">
          <?php
            if (isset($_GET['prid'])) {
              $bmsid = $trow->bms_id;
              $blmsqr = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bmsid'");
              $bmsnm = mysqli_fetch_object($blmsqr);
              echo "<option value='".$trow->bms_id."'>".$bmsnm->sub_bms."</option>";
            }
          ?>
            <option value="">--- Select BMS ---</option>
          </select>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="po_no">PO Number </label>
          <select class="form-control select2" name="po_no" id="po_no">
          <?php
            if (isset($_GET['prid'])) {
              $poid = $trow->po_no;
              $po_qr = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`='$poid'");
              $ponm = mysqli_fetch_object($po_qr);
              echo "<option value='".$trow->po_no."'>".$ponm->po_no."</option>";
            }
          ?>
            <option value="">--- Select PO Number ---</option>
          </select>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="plc_from">Place From <span style="color:red">*</span></label>
          <input type="text" name="plc_from" id="plc_from" class="form-control" placeholder="Source Place" value="<?php if (isset($_GET['prid'])) { echo $trow->plc_from; } ?>" autocomplete="off">
        </div>
        <div class="col-md-12" id="errortnsf" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgf"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="place_to">Place To <span style="color:red">*</span></label>
          <input type="text" name="place_to" id="place_to" class="form-control" placeholder="Destination Place" value="<?php if (isset($_GET['prid'])) { echo $trow->place_to; } ?>" autocomplete="off">
        </div>
        <div class="col-md-12" id="errortnst" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgt"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="distance">Distance <span style="color:red">*</span></label>
          <div class="input-group">
            <input type="text" name="distance" id="distance" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->distance; } ?>" placeholder="99.99" autocomplete="off" onkeyup="calc()">
            <span class="input-group-addon" style="font-weight: bold;">kms</span>
          </div>
          <div class="col-md-12" id="errortnsd" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgd"></strong>
        </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="material">Material <span style="color:red">*</span></label>
          <input type="text" name="material" id="material" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->material; } ?>" placeholder="Material Name" autocomplete="off">
        </div>
        <div class="col-md-12" id="errortnsm" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgm"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="mat_weight">Material Weight <span style="color:red">*</span></label>
          <div class="input-group">
            <input type="text" name="mat_weight" id="mat_weight" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->mat_weight; } ?>" placeholder="Weight in KG" autocomplete="off" onkeyup="calc()">
            <span class="input-group-addon" style="font-weight: bold;">kgs</span>
          </div>
          <div class="col-md-12" id="errortnw" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgw"></strong>
        </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="srvc_typ">Service Type <span style="color:red">*</span></label>
          <select class="form-control select2" name="srvc_typ" id="srvc_typ">
          <?php
            if (isset($_GET['prid'])) {
              echo "<option value='".$trow->srvc_typ."'>".$trow->srvc_typ."</option>";
            }
          ?>
            <option value="">--- Select Type of Service ---</option>
            <option value="Full Truck">Full Truck</option>
            <option value="Part Load">Part Load</option>
            <option value="Sharing">Sharing</option>
          </select>
        </div>
        <div class="col-md-12" id="errortnsser" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgser"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="lorry_model">Lorry Model <span style="color:red">*</span></label>
          <input type="text" name="lorry_model" id="lorry_model" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->lorry_model; } ?>" placeholder="Model Name" autocomplete="off">
        </div>
        <div class="col-md-12" id="errortnsl" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgl"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="dala_type">Dala Type</label>
          <input type="text" name="dala_type" id="dala_type" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->dala_type; } ?>" placeholder="Type of Dala" autocomplete="off">
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="carry_cap">Carrying Capacity <span style="color:red">*</span></label>
          <div class="input-group">
            <input type="text" name="carry_cap" id="carry_cap" class="form-control" autocomplete="off" value="<?php if (isset($_GET['prid'])) { echo $trow->carry_cap; } ?>" placeholder="Carrying Capacity in KG">
            <span class="input-group-addon" style="font-weight: bold;">kgs</span>
          </div>
          <div class="col-md-12" id="errortnsc" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgc"></strong>
        </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="amount">Total Amount <span style="color:red">*</span></label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="amount" id="amount" value="<?php if(isset($_GET['prid'])) { echo $trow->amount; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="calc()">
          </div>
          <div class="col-md-12" id="errortnsa" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsga"></strong>
        </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="rate_per_km">Rate Per KM </label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" name="rate_per_km" id="rate_per_km" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->rate_per_km; } ?>" placeholder="Rate/km" readonly>
            <span class="input-group-addon" style="font-weight: bold;">/km</span>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="rate_per_kg">Rate Per KG </label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" name="rate_per_kg" id="rate_per_kg" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->rate_per_kg; } ?>" placeholder="Rate/kg" readonly>
            <span class="input-group-addon" style="font-weight: bold;">/kg</span>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="adv_cent">Advance Percentage <span style="color:red">*</span></label>
          <div class="input-group">
            <input type="text" name="adv_cent" id="adv_cent" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->adv_cent; } ?>" placeholder="99.99" autocomplete="off" onkeyup="calc()">
            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
          </div>
          <div class="col-md-12" id="errortnsadv" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgadv"></strong>
        </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="adv_amnt">Advance Amount </label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="adv_amnt" id="adv_amnt" value="<?php if(isset($_GET['prid'])) { echo $trow->adv_amnt; } ?>" placeholder="9999.99" readonly>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="final_amnt">Final Amount</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="final_amnt" id="final_amnt" value="<?php if(isset($_GET['prid'])) { echo $trow->final_amnt; } ?>" placeholder="9999.99" readonly>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="rqst_amnt">Request Amount <span class="field_mandatory">*</span></label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="rqst_amnt" id="rqst_amnt" value="<?php if(isset($_GET['prid'])) { echo $trow->rqst_amnt; } ?>" placeholder="9999.99" autocomplete="off">
          </div>
          <div class="col-md-12" id="errortnsr" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgr"></strong>
        </div>
        </div>
      </div>

      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group">
          <label for="reqmsg" style="color: #d78b01;">Message <span class="field_mandatory">*</span></label>
          <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_POST['prid'])) { echo $trow->reqmsg; } ?></textarea>
        </div>
        <div class="col-md-12" id="errortnsmsg" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgmsg"></strong>
        </div>
      </div>
    </div>
  </div>
  <?php }else if($type == 'GST'){ ?>
<div class="row mt-2">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
     <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">GST Payment Details</h4>
  </div>
  <div class="form-row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="orgnstn">Organisation <span style="color:red">*</span></label>
        <select class="form-control select2" name="orgnstn" id="orgnstn" onchange="getGST()">
          <?php
            if (isset($_GET['prid'])) {
              $orgid = $gstrow->orgnstn;
              $gtorgnm = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
              $fthorgnm = mysqli_fetch_object($gtorgnm);

              echo "<option value='".$fthorgnm->id."'>".$fthorgnm->organisation."</option>";
            }
          ?>
          <option value="">--- Select Organisation ---</option>
          <?php
            $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
            while ($fthorg = mysqli_fetch_object($orgqr)) {
              echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
            }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errororgnstn" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="orgnstnmsg"></span>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="statenm">State <span style="color:red">*</span></label>
        <select class="form-control select2" name="statenm" id="statenm" onchange="getGST()">
          <?php
            if (isset($_GET['prid'])) {
              $stateid = $gstrow->statenm;
              $gtsnm = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stateid'");
              $fthsnm = mysqli_fetch_object($gtsnm);

              echo "<option value='".$fthsnm->id."'>".$fthsnm->sname."</option>";
            }
          ?>
          <option value="">--- Select State ---</option>
          <?php
            $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1' ORDER BY `sname` ASC");
            while ($fthstate = mysqli_fetch_object($stateqr)) {
              echo "<option value='".$fthstate->id."'>".$fthstate->sname."</option>";
            }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errorstatenm" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="statenmmsg"></span>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="gstin">GSTIN No</label>
        <input type="text" name="gstin" id="gstin" class="form-control" placeholder="GSTIN" value="<?php if (isset($_GET['prid'])) { echo $gstrow->gstin; } ?>" readonly>
      </div>
      <div class="col-md-12" id="errorgstin" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="gstinmsg"></span>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="amnt">Amount <span style="color:red">*</span></label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="amnt" id="amnt" value="<?php if(isset($_GET['prid'])) { echo $gstrow->amnt; } ?>" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">
        </div>
        <div class="col-md-12" id="erroramnt" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="amntmsg"></span>
        </div>
      </div>
    </div>
  </div>
  <div class="form-row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="fromdt">From Date <span style="color:red">*</span></label>
        <div class='input-group date' id='datetimepicker1'>
          <input type="text" name="fromdt" id="fromdt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['prid'])) { echo $gstrow->fromdt; } ?>" autocomplete="off">
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
        <div class="col-md-12" id="errorfromdt" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="fromdtmsg"></span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="todt">To Date <span style="color:red">*</span></label>
        <div class='input-group date' id='datetimepicker2'>
          <input type="text" name="todt" id="todt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['prid'])) { echo $gstrow->todt; } ?>" autocomplete="off">
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
        <div class="col-md-12" id="errortodt" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="todtmsg"></span>
        </div>
      </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="reqmsg" style="color: #d78b01;">Message <span style="color:red">*</span></label>
        <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="4" style="resize: none;"><?php if (isset($_POST['prqid'])) { echo $gstrow->reqmsg; } ?></textarea>
      </div>
      <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="reqmsgmsg"></span>
      </div>
    </div>
  </div>
</div>
<?php }else if($type == 'Withdraw'){ ?>
  <div class="row mt-2">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
       <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Withdraw Payment Details</h4>
    </div>
  	<div class="form-row">
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="orgnstn">Organisation <span style="color:red">*</span></label>
        <select class="form-control select2" name="orgnstn" id="orgnstn">
          <?php
            if (isset($_GET['prid'])) {
              $orgid = $gstrow->orgnstn;
              $gtorgnm = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
              $fthorgnm = mysqli_fetch_object($gtorgnm);

              echo "<option value='".$fthorgnm->id."'>".$fthorgnm->organisation."</option>";
            }
          ?>
          <option value="">--- Select Organisation ---</option>
          <?php
            $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
            while ($fthorg = mysqli_fetch_object($orgqr)) {
              echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
            }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errororgnstn" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="orgnstnmsg"></span>
      </div>
    </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="drwrnm">Name <span class="field_mandatory">*</span></label>
          <select class="form-control select2" name="drwrnm" id="drwrnm">
            <?php
              if (isset($_GET['prid'])) {
                $onrid = $ownrow->drwrnm;
                $gtonrnm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$onrid'");
                $fthonr = mysqli_fetch_object($gtonrnm);

                echo "<option value='".$fthonr->id."'>".$fthonr->fullname."</option>";
              }
            ?>
            <option value="">--- Select Name ---</option>
            <?php
              $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
              while ($fthemp = mysqli_fetch_object($empqr)) {
                echo "<option value='".$fthemp->id."'>".$fthemp->fullname."</option>";
              }
            ?>
          </select>
        </div>
        <div class="col-md-12" id="errorreqwn" style="display:none;" align="center">
            <span style="color:red;font-size: 12px;" id="reqmsgwn"></span>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="req_amnt">Request Amount <span class="field_mandatory">*</span></label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="req_amnt" id="req_amnt" value="<?php if(isset($_GET['prid'])) { echo $ownrow->req_amnt; } ?>" placeholder="9999.99" autocomplete="off">
          </div>
          <div class="col-md-12" id="errorreqwa" style="display:none;" align="center">
            <span style="color:red;font-size: 12px;" id="reqmsgwa"></span>
        </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="reqmsg" style="color: #d78b01;">Message <span class="field_mandatory">*</span></label>
          <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="4" style="resize: none;"><?php if (isset($_POST['prqid'])) { echo $ownrow->reqmsg; } ?></textarea>
        </div>
        <div class="col-md-12" id="errorreqwmsg" style="display:none;" align="center">
            <span style="color:red;font-size: 12px;" id="reqmsgwmsg"></span>
        </div>
      </div>
    </div>
  </div>
<?php }else if($type == 'Collection'){?>
  <div class="row mt-2">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
       <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Collection Payment Details</h4>
    </div>
  	<div class="form-row">
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="orgnstn">Organisation <span style="color:red">*</span></label>
          <select class="form-control select2" name="orgnstn" id="orgnstn">
            <?php
              if (isset($_GET['prid'])) {
                $orgid = $gstrow->orgnstn;
                $gtorgnm = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
                $fthorgnm = mysqli_fetch_object($gtorgnm);

                echo "<option value='".$fthorgnm->id."'>".$fthorgnm->organisation."</option>";
              }
            ?>
            <option value="">--- Select Organisation ---</option>
            <?php
              $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
              while ($fthorg = mysqli_fetch_object($orgqr)) {
                echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
              }
            ?>
          </select>
        </div>
        <div class="col-md-12" id="errororgnstn" style="display:none;" align="center">
            <span style="color:red;font-size: 12px;" id="orgnstnmsg"></span>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="dbtr_typ">Debtor Type <span style="color:red">*</span></label>
          <select class="form-control select2" name="dbtr_typ" id="dbtr_typ">
            <?php
              if (isset($_GET['prid'])) {
                $dtrid = $clctnrow->dbtr_typ;
                $gtdtrnm = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='$dtrid'");
                $fthdtr = mysqli_fetch_object($gtdtrnm);
                echo "<option value='".$fthdtr->id."'>".$fthdtr->subtypenm."</option>";
              }
            ?>
            <option value="">--- Select Debtor Type ---</option>
            <?php
              $dbtrqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' AND `grptypnm`='5' AND `status`='1'");
              while ($fthdbtr = mysqli_fetch_object($dbtrqr)) {
                echo "<option value='".$fthdbtr->id."'>".$fthdbtr->subtypenm."</option>";
              }
            ?>
          </select>
          <div class="col-md-12" id="errordbtr_typ" style="display:none;" align="center">
              <strong style="color:red;font-size: 12px;" id="dbtr_typmsg"></strong>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="client_nm">Client Name <span style="color:red">*</span></label>
          <select class="form-control client_nm" name="client_nm" id="client_nm">
            <option value="">--- Select Client Name ---</option>
          </select>
        </div>
        <div class="col-md-12" id="errorclient_nm" style="display:none;" align="center">
              <strong style="color:red;font-size: 12px;" id="client_nmmsg"></strong>
          </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="crdtbal">Debit/Credit Balanace</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="crdtbal" id="crdtbal" value="<?php if(isset($_GET['prid'])) { echo $clctnrow->crdtbal; } ?>" placeholder="9999.99" readonly>
          </div>
          <div class="col-md-12" id="errorcrdtbal" style="display:none;" align="center">
              <strong style="color:red;font-size: 12px;" id="crdtbalmsg"></strong>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="shwRAmt" style="display: none;">
        <div class="form-group">
          <label for="rqst_amnt">Request Amount <span style="color:red">*</span></label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="rqst_amnt" id="rqst_amnt" value="<?php if(isset($_GET['prid'])) { echo $clctnrow->rqst_amnt; } ?>" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">
          </div>
          <div class="col-md-12" id="errorrqst_amnt" style="display:none;" align="center">
              <strong style="color:red;font-size: 12px;" id="rqst_amntmsg"></strong>
          </div>
        </div>
      </div>
    </div>
    <div id="getdetails" class="getdetails"></div>
    <div class="clearfix"></div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group">
          <label for="reqmsg" style="color: #d78b01;">Message <span style="color:red">*</span></label>
          <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_POST['prqid'])) { echo $clctnrow->reqmsg; } ?></textarea>
          <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
              <strong style="color:red;font-size: 12px;" id="reqmsgmsg"></strong>
          </div>
        </div>
      </div>

  </div>
<?php }else if($type == 'Rent'){ ?>
  <div class="row mt-2">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Rent Payment Details</h4>
   </div>
   <div class="form-row">
      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="org_id">Organisation <span style="color:red">*</span></label>
            <select name="org_id" class="form-control rentdetails select2" id="org_id">
               <?php if(isset($_GET['prid'])) {
                  echo "<option value='" . $srow->org_id ."'>" . $srow->organisation."</option>";
                  
                      } if(!isset($_GET['prid'])){?>
               <option value="">--Select--</option>
               <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1'");
                  while ($roworg = mysqli_fetch_object($orgn)) { 
                      echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                   } }?>            
            </select>
            <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
               <strong style="color:red;font-size: 12px;" id="org_idmsg"></strong>
            </div>
         </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
         <label for="year">Select Year <span style="color:red">*</span></label>
         <select name="year" class="form-control rentdetails select2" id="year" disabled="">
            <?php if(isset($_GET['prid'])) {
               echo "<option value='" . $srow->year ."'>" . $srow->year."</option>";
               
                   }if(!isset($_GET['prid'])){?>
            <option value="">--Select--</option>
            <script type="text/javascript">
               for (i = new Date().getFullYear(); i > 2000; i--)
                {
                  $('#year').append($('<option />').val(i).html(i));
                }
               
            </script>
            <?php } ?>
         </select>
         <div class="col-md-12" id="erroryear" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="yearmsg"></strong>
         </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
         <label for="month">Select Payment Month <span style="color:red">*</span></label>
         <select name="month" class="form-control rentdetails select2" id="month" disabled="">
            <?php if(isset($_GET['prid'])) {
               $mnth =  $srow->month;
               if($mnth == '01')
               {
               $mn_nm = 'Janaury';
               }
               else if($mnth == '02'){
               $mn_nm = 'February';
               }
               else if($mnth == '03'){
               $mn_nm = 'March';
               }
               else if($mnth == '04'){
               $mn_nm = 'April';
               }
               else if($mnth == '05'){
               $mn_nm = 'May';
               }
               else if($mnth == '06'){
               $mn_nm = 'June';
               }
               else if($mnth == '07'){
               $mn_nm = 'July';
               }
               else if($mnth == '08'){
               $mn_nm = 'August';
               }
               else if($mnth == '09'){
               $mn_nm = 'September';
               }
               else if($mnth == '10'){
               $mn_nm = 'October';
               }
               else if($mnth == '11'){
               $mn_nm = 'November';
               }
               else if($mnth == '12'){
               $mn_nm = 'December';
               }
               echo "<option value='" . $srow->month ."'>" . $mn_nm."</option>";
               
               } if(!isset($_GET['prid'])){?>
            <option value=''>--Select--</option>
            <option value='01'>Janaury</option>
            <option value='02'>February</option>
            <option value='03'>March</option>
            <option value='04'>April</option>
            <option value='05'>May</option>
            <option value='06'>June</option>
            <option value='07'>July</option>
            <option value='08'>August</option>
            <option value='09'>September</option>
            <option value='10'>October</option>
            <option value='11'>November</option>
            <option value='12'>December</option>
            <?php } ?>
         </select>
         <div class="col-md-12" id="errormonth" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="monthmsg"></strong>
         </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="display:none;color:red;font-size: 12px;" id="rent_month_dtls">
         <label for="type">Payment For Rent Period(Month)</label>
         <input class="form-control rentdetails" readonly id="rentmonth" value="" style="color:red;font-size: 12px;font-weight:500;"></input>
         <div class="col-md-12" id="errortype" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="typemsg"></strong>
         </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
         <label for="type">Type <span style="color:red">*</span></label>
         <select name="type" class="form-control rentdetails select2" id="type" disabled="">
            <?php if(isset($_GET['prid'])) {
               echo "<option value='" . $srow->type ."'>" . $srow->type."</option>";
               
                   } if(!isset($_GET['prid'])){?>
            <option value="">---Select---</option>
            <?php $rnt_type = mysqli_query($con,"SELECT DISTINCT `rent_type` FROM `rent_approval` WHERE `status` = '1'");
               while ($typ_ftch = mysqli_fetch_object($rnt_type)) { 
                   echo "<option value='" . $typ_ftch->rent_type ."'>" . $typ_ftch->rent_type."</option>";
                } }?>
         </select>
         <div class="col-md-12" id="errortype" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="typemsg"></strong>
         </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
         <label for="purpose">Purpose <span style="color:red">*</span></label>
         <select name="purpose" class="form-control rentdetails select2" id="purpose" disabled="">
            <?php if(isset($_GET['prid'])) {
               echo "<option value='" . $srow->purpose ."'>" . $srow->purpose."</option>";
               
                   } if(!isset($_GET['prid'])){?>,
            <option value="">---Select---</option>
            <?php $rnt_pr = mysqli_query($con,"SELECT DISTINCT `purpose` FROM `rent_approval` WHERE `status` = '1'");
               while ($pr_ftch = mysqli_fetch_object($rnt_pr)) { 
                   echo "<option value='".$pr_ftch->purpose."'>" .$pr_ftch->purpose."</option>";
                } }?>
         </select>
         <div class="col-md-12" id="errorpurpose" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="purposemsg"></strong>
         </div>
      </div>
   </div>
   <div class="col-md-12 col-lg-12 col-sm-12" id="errorrent_bind" style="display:none;" align="center">
      <strong style="color:red;font-size: 12px;" id="rent_bindmsg"></strong>
   </div>
   </br></br>
   <div class="col-lg-12 col-md-12 col-sm-12" id="rent_bind"></div>
</div>
<?php }else if($type == 'Others'){ ?>
  <!-- Start Others -->
  <div class="row mt-2">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Other Payment Details</h4>
   </div>
   <div class="form-rowrm">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="orgnstn">Organisation <span style="color:red">*</span></label>
        <select class="form-control select2" name="orgnstn" id="orgnstn">
          <?php
            if (isset($_GET['prid'])) {
              $orgid = $gstrow->orgnstn;
              $gtorgnm = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
              $fthorgnm = mysqli_fetch_object($gtorgnm);

              echo "<option value='".$fthorgnm->id."'>".$fthorgnm->organisation."</option>";
            }
          ?>
          <option value="">--- Select Organisation ---</option>
          <?php
            $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
            while ($fthorg = mysqli_fetch_object($orgqr)) {
              echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
            }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errororgnstn" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="orgnstnmsg"></span>
      </div>
    </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="othrhead">Head <span style="color:red">*</span></label>
            <select class="form-control select2" name="othrhead" id="othrhead">
               <?php
                  if (isset($_GET['prid'])) {
                    $hdid = $orow->othrhead;
                    /*$gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");// as per requirement we show all sub type*/
                    /*$gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid' AND `status`='1'");// as per requirement sushant sir 14 feb 23*/
                    $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");
                    $fchhd = mysqli_fetch_object($gethdqr);
                    echo "<option value='".$fchhd->id."'>".$fchhd->subtypenm."</option>";
                  }
                  ?>
               <option value="">-- Select Head --</option>
               <?php
                  /*$getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");// as per requirement we show all sub type*/
                  /*$getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1'");// As per sushant sir 14 feb 2023*/
                  $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");
                  while ($fthhd = mysqli_fetch_object($getheadqr)) {
                    echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";
                  }
                  ?>
            </select>
            <div class="col-md-12" id="errorothrhead" style="display:none;" align="center">
               <strong style="color:red;font-size: 12px;" id="othrheadmsg"></strong>
            </div>
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="prtclr">Payment to be Credit to <span style="color:red">*</span></label>
            <select class="form-control select2" name="prtclr" id="prtclr" required>
               <?php
                  if (isset($_GET['prid'])) {
                    $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$orow->othrhead'");
                    $res = mysqli_fetch_object($sql);
                    $lnkwith=$res->lnkwith;
                    $col_nm=$res->col_nm;
                  
                    $prclrid = $orow->prtclr;
                    $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                    $fthprtclr = mysqli_fetch_object($gtprtclr);
                    echo "<option value='".$fthprtclr->id."'>".$fthprtclr->$col_nm."</option>";
                  }
                  ?>
               <option value="">-- Select Payment to be Credit to --</option>
            </select>
            <div class="col-md-12" id="errorprtclr" style="display:none;" align="center">
               <strong style="color:red;font-size: 12px;" id="prtclrmsg"></strong>
            </div>
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="prjid">Project Name <span style="color:red">*</span></label>
            <select class="form-control select2" name="prjid" id="prjid">
               <?php
                  if (isset($_GET['prid'])) {
                    $prjid = $orow->prjid;
                    $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
                    $fthpnm = mysqli_fetch_object($gtpnm);
                  
                    echo "<option value='".$fthpnm->id."'>".$fthpnm->pname."</option>";
                  }
                  ?>
               <option value="">--- Select Project ---</option>
               <?php
                  $prjqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1'");
                  while ($prjnm = mysqli_fetch_object($prjqr)) {
                    echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
                  }
                  ?>
            </select>
            <div class="col-md-12" id="errorprjid" style="display:none;" align="center">
               <strong style="color:red;font-size: 12px;" id="prjidmsg"></strong>
            </div>
         </div>
      </div>
   </div>
   <div id="getdetails" class="getdetails"></div>
   <div class="clearfix"></div>
   <div class="col-lg-12 col-md-12 col-sm-12 p-0">
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="subprj_id">Sub Project Name <span style="color:red">*</span></label>
            <select class="form-control select2" name="subprj_id" id="subprj_id">
               <?php
                  if (isset($_GET['prid'])) {
                    $spid = $orow->subprj_id;
                    $spqr = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spid'");
                    $sprjnm = mysqli_fetch_object($spqr);
                    echo "<option value='".$sprjnm->id."'>".$sprjnm->spname."</option>";
                  }
                  ?>
               <option value="">--- Select Sub Project ---</option>
            </select>
            <div class="col-md-12" id="errorsubprj_id" style="display:none;" align="center">
               <strong style="color:red;font-size: 12px;" id="subprj_idmsg"></strong>
            </div>
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="reqst_amt">Request Amount<span style="color:red">*</span></label>
            <div class="input-group">
               <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
               <input type="text" class="form-control" name="reqst_amt" id="reqst_amt" value="<?php if(isset($_GET['prid'])) { echo $orow->reqst_amt; } ?>" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">
            </div>
            <div class="col-md-12" id="errorreqst_amt" style="display:none;" align="center">
               <strong style="color:red;font-size: 12px;" id="reqst_amtmsg"></strong>
            </div>
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="res_person">PFR Responsible Person<span style="color:red">*</span></label>
            <div class="form-group">
                <select class="form-control select2" name="res_person" id="res_person"  aria-describedby="basic-addon1" data-toggle="tooltip">
                  <option value="">--- Select Person ---</option>
                    <?php
                    $sql = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND id>0 ORDER BY fullname ASC";
                    $result = mysqli_query($con, $sql);
                    while ($row = mysqli_fetch_object($result)) {
                      echo '<option value="' . $row->id . '">' . $row->fullname . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-12" id="errorreqst_per" style="display:none;" align="center">
               <strong style="color:red;font-size: 12px;" id="reqst_permsg"></strong>
            </div>
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pfr_comp_time">PFR Completetion Date<span style="color:red">*</span></label>
            <div class="form-group">
              <?php $cudate= date('Y-m-d');?>
                <input type="date" class="form-control" name="pfr_comp_time" min="<?php echo $cudate;?>" id="pfr_comp_time">
            </div>
            <div class="col-md-12" id="errorreqst_pfrcomptime" style="display:none;" align="center">
               <strong style="color:red;font-size: 12px;" id="reqst_pfrcomptime"></strong>
            </div>
         </div>
      </div>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 p-0">
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="reqmsg">Attachment <span style="color:red">*</span></label>
            <input type="file" class="form-control files" id="files" accept=".jpg, .jpeg, .jfif, .pjpeg, .pjp, .png" id="files" name="attchfile" multiple>
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="reqmsg">Message/Remarks <span style="color:red">*</span></label>
            <textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"><?php if (isset($_GET['prid'])) { echo $orow->reqmsg; } ?></textarea>
         </div>
         <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="reqmsgmsg"></strong>
         </div>
      </div>
    </div>
</div>
<?php } ?>
         