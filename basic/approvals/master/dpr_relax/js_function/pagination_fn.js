$(document).ready(function(){
	addPageVls();
	divAdd(); // Add Elements
	getDataWithSelectEntries(0, 10);
});


// Clear Storage
function clearStorage(){
	var act_menu_Vls_chk = localStorage.getItem('act_menu_Vls_chk');
	var act_menu_Vls = localStorage.getItem('act_menu_Vls');
	if(act_menu_Vls_chk!=act_menu_Vls){
		localStorage.setItem('actModuleVls','');
		localStorage.setItem('actVls','');
		localStorage.setItem('act_tab_Vls','');
		localStorage.setItem('tabNum','');
	}
	continuePaginationProcess();
}
// menu active
function activeModule(vls){
	localStorage.setItem('actModuleVls',vls);
}
function activeMenu(vls, n){
    localStorage.setItem('actVls',vls);
	localStorage.setItem('act_tab_Vls',vls);
    localStorage.setItem('tabNum',n);
	var actModuleVls = localStorage.getItem('actModuleVls');
	localStorage.setItem('countIds',actModuleVls+'_'+vls);
}
function inActiveMenuId(vls, actModuleVls='0000'){
	// active in
	localStorage.setItem('actVls',vls);
	var act_menu_Vls = localStorage.getItem('act_menu_Vls');
	localStorage.setItem('act_menu_Vls_chk',act_menu_Vls);
	var act_tab_Vls = localStorage.getItem('act_tab_Vls');
	if(act_tab_Vls!=undefined && act_tab_Vls!=''){
		localStorage.setItem('actVls',act_tab_Vls);
	}else{
		localStorage.setItem('actVls',vls);
	}
	localStorage.setItem('countIds',actModuleVls+'_'+actVls);
	var actVls = localStorage.getItem('actVls');
	var tabNum = localStorage.getItem('tabNum');
	if(tabNum=='1'){
		tabNum = '';
	}
	var actModuleVls = localStorage.getItem('actModuleVls');
	if(actVls!=undefined){
		if(actVls==vls){
			localStorage.setItem('actVls',vls);
		}else{
			localStorage.setItem('actVls',actVls);
		}
		$('#'+actModuleVls+'_'+actVls).attr('class','active');
		$('#listing_reqtab'+tabNum).attr('class', 'tab-pane fade active in'); //dpr_listing_reqtab1
		localStorage.setItem('countIds',actModuleVls+'_'+actVls);
	}else{
		localStorage.setItem('actVls',vls);
		$('#'+actModuleVls+'_'+vls).attr('class','active');
		$('#listing_reqtab'+tabNum).attr('class', 'tab-pane fade active in'); //dpr_listing_reqtab1
		localStorage.setItem('countIds',actModuleVls+'_'+vls);
	}
}

function sortby(vls, n){
	localStorage.setItem('sortby',vls);
	var sortbyId = $('#sortbyId_'+n).val();
	if(sortbyId=='DESC'){
		$('#sortbyId_'+n).val('ASC');
	}else{
		$('#sortbyId_'+n).val('DESC');
	}
	allFinalFn(n);
}
function searchAllTypeVlsFn(vls, n){
	//----Date format will be modify...
	localStorage.setItem('searchAllVls',vls);
	allFinalFn(n);
}
//---------------*************

