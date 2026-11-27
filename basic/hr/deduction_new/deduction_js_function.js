

function getEmpList(orgId, month_yr, loc_id){
    $.ajax({
        url:'dedeuctionenrtyprocessajax.php',
        type:'POST',
        data:{orgId:orgId,month_yr:month_yr,loc_id:loc_id},
        success:function(values){
            $('#result').html(values);
            var jsonVls = JSON.parse(values);
            getIdsVlsOfOrg(orgNameVls, month_yr, empName);
        }
    });
};    

function getIdsVlsOfOrg(orgNameVls, month_yr, loc_id){
    var idsList = $('#idsVls_dd').val();
    $.ajax({
        url:'dedeuctionenrtyprocessajax.php',
        type:'POST',
        data:{orgNameVls:orgNameVls,orgBonusType:orgBonusType,empName:empName},
        success:function(values){
            var jsonData = JSON.parse(values);
            $('#getCount').val(jsonData['empArray'].length);
            var saveIds = '';
            var chkAlls = 0; //checkboxAllCount
            for (var i = 0; i < jsonData['empArray'].length; i++) {
                var counter = i+1;
                var splVls = jsonData['empArray'][i]['idVls'].split('|');
                var idVls = splVls[0];
                var empSlry = splVls[1];
                var empDays = splVls[2];
                var getBonus = splVls[3];

                //*******Checkbox checked Start
                if (jsonData['empArray'].length==counter) {
                    saveIds += idVls;
                }else{
                    saveIds += idVls+', ';
                }
                if (idsList!='') {
                    var listId = $('#listId_'+counter).val();
                    var splListVls = idsList.split(', ');
                    var chkAry = [];
                    for (var a = 0; a < splListVls.length; a++) {
                        if (splListVls[a]!='') {
                            chkAry.push(splListVls[a].trim());
                        }
                    }
                    if (chkAry.includes(listId)==true) {
                        document.getElementById('listId_'+counter).checked=true;
                    }

                    if (document.getElementById('listId_'+counter).checked==true) {
                        chkAlls = chkAlls+1;
                    }

                    // console.log(chkAry.length+'---'+jsonData['empArray'].length+'---'+chkAlls);

                    if (jsonData['empArray'].length!=chkAlls) {
                        document.getElementById('bonusCheck').checked=false;
                    }else{
                        document.getElementById('bonusCheck').checked=true;
                    }
                }
                //*******Checkbox checked End

                if (orgBonusOn!=undefined && orgBonusOn!='' && orgBonusOn!='0') {
                    $('#setBonusOn_'+counter).html(jsonData['orgBTypeVls'][0]['b_on']);
                    $('#setBonusPer_'+counter).html(jsonData['orgBTypeVls'][0]['b_per']);
                    $('#setBonusSalary_'+counter).html(empSlry);
                    $('#setBonusDays_'+counter).html(empDays);
                    $('#setBonusAmounts_'+counter).html(getBonus);
                }else{
                    $('#setBonusOn_'+counter).html('');
                    $('#setBonusPer_'+counter).html('');
                    $('#setBonusSalary_'+counter).html('');
                    $('#setBonusDays_'+counter).html('');
                    $('#setBonusAmounts_'+counter).html('');
                }
            }
            $('#saveAllIdsVls_bonus').val('');
            $('#saveAllIdsVls_bonus').val(saveIds);
        }
    });
}

