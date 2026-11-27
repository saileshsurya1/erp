<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>


 
<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

      

        <title>Employee Attendance Report: Suryam Group</title>



         <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <script src="../../js/bootstrap.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>-->

       <link rel="shortcut icon" href="../../images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!--//Clock-->
        <script>//Script code for clock 
        $(document).ready(function() { 
          startclock ();
        })
        </script>
    <!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    
    <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
<style>
        td { height:40px;text-align:center;}
        th { text-align:center;}
    </style>

    <style>
       .table-responsive {
      overflow: scroll;
      height: 40em;
    }
.table-responsive th {
      position: sticky;
      top: 0;
      white-space: nowrap;
    }
    thead tr th {
       background-color:#a2fc8b;
       padding: 10px 40px;
       z-index: 10;
     }
      thead tr:first-child th {
       background-color:#ed7b88;       
     }
     .table-responsive td {      
       white-space: nowrap;
    }
.table-responsive .stickones th{  
   position: sticky;
   top: 0px;
   z-index: 10;
}
 .notfound{
            display: none;
          }
    </style>
   
</head>

<body>

    <div id="wrapper">

    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

               <?php require_once('../../header.php'); // include Header Portion ?>

               
         <div id="myDIV">
               <?php require_once('../../menu.php'); // include Menu Portion ?>

        </div>

            </nav>

            <div id="page-wrapper">

            <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Employee Attendance Report</h4>

                    </div>

                    <!-- /.col-lg-12 -->
               <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <span style="float:right;margin-bottom:20px;">
                    <button onClick='javascript:location.href="mngattendanceprocessing_new.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                </span>
                <span style="float:left;">
                  <button onclick="myFunction()"><i class="fa fa fa-arrows-h" aria-hidden="true"></i></button>
                </span>
                </div>
                </div>
                <div class="row" style="margin-bottom:5px;">
                    <div class="col-lg-12">
                    <fieldset style="border:1px solid black; border-radius:20px;">
                       <div class="col-lg-12" style="margin-top:10px;">
                           <div class="col-lg-2">
                               
                                       <div class="form-group">
                                         <label for="year">Year</label>
                                        
                                          
                                                       <div class='input-group date' id='datetimepicker1'>
                                                           <input type="text" name="year" id="yearid" class="form-control datepicker" placeholder="yyyy" autocomplete="off" value="" required>
                                                           <span class="input-group-addon">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                           </span>
                                                      </div> 
                                            
                                       </div> 
                                   
                           </div>
                           <div class="col-lg-2">
                              
                                        <div class="form-group">
                                                    <label for="month">Month</label>
                                                      
                                                        <div class='input-group date' id='datetimepicker2'>
                                                            <input type="text" name="month" id="monthid" class="form-control datepicker"  autocomplete="off" value=""  required>
                                                            <span class="input-group-addon">
                                                                <span class="glyphicon glyphicon-calendar"></span>
                                                            </span>
                                                        </div> 
                                             </div>
                                      
                           </div>
                         
                           <div class="col-lg-2">
                                
                                       <div class="form-group">
                                         <label for="location">Location</label>
                                        
                                          
                                           <select name="location" id="locationid" class="form-control" required>
                                               <option value="">Location</option>
                                               <?php 
                                              $ftchldetails = mysqli_query($con,"SELECT id, lname,loc_type FROM hr_location ");
                                               while($ftchldetailsrs = mysqli_fetch_object($ftchldetails)){?>
                                                       <option value="<?php echo $ftchldetailsrs->id ?>"><?php echo $ftchldetailsrs->lname ?></option>
                                                    <?php  }?>
                                           </select>
                                       </div> 
                                    
                           </div>
                           <div class="col-lg-2">
                                
                                       <div class="form-group">
                                         <label for="location_type">Location Type</label>
                                        
                                          
                                           <select name="location_type" id="location_type" class="form-control" required>
                                               <option value="">Location Type</option>
                                                <option value="office">Office</option>
                                                <option value="project">Project</option>
                                                <option value="fact">Factory</option>
                                           </select>
                                       </div> 
                                    
                           </div>
                            <div class="col-lg-2">
                              <div class="form-group">
                                <label for="org_id">Organisation</label>
                                <select name="org_id" id="org_id" class="form-control" required>
                                  <option value="">Organisation</option>
                                  <?php 
                                    $orgQry = mysqli_query($con,"SELECT id, organisation FROM prj_organisation WHERE `status`='1'");
                                    while($orgQryrs = mysqli_fetch_object($orgQry)){
                                  ?>
                                      <option value="<?php echo $orgQryrs->id ?>"><?php echo $orgQryrs->organisation ?></option>
                                  <?php
                                    }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-1">
                              <div class="form-group">
                                <label for="dept_id">Department</label>
                                <select name="dept_id" id="dept_id" class="form-control" required>
                                  <option value="">Department</option>
                                  <?php 
                                    $deptQry = mysqli_query($con,"SELECT id, dept_name FROM hr_department WHERE `status`='1'");
                                    while($deptQryrs = mysqli_fetch_object($deptQry)){
                                  ?>
                                      <option value="<?php echo $deptQryrs->id ?>"><?php echo $deptQryrs->dept_name ?></option>
                                  <?php
                                    }
                                  ?>
                                </select>
                              </div>
                            </div>
                           
                              
                                        
                               <input type="submit" name="submit" id="sbtn" class="btn btn-success mr-2" value="SUBMIT" style="margin-top:20px;">
                           
                        </div>
                    </fieldset>
                    </div>
                </div>
                <script>
                              function printlist(divname){
        
        var divToPrint=document.getElementById(divname);
        var newWin=window.open('','Print-Window');
        newWin.document.open();
        newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
        newWin.document.close();
        setTimeout(function(){newWin.close();},10);
      }
                            </script> 
                
                
                    <div class="row" style="margin-top:20px;">
 
                        <div class="" id="atddetails">

                    
                </div>

 </div>
             
                    

            </div>

     </div>
            <!-- /#page-wrapper -->



