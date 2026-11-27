<?php include("../../../config.php"); ?>
<?php include("operator_validation_ajax.php"); ?>

<title>Operator Payment : Suryam Group</title>

<div class="row">
  <div class="col-lg-12">
    <div class="well well-sm text-center" id="setmsg" style="background-color:#6fb4e0; color:#fff; display:none"></div>
  </div>
</div>

  <form method="post" id="frm">

    <div class="row" style="margin-top: 10px;">

      <center><h5 style="text-decoration: underline; font-weight: bold; color: #37909e;">Operator Payment Details</h5></center>

      <div class="col-lg-12">

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="prjnm">Project Name</label>

            <select class="form-control select2" name="prjnm" id="prjnm">
              <option value="">--Select Project--</option>
              <?php
              $sql = "SELECT p.id,p.pname,p.ptype_org FROM prj_project p INNER JOIN prj_optr_rate o ON p.id = o.projectid WHERE p.status='1' AND o.status = '1' AND o.aprvstatus = '2' Group BY p.id";
              $gtpnm = mysqli_query($con, $sql);

              while($fthpnm = mysqli_fetch_object($gtpnm)){
                echo "<option value='$fthpnm->id' data-org='$fthpnm->ptype_org'> $fthpnm->pname </option>";
              }?>
            </select>
            <input type="hidden" value="" name="orgn_id" id="orgn_id">
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errorprjctnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="prjctnmmsg">Please select Project Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="sub project name">Sub Project</label>
            <select class="form-control select2" name="subprjnm" id="subprjnm">
              <option value="">--Select Subproject--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errorsprjctnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="sprjctnmmsg">Please select Sub Project Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="statename">State</label>
            <select class="form-control select2" name="selstate" id="selstate">
              <option value="">--Select State--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errorstnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="stmsg">Please select State Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="dist">District</label>
            <select class="form-control select2" name="seldistrict" id="seldistrict">
              <option value="">--Select District--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errordistnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="distmsg">Please select District Name</strong>
          </div>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="block">Block</label>
            <select class="form-control select2" name="selblock" id="selblock">
              <option value="">--Select Block--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="errorblknm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="blkmsg">Please select Block Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="gp">GP</label>
            <select class="form-control select2" name="selgp" id="selgp">
              <option value="">--Select GP--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="errorgpnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="gpmsg">Please select Grampanchayat Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="amtpend">No of Month Request</label>
            <div class="input-group">
                <input type="text" name="textnoofmonth" id="textnoofmonth" class="form-control" pattern="[0-9]+" onKeyPress="if(this.value.length==2) return false;" oninput="this.value=this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');" /> <br/>
            </div>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="errmsg" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="err_msg">Please Enter No of Months</strong>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="errmsgs" style="display:none; color:red;font-size: 12px;">
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="message">Message</label>
            <textarea class="form-control"
            name="optr_msg"
            id="optr_msg" rows="3" required
            placeholder="Operator Payment Message"></textarea>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="optr_err_msg" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="err_optr_msg">Please Enter a Message</strong>
          </div>
        </div>
        
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 text-center" id="optr_table_msg" style="display:none;">
        <strong style="color:red;font-size: 12px;" id="err_table_msg">Please Select any Operator</strong>
      </div>
      <div class="col-lg-12" id="optr_tbl_data">

        <div class="table-responsive">

          <table class="table table-bordered table-condensed">
            <thead>
              <tr class="bg-primary">
                <th class="text-center">Slno</th>
                <th class="text-center"><input type="checkbox" id='allchkbtn' value="All"> All </th>
                <th class="text-center">Optr Name</th>
                <th class="text-center">Contact No</th>
                <th class="text-center">A/C Holder Name</th>
                <th class="text-center">Relationship</th>
                <th class="text-center">Bank Name</th> 
                <th class="text-center">A/C No</th>
                <th class="text-center">IFSC Code</th>
                <th class="text-center">Dist</th>
                <th class="text-center">Block</th>
                <th class="text-center">GP</th>
                <th class="text-center">Village</th>
                <th class="text-center">No of Months Assigned</th>
                <th class="text-center">No of Months Paid</th>
                <th class="text-center">No of Months Pending</th>
                <th class="text-center">Total Amount Paid</th>
                <th class="text-center">Total Requested Month</th>
                <th class="text-center">Rate</th>
                <th class="text-center">Requested Amount</th>
              </tr>
            </thead>
            <tbody id="tbodydata"></tbody>
          </table>

        </div>

      </div>

    </div>

  </form>

