<?php require_once('../../config.php'); 
$dept_id=$_POST['dept_id'];

$fqry1=mysqli_query($con,"SELECT y.id as empID, y.fullname as fullname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.department_id='$dept_id' UNION (SELECT y.id as empID, x.emp_name as fullname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id=z.id AND x.department_id='$dept_id')");
$emp_num=mysqli_num_rows($fqry1);

?>
<div class="col-lg-6">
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
         if($reporting_auth!="" && $reporting_auth!=0){
         ?>


         <option value="<?php echo $getqry1->id;?>" <?php if($getqry1->id==$reporting_auth){echo "selected";}?>><?php echo $getqry1->fullname;?></option>
         <?php
         }else{
         ?>
         <option value="<?php echo $getqry1->id;?>"><?php echo $getqry1->fullname;?></option>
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

