<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       <!-- <title>Access Denied : Suryam Group</title>-->
        <!-- Bootstrap Core CSS -->
        <link href="https://dev-test-erp.co.in/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="https://dev-test-erp.co.in/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="https://dev-test-erp.co.in/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="https://dev-test-erp.co.in/basic/css/startmin.css" rel="stylesheet">
        <!-- Social Buttons CSS -->
        <link href="https://dev-test-erp.co.in/basic/css/bootstrap-social.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="https://dev-test-erp.co.in/basic/css/morris.css" rel="stylesheet">
        <link href="https://dev-test-erp.co.in/basic/css/responsive.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
        <link href="https://dev-test-erp.co.in/basic/css/custom-menu.css" rel="stylesheet" />

        <script src="https://dev-test-erp.co.in/basic/js/jquery.min.js"></script>
        <!-- Dashboard menu -->

        <!-- swal -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
        <!-- swal end -->
        <!-- <link href="https://dev-test-erp.co.in/basic/css/dashboard_menu.css" rel="stylesheet"> -->

        <!-- image rotate and zoom in zoom out -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">

        <!-- ----------------------Date-Time Picker CSS Deenabandhu-------------------->
        <!-- <link href="/basic/css/animate.css" rel="stylesheet"> -->
        <link rel="stylesheet" href="https://dev-test-erp.co.in/basic/css/bootstrap-datetimepicker.min.css">
        <link href="https://dev-test-erp.co.in/basic/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- -----------------End DataTables CSS Deenabandhu----------------------->
        <!-- DataTables Responsive CSS -->
        <link href="https://dev-test-erp.co.in/basic/css/dataTables/custom-pagination.css" rel="stylesheet">
        <link href="https://dev-test-erp.co.in/basic/css/dataTables/dataTables.responsive.css" rel="stylesheet">

        <!-----Datepicker-------->
       <!--  <link href="/basic/css/datepicker.css" rel="stylesheet">
        <script src="/basic/js/datepicker.js"></script> --> 

       
        <!-----End Datepicker-------->
       

         <!-- jQuery -->
        
        <!-- Bootstrap Core JavaScript -->
        <script src="https://dev-test-erp.co.in/basic/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="images/favicon.png" />
        
         <!-- select2 -->
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- select2 -->

        <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
        <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>

        <!--Clock-->
        <script src="https://dev-test-erp.co.in/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
    </head>
     <body onload="pageLoadFunction()" style="margin:0;">
          
        <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            

           <link href="https://dev-test-erp.co.in/basic/css/custom-menu.css" rel="stylesheet" />
<link href="https://dev-test-erp.co.in/basic/css/responsive.css" rel="stylesheet" />
<!--<link href="https://dev-test-erp.co.in/basic/css/fontawesome-iconpicker.css" rel="stylesheet" type="text/css">-->
<link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet"><!-- Use to Block BackSpace -->

<script src="https://dev-test-erp.co.in/basic/js/notification.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).on("keydown", function (e) {
    if (e.which === 8 && !$(e.target).is("input, textarea")) {
        e.preventDefault();
    }
});
</script>

                       
<!--<style>
    #name:hover{
        background-color: transparent !important;
    }
</style>-->

<script>
    $(document).ready(function(){
    var nval = "All";
    var tabId = document.getElementsByClassName('active')[0].getAttribute('id');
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
  //$.ajax({url: "https://dev-test-erp.co.in/basic/header_modal.php", success: function(result){
    //$("#modalx").html(result);
  //}});
    
});
</script> 

<script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>
      
        
       
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>   
        

        <!-- DATETIMEPICKER CDNs -->

       

        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
<!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
     <!-- <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">-->

<!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->

<!-- Header Portion -->
 <!---- Fetching attendance data-->


<!-------------- Left Nav Bar ----------->

                <div class="navbar-header">
                    <a class="navbar-brand" href="https://dev-test-erp.co.in/basic/index.php"><span><i class="fa-duotone fa-house-chimney" style="--fa-primary-color: #1253c4; --fa-secondary-color: #1253c4;"></i></span></a>
                    <!-- <a class="navbar-brand" href="/basic/index.php" style="color: #fff;">TESTING PANEL ERP [Suryam]</a> -->
                    
                    


                </div>
<!-------------- Left Nav Bar ----------->
<!-------------- Toggle Button ----------->
<button type="button" class="navbar-toggle butnabbar" data-toggle="collapse" data-target=".navbar-collapse">
<span class="sr-only">Toggle navigation</span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
</button>
<!-------------- Toggle Button ------------>


                <div class="bx-menu">
   <i class="fa fa-bars"></i>
</div>
<ul class="nav navbar-nav navbar-left navbar-top-links">
     <li>
        <button type="button" class="btn btn-success btn-xs" style="margin:12px 3px 0px 0px;width:50px;color:white;padding: 3px;" onclick="myPopup ('https://dev-test-erp.co.in/basic/header_modal.php?id=in', 'web', 1050, 550)" style="background-color:#ab0b0b;margin-top:14px;width:50px;color:white;" data-toggle="modal" data-target="#attendance_modal" title="You are not yet punched in." disabled   >IN</button>
     </li>
     <li>
        <button type="button" class="btn btn-danger btn-xs" style="margin: 12px 0px 0px 3px;width:50px;color:white; padding: 3px;" onclick="myPopup ('https://dev-test-erp.co.in/basic/header_modal.php?id=out', 'web', 1050, 550)" style="background-color:#ab0b0b;width:50px;color:white;" data-toggle="modal" data-target="#attendance_modal" title="if($ftchtime_rs->in_app_status == 0){echo 'You are not yet punched out.'; }else{ echo 'You are already punched out.'; }?>" disabled>OUT</button>
     </li>
 </ul>

<!-------------- Toggle Button ------------>
                

