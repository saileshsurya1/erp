<?php
require_once('../auth.php');
require_once('../config.php');

 if (isset($_POST["getFltrTLList"])) {
   //print_r($_POST);exit();
     $dept=$_POST['dept'];
     $fdt = $_POST['fdt'];
     $tdt = $_POST['tdt'];
     $purpose = $_POST['purpose'];

    if($dept==''){
       
   if($dept=='')$colspn=20;
    else $colspn=12;

   $result = mysqli_query($con,"SELECT x.id as empID, y.fullname as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1'
	 UNION 
	 (SELECT x.id as empID, x.emp_name as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1') order by  name ASC");

     //echo($sql);exit();
     //$result = $con->query($sql);
 }else if($dept!=''){
 	$result = mysqli_query($con,"SELECT x.id as empID, y.fullname as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' 
	 UNION 
	 (SELECT x.id as empID, x.emp_name as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')");
 }
 //$result = $con->query($sql);
 //echo "$result";
    ?>
    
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
	    <tbody>
	    	<?php
        if($result->num_rows>0){
            $i=1;
            while ($row = mysqli_fetch_assoc($result)) {
            	$name = $row['name'];
            	$department = $row['dept_name'];
            	$location = $row['lname'];
            	$dept_head = $row['dept_name'];
            	$rep_auth = $row['dept_name'];
            	$emp_code = $row['dept_name'];
            	$designation = $row['designation'];
	            ?>
	    	<tr>
	            <td><input type="checkbox" name="allchk" id="allchk" value="All" ></td>
	            <td><?php echo $i; ?></td>
	            <td><?php echo $name;?></td>
	            <td>
	             <?php  
                $department=$row['department_id'];
                $empdetailsm = mysqli_query($con, "SELECT y.dept_name FROM `hr_department` y WHERE y.id='$department'");
                                 
                  $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
	              </td>
	            <td><?php  
	            $location=$row['location_id'];
	            $empdetailsm = mysqli_query($con, "SELECT y.lname FROM `hr_location` y WHERE y.id='$location'");
	                             
	              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?></td>
	            <td><?php  
	            $dept_head=$row['dept_head'];
	            $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
	                             
	              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
	            <td><?php  
	            $rep_auth=$row['reporting_person'];
	            $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$rep_auth'");
	                             
	              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
	            <td><?php echo $employee_id; ?></td>
	            <td><?php echo $designation;?></td>
	            <td></td>
	            <td></td>
	            <td></td>
	        </tr>
	        <?php
	            $i++;
	               } 
	            } else{ 
                ?><tr><td colspan="<?=$colspn?>" align="center"><strong style="color:red;">! Record not found</strong></td> </tr><?php
            }
	            ?> 
	    </tbody>
	  </table>
	  <?php
	}

	?>
	<script>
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
</script>
