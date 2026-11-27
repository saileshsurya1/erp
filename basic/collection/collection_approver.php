<?php 
$where_fin = "status='1' AND id='765'";
$where_com = "status='1' AND (id='584' OR id='910')";
$where_final = "status='1' AND (id='1' OR id='12')";
//765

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

function Get_prv_appr_sts($con,$view_id,$type){
    if($type==1){
        $sql=mysqli_query($con,"SELECT * FROM prj_billprint WHERE id='$view_id'");
        if(mysqli_num_rows($sql)>0){
            $fetch_row=mysqli_fetch_object($sql);
            $approve_status=$fetch_row->approve_status;
            $pi_inv_no=$fetch_row->inv_no;
            if(($approve_status==7 && $pi_inv_no!="") || $approve_status==3 || $approve_status==6 || $approve_status==9){
                $prv_appr_sts=0;
            }else if($approve_status==0 || $approve_status==2 || $approve_status==5 || $approve_status==8){
                $prv_appr_sts=1;
            }else if($approve_status==1){
                $prv_appr_sts=2;
            }else if($approve_status==4){
                $prv_appr_sts=3;
            }else if($approve_status==7 && $pi_inv_no==""){
                $prv_appr_sts=4;
            }
        }
        
    }else{
        $sql=mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE id='$view_id'");
        if(mysqli_num_rows($sql)>0){
            $fetch_row=mysqli_fetch_object($sql);
            $approve_status=$fetch_row->approve_status;
            $pi_inv_no=$fetch_row->inv_no;
            if(($approve_status==7 && $pi_inv_no!="") || $approve_status==3 || $approve_status==6 || $approve_status==9){
                $prv_appr_sts=0;
            }else if($approve_status==0 || $approve_status==2 || $approve_status==5 || $approve_status==8){
                $prv_appr_sts=1;
            }else if($approve_status==1){
                $prv_appr_sts=2;
            }else if($approve_status==4){
                $prv_appr_sts=3;
            }else if($approve_status==7 && $pi_inv_no==""){
                $prv_appr_sts=4;
            }
        }
    }
    return $prv_appr_sts;
}
?>