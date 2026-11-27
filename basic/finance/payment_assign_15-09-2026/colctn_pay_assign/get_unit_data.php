<?php
include("../../../config.php");
if($_POST['type'] == 'db_type'){
    $dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
    $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
    $trnsc_type = mysqli_real_escape_string($con, $_POST['trnsc_type']); //--09-06-2026 - puja
    if($dbtr_typ != '12'){
        echo '<option value="">--- Select Project ---</option>';
            // EPC or default: Show org-specific or Corporate projects
            //$query = "SELECT id, pname FROM prj_project WHERE status = '1' AND (ptype_org = '$org_id' OR ptype = 'Corporate')";
            if($trnsc_type =='Credit' && ($org_id == '1' || $org_id == '4')){
                $wherecon = "AND (ptype_org IN ('1','4') OR ptype = 'Corporate')";
            }else{
                $wherecon = "AND (ptype_org = '$org_id' OR ptype = 'Corporate')";
            }
            $query = "SELECT id, pname FROM prj_project WHERE status = '1' $wherecon";
        
        $result = mysqli_query($con, $query);
        
        while ($row = mysqli_fetch_object($result)) {
            echo "<option value='{$row->id}'>{$row->pname}</option>";
        }
    }else{
        echo '<option value="">--- Select Project ---</option>';
    }
   
}else if($_POST['type'] == 'unit'){
    $project_id = mysqli_real_escape_string($con, $_POST['prjid']);
    $subprj_id = mysqli_real_escape_string($con, $_POST['subprj']);
    $query = "SELECT id, unitname FROM resco_unitbill WHERE proj='$project_id' AND subpr_name='$subprj_id' AND approval1st_status='1' AND approval2nd_status='1' ORDER by unitname ASC";
    $result = mysqli_query($con, $query);
    while ($row = mysqli_fetch_object($result)) {
        echo "<option value='{$row->id}'>{$row->unitname}</option>";
    }

}else{
    $transaction_for = mysqli_real_escape_string($con, $_POST['transaction_for']);
    $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
    $trnsc_type = mysqli_real_escape_string($con, $_POST['trnsc_type']); //--09-06-2026 - puja
    
    echo '<option value="">--- Select Project ---</option>';
    
    // if ($transaction_for == "RESCO" || $transaction_for == "EPC") {
    //     // RESCO: Show only RESCO projects
    //     $query = "SELECT id, pname FROM prj_project WHERE status = '1' 
    //               AND ptype = '$transaction_for' OR (ptype = '$transaction_for' AND ptype_org = '$org_id')";
    //     $result = mysqli_query($con, $query);
    //     while ($row = mysqli_fetch_object($result)) {
    //     echo "<option value='{$row->id}'>{$row->pname}</option>";
    // }
        
    // } Changes done by gayatri as discuss with sushant sir on 25.04.2026
    
    /* if ($transaction_for == "RESCO") {
        // RESCO: Show only RESCO projects
        $query = "SELECT id, pname FROM prj_project WHERE ptype = '$transaction_for' AND (status = '1' OR ptype_org = '$org_id')";
    
    } else if ($transaction_for == "EPC") {
        // EPC: Show Powerplant + EPC org-based projects
        $query = "SELECT id, pname FROM prj_project WHERE (ptype = 'Powerplant' AND status = '1') OR (ptype = '$transaction_for' AND ptype_org = '$org_id')";
    } */ //---Changes done by gayatri as discuss with sushant sir on 09.06.2026
    
    
    if ($transaction_for == "RESCO") {
        // RESCO: Show only RESCO projects
        //$query = "SELECT id, pname FROM prj_project WHERE ptype = '$transaction_for' AND (status = '1' OR ptype_org = '$org_id')";
        if($trnsc_type =='Credit' && ($org_id == '1' || $org_id == '4')){
            $wherecon = "AND (status = '1' OR ptype_org IN ('1','4'))"; 
        }else{
            $wherecon = "AND (status = '1' OR ptype_org = '$org_id')";
        }
        $query = "SELECT id, pname FROM prj_project WHERE ptype = '$transaction_for' $wherecon";
    
    } else if ($transaction_for == "EPC") {
        // EPC: Show Powerplant + EPC org-based projects
        //$query = "SELECT id, pname FROM prj_project WHERE (ptype = 'Powerplant' AND status = '1') OR (ptype = '$transaction_for' AND ptype_org = '$org_id')";

        if($trnsc_type =='Credit' && ($org_id == '1' || $org_id == '4')){
            $wherecon = "(ptype = '$transaction_for' or ptype = 'Powerplant') AND ptype_org IN ('1','4') AND status = '1'"; 
        }else{
            $wherecon = "(ptype = '$transaction_for' OR ptype = 'Powerplant') AND (ptype_org = '$org_id' OR pstype_org = '$org_id')  AND status = '1'";
        }
        $query = "SELECT id, pname FROM prj_project WHERE $wherecon"; 
    }
    // Common execution
    $result = mysqli_query($con, $query);
    
    while ($row = mysqli_fetch_object($result)) {
        echo "<option value='{$row->id}'>{$row->pname}</option>";
    }
}

?>
