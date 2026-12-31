<?php 
require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php'); 

if (isset($_GET['auth_dept'])) {
   $dept_id=$_GET['auth_dept'];
}
?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Set Position : Suryam Group</title>
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css?v=<?php echo time(); ?>" rel="stylesheet" />
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- SELECT 2 link -->
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <!-- script and css for search select box -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
      <!-- JQuery Validation-->
         <script>
            $(document).ready(function () {
               $('#auth_dept').select2();
            //Input field validaton 
            
            });
         </script>
         <script>
            function goBack() {
               window.history.back();
            }
         </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec animatePageIn" id="pageContent">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 fw-bolder">Reproting Authority</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                     <!-- <button onClick='javascript:location.href="set_authority_edit.php?auth_dept=<?php echo $dept_id;?>"' class="btn btn-default">Refresh</button> -->
                     <button onclick='javascript:location.href="set_position.php?tab=7"' class="btn btn-default mr-2">Back to List</button>
                  </div>
               </div>
               <div class="row" id="divID">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h5 class="fw-bolder border-bottom" style="color: #5bc0de;">Aothority Details</h5>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="project"><b>Department Name:</b></label>
                        <?php 
                        $hrdept_sql = mysqli_query($con, "SELECT * FROM hr_department WHERE id='$dept_id'");
                        $hrdept_row=mysqli_fetch_object($hrdept_sql);
                        echo $hrdept_row->dept_name;
                        ?>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        
                           <?php
                           $fqry1=mysqli_query($con,"SELECT y.id as empID, y.fullname as fullname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.department_id='$dept_id' UNION (SELECT y.id as empID, x.emp_name as fullname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id=z.id AND x.department_id='$dept_id')");
                           $emp_num=mysqli_num_rows($fqry1);

                           ?>
                        <form method="POST" action="submit_reporting_athority.php" class="forms-sample" enctype="multipart/form-data" name="form_auth" id="form_auth">
                           <input type="hidden" name="auth_dept" value="<?php echo $dept_id;?>">
                           <div class="form-row">
                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12"> 
                                 <div class="table-responsive">
                                 <table class="table table-striped">
                                    <thead style="background-color:#296c77;color:white; height:100%"> 
                                    <tr> 

                                       <th>#</th>

                                       <th>Employe Name</th>

                                       <th>Authority</th> 


                                    </tr> 

                                    </thead> 

                                    <tbody>

                                    <?php
                                    //Fetching full name and id for entry  of reporting person.
                                    
                                    $fqry=mysqli_query($con,"SELECT y.id as empID, y.fullname as fullname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.department_id='$dept_id' UNION (SELECT y.id as empID, x.emp_name as fullname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id=z.id AND x.department_id='$dept_id')");

                                    $sl_no=0;
                                    $cnt_auth=mysqli_num_rows($fqry);
                                    while ($getqry = mysqli_fetch_object($fqry)) {
                                       //echo "SELECT * FROM module_set_reporting_auth WHERE abbreviation='RA' AND emp_id = '$getqry->empID' AND auth_dept='$dept_id'";
                                       $dupcheck = mysqli_query($con, "SELECT * FROM module_set_reporting_auth WHERE abbreviation='RA' AND emp_id = '$getqry->empID' AND auth_dept='$dept_id'");

                                       if(mysqli_num_rows($dupcheck)>0){
                                          $fetch_row=mysqli_fetch_object($dupcheck);
                                          $reporting_auth=$fetch_row->auth_emp_id;
                                       }else{
                                          $reporting_auth="";
                                       }
                                    ?>

                                    <tr> 

                                       <td><?php echo ++$sl_no;?></td> 

                                       <td><?php echo $getqry->fullname;?></td>
                                       <input type="hidden" name="emp_id[]" id="emp_id<?php echo $sl_no;?>" value="<?php echo $getqry->empID;?>">
                                       <td>
                                          <div>
                                          <select name="authority[]" id="authority<?php echo $sl_no;?>" class="form-control xyz" style="height:100%">
                                         
                                          <option value="">--- Select Authority ---</option>
                                          <?php
                                          //Fetching full name and id for entry  of reporting person.
                                          $qry1 = "SELECT * FROM mstr_emp WHERE `status`='1' order by `fullname` ASC";
                                          $fqry1 = mysqli_query($con, $qry1);

                                          while ($getqry1 = mysqli_fetch_object($fqry1)) {
                                            $ref_id = $getqry1->mstr_ref_id;
                                            if($ref_id == '0'){
                                              $dept1 = mysqli_query($con,"SELECT `department_id` FROM hr_employee_service_register WHERE `emp_name`='".$getqry1->id."'");
                                              $depatdetails = mysqli_fetch_object($dept1);                                         
                                            }else{
                                              $dept1 = mysqli_query($con,"SELECT `department_id` FROM hr_employee_service_register WHERE `ref_id`='".$getqry1->id."'");
                                              $depatdetails = mysqli_fetch_object($dept1);
                                            }
                                            $departname = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$depatdetails->department_id'");
                                            $departnamedtls = mysqli_fetch_object($departname);
                                          if($reporting_auth!="" && $reporting_auth!=0){
                                          ?>


                                          <option value="<?php echo $getqry1->id;?>" <?php if($getqry1->id==$reporting_auth){echo "selected";}?>><?php echo $getqry1->fullname." (".$departnamedtls->dept_name.")";?></option>
                                          <?php
                                          }else{
                                          ?>
                                          <option value="<?php echo $getqry1->id;?>"><?php echo $getqry1->fullname." (".$departnamedtls->dept_name.")"?></option>
                                          <?php
                                          }
                                          }
                                          ?>
                                          </select>
                                          </div>
                                       </td>

                                    </tr>
                                    <script>
                                    $(document).ready(function () {
                                    $('#authority<?php echo $sl_no;?>').select2();
                                    });
                                    </script>
                                    <?php }?>

                                    </tbody>
                                 <input type="hidden" name="cnt_auth" id="cnt_auth" value="<?php echo $cnt_auth;?>">
                                 </table> 

                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                 <input type="submit" name="rasbmt" id="rasbmt" value="SET AUTHORITY" class="btn btn-success mr-2" onclick="return auth_validate()">
                              </div>
                           </div>
                           </form>
               </div>
            </div>
         </section>
      </div>
         <?php require_once('../footer.php'); ?>
      </div>      
      <!-- Metis Menu Plugin JavaScript -->  
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->      
      <script src="../js/startmin.js"></script>
      <script>

         function auth_validate() {
            var auth_dept = $("#auth_dept").val();
            var cnt_auth = $("#cnt_auth").val();
            //alert(auth_dept);
            if(auth_dept==""){
               alert("Please Select Department");
               $('#auth_dept').focus();
               $('#auth_dept').css("border", "2px solid #ec1313");
               return false;
            }
            if(cnt_auth==""){
               return false;
            }else{
               var a=0;
               // for(a=1;a<=cnt_auth;a++){
               //    var authority = $("#authority"+a).val();
               //    //alert(authority);
               //    if(authority==""){
               //       alert("Please Select All authority");
               //       $('#authority'+a).focus();
               //       $('#authority'+a).css("border", "2px solid #ec1313");
               //       return false;
               //    }
               // }
               $("#form_auth").submit();
            }
            //return false;
         }

         function getEmployee_auth(dept_id) {
            $.ajax({
               url: "ajax_employee_authority.php",
               data: {
                  dept_id: dept_id
               },
               type: 'POST',
               success: function(data) {
                  $('#employee_auth').html(data);
               }
            });
         }
      </script>
      <script>
         function openCity(evt, cityName) {
           var i, tabcontent, tablinks;
           tabcontent = document.getElementsByClassName("tabcontent");
           for (i = 0; i < tabcontent.length; i++) {
             tabcontent[i].style.display = "none";
           }
           tablinks = document.getElementsByClassName("tablinks");
           for (i = 0; i < tablinks.length; i++) {
             tablinks[i].className = tablinks[i].className.replace("active", "");
           }
           document.getElementById(cityName).style.display = "block";
           evt.currentTarget.className += "active";
         }
         document.getElementById("defaultOpen").click();
      </script>
   </body>
</html>