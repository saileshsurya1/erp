<script type="text/javascript">
// Form Validation
    $(document).ready(function()
    {
        $("#rqstsbmt").click(function()
        {
            var emergency_pay = $("#emergency").val();
            var actoid = $("#actoid").val();
            var actono = $("#actono").val();
            var projectnm = $("#projectnm").val();
            var subproject = $("#subproject").val();
            var bmsid = $("#bmsid").val();
            var purpose =$("#purpose").val();
            var des=$('#des').val();
            var amnt=$('#amnt').val();
            var total_amount=$('#total_amount').val();
            var subprj_Incvalue=$('#subprj_Incvalue').val();
            var proj_cr_balnce_sign = Math.sign(subprj_Incvalue);
            var SprjCrL=$('#SprjCrL').val();
            var dbtcdtblnc = $("#dbtcdtblnc").val();
            var inprogamnt = $("#inprogamnt").val();
            var crdlmt = $("#crdlmt").val();
            var getinttype = Math.sign(dbtcdtblnc);
            if (getinttype=="1") {
              var baltype = "Credit";
            }else if(getinttype=="-1"){
              var baltype = "Debit";
            }else if(getinttype=="0"){
              var baltype = "";
            }

            if (emergency_pay!='1' && crdlmt=="0.00") {
                $("#credlimtmsg").html("Credit Limit can not be 0");
                $("#errorcredlimt").show().delay(6000).fadeOut();
                $('#crdlmt').css("border","1px solid #ec1313");
                $('#crdlmt').focus();
                return false;
            }else{
                if (dbtcdtblnc =="0.00") {
                    var famnt = parseInt(crdlmt)- parseInt(inprogamnt);
                }
                if(baltype=="Debit") {
                    var chkamnt = parseInt(crdlmt)+ parseInt(dbtcdtblnc);
                    var famnt = parseInt(chkamnt)- parseInt(inprogamnt);
                }
                if(baltype=="Credit") {
                    var chkamnt = parseInt(crdlmt)+ parseInt(dbtcdtblnc);
                    var famnt = parseInt(chkamnt)- parseInt(inprogamnt);
                }
            }
            var famntgetinttype = Math.sign(famnt);
            if (famntgetinttype=="1") {
              var famntbaltype = "positive";
            }else if(famntgetinttype=="-1"){
              var famntbaltype = "negative";
            }else if(famntgetinttype=="0"){
              var famntbaltype = "";
            }
            // Checking for Blank Fields. 
            if(emergency_pay =='')
            {
                $("#emeg_cd_idmsg").html("Enter Payment Type");
                $("#err_emer").show().delay(6000).fadeOut();
                $('#emergency').css("border","1px solid #ec1313");
                $('#emergency').focus();
                return false;
            }else if( actoid ==-1)
            {
                $("#req_frmsg").html("Enter Request For Name");
                $("#errorreq_fr").show().delay(6000).fadeOut();
                $('#actoid').css("border","1px solid #ec1313");
                $('#actoid').focus();
                return false;
            }
            else if( actono =='')
            {
                $("#emp_cd_idmsg").html("Enter Request For Code");
                $("#erroremp_cd").show().delay(6000).fadeOut();
                $('#actono').css("border","1px solid #ec1313");
                $('#actono').focus();
                return false;
            }
            else if( projectnm ==-1)
            {
                $("#prjctmsg").html("choose project name");
                $("#errorprjct").show().delay(6000).fadeOut();
                $('#projectnm').css("border","1px solid #ec1313");
                $('#projectnm').focus();
                return false;
            }
            else if( subproject == 0)
            {
                alert("choose sub project name");
                $('#subproject').css("border","1px solid #ec1313");
                $('#subproject').focus();
                return false;
            }
            //
            // else if(emergency_pay != '1' && SprjCrL == "0.00"){
            //     $("#prjcrlmsg").html("Project Credit Limit can not be 0");
            //     $("#errorprjcrl").show().delay(6000).fadeOut();
            //     $('#SprjCrL').css("border","1px solid #ec1313");
            //     $('#SprjCrL').focus();
            //     return false;
            // } changed due to sreedhar raised in group
            else if(emergency_pay != '1' && proj_cr_balnce_sign == "-1" && projectnm != '130' && projectnm != '223' && projectnm != '6' && projectnm != '263'){
                
                $('#subprj_Incvalue_SW').css("border","2px solid #ec1313");
                $("#sprjBamountmsg").html("Available amount can't be Debit");
                $("#errorsprjBamount").show().delay(6000).fadeOut();
                alert("Available amount can't be Debit");
                $('#subprj_Incvalue_SW').focus();
                return false;
            }else if(emergency_pay != '1' && parseFloat(total_amount) > parseFloat(subprj_Incvalue) && projectnm != '130' && projectnm != '223' && projectnm != '6' && projectnm != '263'){
              $('#total_amount').css("border","2px solid #ec1313");
              $('#subprj_Incvalue_SW').css("border","2px solid #ec1313");
              $("#sprjBamountmsg").html("Total amount should be equal or less than Balance Amount");
              $("#errorsprjBamount").show().delay(6000).fadeOut();
              alert("Total amount should be equal or less than Balance Amount");
              $('#subprj_Incvalue_SW').focus();
              return false;
            }
            else if(bmsid == ''){
                alert("Choose Billing Milestone");
                $('#bmsid').css("border","1px solid #ec1313");
                $('#bmsid').focus();
                return false;
            }
            else if( purpose =='')
            {
                $("#purposemsg").html("Enter Your purpose");
                $("#errorpurpose").show().delay(6000).fadeOut();
                $('#purpose').css("border","1px solid #ec1313");
                $('#purpose').focus();
                return false;
            }
            else if( amnt=='')
            {
                $("#amountmsg").html("Employee amount can not be empty");
                $("#erroramount").show().delay(6000).fadeOut();
                $('#amnt').css("border","1px solid #ec1313");
                $('#amnt').focus();
                return false;
            }
            else if(isNaN(amnt))
            {
                $("#amountmsg").html("Employee amount must be number");
                $("#erroramount").show().delay(6000).fadeOut();
                $('#amnt').css("border","1px solid #ec1313");
                $('#amnt').focus();
                return false;
            }
            else if(emergency_pay != '1' && famntbaltype =='negative')
            {
              $('#actoid, #projectnm,#actono,#dbtcdtblnc,#crdlmt,#purpose,#amnt').css("border","1px solid #D3D3D3");
              $('#total_amount').css("border","2px solid #ec1313");
              alert("Available amount can't be negative");
              $('#total_amount').focus();
              return false;
            }
            else if(emergency_pay != '1' && parseFloat(total_amount) > parseFloat(famnt))
            {
              $('#actoid, #projectnm,#actono,#dbtcdtblnc,#crdlmt,#purpose,#amnt').css("border","1px solid #D3D3D3");
              $('#total_amount').css("border","2px solid #ec1313");
              alert("Total amount should be equal or less than " + famnt);
              $('#total_amount').focus();
              return false;
            }
            else if( des == '')
            {
                $("#descmsg").html("description can not be empty");
                $("#errordesc").show().delay(6000).fadeOut();
                $('#des').css("border","1px solid #ec1313");
                $('#des').focus();
                return false;
            }
            else 
            {
                return true;
            }
        });
    });
