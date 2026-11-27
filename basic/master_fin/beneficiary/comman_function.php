<?php
function pendingcount($con,$stage_no,$stat,$createddate,$menuid,$created_by){
  $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
  $getapproval=mysqli_fetch_object($approval_sqry);
  $parent_id = $getapproval->id;
  $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
  $stage_number = mysqli_num_rows($approval_sqrydtls1);
  if($stage_number==0){
      $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
      $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
      $dtls_emp_type = $getapproval_final->emp_type;
  }else{
      $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
      $getapproval_emp=mysqli_fetch_object($approval_emp);
      $dtls_emp_type = $getapproval_emp->emp_type;
  }
  $dept_id=getdeptid($con,$created_by);
  $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
  $appr_arr=explode(",",$approvar);
  return $appr_arr;
}
?>