<!-------------- Nav Bar right content----->
                
                 <ul class="nav navbar-right navbar-top-links mobile_menu">

   <li class="dropdown">
      <span>Date: 11/08/2023 (Friday)</span>
      <span id="time">Time</span><!-- span for running time -->
   </li>
       <li class="bell_icon">
      <a class="view-notification" onclick="clrstsallread(427)" href="javascript:void(0)">
        <i class="fa fa-bell"></i>
        <span class="notify">
        <span class="heartbit"></span><span class="point"></span>
        </span>
                         <span class="badge" id="totspn">5</span>
              </a>
    </li>
    <ul class="notification animated flipInY">
         <div class="notification-container bg-primary">
               <div class="row">
                  <div class="col-md-6">
                     <div class="notification_h">
                        <h6>Notifications</h6>
                     </div> 
                  </div>
                  <!-- <div class="col-md-6">
                     <div class="notification_all">
                        <span class="badge small text-white">4 New</span>
                     </div>
                  </div> -->
               </div>
               <div class="row center-block">
                 <ul class="notification-tab">
                    <li class="active" id="all_not" value="all_not" onclick="gettabval('all_not')"><a href="#all-notify" aria-controls="all-notify" role="tab" data-toggle="tab">All (136 )</a></li>
                    <li id="msg" onclick="gettabval('msg')"><a href="#msg-notify" aria-controls="msg-notify" role="tab" data-toggle="tab">Message (136)</a></li>
                    <li id="alerts" onclick="gettabval('alerts')"><a href="#alert-notify" aria-controls="alert-notify" role="tab" data-toggle="tab">Alerts (0)</a></li>
                    <li>
                     <li>
                        <a href="javascript:void(0)" class="read-more-notify">
                           <i class="fa fa-ellipsis-v"></i>
                        </a>
                        <div class="read-more-nav">
                           <ul>
                              <li class="ml-1"><a href="#" id="read_records">Mark as Read</a></li>
                              <li class="ml-1"><a href="#" id="unread_records">Mark as Unread</a></li>
                           </ul>
                        </div>
                     </li>
                 </ul>
               </div>
            </div>
             <div class="panel-body">
                <div class="tab-content">                
                  <div class="fixed-position">
                    <button type="button" class="btn btn-primary" onclick="GetNotificationVal('All')">All <span class="badge" id="allreccnt"></span></button>
                    <button type="button" class="btn btn-primary" onclick="GetNotificationVal('Read')">Read <span class="badge" id="allreadcnt"></span></button>
                    <button type="button" class="btn btn-primary" onclick="GetNotificationVal('Unread')">Unread <span class="badge" id="allunreadcnt"></span></button>
                  </div>
                  <div role="tabpanel" class="notification-alert-menu tab-pane fade in active" id="all-notify">
                   
                  </div>
                  <div role="tabpanel" class="notification-alert-menu tab-pane fade in" id="msg-notify">
                    
                  </div>
                  <div role="tabpanel" class="notification-alert-menu tab-pane fade in" id="alert-notify">
                   
                  </div>
                </div>
              </div>
             <div class="dropdown-footer">
              <a href="https://dev-test-erp.co.in/basic/all-notification.php">View All Notification <i class="fa fa-angle-right"></i></a> 
           </div>
      </ul>

   <li class="dropdown">
      <a class="dropdown-toggle" data-toggle="dropdown" href="#" id="name">
      
      <!--<i class="fa fa-inbox"></i>-->
      <i class="fa fa-user fa-fw"></i> Welcome Sradha Suman Behera  (<i class="fa fa-building-o fa-fw"></i>IT -<i class="fa fa-map-marker fa-fw"></i>Bhubaneswar)      <b class="caret"></b>
      </a>

      <ul class="user-info user-dd animated flipInY">
         <div class="align-items-center bg-primary d-flex mb-2 no-block p-3 text-white">
            <div class="">
               <img src="https://dev-test-erp.co.in/basic/images/1.jpg" alt="user" class="rounded-circle" width="60">
            </div>
            <div class="ms-2">
               <h4 class="p-3">Sradha Suman Behera</h4>
            </div>
         </div>
         <li><a class="p-3" href="https://dev-test-erp.co.in/basic/task/panel/profile.php"><i class="fa fa-user fa-fw feather-sm"></i> Profile</a></li>
         <li><a class="p-3" href="https://dev-test-erp.co.in/basic/task/panel/mngpass.php"><i class="fa fa-key fa-fw"></i> Change Password</a></li>
        
         
                                  
         <li class="divider"></li>
         <li>
            <a class="p-3" href="https://dev-test-erp.co.in/basic/logout.php"><i class="fa fa-sign-out fa-fw"></i>Logout</a>
         </li>
         <li>
            <div class="radio2 mx-auto ">
             <div class="wrap">
                 <input type="radio" id="on" name="radio" value="sidebar-mode">
                 <label for="on">Sidebar</label>

                 <input type="radio" id="off" name="radio" value="dashboard-mode">
                 <label for="off">Dashboard</label>

                 <div class="bar"></div>
             </div>
         </div>
         </li>
         <li class="rounded-pill p-3">
            <a href="#" class="btn btn-primary btn-lg btn-block">View Profile</a> 
         </li>
      </ul>
      
   </li>

</ul>

<!-------------- Nav Bar right content----->
                 <!-- /.navbar-top-links -->

<script>
         function myPopup(myURL, title, myWidth, myHeight) {
            
            var left = (screen.width - myWidth) / 2;
            var top = (screen.height - myHeight) / 4;
            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);
         }
      </script>
      
      <!-- Modal -->
<div class="modal fade" id="cngpswmodal" tabindex="-1" role="dialog" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content">
   <div class="modal-header">
    <h5 class="modal-title"><p style="color: darkred;font-size:25px;">Change Password</h5>
    
  </div>
  <div class="modal-body">

<script>
// Form Validation
$(document).ready(function(){
    
$("#uppwd").click(function(){
var opwd = $("#opwd").val();
var pwd = $("#pwd").val();
var cpwd = $("#cpwd").val();

// Checking for Blank Fields.

if( opwd ==''){
$('input[name="opwd"]').css("border","2px solid #ec1313");
alert("Enter Current Password");
$('input[name="opwd"]').focus();
return false;
}
else if( pwd ==''){
$('input[name="opwd"]').css("border","1px solid #D3D3D3");
$('input[name="pwd"]').css("border","2px solid #ec1313");
alert("Enter Password");
$('input[name="pwd"]').focus();
return false;
}
else if( pwd ==opwd){
$('input[name="opwd"]').css("border","1px solid #D3D3D3");
$('input[name="pwd"]').css("border","2px solid #ec1313");
$('input[name="cpwd"]').css("border","2px solid #ec1313");
alert("Enter New Password");
$('input[name="pwd"]').focus();
return false;
}

else if( pwd != cpwd){
$('input[name="opwd"]').css("border","1px solid #D3D3D3");
$('input[name="pwd"]').css("border","1px solid #D3D3D3");
$('input[name="cpwd"]').css("border","2px solid #ec1313");
alert("New Password and Confirm Password not Matched!");
$('input[name="cpwd"]').focus();
return false;
}

else{
    return true;
}

});
    $('#page-wrapper').removeClass('dark-mode');
    
    $(".radio2 input[name='radio']").click(function(){
    
        
            $(this).parent().parent().removeClass('on');
            
        
        if ($('input:radio[name=radio]:checked').val() == "sidebar-mode"){
            $(this).parent().parent().addClass('on');
            
        }
        let mnuClass = $('.radio2 input:radio[name=radio]:checked').val();
            
            $.ajax({
                    url:"/basic/setmnustyle.php",
                    data:{mnu_class:mnuClass},
                    type:'POST'
                    
                          });

            if(mnuClass=="dashboard-mode"){
                $('.navbar-default.sidebar').addClass('hide');
                $('.menu-close-wrapper').addClass('dark-mode');
                $('#page-wrapper').css('margin-left','0px');
                
               $(".bx-menu").wrap('<a href="/basic/dashboard.php">');
            }
                else{
                    $('.navbar-default.sidebar').removeClass('hide');
                    $('.menu-close-wrapper').removeClass('dark-mode');
                    $('#page-wrapper').removeAttr('style');
                    $(".bx-menu").unwrap();
                                        
                }
    });
});

</script>
                                        
                            <form name="cngpwd" method="post"> 
                                <div class="form-group"> 
                                <label for="inputDevice">Current Password</label> 
                                <input type="password" name="opwd" id="opwd" class="form-control"> 
                                </div> 
                                
                                <div class="form-group"> 
                                <label for="inputDevice">New Password</label> 
                                <input type="password" name="pwd" id="pwd" class="form-control"> 
                                </div> 
                                
                                <div class="form-group"> 
                                <label for="inputDevice">Confirm Password</label> 
                                <input type="password" name="cpwd" id="cpwd" class="form-control"> 
                                </div> 
                                
                                <input type="submit" name="uppwd" id="uppwd" value="UPDATE" class="btn btn-success">
                            </form>                   
 

        </div>

        
