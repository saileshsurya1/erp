$(document).ready(function(){
    getSessionVls();
    // getActiveMenu();
});

function getSessionVls(){
    $.ajax({
        url:'php_function/add_bonus_request.php',
        type:'POST',
        data:{action:'sessionArrayCheck'},
        success:function(values){
            // console.log('Session Values :- '+values);
        }
    });
}





//************ Excel & PDF Start


function allDownloadWithExcel(checkVls, aprvCncl){
    var actVls = localStorage.getItem('actVls');
    var ths;
    if(checkVls!='approvePending'){
        if (actVls=='All') {
            ths = $('#listing_tableID th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Approved'){
            ths = $('#listing_tableID1 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Pending'){
            ths = $('#listing_tableID2 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Hold'){
            ths = $('#listing_tableID3 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Recheck'){
            ths = $('#listing_tableID4 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Reject'){
            ths = $('#listing_tableID5 th').map(function () {
                return $(this).text();
            });
        }
    }else{
        if(actVls=='Pending'){
            ths = $('#listing_tableID1 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Recheck'){
            ths = $('#listing_tableID2 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Hold'){
            ths = $('#listing_tableID3 th').map(function () {
                return $(this).text();
            });
        }
    }
    
    var tag = '';
    for (var i = 0; i < ths.length; i++) {
        var cnt = i+1;
        var tagVls = document.getElementById(ths[i]).checked;
        if (tagVls == true) {
            if (ths.length==cnt) {
                tag += ths[i]+'|'+i;
            }else{
                tag += ths[i]+'|'+i+',';
            }
        }
    }
    

    var actVls, frm_date, to_date, aprsReqNoVls;
    actVls = localStorage.getItem('actVls');
    frm_date = $('#frmDates').val();
    to_date = $('#toDates').val();
    aprsReqNoVls = $('#aprsReqNoVls').val();
    
    // console.log(actVls+'----'+frm_date+'----'+to_date+'----'+aprsReqNoVls+'----'+checkVls);
    // return false;
    if(aprvCncl=='aprv'){
        window.location.href="excelFileDownload.php?frm_date="+frm_date+"&to_date="+to_date+"&aprsReqNoVls="+aprsReqNoVls+"&actVls="+actVls+"&tag="+tag+"&checkVls="+checkVls;
    }
    if(aprvCncl=='cncl'){
        window.location.href="cancelExcelFileDownload.php?frm_date="+frm_date+"&to_date="+to_date+"&aprsReqNoVls="+aprsReqNoVls+"&actVls="+actVls+"&tag="+tag+"&checkVls="+checkVls;
    }
    
}



function allDownloadWithPDF(checkVls,aprvCncl){
    var tabNum = localStorage.getItem('tabNum');
    var actVls = localStorage.getItem('actVls');
    var ths;
    if(checkVls!='approvePending'){
        if (actVls=='All') {
            ths = $('#listing_tableID th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Approved'){
            ths = $('#listing_tableID1 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Pending'){
            ths = $('#listing_tableID2 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Hold'){
            ths = $('#listing_tableID3 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Recheck'){
            ths = $('#listing_tableID4 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Reject'){
            ths = $('#listing_tableID5 th').map(function () {
                return $(this).text();
            });
        }
    }else{
        if(actVls=='Pending'){
            ths = $('#listing_tableID1 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Recheck'){
            ths = $('#listing_tableID2 th').map(function () {
                return $(this).text();
            });
        }
        if(actVls=='Hold'){
            ths = $('#listing_tableID3 th').map(function () {
                return $(this).text();
            });
        }
    }
      

    var actVls, frm_date, to_date, aprsReqNoVls;
    actVls = localStorage.getItem('actVls');
    frm_date = $('#frmDates').val();
    to_date = $('#toDates').val();
    aprsReqNoVls = $('#aprsReqNoVls').val();
    
    // console.log(actVls+'----'+frm_date+'----'+to_date+'----'+aprsReqNoVls+'----'+checkVls+'----'+tabNum);
    // return false;
    if(aprvCncl=='aprv'){
        window.location.href="pdfFileDownload.php?frm_date="+frm_date+"&to_date="+to_date+"&aprsReqNoVls="+aprsReqNoVls+"&actVls="+actVls+"&checkVls="+checkVls+"&tabNum="+tabNum;
    }
    if(aprvCncl=='cncl'){
        window.location.href="cancelPdfFileDownload.php?frm_date="+frm_date+"&to_date="+to_date+"&aprsReqNoVls="+aprsReqNoVls+"&actVls="+actVls+"&checkVls="+checkVls+"&tabNum="+tabNum;
    }
}

//************ Excel & PDF End



//*********************DaTE Start
$('#id_date').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date1').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date2').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date3').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date4').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date5').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date6').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date7').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date8').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date9').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date10').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date11').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
$('#id_date12').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: "YYYY-MM-DD",
    //format: "YYYY-MM-DD hh:mm:ss A",
    icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
});
//*********************DaTE End



//*******************************New DPR Employee List */
function getEmployeeList(n, empId='00', createdByList='000', addData='0000'){
    if(createdByList=='000'){
        var actionVls = 'employeeListCheck';
    }else{
        var actionVls = 'createdByListCheck';
    }
    if(addData=='0000'){
        var addDataVls = '0000';
    }else{
        var addDataVls = 'addData';
    }
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:actionVls,addDataVls:addDataVls},
        success:function(values){
            var json_value = JSON.parse(values);
            var tag = '';
            if(createdByList=='000'){
                tag += '<option value="">---Employee Name---</option>';
            }else{
                tag += '<option value="">---Created By---</option>';
            }
            for(var i="0"; i < json_value.length; i++){
                if(createdByList=='000'){
                    if(addData!='0000'){
                        tag += '<option value="'+json_value[i]['ids']+'">'+json_value[i]['empName']+'</option>';
                    }else{
                        tag += '<option value="'+json_value[i]['ids']+'"';
                        if(empId==json_value[i]['ids']){tag +='selected';}
                        tag += '>'+json_value[i]['empName']+'</option>';
                    }
                }else{
                    tag += '<option value="'+json_value[i]['ids']+'">'+json_value[i]['empName']+'</option>';
                }
            }
            $('#emp_name_'+n).html(tag);
            $('#createdBy').html(tag);
            $('#apr_createdBy').html(tag);
            $('#pending_createdBy').html(tag);
            $('#hold_createdBy').html(tag);
            $('#recheck_createdBy').html(tag);
            $('#reject_createdBy').html(tag);
            //------------
            $('#createdBy_'+n).html(tag);
        }
    });
}
function getEmpDtls(empIds, n){
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:'singleEmpDetails',empIds:empIds},
        success:function(values){
            // console.log('singleEmpDetails :'+values+', empIds'+empIds);
            // return false;
                $('#positionId_'+n).html('');
                $('#deptId_'+n).html('');
                $('#orgId_'+n).html('');
                $('#locId_'+n).html('');
                $('#positionVls_'+n).val('');
                $('#deptVls_'+n).val('');
                $('#orgVls_'+n).val('');
                $('#locVls_'+n).val('');
            if(values!='' && values!=null){
                var json_value = JSON.parse(values);
                $('#positionId_'+n).html(json_value['position']);
                $('#deptId_'+n).html(json_value['dept_name']);
                $('#orgId_'+n).html(json_value['organisation']);
                $('#locId_'+n).html(json_value['lname']);
                $('#positionVls_'+n).val(json_value['position']);
                $('#deptVls_'+n).val(json_value['deptIds']);
                $('#orgVls_'+n).val(json_value['orgIds']);
                $('#locVls_'+n).val(json_value['lIds']);
            }
        }
    });
}
function addClm(){
    var idCount = $('#idCount').val();
    var num = parseInt(idCount)+1;
    getEmployeeList(num);
    $('#idCount').val(num);
    
    var idCountShow = $('#idCountShow').val();
    var numss = parseInt(idCountShow)+1;
    $('#idCountShow').val(numss);

    var tag = '';
    tag += '<tr id="tr'+num+'">';
        tag += '<td>'+num+'</td>';
        tag += '<td><select name="emp_name_list[]" id="emp_name_'+num+'" class="form-control selectized select2" onchange="getEmpDtls(this.value, '+num+'); empNameValidate('+num+', this.value);"></select></td>';
        tag += '<td id="positionId_'+num+'"></td>';
        tag += '<td id="deptId_'+num+'"></td>';
        tag += '<td id="orgId_'+num+'"></td>';
        tag += '<td id="locId_'+num+'"></td>';
        tag += '<td><textarea id="reasonVls_'+num+'" name="reasonVls[]" rows="3" cols="50" onkeyup="reasonVlsFn('+num+',this.value)"></textarea></td>';
        // <button type="button" class="btn btn-primary btn-xs add_field_button" onclick="addClm()"><i class="fa fa-plus fa-fw"></i></button> &#x00A0; 
        tag += '<td><button type="button" class="btn btn-danger btn-xs add_field_button" style="padding:1px 7px 1px 7px;" onclick="removeClm('+num+')"><i class="fa fa-trash"></i></button><input type="hidden" name="positionVls[]" id="positionVls_'+num+'"><input type="hidden" name="deptVls[]" id="deptVls_'+num+'"><input type="hidden" name="orgVls[]" id="orgVls_'+num+'"><input type="hidden" name="locVls[]" id="locVls_'+num+'"></td>';
    tag += '</tr>';
    $('#empDetailsListId').append(tag);
    $("#emp_name_"+num).select2();
}
function removeClm(n){
    var idCountShow = $('#idCountShow').val();
    if(parseInt(idCountShow) > 1){
        $('#tr'+n).remove();
        $('#idCountShow').val(parseInt(idCountShow)-1);
    }
}



//******************Submit */

function dprEmpListSubmit(){
    var idCount = $('#idCount').val();

    var from_dates = $('.from_dates').val();
    var to_dates = $('.to_dates').val();
    var user_messages = $('.user_messages').val();
    var frmChk = '1';
    var toChk = '1';
    var user_msg = '1';
    var toChkEmp = '1';
    var reasonVlsChk = '1';
    var empNameVls = [];
    for(var x=1; x<=idCount; x++){
        var reasonVls = $('#reasonVls_'+x).val();
        var emp_name_vls = $('#emp_name_'+x).val();
        if(emp_name_vls!=undefined){
            $("#emp_name_"+x).css("border", "2px solid #ccc");
            $("#select2-emp_name_"+x+"-container").css("border", "2px solid #ccc");
            if(empNameVls.includes(emp_name_vls)==true){
                toChkEmp = '0';
                $("#emp_name_"+x).css("border", "2px solid #ec1313");
                $("#select2-emp_name_"+x+"-container").css("border", "2px solid #ec1313");
            }else{
                if(emp_name_vls!='' && emp_name_vls!='0'){
                    empNameVls.push(emp_name_vls);
                }else{
                    toChkEmp = '2';
                    $("#emp_name_"+x).css("border", "2px solid #ec1313");
                    $("#select2-emp_name_"+x+"-container").css("border", "2px solid #ec1313");
                }
            }
        }
        if(reasonVls!=undefined && reasonVls==''){
            reasonVlsChk = '0';
            $("#reasonVls_"+x).css("border", "2px solid #ec1313");
        }
    }
    if (from_dates=='' || from_dates==null) {
        $(".from_dates").css("border", "2px solid #ec1313");
        $('#from_date_ErrorMSG').show();
        frmChk = '0';
    }else if (to_dates=='' || to_dates==null) {
        $(".to_dates").css("border", "2px solid #ec1313");
        $('#to_date_ErrorMSG').show();
        toChk = '0';
    }else if (user_messages=='' || user_messages==null) {
        $(".user_messages").css("border", "2px solid #ec1313");
        $('#user_messages_ErrorMSG').show();
        user_msg = '0';
    }else if(toChkEmp == '0'){
        alert("Please don't select duplicate Employee's Name...!!");
    }else if(toChkEmp == '2'){
        alert("Please select Employee's Name...!!");
    }else if(reasonVlsChk == '0'){
        alert("Please fillup in employee's reason box...!!");
    }
    if(frmChk == '1' && toChk == '1' && user_msg == '1' && toChkEmp == '1' && reasonVlsChk == '1'){
        var formData = new FormData(dprEmployeeFormData);
        // valuesCheck
        formData.append('action','dprEmployeeFormDataSubmit');
        $.ajax({
            url:'php_function/add_dpr_emp_request.php',
            type:'POST',
            data:formData,
            contentType:false,
            processData:false,
            success:function(values){
                // console.log('values :- '+values);
                // return false;
                if (values.trim()=='1') {
                    swal({
                        title: 'Submited Successfully !',
                        text: 'DPR Relax',
                        type: 'success',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_emp_own_list.php';
                    });
                }else{
                    swal({
                        title: 'Submited Not Successfully !',
                        text: 'DPR Relax',
                        type: 'danger',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_emp_own_list.php';
                    });
                }
            }
        });
    }   
}