<script>
$(document).ready(function() {
  $('.select2').select2();
  $("#optr_tbl_data").hide();

  //Fetching Sub project name according to Project Name

  $("#prjnm").change(function(){

    var orgType = $(this).find(':selected').data('org'); // Get ptype_org from selected option
    $('#orgn_id').val(orgType); // Set value in the input field
    
    $('#tbodydata').empty();

    $("#optr_tbl_data").hide();
    $('#selstate,#seldistrict,#selblock,#selgp').empty();
    $('#selstate').append('<option value=""> --Select State-- </option>');
    $('#seldistrict').append('<option value=""> --Select District-- </option>');
    $('#selblock').append('<option value=""> --Select Block-- </option>');
    $('#selgp').append('<option value=""> --Select GP-- </option>');

    if($("#prjnm").val()!=""){

      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
        type:'GET',
        data:{proj_id:$('#prjnm').val()},
        success:function(response){
          var resp = $.trim(response);
          $("#subprjnm").html(resp);
        }
      });
    }else{
      $('#errorprjctnm').css('display','block');
    }
  });

  $("#subprjnm").change(function(){
  $("#optr_tbl_data").hide();
  if($("#subprjnm").val()!=""){
  var sp_id = $('#subprjnm').val();
  var p_id = $('#prjnm').val();
  
    $.ajax({
      url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
      type:'GET',
      data:{sp_id:sp_id,p_id:p_id},
      success:function(response){
        var resp = $.trim(response);
        $("#selstate").html(resp);
      }
    });
  }else{

  }
  });

  $("#selstate").change(function(){
    $("#optr_tbl_data").hide();
    $('#seldistrict,#selblock,#selgp').empty();
    $('#seldistrict').append('<option value=""> --Select District-- </option>');
    $('#selblock').append('<option value=""> --Select Block-- </option>');
    $('#selgp').append('<option value=""> --Select GP-- </option>');
    var stid = $('#selstate').val();
  if(stid !=""){
    $.ajax({
      url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
      type:'GET',
      data:{stid:stid},
      success:function(response){
        var resp = $.trim(response);
        $("#seldistrict").html(resp);
      }
    });
  }
  });

  $("#seldistrict").change(function(){
    $("#optr_tbl_data").hide();
    $('#selblock,#selgp').empty();
    $('#selblock').append('<option value=""> --Select Block-- </option>');
    $('#selgp').append('<option value=""> --Select GP-- </option>');
    var sttid = $('#selstate').val();
    var distid = $('#seldistrict').val();
  if(sttid !="" && distid !=""){
    $.ajax({
      url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
      type:'GET',
      data:{sttid:sttid,distid:distid},
      success:function(response){
        var resp = $.trim(response);
        $("#selblock").html(resp);
      }
    });
  }
  });

  $("#selblock").change(function(){
    $("#optr_tbl_data").hide();
    $('#selgp').empty();
    $('#selgp').append('<option value=""> --Select GP-- </option>');
    var stt_id = $('#selstate').val();
    var dist_id = $('#seldistrict').val();
    var blkid = $('#selblock').val();
  if(stt_id !="" && dist_id !="" && blkid !=""){
    $.ajax({
      url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
      type:'GET',
      data:{stt_id:stt_id,dist_id:dist_id,blkid:blkid},
      success:function(response){
        var resp = $.trim(response);
        $("#selgp").html(resp);
      }
    });
  }
  });

  $("#selgp").change(function(){
    var project_id = $('#prjnm').val();
    var subp_id = $('#subprjnm').val();
    var state_id = $('#selstate').val();
    var district_id = $('#seldistrict').val();
    var block_id = $('#selblock').val();
    var gramp_id = $('#selgp').val();
    
  if(project_id !="" && subp_id !="" && state_id !=""){
    $.ajax({
      url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
      type:'GET',
      data:{project_id:project_id,
            subp_id:subp_id,
            state_id:state_id,
            district_id:district_id,
            block_id:block_id,
            gramp_id:gramp_id},
      success:function(response){
        $("#optr_tbl_data").show();
        var resp = $.trim(response);
        $("#tbodydata").html(resp);
      }
    });
  }
  });

});

