function addPageVls(){
    localStorage.setItem('pageVls','mng');
}
function divAdd(){ 
	for (var i = 1; i <= 15; i++) {
		var div = $('#tab_default'+i).is(":visible");		
		if ($('#tab_default'+i).length > 0) {
		    var tbodyId = document.getElementById('tab_default'+i).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;			
			const newNode = document.createElement("div");
			newNode.setAttribute('id','skTop'+i);
			const list = document.getElementById("tab_default"+i);
			list.insertBefore(newNode, list.children[0]);
			setElementsInTop(i);			
		    let skDataTable = document.getElementById('tab_default'+i);
		    let div = document.createElement('div');
		    div.setAttribute('id','skBottom'+i);
		    insertAfter(div, skDataTable.lastElementChild, i);
		}
	}
}
function setElementsInTop(i){ 	
	
	var topElements = '<input type="hidden" id="checkRowsList'+i+'"><input type="hidden" id="getRowsList'+i+'"><input type="hidden" id="numOfClm_'+i+'" value="1"><input type="hidden" id="getRowsListSearch'+i+'" value="0|10|0|10">';
	document.getElementById('skTop'+i).innerHTML=topElements;
};
function insertAfter(newNode, existingNode, i) { 
    existingNode.parentNode.insertBefore(newNode, existingNode.nextSibling);
    setElementsInBottom(i);
}
function setElementsInBottom(i){ 
	var topElements = '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="showEntries_'+i+'"></div><div class="col-lg-8 col-md-6 col-sm-6 col-xs-12"><div class="pagination1 pull-right"><span id="oneStepBack_'+i+'"></span> <span id="numClmnVls_'+i+'"></span> <span id="oneStepForward_'+i+'"></span></div></div>';
	document.getElementById('skBottom'+i).innerHTML=topElements;
};
function getDataWithSelectEntries(start, end, n=''){
	if (n=='') {
		for (var i = 1; i <= 15; i++) {
			var div = $('#tab_default'+i).is(":visible");				
			if ($('#tab_default'+i).length > 0) {
				$('#checkRowsList'+i).val(start+'|'+end);
				$('#getRowsList'+i).val(start+'|'+end+'|'+start+'|'+end);
			    var tbodyId = document.getElementById('tab_default'+i).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
			    localStorage.setItem('funNum',i);
				allFetchingDataFn(tbodyId, i);
			}
		}
	}else{
		var div = $('#tab_default'+n).is(":visible");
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
						/*tag += ' <input type="number" style="width:5em; height: 2.6em; " id="checkClmnValue_'+n+'" onkeypress="checkClmnKeyPress(event, this.value, '+getV+', '+n+')">';*/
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
				var aa = start;
				for (var a = 1; a <= divRes; a++) {
					if (vls==aa) {
						tag += '<a href="javascript:void(0);" id="pgNum_'+aa+'_'+n+'" class="active" onclick="viewData('+aa+', '+n+')">'+aa+'</a>';
					}else{
						tag += '<a href="javascript:void(0);" id="pgNum_'+aa+'_'+n+'" onmouseover="activeVls('+aa+', '+n+')" onmouseout="inActiveVls('+aa+', '+n+')" onclick="viewData('+aa+', '+n+')">'+aa+'</a>';
					}
					aa = parseInt(aa)+1;
				}
				if (getV_a>1) {
					/*tag += ' <input type="number" style="width:5em; height: 2.6em;" id="checkClmnValue_'+n+'" onkeypress="checkClmnKeyPress(event, this.value, '+getV+', '+n+')">';*/
				}
			}
		}
	}
	$('#numClmnVls_'+n).html(tag);
}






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
	var tbodyId = document.getElementById('tab_default'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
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
	var tbodyId = document.getElementById('tab_default'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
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
	var tbodyId = document.getElementById('tab_default'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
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
	var tbodyId = document.getElementById('tab_default'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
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
	var tbodyId = document.getElementById('tab_default'+n).getElementsByTagName('table')[0].getElementsByTagName('tbody')[0].id;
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
	
	var funNum = localStorage.getItem('funNum');
	var pageVls = localStorage.getItem('pageVls');
  	localStorage.setItem(pageVls+'_tbodyId_'+n,tbodyId);
	localStorage.setItem(pageVls+'_nums_'+n,n);
	switch(parseInt(funNum)) {
	  case 1:	    
	    allFinalFn(funNum);
	    break;
	   case 2:	    
	    allFinalFn(funNum);
	    break;
	   case 3:	    
	    allFinalFn(funNum);
	    break;
	   case 4:	    
	    allFinalFn(funNum);
	    break;
	    case 5:	    
	    allFinalFn(funNum);
	    break;
	    case 6:	    
	    allFinalFn(funNum);
	    break;
		case 7:	    
	    allFinalFn(funNum);
	    break;


	  default:
	    // code block
	}
}

