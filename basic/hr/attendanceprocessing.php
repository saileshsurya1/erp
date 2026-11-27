<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: attendanceprocessing.php
            # About Page: This page is used for view and management of monthly attendance details of employee.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-02-21 

            # Modification By: sradha Suman Behera
            # Modification Date: 21-04-2023

            # Linked Page(s): mngattendanceprocessing.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
                               hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
                               hr_addional_holidays,hr_outstation_duty,hr_attendance_mstr,hr_attendance_monthly_details,hr_attendance_appr_details
-->
 
<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

      

        <title>Employee Attendance Report: Suryam Group</title>



         <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>-->

       <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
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
             
                 $(".ofcid").hide();
                 $(".deptid").hide();
                 $('#emp_type').on('change', function() {
                   var test = $(this).val();
       
                   //$("#option" + test).show();
                   if ( test == 'office')
                     {
                       $(".ofcid").show();
                       $(".deptid").hide();
                      }     
                   else if( test == 'project' ){
                       $(".deptid").show();
                       $(".ofcid").hide();
                       }
                   else{
                      $(".ofcid").hide();
                      $(".deptid").hide();
                      }
                  });
                
                
                
                $('#sbtn').on('click',function(){
               //alert('hi');
               //$('.xyz').hide();
               var yearid = $("#yearid").val();
               var monthid = $("#monthid").val();
               var emptyp = $("#emp_type").val();
               var ofc_id = $("#ofc_id").val();
               var dept_id = $("#dept_id").val();
               if(ofc_id != ''){ var id=ofc_id;
               }
                else if(dept_id != ''){ var id=dept_id; }
               $.ajax({
                 url:"hr_raise_attendance.php",
                 data:{varr:yearid,varrd:monthid,varrl:emptyp,varrlt:id},
                 type:'post',
                 success:function(response) {
                  var sd = $.trim(response);
                  $("#atddetails").html(sd);
                  }
               });

             });

            });
    </script>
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
                  <?php require_once('../header.php'); // include Header Portion ?>
                  <div id="myDIV">
                  <?php require_once('../menu.php'); // include Menu Portion ?>
                  </div>
             </nav>

            <div id="page-wrapper">
               <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Employee Attendance Report</h4>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <span style="float:right;margin-bottom:20px;">
                    <button onClick='javascript:location.href="mngattendanceprocessing.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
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
                                        <label for="location">Type</label>
                                          <select name="emp_type" id="emp_type" class="form-control emptype" required>
										    <option value="">--Select Type--</option>
                                            <option value='office'>Office</option>
                                            <option value='project'>Project</option>
											
						                   </select>
                                     </div> 
                                   </div>
                                   <div class="col-lg-2 ofcid" style="padding-bottom:7px;">
						             <label for="my_details">Select Office</label>
					                     <select name="ofc_id" id="ofc_id" class="form-control" >
										    <option value="">--Select Office--</option>
											<?php
												$eq = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' AND `loc_type`='office' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egqr = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egqr->id . '">' . $egqr->lname .'</option>';
														}
											?>
						                 </select>
                 
					              </div>
                        
					              <div class="col-lg-2 deptid" style="padding-bottom:7px;">
						              <label for="my_details">Select Department</label>
					                    <select name="dept_id" id="dept_id" class="form-control" >
										   <option value="">--Select Department--</option>
											<?php
												$eq = "SELECT * FROM `hr_department` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egqs = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egqs->id . '">' . $egqs->dept_name .'</option>';
														}
											?>
						               </select>
                 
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

<?php require_once('../footer.php'); ?>



   </div>
<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->
   
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

</body>

</html>