/*
function dprEmpListSubmit(){ // just backup
    var from_dates = $('.from_dates').val();
    var to_dates = $('.to_dates').val();
    var dpr_emp_name = $('.dpr_emp_name').val();
    var reasonVls = $('.reasonVls').val();
    var frmChk = '1';
    var toChk = '1';
    var toChkEmp = '1';
    var reasonVlsChk = '1';
    if (from_dates=='' || from_dates==null) {
        $(".from_dates").css("border", "2px solid #ec1313");
        $('#from_date_ErrorMSG').show();
        frmChk = '0';
    }
    if (to_dates=='' || to_dates==null) {
        $(".to_dates").css("border", "2px solid #ec1313");
        $('#to_date_ErrorMSG').show();
        toChk = '0';
    }
    if(dpr_emp_name == ''){
        toChkEmp = '0';
    }
    if(reasonVls == ''){
        reasonVlsChk = '0';
    }
    if(frmChk == '1' && toChk == '1' && toChkEmp == '1' && reasonVlsChk == '1'){
        var formData = new FormData(dprEmployeeFormData);
        // valuesCheck
        formData.append('action','dprEmployeeFormDataSubmit');
        $.ajax({
            url:'php_function/add_dpr_emp_request.php',
            type:'POST',
            data:formData,
            contentType:false,
            processData:false,
            success:function(values){
                // console.log('values :- '+values);
                // return false;
                if (values.trim()=='1') {
                    swal({
                        title: 'Submited Successfully !',
                        text: 'DPR Relax',
                        type: 'success',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_emp_own_list.php';
                    });
                }else{
                    swal({
                        title: 'Submited Not Successfully !',
                        text: 'DPR Relax',
                        type: 'danger',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_emp_own_list.php';
                    });
                }
            }
        });
    }   
}
*/

function reasonVlsFn(n,vls){
    if(vls!=''){
        $("#reasonVls_"+n).css("border", "1px solid #2f2e2e");
    }else{
        $("#reasonVls_"+n).css("border", "2px solid #ec1313");
    }
}
function empNameValidate(n, empIds){
    if(empIds!=''){
        $("#emp_name_"+n).css("border", "1px solid #ccc");
        $("#select2-emp_name_"+n+"-container").css("border", "");
    }else{
        $("#emp_name_"+n).css("border", "1px solid #ec1313");
        $("#select2-emp_name_"+n+"-container").css("border", "2px solid #ec1313");
    }
}


function searchingDprAprDataFn(n,aprVl='0'){
    getDPRBodyFn(n,aprVl,'searching');
}

// Listing data fetching
function getDPRBodyFn(n,aprVl='0',searching='00'){
    var pageVls = localStorage.getItem('pageVls'); //---Mandatory
    var tbodyId = localStorage.getItem(pageVls+'_tbodyId_'+n); //---Mandatory
    var num = localStorage.getItem(pageVls+'_nums_'+n); //---Mandatory
    var getRows = $('#getRowsList'+num).val(); //---Mandatory
    var getRowsSearch = $('#getRowsListSearch'+num).val(); //---Mandatory
    var sortby = localStorage.getItem('sortby'); //---Mandatory for pagination
    var sortbyId = $('#sortbyId_'+n).val(); //---Mandatory for pagination
    var searchAllVls = localStorage.getItem('searchAllVls'); //---Mandatory for AllSearch
    // console.log('getRowsSearch'+getRows);

    // console.log('SKR : '+pageVls+'---'+tbodyId+'---'+num+'---'+getRows+'---'+getRowsSearch);
    
    //---Mandatory Start, If added search fields
    if (n==1) {
        var frm_date = $('.frm_date').val();
        var to_date = $('.to_date').val();
        var srch_req_no = $('.srch_req_no').val();
        var createdBy = $('.createdBy').val();
        var status = $('.status').val();
    }
    if (n==2) {
        var frm_date = $('.apr_frm_date').val();
        var to_date = $('.apr_to_date').val();
        var srch_req_no = $('.apr_srch_req_no').val();
        var createdBy = $('.apr_createdBy').val();
        var status = $('.apr_status').val();
    }
    if (n==3) {
        var frm_date = $('.pending_frm_date').val();
        var to_date = $('.pending_to_date').val();
        var srch_req_no = $('.pending_srch_req_no').val();
        var createdBy = $('.pending_createdBy').val();
        var status = $('.pending_status').val();
    }
    if (n==4) {
        var frm_date = $('.hold_frm_date').val();
        var to_date = $('.hold_to_date').val();
        var srch_req_no = $('.hold_srch_req_no').val();
        var createdBy = $('.hold_createdBy').val();
        var status = $('.hold_status').val();
    }
    if (n==5) {
        var frm_date = $('.recheck_frm_date').val();
        var to_date = $('.recheck_to_date').val();
        var srch_req_no = $('.recheck_srch_req_no').val();
        var createdBy = $('.recheck_createdBy').val();
        var status = $('.recheck_status').val();
    }
    if (n==6) {
        var frm_date = $('.reject_frm_date').val();
        var to_date = $('.reject_to_date').val();
        var srch_req_no = $('.reject_srch_req_no').val();
        var createdBy = $('.reject_createdBy').val();
        var status = $('.reject_status').val();
    }
    if(aprVl!='0'){
        if (n==1) {
            var frm_date = $('.pending_frm_date').val();
            var to_date = $('.pending_to_date').val();
            var srch_req_no = $('.pending_srch_req_no').val();
            var createdBy = $('.pending_createdBy').val();
            var status = $('.pending_status').val();
        }
        if (n==2) {
            var frm_date = $('.recheck_frm_date').val();
            var to_date = $('.recheck_to_date').val();
            var srch_req_no = $('.recheck_srch_req_no').val();
            var createdBy = $('.recheck_createdBy').val();
            var status = $('.recheck_status').val();
        }
        if (n==3) {
            var frm_date = $('.hold_frm_date').val();
            var to_date = $('.hold_to_date').val();
            var srch_req_no = $('.hold_srch_req_no').val();
            var createdBy = $('.hold_createdBy').val();
            var status = $('.hold_status').val();
        }
    }
    
    $('#frmDates').val(frm_date);
    $('#toDates').val(to_date);
    $('#AprsReqNoVls').val(srch_req_no);
    $('#createdByVls').val(createdBy);
    $('#statusVls').val(status);

    /*
// console.log(frm_date);
    if (org_name!='') {  //---Mandatory, If added search fields
        getRows = getRowsSearch;
    }
        */
    //---Mandatory End

    var bodyCheckVls='';
    if(pageVls=='add'){
        bodyCheckVls='allMyDprBodyCheck';
    }else if(pageVls=='all'){
        bodyCheckVls='allDprBodyCheck';
    }else if(pageVls=='pending'){
        bodyCheckVls='allMyPendingDprBodyCheck';
    }
    
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:bodyCheckVls,rows:getRows,num:num,sortby:sortby,sortbyId:sortbyId,searchAllVls:searchAllVls,frm_date:frm_date,to_date:to_date,srch_req_no:srch_req_no,createdBy:createdBy,statusVls:status},
        // beforeSend: function() {
        //     $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        // }, 
        success:function(values){
            // console.log('SKR_allMyDprBodyCheck :'+tbodyId);
            // console.log('SKR_Value :'+values);
            // console.log('valueCheck'+valueCheck);
            // <input type="hidden" id="count_rows_'.$num.'" value="'."$count_all".'">

            var json_data = JSON.parse(values);
            if(json_data['valueCheck']!='0'){
                var tag = "";
                var sltTag = "";
                sltTag += "<option value=''>----Select Request No----</option>";
                tag += '<input type="hidden" id="count_rows_'+json_data[0]['num']+'" value="'+json_data[0]['count_all']+'">';
                tag += '<input type="hidden" id="count_rows_a_'+json_data[0]['num']+'" value="'+json_data[0]['count_all_a']+'">';
                var sss = getRows.split('|');
                if(sss[0]!=0){
                    var numIncr = sss[0];
                }else{
                    var numIncr = 1;
                }
                for(var i = 0; i < json_data.length; i++){
                    var counterNum = parseInt(i)+parseInt(numIncr);
                    tag += "<tr>";
                    tag += "<td>"+counterNum+"</td>";
                    tag += "<td>"+json_data[i]['request_no']+"</td>";
                    tag += "<td onclick='main_emp_list_fn("+json_data[i]['ids']+")' class='emp_cursor_style' data-toggle='modal' data-target='#exampleModalLong'>"+json_data[i]['emp_rows_num']+"</td>";
                    tag += "<td>"+json_data[i]['from_date']+"</td>";
                    tag += "<td>"+json_data[i]['last_relaxation_date']+"</td>";
                    tag += "<td>"+json_data[i]['created_by_name']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['statusClr']+"'>"+json_data[i]['status']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['pendingDataColor']+"'>"+json_data[i]['pendingData']+"</td>";
                    tag += "<td>"+json_data[i]['created_on']+"</td>";
                    tag += "<td>";
                            /*
                        if(json_data[i]['stsVls']=='3'){
                            if(json_data[i]['created_by'] == json_data[i]['sessionid']){
                                tag += "<a href='#' onclick='dpr_emp_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+",1)' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a> &#x00A0 ";
                            }
                        }else{
                            tag += "<a href='#' onclick='dpr_emp_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+",1)' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a> &#x00A0 ";
                        }
                            */
                        tag += "<a href='#' onclick='dpr_emp_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+",1)' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a> &#x00A0 ";
                        if((json_data[i]['stsVls']=='0' || json_data[i]['stsVls']=='3') && json_data[i]['created_by'] == json_data[i]['sessionid']){
                            tag += "<a href='#' onclick='dpr_emp_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+",0)' style='text-decoration:none;' class='btn btn-warning btn-xs'><b>Edit</b></a>";
                        }
                    tag += "</td>";
                    tag += "</tr>";
                    sltTag += "<option value='"+json_data[i]['request_no']+"'>"+json_data[i]['request_no']+"</option>";
                    // getEmployeeList_a(i,'00','createdByList');
                }
            }else{
                var tag = "";
            }
            $('#'+tbodyId).html(tag); //---Mandatory " $('#'+tbodyId).html() "
            var count_rows = $('#count_rows_'+num).val();
            // console.log(count_rows);
            var count_rows_a = count_rows;
            if(searching!='00'){
                count_rows_a = $('#count_rows_a_'+num).val();
            }
            getTableEntriesVls(count_rows_a,getRows,num); //---Mandatory this function
            var countIds = localStorage.getItem('countIds');
            // $('#'+countIds+'_count').text(count_rows);
            // $('#count_'+num).text(json_data.length);
            $('#count_'+num).text(count_rows);
            // $('#srch_req_no_select').html(sltTag);
        }
    });
}



