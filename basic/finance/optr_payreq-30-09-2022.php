<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

  <?php include("../config.php"); ?>
  <div class="row">
    <div class="col-lg-12">
      <div class="well well-sm text-center" id="setmsg" style="background-color:#6fb4e0; color:#fff; display:none"></div>
    </div>
  </div>

  <form method="post" id="frm">
    <div class="row" style="margin-top: 10px;">
      <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Operator Payment Details</h4></center>
      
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
              }?>
            </select>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="sub project name">Sub Project</label>
            <select class="form-control" name="subprjnm" id="subprjnm">
              <option value="">--Select Subproject--</option>
            </select>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="statename">State</label>
            <select class="form-control" name="selstate" id="selstate">
              <option value="">--Select State--</option>
            </select>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="dist">District</label>
            <select class="form-control" name="seldistrict" id="seldistrict">
              <option value="">--Select District--</option>
            </select>
          </div>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="block">Block</label>
            <select class="form-control" name="selblock" id="selblock">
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
              <input type="number" name="textnoofmonth" id="textnoofmonth" class="form-control" /> <br/>
              <span id='errmsg' class='text-danger'></span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-lg-12" id="optr_tbl_data">
        <div class="table-responsive">
          <table class="table table-bordered table-condensed">
            <thead>
              <tr class="bg-info">
                <th class="text-center">Slno</th>
                <th class="text-center">Optr Code <input type="checkbox" id='allchkbtn' value="All"> All </th>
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
                <th class="text-center">No of Months Covered</th>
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
            url:"operator_payment/ajaxprojdetails.php",
            type:'GET',
            data:{proj_id:$('#prjnm').val()},
            success:function(response){
              var resp = $.trim(response);
              $("#subprjnm").html(resp);
            }
          });
        }
      });

      //Fetching State, District, Block, GP according to Project and Sub-Project Name
      $("#subprjnm").change(function(){
        if($("#prjnm").val()!="" && $("#subprjnm").val()!=""){
          $.ajax({
            url:"operator_payment/ajax_optr_payment.php",
            type:'GET',
            data:{proj_id:$("#prjnm").val(), subproj_id:$("#subprjnm").val()},
            success:function(response){
              var obj = JSON.parse(response);
			  //console.log(response);

				if(obj[0].result !=0){
					for(var i=0; i<obj.length; i++){
					  $('#selstate').append('<option value="'+obj[i].stateid+'">' +obj[i].statename+ '</option>');
					  $('#seldistrict').append('<option value="'+obj[i].distid+'">' +obj[i].distname+ '</option>');
					  $('#selblock').append('<option value="'+obj[i].blockid+'">' +obj[i].blockname+ '</option>');
					  $('#selgp').append('<option value="'+obj[i].gpid+'">' +obj[i].gpname+ '</option>');
					}

					//Fetch all operators according to Project and Subproject ID
					var pj = $('#prjnm').val();
					var spj = $('#subprjnm').val();
					var str = pj +'#'+ spj;
					fetchOptrData(str);
				}
				else{
					alert('Data not available');
				}
            }
          });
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

        $('#selstate,#selblock,#selgp').prop('selectedIndex',0);

        var pj = $('#prjnm').val();
        var spj = $('#subprjnm').val();
        var dist = $('#seldistrict').val();
        var str = pj +'#'+ spj +'#'+ 'D'+ dist;
        fetchOptrData(str);
      });

      //Fetching Operators details when Block changed
      $("#selblock").change(function(){
        $('#tbodydata').empty();

        $('#selstate,#seldistrict,#selgp').prop('selectedIndex',0);

        var pj = $('#prjnm').val();
        var spj = $('#subprjnm').val();
        var block = $('#selblock').val();
        var str = pj +'#'+ spj +'#'+ 'B'+ block;
        fetchOptrData(str);
      });

      //Fetching Operators details when GP changed
      $("#selgp").change(function(){
        $('#tbodydata').empty();

        $('#selstate,#seldistrict,#selblock').prop('selectedIndex',0);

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
        }
      });

      $('#textnoofmonth').keyup(function(){
        if(!$('#allchkbtn').prop("checked")){

          $("input:checkbox").each(function(){
            var $this = $(this);
            if($this.attr('id')!='allchkbtn'){
              var opid = $this.attr("id");
              var slid = opid.replace(/\D/g, "");

              if($('#optrID'+slid).prop("checked")){
                $('#rqstmonth'+slid).val($('#textnoofmonth').val());
                $('#rqstamount'+slid).val(($('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val()).toFixed(2));

                var temp = parseFloat( $('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val() );
                var prevamnt = parseFloat($('#nettotamount').val());
                var newamnt = parseFloat(prevamnt + temp);
                $('#nettotamount').val(newamnt.toFixed(2));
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
      });

      //Form Submit Code.
      $("#paysbmt").click(function(e){
        e.preventDefault();

        var count = $('input[name="optrcode[]"]:checked').length;
        if(count < 1){
          alert('Select atleast one checkbox');
        }
        else{
          var opidlist = []; var opid;
          $('input[name="optrcode[]"]:checked').each(function(){
            var $this = $(this);
            opid = $this.attr("id");
            opidlist.push(opid);
          });
          
          //Setting operator payment request
          var rqstdate = $('#payreqdt').val();
          var rqstby = $('#reqby').val();
          var projectname = $('#subprjnm').val();
          var rqstamount = $('#nettotamount').val();
          var noofmonth = $('#textnoofmonth').val();
          var empcode = $('#empcode').val();

          var final_data ={
                            request_date:rqstdate, 
                            request_by:rqstby, 
                            emp_code:empcode, 
                            project_id:projectname, 
                            totmonth:noofmonth, 
                            request_amount:rqstamount, 
                            opids:opidlist,
                          };
          var strdata = JSON.stringify(final_data);

          $.ajax({
            type:"POST",
            url:"operator_payment/ajax_optr_payment.php",
            data:{stringDatas:strdata},
            success:function(response){
              console.log(response);
              if(response==1){
                $('#setmsg').show();
                $('#setmsg').text('Data saved successfully.');
              }
              else{
                $('#setmsg').show();
                $('#setmsg').text('Data not saved. Try again !');
              }
              $("#frm").trigger("reset");
              $('#setmsg').fadeIn('fast').delay(2500).fadeOut('slow');
            }
          });
        }
      });

    });

    function fetchOptrData(str){
		$.ajax({
        type:"GET",
        url:"operator_payment/ajax_optr_payment.php",
        data:{data:str},
        success:function(response){
          $('#tbodydata').append(response);
          $("#optr_tbl_data").show();
          console.log(response);
        }
      });
    }

    function setCalculation(){
      $('.rqstmonth').val($('#textnoofmonth').val());
      var numberOfChecked = $('input:checkbox:checked').length;
      var totchecked = numberOfChecked-1;

      var i; var netAmount; var total = 0;

      for(i=1; i<=totchecked; i++){
        $('#rqstamount'+i).val(($('#rqstmonth'+i).val() * $('#permonthrate'+i).val()).toFixed(2));

        //total += parseFloat( $('#rqstamount'+i).val() );
        //$('#nettotamount').val(total.toFixed(2));

        /* var temp = parseFloat( $('#rqstmonth'+i).val() * $('#permonthrate'+i).val() );
        $('#optrID'+i).val(temp.toFixed(2)); */
      }

      $('input[name="totrqstamount[]"]').each(function(){
        total += parseFloat($(this).val());
        netAmount = total.toFixed(2);
      });
      $('#nettotamount').val(netAmount);
    }

    function addOptrAmount(id){
      var slid = id.replace(/\D/g, "");
      //alert(slid);
     
      if($("#textnoofmonth").val()==''){
        $('#textnoofmonth').focus();
        $('#errmsg').text('Enter no of month');
        $('#optrID'+slid).prop("checked", false);
      }
      else if($("#textnoofmonth").val()!='' && $('#optrID'+slid).prop("checked")){
        $('#rqstmonth'+slid).val($('#textnoofmonth').val());
        $('#rqstamount'+slid).val(($('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val()).toFixed(2));

        var temp = parseFloat( $('#rqstmonth'+slid).val() * $('#permonthrate'+slid).val() );
        //$('#optrID'+slid).val(temp.toFixed(2));
        var prevamnt = parseFloat($('#nettotamount').val());
        var newamnt = parseFloat(prevamnt + temp);
        $('#nettotamount').val(newamnt.toFixed(2));
      }
      else if(!$('#optrID'+slid).prop("checked")){
        /* $('#rqstmonth'+slid).val('');
        $('#rqstamount'+slid).val('');
        $('#nettotamount').val(0); */
       
        //var temp = parseFloat($('#optrID'+slid).val());
        var temp = parseFloat($('#rqstamount'+slid).val());
        var prevamnt = parseFloat($('#nettotamount').val());
        var newamnt = parseFloat(prevamnt - temp);
        $('#nettotamount').val(newamnt.toFixed(2));

        $('#rqstmonth'+slid).val('');
        $('#rqstamount'+slid).val('');
      }
    }
  </script>