function divAdd(){ // Add Elements
	localStorage.setItem('sortby','');
	localStorage.setItem('searchAllVls','');
	for (var i = 1; i <= 15; i++) {
		var div = $('#skDataTable'+i).is(":visible");
		// if (div == true) {
		if ($('#skDataTable'+i).length > 0) {
		    var tbodyId = document.getElementById('skDataTable'+i).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
			//****************************
			const newNode = document.createElement("div");
			newNode.setAttribute('id','skTop'+i);
			const list = document.getElementById("skDataTable"+i);
			list.insertBefore(newNode, list.children[0]);
			setElementsInTop(i);
			//****************************
		    let skDataTable = document.getElementById('skDataTable'+i);
		    let div = document.createElement('div');
		    div.setAttribute('id','skBottom'+i);
		    insertAfter(div, skDataTable.lastElementChild, i);
		}
	}
}
function setElementsInTop(i){ // Add Elements
	
	//----------With Searching filter
	//var topElements = '<input type="hidden" id="checkRowsList'+i+'"><input type="hidden" id="sortbyId_'+i+'" value="DESC"><input type="hidden" id="getRowsList'+i+'"><input type="hidden" id="numOfClm_'+i+'" value="1"><input type="hidden" id="getRowsListSearch'+i+'" value="0|10|0|10"><div style="text-align: left; margin: 10px 0px -20px 0px;"><span style="font-family: Arial, Helvetica, sans-serif; font-size: 13px;">Show :</span> <select class="" style="font-size: 12px;" onchange="getDataWithSelectEntries(0, this.value, '+i+')"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option><option value="200">200</option></select> <span style="font-family: Arial, Helvetica, sans-serif; font-size: 13px;">entries</span></div><div style="text-align: right;"><span style="font-family: Arial, Helvetica, sans-serif; font-size: 13px;">Search :</span> <input type="text" onkeyup="searchAllTypeVlsFn(this.value, '+i+')" style="font-size: 12px; margin: 0px 0px 2px 0px; border: 1px solid #c4b9b9; border-radius: 2px;"><br/></div>';

	//----------Without Searching filter
	var topElements = '<input type="hidden" id="checkRowsList'+i+'"><input type="hidden" id="sortbyId_'+i+'" value="DESC"><input type="hidden" id="getRowsList'+i+'"><input type="hidden" id="numOfClm_'+i+'" value="1"><input type="hidden" id="getRowsListSearch'+i+'" value="0|10|0|10">';
	   // <div style="text-align: left; margin: 10px 0px -12px 0px;"><span style="font-family: Arial, Helvetica, sans-serif; font-size: 13px;">Show :</span> <select class="" style="font-size: 12px;" onchange="getDataWithSelectEntries(0, this.value, '+i+')"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option><option value="200">200</option></select> <span style="font-family: Arial, Helvetica, sans-serif; font-size: 13px;">entries</span></div>
	    topElements += '<div style="text-align: right;"><br/></div>';
	document.getElementById('skTop'+i).innerHTML=topElements;
};
function insertAfter(newNode, existingNode, i) { // Add Elements
    existingNode.parentNode.insertBefore(newNode, existingNode.nextSibling);
    setElementsInBottom(i);
}
function setElementsInBottom(i){ // Add Elements
	var topElements = '<div style="text-align: left; position: absolute; margin-top: 5px;"><div class="" id="showEntries_'+i+'"></div></div><div style="text-align: right; margin-top: -20px;"><div class="pagination1 pull-right"><span id="oneStepBack_'+i+'"></span> <span id="numClmnVls_'+i+'"></span> <span id="oneStepForward_'+i+'"></span></div></div>';
	document.getElementById('skBottom'+i).innerHTML=topElements;
};
function getDataWithSelectEntries(start, end, n=''){
	if (n=='') {
		for (var i = 1; i <= 15; i++) {
			var div = $('#skDataTable'+i).is(":visible");
				// console.log('skDataTable :- '+$('#skDataTable'+i).length);
			// if (div == true) {
			if ($('#skDataTable'+i).length > 0) {
				$('#checkRowsList'+i).val(start+'|'+end);
				$('#getRowsList'+i).val(start+'|'+end+'|'+start+'|'+end);
			    var tbodyId = document.getElementById('skDataTable'+i).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
			    localStorage.setItem('funNum',i);
				allFetchingDataFn(tbodyId, i);
			}
		}
	}else{
		var div = $('#skDataTable'+n).is(":visible");
		if (div == true) {
			$('#checkRowsList'+n).val(start+'|'+end);
			var vls = $('#numOfClm_'+n).val();

			var totalVls = localStorage.getItem('totalVls_'+n);
			var res = parseInt(vls)*parseInt(end);
			if (totalVls>res) {
				viewData(vls, n);
			}else{
				var getV = 1;
				$('#numOfClm_'+n).val(getV);
				viewData(getV, n);
			}
		}
	}
}
function getTableEntriesVls(totalVls, getRows, n){
	localStorage.setItem('funNum',n);
	var getRvls = getRows.split('|');
	var start = getRvls[0];
	if (start==0) {
		var start = 1;
	}
	var end = getRvls[1];
	if (parseInt(totalVls)<=parseInt(end)) {
		end = totalVls;
	}
	var tag = "Showing "+start+" to "+end+" of "+totalVls+" entries";
	localStorage.setItem('totalVls_'+n,totalVls);
	$('#showEntries_'+n).html(tag);
	//************************************
	displayClmNum(totalVls, n);
};
function displayClmNum(totalVls, n){
	var checkRowsList = $('#checkRowsList'+n).val();
	var sk = checkRowsList.split('|');
	var end = sk[1];
	var listV = parseInt(totalVls)/parseInt(end);
	let text = listV.toString();
	var res = text.split('.');
	if (res[1]!=undefined) {
		var getV = parseInt(res[0])+1;
	}else{
		var getV = listV;
	}
	var vls = $('#numOfClm_'+n).val();
	var tag = '';
	var getPart = parseInt(getV)/5;
	let text_a = getPart.toString();
	var res_a = text_a.split('.');
	if (res_a[1]!=undefined) {
		var getV_a = parseInt(res_a[0])+1;
	}else{
		var getV_a = getPart;
	}

	// console.log('vls :- '+vls+', getPart :- '+getPart+', getV :- '+getV+', getV_a :- '+getV_a);

	var runNum = 1;
	for (var i = 1; i <= getV_a; i++) {
		var end = parseInt(i)*5;
		var start = parseInt(end)-4;
		if (vls >= start && vls <= end) {
			if (getV_a!=i) {
				var checkForLastColumns = localStorage.getItem('checkForLastColumns');
				if (checkForLastColumns!='' && checkForLastColumns!=null) {
					localStorage.setItem('checkForLastColumns','');
				}
				if (vls==1) {
					$('#oneStepBack_'+n).html('<a href="javascript:void(0);">&laquo; First</a><a>&lsaquo; Prev</a>');
					if (getV<=vls) {
						$('#oneStepForward_'+n).html('<a href="javascript:void(0);">Next &rsaquo;</a><a>Last &raquo;</a>');
					}else{
						$('#oneStepForward_'+n).html('<a  href="javascript:void(0);" onclick="oneStepForward('+n+')">Next &rsaquo;</a><a href="javascript:void(0);" onclick="endForward('+n+')">Last &raquo;</a>');
					}
				}else{
						$('#oneStepBack_'+n).html('<a href="javascript:void(0);" onclick="homeBack('+n+')">&laquo; First</a><a href="javascript:void(0);" onclick="oneStepBack('+n+')">&lsaquo; Prev</a>');
					if (getV<=vls) {
						$('#oneStepForward_'+n).html('<a href="javascript:void(0);">Next &rsaquo;</a><a href="javascript:void(0);">Last &raquo;</a>');
					}else{
						$('#oneStepForward_'+n).html('<a href="javascript:void(0);" onclick="oneStepForward('+n+')">Next &rsaquo;</a><a href="javascript:void(0);" onclick="endForward('+n+')">Last &raquo;</a>');
					}
				}
				for (var a = start; a <= end; a++) {
					if (vls==a) {
						tag += '<a href="javascript:void(0);" id="pgNum_'+a+'_'+n+'" class="active" onclick="viewData('+a+', '+n+')">'+a+'</a>';
					}else{
						tag += '<a href="javascript:void(0);" id="pgNum_'+a+'_'+n+'" onmouseover="activeVls('+a+', '+n+')" onmouseout="inActiveVls('+a+', '+n+')" onclick="viewData('+a+', '+n+')">'+a+'</a>';
					}
				}
				if (getV_a > 1) {
					var multiVls_a = parseInt(i)*6;
					var multiVls = parseInt(multiVls_a)*5;
					if (getV >= multiVls) {
						var getLastNo = multiVls;
					}
					var viewLstVls = parseInt(end)+10;
					if (viewLstVls<=getV) {
						tag += ' <a>. . . .</a>';
						tag += '<a href="javascript:void(0);" id="pgNum_'+viewLstVls+'_'+n+'" onmouseover="activeVls('+viewLstVls+', '+n+')" onmouseout="inActiveVls('+viewLstVls+', '+n+')" onclick="viewData('+viewLstVls+', '+n+')">'+viewLstVls+'</a> ';
					}else{
						tag += ' <a>. . . .</a>';
						tag += '<a href="javascript:void(0);" id="pgNum_'+getV+'_'+n+'" onmouseover="activeVls('+getV+', '+n+')" onmouseout="inActiveVls('+getV+', '+n+')" onclick="viewData('+getV+', '+n+')">'+getV+'</a> ';
					}
					if (getV_a>1) {
						//tag += ' <input type="number" style="width:52px; font-size: 12px;" id="checkClmnValue_'+n+'" onkeypress="checkClmnKeyPress(event, this.value, '+getV+', '+n+')">';
					}
					runNum++;
				}
			}else{
				if (res_a[1]!=undefined) {
					if (res_a[1]==1) {
						var divRes = 1;
					}else{
						var divRes = parseInt(res_a[1])/2;
					}
					if (getV_a==1) {
						$('#oneStepBack_'+n).html('');
						$('#oneStepForward_'+n).html('');
					}else {
						if (getV>vls) {
							$('#oneStepBack_'+n).html('<a href="javascript:void(0);" onclick="homeBack('+n+')">&laquo; First</a><a href="javascript:void(0);" onclick="oneStepBack('+n+')">&lsaquo; Prev</a>');
							$('#oneStepForward_'+n).html('<a href="javascript:void(0);" onclick="oneStepForward('+n+')">Next &rsaquo;</a><a href="javascript:void(0);" onclick="endForward('+n+')">Last &raquo;</a>');
						}else if (getV=vls) {
							$('#oneStepBack_'+n).html('<a href="javascript:void(0);" onclick="homeBack('+n+')">&laquo; First</a><a href="javascript:void(0);" onclick="oneStepBack('+n+')">&lsaquo; prev</a>');
							$('#oneStepForward_'+n).html('<a href="javascript:void(0);">Next &rsaquo;</a><a>Last &raquo;</a>');
						}else{
							// console.log('FFF'); //---------Hold
							$('#oneStepBack_'+n).html('<a href="javascript:void(0);">&laquo; First</a><a href="javascript:void(0);">&lsaquo; Prev</a>');
							$('#oneStepForward_'+n).html('<a href="javascript:void(0);">&rsaquo; Next</a> <a href="javascript:void(0);">&raquo; Last</a>');
						}
					}
				}else{
					if (getV > 5) {
						if (start<end) {
							var divResss_a = parseInt(end)-parseInt(start);
							var divResss = parseInt(divResss_a)+1;
						}else{
							var divResss_a = parseInt(getV)-parseInt(vls);
							var divResss = parseInt(divResss_a)+1;
						}
						var checkForLastColumns = localStorage.getItem('checkForLastColumns');
						if (checkForLastColumns=='' || checkForLastColumns==null) {
							localStorage.setItem('checkForLastColumns',divResss);
							var divRes = divResss;
							$('#oneStepBack_'+n).html('<a href="javascript:void(0);" onclick="homeBack('+n+')">&laquo; First</a><a href="javascript:void(0);" onclick="oneStepBack('+n+')">&lsaquo; Prev</a>');
						}else{
							if (getV_a!=1) {
								if (getV<=vls) {
									$('#oneStepBack_'+n).html('<a href="javascript:void(0);" onclick="homeBack('+n+')">&laquo; First</a><a href="javascript:void(0);" onclick="oneStepBack('+n+')">&lsaquo; Prev</a>');
									$('#oneStepForward_'+n).html('<a href="javascript:void(0);">Next &rsaquo;</a><a>&raquo; Last</a>');
								}else{
									$('#oneStepBack_'+n).html('<a href="javascript:void(0);" onclick="homeBack('+n+')">&laquo; First</a><a href="javascript:void(0);" onclick="oneStepBack('+n+')">&lsaquo; Prev</a>');
									$('#oneStepForward_'+n).html('<a onclick="oneStepForward('+n+')">Next &rsaquo;</a><a href="javascript:void(0);" onclick="endForward('+n+')">Last &raquo;</a>');
								}
							}else{
								$('#oneStepBack_'+n).html('');
								$('#oneStepForward_'+n).html('');
							}
							
							var divRes = checkForLastColumns;
						}
					}else{
						var divRes = getV;
					}
				}
				$('#oneStepBack_'+n).html('<a href="javascript:void(0);" onclick="homeBack('+n+')">&laquo; First</a><a href="javascript:void(0);" onclick="oneStepBack('+n+')">&lsaquo; Prev</a>');
				var aa = start;
				for (var a = 1; a <= divRes; a++) {
					if (vls==aa) {
						tag += '<a href="javascript:void(0);" id="pgNum_'+aa+'_'+n+'" class="active" onclick="viewData('+aa+', '+n+')">'+aa+'</a>';
					}else{
						tag += '<a href="javascript:void(0);" id="pgNum_'+aa+'_'+n+'" onmouseover="activeVls('+aa+', '+n+')" onmouseout="inActiveVls('+aa+', '+n+')" onclick="viewData('+aa+', '+n+')">'+aa+'</a>';
					}
					aa = parseInt(aa)+1;
				}
				$('#oneStepForward_'+n).html('<a href="javascript:void(0);" onclick="oneStepForward('+n+')">Next &rsaquo;</a><a href="javascript:void(0);" onclick="endForward('+n+')">Last &raquo;</a>');
				if (getV_a>1) {
				//	tag += ' <input type="number" style="width:52px; font-size: 12px;" id="checkClmnValue_'+n+'" onkeypress="checkClmnKeyPress(event, this.value, '+getV+', '+n+')">';
				}
			}
		}
	}
	$('#numClmnVls_'+n).html(tag);
}