</div>
</div>
</div>


<!--<script type="text/javascript">
</script>-->




           



<script type="text/javascript">
    // To active third level menu on active mode upon visit By:Jitendra //
    $(document).ready(function() { 
        var url = window.location;
        $('ul.nav a').filter(function () {
            return this.href == url;
        }).addClass('active').parents('#side-menu ul').addClass('in');
    });
</script>

<!-- Custom style change in Menu By:Jitendra -->
<!-- Menu Portion --> 
<!-- Menu Portion --> 

<div class="navbar-default sidebar menu-close " role="navigation" style="position: fixed; overflow-y: auto; top: 0; bottom: 0;">
    <div class="sidebar-nav navbar-collapse">
        <ul class="nav nav-first-level" id="side-menu">
            <li><a href="#" > <i class="fa fas fa-tachometer-alt fa-fw"></i> Pending Approvals<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/newapproval/new_pendingapproval.php"> <i class="fa fas fa-align-center fa-fw"></i> New pending Approval</a></li><li><a href="https://dev-test-erp.co.in/basic/approvals/pendingapprovals.php"> <i class="fa fa-duotone fa-clock-desk fa-fw"></i> Pending Approvals</a></li><li></li></ul></li><li><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-tasks fa-fw"></i> Task<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/task/index.php"> <i class="fa fa-duotone fa-gauge-low fa-fw"></i> Dashboard</a></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/taskassign.php"> <i class="fa fa-duotone fa-plus-square fa-fw"></i> Assign Task</a></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/selftask.php"> <i class="fa fa-duotone fa-user fa-fw"></i> Self Assign Task</a></li><li><a href="#" > <i class="fa fa-regular fa-table fa-fw"></i> My Task<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/task/panel/mytask.php"> <i class="fa fa-duotone fa-list-check fa-fw"></i> Task To Me</a></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/giventask.php"> <i class="fa fa-duotone fa-list-check fa-fw"></i> Task By Me</a></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/compttask.php"> <i class="fa fa-duotone fa-clipboard-list-check fa-fw"></i> Completed Task</a></li></ul></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/alltask.php"> <i class="fa fa-duotone fa-chart-pie-simple fa-fw"></i> All Task</a></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/dailywu.php"> <i class="fa fa-duotone fa-pie-chart fa-fw"></i> Daily Work Update</a></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/innovation.php"> <i class="fa fa-duotone fa-duotone fa-message-lines fa-fw fa-fw"></i> Share Innovation</a></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/suggestion.php"> <i class="fa fa-duotone fa-message-lines fa-fw"></i> Suggestion Invited</a></li><li><a href="https://dev-test-erp.co.in/basic/task/panel/pguide.php"> <i class="fa fa-duotone fa-microchip fa-fw"></i> Process Guide</a></li></ul></li><li><a href="#" > <i class="fa fas fa-dollar-sign fa-fw"></i> Expense<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/expense/index.php"> <i class="fa fa-duotone fa-gauge-low fa-fw"></i> Dashboard</a></li><li><a href="#" > <i class="fa fa-sharp fa-regular fa-hand-holding-dollar fa-fw"></i> Payment Request<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/expense/panel/payreqbyme.php"> <i class="fa fa-duotone fa-hand-holding-dollar fa-fw"></i> Request By Me</a></li><li><a href="https://dev-test-erp.co.in/basic/expense/panel/payreqforme.php"> <i class="fa fa-duotone fa-hand-holding-dollar fa-fw"></i> Request For Me</a></li><li></li></ul></li><li><a href="#" > <i class="fa fa-money-check-dollar fa-solid fa-fw"></i> Journal Entry Expense<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/expense/panel/journallistforme.php"> <i class="fa fa-duotone fa-file-invoice-dollar fa-fw"></i> Journal Expense For Me</a></li><li><a href="https://dev-test-erp.co.in/basic/expense/panel/journallistbyme.php"> <i class="fa fa-duotone fa-file-invoice-dollar fa-fw"></i> Journal Expense By Me</a></li><li><a href="https://dev-test-erp.co.in/basic/expense/panel/journalrequest.php"> <i class="fa fa-duotone fa-money-bill-wave fa-fw"></i> Expense Approval</a></li><li></li></ul></li><li><a href="#" > <i class="fa fa-sharp fa-solid fa-money-check-dollar fa-fw fa-fw"></i> Expense Bill Entry<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" > <i class="fa fa-sharp fa-solid fa-money-check-dollar fa-fw fa-fw"></i> Expense Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fas fa-user fa-fw"></i> HR<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/index.php"> <i class="fa fa-duotone fa-gauge-low fa-fw"></i> Dashboard</a></li><li><a href="#" > <i class="fa fa-duotone fa-user-group fa-fw"></i> Manpower Recruitment<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/managemanpower_approvallist_new.php"> <i class="fa fab fa-wpforms fa-fw"></i> Recruitment Approval New</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngmpwr.php"> <i class="fa fa-duotone fa-user-group fa-fw"></i> Recruitment Request</a></li><li></li><li></li><li></li></ul></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngjob.php"> <i class="fa fa-duotone fa-briefcase fa-fw"></i> Job Description</a></li><li></li><li><a href="https://dev-test-erp.co.in/basic/hr/caltracking_list.php"> <i class="fa fa-duotone fa-phone-volume fa-fw"></i> Candidate Contacted</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngcv.php"> <i class="fa fa-duotone fa-memo-pad fa-fw"></i> CV Shortlisting Format</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngintrvw.php"> <i class="fa fa-duotone fa-calendar-lines-pen fa-fw"></i> Interview Process</a></li><li><a href="#" > <i class="fa fas fa-users fa-fw"></i> Onboarding Process<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/onboarding_process_selected.php"> <i class="fa fa-duotone fa-list fa-fw"></i> Selected List</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/onboarding_process_allrequest.php"> <i class="fa fa-duotone fa-file-lines fa-fw"></i> All Request</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/onboarding_process_final_selection.php"> <i class="fa fa-duotone fa-memo-pad fa-fw"></i> Final Selection List</a></li><li></li></ul></li><li><a href="https://dev-test-erp.co.in/basic/hr/offer_letter_listing.php"> <i class="fa fa-duotone fa-memo-pad fa-fw"></i> Offer Letter </a></li><li><a href="https://dev-test-erp.co.in/basic/hr/document_verification.php"> <i class="fa fa-duotone fa-file-check fa-fw"></i> Document Verification</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngempsrvc.php"> <i class="fa fa-duotone fa-book fa-fw"></i> Employee Service Register</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngoutstation.php"> <i class="fa fa-duotone fa-money-simple-from-bracket fa-fw"></i> OD Apply</a></li><li><a href="#" > <i class="fa fas fa-edit fa-fw"></i> Dept & Salary Allocation<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/assign_leave_allrequest.php"> <i class="fa fa-duotone fa-memo-circle-check fa-fw"></i> Assign Leave</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/promotion_allrequest.php"> <i class="fa fa-duotone fa-money-bill-trend-up fa-fw"></i> Promotion</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/increment_allrequest.php"> <i class="fa fa-duotone fa-money-bills fa-fw"></i> Increment</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/transfer_allrequest.php"> <i class="fa fa-duotone fa-money-bill-transfer fa-fw"></i> Transfer</a></li></ul></li><li><a href="#" > <i class="fa fas fa-money-bill-wave fa-fw"></i> Loan Advance<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/mngadvloanapply.php"> <i class="fa fa-duotone fa-money-bill fa-fw"></i> Loan Apply</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/loan_adv_statement.php"> <i class="fa fa-duotone fa-money-simple-from-bracket fa-fw"></i> Loan Advance Statement</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/loanadv_emi_req.php"> <i class="fa fa-duotone fa-hand-holding-dollar fa-fw"></i> Loan Advance EMI Request</a></li></ul></li><li><a href="#" > <i class="fa fa-sharp fa-solid fa-money-bill-1-wave fa-fw"></i> Salary Advance<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/mngearlysalary.php"> <i class="fa fa-duotone fa-hand-holding-dollar fa-fw"></i> Early Salary </a></li><li><a href="https://dev-test-erp.co.in/basic/hr/earlysalary_statement.php"> <i class="fa fa-duotone fa-file-invoice-dollar fa-fw"></i> Early Salary Statement </a></li><li><a href="https://dev-test-erp.co.in/basic/hr/earlysalary_emi_req.php"> <i class="fa fa-duotone fa-money-bill-wave fa-fw"></i> Early Salary EMI Request </a></li></ul></li><li><a href="#" > <i class="fa fa-solid fa-coins fa-fw"></i> Asset Finance<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/mngassetfinancerequest.php"> <i class="fa far fa-money-bill-alt fa-fw"></i> Asset Finance Request</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/assetfinance_statment.php"> <i class="fa fas fa-money-bill-wave fa-fw"></i> Asset Finance Statement</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/assetfinance_emi_req.php"> <i class="fa far fa-money-bill-alt fa-fw"></i> Asset Finance EMI Request</a></li></ul></li><li><a href="https://dev-test-erp.co.in/basic/hr/mng_deduction_statement.php"> <i class="fa fa-duotone fa-money-bill-wave fa-fw fa-fw"></i> Other Deduction</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mng_resignation.php"> <i class="fa fa-duotone fa-money-bill-wave fa-fw"></i> Resignation Entry</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mng_fnfsettlement_statement.php"> <i class="fa fa-duotone fa-money-bill-wave fa-fw"></i> Full & Final Settlement</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/department_hl.php"> <i class="fa fa-duotone fa-memo-pad fa-fw"></i> Department</a></li><li><a href="#" > <i class="fa fa-sharp fa-solid fa-calendar-days fa-fw"></i> Leave Apply & Cancel<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/leave_apply_list.php"> <i class="fa fa-duotone fa-calendar-pen fa-fw"></i> Leave Apply</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/leave_cancel_list.php"> <i class="fa fa-duotone fa-calendar-xmark fa-fw"></i> Leave Cancel</a></li></ul></li><li><a href="#" > <i class="fa fas fa-file-alt fa-fw"></i> Leave Sheet Report<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/leave_rpt.php"> <i class="fa fa-duotone fa-memo-pad fa-fw"></i> Leave Sheet(ofc/site)</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/my_leave_rpt.php"> <i class="fa fa-duotone fa-memo-pad fa-fw"></i> My Leave Sheet Report</a></li></ul></li><li><a href="#" > <i class="fa fas fa-calendar-alt fa-fw"></i> Attendance<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/hr_manualinout_rpt.php"> <i class="fa fa-duotone fa-hand-fist fa-fw"></i> Manual Punch IN\OUT Report</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngattendanceprocessing.php"> <i class="fa fa-duotone fa-calendar-circle-user fa-fw"></i> Attendance Processing  </a></li><li><a href="https://dev-test-erp.co.in/basic/hr/hr_employee_attendance_report.php"> <i class="fa fa-duotone fa-clipboard-user fa-fw"></i> Employee Attendance Report</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/hr_daily_attendancereport.php"> <i class="fa fa-duotone fa-clipboard-user fa-fw"></i> Daily Attendance Report</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/hr_my_attreport.php"> <i class="fa fa-duotone fa-clipboard-user fa-fw"></i> My Attendance Report</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/hr_attendance_aprvl.php"> <i class="fa fa-duotone fa-clipboard-user fa-fw"></i> Attendance Approval</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/hr_topmanual_punchers.php"> <i class="fa fas fa-certificate fa-fw"></i> Top 10 Manual Punchers</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/monthlyempattreport.php"> <i class="fa fas fa-flag-checkered fa-fw"></i> Monthly Employee Attendance Report</a></li></ul></li><li><a href="#" > <i class="fa far fa-money-bill-alt fa-fw"></i> Employee Salary<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/mngempsalaryreport.php"> <i class="fa fa-duotone fa-money-bill-wave fa-fw"></i> Employee Salary Processing</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngempsalarymonthlyreport.php"> <i class="fa fa-duotone fa-money-simple-from-bracket fa-fw"></i> Manage Employee Salary Month Wise</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/mngempsalarybreakupreport.php">  Manage Employee Salary Breakup</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/hr_my_salreport.php"> <i class="fa fa-duotone fa-money-simple-from-bracket fa-fw"></i> My Salary Report</a></li></ul></li><li><a href="https://dev-test-erp.co.in/basic/hr/hr_contact_info.php"> <i class="fa fa-duotone fa-calendar-lines fa-fw"></i> Contact Info</a></li><li></li><li><a href="#" > <i class="fa fas fa-air-freshener fa-fw"></i> Arrear<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hr/arrear/mngarrear.php"> <i class="fa fas fa-allergies fa-fw"></i> Arrear Apply</a></li><li><a href="https://dev-test-erp.co.in/basic/hr/arrear/mngarrearpayment.php"> <i class="fa fab fa-paypal fa-fw"></i> Payment For Arrear</a></li></ul></li><li></li><li><a href="https://dev-test-erp.co.in/basic/hr/WFH/hr_wfh_list.php"> <i class="fa fab fa-500px fa-fw"></i> Manage WFH Application</a></li></ul></li><li><a href="#" > <i class="fa fa-bullhorn fa-fw"></i> Tender<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" > <i class="fa fa-sharp fa-solid fa-magnifying-glass fa-fw"></i> Searching<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-gavel fa-fw"></i> Tech Bidding<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li></ul></li><li></li><li><a href="#" > <i class="fa fa-sharp fa-solid fa-money-bill fa-fw"></i> Costing<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-sharp fa-solid fa-file-check fa-fw"></i> Testing<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa fa-solid fa-user-tie fa-fw"></i> JV Client<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li></li><li><a href="#" > <i class="fa far fa-flag fa-fw"></i> Register Report<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" > <i class="fa far fa-flag fa-fw"></i> Tender Reports<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-shopping-cart fa-fw"></i> Purchase<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa far fa-flag fa-fw"></i> Purchase Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-map-marker fa-fw"></i> Suryam Finder<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/tracker/index.php"> <i class="fa fa-duotone fa-gauge-low fa-fw fa-fw"></i> Dashboard</a></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-edit fa-fw"></i> Project<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa fas fa-chart-line fa-fw"></i>  All Work Progress Reports<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa far fa-address-book fa-fw"></i> Project Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li><a href="#" > <i class="fa far fa-chart-bar fa-fw"></i> MANAGE DPR<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-bullhorn fa-fw"></i> NBI<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" > <i class="fa fa-sharp fa-solid fa-magnifying-glass fa-fw"></i> Searching<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-gavel fa-fw"></i> Tech Bidding<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li></li><li><a href="#" > <i class="fa fa-money fa-fw"></i> Costing<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-check fa-fw"></i> Testing<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa fa-file fa-fw"></i> JV Client<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-envelope fa-fw"></i> Letter Mangement<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa fas fa-envelope fa-fw"></i> My Letter<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_by_me.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned By Me All</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_by_me_pending.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned By Me Not Completed</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_by_me_completed.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned By Me Completed</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_to_me.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned To Me All</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_to_me_pending.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned To Me Not Completed</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_to_me_completed.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned To Me Completed</a></li></ul></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/ltr_recv_rpt.php"> <i class="fa fas fa-envelope fa-fw"></i> Letter Received Report</a></li><li><a href="#" > <i class="fa fas fa-book-reader fa-fw"></i> Library<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/letter/panel/lib_assignments.php"> <i class="fa fas fa-assistive-listening-systems fa-fw"></i> Library Assignments</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/mng_lib.php"> <i class="fa fas fa-book fa-fw"></i> Manage Library</a></li></ul></li><li><a href="#" > <i class="fa fas fa-envelope-square fa-fw"></i> My Department Letter<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_to_my_dept.php"> <i class="fa fas fa-envelope-open fa-fw"></i> Assigned To My Dept. All</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_by_my_dept_pending.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned By My Dept. Not Completed</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_by_my_dept_completed.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned By My Dept. Completed</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_by_my_dept.php"> <i class="fa far fa-envelope-open fa-fw"></i> Assigned By My Dept. All</a></li><li><a href="https://dev-test-erp.co.in/basic/letter/panel/assigned_to_my_dept_pending.php"> <i class="fa fas fa-tasks fa-fw"></i> Assigned To My Dept.Not Completed</a></li><li></li></ul></li><li></li><li><ul class="nav"><li></li><li></li></ul></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-book fa-fw"></i> Document Mangement<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa far fa-money-bill-alt fa-fw"></i> Finance<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" > <i class="fa fas fa-layer-group fa-fw"></i> Grouping<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-credit-card fa-fw"></i> Payment<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li><a href="#" > <i class="fa fas fa-align-justify fa-fw"></i> Payment Approvals<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-align-justify fa-fw"></i>  Voucher Entry For Invoice Processing<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fab fa-adn fa-fw"></i> Invoice Processing<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-angle-double-right fa-fw"></i> LC Processing<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li><a href="#" > <i class="fa fab fa-angellist fa-fw"></i> LC Statement<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-university fa-fw"></i>  Cheque Processing <span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa fas fa-university fa-fw"></i> Cheque Book<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fas fa-lock fa-fw"></i> All Security Type<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" > <i class="fa fas fa-toolbox fa-fw"></i> FD<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-drafting-compass fa-fw"></i> DD<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" >  BG<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-band-aid fa-fw"></i> EMD<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-asterisk fa-fw"></i> CPBG<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-arrows-alt fa-fw"></i> SPBG<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-align-justify fa-fw"></i> APS<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-angle-double-right fa-fw"></i> Security Report<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li></ul></li><li><a href="#" > <i class="fa far fa-credit-card fa-fw"></i> Credit Notes<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa far fa-credit-card fa-fw"></i> Debit Notes<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa far fa-address-book fa-fw"></i> Loan Details<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" > <i class="fa far fa-address-book fa-fw"></i> Term Loan<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa far fa-address-book fa-fw"></i> Working Capital<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li></li></ul></li><li></li><li></li><li></li><li><a href="#" > <i class="fa fas fa-bug fa-fw"></i> Register Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-address-book fa-fw"></i> Fianance Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><ul class="nav"><li></li><li></li></ul></li></ul></li><li><a href="#" > <i class="fa far fa-money-bill-alt fa-fw"></i> Operator Payment<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-utensils fa-fw"></i> Fooding Expense<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><ul class="nav"><li></li></ul></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-wrench fa-fw"></i> Maintenance<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" > <i class="fa fas fa-map-marker-alt fa-fw"></i>  Manage Complaints<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-map-marker-alt fa-fw"></i> Manage Old Complaints<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-file fa-fw"></i> Manage DPR<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa far fa-address-book fa-fw"></i> Register Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-address-book fa-fw"></i> Maintenance Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-asterisk fa-fw"></i> Resco<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" > <i class="fa fas fa-keyboard fa-fw"></i> Devices<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="https://dev-test-erp.co.in/basic/resco/resco_panel/clientlist.php"> <i class="fa fas fa-user-tie fa-fw"></i> Client</a></li><li><a href="#" > <i class="fa fas fa-file-invoice fa-fw"></i> Manage DPR<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa fas fa-map-marker-alt fa-fw"></i> Manage Complaints<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-address-book fa-fw"></i> Mis Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-check-double fa-fw"></i> RESCO - Testing Dimension<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" > <i class="fa fas fa-dot-circle fa-fw"></i> Report<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa far fa-dot-circle fa-fw"></i> Forms<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li></ul></li><li></li><li></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-road fa-fw"></i> Retail<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-desktop fa-fw"></i> Assets<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="https://dev-test-erp.co.in/basic/asset/asset_panel/pr_view.php">  Procurement Request</a></li><li><a href="https://dev-test-erp.co.in/basic/asset/asset_panel/aset_maintain_view.php">  Maintenance Request</a></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa far fa-folder-open fa-fw"></i> Collection<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="#" > <i class="fa fas fa-tachometer-alt fa-fw"></i> Deduction<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li></li><li><a href="#" > <i class="fa far fa-credit-card fa-fw"></i> JCC Collection<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" > <i class="fa fas fa-briefcase fa-fw"></i> Settings<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li></ul></li><li></li><li><ul class="nav"><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li><ul class="nav"><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fas fa-home fa-fw"></i> Rent<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-bar-chart-o fa-fw"></i> IT Development<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li><a href="#" > <i class="fa fa-table fa-fw"></i> Dev Request(s)<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-users fa-fw"></i> Relationship Mngmt<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" > <i class="fa fas fa-cogs fa-fw"></i> CRM<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" > <i class="fa fas fa-question-circle fa-fw"></i> Enquiry<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa far fa-copy fa-fw"></i> CRMWTP<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" > <i class="fa fas fa-info fa-fw"></i> Enquiry<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fa-file-text fa-fw"></i> Reports<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" >  Task Reports<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li><a href="#" >  IT Development Reports<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" >  Collection Reports<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" >  Relationship Mngmt<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" >  CRM Reports<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" >  CRMWTP Reports<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" >  CRM Medical Reports<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li></ul></li><li><a href="#" >  Vehicle Reports<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fa-medium fa-fw"></i> Master Data<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" > <i class="fa fa-bookmark fa-fw"></i> General<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li><ul class="nav"><li><ul class="nav"><li></li><li></li></ul></li><li></li><li></li><li></li><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fa-tasks fa-fw"></i> Task<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-edit fa-fw"></i> Project<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/master/mnggst.php">  Manage GST</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngproject.php">  Manage Project</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngproject_type.php"> <i class="fa fas fa-plus fa-fw"></i> Manage Project Type</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngsubproject.php">  Manage Sub-Project</a></li><li><a href="#" >  Manage Location<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/master/mngstate.php">  Manage State</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngdistrict.php">  Manage District</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngblock.php">  Manage Block</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mnggpanchayat.php">  Manage Gramapanchayat</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngvillage.php">  Manage Village</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mnghabitat.php">  Manage Habitat</a></li></ul></li><li><a href="https://dev-test-erp.co.in/basic/master/mngmaterial.php">  Manage Materials</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mnginventory.php">  Manage Godown</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngmaterial_inventory.php">  Stock Entry</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngtools.php">  Manage Tools & Machine</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngtow.php">  Manage BMS</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngsubtow.php">  Manage Sub BMS</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngtow_ratecont.php">  Manage Additional BMS</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngsubtow_ratecont.php">  Manage Additional Sub BMS</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngcategory.php">  Manage Category</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngsub_category.php">  Manage Sub Category</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mnggroupcreate.php">  Manage Group Creation</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngsubgroupcreate.php">  Manage Sub-Group Creation</a></li><li><a href="https://dev-test-erp.co.in/basic/master/mngdeduction.php"> <i class="fa fas fa-ad fa-fw"></i> Manage Deduction</a></li></ul></li><li><a href="#" > <i class="fa fa-shopping-cart fa-fw"></i> Purchase<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-rupee fa-fw"></i> Finance<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li><a href="#" >  Manage Duties & Taxation<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" >  Payment Approval<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li></li><li><a href="#" > <i class="fa fas fa-atom fa-fw"></i> Beneficiary Addition<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fa-credit-card fa-fw"></i> Expense<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" > <i class="fa fa-credit-card fa-fw"></i> Payment Request Approval<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fa-tasks fa-fw"></i> Resco<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/master_resco/mng_rascobill.php">  Set Unit</a></li><li><a href="https://dev-test-erp.co.in/basic/master_resco/mng_setemail.php">  Set Email</a></li><li><a href="https://dev-test-erp.co.in/basic/master_resco/mng_unitwise_calcultn.php">  Manage Unit Bill Calculation</a></li><li><a href="https://dev-test-erp.co.in/basic/master_resco/mng_details_name.php">  Manage Details Name</a></li><li><a href="https://dev-test-erp.co.in/basic/master/resco_mstr_complain/manage_resco_complain_type.php"> <i class="fa fas fa-file-alt fa-fw"></i> Manage Resco Complain Type</a></li><li><a href="https://dev-test-erp.co.in/basic/master_resco/mng_opening_bal.php"> <i class="fa fas fa-university fa-fw"></i> Manage Opening Balance</a></li></ul></li><li><a href="#" > <i class="fa fab fa-trello fa-fw"></i> Tender<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/master_fin/mngdepartment.php"> <i class="fa fas fa-building fa-fw"></i> Manage Department</a></li><li><a href="https://dev-test-erp.co.in/basic/master_fin/mng_project_tend.php"> <i class="fa fa-tasks fa-fw"></i> Manage Project</a></li><li><a href="https://dev-test-erp.co.in/basic/master_fin/mngaprvlmatrix.php"> <i class="fa fa-thumbs-up fa-fw"></i> Approval Matrix</a></li><li><a href="#" > <i class="fa fa-map-marker fa-fw"></i> Manage Location<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/master_fin/mngstate.php">  Manage State</a></li></ul></li></ul></li><li><a href="#" > <i class="fa fab fa-trello fa-fw"></i> NBI<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li><a href="#" > <i class="fa fa-map-marker fa-fw"></i> Manage Location<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fa-cogs fa-fw"></i> Maintenance<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li><a href="#" > <i class="fa fa-map-marker fa-fw"></i> Manage Location<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li></ul></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-user fa-fw"></i> HR<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li><a href="#" >  Attendance Master<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li><a href="https://dev-test-erp.co.in/basic/master_hr/arrear/arrear_list.php"> <i class="fa fas fa-air-freshener fa-fw"></i> Manage Arrear Type</a></li></ul></li><li><a href="#" > <i class="fa fa-bank fa-fw"></i> Funding<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-motorcycle fa-fw"></i> Vehicle<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" > <i class="fa fa-money fa-fw"></i>  Collection<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa far fa-envelope fa-fw"></i> Letter Master<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-thumbtack fa-fw"></i> Suryam Finder<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fab fa-cc-mastercard fa-fw"></i> Assets<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" > <i class="fa fas fa-adjust fa-fw"></i> Module Approval<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-adjust fa-fw"></i> HI-TOMI<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" > <i class="fa fab fa-adn fa-fw"></i> SOP<span class="fa arrow"></span></a><ul class="nav"><li></li></ul></li><li><a href="#" > <i class="fa fa-cogs fa-fw"></i> CRM<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" >  Manage Location<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li></li></ul></li><li><a href="#" >  CRMWTP<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li><a href="#" >  Manage Location<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fa-files-o fa-fw"></i> CRM Medical<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li><a href="#" >  Manage Location<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fa-files-o fa-fw"></i> CRM Retail<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li><a href="#" >  Manage Location<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li></ul></li><li><ul class="nav"><li></li><li></li><li></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul></li><li><ul class="nav"><li></li></ul></li></ul></li><li><a href="#" > <i class="fa fas fa-piggy-bank fa-fw"></i> Funding<span class="fa arrow"></span></a><ul class="nav"><li><a href="#" > <i class="fa fas fa-question-circle fa-fw"></i> Enquiry<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-users fa-fw"></i> MOM<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li><a href="#" > <i class="fa fas fa-table fa-fw"></i> MOM Data Listing <span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li></ul></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-history fa-fw"></i> Audit<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-phone-volume fa-fw"></i> Tele Caller<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/telecaller/ac_view.php"> <i class="fa fas fa-street-view fa-fw"></i> View Official Contacts</a></li><li><a href="https://dev-test-erp.co.in/basic/telecaller/assign_contact.php"> <i class="fa fas fa-clipboard-list fa-fw"></i> Assign Contact</a></li><li><a href="https://dev-test-erp.co.in/basic/telecaller/assign_telecaller.php"> <i class="fa fas fa-handshake fa-fw"></i> Assign Tele Caller</a></li><li><a href="https://dev-test-erp.co.in/basic/telecaller/assign_handover.php"> <i class="fa far fa-handshake fa-fw"></i> Assign Hand Over</a></li><li><a href="https://dev-test-erp.co.in/basic/telecaller/caller_c.php"> <i class="fa fas fa-headset fa-fw"></i> Calling Beneficiary/Official</a></li><li><a href="https://dev-test-erp.co.in/basic/telecaller/dwc_report.php"> <i class="fa fas fa-calendar-alt fa-fw"></i> Date Wise Calling Report</a></li><li><a href="https://dev-test-erp.co.in/basic/telecaller/prs_report1.php"> <i class="fa fas fa-user fa-fw"></i> Person Wise Calling Report</a></li><li><a href="https://dev-test-erp.co.in/basic/telecaller/pj_report1.php"> <i class="fa fas fa-project-diagram fa-fw"></i> Project Wise Calling Report</a></li><li><a href="https://dev-test-erp.co.in/basic/telecaller/co_report1.php"> <i class="fa fas fa-list fa-fw"></i> Beneficiary/Officer Calling Report</a></li></ul></li><li><a href="#" > <i class="fa fas fa-phone-volume fa-fw"></i> SOP<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li><a href="#" > <i class="fa fas fa-align-left fa-fw"></i> SOP List<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li><a href="https://dev-test-erp.co.in/basic/sop/final-list.php"> <i class="fa fas fa-backspace fa-fw"></i> Final List</a></li></ul></li><li></li></ul></li><li><a href="#" > <i class="fa fas fa-align-justify fa-fw"></i> HI TOMI<span class="fa arrow"></span></a><ul class="nav"><li></li><li><a href="#" > <i class="fa fab fa-accusoft fa-fw"></i> HI-Tomi<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li></ul></li><li><a href="#" > <i class="fa fab fa-algolia fa-fw"></i> Assigned To Me<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hitomi/all_assigned_tome.php"> <i class="fa fas fa-align-center fa-fw"></i> All HI Tomi</a></li><li><a href="https://dev-test-erp.co.in/basic/hitomi/pending_assigned_tome.php"> <i class="fa fas fa-align-center fa-fw"></i> Pending HI Tomi</a></li><li><a href="https://dev-test-erp.co.in/basic/hitomi/open_assigned_tome.php"> <i class="fa fas fa-align-center fa-fw"></i> Opened HI Tomi</a></li><li><a href="https://dev-test-erp.co.in/basic/hitomi/closed_assigned_tome.php"> <i class="fa fas fa-align-center fa-fw"></i> Closed HI Tomi</a></li></ul></li><li><a href="#" > <i class="fa fas fa-address-card fa-fw"></i> Assign By Me<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/hitomi/all_assigned_byme.php"> <i class="fa fas fa-align-center fa-fw"></i> ALL HI Tomi</a></li><li><a href="https://dev-test-erp.co.in/basic/hitomi/pending_assigned_byme.php"> <i class="fa fas fa-align-center fa-fw"></i> Pending HI Tomi</a></li><li><a href="https://dev-test-erp.co.in/basic/hitomi/open_assigned_byme.php"> <i class="fa fas fa-align-center fa-fw"></i> Opened HI Tomi</a></li><li><a href="https://dev-test-erp.co.in/basic/hitomi/closed_assigned_byme.php"> <i class="fa fas fa-align-center fa-fw"></i> Closed HI Tomi</a></li></ul></li><li></li><li><a href="#" > <i class="fa fas fa-align-justify fa-fw"></i> REPORTS<span class="fa arrow"></span></a><ul class="nav"><li></li><li></li><li></li><li></li><li></li></ul></li><li></li></ul></li><li><ul class="nav"><li></li><li></li></ul></li><li></li><li><a href="#" > <i class="fa fas fa-tasks fa-fw"></i> New IT Development<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/it_development/task_list.php"> <i class="fa fas fa-align-justify fa-fw"></i> Task List</a></li><li><a href="https://dev-test-erp.co.in/basic/it_development/task_admin_master_list.php"> <i class="fa fas fa-hammer fa-fw"></i> Task Admin Master</a></li></ul></li><li><a href="#" > <i class="fa fas fa-bullseye fa-fw"></i> Achievement<span class="fa arrow"></span></a><ul class="nav"><li><a href="https://dev-test-erp.co.in/basic/achievement/target_list.php"> <i class="fa fas fa-align-justify fa-fw"></i> Target List</a></li><li><a href="https://dev-test-erp.co.in/basic/achievement/achievement_list.php"> <i class="fa fas fa-bullseye fa-fw"></i> Target vs Achievement</a></li></ul></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li></li><li></li><li><ul class="nav"><li></li><li></li><li></li></ul></li><li><ul class="nav"><li></li><li></li></ul></li>
                            <li>
                    <a href="#" > <i class="fa fa-file-text fa-fw"></i> Menu Access<span class="fa arrow"></span></a>
                    <ul class="nav nav-third-level">
                        <li>
                            <a href="https://dev-test-erp.co.in/basic/master/mngmenu.php"> Manage Menu</a>
                        </li>

                                            </ul>
                </li>
                         </ul>
        <p style="padding-top:150px;">&nbsp;</p>
    </div>
