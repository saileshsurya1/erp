<?php require_once('../../auth.php');
require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../../config.php');
require_once('../../new_header.php');
if (isset($_GET['auth_dept'])) {
   $dept_id = $_GET['auth_dept'];
}
?>
<script>
   $(document).ready(function() {
      $('#auth_dept').select2();
      //Input field validaton 
      $('#tbl1').DataTable({
         pagingType: "full_numbers",
         stateSave: true
      });
   });
</script>
<title>Reproting Authority: Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="panel tabbed-panel panel-success">
         <div class="clearfix panel-heading px-2">
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
               <h4 class="fw-bolder m-0 pt-1 text-center">View Reporting Authority</h4>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
               <div class="list_icon text-right">
                  <!-- <a  class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="convertHTMLtoPDF()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                  <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="col-lg-12">
                  <h5 class="fw-bolder border-bottom">Aothority Details:</h5>
                  <div class="form-row">
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="project">Department Nam:</label>
                           <?php
                           $hrdept_sql = mysqli_query($con, "SELECT * FROM hr_department WHERE id='$dept_id'");
                           $hrdept_row = mysqli_fetch_object($hrdept_sql);
                           echo $hrdept_row->dept_name;
                           ?>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- approval trail -->
                  <div class="col-lg-12">
                     <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <h4 class="fw-bolder text-center">Approved Trail:</h4>
                           </div>
                        </div>
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered">
                              <thead>
                                 <tr class="bg-dark">
                                    <th class="text-center">Sl.NO</th>
                                    <th class="text-center">Employe Name</th>
                                    <th class="text-center">Authority</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $i = 1;
                                 $fqry = mysqli_query($con, "SELECT y.id as empID, y.fullname as fullname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.department_id='$dept_id' UNION (SELECT y.id as empID, x.emp_name as fullname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id=z.id AND x.department_id='$dept_id')");

                                 $sl_no = 0;
                                 $cnt_auth = mysqli_num_rows($fqry);
                                 while ($getqry = mysqli_fetch_object($fqry)) {
                                    $dupcheck = mysqli_query($con, "SELECT * FROM module_set_reporting_auth WHERE abbreviation='RA' AND emp_id = '$getqry->empID' AND auth_dept='$dept_id'");

                                    if (mysqli_num_rows($dupcheck) > 0) {
                                       $fetch_row = mysqli_fetch_object($dupcheck);
                                       $reporting_auth = $fetch_row->auth_emp_id;
                                    } else {
                                       $reporting_auth = 0;
                                    }
                                    if ($reporting_auth != 0) {
                                 ?>
                                       <tr>
                                          <td class="text-center"><?php echo $i ?></td>
                                          <td class="text-center"> <?php echo $getqry->fullname; ?></td>
                                          <td class="text-center">

                                             <?php
                                             //Fetching full name and id for entry  of reporting person.
                                             $qry1 = "SELECT * FROM mstr_emp WHERE `status`='1' AND id='$reporting_auth'";

                                             $fqry1 = mysqli_query($con, $qry1);

                                             while ($getqry1 = mysqli_fetch_object($fqry1)) {
                                                echo $getqry1->fullname;
                                             }
                                             ?></td>
                                       </tr>
                                 <?php $i++;
                                    }
                                 } ?>
                              </tbody>
                              <input type="hidden" name="cnt_auth" id="cnt_auth" value="<?php echo $cnt_auth;?>">
                           </table>
                        </div>
                     </div>
                  </div>
            </div>
            <!-----------------Collapsible Panel: ------------->
         </div>
      </div>
   </section>
</div>
<?php
require_once('../../new_footer.php');
?>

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