/*   Backup
// Listing data fetching
function getDPRBodyFn(n){
    var pageVls = localStorage.getItem('pageVls'); //---Mandatory
    var tbodyId = localStorage.getItem(pageVls+'_tbodyId_'+n); //---Mandatory
    var num = localStorage.getItem(pageVls+'_nums_'+n); //---Mandatory
    var getRows = $('#getRowsList'+num).val(); //---Mandatory
    var getRowsSearch = $('#getRowsListSearch'+num).val(); //---Mandatory

    // console.log('SKR : '+pageVls+'---'+tbodyId+'---'+num+'---'+getRows+'---'+getRowsSearch);
    
    //---Mandatory Start, If added search fields
    
    if (n==1) {
        var org_name = $('#org_name').val();
        var frm_date = $('.frm_date').val();
        var to_date = $('.to_date').val();
        var bonus_type = $('#bonus_type').val();
        var bonus_mode = $('#bonus_mode').val();
    }
    if (n==2) {
        var org_name = $('#appr_org_name').val();
        var frm_date = $('.appr_frm_date').val();
        var to_date = $('.appr_to_date').val();
        var bonus_type = $('#appr_bonus_type').val();
        var bonus_mode = $('#appr_bonus_mode').val();
    }
    if (n==3) {
        var org_name = $('#rej_org_name').val();
        var frm_date = $('.rej_frm_date').val();
        var to_date = $('.rej_to_date').val();
        var bonus_type = $('#rej_bonus_type').val();
        var bonus_mode = $('#rej_bonus_mode').val();
    }
    
    $('#orgName').val(org_name);
    $('#frmDates').val(frm_date);
    $('#toDates').val(to_date);
    $('#bonusTypes').val(bonus_type);
    $('#bonusModes').val(bonus_mode);
// console.log(frm_date);
    if (org_name!='') {  //---Mandatory, If added search fields
        getRows = getRowsSearch;
    }
        
    //---Mandatory End

    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:'allMyDprBodyCheck',rows:getRows,num:num},
        success:function(values){
            console.log('SKR :'+values);
            // console.log('valueCheck'+valueCheck);
            // <input type="hidden" id="count_rows_'.$num.'" value="'."$count_all".'">

            var json_data = JSON.parse(values);
            var tag = "";
            tag += '<input type="hidden" id="count_rows_'+json_data[0]['num']+'" value="'+json_data[0]['count_all']+'">';
            for(var i = 0; i < json_data.length; i++){
                var counterNum = i+1;
                tag += "<tr>";
                tag += "<td>"+counterNum+"</td>";
                tag += "<td>"+json_data[i]['request_no']+"</td>";
                tag += "<td onclick='main_emp_list_fn("+json_data[i]['ids']+")' class='emp_cursor_style' data-toggle='modal' data-target='#exampleModalLong'>"+json_data[i]['emp_rows_num']+"</td>";
                tag += "<td>"+json_data[i]['from_date']+"</td>";
                tag += "<td>"+json_data[i]['last_relaxation_date']+"</td>";
                tag += "<td style='font-weight: bold; "+json_data[i]['statusClr']+"'>"+json_data[i]['status']+"</td>";
                tag += "<td style='font-weight: bold; "+json_data[i]['pendingDataColor']+"'>"+json_data[i]['pendingData']+"</td>";
                tag += "<td>"+json_data[i]['created_on']+"</td>";
                tag += "<td>";
                    if((json_data[i]['stsVls']=='0' || json_data[i]['stsVls']=='3') && json_data[i]['created_by'] == json_data[i]['sessionid']){
                        tag += "<a href='dpr_emp_edit_form.php' onclick='dpr_emp_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+")' style='text-decoration:none;' class='btn btn-warning btn-xs'><b>Edit</b></a> &#x00A0 ";
                    }
                    if(json_data[i]['stsVls']=='3'){
                        if(json_data[i]['created_by'] == json_data[i]['sessionid']){
                            tag += "<a href='view_dpr_emp_details.php' onclick='dpr_emp_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+")' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a>";
                        }
                    }else{
                        tag += "<a href='view_dpr_emp_details.php' onclick='dpr_emp_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+")' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a>";
                    }
                tag += "</td>";
                tag += "</tr>";
            }
            $('#'+tbodyId).html(tag); //---Mandatory " $('#'+tbodyId).html() "
            var count_rows = $('#count_rows_'+num).val();
            // console.log(count_rows);
            getTableEntriesVls(count_rows,getRows,num); //---Mandatory this function
            var countIds = localStorage.getItem('countIds');
            // $('#'+countIds+'_count').text(count_rows);
            $('#count_'+num).text(count_rows);
        }
    });
}
*/

function getAllDprRelaxReqNoListFn(n){
    var pageVls = localStorage.getItem('pageVls'); //---Mandatory
    var num = localStorage.getItem(pageVls+'_nums_'+n); //---Mandatory
    var bodyCheckVls='';
    if(pageVls=='add'){
        bodyCheckVls='allMyDprBodyCheck';
    }else if(pageVls=='all'){
        bodyCheckVls='allDprBodyCheck';
    }else if(pageVls=='pending'){
        bodyCheckVls='allMyPendingDprBodyCheck';
    }
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:bodyCheckVls,num:num,getAllDprRelaxReqNoListFn:'getAllDprRelaxReqNoListFn'},
        success:function(values){
            // console.log('---Select Request No--- :'+values);
            var json_data = JSON.parse(values);
            var tag_a = '';
            tag_a += '<option value="">---Select Request No---</option>';
            for(var a = 0; a < json_data.length; a++){
                tag_a += '<option value="'+json_data[a]['request_no']+'">'+json_data[a]['request_no']+'</option>';
            }
            $('#srch_req_no_'+num).html(tag_a);
            $('#apr_srch_req_no_'+num).html(tag_a);
            $('#pending_srch_req_no_'+num).html(tag_a);
            $('#hold_srch_req_no_'+num).html(tag_a);
            $('#recheck_srch_req_no_'+num).html(tag_a);
            $('#reject_srch_req_no_'+num).html(tag_a);
        }
    });
}

function main_emp_list_fn(ids, cancelVls='0'){
    if(cancelVls!='0'){
        var empActionChk = 'allEmpInSingleCheckWithCancel';
    }else{
        var empActionChk = 'allEmpInSingleCheck';
    }
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:empActionChk,mainIds:ids},
        success:function(values){
            // console.log('values : '+values);
            // return false;
            var json_data = JSON.parse(values);
            var tag = "";
            for(var i = 0; i < json_data.length; i++){
                var counterNum = i+1;
                tag += "<tr>";
                tag += "<td>"+counterNum+"</td>";
                tag += "<td>"+json_data[i]['empName']+"</td>";
                tag += "<td>"+json_data[i]['position']+"</td>";
                tag += "<td>"+json_data[i]['dept_name']+"</td>";
                tag += "<td>"+json_data[i]['organisation']+"</td>";
                tag += "<td>"+json_data[i]['lname']+"</td>";
                tag += "</tr>";
            }
            $('#dpr_emp_list_body').html(tag);
        }
    })
}


function dpr_emp_edit_view(ids, viewid, url){
    localStorage.setItem('getIds', ids);
    localStorage.setItem('getViewid', viewid);
    if(url=='0'){
        location.href='dpr_emp_edit_form.php';
    }else if(url=='1'){
        location.href='view_dpr_emp_details.php';
    }
}

function getEmployeeDetailsForUpdate(){
    var getIds = localStorage.getItem('getIds');
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:'getSingleDprDetails',getIds:getIds},
        // beforeSend: function() {
        //     $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        // },
        success:function(values){
            // console.log('getSingleDprDetails : '+values);
            // return false;
            var json_data = JSON.parse(values);

            localStorage.setItem('appr_sec_dpr_id', json_data[0]['ids']);
            localStorage.setItem('appr_sec_action_by', json_data[0]['action_by']);
            localStorage.setItem('appr_sec_menu_id', json_data[0]['menuid']);
            localStorage.setItem('appr_sec_status', json_data[0]['stsVls']);
            localStorage.setItem('appr_sec_stage_no', json_data[0]['stageNo']);
            localStorage.setItem('appr_sec_aprover', json_data[0]['approver']);

            var requestNos = json_data[0]['requestNos'];
            $('#edits_req_no_list').text(requestNos);
            $('#from_date').val(json_data[0]['from_date']);
            $('#to_date').val(json_data[0]['last_relaxation_date']);
            $('#user_messages').val(json_data[0]['user_messages']);
            var tag = "";
            for(var i = 0; i < json_data[0]['getEmployeeDtls'].length; i++){
                var num = i+1;
                tag += '<tr id="tr'+num+'">';
                tag += '<td>'+num+'</td>';
                tag += '<td><select name="emp_name_list[]" id="emp_name_'+num+'" class="form-control selectized select2" onchange="getEmpDtls(this.value, '+num+'); empNameValidate('+num+', this.value);"></select></td>';
                tag += '<td id="positionId_'+num+'">'+json_data[0]['getEmployeeDtls'][i]['position']+'</td>';
                tag += '<td id="deptId_'+num+'">'+json_data[0]['getEmployeeDtls'][i]['dept_name']+'</td>';
                tag += '<td id="orgId_'+num+'">'+json_data[0]['getEmployeeDtls'][i]['organisation']+'</td>';
                tag += '<td id="locId_'+num+'">'+json_data[0]['getEmployeeDtls'][i]['lname']+'</td>';
                tag += '<td><textarea id="reasonVls_'+num+'" name="reasonVls[]" rows="3" cols="50" onkeyup="reasonVlsFn('+num+',this.value)">';
                    if(json_data[0]['getEmployeeDtls'][i]['emp_reason']!=null){
                        tag += json_data[0]['getEmployeeDtls'][i]['emp_reason'];
                    }
                tag += '</textarea></td>';
                tag += '<td><button type="button" class="btn btn-danger btn-xs add_field_button" style="padding:1px 7px 1px 7px;" onclick="removeClm('+num+')"><i class="fa fa-trash"></i></button><input type="hidden" name="positionVls[]" id="positionVls_'+num+'"><input type="hidden" name="deptVls[]" id="deptVls_'+num+'"><input type="hidden" name="orgVls[]" id="orgVls_'+num+'"><input type="hidden" name="locVls[]" id="locVls_'+num+'"></td>';
                // <button type="button" class="btn btn-primary btn-xs add_field_button" onclick="addClm()"><i class="fa fa-plus fa-fw"></i></button> &#x00A0; 
                tag += '</tr>';
                getEmployeeList(num,json_data[0]['getEmployeeDtls'][i]['emp_id']);
                getEmpDtls(json_data[0]['getEmployeeDtls'][i]['emp_id'], num);
            }
            $('#idCount').val(num);
            $('#idCountShow').val(num);
            $('#empDetailsListId').html(tag);
            $(".select2").select2();
        }
    })
}
function backToListFn(){
    var getViewid = localStorage.getItem('getViewid');
    if(getViewid=='1'){
        $('#back_to_list').attr('href','dpr_emp_all_list.php');
    }else if(getViewid=='2'){
        $('#back_to_list').attr('href','dpr_emp_own_list.php');
    }else if(getViewid=='3'){
        $('#back_to_list').attr('href','dpr_emp_approval_list.php');
    }else if(getViewid=='4'){
        $('#back_to_list').attr('href','../../approvals/pendingapprovals.php');
    }
}
function cnclBackToListFn(){
    var getViewid = localStorage.getItem('getViewid');
    if(getViewid=='1'){
        $('#back_to_list').attr('href','dpr_cancel_all_list.php');
    }else if(getViewid=='2'){
        $('#back_to_list').attr('href','dpr_cancel_own_list.php');
    }else if(getViewid=='3'){
        $('#back_to_list').attr('href','dpr_cancel_approval_list.php');
    }else if(getViewid=='4'){
        $('#back_to_list').attr('href','../../approvals/pendingapprovals.php');
    }
}