</script>
<script type="text/javascript">
    function calc() {
        var totalsum= 0;
        $(".sum").each(function() 
        {
        totalsum += +$(this).val();
        });
        $("#total_amount").val(totalsum);
    }
</script>
<script>
    $(document).ready(function() {
        $('.select2').select2(); 
    });
</script>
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
</script>
<script type="text/javascript">  
    $("#actoid").change(function(){
        var actoid = $("#actoid").val();
        if( actoid != ''){
            document.getElementById("shwdtlsid").style.display = "block";
            $.ajax(
            {
                url:"ajax/checkempid1.php",
                data:{s_nm:actoid},
                type:'POST',
                success:function(hulk)
                {
                    var sd = $.trim(hulk);
                    var str = sd;
                    var dprtinfo1 = str.split("*");
                    document.getElementById("actono").value = dprtinfo1[0];
                    document.getElementById("deptnm").value = dprtinfo1[1];
                    document.getElementById("deptid").value = dprtinfo1[2];
                }
            });
        }
    })
    $("#actoid").change(function(){
        var actoid = $("#actoid").val();
        if(actoid != ''){
            $.ajax(
            {
                url:"ajax/inprocesscheckemp.php",
                data:{actoid:actoid},
                type:'POST',
                success:function(hulk)
                {
                    var sd = $.trim(hulk);
                    var str = sd;
                    var dprtinfo = str.split("*");
                    var getinttype = Math.sign(dprtinfo[1]);
                    if (getinttype=="1") {
                      var baltype = "Credit";
                    }else if(getinttype=="-1"){
                      var baltype = "Debit";
                    }else if(getinttype=="0"){
                      var baltype = "";
                    }
                    if (dprtinfo[1] =="0.00") {
                        var famnt = parseInt(dprtinfo[0])- parseInt(dprtinfo[2]);
                    }
                    if(baltype=="Debit") {
                        var chkamnt = parseInt(dprtinfo[0])+ parseInt(dprtinfo[1]);
                        var famnt = parseInt(chkamnt)- parseInt(dprtinfo[2]);
                    }
                    if(baltype=="Credit") {
                        var chkamnt = parseInt(dprtinfo[0])+ parseInt(dprtinfo[1]);
                        var famnt = parseInt(chkamnt)- parseInt(dprtinfo[2]);
                    }
                    document.getElementById("crdlmt").value = dprtinfo[0];
                    document.getElementById("dbtcdtblnc").value = dprtinfo[1];
                    document.getElementById("dbtcdtblncchk").value = dprtinfo[1] + ' ' + baltype;
                    document.getElementById("inprogamnt").value = dprtinfo[2];
                     document.getElementById("pendingtoApprove").value = dprtinfo[3];
                    document.getElementById("bankimport").value = dprtinfo[4];
                    document.getElementById("pendingtoAsignDtls").value = dprtinfo[5];
                    document.getElementById("avalamnt").value = famnt;
                }
            });
        }
    })
    $("#projectnm").change(function(){
        var projectnm = $("#projectnm").val();
        if( projectnm != ''){
            $.ajax(
            {
                url:"ajax/projectnm.php",
                data:{bms:projectnm},
                type:'POST',
                success:function(hulk) 
                {
                    var sd = $.trim(hulk);
                    $("#bmsid").html(sd);
                }
            });
        }
    })
    $("#projectnm").change(function(){
        var projectnm = $("#projectnm").val();
        if( projectnm != '')
        {
            $.ajax({
                url:"ajax/projectnm.php",
                data:{pnm:projectnm},
                type:'POST',
                success:function(hulk) {
                    var pd = $.trim(hulk);
                    $("#subprojectid").html(pd);
                }
            });
        }
    })
</script>
<script>
  $(function () {
    $('#fdts').datetimepicker({format:'DD-MM-YYYY'});
    $('#tdts').datetimepicker({format:'DD-MM-YYYY'});
  });
</script>