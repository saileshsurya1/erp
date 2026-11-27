<?php 
//include("../../config.php"); 
$url = "master_hr/week_off/week_off_all_list.php";
$menuid = getMenuById($con, $url);


//***************New Added Start
function getApproverList($con, $menuid, $stage_no){
    $stage_nos = $stage_no+1;
    $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
    $getapproval=mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $approval_sqrydtls_a = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = '$stage_nos'");
    $nmRows = mysqli_num_rows($approval_sqrydtls_a);
    if ($nmRows==0) {
        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = '0'");
        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls); 
    }else{
        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls_a);
    }
    $dtlsparentid = $getapprovaldtls->id;
    $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
    $getempdtls = mysqli_fetch_object($approval_empdtls);
    $emparray = $getempdtls->emp_id;
    return $emparray;
};
function getApproverListView($con, $menuid){
    $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
    $getapproval=mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id'");
    $resArray=[];
    while ($getapprovaldtls = mysqli_fetch_object($approval_sqrydtls)) {
        $resArray[]=$getapprovaldtls->id;
    }
    return $resArray;
};
//***************New Added End