function dprEmpListUpdate(){
    var idCount = $('#idCount').val();

    var getIds = localStorage.getItem('getIds');
    var from_dates = $('.from_dates').val();
    var to_dates = $('.to_dates').val();
    var user_messages = $('.user_messages').val();

    var appr_sec_dpr_id = localStorage.getItem('appr_sec_dpr_id');
    var appr_sec_menu_id = localStorage.getItem('appr_sec_menu_id');
    var appr_sec_status = localStorage.getItem('appr_sec_status');
    var appr_sec_stage_no = localStorage.getItem('appr_sec_stage_no');
    var appr_sec_aprover = localStorage.getItem('appr_sec_aprover');


    var frmChk = '1';
    var toChk = '1';
    var umsgChk = '1';
    var toChkEmp = '1';
    var reasonVlsChk = '1';
    var empNameVls = [];
    for(var x=1; x<=idCount; x++){
        var reasonVls = $('#reasonVls_'+x).val();
        var emp_name_vls = $('#emp_name_'+x).val();
        if(emp_name_vls!=undefined){
            $("#emp_name_"+x).css("border", "2px solid #ccc");
            $("#select2-emp_name_"+x+"-container").css("border", "2px solid #ccc");
            if(empNameVls.includes(emp_name_vls)==true){
                toChkEmp = '0';
                $("#emp_name_"+x).css("border", "2px solid #ec1313");
                $("#select2-emp_name_"+x+"-container").css("border", "2px solid #ec1313");
            }else{
                if(emp_name_vls!='' && emp_name_vls!='0'){
                    empNameVls.push(emp_name_vls);
                }else{
                    toChkEmp = '2';
                    $("#emp_name_"+x).css("border", "2px solid #ec1313");
                    $("#select2-emp_name_"+x+"-container").css("border", "2px solid #ec1313");
                }
            }
        }
        if(reasonVls!=undefined && reasonVls==''){
            reasonVlsChk = '0';
            $("#reasonVls_"+x).css("border", "2px solid #ec1313");
        }
    }
    if (from_dates=='' || from_dates==null) {
        $(".from_dates").css("border", "2px solid #ec1313");
        $('#from_date_ErrorMSG').show();
        frmChk = '0';
    }else if (to_dates=='' || to_dates==null) {
        $(".to_dates").css("border", "2px solid #ec1313");
        $('#to_date_ErrorMSG').show();
        toChk = '0';
    }else if (user_messages=='' || user_messages==null) {
        $(".user_messages").css("border", "2px solid #ec1313");
        $('#user_messages_ErrorMSG').show();
        umsgChk = '0';
    }else if(toChkEmp == '0'){
        alert("Please don't select duplicate Employee's Name...!!");
    }else if(toChkEmp == '2'){
        alert("Please select Employee's Name...!!");
    }else if(reasonVlsChk == '0'){
        alert("Please fillup in employee's reason box...!!");
    }
    if(frmChk == '1' && toChk == '1' && umsgChk == '1' && toChkEmp == '1' && reasonVlsChk == '1'){
        var formData = new FormData(dprEmployeeFormData);
        // valuesCheck
        formData.append('action','dprEmployeeFormDataUpdate');
        formData.append('getIds',getIds);
        formData.append('appr_sec_menu_id',appr_sec_menu_id);
        formData.append('appr_sec_stage_no',appr_sec_stage_no);
        $.ajax({
            url:'php_function/add_dpr_emp_request.php',
            type:'POST',
            data:formData,
            contentType:false,
            processData:false,
            success:function(values){
                // console.log('values :- '+values);
                // return false;
                if (values.trim()=='1') {
                    swal({
                        title: 'Updated Successfully !',
                        text: 'DPR Relax',
                        type: 'success',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_emp_own_list.php';
                    });
                }else{
                    swal({
                        title: 'Updated Not Successfully !',
                        text: 'DPR Relax',
                        type: 'danger',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_emp_own_list.php';
                    });
                }
            }
        });
    }   
}


function getEmployeeDetailsForView(){
    var getIds = localStorage.getItem('getIds');
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:'getSingleDprDetails',getIds:getIds},
        // beforeSend: function() {
        //     $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        // },
        success:function(values){
            // console.log('getSingleDprDetails : '+values);
            // return false;
            var json_data = JSON.parse(values);
            
            localStorage.setItem('appr_sec_dpr_id', json_data[0]['ids']);
            localStorage.setItem('appr_sec_action_by', json_data[0]['action_by']);
            localStorage.setItem('appr_sec_menu_id', json_data[0]['menuid']);
            localStorage.setItem('appr_sec_status', json_data[0]['stsVls']);
            localStorage.setItem('appr_sec_stage_no', json_data[0]['stageNo']);
            localStorage.setItem('appr_sec_aprover', json_data[0]['approver']);
            localStorage.setItem('appr_sec_createdBy', json_data[0]['createdBy']);

            $('#view_req_no_list').text(json_data[0]['requestNos']);
            // var from_date = dateFormat_dmy(json_data[0]['from_date']);
            // var to_date = dateFormat_dmy(json_data[0]['last_relaxation_date']);
            var from_date = dateFormat_dmy(json_data[0]['from_date']);
            var to_date = dateFormat_dmy(json_data[0]['last_relaxation_date']);
            $('#from_date').text(from_date);
            $('#from_date').attr('style','font-weight:bold; color:red; font-size: 16px;');
            $('#to_date').text(to_date);
            $('#to_date').attr('style','font-weight:bold; color:red; font-size: 16px;');
            var tag = "";
            for(var i = 0; i < json_data[0]['getEmployeeDtls'].length; i++){
                // console.log(json_data[0]['getEmployeeActivSts'][i]['status']+"-------"+json_data[0]['getEmployeeActivSts'][i]['emp_id']);
                // console.log("actSts : "+json_data[0]['getEmployeeDtls'][i]['emp_id']);
                var num = i+1;
                tag += '<tr id="tr'+num+'">';
                tag += '<td>'+num+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['empName']+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['position']+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['dept_name']+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['organisation']+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['lname']+'</td>';
                if(json_data[0]['getEmployeeDtls'][i]['emp_reason']!=null){
                    tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['emp_reason']+'</td>';
                }else{
                    tag += '<td></td>';
                }
                if(json_data[0]['getEmployeeActivSts'][i]['empStsQryVls']==json_data[0]['getEmployeeDtls'][i]['emp_id']){
                    tag += '<td style="color:'+json_data[0]['getEmployeeActivSts'][i]['actStsClr']+'; font-weight:bold;">'+json_data[0]['getEmployeeActivSts'][i]['actSts']+'</td>';
                }
                tag += '</tr>';
            }
            $('#empDetailsListId').html(tag);
            approvalSectionButtonFn();
            trailListSectionFn(json_data[0]['ids']);
        }
    })
}





//Approve Section Start