//Form Submit Code.

$("#paysbmt").click(function(e) {

  e.preventDefault();

  var optr_prjnm = $('#prjnm').val();
  if (optr_prjnm == '') {
      $('#prjnm').focus();
      $("#errorprjctnm").show().delay(8000).fadeOut();
  }
  var optr_sprjnm = $('#subprjnm').val();
  if (optr_sprjnm == '') {
      $('#subprjnm').focus();
      $("#errorsprjctnm").show().delay(8000).fadeOut();
  }
  var optr_state = $('#selstate').val();
  if (optr_state == '') {
      $('#selstate').focus();
      $("#errorstnm").show().delay(8000).fadeOut();
  }
  var optr_dist = $('#seldistrict').val();
  if (optr_dist == '') {
      $('#seldistrict').focus();
      $("#errordistnm").show().delay(8000).fadeOut();
  }
  var optr_blk = $('#selblock').val();
  if (optr_blk == '') {
      $('#selblock').focus();
      $("#errorblknm").show().delay(8000).fadeOut();
  }
  var optr_gp = $('#selblock').val();
  if (optr_gp == '') {
      $('#selblock').focus();
      $("#errorgpnm").show().delay(8000).fadeOut();
  }
  var optr_mnths = $('#textnoofmonth').val();
  if (optr_mnths == '') {
      $('#textnoofmonth').focus();
      $("#errmsg").show().delay(8000).fadeOut();
      $('#textnoofmonth').css("border", "1px solid #ec1313");
      return false;
  } else {
      $('#textnoofmonth').css("border", "1px solid");
  }
  var optr_msgs = $('#optr_msg').val();
  if (optr_msgs == '') {
      $('#optr_msg').focus();
      $("#optr_err_msg").show().delay(8000).fadeOut();
      $('#optr_msg').css("border", "1px solid #ec1313");
      return false;
  } else {
      $('#optr_msg').css("border", "1px solid");
  }
  var count = $('input[name="optrcode[]"]:checked').length;
  if (count < 1) {
      $('#optr_').focus();
      $("#optr_table_msg").show().delay(8000).fadeOut();
      return false;
  } else {

      var opidlist = [];
      var opid;
      var opamnt;

      $('input[name="optrcode[]"]:checked').each(function() {
          var $this = $(this);
          //opid = $this.attr("id");
          opid = $this.val();
          var slno = $this.attr("data-id");
          opamnt = parseFloat($('#permonthrate' + slno).val());
          opamnt = opamnt.toFixed(2);
          var acntno = $('#optracntno' + slno).val();
          opidlist.push(opid + "#" + opamnt + "#" + acntno);
      });

      //Setting operator payment request

      var rqstdate = $('#payreqdt').val();
      var rqstby = $('#reqby').val();
      var reqbyid = $('#reqbyid').val();
      var orgn_id = $('#orgn_id').val();
      var projectid = $('#prjnm').val();
      var subprojectid = $('#subprjnm').val();
      var states_id = $('#selstate').val();
      var districts_id = $('#seldistrict').val();
      var blocks_id = $('#selblock').val();
      var grmps_id = $('#selgp').val();
      var rqstamount = $('#nettotamount').val();
      var noofmonth = $('#textnoofmonth').val();
      var empcode = $('#empcode').val();
      var optr_msg = $('#optr_msg').val();

      if ($('#paysbmt').val() == "ADD") {
          var btnval = "ADD";
          var edtid = "000"
      }

      var final_data = {
          request_date: rqstdate,
          request_by: rqstby,
          reqbyid:reqbyid,
          emp_code: empcode,
          orgn_id: orgn_id,
          project_id: projectid,
          subproject_id: subprojectid,
          states_id:states_id,
          districts_id:districts_id,
          blocks_id:blocks_id,
          grmps_id:grmps_id,
          totmonth: noofmonth,
          request_amount: rqstamount,
          opids: opidlist,
          optr_msg: optr_msg,
          btnValue: btnval,
          eid: edtid
      };

      var strdata = JSON.stringify(final_data);
      console.log(strdata);
      $.ajax({
          type: "POST",
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/submit_optr_data.php",
          data: {
              stringDatas: strdata
          },
          success: function(response) {
              if (response == 1) {
                  alert('Data saved successfully.');
                  document.location='<?php echo SITE_URL; ?>/basic/finance/payment/mngmypayreq.php';
              } else {
                  alert('Something Went Wrong. Try again !');
                  location.reload();
              }
              $("#frm").trigger("reset");
              $("#showForm").empty();
              $("#showForm").hide();
          }
      });
  }
});

