function clrstsallread(val){
    var sval = val;
    var clearall = 'clearall';
    $.ajax({
      url:"https://dev-test-erp.co.in/basic/getnotificationajax.php",
      data:{sval:sval,clearall:clearall},
      type:'POST',
      success:function(data) {
        $('#totspn').load(document.URL + ' #totspn');
      }
    });
  }
$(document).on('click', '#read_records', function() { 
    var checkeditems = [];  
    var wcheckeditems = [];  
    $(".form-check-input:checked").each(function() {  
      checkeditems.push($(this).data('not-id'));
    });    
    $(".form-check-input-wf:checked").each(function() {  
      wcheckeditems.push($(this).data('not-id'));
    });   
    /* if(checkeditems.length <=0 || wcheckeditems.length <=0)  {  
    alert("Please select records.");  
    } 
    else { */          
    var selected_values = checkeditems.join(",");  
    $.ajax({ 
      type: "POST",  
      url: "https://dev-test-erp.co.in/basic/getnotificationajax.php",  
      cache:false,  
      data: 'readnot_id='+selected_values,  
      success: function(response) { 
        if(response == 1){
          location.reload(true);
        }                         
      }   
    });   
    var wfselected_values = wcheckeditems.join(",");   
    $.ajax({ 
      type: "POST",  
      url: "https://dev-test-erp.co.in/basic/getnotificationajax.php",  
      cache:false,  
      data: 'wfreadnot_id='+wfselected_values,  
      success: function(response) { 
        if(response == 1){
          location.reload(true);
        }                         
      }   
    }); 
  // }  
  });
  // Unread selected records
  $(document).on('click', '#unread_records', function() { 
    var checkeditems = [];  
    var wcheckeditems = [];  
    $(".form-check-input:checked").each(function() {  
      checkeditems.push($(this).data('not-id'));
    });    
    $(".form-check-input-wf:checked").each(function() {  
      wcheckeditems.push($(this).data('not-id'));
    });    
    /*if(checkeditems.length <=0 || wcheckeditems.length <=0)  { 
    alert("Please select records.");  
    }  
    else {  */        
    var selected_values = checkeditems.join(","); 
    $.ajax({ 
      type: "POST",  
      url: "https://dev-test-erp.co.in/basic/getnotificationajax.php",  
      cache:false,  
      data: 'unreadnot_id='+selected_values,  
      success: function(response) { 
        if(response == 1){
          location.reload(true);
        }                         
      }   
    });   
    var wfselected_values = wcheckeditems.join(",");   
    $.ajax({ 
      type: "POST",  
      url: "https://dev-test-erp.co.in/basic/getnotificationajax.php",  
      cache:false,  
      data: 'wfunreadnot_id='+wfselected_values,  
      success: function(response) { 
        if(response == 1){
          location.reload(true);
        }                         
      }   
    }); 
    //} 
  });
  function statuscng(val,type){
    var type = type;
    var readtypes = 'readtypes';
    $.ajax({
      url:"https://dev-test-erp.co.in/basic/getnotificationajax.php",
      data:{val:val,readtypes:readtypes},
      type:'POST',
      success:function(data) {
        if(data == 1){
          window.location=type;
        }
      }
    });
  }
  function msgstatuscng(val,type){
    var type = type;
    var msgreadtypes = 'msgreadtypes';
    $.ajax({
      url:"https://dev-test-erp.co.in/basic/getnotificationajax.php",
      data:{val:val,msgreadtypes:msgreadtypes},
      type:'POST',
      success:function(data) {
        if(data == 1){
          window.location=type;
        }
      }
    });
  }

  function GetNotificationVal(val) {
    var tabId = document.getElementsByClassName('active')[0].getAttribute('id');
    var nval = val;
    $.ajax({
      url:"https://dev-test-erp.co.in/basic/getallheadnotificationajax.php",
      data:{nval:nval,tabId:tabId},
      type:'POST',
      success:function(data) {
        if (tabId=="all_not") {
          $("#all-notify").html(data);
        }else if (tabId=="msg") {
          $("#msg-notify").html(data);
        }else if (tabId=="alerts") {
          $("#alert-notify").html(data);
        }
      }
    });
  }
  function gettabval(val){
    var nval="All";
    var tabId = val;
    $.ajax({
      url:"https://dev-test-erp.co.in/basic/getallheadnotificationajax.php",
      data:{nval:nval,tabId:tabId},
      type:'POST',
      success:function(data) {
        if (tabId=="all_not") {
          $("#all-notify").html(data);
        }else if (tabId=="msg") {
          $("#msg-notify").html(data);
        }else if (tabId=="alerts") {
          $("#alert-notify").html(data);
        }
	$.ajax(
        {
          url:"https://dev-test-erp.co.in/basic/getnotiffunc.php",
          data:{nval:nval,tabId:tabId},
          type:'POST',
          success:function(hulk) 
          {
            var sd = $.trim(hulk);
            var str = sd;
            var dprtinfo = str.split("*");
            $('#allreccnt').html(dprtinfo[0]);
            $('#allreadcnt').html(dprtinfo[1]);
            $('#allunreadcnt').html(dprtinfo[2]);
          }
        });
      }
    });
  }