function approvalSectionButtonFn(){
    var approver = localStorage.getItem('appr_sec_aprover');
    var stageNo = localStorage.getItem('appr_sec_stage_no');
    var stsVls = localStorage.getItem('appr_sec_status');
    var action_by = localStorage.getItem('appr_sec_action_by');
    var createdBy = localStorage.getItem('appr_sec_createdBy');
    $.ajax({
        url: "php_function/searching.php",
        data: {action:'approvalSectionButtonChk',stsVls:stsVls,stageNo:stageNo,approver:approver,action_by:action_by,createdBy:createdBy},
        type: 'POST',
        success: function(data) {
            // console.log('approvalSectionButtonChk : '+data);
            // return false;
            
            var json_data = JSON.parse(data);
            var tag = '';
            tag += '';
            if(json_data[0]['allApproveTabWithBtn']=='1'){
                tag += '<div class="panel panel-default"><div class="panel-heading clearfix p-1 bg-dark"><div class="pull-left"><div class="nav nav-pills"></div>';
                    if(json_data[0]['allApproveTab']=='1'){
                        tag += '<a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel</a> <a class="btn btn-primary" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a> <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" style="color: #000;">Hold</a> ';
                    }
                    if(json_data[0]['releaseBtn']=='1'){
                        tag += '<a class="btn btn-info" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false" style="color: #000;">Release</a> ';
                    }
                    tag += '<a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a></div></div></div>';
                    //-----------panel-heading
                    tag += '<div class="panel-body p-1"><div class="tab-content p-0">';
                    if(json_data[0]['aprReChkHoldBtn']=='1'){
                        tag += '<div class="tab-pane fade active in" id="approvel-pills">';
                            tag += '<form name="approveformdata" id="approveformdata">';
                                tag += '<div class="row">';
                                    tag += '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">';
                                        tag += '<div class="form-group">';
                                        tag += '<label for="appr_reason"><h5 class="fw-bolder m-0">Approver Reason</h5></label>';
                                        tag += '<textarea class="form-control" name="appr_reason" id="appr_reason" rows="3" style="resize: none;" required="" placeholder=""></textarea>';
                                        tag += '</div>';
                                        tag += '<div class="col-md-12" id="errorappr_msg" style="display:none;" align="center">';
                                        tag += '<strong style="color:red;font-size: 10px;" id="appr_msgmsg"></strong>';
                                        tag += '</div>';
                                    tag += '</div>';
                                    tag += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">';
                                        tag += '<button type="button" name="approve_Submit" id="approve_Submit" onclick="approvesubmitfn()" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>';
                                    tag += '</div>';
                                tag += '</div>';
                            tag += '</form>';
                        tag += '</div>';
                        tag += '<div class="tab-pane fade" id="recheck-pills">';
                            tag += '<form method="POST" name="recheckformdata" id="recheckformdata">';
                                tag += '<div class="row">';
                                    tag += '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">';
                                    tag += '<div class="form-group">';
                                        tag += '<label for="recheck_reason"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>';
                                        tag += '<textarea class="form-control" name="recheck_reason" id="recheck_reason" rows="3" style="resize: none;" required="" placeholder=""></textarea>';
                                    tag += '</div>';
                                    tag += '<div class="col-md-12" id="errorrecheck_msg" style="display:none;" align="center">';
                                        tag += '<strong style="color:red;font-size: 10px;" id="recheck_msgmsg"></strong>';
                                    tag += '</div>';
                                    tag += '</div>';
                                    tag += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">';
                                    tag += '<button type="button" name="recheck_Submit" id="recheck_Submit" value="SUBMIT" onclick="rechecksubmitfn()" class="btn btn-success mr-2 mt-4">SUBMIT</button>';
                                    tag += '</div>';
                                tag += '</div>';
                            tag += '</form>';
                        tag += '</div>';
                        tag += '<div class="tab-pane fade" id="hold-pills">';
                            tag += '<form method="POST" name="holdformdata" id="holdformdata">';
                                tag += '<div class="row">';
                                    tag += '<div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">';
                                    tag += '<div class="form-group">';
                                        tag += '<label for="hold_reason"><h5 class="fw-bolder m-0">Hold Days</h5></label>';
                                        tag += '<select class="form-control" name="hold_days" id="hold_days">';
                                            tag += '<option value="">---Select---</option><option value="1">1 Day</option><option value="2">2 Days</option><option value="3">3 Days</option><option value="4">4 Day</option><option value="5">5 Days</option><option value="6">6 Days</option><option value="7">7 Day</option><option value="8">8 Days</option><option value="9">9 Days</option><option value="10">10 Days</option>';
                                        tag += '</select>';
                                    tag += '</div>';
                                    tag += '<div class="col-md-12" id="errorholdday_msg" style="display:none;" align="center">';
                                        tag += '<strong style="color:red;font-size: 10px;" id="holddays_msg"></strong>';
                                    tag += '</div>';
                                    tag += '</div>';
                                    tag += '<div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">';
                                    tag += '<div class="form-group">';
                                        tag += '<label for="hold_reason"><h5 class="fw-bolder m-0">Hold Reason</h5></label>';
                                        tag += '<textarea class="form-control" name="hold_reason" id="hold_reason" rows="3" style="resize: none;" required="" placeholder=""></textarea>';
                                    tag += '</div>';
                                    tag += '<div class="col-md-12" id="errorhold_msg" style="display:none;" align="center">';
                                        tag += '<strong style="color:red;font-size: 10px;" id="hold_msg"></strong>';
                                    tag += '</div>';
                                    tag += '</div>';
                                    tag += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">';
                                    tag += '<button type="button" name="hold_Submit" id="hold_Submit" onclick="holdsubmitfn()" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>';
                                    tag += '</div>';
                                tag += '</div>';
                            tag += '</form>';
                        tag += '</div>';
                    }
                    if(json_data[0]['releaseBtn']=='1'){
                        tag += '<div class="tab-pane fade active in" id="release-pills">';
                            tag += '<form method="POST" name="releaseformdata" id="releaseformdata">';
                                tag += '<div class="row">';
                                    tag += '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">';
                                    tag += '<div class="form-group">';
                                        tag += '<label for="release_reason"><h5 class="fw-bolder m-0">Release Reason</h5></label>';
                                        tag += '<textarea class="form-control" name="release_reason" id="release_reason" rows="3" style="resize: none;" required="" placeholder=""></textarea>';
                                    tag += '</div>';
                                    tag += '<div class="col-md-12" id="errorrelease_msg" style="display:none;" align="center">';
                                        tag += '<strong style="color:red;font-size: 10px;" id="release_msgmsg"></strong>';
                                    tag += '</div>';
                                    tag += '</div>';
                                    tag += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">';
                                    tag += '<button type="button" name="release_Submit" id="release_Submit" value="SUBMIT" onclick="releasesubmitfn()" class="btn btn-success mr-2 mt-4">SUBMIT</button>';
                                    tag += '</div>';
                                tag += '</div>';
                            tag += '</form>';
                        tag += '</div>';
                    }
                    tag += '<div class="tab-pane fade" id="reject-pills">';
                            tag += '<form method="POST" name="rejectformdata" id="rejectformdata">';
                            tag += '<div class="row">';
                                tag += '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">';
                                    tag += '<div class="form-group">';
                                    tag += '<label for="reject_reason"><h5 class="fw-bolder m-0">Reject Reason</h5></label>';
                                    tag += '<textarea class="form-control" name="reject_reason" id="reject_reason" rows="3" style="resize: none;" required="" placeholder=""></textarea>';
                                    tag += '</div>';
                                    tag += '<div class="col-md-12" id="errorreject_msg" style="display:none;" align="center">';
                                    tag += '<strong style="color:red;font-size: 10px;" id="reject_msgmsg"></strong>';
                                    tag += '</div>';
                                tag += '</div>';
                                tag += '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">';
                                    tag += '<button type="button" name="reject_Submit" id="reject_Submit" onclick="rejectsubmitfn()" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>';
                                tag += '</div>';
                            tag += '</div>';
                            tag += '</form>';
                        tag += '</div>';
                    tag += '</div>';
                tag += '</div>';
            tag += '</div>';
            }
            $('#approvalSectionIds').html(tag);

            localStorage.setItem('allApproveTabWithBtn',json_data[0]['allApproveTabWithBtn']);
            localStorage.setItem('allApproveTab',json_data[0]['allApproveTab']);
            localStorage.setItem('releaseApproveTab',json_data[0]['releaseApproveTab']);
            localStorage.setItem('aprReChkHoldBtn',json_data[0]['aprReChkHoldBtn']);
            localStorage.setItem('releaseBtn',json_data[0]['releaseBtn']);
        }
    })
}

function trailListSectionFn(dprIds){
    $.ajax({
        url: "php_function/searching.php",
        data: {action:'getTrailList',dprIds:dprIds},
        type: 'POST',
        success: function(data) {
            // console.log('getTrailList : '+data);
            var json_data = JSON.parse(data);
            var tag = "";
            for(var i = 0; i < json_data.length; i++){
                var num = i+1;
                tag += '<tr>';
                    tag += '<td>'+num+'</td>';
                    tag += '<td style="color:'+json_data[i]['color']+'">'+json_data[i]['remarks']+'</td>';
                    tag += '<td>'+json_data[i]['fullname']+'</td>';
                    tag += '<td>'+json_data[i]['created_on']+'</td>';
                    tag += '<td>'+json_data[i]['reason']+'</td>';
                    tag += '<td>';
                    if(json_data[i]['ip_addr']!=null){
                        tag += json_data[i]['ip_addr'];
                    }
                    tag += '</td>';
                tag += '</tr>';
            }
            $('#trailList').html(tag);
        }
    })
};


function approvesubmitfn(){
    var aprCncl_module = localStorage.getItem('aprCncl_module');
    var stsUpdateChkVls = localStorage.getItem('stsUpdateChkVls');
    if(stsUpdateChkVls=='stsUpdateChkVls'){
        var aprvlBtnChk = '0';
    }else{
        var aprvlBtnChk = '1';
    }
    var msg = $('#appr_reason').val();
    var viewid = localStorage.getItem('getViewid');
    var pageVls = localStorage.getItem('pageVls');
    

    var appr_sec_dpr_id = localStorage.getItem('appr_sec_dpr_id');
    var appr_sec_menu_id = localStorage.getItem('appr_sec_menu_id');
    var appr_sec_status = localStorage.getItem('appr_sec_status');
    var appr_sec_stage_no = localStorage.getItem('appr_sec_stage_no');
    var appr_sec_aprover = localStorage.getItem('appr_sec_aprover');
    
    var approveformdata = $('#approveformdata');
    var formData = approveformdata.serialize();
    var formData = formData+'&action=approveformdataUpdate&dpr_id='+appr_sec_dpr_id+'&menu_id='+appr_sec_menu_id+'&status='+appr_sec_status+'&stage_no='+appr_sec_stage_no+'&approver='+appr_sec_aprover+'&aprvlBtnChk='+aprvlBtnChk;
 
    if (msg == '') {
        $("#appr_msgmsg").html("! Enter Message!");
        $("#errorappr_msg").show().delay(6000).fadeOut();
        $('#appr_reason').css("border", "1px solid #ec1313");
        $('#appr_reason').focus();
    }else{
        $.ajax({
            url: "php_function/ajax_dpr_emp_status_update.php",
            data: formData,
            type: 'POST',
            success: function(data) {
                // console.log(data);
                // return false;
                if (data == 1) {
                swal({
                    title: 'DPR Relax Approved',
                    text: 'Successfully Approved !',
                    type: 'success',
                    confirmButtonColor: '#27934b'
                }, function() {
                    if(viewid=='4'){
                        window.location = "../../approvals/pendingapprovals.php";
                    }else if(aprCncl_module=='Approved'){
                        if (pageVls=='add') {
                            window.location = "dpr_emp_own_list.php";
                        }else if(pageVls=='all'){
                            window.location = "dpr_emp_all_list.php";
                        }else if(pageVls=='pending'){
                            window.location = "dpr_emp_approval_list.php";
                        }
                    }else if(aprCncl_module=='Canceled'){
                        if (pageVls=='add') {
                            window.location = "dpr_cancel_own_list.php";
                        }else if(pageVls=='all'){
                            window.location = "dpr_cancel_all_list.php";
                        }else if(pageVls=='pending'){
                            window.location = "dpr_cancel_approval_list.php";
                        }
                    }
                });
                }
            }
        });
    }
};
function rechecksubmitfn(){
    var aprCncl_module = localStorage.getItem('aprCncl_module');
    var stsUpdateChkVls = localStorage.getItem('stsUpdateChkVls');
    if(stsUpdateChkVls=='stsUpdateChkVls'){
        var aprvlBtnChk = '0';
    }else{
        var aprvlBtnChk = '1';
    }
    var msg = $('#recheck_reason').val();
    var viewid = localStorage.getItem('getViewid');
    var pageVls = localStorage.getItem('pageVls');

    var appr_sec_dpr_id = localStorage.getItem('appr_sec_dpr_id');
    var appr_sec_menu_id = localStorage.getItem('appr_sec_menu_id');
    var appr_sec_status = localStorage.getItem('appr_sec_status');
    var appr_sec_stage_no = localStorage.getItem('appr_sec_stage_no');
    var appr_sec_aprover = localStorage.getItem('appr_sec_aprover');

    var recheckformdata = $('#recheckformdata');
    var formData = recheckformdata.serialize();
    var formData = formData+'&action=recheckformdataUpdate&dpr_id='+appr_sec_dpr_id+'&menu_id='+appr_sec_menu_id+'&status='+appr_sec_status+'&stage_no='+appr_sec_stage_no+'&approver='+appr_sec_aprover+'&aprvlBtnChk='+aprvlBtnChk;
    
    if (msg == '') {
       $("#recheck_msgmsg").html("! Enter Message!");
       $("#errorrecheck_msg").show().delay(6000).fadeOut();
       $('#recheck_reason').css("border", "1px solid #ec1313");
       $('#recheck_reason').focus();
    }else{
        $.ajax({
            url: "php_function/ajax_dpr_emp_status_update.php",
            data: formData,
            type: 'POST',
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'DPR Relax Rechecked',
                        text: 'Successfully Rechecked !',
                        type: 'success',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        if(viewid=='4'){
                        window.location = "../../approvals/pendingapprovals.php";
                        }else if(aprCncl_module=='Approved'){
                            if (pageVls=='add') {
                                window.location = "dpr_emp_own_list.php";
                            }else if(pageVls=='all'){
                                window.location = "dpr_emp_all_list.php";
                            }else if(pageVls=='pending'){
                                window.location = "dpr_emp_approval_list.php";
                            }
                        }else if(aprCncl_module=='Canceled'){
                            if (pageVls=='add') {
                                window.location = "dpr_cancel_own_list.php";
                            }else if(pageVls=='all'){
                                window.location = "dpr_cancel_all_list.php";
                            }else if(pageVls=='pending'){
                                window.location = "dpr_cancel_approval_list.php";
                            }
                        }
                    });
                }
            }
        });
    }
 };