<?php require_once('../../footer.php'); ?>



   </div>

<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->
   
        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>

     <!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({
      format:'YYYY',
       
    });
       
    $('#datetimepicker2').datetimepicker({
        format:'MM',
       // minDate: new moment().add(-1, 'months'),
        //maxDate: new moment().add(0, 'months'),
    
      
    });
  });
    
</script>
    <!------------------------------------------Script for Show and Hide side menu bar -->
  <script>
  function myFunction() {
  var x = document.getElementById("myDIV");
     var y = document.getElementById("page-wrapper");
  if (x.style.display === "none") {
    x.style.display = "block";
      y.style.marginLeft = "";
       
  } else {
    x.style.display = "none";
    
      y.style.marginLeft = "0";
  }
}
</script>
 

 <script>
     $(document).ready(function(){
     $('#sbtn').on('click',function(){
         //alert('hi');
         //$('.xyz').hide();
          var yearid = $("#yearid").val();
          var monthid = $("#monthid").val();
          var locationid = $("#locationid").val();
          var location_type = $("#location_type").val();
          var org_id = $("#org_id").val();
          var dept_id = $("#dept_id").val();
          $.ajax({
            url:"hr_raise_attendance_new.php",
            data:{varr:yearid,varrd:monthid,varrl:locationid,varrlt:location_type,org_id:org_id,dept_id:dept_id},
            type:'post', 
            beforeSend: function() { // loader
              // $("#atddetailsss").html('<div id="loader"></div><div id="pageoverlay"></div>');
              $('#atddetails').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success:function(response) {
            console.log('response : '+response);
              var sd = $.trim(response);
              $("#atddetails").html(sd);
            }
          });

   });

});


// -----------------------------------

function allCheckFn(vls,keys='attRaise'){
  // console.log('Checked : '+vls+'---'+keys);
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
    </script>
</body>

</html>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: attendanceprocessing.php
            # About Page: This page is used for view and management of monthly attendance details of employee.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-02-21 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): mngattendanceprocessing.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
                               hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
                               hr_addional_holidays,hr_outstation_duty,hr_attendance_mstr,hr_attendance_monthly_details,hr_attendance_appr_details
-->