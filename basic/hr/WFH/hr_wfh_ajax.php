<?php
require_once('../../auth.php');
require_once('../../config.php');

if (isset($_POST["getFltrTLList"])) {
//print_r($_POST);exit();
 $dept=$_POST['dept'];
 $fdt = $_POST['fdt'];
 $tdt = $_POST['tdt'];
 $purpose = $_POST['purpose'];

if($dept==''){
   
if($dept=='')$colspn=20;
else $colspn=12;
$result = mysqli_query($con,"SELECT x.id as empID, y.fullname as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id,y.id as mstrempId FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1'
 UNION 
 (SELECT x.id as empID, x.emp_name as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id,y.id as mstrempId FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1') order by  name ASC");

     //echo($sql);exit();
     //$result = $con->query($sql);
 }else if($dept!=''){
   $result = mysqli_query($con,"SELECT x.id as empID, y.fullname as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id,y.id as mstrempId FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' 
    UNION 
    (SELECT x.id as empID, x.emp_name as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id,y.id as mstrempId FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')");
 }
 //$result = $con->query($sql);
 //echo "$result";
    ?>
    
<table class="table  table-bordered table-condensed" id="data">
   <thead>
     <tr class="bg-warning">
     <th class="text-center">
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
<tbody>
   <?php
if($result->num_rows>0){
    $sl=1;
    while ($row = mysqli_fetch_assoc($result)) {
      $name = $row['name'];
      $department = $row['dept_name'];
      $location = $row['lname'];
      $dept_head = $row['dept_name'];
      $rep_auth = $row['dept_name'];
      $emp_code = $row['dept_name'];
      $designation = $row['designation'];
        ?>
        <script>
           $(function() {
               $('#datepicker3<?php echo $sl;?>').datetimepicker({
                   format: 'YYYY-MM-DD',
               });
               $('#datepicker4<?php echo $sl;?>').datetimepicker({
                   format: 'YYYY-MM-DD',
               });
           });
           function myFunction() {
       let text = document.getElementById("purpose").value;
       document.getElementById("demo").innerHTML = text;
       }
        </script>
<tr>
    <td><input type="checkbox" name="update[<?php echo $row['empID']; ?>]" class="form-check-input" id="update<?php echo $empID; ?>" value="<?php echo $row['empID']; ?>"></td>
    <td><?php echo $sl; ?><input type="hidden" name="sl[<?php echo $row['empID']; ?>]" id="sl<?php echo $sl; ?>" value="<?php echo $sl; ?>"></td>
    <td><?php echo $name;?>
    <input type="hidden" name="mstr_emp_id[<?php echo $row['empID']; ?>]" class="form-check-input" value="<?php echo $row['mstrempId'];?>">  
    </td>
    <td>
     <?php  
    $department=$row['department_id'];
    $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$department'");
                        
      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
      <input type="hidden" name="dept_id[<?php echo $row['empID']; ?>]" class="form-check-input" value="<?php echo $empdtlsm->dept_id;?>">
      </td>
    <td><?php  
    $location=$row['location_id'];
    $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location'");
                     
      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
       <input type="hidden" name="loc_id[<?php echo $row['empID']; ?>]" class="form-check-input" value="<?php echo $empdtlsm->loc_id;?>">   
      </td>
    <td><?php  
    $dept_head=$row['dept_head'];
    $empdetailsm = mysqli_query($con, "SELECT y.fullname,y.id as depID FROM `mstr_emp` y WHERE y.id='$dept_head'");
                     
      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
       <input type="hidden" name="dept_head[<?php echo $row['empID']; ?>]" class="form-check-input" value="<?php echo $empdtlsm->depID;?>">   
       
      </td>
    <td><?php  
    $rep_auth=$row['reporting_person'];
    $empdetailsm = mysqli_query($con, "SELECT y.fullname,y.id as rep_auth FROM `mstr_emp` y WHERE y.id='$rep_auth'");
                     
      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
       <input type="hidden" name="ra[<?php echo $row['empID']; ?>]" class="form-check-input" value="<?php echo $empdtlsm->rep_auth;?>">   
      </td>
    <td><?php echo $row['employee_id']; ?>
     <input type="hidden" name="emp_code[<?php echo $row['empID']; ?>]" class="form-check-input" value="<?php echo $row-> employee_id;?>">   
    </td>
    <td><?php echo $row['designation'];?>
        <input type="hidden" name="srvc_reg_id[<?php echo $row['empID']; ?>]" class="form-check-input" value="<?php echo $row['empID'];?>">
    </td>
    <td><div class="input-group date" id="datepicker3<?php echo $sl;?>">
      <input type="text" class="form-control res-fdt" name="from_dt[<?php echo $row['empID']; ?>]" id="fdt" placeholder="Select Date" value="" autocomplet
         e="off" readonly required >
      <span class="input-group-addon">
      <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
      </span>
   </div></td>
   <td><div class="input-group date" id="datepicker4<?php echo $sl;?>">
      <input type="text" class="form-control res-tdt" name="to_dt[<?php echo $row['empID']; ?>]" id="tdt" placeholder="Select Date" value="" autocomplet
         e="off" readonly required>
      <span class="input-group-addon">
      <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;" ></i>
      </span>
   </div></td>
   <td><input type="text" class="form-control res-purpose" name ="purpose[<?php echo $row['empID']; ?>]" id="purpose" rows="1" placeholder="Enter Your Message" readonly required></td>
   <input type="hidden" name="sbmt" id="sbmt" value="ADD" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
</tr>
    <?php
        $sl++;
           } 
        }
         else{ 
        ?><tr><td colspan="<?=$colspn?>" align="center"><strong style="color:red;">! Record not found</strong></td> </tr><?php
    }
        ?> 
</tbody>
</table>
<?php
}
?>
<script>
    $(function() {
     $('#datepicker1').datetimepicker({
         format: 'YYYY-MM-DD',
     });
     $('#datepicker2').datetimepicker({
         format: 'YYYY-MM-DD',
     });
     $('#datepicker3').datetimepicker({
         format: 'YYYY-MM-DD',
     });
     $('#datepicker4').datetimepicker({
         format: 'YYYY-MM-DD',
     });
 });
     $(document).ready(function(){
      $('#allchk').click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });
    $("[id*=allchkbtn_]").change(function () {
        if ($('input[id*=allchkbtn_][type=checkbox]:checked').length == $('input[id*=allchkbtn_][type=checkbox]').length) {
            $('#allchk').prop('checked', true);
        } else {
            $('#allchk').prop('checked', false);
        }
    });
   });
     function myFunction() {
       let text = document.getElementById("purpose").value;
       document.getElementById("demo").innerHTML = text;
     
       let click = document.getElementById("tdt").value;
       document.getElementById("demo1").innerHTML = click;
     
       let click1 = document.getElementById("fdt").value;
       document.getElementById("demo2").innerHTML = click1;
     }
     $(document).ready(function () {
       $('input:text').prop('readOnly', true);

       $('input:checkbox').on('click', function () {
           if ($(this).prop('checked')) {
               $(this).parent().nextAll().find('input').prop('readOnly', false);
           } else {
               $(this).parent().nextAll().find('input').prop('readOnly', true);
           }
       });
   });
   
     $(document).ready(function() {
           $("#sbmt").click(function() {
            //event.preventDefault();
            var remarks = $("#remark").val();
            var check_data = document.querySelectorAll("input[name^='update']:checked");
            var purpose = document.querySelectorAll('[id^=purpose]');
            var f_date = document.querySelectorAll('[id^=fdt]');
            var to_date = document.querySelectorAll('[id^=tdt]');
   // Checking for Blank Fields.
            if((check_data.length) == 0){
                  $(data).css("border", "2px solid #ec1313");
                  alert("Select altist one Row.");
                  return false;
            }
            // else if(check_data.length > 0){
            // alert("! Please enter From Date,To Date,purpose of the checked rows");
            //   return false;
            //  }
            else if (remarks == '') {
               $("#remarksmmsg").html("Remarks Requer");
               $("#errorremarks").show().delay(6000).fadeOut();
               $('#remarks').css("border","1px solid #ec1313");
               $('#remarks').focus();
            return false;
         } else if((check_data.length) > 0){
            for (let i = 1; i <= check_data; i++) {
               if ($("#purpose" + i).val() == '') {
                  $("#purpose" + i).css("border", "2px solid #ec1313");
                //   $('#estage' + i).html("Stage Name Should Fillup");
                //   $('#errorstage' + i).show().delay(6000).fadeOut();
                  return false;
               }
            }
        }
    else {
    return true;
    }
  });
});

</script>
<!-- Data tables start-->
<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> -->
<!--  Data tables end// -->
      <!-- <script>
   $(document).ready(function() { 
   $('#data').DataTable();
   })
</script> -->
<script>
    $(document).ready(function() {
        $('#update<?php echo $sl++; ?>').click(function() {
            $('#purpose<?php echo $sl++; ?>').attr({
                'disabled': !this.checked
            });
        });
        $('#allchk').click(function() {
            $('#purpose<?php echo $sl++; ?>').attr({
                'disabled': !this.checked
            });
        });
        $('#allchk').click(function () {
           if ($(this).is(":checked")) {
              // alert('yes');
               $('input:checkbox').prop('checked', this.checked);
               $(this).val('uncheck all');
               $('input:text').prop('readOnly', false);
           } else {
               //alert('no');
               $('input:checkbox').not(this).prop('checked', this.checked);
               $(this).val('check all');
               $('input:text').prop('readOnly', true);
               $("#purpose").val();
           }
       });
    });
    // $(document).on("keyup change", function() { 
    //     });
</script>

 <!-----------------------------------------------------------------------------------
                           # Module Name: HR Module
                           # Page Name: hr_wfh_ajax.php
                           # About Page: This page is used for manual attendance Reports.
                           # Creation By: Chinmayee Majhi
                           # Creation Date: 09-03-2023
                           # Modification By: Sradha Suman Behera
                           # Modification Date: 31-03-2023
                           # Linked Page(s): 
   --------------------------------------------------------------------------------------> 