function holdsubmitfn(){
    var aprCncl_module = localStorage.getItem('aprCncl_module');
    var stsUpdateChkVls = localStorage.getItem('stsUpdateChkVls');
    if(stsUpdateChkVls=='stsUpdateChkVls'){
        var aprvlBtnChk = '0';
    }else{
        var aprvlBtnChk = '1';
    }
    var hold_days = $('#hold_days').val();
    var msg = $('#hold_reason').val();
    var viewid = localStorage.getItem('getViewid');
    var pageVls = localStorage.getItem('pageVls');
    var appr_sec_dpr_id = localStorage.getItem('appr_sec_dpr_id');
    var appr_sec_menu_id = localStorage.getItem('appr_sec_menu_id');
    var appr_sec_status = localStorage.getItem('appr_sec_status');
    var appr_sec_stage_no = localStorage.getItem('appr_sec_stage_no');
    var appr_sec_aprover = localStorage.getItem('appr_sec_aprover');
    
    var holdformdata = $('#holdformdata');
    var formData = holdformdata.serialize();
    var formData = formData+'&action=holdformdataUpdate&dpr_id='+appr_sec_dpr_id+'&menu_id='+appr_sec_menu_id+'&status='+appr_sec_status+'&stage_no='+appr_sec_stage_no+'&approver='+appr_sec_aprover+'&aprvlBtnChk='+aprvlBtnChk;
    if (hold_days == '') {
        $("#holddays_msg").html("! Select Day!");
        $("#errorholdday_msg").show().delay(6000).fadeOut();
        $('#hold_days').css("border", "1px solid #ec1313");
        $('#hold_days').focus();
    }else if (msg == '') {
        $("#hold_msgmsg").html("! Enter Message!");
        $("#errorhold_msg").show().delay(6000).fadeOut();
        $('#hold_reason').css("border", "1px solid #ec1313");
        $('#hold_reason').focus();
    }else{
        $.ajax({
            url: "php_function/ajax_dpr_emp_status_update.php",
            data: formData,
            type: 'POST',
            success: function(data) {
              // console.log(data);
              // return false;
                if (data == 1) {
                    swal({
                        title: 'DPR Relax Holded',
                        text: 'Successfully Holded !',
                        type: 'success',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        if(viewid=='4'){
                        window.location = "../../approvals/pendingapprovals.php";
                        }else if(aprCncl_module=='Approved'){
                            if (pageVls=='add') {
                                window.location = "dpr_emp_own_list.php";
                            }else if(pageVls=='all'){
                                window.location = "dpr_emp_all_list.php";
                            }else if(pageVls=='pending'){
                                window.location = "dpr_emp_approval_list.php";
                            }
                        }else if(aprCncl_module=='Canceled'){
                            if (pageVls=='add') {
                                window.location = "dpr_cancel_own_list.php";
                            }else if(pageVls=='all'){
                                window.location = "dpr_cancel_all_list.php";
                            }else if(pageVls=='pending'){
                                window.location = "dpr_cancel_approval_list.php";
                            }
                        }
                    });
                }
            }
        });
     }
}
function releasesubmitfn(){
    var aprCncl_module = localStorage.getItem('aprCncl_module');
    var stsUpdateChkVls = localStorage.getItem('stsUpdateChkVls');
    if(stsUpdateChkVls=='stsUpdateChkVls'){
        var aprvlBtnChk = '0';
    }else{
        var aprvlBtnChk = '1';
    }
    var msg = $('#release_reason').val();
    var viewid = localStorage.getItem('getViewid');
    var pageVls = localStorage.getItem('pageVls');
    var appr_sec_dpr_id = localStorage.getItem('appr_sec_dpr_id');
    var appr_sec_menu_id = localStorage.getItem('appr_sec_menu_id');
    var appr_sec_status = localStorage.getItem('appr_sec_status');
    var appr_sec_stage_no = localStorage.getItem('appr_sec_stage_no');
    var appr_sec_aprover = localStorage.getItem('appr_sec_aprover');

    var releaseformdata = $('#releaseformdata');
    var formData = releaseformdata.serialize();
    var formData = formData+'&action=releaseformdataUpdate&dpr_id='+appr_sec_dpr_id+'&menu_id='+appr_sec_menu_id+'&status='+appr_sec_status+'&stage_no='+appr_sec_stage_no+'&approver='+appr_sec_aprover+'&aprvlBtnChk='+aprvlBtnChk;

    if (msg == '') {
        $("#release_msgmsg").html("! Enter Message!");
        $("#errorrelease_msg").show().delay(6000).fadeOut();
        $('#release_reason').css("border", "1px solid #ec1313");
        $('#release_reason').focus();
    }
    $.ajax({
        url: "php_function/ajax_dpr_emp_status_update.php",
        data: formData,
        type: 'POST',
        success: function(data) {
            if (data == 1) {
                swal({
                    title: 'DPR Relax Released',
                    text: 'Successfully Released !',
                    type: 'success',
                    confirmButtonColor: '#27934b'
                }, function() {
                    if(viewid=='4'){
                        window.location = "../../approvals/pendingapprovals.php";
                    }else if(aprCncl_module=='Approved'){
                        if (pageVls=='add') {
                            window.location = "dpr_emp_own_list.php";
                        }else if(pageVls=='all'){
                            window.location = "dpr_emp_all_list.php";
                        }else if(pageVls=='pending'){
                            window.location = "dpr_emp_approval_list.php";
                        }
                    }else if(aprCncl_module=='Canceled'){
                        if (pageVls=='add') {
                            window.location = "dpr_cancel_own_list.php";
                        }else if(pageVls=='all'){
                            window.location = "dpr_cancel_all_list.php";
                        }else if(pageVls=='pending'){
                            window.location = "dpr_cancel_approval_list.php";
                        }
                    }
                });
            }
        }
    });
}
function rejectsubmitfn(){
    var aprCncl_module = localStorage.getItem('aprCncl_module');
    var stsUpdateChkVls = localStorage.getItem('stsUpdateChkVls');
    if(stsUpdateChkVls=='stsUpdateChkVls'){
        var aprvlBtnChk = '0';
    }else{
        var aprvlBtnChk = '1';
    }
    var msg = $('#reject_reason').val();
    var viewid = localStorage.getItem('getViewid');
    var pageVls = localStorage.getItem('pageVls');
    var appr_sec_dpr_id = localStorage.getItem('appr_sec_dpr_id');
    var appr_sec_menu_id = localStorage.getItem('appr_sec_menu_id');
    var appr_sec_status = localStorage.getItem('appr_sec_status');
    var appr_sec_stage_no = localStorage.getItem('appr_sec_stage_no');
    var appr_sec_aprover = localStorage.getItem('appr_sec_aprover');

    var rejectformdata = $('#rejectformdata');
    var formData = rejectformdata.serialize();
    var formData = formData+'&action=rejectformdataUpdate&dpr_id='+appr_sec_dpr_id+'&menu_id='+appr_sec_menu_id+'&status='+appr_sec_status+'&stage_no='+appr_sec_stage_no+'&approver='+appr_sec_aprover+'&aprvlBtnChk='+aprvlBtnChk;

    if (msg == '') {
        $("#reject_msgmsg").html("! Enter Message!");
        $("#errorreject_msg").show().delay(6000).fadeOut();
        $('#reject_reason').css("border", "1px solid #ec1313");
        $('#reject_reason').focus();
     }
     $.ajax({
         url: "php_function/ajax_dpr_emp_status_update.php",
         data: formData,
         type: 'POST',
         success: function(data) {
             if (data == 1) {
                 swal({
                     title: 'DPR Relax Rejected',
                     text: 'Successfully Rejected !',
                     type: 'success',
                     confirmButtonColor: '#27934b'
                 }, function() {
                    if(viewid=='4'){
                        window.location = "../../approvals/pendingapprovals.php";
                    }else if(aprCncl_module=='Approved'){
                        if (pageVls=='add') {
                            window.location = "dpr_emp_own_list.php";
                        }else if(pageVls=='all'){
                            window.location = "dpr_emp_all_list.php";
                        }else if(pageVls=='pending'){
                            window.location = "dpr_emp_approval_list.php";
                        }
                    }else if(aprCncl_module=='Canceled'){
                        if (pageVls=='add') {
                            window.location = "dpr_cancel_own_list.php";
                        }else if(pageVls=='all'){
                            window.location = "dpr_cancel_all_list.php";
                        }else if(pageVls=='pending'){
                            window.location = "dpr_cancel_approval_list.php";
                        }
                    }
                 });
             }
         }
    });
}
// Approve Section End


//-----------------Cancel PArt