function bonusRequestSubmitOfEmp(formName){

        var orgId = $('#org_id').val();
        var month_yr = $('#month_yr').val();
        var loc_id = $('#loc_id').val();
        var messages = $('#message').val();

            var getCount = $('#getCount').val();
            var checkNum=[];
            var empDtls='';
            for (var i = 1; i <= getCount; i++) {
                var eleId=document.getElementById('listId_'+i);
                if (eleId.checked==true) {
                    checkNum.push(1);
                    var empId = $('#listId_'+i).val();
                    var setBonusOn = $('#setBonusOn_'+i).html();
                    var setBonusSalary = $('#setBonusSalary_'+i).html();
                    var setBonusPer = $('#setBonusPer_'+i).html();
                    var setBonusDays = $('#setBonusDays_'+i).html();
                    var setBonusAmounts = $('#setBonusAmounts_'+i).html();

                    if (getCount==i) {
                        empDtls += empId+'|'+setBonusOn+'|'+setBonusSalary+'|'+setBonusPer+'|'+setBonusDays+'|'+setBonusAmounts;
                    }else{
                        empDtls += empId+'|'+setBonusOn+'|'+setBonusSalary+'|'+setBonusPer+'|'+setBonusDays+'|'+setBonusAmounts+',';
                    }
                }else{
                    checkNum.push(0);
                }
            }
            if (checkNum.includes(1)==true) {
                if (orgId!='' && month_yr!='' && orgBonusMode!='' && loc_id!=''){
                    var continueSubmit=1;
                }else{
                    var continueSubmit=0;
                }

                if (continueSubmit==1) {
                    var formData = new FormData(searchfrmpage);
                    formData.append('action','empBonusRequestSubmit');
                    formData.append('empDtls',empDtls);
                    $.ajax({
                        url:'dedeuctionenrtyprocessajax.php',
                        type:'POST',
                        data:formData,
                        contentType:false,
                        processData:false,
                        success:function(values){
                            
                            // if (values.trim()=='1') {
                                // $('#orgName').val('');
                                // $('#orgBonusType').val('');
                                // $('#orgBonusMode').val('');
                                // $('#orgBonusOn').val('');
                                // $('#orgBasedOn').val('');
                                // $('#orgBonusPer').val('');
                                // $('#bonusMessages').val('');
                                // document.getElementById('bonusCheck').checked=false;
                                getEmpList('', '');
                                $('#submitErrorMsg').html('<span style="color: green; font-weight: bold;">Bonus request submited successfully...!!</span>');
                            // }else{

                            // }
                        }
                    });
                }else{
                    $('#submitErrorMsg').html('<span style="color: red; font-weight: bold;">Please enter the all fields...!!</span>');
                }
            }else{
                $('#submitErrorMsg').html('<span style="color: red; font-weight: bold;">Please check the any one checkbox of Employee Details...!!</span>');
            }
           
}
$('#searchEmpName').on('keyup', function(){
    var empName = $(this).val();
    var orgName = $('#org_id').val();
    var month_yr = $('#datepicker1').val();
    var loc_id = $('#loc_id').val();
    // getEmpList(orgName, month_yr, loc_id);
    if (empName!='') {
        $('#closeSerBtn').show();
    }else{
        $('#closeSerBtn').hide();
    }
});
$('#closeSerBtn').on('click', function(){
    $('#searchEmpName').val('');
    $('#closeSerBtn').hide();
    var empName = $(this).val();
    var orgName = $('#org_id').val();
    var month_yr = $('#datepicker1').val();
    var loc_id = $('#loc_id').val();
    // getEmpList(orgName, month_yr, loc_id);
});


function allCheckFn(vls,keys){
    var ele=document.getElementsByClassName(keys+'Check');
    var eleId=document.getElementById(keys+'Check');
    if (vls=='All') {
        for(var i=0; i<ele.length; i++){
            if(ele[i].type=='checkbox'){
                if (eleId.checked==true) {
                    ele[i].checked=true;
                }else{
                    ele[i].checked=false;
                }
            }  
        }
    }else{
        var counter=0;
        for(var i=0; i<ele.length; i++){
            if(ele[i].type=='checkbox'){
                if (ele[i].checked==true) {
                    counter++;
                }
            }  
        }
        if (ele.length==counter) {
            eleId.checked=true;
        }else{
            eleId.checked=false;
        }
    }
}

