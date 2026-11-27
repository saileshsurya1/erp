<?php
    require_once('../../../../config.php');
    function myRequest($con, $sessionid, $val){
        $query = "SELECT x.*, y.fullname, z.zone_name AS zone_name_dtl FROM invt_zone_crdlmt x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN module_zone z ON x.zone_name = z.id WHERE x.created_by = '$sessionid'";
        if($val == 'pending'){
            $wherecndtn = " AND  x.status IN ('0','2')";
        }else if($val == 'approved'){
            $wherecndtn = " AND  x.status = '1'";
        }else if($val == 'recheck'){
            $wherecndtn = " AND  x.status = '3'";
        }else if($val == 'hold'){
            $wherecndtn = " AND  x.status = '4'";
        }else if($val == 'rejected'){
            $wherecndtn = " AND  x.status = '6'";
        }else if($val == 'all'){
            $wherecndtn = " AND 1=1";
        }
        $query .= $wherecndtn;
        $result = mysqli_query($con, $query);
    
        if (!$result) {
            echo "Query error: " . mysqli_error($con);
            return 0;
        }
    
        return mysqli_num_rows($result);
    }

    function allRequest($con, $val){
        $query = "SELECT x.*, y.fullname, z.zone_name AS zone_name_dtl FROM invt_zone_crdlmt x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN module_zone z ON x.zone_name = z.id";
        if($val == 'pending'){
            $wherecndtn = " AND  x.status IN ('0','2')";
        }else if($val == 'approved'){
            $wherecndtn = " AND  x.status = '1'";
        }else if($val == 'recheck'){
            $wherecndtn = " AND  x.status = '3'";
        }else if($val == 'hold'){
            $wherecndtn = " AND  x.status = '4'";
        }else if($val == 'rejected'){
            $wherecndtn = " AND  x.status = '6'";
        }else if($val == 'all'){
            $wherecndtn = " AND 1=1";
        }
        $query .= $wherecndtn;
        $result = mysqli_query($con, $query);
    
        if (!$result) {
            echo "Query error: " . mysqli_error($con);
            return 0;
        }
    
        return mysqli_num_rows($result);
    }

    function myPending($con, $sessionid, $val){
        $query = "SELECT x.*, y.fullname, z.zone_name AS zone_name_dtl FROM invt_zone_crdlmt x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN module_zone z ON x.zone_name = z.id WHERE x.approved_by = '$sessionid'";
        if($val == 'recheck'){
            $wherecndtn = " AND  x.status = '3'";
        }else if($val == 'hold'){
            $wherecndtn = " AND  x.status = '4'";
        }
        $query .= $wherecndtn;
        $result = mysqli_query($con, $query);
    
        if (!$result) {
            echo "Query error: " . mysqli_error($con);
            return 0;
        }
    
        return mysqli_num_rows($result);
    }
?>