<?php
require_once('../auth.php');
require_once('../config.php');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>WFH FORM : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
          <!-- Social Buttons CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap-social.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet" />
        <!-- Dashboard menu -->

          <!-- ----------------------DataTables CSS Deenabandhu-------------------->
        <link href="<?php echo SITE_URL; ?>/basic/css/animate.css" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/basic/css/bootstrap-datetimepicker.min.css">
        <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

           <!-- -----------------End DataTables CSS Deenabandhu----------------------->
        <!-- DataTables Responsive CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/custom-pagination.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.responsive.css" rel="stylesheet">
         <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="images/favicon.png" />

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
    </head>
     <body onload="pageLoadFunction()" style="margin:0;">
          
        <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
           <?php require_once('../header.php'); // include Header Portion ?>
           <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                  <h4 class="m-1">WFH Attendance Form</h4>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <div class="list_icon text-right mt-1">
                     <a href=""><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                                <form class="form-row" action="function.php" name="form" method="POST" class="forms-sample" onsubmit="return valid()">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dept">Department:</label>
                                            <select class="form-control" name="dept" id="dept">
                                                <option value="">--- Select Department ---</option>
                                                <?php
                                               $eqr = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `status` = '1' and id !='0' order by  dept_name ASC");
                                               while ($fdeptnm = mysqli_fetch_object($eqr))
                                                 {
                                                      echo '<option value="'. $fdeptnm->id .'">'. $fdeptnm->dept_name .'</option> ';
                                                  }
                                                ?>
                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">  WFH From Date :</label>
                                            <div class="input-group date" id="datepicker1">
                                         <input type="text" class="form-control" name="from_date" id="fdt" placeholder="Select Date" value="" autocomplet
                                         e="off" onclick="myFunction()">
                                         <span class="input-group-addon">
                                         <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                         </span>
                                      </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">WFH To Date :</label>
                                            <div class="input-group date" id="datepicker2">
                                         <input type="text" class="form-control" name="from_date" id="tdt" placeholder="Select Date" value="" autocomplete="off" oninput="myFunction()">
                                         <span class="input-group-addon">
                                         <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                         </span>
                                      </div>
                                        </div>
                                    </div>
                                <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">  Purpose/Message :</label>
                                            <textarea class="form-control" id="purpose" rows="1" placeholder="Enter Your Message" afterinput="myFunction()"></textarea>
                                        </div>
                                    </div>
                                  <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6 mt-4" id="refresh">
                                <div class="form-group">
                                   <!-- <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info form-control" /> -->
                                   <i style="" class="fa" onClick="window.location.reload();">&#xf021;</i>
                                </div>
                             </div>
                        </div>
                    </div>
                     <div class="panel panel-default">
                   <div class="panel-body p-1" id="tlist">
                    <!-- <div id="showForm" class="table-responsive hide"> -->
                      <table class="table  table-bordered table-condensed">
                        <thead>
                             <tr class="bg-warning">
                             <th class="text-center">All
                             <input type="checkbox" name="allchk" id="allchk" value="All" >
                             </th>
                             <th class="text-center">Slno</th>
                             <th class="text-center">Employee Name</th>
                             <th class="text-center">Department</th>
                             <th class="text-center">Location</th>
                             <th class="text-center">Department Head</th>
                             <th class="text-center">Reporting Authority</th>
                             <th class="text-center">Employee Code</th>
                             <th class="text-center">Designation</th>
                             <th class="text-center">WFH From Date</th>
                             <th class="text-center">WFH To Date</th>
                             <th class="text-center">Purpose/Message</th>
                             </tr>
                            </thead>
                            <tbody id="tbodydata">
                                <?php
                                $result = mysqli_query($con,"SELECT x.id as empID, y.fullname as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1'
                                    UNION 
                                    (SELECT x.id as empID, x.emp_name as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1') order by  name ASC");

                                     if ($result->num_rows > 0) {
                                     $sl=1; 
                                     
                                     while ($row = mysqli_fetch_object($result)) {

                                    ?>
                                    <tr>
                                        <td><input type="checkbox" name="allchk" id="allchkk" value="All" ></td>
                                        <td><?php echo $sl; ?></td>
                                        <td><?php echo $row->name;?></td>
                                        <td><?php  
                                        $dept_id=$row->department_id;
                                        $empdetailsm = mysqli_query($con, "SELECT y.dept_name FROM `hr_department` y WHERE y.id='$dept_id'");
                                                         
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?></td>
                                        <td><?php  
                                        $location_id=$row->location_id;
                                        $empdetailsm = mysqli_query($con, "SELECT y.lname FROM `hr_location` y WHERE y.id='$location_id'");
                                                         
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?></td>
                                        <td><?php  
                                        $dept_head=$row->dept_head;
                                        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                                         
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                        <td><?php  
                                        $reporting_person=$row->reporting_person;
                                        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                                         
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                        <td><?php echo $row-> employee_id; ?></td>
                                        <td><?php echo $row-> designation;?></td>
                                        <td id="demo2"></td>
                                        <td id="demo1"></td>
                                        <td id="demo"></td>
                                    </tr>
                                    <?php
                                        $sl++;
                                           
                                           } 
                                        } 
                                        ?> 
                                </tbody>
                              </table>
                          </div>
                             <div class="form-group">
                                <input type="button" name="sbmt" id="sbmt" value="ADD" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>">
                             </div>
                             </div>
                         </div>
                    </form>
                </div> 
             </div>
        </div>
    </div>
</div>
</section>
</div>
    <!-- /#page-wrapper -->
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
  </div>
  <!-- /#wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript               -->
  <script src="../js/startmin.js"></script>
  <!-- <script src="arrear.js"></script> -->
<script>
$(function() {
    $('#datepicker1').datetimepicker({
        format: 'YYYY-MM-DD',
    });
    $('#datepicker2').datetimepicker({
        format: 'YYYY-MM-DD',
    });
});
 /////////////////////////////////////       
$(document).ready(function() {
    $('#sbmt').click(function() {
        var dept = $('#dept').val();
        var fdt = $('#fdt').val();
        var tdt = $('#tdt').val();
        var purpose = $('#purpose').val();
        var allchkbtnCount = document.querySelectorAll('input[name="allchkbtn[]"]:checked').length;
        if(dept =='') {
           alert("Select Department !");
           $("#arrear").focus();
           return false;
        }else if(fdt ==''){
           alert("Select From Date !");
           $("#arrear").focus();
           return false;
        }else if(tdt ==''){
           alert("Select To Date !");
           $("#arrear").focus();
           return false;
        }else if(purpose ==''){
           alert("write Your purpose !");
           $("#arrear").focus();
           return false;
        }
    });
         //////////////////////////////////////////////////////   
$('#allchk').click(function () {
    $('input:checkbox').not(this).prop('checked', this.checked);
});
$("[id*=allchkbtn_]").change(function () {
    if ($('input[id*=allchkbtn_][type=checkbox]:checked').length == $('input[id*=allchkbtn_][type=checkbox]').length) {
        $('#allchkk').prop('checked', true);
    } else {
        $('#allchkk').prop('checked', false);
    }
});
       
        ///////////////////////////////////////////////
$("#dept").on('change', function () {
    var dept = $("#dept").val();
    var fdt = $("#fdt").val();
    var tdt = $("#tdt").val();
    var purpose = $("#purpose").val();
    var getFltrTLList = 'getFltrTLList';
    //alert(dept);
    if(dept !=''){
    $.ajax({
        url: "wfhajax.php",
        type: "POST",
        data: {getFltrTLList:getFltrTLList,
                        dept:dept,
                        fdt:fdt,
                        tdt:tdt,
                        purpose:purpose},
        success: function(res) {
             //console.log(res);
             $("#tlist").html(res);

        }

    });
}
}); 
});  
function myFunction() {
    alert('hi');
  let text = document.getElementById("purpose").value;
  document.getElementById("demo").innerHTML = text;

  let click = document.getElementById("tdt").value;
  document.getElementById("demo1").innerHTML = click;

  let click1 = document.getElementById("fdt").value;
  document.getElementById("demo2").innerHTML = click1;
}

</script>
</body>
</html>



  