function saveIdsVls(slNo, ids, keys){
    var saveAllIdsVls = $('#saveAllIdsVls_'+keys).val();
    var saveId = $('#idsVls_'+keys).val();
    var listSlIdVls = $('#listId_'+slNo).val();
    var allCheck = document.getElementById(keys+'Check').checked;
    
    if (slNo=='All') {
        if (allCheck==true) {
            saveAllIdsVls = saveId+', '+saveAllIdsVls;
            $('#idsVls_'+keys).val(saveAllIdsVls);
        }else{

            var allIdsVlsSpl = saveAllIdsVls.split(',');
            var allCheckAryv = [];
            for (var i = 0; i < allIdsVlsSpl.length; i++) {
                allCheckAryv.push(allIdsVlsSpl[i].trim());
            }

            var saveIdSpl = saveId.split(',');
            var datas = '';
            for (var i = 0; i < saveIdSpl.length; i++) {
                counter=i+1;
                if (allCheckAryv.includes(saveIdSpl[i].trim())==false) {
                    datas += saveIdSpl[i]+', ';
                }
            }
            $('#idsVls_'+keys).val(datas);
        }
    }else{
        var listSlId = document.getElementById('listId_'+slNo).checked;

        if (saveId!='') {
            if (listSlId==true) {
                saveId += ', '+ids;
                $('#idsVls_'+keys).val(saveId);
            }else{
                var saveIdSpl = saveId.split(',');
                if (saveIdSpl[1]!=undefined && saveIdSpl[1]!='') {
                    var datas = '';
                    var counter=0;
                    for (var i = 0; i < saveIdSpl.length; i++) {
                        counter=i+1;
                        if (saveIdSpl[i].trim()!=ids) {
                            if (saveIdSpl.length==counter) {
                                datas += saveIdSpl[i];
                            }else{
                                datas += saveIdSpl[i]+', ';
                            }
                        }
                    }
                    $('#idsVls_'+keys).val(datas);
                }else{
                    if (saveIdSpl[0]==saveId) {
                        $('#idsVls_'+keys).val('');
                    }else{
                        $('#idsVls_'+keys).val(ids);
                    }
                }
            }
        }else{
            $('#idsVls_'+keys).val(ids);
        }
    }
}


function getIdsVlsOfOrg(orgNameVls, orgBonusType='0', empName='0', getEdit='0'){
    var getCount = $('#getCount').val(); 
    var idsList = $('#idsVls_dd').val();
    var orgBonusOn = $('#orgBonusOn').val();
    var orgBonusPer = $('#orgBonusPer').val();
    $.ajax({
        url:'php_function/add_bonus_request.php',
        type:'POST',
        data:{action:'orgIdsCheck',orgNameVls:orgNameVls,empName:empName,getEdit:getEdit,orgBonusType:orgBonusType},
        success:function(values){
            // console.log('values :- '+values);
            // return false;
            var jsonData = JSON.parse(values);
            // $('#getCount').val(jsonData.length);
            var saveIds = '';
            var saveIdsEdit = '';
            var chkAlls = 0; //checkboxAllCount
            for (var i = 0; i < jsonData.length; i++) {
                var counter = i+1;
                var idVls = jsonData[i]['ids'];

                //*******Add Checkbox checked Start
                    if (jsonData['empArray'].length==counter) {
                        saveIds += idVls;
                    }else{
                        saveIds += idVls+', ';
                    }

                    if (idsList!='') {
                        var listId = $('#listId_'+counter).val();
                        var splListVls = idsList.split(', ');
                        var chkAry = [];
                        for (var a = 0; a < splListVls.length; a++) {
                            if (splListVls[a]!='') {
                                chkAry.push(splListVls[a].trim());
                            }
                        }
                        if (chkAry.includes(listId)==true) {
                            document.getElementById('listId_'+counter).checked=true;
                        }

                        if (document.getElementById('listId_'+counter).checked==true) {
                            chkAlls = chkAlls+1;
                        }

                        // console.log(chkAry.length+'---'+jsonData['empArray'].length+'---'+chkAlls);

                        if (jsonData.length!=chkAlls) {
                            document.getElementById('ddCheck').checked=false;
                        }else{
                            document.getElementById('ddCheck').checked=true;
                        }
                    }

                //*******Add Checkbox checked End
            }
            $('#saveAllIdsVls_dd').val('');
            $('#saveAllIdsVls_dd').val(saveIds);
        }
    });
}


//**********************************

function FilterkeyWord_search_table() {
   // Count td if you want to search on all table instead of specific column
   var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
   // Declare variables
   var input, filter, table, tr, td, i;
   input = document.getElementById("searchEmpName");
   var input_value = document.getElementById("searchEmpName").value;
   filter = input.value.toLowerCase();
   if (input_value != '') {
      table = document.getElementById("ddtable");
      tr = table.getElementsByTagName("tr");
       for (i = 1; i < tr.length; i++) {
         var flag = 0;
         for (j = 0; j < count; j++) {
            td = tr[i].getElementsByTagName("td")[j];
            if (td) {
               var td_text = td.innerHTML;
               if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                  //var td_text = td.innerHTML;  
                  //td.innerHTML = 'shaban';
                  flag = 1;
               } else {
                  //DO NOTHING
               }
            }
         }
         if (flag == 1) {
            tr[i].style.display = "";
         } else {
            tr[i].style.display = "none";
         }
      }
   } else {
      //RESET TABLE
      $('#maxRows').trigger('change');
   }
}