function getDprRelaxReqNoList(checkVls='0'){
    var ids = '';
    if(checkVls=='cancelEdit' || checkVls=='cancelView'){
        ids = localStorage.getItem('getIds');
    }else{
        ids = '0';
    }
    localStorage.setItem('cancel_dpr_req_no', '');
    $.ajax({
        url: "php_function/searching.php",
        data: {action:'getDprRelaxReqNoListVls',ids:ids},
        type: 'POST',
        success: function(data) {
            console.log('data : '+data);
            var json_data = JSON.parse(data);
            // console.log(json_data);
            if(checkVls=='cancelEdit'){
                req_no_list_fn(json_data[0]['cnclReqChk'],'cancelEditValues');
                $('#view_req_no_list').text(json_data[0]['reqChk']);
                $('#req_no_list').val(json_data[0]['cnclReqChk']);
                $('#updateCancelReasonVls').val(json_data[0]['cnclReason']);
            }
            if(checkVls=='cancelView'){
                req_no_list_fn(json_data[0]['cnclReqChk'],'cancelViewValues');
                $('#view_req_no_list').text(json_data[0]['reqChk']);
            }
            var tag = '';
            tag += '<option value="">---Select Request No.---</option>';
            for(var i = 0; i < json_data.length; i++){
                if(json_data[i]['request_no']!=undefined){
                    tag += '<option value="'+json_data[i]['request_no']+'"';
                        if(json_data[0]['reqChk']==json_data[i]['request_no']){
                            tag += 'selected';
                        }
                    tag += '>'+json_data[i]['request_no']+'</option>';
                }
            }
            $('#req_no_list').html(tag);
        }
    })
}
function req_no_list_fn(req_no,cancelEditValues='0'){
    localStorage.setItem('dprEmp_req_no', req_no);
    if(req_no!='' && req_no!=undefined){
        $('#req_no_ErrorMSG').hide();
        $('#req_no_list').attr('style','border: 1px solid #ccc;');
    }else{
        $('#req_no_ErrorMSG').show();
        $('#req_no_list').attr('style','border: 1px solid red;');
    }
    //-------------CheckBox
    document.getElementById('dprCheck').checked=false;
    $('#getEditVlsChk_dpr').val('');
    $('#getEditVls_dpr').val('');
    //-------------CheckBox
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:'getSingleDprDetails',vlsChk:'Cancel',getIds:req_no,cancelEditValues:cancelEditValues},
        // beforeSend: function() {
        //     $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        // },
        success:function(values){
            console.log('getSingleDprDetails : '+values);
            // return false;
            var json_data = JSON.parse(values);
            
            localStorage.setItem('appr_sec_dpr_id', json_data[0]['ids']);
            localStorage.setItem('appr_sec_action_by', json_data[0]['action_by']);
            localStorage.setItem('appr_sec_menu_id', json_data[0]['menuid']);
            localStorage.setItem('appr_sec_status', json_data[0]['stsVls']);
            localStorage.setItem('appr_sec_stage_no', json_data[0]['stageNo']);
            localStorage.setItem('appr_sec_aprover', json_data[0]['approver']);

            
            var from_date = dateFormat_dmy(json_data[0]['from_date']);
            var to_date = dateFormat_dmy(json_data[0]['last_relaxation_date']);

            $('#from_date').text(from_date);
            $('#from_date').attr('style','font-weight:bold; color:red; font-size: 13px;');
            $('#to_date').text(to_date);
            $('#to_date').attr('style','font-weight:bold; color:red; font-size: 13px;');

            var dpr = "'dpr'";
            var tag = "";
            var empIdsVls = '';
            for(var i = 0; i < json_data[0]['getEmployeeDtls'].length; i++){
                var num = i+1;
                tag += '<tr>';
                if(cancelEditValues!='cancelViewValues' && cancelEditValues!='cancelEditValues'){
                    tag += '<td><input type="checkbox" class="dprCheck" name="anyKeys[]" id="listId_'+i+'" value="'+json_data[0]['getEmployeeDtls'][i]['empIdsVls']+'" onclick="allCheckFn('+i+','+dpr+'), saveIdsVls('+i+', '+json_data[0]['getEmployeeDtls'][i]['empIdsVls']+','+dpr+')"> &#x00A0; '+num+'</td>';
                }
                if(cancelEditValues=='cancelViewValues'){
                    tag += '<td><input type="checkbox" class="dprCheck" name="anyKeys[]" id="listId_'+i+'" value="'+json_data[0]['getEmployeeDtls'][i]['empIdsVls']+'" onclick="allCheckFn('+i+','+dpr+'), saveIdsVls('+i+', '+json_data[0]['getEmployeeDtls'][i]['empIdsVls']+','+dpr+')" style="display: none;"> &#x00A0; '+num+'</td>';
                }
                if(cancelEditValues=='cancelEditValues'){
                    tag += '<td><input type="checkbox" class="dprCheck" name="anyKeys[]" id="listId_'+i+'" value="'+json_data[0]['getEmployeeDtls'][i]['empIdsVls']+'" onclick="allCheckFn('+i+','+dpr+'), saveIdsVls('+i+', '+json_data[0]['getEmployeeDtls'][i]['empIdsVls']+','+dpr+')" checked> &#x00A0; '+num+'</td>';
                }
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['empName']+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['position']+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['dept_name']+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['organisation']+'</td>';
                tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['lname']+'</td>';
                if(json_data[0]['getEmployeeDtls'][i]['emp_reason']!=null){
                    tag += '<td>'+json_data[0]['getEmployeeDtls'][i]['emp_reason']+'</td>';
                }else{
                    tag += '<td></td>';
                }
                tag += '</tr>';
                //-------------CheckBox
                if(json_data[0]['getEmployeeDtls'].length==num){
                    empIdsVls += json_data[0]['getEmployeeDtls'][i]['empIdsVls'];
                }else{
                    empIdsVls += json_data[0]['getEmployeeDtls'][i]['empIdsVls']+',';
                }
                //-------------CheckBox
            }
            $('#empDetailsListId').html(tag);
            $('#saveAllIdsVls_dpr').val(empIdsVls);//-------------CheckBox
            if(cancelEditValues=='cancelEditValues'){
                document.getElementById('dprCheck').checked=true;
                $('#getEditVlsChk_dpr').val(empIdsVls);
            }
            approvalSectionButtonFn();
            cancelTrailListSectionFn(json_data[0]['ids']);
        }
    })
}

function dprCancelListSubmit(){
    var dprEmp_req_no = localStorage.getItem('dprEmp_req_no');
    var cancelReasonVls = $('#cancelReasonVls').val();
    var dpr_emp_list = $('#getEditVlsChk_dpr').val();
    if(dprEmp_req_no=='' || dprEmp_req_no==undefined){
        $('#req_no_ErrorMSG').show();
        $('#req_no_list').attr('style','border: 1px solid red;');
    }
    if(dpr_emp_list != ''){
        $.ajax({
            url:'php_function/add_dpr_emp_request.php',
            type:'POST',
            data:{action:'cancel_dpr_req_no_check',dprEmp_req_no:dprEmp_req_no,cancelReasonVls:cancelReasonVls,dpr_emp_list:dpr_emp_list},
            success:function(values){
                // console.log('values :- '+values);
                // return false;
                if (values.trim()=='1') {
                    swal({
                        title: 'Submited Successfully !',
                        text: 'DPR Relax',
                        type: 'success',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_cancel_own_list.php';
                    });
                }else{
                    swal({
                        title: 'Submited Not Successfully !',
                        text: 'DPR Relax',
                        type: 'danger',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_cancel_own_list.php';
                    });
                }
            }
        });
    }else{
        alert("Please select employee's name...!!");
    } 
}


function dprCancelListUpdate(){
    var dprEmp_req_no = localStorage.getItem('dprEmp_req_no');
    var dpr_emp_list = $('#getEditVlsChk_dpr').val();
    var updateCancelReasonVls = $('#updateCancelReasonVls').val();
    if(dprEmp_req_no=='' || dprEmp_req_no==undefined){
        $('#req_no_ErrorMSG').show();
        $('#req_no_list').attr('style','border: 1px solid red;');
    }
    if(dpr_emp_list != ''){
        $.ajax({
            url:'php_function/add_dpr_emp_request.php',
            type:'POST',
            data:{action:'cancel_dpr_details_Update',dprEmp_req_no:dprEmp_req_no,dpr_emp_list:dpr_emp_list,updateCancelReasonVls:updateCancelReasonVls},
            success:function(values){
                // console.log('values :- '+values);
                // return false;
                if (values.trim()=='1') {
                    swal({
                        title: 'Submited Successfully !',
                        text: 'DPR Relax',
                        type: 'success',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_cancel_own_list.php';
                    });
                }else{
                    swal({
                        title: 'Submited Not Successfully !',
                        text: 'DPR Relax',
                        type: 'danger',
                        confirmButtonColor: '#27934b'
                    }, function() {
                        // alert('Employees list added successfully in DPR relax...!!');
                        document.location.href='dpr_cancel_own_list.php';
                    });
                }
            }
        });
    }else{
        alert("Please select employee's name...!!");
    } 
}

function searchingDataFn(n,aprVl='0'){
    getDPRCancelBodyFn(n,aprVl,'searching');
}


// Listing data fetching
function getDPRCancelBodyFn(n,aprVl,searching='00'){
    var pageVls = localStorage.getItem('pageVls'); //---Mandatory
    var tbodyId = localStorage.getItem(pageVls+'_tbodyId_'+n); //---Mandatory
    var num = localStorage.getItem(pageVls+'_nums_'+n); //---Mandatory
    var getRows = $('#getRowsList'+num).val(); //---Mandatory
    var getRowsSearch = $('#getRowsListSearch'+num).val(); //---Mandatory
    var sortby = localStorage.getItem('sortby'); //---Mandatory for pagination
    var sortbyId = $('#sortbyId_'+n).val(); //---Mandatory for pagination
    var searchAllVls = localStorage.getItem('searchAllVls'); //---Mandatory for AllSearch

    // console.log('SKR : '+pageVls+'---'+tbodyId+'---'+num+'---'+getRows+'---'+getRowsSearch);
    
    //---Mandatory Start, If added search fields
    
    if (n==1) {
        var frm_date = $('.frm_date').val();
        var to_date = $('.to_date').val();
        var cancel_req_no = $('.cancel_req_no').val();
        var relax_req_no = $('.relax_req_no').val();
        var createdBy = $('.createdBy').val();
    }
    if (n==2) {
        var frm_date = $('.apr_frm_date').val();
        var to_date = $('.apr_to_date').val();
        var cancel_req_no = $('.apr_cancel_req_no').val();
        var relax_req_no = $('.apr_relax_req_no').val();
        var createdBy = $('.apr_createdBy').val();
    }
    if (n==3) {
        var frm_date = $('.pending_frm_date').val();
        var to_date = $('.pending_to_date').val();
        var cancel_req_no = $('.pending_cancel_req_no').val();
        var relax_req_no = $('.pending_relax_req_no').val();
        var createdBy = $('.pending_createdBy').val();
    }
    if (n==4) {
        var frm_date = $('.hold_frm_date').val();
        var to_date = $('.hold_to_date').val();
        var cancel_req_no = $('.hold_cancel_req_no').val();
        var relax_req_no = $('.hold_relax_req_no').val();
        var createdBy = $('.hold_createdBy').val();
    }
    if (n==5) {
        var frm_date = $('.recheck_frm_date').val();
        var to_date = $('.recheck_to_date').val();
        var cancel_req_no = $('.recheck_cancel_req_no').val();
        var relax_req_no = $('.recheck_relax_req_no').val();
        var createdBy = $('.recheck_createdBy').val();
    }
    if (n==6) {
        var frm_date = $('.reject_frm_date').val();
        var to_date = $('.reject_to_date').val();
        var cancel_req_no = $('.reject_cancel_req_no').val();
        var relax_req_no = $('.reject_relax_req_no').val();
        var createdBy = $('.reject_createdBy').val();
    }
    if(aprVl!='0'){
        if (n==1) {
            var frm_date = $('.pending_frm_date').val();
            var to_date = $('.pending_to_date').val();
            var cancel_req_no = $('.pending_cancel_req_no').val();
            var relax_req_no = $('.pending_relax_req_no').val();
            var createdBy = $('.pending_createdBy').val();
        }
        if (n==2) {
            var frm_date = $('.recheck_frm_date').val();
            var to_date = $('.recheck_to_date').val();
            var cancel_req_no = $('.recheck_cancel_req_no').val();
            var relax_req_no = $('.recheck_relax_req_no').val();
            var createdBy = $('.recheck_createdBy').val();
        }
        if (n==3) {
            var frm_date = $('.hold_frm_date').val();
            var to_date = $('.hold_to_date').val();
            var cancel_req_no = $('.hold_cancel_req_no').val();
            var relax_req_no = $('.hold_relax_req_no').val();
            var createdBy = $('.hold_createdBy').val();
        }
    }
    
    $('#frmDates').val(frm_date);
    $('#toDates').val(to_date);
    $('#cancelReqNoVls').val(cancel_req_no);
    $('#relaxReqNoVls').val(relax_req_no);
    $('#createdByVls').val(createdBy);
    
    /*
// console.log(frm_date);
    if (org_name!='') {  //---Mandatory, If added search fields
        getRows = getRowsSearch;
    }
    */
    //---Mandatory End

    var bodyCheckVls='';
    if(pageVls=='add'){
        bodyCheckVls='allMyDprCancelBodyCheck';
    }else if(pageVls=='all'){
        bodyCheckVls='allDprCancelBodyCheck';
    }else if(pageVls=='pending'){
        bodyCheckVls='allMyPendingDprCancelBodyCheck';
    }
    
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:bodyCheckVls,rows:getRows,num:num,sortby:sortby,sortbyId:sortbyId,searchAllVls:searchAllVls,frm_date:frm_date,to_date:to_date,cancel_req_no:cancel_req_no,relax_req_no:relax_req_no,createdBy:createdBy},
        beforeSend: function() {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },
        success:function(values){
            // console.log('SKR :'+values);
            var json_data = JSON.parse(values);
            if(json_data['valueCheck']!='0'){
                var tag = "";
                var cancelVls = 9999;
                tag += '<input type="hidden" id="count_rows_'+json_data[0]['num']+'" value="'+json_data[0]['count_all']+'">';
                tag += '<input type="hidden" id="count_rows_a_'+json_data[0]['num']+'" value="'+json_data[0]['count_all_a']+'">';
                var sss = getRows.split('|');
                if(sss[0]!=0){
                    var numIncr = sss[0];
                }else{
                    var numIncr = 1;
                }
                for(var i = 0; i < json_data.length; i++){
                    var counterNum = parseInt(i)+parseInt(numIncr);
                    tag += "<tr>";
                    tag += "<td>"+counterNum+"</td>";
                    tag += "<td>"+json_data[i]['cancel_request_no']+"</td>";
                    tag += "<td>"+json_data[i]['request_no']+"</td>";
                    tag += "<td onclick='main_emp_list_fn("+json_data[i]['ids']+","+cancelVls+")' class='emp_cursor_style' data-toggle='modal' data-target='#exampleModalLong'>"+json_data[i]['emp_rows_num']+"</td>";
                    tag += "<td>"+json_data[i]['created_by_name']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['statusClr']+"'>"+json_data[i]['status']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['pendingDataColor']+"'>"+json_data[i]['pendingData']+"</td>";
                    tag += "<td>"+json_data[i]['created_on']+"</td>";
                    tag += "<td>";
                        if(json_data[i]['stsVls']=='3'){
                            if(json_data[i]['created_by'] == json_data[i]['sessionid']){
                                tag += "<a href='#' onclick='dpr_emp_cancel_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+",1)' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a> &#x00A0 ";
                            }
                        }else{
                            tag += "<a href='#' onclick='dpr_emp_cancel_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+",1)' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a> &#x00A0 ";
                        }
                        if((json_data[i]['stsVls']=='0' || json_data[i]['stsVls']=='3') && json_data[i]['created_by'] == json_data[i]['sessionid']){
                            tag += "<a href='#' onclick='dpr_emp_cancel_edit_view("+json_data[i]['ids']+","+json_data[i]['viewid']+",0)' style='text-decoration:none;' class='btn btn-warning btn-xs'><b>Edit</b></a>";
                        }
                    tag += "</td>";
                    tag += "</tr>";
                }
            }else{
                var tag = "";
            }
            $('#'+tbodyId).html(tag); //---Mandatory " $('#'+tbodyId).html() "
            var count_rows = $('#count_rows_'+num).val();
            // console.log(count_rows);
            var count_rows_a = count_rows;
            if(searching!='00'){
                count_rows_a = $('#count_rows_a_'+num).val();
            }
            getTableEntriesVls(count_rows_a,getRows,num); //---Mandatory this function
            var countIds = localStorage.getItem('countIds');
            // $('#'+countIds+'_count').text(count_rows);
            // $('#count_'+num).text(json_data.length);
            $('#count_'+num).text(count_rows);
        }
    });
}