function checkClmnValueBlur(vls, getV, n){
	if (vls<=getV) {
		viewData(vls, n);
	}
}

function checkClmnKeyPress(event, vls, getV, n){
	if (event.key === "Enter") {
	    if (vls<=getV) {
			viewData(vls, n);
		}
	    event.preventDefault();
	}else{
	 	$('#checkClmnValue_'+n).on('keyup', function(){
	 		var vls = $(this).val();
	 		if (vls>getV) {
				alert('Please enter value between 1 to '+getV);
				$('#checkClmnValue_'+n).val('');
			}
	 	})
	}
}


//****StyleSheet
function activeVls(num, n){
	// $('#pgNum_'+num+'_'+n).css('background','#bdb8b8');
	//document.getElementById('pgNum_'+num+'_'+n).style.cssText = "font-family: Arial, Helvetica, sans-serif; font-size: 13px; padding: 2px 5px; margin-left: 0.5px; cursor: pointer; background: #ebe7e7; border: 1px solid gray; border-radius: 4px;";
	// $('#pgNum_'+num+'_'+n).css('background','#bdb8b8');
}
function inActiveVls(num, n){
	// $('#pgNum_'+num+'_'+n).css('background','none');

	//document.getElementById('pgNum_'+num+'_'+n).style.cssText = "font-family: Arial, Helvetica, sans-serif; font-size: 13px; padding: 2px 6px;";
}
//****StyleSheet

