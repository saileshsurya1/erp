<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

  <?php
  if(isset($_GET['prid']) && isset($_GET['id'])){

    if($_GET['id']=='N'){}

    else{

      $rowid = $_GET['id'];

      $sql = "SELECT * FROM `prj_optr_payrqst` WHERE pay_request_id='$rowid'";

      $getData = mysqli_query($con, $sql);

      $arrData = mysqli_fetch_object($getData);

      $projectid = $arrData->projectid;

      $subprojectid = $arrData->subprojectid;

      $numofmonth = $arrData->noofmonth;
    }
  }?>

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

            <select class="form-control" name="prjnm" id="prjnm">
              <option value="">--Select Project--</option>
              <?php
              $sql = "SELECT * FROM `prj_project` WHERE status='1' ORDER BY pname";
              $gtpnm = mysqli_query($con, $sql);
              while($fthpnm = mysqli_fetch_object($gtpnm)){
                echo "<option value='$fthpnm->id'> $fthpnm->pname </option>";
              }

              # Update Case

              if(isset($_GET['id']) && $_GET['id']!="N"){
                $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE id='$projectid'");
                $fthpnm = mysqli_fetch_object($gtpnm);
                echo "<option value='$fthpnm->id' selected> $fthpnm->pname </option>";
              }?>
            </select>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="sub project name">Sub Project</label>
            <select class="form-control" name="subprjnm" id="subprjnm">
              <?php
              # Update Case

              if(isset($_GET['id']) && $_GET['id']!="N"){
                $gtpnm1 = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE pid='$projectid' AND id='$subprojectid'");
                $fthpnm1 = mysqli_fetch_object($gtpnm1);
                echo "<option value='$fthpnm1->id' selected> $fthpnm1->spname </option>";
              }?>
              <option value="">--Select Subproject--</option>
            </select>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="statename">State</label>
            <select class="form-control" name="selstate" id="selstate" onchange="setState()">
              <option value="">--Select State--</option>
            </select>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="dist">District</label>
            <select class="form-control" name="seldistrict" id="seldistrict" onchange="setDistrict()">
              <option value="">--Select District--</option>
            </select>
          </div>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="block">Block</label>
            <select class="form-control" name="selblock" id="selblock" onchange="setBlock()">
              <option value="">--Select Block--</option>
            </select>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="gp">GP</label>
            <select class="form-control" name="selgp" id="selgp">
              <option value="">--Select GP--</option>
            </select>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="amtpend">No of Month Request</label>

            <div class="input-group">
              <?php
              # Update Case

              if(isset($_GET['id']) && $_GET['id']!="N"){?>
                <input type="text" name="textnoofmonth" id="textnoofmonth" value="<?php echo $numofmonth;?>" class="form-control" pattern="[0-9]+" onKeyPress="if(this.value.length==2) return false;" oninput="this.value=this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');" />
              <?php
              }
              else{?>
                <input type="text" name="textnoofmonth" id="textnoofmonth" class="form-control" pattern="[0-9]+" onKeyPress="if(this.value.length==2) return false;" oninput="this.value=this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');" /> <br/>
              <?php }?>
              <span id='errmsg' class='text-danger'></span>
            </div>

          </div>
        </div>

        <input type="hidden" id="edtid" value="<?php if(isset($_GET['id']) && $_GET['id']!="N"){echo $rowid;}?>" readonly />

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

    $(document).ready(function(){

      $("#optr_tbl_data").hide();

      //Fetching Sub project name according to Project Name

      $("#prjnm").change(function(){

        $('#tbodydata').empty();

        $("#optr_tbl_data").hide();
        $('#selstate,#seldistrict,#selblock,#selgp').empty();
        $('#selstate').append('<option value=""> --Select State-- </option>');
        $('#seldistrict').append('<option value=""> --Select District-- </option>');
        $('#selblock').append('<option value=""> --Select Block-- </option>');
        $('#selgp').append('<option value=""> --Select GP-- </option>');

        if($("#prjnm").val()!=""){

          $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/finance/operator_payment/ajaxprojdetails.php",
            type:'GET',
            data:{proj_id:$('#prjnm').val()},
            success:function(response){
              var resp = $.trim(response);
              $("#subprjnm").html(resp);
            }
          });
        }
      });


      //Fetching State, District, Block, GP according to Project and Sub-Project Name (When Sub-Project Name Change)

      $("#subprjnm").change(function(){

        if($("#prjnm").val()!="" && $("#subprjnm").val()!=""){

          var prjid = $("#prjnm").val();

          var subprjid = $("#subprjnm").val();

          createPayForm(prjid,subprjid);
        }
      });

      //Fetching Operators details when State changed

      $("#selstate").change(function(){

        $('#tbodydata').empty();


        $('#seldistrict,#selblock,#selgp').prop('selectedIndex',0);

        //$('#selblock').prop('selectedIndex',0);

        //$('#selgp').prop('selectedIndex',0);


        var pj = $('#prjnm').val();

        var spj = $('#subprjnm').val();

        var state = $('#selstate').val();

        var str = pj +'#'+ spj +'#'+ 'S'+ state;

        fetchOptrData(str);

      });


      //Fetching Operators details when District changed

      $("#seldistrict").change(function(){

        $('#tbodydata').empty();
        $('#selblock,#selgp').prop('selectedIndex',0);

        var pj = $('#prjnm').val();
        var spj = $('#subprjnm').val();
        var dist = $('#seldistrict').val();
        var str = pj +'#'+ spj +'#'+ 'D'+ dist;

        fetchOptrData(str);
      });


      //Fetching Operators details when Block changed

      $("#selblock").change(function(){

        $('#tbodydata').empty();

        $('#selgp').prop('selectedIndex',0);

        var pj = $('#prjnm').val();

        var spj = $('#subprjnm').val();

        var block = $('#selblock').val();

        var str = pj +'#'+ spj +'#'+ 'B'+ block;

        fetchOptrData(str);

      });


      //Fetching Operators details when GP changed

      $("#selgp").change(function(){

        $('#tbodydata').empty();

        //$('#selstate,#seldistrict,#selblock').prop('selectedIndex',0);

        var pj = $('#prjnm').val();

        var spj = $('#subprjnm').val();

        var gp = $('#selgp').val();

        var str = pj +'#'+ spj +'#'+ 'G'+ gp;

        fetchOptrData(str);

      });


      $('#allchkbtn').change(function(){

        if($("#textnoofmonth").val()==''){

          $('#textnoofmonth').focus();

          $('#errmsg').text('Enter no of month');

          $('#allchkbtn').prop('checked', false);

        }

        if($("#textnoofmonth").val()!=''){

          $('input:checkbox').not(this).prop('checked', this.checked);

          setCalculation();

        }

        if(!$(this).prop("checked")){

          $('input:checkbox').removeAttr('checked');

          $('.rqstmonth').val('');

          $('.rqstamount').val('');

          $('#nettotamount').val(0);

          $('.err_msg').text('');

        }

      });


      $('#textnoofmonth').keyup(function()
      {

        if($('#textnoofmonth').val()=='0'){

          alert('No of Month should be greater than Zero (0)');

          $('#textnoofmonth').focus();

          $('#textnoofmonth').val('');

        }

        else{

          if(!$('#allchkbtn').prop("checked")){

            var temp = 0;

            $('.err_msg').text('');

            $("input:checkbox").each(function()

            {

              var $this = $(this);

              if($this.attr('id')!='allchkbtn'){

                var opid = $this.attr("id");

                //var slid = opid.replace(/\D+/g, "");

                var slid = $this.attr("data-id");

                if($('#optrID'+slid).prop("checked"))

                {

                  $('#rqstmonth'+slid).val($('#textnoofmonth').val());

                  $('#rqstamount'+slid).val(($('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val()).toFixed(2));


                  temp += parseFloat( $('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val() );

                  var newamnt = parseFloat(temp);

                  $('#nettotamount').val(newamnt.toFixed(2));

                  var tot_month = parseInt($('#totmonth'+slid).val());

                  var rqst_month = parseInt($('#rqstmonth'+slid).val());

                  var pend_month = parseInt($('#totpendmnth'+slid).val());

                  if(rqst_month > tot_month){

                    $('#err_msg'+slid).text('Month Exceed');

                  }

                  else if(rqst_month > pend_month){

                    $('#err_msg'+slid).text('Month Exceed');

                  }

                  else{

                    $('#err_msg'+slid).text('');

                  }

                }

              }

            });

          }

          if($('#allchkbtn').prop("checked")){

            var temp = 0;

            $('.err_msg').text('');

            $("input:checkbox").each(function()

            {

              var $this = $(this);

              if($this.attr('id')!='allchkbtn'){

                var opid = $this.attr("id");

                //var slid = opid.replace(/\D+/g, "");

                var slid = $this.attr("data-id");

                if($('#optrID'+slid).prop("checked"))
                {

                  $('#rqstmonth'+slid).val($('#textnoofmonth').val());

                  $('#rqstamount'+slid).val(($('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val()).toFixed(2));


                  temp += parseFloat( $('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val() );

                  var newamnt = parseFloat(temp);

                  $('#nettotamount').val(newamnt.toFixed(2));


                  var tot_month = parseInt($('#totmonth'+slid).val());

                  var rqst_month = parseInt($('#rqstmonth'+slid).val());

                  var pend_month = parseInt($('#totpendmnth'+slid).val());

                  if(rqst_month > tot_month){
                    $('#err_msg'+slid).text('Month Exceed');
                  }

                  else if(rqst_month > pend_month){
                    $('#err_msg'+slid).text('Month Exceed');
                  }

                  else{
                    $('#err_msg'+slid).text('');
                  }
                }

                else{
                  $('#rqstamount'+slid).val(0.00);
                }
              }

            });
          }

          if($("#textnoofmonth").val()!=''){

            $('#errmsg').text('');

            if($('#allchkbtn').prop("checked")){
              setCalculation();
            }

          }

          else{

            $('#textnoofmonth').focus();

            $('#errmsg').text('Enter no of month');
          }
        }
      });

      //Form Submit Code.

      $("#paysbmt").click(function(e){

        e.preventDefault();

        var count = $('input[name="optrcode[]"]:checked').length;

        if(count < 1){

          alert('Select atleast one checkbox');
        }

        else{

          var opidlist = []; var opid; var opamnt;

          $('input[name="optrcode[]"]:checked').each(function(){

            var $this = $(this);

            //opid = $this.attr("id");

            opid = $this.val();

            var slno = $this.attr("data-id");

            opamnt = parseFloat($('#permonthrate'+slno).val());

            opamnt = opamnt.toFixed(2);

            var acntno = $('#optracntno'+slno).val();

            opidlist.push(opid+"#"+opamnt+"#"+acntno);

          });

          //Setting operator payment request

          var rqstdate = $('#payreqdt').val();
          var rqstby = $('#reqby').val();
          var projectid = $('#prjnm').val();
          var subprojectid = $('#subprjnm').val();
          var rqstamount = $('#nettotamount').val();
          var noofmonth = $('#textnoofmonth').val();
          var empcode = $('#empcode').val();

          if($('#paysbmt').val()=="ADD"){
            var btnval = "ADD";
            var edtid = "000"
          }

          if($('#paysbmt').val()=="UPDATE"){
            var btnval = "UPDATE";
            var edtid = $('#edtid').val();
          }

          var final_data ={
                            request_date:rqstdate,
                            request_by:rqstby, 
                            emp_code:empcode,
                            project_id:projectid,
                            subproject_id:subprojectid, 
                            totmonth:noofmonth, 
                            request_amount:rqstamount,
                            opids:opidlist,
                            btnValue:btnval,
                            eid:edtid
                          };

          var strdata = JSON.stringify(final_data);

          //console.log(strdata);

          $.ajax({
            type:"POST",
            url:"<?php echo SITE_URL; ?>/basic/finance/operator_payment/ajax_optr_payment.php",
            data:{stringDatas:strdata},

            success:function(response){

              //console.log(response);

              if(response==1){
                //$('#setmsg').show();

                //$('#setmsg').text('Data saved successfully.');
                alert('Data saved successfully.');
              }

              else{
                //$('#setmsg').show();

                //$('#setmsg').text('Data not saved. Try again !');

                alert('Data not saved. Try again !');
              }

              $("#frm").trigger("reset");
              $("#showForm").empty();
              $("#showForm").hide();
              //$('#setmsg').fadeIn('fast').delay(2500).fadeOut('slow');
            }
          });
        }
      });

      var editid = $('#edtid').val();

      if(editid!=""){
        var prjid = $("#prjnm").val();
        var subprjid = $("#subprjnm").val();
        //createPayForm(prjid,subprjid);
        createUpdateForm(prjid,subprjid,editid);
      }
    });

    //Fetch all the Operators Data shown in Table

    function fetchOptrData(str)
    {
		  $.ajax({
        type:"GET",
        url:"<?php echo SITE_URL; ?>/basic/finance/operator_payment/ajax_optr_payment.php",
        data:{data:str},

        success:function(response){
          $('#tbodydata').html(response);
          $("#optr_tbl_data").show();
          //console.log(response);
        }
      });
    }

    function setCalculation()
    {
      $('.rqstmonth').val($('#textnoofmonth').val());

      //var numberOfChecked = $('input:checkbox:checked').length;

      //var totchecked = numberOfChecked-1;
      var netAmount; var total = 0;

      $('input[name="optrcode[]"]:checked').each(function(){
        var $this = $(this);
        var slno = $this.attr("data-id");
        $('#rqstamount'+slno).val(($('#rqstmonth'+slno).val() * $('#permonthrate'+slno).val()).toFixed(2));

        var tot_month = parseInt($('#totmonth'+slno).val());

        var rqst_month = parseInt($('#rqstmonth'+slno).val());
        var pend_month = parseInt($('#totpendmnth'+slno).val());

        if(rqst_month > tot_month){
          $('#err_msg'+slno).text('Month Exceed');
        }

        else if(rqst_month > pend_month){
          $('#err_msg'+slno).text('Month Exceed');
        }
        else{
          $('#err_msg'+slno).text('');
        }
      });

      $('input[name="totrqstamount[]"]').each(function(){

        /*total += parseFloat($(this).val());
        netAmount = total.toFixed(2);*/

        var calcAmount = parseFloat($(this).val());
        if(isNaN(calcAmount)){
          calcAmount = 0;
        }
        else{
          calcAmount = calcAmount;
        }
        //total += parseFloat($(this).val());
        total += parseFloat(calcAmount);
        netAmount = total.toFixed(2);

        $('#nettotamount').val(netAmount);
      });
    }

    function addOptrAmount(id)
    {
      var slid = id.replace(/\D+/g, "");

      if($("#textnoofmonth").val()==''){

        $('#textnoofmonth').focus();

        $('#errmsg').text('Enter no of month');

        $('#optrID'+slid).prop("checked", false);
      }

      else if($("#textnoofmonth").val()!='' && $('#optrID'+slid).prop("checked"))
      {

        $('#rqstmonth'+slid).val($('#textnoofmonth').val());

        $('#rqstamount'+slid).val(($('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val()).toFixed(2));

        var temp = parseFloat( $('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val() );

        var prevamnt = parseFloat($('#nettotamount').val());

        var newamnt = parseFloat(prevamnt + temp);

        $('#nettotamount').val(newamnt.toFixed(2));

        var tot_month = parseInt($('#totmonth'+slid).val());

        var rqst_month = parseInt($('#rqstmonth'+slid).val());

        var pend_month = parseInt($('#totpendmnth'+slid).val());

        if(rqst_month > tot_month){

          $('#err_msg'+slid).text('Month Exceed');
        }

        else if(rqst_month > pend_month){
          $('#err_msg'+slid).text('Month Exceed');
        }

        else{
          $('#err_msg'+slid).text('');
        }
      }

      else if(!$('#optrID'+slid).prop("checked"))
      {
        var temp = parseFloat($('#rqstamount'+slid).val());

        var prevamnt = parseFloat($('#nettotamount').val());

        var newamnt = parseFloat(prevamnt - temp);

        $('#nettotamount').val(newamnt.toFixed(2));

        $('#rqstmonth'+slid).val('');

        $('#rqstamount'+slid).val('');

        $('#err_msg'+slid).text('');
      }
    }

    // Function to Set All State, District, Block and GP Name according to Project and Subproject ID

    function createPayForm(prjid,subprjid)
    {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/operator_payment/ajax_optr_payment.php",
        type:'GET',
        data:{proj_id:prjid, subproj_id:subprjid},

        success:function(response)
        {
          //var obj = JSON.parse(response);

          //console.log(response);

          /*if(obj[0].result !=0){

            for(var i=0; i<obj.length; i++)
            {

              $('#selstate').append('<option value="'+obj[i].stateid+'">' +obj[i].statename+ '</option>');

              $('#seldistrict').append('<option value="'+obj[i].distid+'">' +obj[i].distname+ '</option>');

              $('#selblock').append('<option value="'+obj[i].blockid+'">' +obj[i].blockname+ '</option>');

              $('#selgp').append('<option value="'+obj[i].gpid+'">' +obj[i].gpname+ '</option>');

            }

            //Fetch all operators according to Project and Subproject ID

            var pj = $('#prjnm').val();

            var spj = $('#subprjnm').val();

            var str = pj +'#'+ spj;

            // Function to Create Operator Payment Table Structure

            fetchOptrData(str);

          }

          else{

            alert('Data not available');

            $('#tbodydata').empty();

            $('#selstate,#seldistrict,#selblock,#selgp').prop('selectedIndex',0);

          }*/

          //Fetch all operators according to Project and Subproject ID

          var pj = $('#prjnm').val();
          var spj = $('#subprjnm').val();
          var str = pj +'#'+ spj;

          // Function to Create Operator Payment Table Structure

          fetchOptrData(str);

          $('#selstate').html(response);
        }
      });
    }


    //Function to Update Records

    function createUpdateForm(prjid,subprjid,editid){

      $.ajax({

        type:"GET",

        url:"<?php echo SITE_URL; ?>/basic/finance/operator_payment/ajax_optr_payment.php",

        data:{pjid:prjid,sbpjid:subprjid,eid:editid},

        success:function(response){

          $('#tbodydata').append(response);

          $("#optr_tbl_data").show();

          //console.log(response);

        }

      });

    }


    // For fetching District Name According to State Name

    function setState(){

      var pj = $('#prjnm').val();
      var spj = $('#subprjnm').val();
      var stateid = $('#selstate').val();
      var keystr = pj +'#'+ spj +'#'+ stateid;

      $.ajax({
        type:"GET",
        url:"<?php echo SITE_URL; ?>/basic/finance/operator_payment/ajax_optr_payment.php",
        data:{distsrch:keystr},
        success:function(response){
          $('#seldistrict').html(response);
        }
      });
    }

    // For fetching Block Name According to State and District Name

    function setDistrict(){

      var pj = $('#prjnm').val();

      var spj = $('#subprjnm').val();

      var stateid = $('#selstate').val();

      var distid = $('#seldistrict').val();

      var keystr = pj +'#'+ spj +'#'+ stateid +'#'+ distid;

      $.ajax({

        type:"GET",

        url:"<?php echo SITE_URL; ?>/basic/finance/operator_payment/ajax_optr_payment.php",

        data:{blksrch:keystr},

        success:function(response){

          $('#selblock').html(response);

        }

      });

    }


    // For fetching Panchayat Name According to State, District And Block Name

    function setBlock(){

      var pj = $('#prjnm').val();

      var spj = $('#subprjnm').val();

      var stateid = $('#selstate').val();

      var distid = $('#seldistrict').val();

      var blockid = $('#selblock').val();

      var keystr = pj +'#'+ spj +'#'+ stateid +'#'+ distid +'#'+ blockid;


      $.ajax({

        type:"GET",

        url:"<?php echo SITE_URL; ?>/basic/finance/operator_payment/ajax_optr_payment.php",

        data:{gpsrch:keystr},

        success:function(response){

          $('#selgp').html(response);

        }

      });

    }

  </script>