</div>        
        </nav>

        <!-------------------- page loader ------------------------------------>
        <!-- <div id="preloader-background">
           <div id="circle-loader"></div>
           <svg id="centre-logo" width="0.833in" height="0.931in">
                           <image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
           </svg>
        </div> -->
         <!---------------------End page loader ------------------>




<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
</style>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                  <h4 class="m-1">Form Page</h4>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <div class="list_icon text-right mt-1">
                     <a href="new_index.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <!-- start -->
                                <form class="form-row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Name</label>
                                            <input class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Name Placeholder</label>
                                            <input class="form-control" placeholder="Enter your name">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Department</label>
                                        <select class="form-control">
                                            <option>---Select---</option>
                                            <option>Andhra Pradesh</option>
                                            <option>Arunachal Pradesh</option>
                                            <option>Assam</option>
                                            <option>Bihar</option>
                                        </select>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <fieldset disabled>
                                             <div class="form-group">
                                                <label for="disabledSelect">Disabled select menu</label>
                                                <select id="disabledSelect" class="form-control">
                                                    <option>Disabled select</option>
                                                </select>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Text area</label>
                                            <textarea class="form-control" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                            <label>File input</label>
                                            <input type="file" class="form-control p-1">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <fieldset disabled>
                                           <div class="form-group">
                                                <label for="disabledSelect">Disabled input</label>
                                                <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <label>Secrch Text</label>
                                         <div class="form-group input-group">
                                            <input type="text" class="form-control">
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                
                                </form>




                                <!-- end -->



                               <form class="form-row">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Checkboxes</label>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" value="">Checkbox 1
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" value="">Checkbox 2
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" value="">Checkbox 3
                                                </label>
                                            </div>
                                        </div>
                                     </div>
                                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Inline Checkboxes</label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox">1
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox">2
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox">3
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Radio Buttons</label>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" name="optionsRadios" id="optionsRadios1" value="option1" checked>Radio 1
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2">Radio 2
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" name="optionsRadios" id="optionsRadios3" value="option3">Radio 3
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <form role="form">
                                            <fieldset disabled>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox">Disabled Checkbox
                                                    </label>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Disabled Button</button>
                                            </fieldset>
                                        </form>
                                    </div>
                               </form>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                               <form class="form-row">
                                   <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group has-success">
                                          <label class="control-label" for="inputSuccess">Input with success</label>
                                          <input type="text" class="form-control" id="">
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group has-warning">
                                          <label class="control-label" for="inputWarning">Input with warning</label>
                                          <input type="text" class="form-control" id="">
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group has-error">
                                          <label class="control-label" for="inputError">Input with error</label>
                                          <input type="text" class="form-control" id="" placeholder="Enter your name">
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                          <label for="date">Calendar</label>
                                          <div class="input-group date" id="datetimepicker1">
                                             <input type="text" class="form-control" name="from_date" id="id_0" placeholder="Select Date" value="29-04-2023" autocomplete="off">
                                             <span class="input-group-addon">
                                             <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                             </span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Email</label>
                                            <input class="form-control" placeholder="Email">
                                        </div>
                                    </div>
                                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Phone</label>
                                            <input type="text" id="txtPhone" class="txtbox form-control" />
                                        </div>
                                    </div>
                                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                          <label for="date">Date with Time</label>
                                          <div class="input-group date" id="datetimepicker1">
                                             <input type="text" class="form-control" name="from_date" id="id_3" placeholder="Select Date" value="29-04-2023" autocomplete="off">
                                             <span class="input-group-addon">
                                             <i class="fa-duotone fa-calendar-clock"></i>
                                             </span>
                                          </div>
                                       </div>
                                    </div>
                                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                          <label for="date">Month and Year</label>
                                          <div class="input-group date" id="datetimepicker1">
                                             <input type="text" class="form-control" name="from_date" id="id_2" placeholder="Select Date" value="29-04-2023" autocomplete="off">
                                             <span class="input-group-addon">
                                              <i class="fa-duotone fa-calendar-lines"></i>
                                             </span>
                                          </div>
                                       </div>
                                    </div>
                                </form>
                            </div>  
                         </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover order_teb">
                       <thead>
                          <tr>
                           <th>Material</th>
                           <th>HSN</th>
                           <th>Quantity</th>
                           <th>UOM</th>
                           <th>Rate</th>
                           <th>IGST</th>
                           <th>CGST</th>
                           <th>SGST</th>
                           <th>GST Amount</th>
                           <th>Total Amount</th>
                           <th>
                              <button type="button" class="btn btn-primary btn-xs add_field_button">
                              <i class="fa fa-plus fa-fw"></i>
                              </button>
                           </th>
                        </tr>
                       </thead>
                       <tbody>
                          <tr>
                             <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                    <option value="">1000 LTR Water Tank 3 Layer</option>
                                    <option value="">1000 LTR Water Tank 4 Layer</option>
                                    <option value="">1000 LTR Water Tank 5 Layer</option>
                                    <option value="">1000ltr water tank</option>
                                    <option value="">110mm hdpe pipe</option>
                                    <option value="">12 KLPH IRP fittings</option>
                                    <option value="">125 mm HDPE PIPE</option>
                                    <option value="">13X54 TOP</option>
                                    <option value="">140MM HDPE PIPE</option>
                                    <option value="">16 KLPH IRP fittings</option>
                                    <option value="">160MM HDPE PIPE</option>
                                </select>
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                             <td>
                                 <input class="form-control" id="" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td>
                                 <input class="form-control" id="" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td rowspan="7"></td>
                          </tr>
                        <tr>
                            <td>TRANSPORTATION <input type="checkbox" name="material[]" class="checkbtntt" value="transport"></td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                            <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                             <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                             
                        </tr>
                        <tr>
                             <td>INSURANCE <input type="checkbox" name="material[]" class="checkbtntt" value="insurance"></td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                            <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                             <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                         
                        </tr>

                        <tr>
                            <td>OTHERS <input type="checkbox" name="material[]" class="checkbtntt" value="others"><input type="text" name="other_name" id="" value="" class="form-control tcc" autocomplete="off" required="" readonly="readonly">
                            </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                            <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                             <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                        
                        </tr>

                        <tr>
                           <td colspan="7"><span style="float: right;">IGST </span>  </td>
                            <td></td>
                            <td>
                                <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                            </td>
                            <td></td>
                        
                        </tr>
                        <tr>
                            <td colspan="7"><span style="float: right;">IGST </span>  </td>
                            <td></td>
                            <td>
                                <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                            </td>
                            <td></td>
                     
                        </tr>
                        <tr>
                            <td colspan="7"><span style="float: right;">IGST </span>  </td>
                            <td></td>
                            <td>
                                <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                            </td>
                            <td></td>

                        </tr>
                       </tbody>
                    </table>
                   </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        //countrycode js ------------>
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
    <!-- /#page-wrapper -->