function setCalculation() {
    $('.rqstmonth').val($('#textnoofmonth').val());

    var netAmount;
    var total = 0;

    $('input[name="optrcode[]"]:checked').each(function() {
        var $this = $(this);
        var slno = $this.attr("data-id");
        var rqstMonth = parseInt($('#rqstmonth' + slno).val());
        var perMonthRate = parseFloat($('#permonthrate' + slno).val());
        var totMonth = parseInt($('#totmonth' + slno).val());
        var pendMonth = parseInt($('#totpendmnth' + slno).val());

        if (rqstMonth > totMonth || rqstMonth > pendMonth) {
            $('#err_msg' + slno).text('Month Exceed');
        } else {
            $('#err_msg' + slno).text('');
            var rqstAmount = (rqstMonth * perMonthRate).toFixed(2);
            $('#rqstamount' + slno).val(rqstAmount);
            total += parseFloat(rqstAmount);
        }
    });

    netAmount = total.toFixed(2);
    $('#nettotamount').val(netAmount);
}

function addOptrAmount(id) {
    var slid = id.replace(/\D+/g, "");
    var textNoOfMonth = $('#textnoofmonth').val();

    if (textNoOfMonth === '') {
        $('#textnoofmonth').focus();
        $('#errmsg').text('Enter no of month');
        $('#optrID' + slid).prop("checked", false);
        return;
    }

    var rqstMonth = parseInt($('#textnoofmonth').val());
    var perMonthRate = parseFloat($('#permonthrate' + slid).val());
    var totMonth = parseInt($('#totmonth' + slid).val());
    var pendMonth = parseInt($('#totpendmnth' + slid).val());

    if ($('#optrID' + slid).prop("checked")) {
        $('#rqstmonth' + slid).val(rqstMonth);
        var rqstAmount = (rqstMonth * perMonthRate).toFixed(2);
        $('#rqstamount' + slid).val(rqstAmount);
        var temp = parseFloat(rqstAmount);
        var prevAmount = parseFloat($('#nettotamount').val());
        var newAmount = (prevAmount + temp).toFixed(2);
        $('#nettotamount').val(newAmount);

        if (rqstMonth > totMonth || rqstMonth > pendMonth) {
            $('#err_msg' + slid).text('Month Exceed');
        } else {
            $('#err_msg' + slid).text('');
        }
    } else {
        var temp = parseFloat($('#rqstamount' + slid).val());
        var prevAmount = parseFloat($('#nettotamount').val());
        var newAmount = (prevAmount - temp).toFixed(2);
        $('#nettotamount').val(newAmount);
        $('#rqstmonth' + slid).val('');
        $('#rqstamount' + slid).val('');
        $('#err_msg' + slid).text('');
    }
}

function updateTotalAmount() {
    var total = 0;

    $('input[name="optrcode[]"]:checked').each(function() {
        var $this = $(this);
        var slno = $this.attr("data-id");
        var rqstMonth = parseInt($('#rqstmonth' + slno).val());
        var perMonthRate = parseFloat($('#permonthrate' + slno).val());
        var rqstAmount = (rqstMonth * perMonthRate).toFixed(2);
        total += parseFloat(rqstAmount);
    });

    var netAmount = total.toFixed(2);
    $('#nettotamount').val(netAmount);
}

// Bind the updateTotalAmount function to the textnoofmonth input change event
$('#textnoofmonth').on('input', function() {
    setCalculation();
});

</script>