function dpr_emp_cancel_edit_view(ids, viewid, url){
    localStorage.setItem('getIds', ids);
    localStorage.setItem('getViewid', viewid);
    if(url=='0'){
        location.href='dpr_cancel_edit_form.php';
    }else if(url=='1'){
        location.href='view_dpr_cancel_details.php';
    }
}

function getAllDprRelaxCnclReqNoListFn(n,cancelReqNo='00'){
    var pageVls = localStorage.getItem('pageVls'); //---Mandatory
    var num = localStorage.getItem(pageVls+'_nums_'+n); //---Mandatory
    var bodyCheckVls='';
    if(pageVls=='add'){
        bodyCheckVls='allMyDprCancelBodyCheck';
    }else if(pageVls=='all'){
        bodyCheckVls='allDprCancelBodyCheck';
    }else if(pageVls=='pending'){
        bodyCheckVls='allMyPendingDprCancelBodyCheck';
    }
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:bodyCheckVls,num:num,getAllDprRelaxCnclReqNoListFn:'getAllDprRelaxCnclReqNoListFn'},
        success:function(values){
            console.log('getAllDprRelaxCnclReqNoListFn :'+values);
            var json_data = JSON.parse(values);
            var tag = '';
            var tag_a = '';
            var tag_b = '';
            var request_no = [];
            tag += '<option value="">---Cance Request No---</option>';
            tag_a += '<option value="">---Request No---</option>';
            tag_b += '<option value="">---Request No---</option>';
            for(var a = 0; a < json_data.length; a++){
                tag += '<option value="'+json_data[a]['cancel_request_no']+'"';
                if(cancelReqNo!='00' && json_data[a]['cancel_request_no']==cancelReqNo){tag += 'selected';}
                tag += '>'+json_data[a]['cancel_request_no']+'</option>';
                if(cancelReqNo=='00' || cancelReqNo==''){
                    if(request_no.includes(json_data[a]['request_no'])==false){
                        request_no.push(json_data[a]['request_no'].trim());
                        tag_a += '<option value="'+json_data[a]['request_no']+'">'+json_data[a]['request_no']+'</option>';
                    }
                }else{
                    if(json_data[a]['cancel_request_no']==cancelReqNo){
                        if(request_no.includes(json_data[a]['request_no'])==false){
                            request_no.push(json_data[a]['request_no'].trim());
                            tag_b += '<option value="'+json_data[a]['request_no']+'">'+json_data[a]['request_no']+'</option>';
                        }
                    }
                }
            }
            $('#cancel_req_no_'+num).html(tag);
            $('#pending_cancel_req_no_'+num).html(tag);
            if(cancelReqNo=='00' || cancelReqNo==''){
                $('#relax_req_no_'+num).html(tag_a);
                $('#pending_relax_req_no_'+num).html(tag_a);
            }else{
                $('#relax_req_no_'+num).html(tag_b);
                $('#pending_relax_req_no_'+num).html(tag_b);
            }
            $('#apr_srch_req_no_'+num).html(tag);
            $('#hold_srch_req_no_'+num).html(tag);
            $('#recheck_srch_req_no_'+num).html(tag);
            $('#reject_srch_req_no_'+num).html(tag);
        }
    });
}
function fetchCancelWiseReqFn(n,cancelReqNo){
    getAllDprRelaxCnclReqNoListFn(n,cancelReqNo);
}


function cancelTrailListSectionFn(dprIds){
    $.ajax({
        url: "php_function/searching.php",
        data: {action:'getCancelTrailList',dprIds:dprIds},
        type: 'POST',
        success: function(data) {
            console.log('getCancelTrailList : '+data);
            var json_data = JSON.parse(data);
            var tag = "";
            for(var i = 0; i < json_data.length; i++){
                var num = i+1;
                tag += '<tr>';
                    tag += '<td>'+num+'</td>';
                    tag += '<td style="color:'+json_data[i]['color']+'">'+json_data[i]['remarks']+'</td>';
                    tag += '<td>'+json_data[i]['fullname']+'</td>';
                    tag += '<td>'+json_data[i]['created_on']+'</td>';
                    tag += '<td>'+json_data[i]['reason']+'</td>';
                    tag += '<td>'+json_data[i]['ip_addr']+'</td>';
                tag += '</tr>';
            }
            $('#trailCnclList').html(tag);
        }
    })
};


//-------------------Approval
function getPendingDPRBodyFn(){
    // alert('getPendingDPRBodyFn');
    // return false;
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:'approvePending'},
        success:function(values){
            // console.log('SKR_Pending :'+values);

            var json_data = JSON.parse(values);
            if(json_data['valueCheck']!='0'){
                var tag = "";
                for(var i = 0; i < json_data.length; i++){
                    var counterNum = i+1;
                    tag += "<tr>";
                    tag += "<td>"+counterNum+"</td>";
                    tag += "<td>"+json_data[i]['request_no']+"</td>";
                    tag += "<td onclick='main_emp_list_fn("+json_data[i]['ids']+")' class='emp_cursor_style' data-toggle='modal' data-target='#exampleModalLong'>"+json_data[i]['emp_rows_num']+"</td>";
                    tag += "<td>"+json_data[i]['from_date']+"</td>";
                    tag += "<td>"+json_data[i]['last_relaxation_date']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['statusClr']+"'>"+json_data[i]['status']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['pendingDataColor']+"'>"+json_data[i]['pendingData']+"</td>";
                    tag += "<td>"+json_data[i]['created_on']+"</td>";
                    tag += "<td><a href='#' onclick='dpr_emp_view_aprvl_fn("+json_data[i]['ids']+",4)' style='text-decoration:none;' class='btn btn-warning btn-xs'><b>View</b></a></td>";
                    tag += "</tr>";
                }
            }else{
                var tag = "";
            }
            $('#pendingAprvlMyDprBody').html(tag);
        }
    });
}

function getPendingDPRBodyCancelFn(){
    $.ajax({
        url:'php_function/searching.php',
        type:'POST',
        data:{action:'cancelPending'},
        success:function(values){
            // console.log('SKR :'+values);
            var json_data = JSON.parse(values);
            if(json_data['valueCheck']!='0'){
                var tag = "";
                var cancelVls = 9999;
                tag += '<input type="hidden" id="count_rows_'+json_data[0]['num']+'" value="'+json_data[0]['count_all']+'">';
                for(var i = 0; i < json_data.length; i++){
                    var counterNum = i+1;
                    tag += "<tr>";
                    tag += "<td>"+counterNum+"</td>";
                    tag += "<td>"+json_data[i]['cancel_request_no']+"</td>";
                    tag += "<td>"+json_data[i]['request_no']+"</td>";
                    tag += "<td onclick='main_emp_list_fn("+json_data[i]['ids']+","+cancelVls+")' class='emp_cursor_style' data-toggle='modal' data-target='#exampleModalLong'>"+json_data[i]['emp_rows_num']+"</td>";
                    tag += "<td>"+json_data[i]['created_by_name']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['statusClr']+"'>"+json_data[i]['status']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['pendingDataColor']+"'>"+json_data[i]['pendingData']+"</td>";
                    tag += "<td>"+json_data[i]['created_on']+"</td>";
                    tag += "<td><a href='#' onclick='dpr_emp_view_cancel_fn("+json_data[i]['ids']+",4)' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a></td>";
                    tag += "</tr>";
                }
            }else{
                var tag = "";
            }
            $('#pendingCancelMyDprBody').html(tag);
        }
    });
}



function dpr_emp_view_aprvl_fn(ids, viewid){
    localStorage.setItem('getIds', ids);
    localStorage.setItem('getViewid', viewid);
    location.href='../../../master_hr/dpr_relax/view_dpr_emp_details.php';
}
function dpr_emp_view_cancel_fn(ids, viewid){
    localStorage.setItem('getIds', ids);
    localStorage.setItem('getViewid', viewid);
    location.href='../../../master_hr/dpr_relax/view_dpr_cancel_details.php';
}