<!-- Footer Portion -->

<!--<footer class="footer" style="height: 40px; left: 0; bottom: 0; width: 100%; text-align: center;">

   <div class="container-fluid clearfix">

      <center><p style="margin-top: 15px;"><b>&copy;2023 All Rights Reserved | Developed By <a style="text-decoration:none;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></b></p></center>

   </div>

   </footer>-->

<footer class="footer">

   <div class="container-fluid ">

      <div class="row">

         <div class="col-lg-12 col-md-12">

            <p style="margin-top: 15px; text-align: center;"><b>&copy;2023 All Rights Reserved | Developed By <a style="text-decoration:none;" href="http://localhost/erp" target="_blank">Suryam Group</a></b></p>

         </div>

      </div>

   </div>

</footer>

<!---------Datepickers---------------->



<script src="https://dev-test-erp.co.in/basic/js/custom-menu.js"></script>

<!-- Metis Menu Plugin JavaScript -->



<!--------------page loader------------------------------->

<script type="text/javascript">

   // For Demo Purpose Only

   var pageLoad;

   function pageLoadFunction() {

     pageLoad = setTimeout(showPage, 2000);

   }

   function showPage() {

     document.getElementById("preloader-background").style.display = "none";

     document.getElementById("pageContent").style.display = "block";

   }

