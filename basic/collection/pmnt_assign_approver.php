<?php 
$where_fin = "status='1' AND id='94'";
$where_com = "status='1' AND id='89'";
$where_final = "status='1' AND (id='1' OR id='765')";

$fin_head = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_fin");

$first_approver = array();
foreach ($fin_head as $key => $fin_approve) 
{
    $first_approver['dept_head'][] = $fin_approve['id'];
    $first_approver['fullname'][] = $fin_approve['fullname'];
}
// print_r($first_approver);

$comm_head = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_com");

$second_approver = array();
foreach ($comm_head as $key => $comm_approve) 
{
    $second_approver['dept_head'][] = $comm_approve['id'];
    $second_approver['fullname'][] = $comm_approve['fullname'];
}
// print_r($second_approver);
$final_apr = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_final");
$third_approver = array();
foreach ($final_apr as $key => $final_approve) 
{

    $third_approver['dept_head'][] = $final_approve['id'];
    $third_approver['fullname'][] = $final_approve['fullname'];
}

function get_firstappr_name($first_approver){
    $a=1;
    $first_name="";

    foreach($first_approver as $key => $f_approve){

        if($a>1){
        $first_name.=",".$f_approve;
        }else{
        $first_name.=$f_approve;
        }

    $a++;
    }
    return $first_name;
}
function get_secondappr_name($second_approver){
    $a=1;
    $second_name="";
    foreach($second_approver as $key => $sec_approve){

        if($a>1){
        $second_name.=",".$sec_approve;
        }else{
        $second_name.=$sec_approve;
        }

    $a++;
    }
    return $second_name;
}
function get_finalappr_name($third_approver){
    $a=1;
    $final_name="";
    foreach($third_approver as $key => $final_approve){

        if($a>1){
        $final_name.=",".$final_approve;
        }else{
        $final_name.=$final_approve;
        }
      
    $a++;
    }
    return $final_name;
}
?>