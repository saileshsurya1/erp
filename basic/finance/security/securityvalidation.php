
<script>
    $(document).ready(function () {
      /* fd section */
      //get bank details on change of organs
      $("#orgnist").change(function(){
         var organs =$(this).val();
         if(organs !=''){
            $.ajax({
               url:"<?php echo SITE_URL; ?>/basic/finance/fd_bankbdtl.php",
               data:{organisation:organs},
               type:'POST',
               success:function(data) {
                  $('#accntno').html(data);
               }
            })
         }else{
             $("#accntno").html("<option value=''>---Select---</option>");
         }
      });
      // start 15-09-2026 sailesh
      // Get project details on change of organisation
      $("#orgnist").change(function(){
         var organs = $(this).val();
         if(organs != ''){
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/finance/security/get_fd_project.php",
               data: { organisation: organs },
               type: 'POST',
               success: function(data) {
                  $('#prj_id').html(data);
                  $('#sprj_id').html("<option value=''>--- Select Sub Project ---</option>");
               }
            });
         } else {
            $("#prj_id").html("<option value=''>--- Select Project ---</option>");
            $("#sprj_id").html("<option value=''>--- Select Sub Project ---</option>");
         }
      });

      // Get subproject details on change of project
      $(document).on('change', '#prj_id', function(){
         var prjid = $(this).val();
         if(prjid != '' && prjid != '0'){
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/finance/security/get_fd_project.php",
               data: { action: 'get_subproject', prjid: prjid },
               type: 'POST',
               success: function(data) {
                  $('#sprj_id').html(data);
               }
            });
         } else {
            $("#sprj_id").html("<option value=''>--- Select Sub Project ---</option>");
         }
      });
      // 15-09-2026 sailesh

      //Get account details on account number
      $("#accntno").change(function(){
        var acno =$(this).val();
        if(acno !=''){
            $.ajax({
                url:"<?php echo SITE_URL; ?>/basic/finance/fd_bacndtls.php",
               data:{accountno:acno},
               type:'POST',
                success:function(data) {
                    var resp = $.trim(data);
                    var str = resp;
                    var dprtinfo = str.split("#");
                    document.getElementById("fd_banknm").value = dprtinfo[0];
                    document.getElementById("bank_ifsc").value = dprtinfo[1];
                    document.getElementById("ciforcrn_no").value = dprtinfo[2];
                }
            })
        }else{
            $("#fd_banknm").val('');
            $("#bank_ifsc").val('');
            $("#ciforcrn_no").val('');
        }
      });
    //fd section validaton 
    $("#fdrsbmt").click(function(){
        var orgnist = $("#orgnist").val();
        // start 15-09-2026 sailesh
        var prj_id = $("#prj_id").val();
        var sprj_id = $("#sprj_id").val();
        // 15-09-2026 sailesh
        var accntno = $("#accntno").val();
        var fd_no = $("#fd_no").val();
        var fd_amt = $("#fd_amt").val();
        var fd_banknm = $("#fd_banknm").val();
        var bank_ifsc = $("#bank_ifsc").val();
        var fd_date = $("#fd_date").val();
        var fdexpr_date = $("#fdexpr_date").val();
        var autornw_fd = $("#autornw_fd").val();
        var fd_days = $("#fd_days").val();
        var fb_rateint = $("#fb_rateint").val(); 
        var instcrdfq= $("#instcrdfq").val();
        var matr_amt = $("#matr_amt").val();
        var fd_lien = $("#fd_lien").val();
        var fd_attch = $("#fd_attch").val();
        var numbers = /^[0-9]+\.?[0-9]*$/;
        if(orgnist ==''){
          $("#orgmsg").html("! Provide The Organisation");
          $("#errororg").show().delay(6000).fadeOut();
          $('#orgnist').css("border","1px solid #ec1313");
          $('#orgnist').focus();
          return false;
        // start 15-09-2026 sailesh
        }else if(prj_id ==''){
          $("#prjmsg").html("! Provide The Project");
          $("#errorprj").show().delay(6000).fadeOut();
          $('#prj_id').css("border","1px solid #ec1313");
          $('#prj_id').focus();
          return false;
        }else if(sprj_id ==''){
          $("#sprjmsg").html("! Provide The Sub Project");
          $("#errorsprj").show().delay(6000).fadeOut();
          $('#sprj_id').css("border","1px solid #ec1313");
          $('#sprj_id').focus();
          return false;
        // 15-09-2026 sailesh
        }else if(accntno ==''){
          $("#accmsg").html("! Provide The Bank Account");
          $("#erroracc").show().delay(6000).fadeOut();
          $('#accntno').css("border","1px solid #ec1313");
          $('#accntno').focus();
          return false;
        }else if(fd_no ==''){
          $("#fdnomsg").html("!Provide The FD No");
          $("#errorfdno").show().delay(6000).fadeOut();
          $('#fd_no').css("border","1px solid #ec1313");
          $('#fd_no').focus();
          return false;
        }else if(fd_amt ==''){
          $("#fdammmsg").html("!Provide The FD Amount");
          $("#errorfdamm").show().delay(6000).fadeOut();
          $('#fd_amt').css("border","1px solid #ec1313");
          $('#fd_amt').focus();
          return false;
        }else if(fd_date ==''){
          $("#fddatemsg").html("!Provide The FD Date");
          $("#errorfddate").show().delay(6000).fadeOut();
          $('#fd_date').css("border","1px solid #ec1313");
          $('#fd_date').focus();
          return false;
        }else if(fdexpr_date ==''){
          $("#expdatemsg").html("!Provide The FD Expiry Date");
          $("#errorexpdate").show().delay(6000).fadeOut();
          $('#fdexpr_date').css("border","1px solid #ec1313");
          $('#fdexpr_date').focus();
          return false;
        }else if( Date.parse(fd_date) > Date.parse(fdexpr_date)){
          $("#expdatemsg").html("! Expiry Date should be greater than FD Date");
          $("#errorexpdate").show().delay(6000).fadeOut();
          $('#fdexpr_date').css("border","1px solid #ec1313");
          $('#fdexpr_date').focus();
          return false;
        }else if(fd_days ==''){
          $("#fddaymsg").html("!Provide The Days");
          $("#errorfdday").show().delay(6000).fadeOut();
          $('#fd_days').css("border","1px solid #ec1313");
          $('#fd_days').focus();
          return false;
        }else if(instcrdfq ==''){
          $("#instcrdfqmsg").html("!Provide The Interest Credit Frequency");
          $("#errorinstcrdfq").show().delay(6000).fadeOut();
          $('#instcrdfq').css("border","1px solid #ec1313");
          $('#instcrdfq').focus();
          return false;
        }else if(fb_rateint ==''){
          $("#fbrateintmsg").html("!Provide The Annual Rate Of Interest");
          $("#errorfbrateint").show().delay(6000).fadeOut();
          $('#fb_rateint').css("border","1px solid #ec1313");
          $('#fb_rateint').focus();
          return false;
        }else if(autornw_fd ==''){
          $("#autornwfdmsg").html("!Select The Auto Renew Is Available Or Not");
          $("#errorautornwfd").show().delay(6000).fadeOut();
          $('#autornw_fd').css("border","1px solid #ec1313");
          $('#autornw_fd').focus();
          return false;
        }else if(fd_lien ==''){
          $("#fdlienmsg").html("!Select The Lien");
          $("#errorfdlien").show().delay(6000).fadeOut();
          $('#fd_lien').css("border","1px solid #ec1313");
          $('#fd_lien').focus();
          return false;
          getMatureAmt();
        }else {
          return true;
        }
    });
    });
     //get maturity value
      function getMatureAmt(){
          var fdamt = $("#fd_amt").val();
          var daysdiff =$("#fd_days").val();
          var expdt = $("#fdexpr_date").val();
          var instrt = $("#fb_rateint").val();
          var rtfrq= $("#instcrdfq").val();
          var autrn = $("#autornw_fd").val();
         if(fdamt != '' && expdt != '' && daysdiff !='' && rtfrq !=''){
            var interstof = fdamt * (instrt/100);
            //var mtramtof = (interstof/365) * daysdiff;
            var finalamt = parseInt(fdamt) + parseInt(interstof);
            $("#matr_amt").val(finalamt);
         }else{
            $("#matramtmsg").html("! Provide The Organisation");
            $("#errormatramt").show().delay(6000).fadeOut();
            $('#matr_amt').css("border","1px solid #ec1313");
            $('#matr_amt').focus();
            return false;
         }
      }
      //Get fd mature amount
      function getMatureFDAmt(){
          var fdamt = $("#fd_amt").val();
          var daysdiff =$("#fd_days").val();
          var instrt = $("#fb_rateint").val();
          var rtfrq= $("#instcrdfq").val();
          if(fdamt != '' || daysdiff !='' || instrt != '' || rtfrq != ''){
              var interstof = fdamt * (instrt/100);
              var finalamt = parseInt(fdamt) + parseInt(interstof);
              $("#matr_amt").val(finalamt);
          }
      }
    function dayD(){
        var iTime = document.getElementById('fd_date').value;// FD Date
        var oTime = document.getElementById('fdexpr_date').value;// FD Expiry  Date
        var dt1 = new Date(iTime);
        var dt2 = new Date(oTime);
        var time_difference = dt2.getTime() - dt1.getTime();
        var diffd = time_difference / (1000 * 60 * 60 * 24);
        /*if(iTime == ''){
            $('#fd_date').css("border","2px solid #ec1313");
            alert("Please select start date first");
            $('#fd_date').focus();
            return false;
        }else if(iTime != '' && (Date.parse(oTime) <= Date.parse(iTime))) {
            alert("Expiry date Should Be greater than Fixed Deposite Date ");
            $('#fdexpr_date').css("border","2px solid #ec1313");
            $('#fdexpr_date').close();
            document.getElementById('fd_days').value = '';
            $('#fd_date').css("border","none");
            return false;
        }else {*/
            document.getElementById('fd_days').value = diffd;
        //}
    }
    /*function dayFD(){
        var iTime = document.getElementById('fd_date').value;// FD Date
        var oTime = document.getElementById('fdexpr_date').value;// FD Expiry  Date
        if((Date.parse(oTime) <= Date.parse(iTime))) {
            alert("Fixed Deposite date Should Be smaller than Expiry Date ");
            $('#fd_date').close();
            $('#fd_date').css("border","2px solid #ec1313");
            $('#fdexpr_date').css("border","none");
            return false;
        }
    }*/
    /* fd section end */
    /* emd section */
    $("#orgnstion").change(function(){
        alert();
        var secrytpe = $("#secrytpe").val();
        var orgnstion = $("#orgnstion").val();
        if(secrytpe != "" && orgnstion != ""){
             $('.getdetails').load('getsecurity_details.php?secrytpe='+secrytpe+'&id='+1+'&organisation='+orgnstion).fadeIn('fast');
        }else if(orgnstion == ""){
             $("#orgmsg").html("! Please Select Organization");
             $("#errororg").show().delay(6000).fadeOut();
             $('#orgnstion').css("border","1px solid #ec1313");
             $('#orgnstion').focus();
             $("#secrytpe").val('');
        }else if(secrytpe == ""){
             $("#secmsg").html("! Please Select Security");
             $("#errorsec").show().delay(6000).fadeOut();
             $('#orgnstion').css("border","1px solid #ec1313");
             $('#orgnstion').focus();
             $("#secrytpe").val('');
        }

    });
    /* emd section end */
    // function for numeric and decimal valution.
function isNumber(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode != 46 && charCode > 31 
      && (charCode < 48 || charCode > 57))
       return false;

    return true;
}
// function for only alphabate
function alphaOnly(event) {
  var key = event.keyCode;
  return ((key >= 65 && key <= 90) || key == 8);
};
function clsAlphaNoOnly (e) {  // Accept only alpha numerics, no special characters,allow space here
    var regex = new RegExp("^[a-zA-Z0-9 ]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
}
//For Alpha Numeric and Number, no special characters and No space also
function allowAlphaNumericSpace(e) {
  var code = ('charCode' in e) ? e.charCode : e.keyCode;
    if (code === 32) {
    e.preventDefault();
    }
    //   if ( !(code > 47 && code < 58) && !(code > 64 && code < 91) && !(code > 96 && code < 123)) { e.preventDefault();}
};
// For Date picker
$(function () {
    $('#datetimepicker,#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({
      format:'YYYY-MM-DD',
    });
});
</script>