</script>

<!--------------End page loader------------------------------->



<!--------------select form------05/04/2023--->

 <script type="text/javascript">

   $(function(){    

    $('.select2').select2();

      });

</script>

<!-------------End select form-----05/04/2023------->



       </div>

        <!-- /#wrapper -->

   <!--------------Script for Date timepicker------------------------------->

        <script src="https://dev-test-erp.co.in/basic/js/moment-with-locales.min.js"></script>

        <script src="https://dev-test-erp.co.in/basic/js/bootstrap-datetimepicker.min.js"></script>

        <script src="https://dev-test-erp.co.in/basic/js/main.js"></script>

   <!-------------End Script for Date timepicker------------------------------->



        <!-- Metis Menu Plugin JavaScript -->

        <script src="https://dev-test-erp.co.in/basic/js/metisMenu.min.js"></script>

        <script src="https://dev-test-erp.co.in/basic/js/dataTables.js"></script>

        <!-- Custom Theme JavaScript -->

        <script src="https://dev-test-erp.co.in/basic/js/startmin.js"></script>

        <!--images zoom and rotate -->

        <script src="https://dev-test-erp.co.in/basic/js/ezoom.js"></script>

        <!-- <script src="https://dev-test-erp.co.in/basic/js/wow.min.js"></script> -->



        <!-- DataTables JavaScript -->

        <script src="https://dev-test-erp.co.in/basic/js/dataTables/custom-pagination.js"></script>

        <script src="https://dev-test-erp.co.in/basic/js/dataTables/jquery.dataTables.min.js"></script>

        <script src="https://dev-test-erp.co.in/basic/js/dataTables/dataTables.bootstrap.min.js"></script>

        

    </body>

</html>

     


   
  