function viewData(vls, n){
	$('#numOfClm_'+n).val(vls);
	var checkRowsList = $('#checkRowsList'+n).val();
	var sk = checkRowsList.split('|');
	var end = sk[1];
	var lastV = parseInt(vls)*parseInt(end);
	var resV = parseInt(lastV)-parseInt(end);
	var firstV = parseInt(resV)+1;
	var firstV_a = resV;
	if (vls==1) {
		var firstV = 0;
	}
	$('#getRowsList'+n).val(firstV+'|'+lastV+'|'+firstV_a+'|'+end);
	var tbodyId = document.getElementById('skDataTable'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
	var totalVls = localStorage.getItem('totalVls_'+n);
	if (totalVls>=firstV) {
		localStorage.setItem('funNum',n);
		allFetchingDataFn(tbodyId, n);
	}
}
function oneStepBack(n){
	var vls_a = $('#numOfClm_'+n).val();
	var vls_b = parseInt(vls_a)-1;
	$('#numOfClm_'+n).val(vls_b);
	var checkRowsList = $('#checkRowsList'+n).val();
	var sk = checkRowsList.split('|');
	var end = sk[1];
	var lastV = parseInt(vls_b)*parseInt(end);
	var resV = parseInt(lastV)-parseInt(end);
	var firstV = parseInt(resV)+1;
	var firstV_a = resV;
	if (vls_b==1) {
		var firstV = 0;
	}
	$('#getRowsList'+n).val(firstV+'|'+lastV+'|'+firstV_a+'|'+end);
	var tbodyId = document.getElementById('skDataTable'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
	var totalVls = localStorage.getItem('totalVls_'+n);
	if (totalVls>=firstV) {
		localStorage.setItem('funNum',n);
		allFetchingDataFn(tbodyId, n);
	}
}
function oneStepForward(n){
	var vls_a = $('#numOfClm_'+n).val();
	var vls_b = parseInt(vls_a)+1;
	$('#numOfClm_'+n).val(vls_b);
	var checkRowsList = $('#checkRowsList'+n).val();
	var sk = checkRowsList.split('|');
	var end = sk[1];
	var lastV = parseInt(vls_b)*parseInt(end);
	var resV = parseInt(lastV)-parseInt(end);
	var firstV = parseInt(resV)+1;
	var firstV_a = resV;
	if (vls_b==1) {
		var firstV = 0;
	}
	$('#getRowsList'+n).val(firstV+'|'+lastV+'|'+firstV_a+'|'+end);
	var tbodyId = document.getElementById('skDataTable'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
	var totalVls = localStorage.getItem('totalVls_'+n);
	if (totalVls>=firstV) {
		localStorage.setItem('funNum',n);
		allFetchingDataFn(tbodyId, n);
	}
}


function homeBack(n){
	$('#numOfClm_'+n).val(1);
	var checkRowsList = $('#checkRowsList'+n).val();
	var sk = checkRowsList.split('|');
	var end = sk[1];
	var lastV = 1*parseInt(end);
	var firstV = 0;
	$('#getRowsList'+n).val(firstV+'|'+lastV+'|'+firstV+'|'+lastV);
	var tbodyId = document.getElementById('skDataTable'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
	var totalVls = localStorage.getItem('totalVls_'+n);
	if (totalVls>=firstV) {
		localStorage.setItem('funNum',n);
		allFetchingDataFn(tbodyId, n);
	}
}
function endForward(n){
	var totalVls = localStorage.getItem('totalVls_'+n);
	var checkRowsList = $('#checkRowsList'+n).val();
	var sk = checkRowsList.split('|');
	var end = sk[1];
	var listV = parseInt(totalVls)/parseInt(end);
	let text = listV.toString();
	var res = text.split('.');
	if (res[1]!=undefined) {
		var getV = parseInt(res[0])+1;
	}else{
		var getV = listV;
	}
	$('#numOfClm_'+n).val(getV);
	var lastV = parseInt(getV)*parseInt(end);
	var firstV_a = parseInt(lastV)-parseInt(end);
	var firstV = parseInt(firstV_a)+1;

	$('#getRowsList'+n).val(firstV+'|'+lastV+'|'+firstV_a+'|'+end);
	var tbodyId = document.getElementById('skDataTable'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
	var totalVls = localStorage.getItem('totalVls_'+n);
	if (totalVls>=firstV) {
		localStorage.setItem('funNum',n);
		allFetchingDataFn(tbodyId, n);
	}
}

function allFetchingDataFn(tbodyId, n){
	var segments = window.location.pathname.split('/');
	var toDelete = [];
	for (var i = 0; i < segments.length; i++) {
	    if (segments[i].length < 1) {
	        toDelete.push(i);
	    }
	}
	for (var i = 0; i < toDelete.length; i++) {
	    segments.splice(i, 1);
	}
	var filename = segments[segments.length - 1];
	//---------
	var funNum = localStorage.getItem('funNum');
	var pageVls = localStorage.getItem('pageVls');
  	localStorage.setItem(pageVls+'_tbodyId_'+n,tbodyId);
	localStorage.setItem(pageVls+'_nums_'+n,n);
	switch(parseInt(funNum)) {
	  case 1:
	    // allFinalFn(filename, funNum);
	    allFinalFn(funNum);
	    break;
	  case 2:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 3:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 4:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 5:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 6:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 7:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 8:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 9:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 10:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 11:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 12:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 13:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 14:
	  	// function
	    allFinalFn(funNum);
	    break;
	  case 15:
	  	// function
	    allFinalFn(funNum);
	    break;

	  default:
	    // code block
	}
}




//*************************************** Manual Function Include, Start
function addPageVls55(){ // added this function in the own page "addPageVls()"
	var segments = window.location.pathname.split('/');
	var toDelete = [];
	for (var i = 0; i < segments.length; i++) {
	    if (segments[i].length < 1) {
	        toDelete.push(i);
	    }
	}
	for (var i = 0; i < toDelete.length; i++) {
	    segments.splice(i, 1);
	}
	var filename = segments[segments.length - 1];

	// ------------------------- Start
	if (filename=='add_bonus_request_list.php') {
		localStorage.setItem('pageVls','add');
	}
	if (filename=='manage_bonus_request_list.php') {
		localStorage.setItem('pageVls','mng');
	}
	// ------------------------- End
}
function allFinalFn55(filename, funNum){ // added this function in the own page "allFinalFn(filename, funNum)"
	if (filename=='add_bonus_request_list.php') {
		addBonusBodyFn(funNum);
	}
	if (filename=='manage_bonus_request_list.php') {
		manageBonusBodyFn(funNum);
	}
};
//*************************************** Manual Function Include, End




/***************************************** Instruction Start

------Instruction of fetching data with ajax function------

-------Link-------
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js_function/listing_tableID.js"></script>
<script type="text/javascript" src="js_function/pagination_fn.js"></script>
<script>
$(document).ready(function(){
    localStorage.setItem('act_menu_Vls','All'); //---Fixed this function
    clearStorage(); //---Fixed this function
});
function continuePaginationProcess(){
    activeModule('dpr'); //---Fixed this function
    inActiveMenuId('All','dpr'); //---Fixed this function
}
function addPageVls(){
    localStorage.setItem('pageVls','all'); //---Fixed this function, Only value name will be change for page wise.
}
function allFinalFn(funNum){
    getDPRBodyFn(funNum); //---Fixed this function, Only function name will be change.
}
</script>
-------Link-------

//Tab ( tab1, tab2, tab3) ---Start
<li class="" id="dpr_All" onclick="activeMenu('All', 1)"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">All <span class="badge" id="count_1">0</span></a></li>
<li class="" id="dpr_Approved" onclick="activeMenu('Approved', 2)"><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Approved <span class="badge" id="count_2">0</span></a></li>
<li class="" id="dpr_Pending" onclick="activeMenu('Pending', 3)"><a href="#listing_reqtab3" data-toggle="tab" aria-expanded="false">Pending <span class="badge" id="count_3">0</span></a></li>
//Tab ( tab1, tab2, tab3) ---End

* If you've to 3 tables then add the diffrent id name , Like skDataTable1, skDataTable2 skDataTable3 upto 15 tables(skDataTable15) in single page.
* Add onclick="sortby('id', 1)" HTML event.
		Example : (1) HTML event ----onclick="sortby('id', 1)"---- is very important for shorting in <th> tag.
				  (2) Two arguments added in sortby() function, like sortby('id', 1). 
				  (3) 1st argument is SQL DataTable's column's name & 2nd argument is Table Serial Number, means (sortby('id', 1) for skDataTable1 , sortby('id', 2) for skDataTable2  , sortby('id', 3) for skDataTable3)
<div id="skDataTable1" class="skDataTable">
	<table class="table table-bordered">
	    <thead style="background: gray;">
	      <tr>
	        <th width="7%" onclick="sortby('id', 1)">Sl. No.</th>
	        <th onclick="sortby('u_id', 1)">Name</th>
	        <th onclick="sortby('u_contact', 1)">Contact</th>
	        <th onclick="sortby('u_addr', 1)">Address</th>
	        <th width="23%">Action</th>
	      </tr>
	    </thead>
	    <tbody id="homePageView"></tbody>
	</table>
</div>

function getDPRBodyFn(n,aprVl='0',searching='00'){
	var pageVls = localStorage.getItem('pageVls'); //---Mandatory
    var tbodyId = localStorage.getItem(pageVls+'_tbodyId_'+n); //---Mandatory
    var num = localStorage.getItem(pageVls+'_nums_'+n); //---Mandatory
    var getRows = $('#getRowsList'+num).val(); //---Mandatory
    var getRowsSearch = $('#getRowsListSearch'+num).val(); //---Mandatory
    var sortby = localStorage.getItem('sortby'); //---Mandatory for pagination
    var sortbyId = $('#sortbyId_'+n).val(); //---Mandatory for pagination
    var searchAllVls = localStorage.getItem('searchAllVls'); //---Mandatory for AllSearch
	
	  //---Mandatory Start, If added search fields
	if (n==1) {
        var org_name = $('#org_name').val();
        var frm_date = $('#frm_date').val();
        var to_date = $('#to_date').val();
    }
    if (n==2) {
        var org_name = $('#appr_org_name').val();
        var frm_date = $('#appr_frm_date').val();
        var to_date = $('#appr_to_date').val();
    }
	if(aprVl!='0'){
        if (n==1) {
			var org_name = $('#pending_org_name').val();
			var frm_date = $('#pending_frm_date').val();
			var to_date = $('#pending_to_date').val();
        }
        if (n==2) {
			var org_name = $('#recheck_org_name').val();
			var frm_date = $('#recheck_frm_date').val();
			var to_date = $('#recheck_to_date').val();
        }
    }
    if (org_name!='') {
        getRows = getRowsSearch;
    }
      //---Mandatory End, If added search fields

	var bodyCheckVls='';
    if(pageVls=='add'){
        bodyCheckVls='allMyDprBodyCheck';
    }else if(pageVls=='all'){
        bodyCheckVls='allDprBodyCheck';
    }else if(pageVls=='pending'){
        bodyCheckVls='allMyPendingDprBodyCheck';
    }
	$.ajax({
		url:'***',
		type:'POST',
		data:{action:bodyCheckVls,rows:getRows,num:num,sortby:sortby,sortbyId:sortbyId,searchAllVls:searchAllVls,org_name:org_name,frm_date:frm_date,to_date:to_date}, //---Mandatory (rows:getRows,num:num,sortby:sortby,sortbyId:sortbyId,searchAllVls:searchAllVls)
		beforeSend: function() {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        }, 
		success:function(values){

			//---------If JSON type value return then will use this concept
				var json_data = JSON.parse(values);
				if(json_data['valueCheck']!='0'){
					var tag = "";
					tag += '<input type="hidden" id="count_rows_'+json_data[0]['num']+'" value="'+json_data[0]['count_all']+'">';
					tag += '<input type="hidden" id="count_rows_a_'+json_data[0]['num']+'" value="'+json_data[0]['count_all_a']+'">';
					for(var i = 0; i < json_data.length; i++){
						var counterNum = i+1;
						tag += "<tr>";
							tag += "<td>"+counterNum+"</td>";
						tag += "</tr>";
					}
				}else{
					var tag = "";
				}
				$('#'+tbodyId).html(tag); //---Mandatory " $('#'+tbodyId).html() "
				var count_rows = $('#count_rows_'+num).val();
				var count_rows_a = count_rows;
				if(searching!='00'){
					count_rows_a = $('#count_rows_a_'+num).val();
				}
				getTableEntriesVls(count_rows_a,getRows,num); //---Mandatory this function
				var countIds = localStorage.getItem('countIds');
				// $('#'+countIds+'_count').text(count_rows); // will check
				// $('#count_'+num).text(json_data.length); // will check
				$('#count_'+num).text(count_rows);
				// $('#srch_req_no_select').html(sltTag);
			//---------End JSON concept

			//************* If normal HTML value get
			$('#'+tbodyId).html(values); //---Mandatory " $('#'+tbodyId).html() "
			var count_rows = $('#count_rows_'+num).val();
			getTableEntriesVls(count_rows,getRows,num); //---Mandatory this function
		}
	})
}


----------------------( PHP Funcion ) Geting HTML Format Start---------------------
if (isset($_POST['action'])) {
    $action = $_POST['action'];
}
if ($action=='approvedBodyCheck') {
    $num = $_REQUEST['num']; // please change this variable for the diferent condition, not the $_REQUEST key, only variable. Like $num, $numbers, $numVls etc...
}

if ($num==1) {
	//************ //---Mandatory Start
	$num = $_REQUEST['num'];
	$rows = $_REQUEST['rows'];
	$rowsdata = explode('|', $rows);
	$start = $rowsdata[2];
	$end = $rowsdata[3];
	$limit = ' LIMIT '.$start.', '.$end; // This $limit variable add in main query for the limited fetched data.
	$start_Num = $start+1;

	$sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_leave_app");
    $count_all = mysqli_num_rows($sql_count_allreq);

    echo '<input type="hidden" id="count_rows_'.$num.'" value="'."$count_all".'">';
	//************ //---Mandatory End
}
if ($num==2) {
	//************ //---Mandatory Start
	$num = $_REQUEST['num'];
	$rows = $_REQUEST['rows'];
	$rowsdata = explode('|', $rows);
	$start = $rowsdata[2];
	$end = $rowsdata[3];
	$limit = ' LIMIT '.$start.', '.$end; // This $limit variable add in main query for the limited fetched data.
	$start_Num = $start+1;

	$sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_leave_app");
    $count_all = mysqli_num_rows($sql_count_allreq);

    echo '<input type="hidden" id="count_rows_'.$num.'" value="'."$count_all".'">';
	//************ //---Mandatory End
}
----------------------( PHP Funcion ) Geting HTML Format End---------------------


----------------------( PHP Funcion ) Geting JSON Format Start---------------------
if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];
    $moduleMenuTab = $action;
}
if ($action=='allMyDprBodyCheck') {
    $numAddDPRReq = $_REQUEST['num'];
    $frm_date = $_REQUEST['frm_date'];
    $createdBy = $_REQUEST['createdBy'];

    $allQryVls = "";
    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allQryVls .= " AND created_by='$createdBy'";
    }else{
        $allQryVls .= "";
    }
}
if ($moduleMenuTab == 'allMyDprBodyCheck') {
    //---Mandatory Start
    $searchAllVls = $_REQUEST['searchAllVls']; // Search in all columns.
    $num = $_REQUEST['num'];
    $rowsLmt = $_REQUEST['rows'];
    $rowsdata = explode('|', $rowsLmt);
    $start = $rowsdata[2];
    $end = $rowsdata[3];
    $limit = ' LIMIT '.$start.', '.$end; // $limit variable add in main query for the limited fetched data.
    $start_Num = $start+1;

    //-------Shorting
    $sortby = $_REQUEST['sortby'];
    $sortbyId = $_REQUEST['sortbyId'];
    if(!empty($sortby)){
        $orderBy = " ORDER BY ".$sortby." ".$sortbyId;
    }else{
        $orderBy = " ORDER BY id DESC";
    }
    //-------Shorting
	//---Mandatory End

	if ($moduleMenuTab == 'allMyDprBodyCheck'){
        $createdBBy = " AND created_by='$sessionid'"; // This conditin Only for Own(Add) Page other wise, $createdBBy = "";
        if ($numAddDPRReq==1) {
            $detailsOfTabWise = "";
            $vlsChk = "1";
        }else if ($numAddDPRReq==2) {
            $detailsOfTabWise = " AND status='1'";
            $vlsChk = "1";
        }else{
            $detailsOfTabWise = "";
            $vlsChk = "0";
        }
    }
	$sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main WHERE created_on<>'0000-00-00 00:00:00' $detailsOfTabWise $createdBBy $orderBy");
    $count_all = mysqli_num_rows($sql_count_allreq);

    $sql_count_allreq_a = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main WHERE created_on<>'0000-00-00 00:00:00'  $allQryVls $detailsOfTabWise $createdBBy $orderBy");
    $count_all_a = mysqli_num_rows($sql_count_allreq_a);

	$dprQry = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main WHERE created_on<>'0000-00-00 00:00:00' $allQryVls $detailsOfTabWise $createdBBy $orderBy $limit");
    $dprQry_results = mysqli_num_rows($dprQry);
    if ($dprQry_results>0) {
        $counter=$start;
        $jsonData = [];
		while($rows=mysqli_fetch_object($dprQry)){
			$from_date = date('d-m-Y', strtotime($from_date));
            $last_relaxation_date = date('d-m-Y', strtotime($last_relaxation_date));
			$jsonData[] = ['from_date'=>$from_date,'last_relaxation_date'=>$last_relaxation_date];
		}
	}else{
		$jsonData = ['valueCheck'=>'0'];
    }
	echo json_encode($jsonData);
}
----------------------( PHP Funcion ) Geting JSON Format End---------------------

* I've added maximum 15 tables in one web page. If you'll add more than 15 table then add more than 15 "case" in allFetchingDataFn(tbodyId, n) function. And change the forloop length in "divAdd()" function and "getDataWithSelectEntries(start, end, n='')" function also.

* filter(search) part
If will add the search field then add the same function name of ajax in the search button or 'keyup,onchange' event.

***************************************** Instruction End  */