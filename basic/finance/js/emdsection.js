$(document).ready(function(){
    
   
   //Emd Add Section 
    $("#usrsbmt").click(function(){
            var orgns = $("#orgnstion").val();
            var emddt = $("#emdd_dt").val(); 
            var emdamnt = $("#emd_amnt").val();
            var deptemd = $("#dept_emd").val();
            var emd_tender_no = $("#emd_tender_no").val();
            var state_emd = $("#state_emd").val(); 
            var totl_amnt= $("#totl_amnt").val();
            var secrytpe= $("#secrytpe").val();
            var doc_no = $("#doc_no").val();
            var usedamount = $("#fdamt_usdg").val();
        if(orgns ==''){
            $("#orgmsg").html("! Please Select Organization");
            $("#errororg").show().delay(6000).fadeOut();
            $('#orgnstion').css("border","1px solid #ec1313");
            $('#orgnstion').focus();
            return false;
        }else if(emddt ==''){
            $("#datemsg").html("! Please Provide Date");
            $("#errordate").show().delay(6000).fadeOut();
            $('#emdd_dt').css("border","1px solid #ec1313");
            $('#emdd_dt').focus();
            return false;
        }else if(emdamnt ==''){
            $("#emdmsg").html("! Provide The EMD Amount");
            $("#erroremd").show().delay(6000).fadeOut();
            $('#emdamnt').css("border","1px solid #ec1313");
            $('#emdamnt').focus();
            return false;
        }else if(emd_tender_no ==''){
            $("#tendernomsg").html("! Please Select Tender Number");
            $("#errortenderno").show().delay(6000).fadeOut();
            $('#emd_tender_no').css("border","1px solid #ec1313");
            $('#emd_tender_no').focus();
            return false;
        }else if(deptemd ==''){
            $("#stateemdmsg").html("! Please Select Department");
            $("#errorstateemd").show().delay(6000).fadeOut();
            $('#dept_emd').css("border","1px solid #ec1313");
            $('#dept_emd').focus();
            return false;
        }else if(state_emd ==''){
            $("#stateemdmsg").html("! Please Select State");
            $("#errordeptemd").show().delay(6000).fadeOut();
            $('#state_emd').css("border","1px solid #ec1313");
            $('#state_emd').focus();
            return false;
        }else if(secrytpe ==''){
            $("#secmsg").html("! Please Select Atleast One Security");
            $("#errorsec").show().delay(6000).fadeOut();
            $('#secrytpe').css("border","1px solid #ec1313");
            $('#secrytpe').focus();
            return false;
        }else if(secrytpe !='' && doc_no == ''){
            $("#typemsg").html("! Enter Required Data ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#doc_no').css("border","1px solid #ec1313");
            $('#doc_no').focus();
            return false;
        }else if(secrytpe !='' && usedamount == ''){
            $("#typemsg").html("! Please Enter Amount ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#fdamt_usdg').css("border","1px solid #ec1313");
            $('#fdamt_usdg').focus();
            return false;
        }else if(totl_amnt ==''){
            $("#totlamntmsg").html("! Please Enter Total Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else if(parseFloat(totl_amnt) != parseFloat(emdamnt)){
            $("#totlamntmsg").html("! Total Amount Should Be Matched With EMD Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else{
            return true;
        }
    });
    //Emd Edit Section
    $("#upusrsbmt").click(function(){
            var orgns = $("#orgnstion").val();
            var emddt = $("#emdd_dt").val(); 
            var emdamnt = $("#emd_amnt").val();
            var deptemd = $("#dept_emd").val();
            var emd_tender_no = $("#emd_tender_no").val();
            var state_emd = $("#state_emd").val(); 
            var totl_amnt= $("#totl_amnt").val();
            var secrytpe= $("#secrytpe").val();
            var doc_no = $("#doc_no").val();
            var usedamount = $("#fdamt_usdg").val();
        if(orgns ==''){
            $("#orgmsg").html("! Please Select Organization");
            $("#errororg").show().delay(6000).fadeOut();
            $('#orgnstion').css("border","1px solid #ec1313");
            $('#orgnstion').focus();
            return false;
        }else if(emddt ==''){
            $("#datemsg").html("! Please Provide Date");
            $("#errordate").show().delay(6000).fadeOut();
            $('#emdd_dt').css("border","1px solid #ec1313");
            $('#emdd_dt').focus();
            return false;
        }else if(emdamnt ==''){
            $("#emdmsg").html("! Provide The EMD Amount");
            $("#erroremd").show().delay(6000).fadeOut();
            $('#emdamnt').css("border","1px solid #ec1313");
            $('#emdamnt').focus();
            return false;
        }else if(emd_tender_no ==''){
            $("#tendernomsg").html("! Please Select Tender Number");
            $("#errortenderno").show().delay(6000).fadeOut();
            $('#emd_tender_no').css("border","1px solid #ec1313");
            $('#emd_tender_no').focus();
            return false;
        }else if(deptemd ==''){
            $("#deptemdmsg").html("! Please Select Department");
            $("#errordeptemd").show().delay(6000).fadeOut();
            $('#dept_emd').css("border","1px solid #ec1313");
            $('#dept_emd').focus();
            return false;
        }else if(state_emd ==''){
            $("#stateemdmsg").html("! Please Select State");
            $("#errorstateemd").show().delay(6000).fadeOut();
            $('#state_emd').css("border","1px solid #ec1313");
            $('#state_emd').focus();
            return false;
        }else if(secrytpe =='' && parseFloat(totl_amnt) != parseFloat(emdamnt)){
            $("#secmsg").html("! Please Select Atleast One More Security To Match the Amount");
            $("#errorsec").show().delay(6000).fadeOut();
            $('#secrytpe').css("border","1px solid #ec1313");
            $('#secrytpe').focus();
            return false;
        }else if(secrytpe !='' && doc_no == ''){
            $("#typemsg").html("! Enter Required Data ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#doc_no').css("border","1px solid #ec1313");
            $('#doc_no').focus();
            return false;
        }else if(secrytpe !='' && usedamount == ''){
            $("#typemsg").html("! Please Enter Amount ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#fdamt_usdg').css("border","1px solid #ec1313");
            $('#fdamt_usdg').focus();
            return false;
        }else if(totl_amnt ==''){
            $("#totlamntmsg").html("! Please Enter Total Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else if(parseFloat(totl_amnt) != parseFloat(emdamnt)){
            $("#totlamntmsg").html("! Total Amount Should Be Matched With EMD Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else{
            return true;
        }
    });
    //CPBG ADD SECTion
    $("#cpbgsbmt").click(function(){
        var cpbg_tender_no = $("#cpbg_tender_no").val(); 
        var orgnstion = $("#orgnstion").val();
        var dept_cpbg = $("#dept_cpbg").val();
        var state_cpbg = $("#state_cpbg").val();
        var cpbg_amnt = $("#cpbg_amnt").val();
        var cpbgd_dt = $("#cpbgd_dt").val();
        var return_dt = $("#return_dt").val();
        var secrytpe= $("#secrytpe").val();
        var doc_no = $("#doc_no").val();
        var usedamount = $("#fdamt_usdg").val();
        var totl_amnt= $("#totl_amnt").val();
        if(cpbg_tender_no ==''){
            $("#tendermsg").html("! Please Select Tender");
            $("#errortender").show().delay(6000).fadeOut();
            $('#cpbg_tender_no').css("border","1px solid #ec1313");
            $('#cpbg_tender_no').focus();
            return false;
        }else if(orgnstion ==''){
            $("#orgnstionmsg").html("! Please Select Organization");
            $("#errororgnstion").show().delay(6000).fadeOut();
            $('#orgnstion').css("border","1px solid #ec1313");
            $('#orgnstion').focus();
            return false;
        }else if(dept_cpbg ==''){
            $("#deptmsg").html("! Please Enter Department");
            $("#errordept").show().delay(6000).fadeOut();
            $('#dept_cpbg').css("border","1px solid #ec1313");
            $('#dept_cpbg').focus();
            return false;
        }/*else if(state_cpbg ==''){
            $("#statemsg").html("! Please Enter State");
            $("#errorstate").show().delay(6000).fadeOut();
            $('#state_cpbg').css("border","1px solid #ec1313");
            $('#state_cpbg').focus();
            return false;
        }*/
        else if(cpbg_amnt ==''){
            $("#amountmsg").html("! Please Enter CPBG Amount");
            $("#erroramount").show().delay(6000).fadeOut();
            $('#cpbg_amnt').css("border","1px solid #ec1313");
            $('#cpbg_amnt').focus();
            return false;
        }else if(cpbgd_dt ==''){
            $("#datemsg").html("! Please Select Date");
            $("#errordate").show().delay(6000).fadeOut();
            $('#cpbgd_dt').css("border","1px solid #ec1313");
            $('#cpbgd_dt').focus();
            return false;
        }else if(return_dt ==''){
            $("#rtdatemsg").html("! Please Select Return Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if( Date.parse(cpbgd_dt) > Date.parse(return_dt)){
            $("#rtdatemsg").html("! Return Date should be greater than CPBG Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if(secrytpe ==''){
            $("#secmsg").html("! Please Select Atleast One Security");
            $("#errorsec").show().delay(6000).fadeOut();
            $('#secrytpe').css("border","1px solid #ec1313");
            $('#secrytpe').focus();
            return false;
        }else if(secrytpe !='' && doc_no == ''){
            $("#typemsg").html("! Enter Required Data ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#doc_no').css("border","1px solid #ec1313");
            $('#doc_no').focus();
            return false;
        }else if(secrytpe !='' && usedamount == ''){
            $("#typemsg").html("! Please Enter Amount ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#fdamt_usdg').css("border","1px solid #ec1313");
            $('#fdamt_usdg').focus();
            return false;
        }else if(totl_amnt ==''){
            $("#totlamntmsg").html("! Please Enter Total Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else if(parseFloat(totl_amnt) != parseFloat(cpbg_amnt)){
            $("#totlamntmsg").html("! Total Amount Should Be Matched With CPBG Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else{
            return true;
        }
    });
    
    //SPBG ADD SECTION
    $("#spbgsbmt").click(function(){
        var spbg_tender_no = $("#spbg_tender_no").val(); 
        var orgnstion = $("#orgnstion").val();
        var spbg_dept = $("#spbg_dept").val();
        var state_spbg = $("#state_spbg").val();
        var spbg_amnt = $("#spbg_amnt").val();
        var spbgd_dt = $("#spbgd_dt").val();
        var return_dt = $("#return_dt").val();
        var secrytpe= $("#secrytpe").val();
        var doc_no = $("#doc_no").val();
        var usedamount = $("#fdamt_usdg").val();
        var totl_amnt= $("#totl_amnt").val();
        if(spbg_tender_no ==''){
            $("#tendermsg").html("! Please Select Tender");
            $("#errortender").show().delay(6000).fadeOut();
            $('#spbg_tender_no').css("border","1px solid #ec1313");
            $('#spbg_tender_no').focus();
            return false;
        }else if(orgnstion ==''){
            $("#orgnstionmsg").html("! Please Select Organization");
            $("#errororgnstion").show().delay(6000).fadeOut();
            $('#orgnstion').css("border","1px solid #ec1313");
            $('#orgnstion').focus();
            return false;
        }else if(spbg_dept ==''){
            $("#deptmsg").html("! Please Enter Department");
            $("#errordept").show().delay(6000).fadeOut();
            $('#spbg_dept').css("border","1px solid #ec1313");
            $('#spbg_dept').focus();
            return false;
        }else if(spbg_amnt ==''){
            $("#amountmsg").html("! Please Enter SPBG Amount");
            $("#erroramount").show().delay(6000).fadeOut();
            $('#spbg_amnt').css("border","1px solid #ec1313");
            $('#spbg_amnt').focus();
            return false;
        }else if(spbgd_dt ==''){
            $("#datemsg").html("! Please Select Date");
            $("#errordate").show().delay(6000).fadeOut();
            $('#spbgd_dt').css("border","1px solid #ec1313");
            $('#spbgd_dt').focus();
            return false;
        }else if(return_dt ==''){
            $("#rtdatemsg").html("! Please Select Return Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if( Date.parse(spbgd_dt) > Date.parse(return_dt)){
            $("#rtdatemsg").html("! Return Date should be greater than SPBG Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if(secrytpe ==''){
            $("#secmsg").html("! Please Select Atleast One Security");
            $("#errorsec").show().delay(6000).fadeOut();
            $('#secrytpe').css("border","1px solid #ec1313");
            $('#secrytpe').focus();
            return false;
        }else if(secrytpe !='' && doc_no == ''){
            $("#typemsg").html("! Enter Required Data ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#doc_no').css("border","1px solid #ec1313");
            $('#doc_no').focus();
            return false;
        }else if(secrytpe !='' && usedamount == ''){
            $("#typemsg").html("! Please Enter Amount ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#fdamt_usdg').css("border","1px solid #ec1313");
            $('#fdamt_usdg').focus();
            return false;
        }else if(totl_amnt ==''){
            $("#totlamntmsg").html("! Please Enter Total Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else if(parseFloat(totl_amnt) != parseFloat(spbg_amnt)){
            $("#totlamntmsg").html("! Total Amount Should Be Matched With SPBG Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else{
            return true;
        }
    });
    //Edit SPBG
    $("#upsprsbmt").click(function(){
        var spbg_tender_no = $("#spbg_tender_no").val(); 
        var orgnstion = $("#orgnstion").val();
        var spbg_dept = $("#spbg_dept").val();
        var state_spbg = $("#state_spbg").val();
        var spbg_amnt = $("#spbg_amnt").val();
        var spbgd_dt = $("#spbgd_dt").val();
        var return_dt = $("#return_dt").val();
        var totl_amnt= $("#totl_amnt").val();
        if(spbg_tender_no ==''){
            $("#tendermsg").html("! Please Select Tender");
            $("#errortender").show().delay(6000).fadeOut();
            $('#spbg_tender_no').css("border","1px solid #ec1313");
            $('#spbg_tender_no').focus();
            return false;
        }else if(orgnstion ==''){
            $("#orgnstionmsg").html("! Please Select Organization");
            $("#errororgnstion").show().delay(6000).fadeOut();
            $('#orgnstion').css("border","1px solid #ec1313");
            $('#orgnstion').focus();
            return false;
        }else if(spbg_dept ==''){
            $("#deptmsg").html("! Please Enter Department");
            $("#errordept").show().delay(6000).fadeOut();
            $('#spbg_dept').css("border","1px solid #ec1313");
            $('#spbg_dept').focus();
            return false;
        }else if(spbg_amnt ==''){
            $("#amountmsg").html("! Please Enter SPBG Amount");
            $("#erroramount").show().delay(6000).fadeOut();
            $('#spbg_amnt').css("border","1px solid #ec1313");
            $('#spbg_amnt').focus();
            return false;
        }else if(spbgd_dt ==''){
            $("#datemsg").html("! Please Select Date");
            $("#errordate").show().delay(6000).fadeOut();
            $('#spbgd_dt').css("border","1px solid #ec1313");
            $('#spbgd_dt').focus();
            return false;
        }else if(return_dt ==''){
            $("#rtdatemsg").html("! Please Select Return Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if( Date.parse(spbgd_dt) > Date.parse(return_dt)){
            $("#rtdatemsg").html("! Return Date should be greater than SPBG Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if(totl_amnt ==''){
            $("#totlamntmsg").html("! Please Enter Total Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else if(parseFloat(totl_amnt) != parseFloat(spbg_amnt)){
            $("#totlamntmsg").html("! Total Amount Should Be Matched With SPBG Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else{
            return true;
        }
    });
    // aps security add section validation
    $("#apssbmt").click(function(){
        var aps_tender_no = $("#aps_tender_no").val();
        var orgnstion = $("#orgnstion").val();
        var dept_aps = $("#dept_aps").val();
        var state_aps = $("#state_aps").val();
        var aps_amnt = $("#aps_amnt").val();
        var apsd_dt = $("#apsd_dt").val();
        var return_dt = $("#return_dt").val();
        var secrytpe= $("#secrytpe").val();
        var doc_no = $("#doc_no").val();
        var usedamount = $("#fdamt_usdg").val();
        var totl_amnt= $("#totl_amnt").val();
        if(aps_tender_no ==''){
            $("#tendermsg").html("! Please Select Tender");
            $("#errortender").show().delay(6000).fadeOut();
            $('#aps_tender_no').css("border","1px solid #ec1313");
            $('#aps_tender_no').focus();
            return false;
        }else if(orgnstion ==''){
            $("#orgnstionmsg").html("! Please Select Organization");
            $("#errororgnstion").show().delay(6000).fadeOut();
            $('#orgnstion').css("border","1px solid #ec1313");
            $('#orgnstion').focus();
            return false;
        }else if(dept_aps ==''){
            $("#deptmsg").html("! Please Enter Department");
            $("#errordept").show().delay(6000).fadeOut();
            $('#dept_aps').css("border","1px solid #ec1313");
            $('#dept_aps').focus();
            return false;
        }else if(state_aps ==''){
            $("#statemsg").html("! Please Enter State");
            $("#errorstate").show().delay(6000).fadeOut();
            $('#state_aps').css("border","1px solid #ec1313");
            $('#state_aps').focus();
            return false;
        }else if(aps_amnt ==''){
            $("#amountmsg").html("! Please Enter APS Amount");
            $("#erroramount").show().delay(6000).fadeOut();
            $('#aps_amnt').css("border","1px solid #ec1313");
            $('#aps_amnt').focus();
            return false;
        }else if(apsd_dt ==''){
            $("#datemsg").html("! Please Select Date");
            $("#errordate").show().delay(6000).fadeOut();
            $('#apsd_dt').css("border","1px solid #ec1313");
            $('#apsd_dt').focus();
            return false;
        }else if(return_dt ==''){
            $("#rtdatemsg").html("! Please Select Return Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if( Date.parse(apsd_dt) > Date.parse(return_dt)){
            $("#rtdatemsg").html("! Return Date should be greater than APS Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if(secrytpe =='' && parseInt(totl_amnt) != parseInt(aps_amnt)){
            $("#secmsg").html("! Please Select Atleast One Security");
            $("#errorsec").show().delay(6000).fadeOut();
            $('#secrytpe').css("border","1px solid #ec1313");
            $('#secrytpe').focus();
            return false;
        }else if(secrytpe !='' && doc_no == ''){
            $("#typemsg").html("! Enter Required Data ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#doc_no').css("border","1px solid #ec1313");
            $('#doc_no').focus();
            return false;
        }else if(parseFloat(totl_amnt) != parseFloat(aps_amnt)){
            $("#totlamntmsg").html("! Total Amount Should Be Matched With SPBG Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else{
            return true;
        } 
    });
    // aps security edit section validation
    $("#apseditsbmt").click(function(){
        var aps_tender_no = $("#aps_tender_no").val();
        var orgnstion = $("#orgnstion").val();
        var dept_aps = $("#dept_aps").val();
        var state_aps = $("#state_aps").val();
        var aps_amnt = $("#aps_amnt").val();
        var apsd_dt = $("#apsd_dt").val();
        var return_dt = $("#return_dt").val();
        var secrytpe= $("#secrytpe").val();
        var doc_no = $("#doc_no").val();
        var usedamount = $("#fdamt_usdg").val();
        var totl_amnt= $("#totl_amnt").val();
        if(aps_tender_no ==''){
            $("#tendermsg").html("! Please Select Tender");
            $("#errortender").show().delay(6000).fadeOut();
            $('#aps_tender_no').css("border","1px solid #ec1313");
            $('#aps_tender_no').focus();
            return false;
        }else if(orgnstion ==''){
            $("#orgnstionmsg").html("! Please Select Organization");
            $("#errororgnstion").show().delay(6000).fadeOut();
            $('#orgnstion').css("border","1px solid #ec1313");
            $('#orgnstion').focus();
            return false;
        }else if(dept_aps ==''){
            $("#deptmsg").html("! Please Enter Department");
            $("#errordept").show().delay(6000).fadeOut();
            $('#dept_aps').css("border","1px solid #ec1313");
            $('#dept_aps').focus();
            return false;
        }else if(state_aps ==''){
            $("#statemsg").html("! Please Enter State");
            $("#errorstate").show().delay(6000).fadeOut();
            $('#state_aps').css("border","1px solid #ec1313");
            $('#state_aps').focus();
            return false;
        }else if(aps_amnt ==''){
            $("#amountmsg").html("! Please Enter APS Amount");
            $("#erroramount").show().delay(6000).fadeOut();
            $('#aps_amnt').css("border","1px solid #ec1313");
            $('#aps_amnt').focus();
            return false;
        }else if(apsd_dt ==''){
            $("#datemsg").html("! Please Select Date");
            $("#errordate").show().delay(6000).fadeOut();
            $('#apsd_dt').css("border","1px solid #ec1313");
            $('#apsd_dt').focus();
            return false;
        }else if(return_dt ==''){
            $("#rtdatemsg").html("! Please Select Return Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if( Date.parse(apsd_dt) > Date.parse(return_dt)){
            $("#rtdatemsg").html("! Return Date should be greater than APS Date");
            $("#errorrtdate").show().delay(6000).fadeOut();
            $('#return_dt').css("border","1px solid #ec1313");
            $('#return_dt').focus();
            return false;
        }else if(secrytpe =='' && parseInt(totl_amnt) != parseInt(aps_amnt)){
            $("#secmsg").html("! Please Select Security To Match The Total Value");
            $("#errorsec").show().delay(6000).fadeOut();
            $('#secrytpe').css("border","1px solid #ec1313");
            $('#secrytpe').focus();
            return false;
        }else if(secrytpe !='' && doc_no == ''){
            $("#typemsg").html("! Enter Required Data ");
            $("#errortype").show().delay(6000).fadeOut();
            $('#doc_no').css("border","1px solid #ec1313");
            $('#doc_no').focus();
            return false;
        }else if(parseFloat(totl_amnt) != parseFloat(aps_amnt)){
            $("#totlamntmsg").html("! Total Amount Should Be Matched With SPBG Amount");
            $("#errortotlamnt").show().delay(6000).fadeOut();
            $('#totl_amnt').css("border","1px solid #ec1313");
            $('#totl_amnt').focus();
            return false;
        }else{
            return true;
        } 
    });
    $(".fdno_emd").change(function(){
        var fdid =$(this).val();
        var parameter = "FD";
        if(fdid !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{fdid:fdid,parameter:parameter},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("amtfd_emd").value = data.fd_amt;
                    document.getElementById("fdremnamt").value = data.remaingfd_amt;
                    document.getElementById("expirybd_date").value = data.fdexpr_date;
                    document.getElementById("bankfd_name").value = data.fd_banknm;
                    document.getElementById("bank_ifsc").value = data.bank_ifsc;
                    document.getElementById("fd_attach").value = data.fd_attach; 
                }
            });
        }else{
            document.getElementById("amtfd_emd").value = '';
            document.getElementById("fdremnamt").value = '';
            document.getElementById("expirybd_date").value = '';
            document.getElementById("bankfd_name").value = '';
            document.getElementById("bank_ifsc").value = '';
            document.getElementById("fd_attach").value = ''; 
        }
    });
    $(".bgno_emd").change(function(){
        var bgid =$(this).val();
        var parameter = "BG";
        if(bgid !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{bgid:bgid,parameter:parameter},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("amtbg_emd").value = data.bg_amnt;
                    document.getElementById("expirybd_date").value = data.bgexpr_dt;
                    document.getElementById("bg_bnknm").value = data.bg_bnknm;
                    document.getElementById("bgdoc_no").value = data.bgdoc_no;
                    document.getElementById("bg_attch").value = data.bg_attch;
                }
            });
        }else{
            document.getElementById("amtbg_emd").value = '';
            document.getElementById("expirybd_date").value = '';
            document.getElementById("bg_bnknm").value = '';
            document.getElementById("bgdoc_no").value = '';
            document.getElementById("bg_attch").value = '';
        }
    });
    $(".ddno_emd").change(function(){
        var ddid =$(this).val();
        var parameter = "DD";
        if(ddid !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{ddid:ddid,parameter:parameter},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("amtdd_emd").value = data.amtdd_emd;
                    document.getElementById("expirybd_date").value = data.ddexpr_date;
                    document.getElementById("dd_bnknm").value = data.dd_banknm;
                    document.getElementById("dd_attch").value = data.dd_attch;
                    document.getElementById("ddamt_usdg").value = data.amtdd_emd;
                }
            });
        }else{
            document.getElementById("amtdd_emd").value = '';
            document.getElementById("expirybd_date").value = '';
            document.getElementById("dd_bnknm").value = '';
            document.getElementById("dd_attch").value = '';
            document.getElementById("ddamt_usdg").value = '';
        }
    });
    $("#emd_tender_no").change(function(){
        var tenderno =$('#emd_tender_no').val();
        if(tenderno !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{tenderno:tenderno},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("dept_emd").value = data.departmentid; 
                    document.getElementById("dept_emds").value = data.department; 
                    document.getElementById("state_emd").value = data.stateid;
                    document.getElementById("state_emdv").value = data.state;
                    document.getElementById("tender_code").value = data.tendercode;
                    document.getElementById("tender_id").value = data.tenderid;
                    document.getElementById("wrkloct").value = data.wrkloct;
                }
            });
        }else{
            document.getElementById("dept_emds").value = ''; 
            document.getElementById("dept_emd").value = ''; 
            document.getElementById("state_emd").value = ''; 
            document.getElementById("state_emdv").value = ''; 
            document.getElementById("tender_code").value = ''; 
            document.getElementById("tender_id").value = ''; 
            document.getElementById("wrkloct").value = ''; 
        }
    });
    $("#cpbg_tender_no").change(function(){
        var cpbgtenderno =$('#cpbg_tender_no').val();
        var action = 'cpbgtender';
        if(cpbgtenderno !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{action:action,cpbgtenderno:cpbgtenderno},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("dept_cpbg").value = data.department; 
                    document.getElementById("dept_cpbgs").value = data.departmentid; 
                    document.getElementById("state_cpbg").value = data.stateid;
                    document.getElementById("state_cpbgv").value = data.state;
                    if(data.organisation == 1){
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><select name="orgnstion" id="orgnstion" class="form-control"><option value="">---Select---</option><option value="1">Surya International</option><option value="2">Suryam International Private Limited</option><option value="3">Wattplus Energy Pvt Ltd</option><option value="4">Surya International Enterprise Private Limited</option><option value="5">IYRO INDUSTRY</option><option value="6">Moneymela Fintech pvt. Ltd</option><option value="7">Solarative solution pvt ltd </option></select>';
                    }else{
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><input type="text" id="orgnstion" name="orgnstion" class="form-control" placeholder="Enter Department" autocomplete="off" readonly value="">';
                    }
                }
            });
        }else{
            document.getElementById("dept_cpbgs").value = ''; 
            document.getElementById("dept_cpbg").value = ''; 
            document.getElementById("state_cpbg").value = ''; 
            document.getElementById("state_cpbgv").value = '';
            document.getElementById("orgnstion").value = '';

        }
        
    });
    $("#spbg_tender_no").change(function(){
        var spbgtenderno =$('#spbg_tender_no').val();
        var action = 'spbgtender';
        if(spbgtenderno !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{action:action,spbgtenderno:spbgtenderno},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("spbg_dept").value = data.departmentid; 
                    document.getElementById("spbg_depts").value = data.department; 
                    document.getElementById("state_spbg").value = data.stateid;
                    document.getElementById("state_spbgv").value = data.state;
                    if(data.organisation == 1){
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="spbg_dt">Organisation</label><select name="orgnstion" id="orgnstion" class="form-control"><option value="">---Select---</option><option value="1">Surya International</option><option value="2">Suryam International Private Limited</option><option value="3">Wattplus Energy Pvt Ltd</option><option value="4">Surya International Enterprise Private Limited</option><option value="5">IYRO INDUSTRY</option><option value="6">Moneymela Fintech pvt. Ltd</option><option value="7">Solarative solution pvt ltd </option></select>';
                    }else{
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><input type="text" id="orgnstion" name="orgnstion" class="form-control" placeholder="Enter Department" autocomplete="off" readonly value="">';
                        document.getElementById("orgnstion").value = data.organisation; 
                    }
                }
            });
        }else{
            document.getElementById("spbg_depts").value = ''; 
            document.getElementById("spbg_dept").value = ''; 
            document.getElementById("state_spbg").value = ''; 
            document.getElementById("state_spbgv").value = '';
            document.getElementById("orgnstion").value = '';

        }
        
    });
    $("#aps_tender_no").change(function(){
        var apstenderno =$('#aps_tender_no').val();
        var action = 'apstender';
        if(apstenderno !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{action:action,apstenderno:apstenderno},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("dept_aps").value = data.department; 
                    document.getElementById("dept_apss").value = data.departmentid; 
                    document.getElementById("state_aps").value = data.stateid;
                    document.getElementById("state_apsv").value = data.state;
                    if(data.organisation == 1){
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><select name="orgnstion" id="orgnstion" class="form-control"><option value="">---Select---</option><option value="1">Surya International</option><option value="2">Suryam International Private Limited</option><option value="3">Wattplus Energy Pvt Ltd</option><option value="4">Surya International Enterprise Private Limited</option><option value="5">IYRO INDUSTRY</option><option value="6">Moneymela Fintech pvt. Ltd</option><option value="7">Solarative solution pvt ltd </option></select>';
                    }else{
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><input type="text" id="orgnstion" name="orgnstion" class="form-control" placeholder="Enter Department" autocomplete="off" readonly value="">';
                    }
                }
            });
        }else{
            document.getElementById("dept_apss").value = ''; 
            document.getElementById("dept_aps").value = ''; 
            document.getElementById("state_aps").value = ''; 
            document.getElementById("state_apsv").value = '';
            document.getElementById("orgnstion").value = '';

        }
        
    });
    //Clock
    startclock ();
}) ;

/* FD section function*/

/* FD section function*/
//For Remaining FD Amount
function addUsda(){
    var fdamnt= 0;
    var fdusdamt = 0;
    var fdramount = 0;
    var ramtfd_emd = 0;
    var obj = document.getElementsByTagName("*");
    for(var i=0; i < obj.length; i++) {
        if(obj[i].name == "amtfd_emd[]") {
            var fdamnt = obj[i].value;
        }
        if(obj[i].name == "fdremnamt[]"){
            var fdramount = obj[i].value;
        }
        if(obj[i].name == "fdamt_usdg[]") {
            var fdusdamt = obj[i].value;
        }
        if(obj[i].name == "ramtfd_emd[]") {
            var ramtfd_emd = obj[i].value;
            if(parseFloat(fdusdamt) > parseFloat(ramtfd_emd)){
                alert("Enterd Amount Should be Less Or Equal to Remaining Amount");
                document.getElementById("fdamt_usdg").value = '';
            }
            /*if(fdamnt == fdramount){
                obj[i].value =(parseFloat(fdamnt) - parseFloat(fdusdamt));
                var rnmamnti = obj[i].value;
            }else{
                obj[i].value =(parseFloat(fdramount) - parseFloat(fdusdamt));
                var rnmamnte = obj[i].value;
            }*/
        }
    }
}
//For Remaining BG,EMD,CPBG,SPBG,APS Amount
/*function addsecurityUsda(){
    var fdamnt= 0;
    var fdusdamt = 0;
    var obj = document.getElementsByTagName("*");
    for(var i=0; i < obj.length; i++) {
        if(obj[i].name == "amtfd_emd[]") {
            var fdamnt = obj[i].value;
        }
        if(obj[i].name == "fdamt_usdg[]") {
            var fdusdamt = obj[i].value;
            if(parseFloat(fdusdamt) != parseFloat(fdamnt)){
                alert("Amount Should be equal to Bg amount");
                document.getElementById("fdamt_usdg").value = '';
            }
        }
    }
}*/
//total value 
$(document).on("keyup", "input[type='text']",  function() {
      var sumtolv = 0;
        $(".tolval").each(function(){
                sumtolv += +$(this).val();
            });
        $(".totl_amnt").val(sumtolv.toFixed(2));

});

/////
function docnochange(docid,sectype,rowid,organisation){
    $('#loadalldeatils'+rowid).load('getfinancedetails.php?docid='+docid+'&sectype='+sectype+'&rowid='+rowid+'&organisation='+organisation).fadeIn('fast');
}

//move to respective page
/*function docnochangefunc(docid,sectype,rowid,organisation){
    $('#loadaptbl'+rowid).load('getothersdetails.php?docid='+docid+'&sectype='+sectype+'&rowid='+rowid+'&organisation='+organisation).fadeIn('fast');
}*/
