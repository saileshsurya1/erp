<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    
    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
    
    //===========For CR Page wise get project, subproject details
    if ($action == "cr_bnsPayasign_Dtls") {
        
        $orgId    = mysqli_real_escape_string($con, $_POST['orgId']);
        $empId    = mysqli_real_escape_string($con, $_POST['empId']);
    
        $qry =  mysqli_query($con, "SELECT y.id as empID, p.`id` AS prjId , p.`pname`, s.id AS subprjId, s.`spname` 
        FROM hr_employee_service_register x 
        LEFT JOIN mstr_emp y ON x.emp_name = y.id 
        LEFT JOIN prj_project p ON x.prj_id = p.id 
        LEFT JOIN prj_subproject s ON x.subprj_id = s.id 
        WHERE x.ref_id = 0 AND y.status='1' AND p.id <> 0 AND s.id <> 0 AND x.org_nm='$orgId' AND y.id='$empId' 
        UNION
		SELECT y.id as empID, p.`id` AS prjId , p.`pname`, s.id AS subprjId, s.`spname` 
        FROM hr_employee_service_register x 
        LEFT JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
        LEFT JOIN prj_project p ON x.prj_id = p.id 
        LEFT JOIN prj_subproject s ON x.subprj_id = s.id 
        WHERE x.ref_id <> 0 AND y.status='1' AND p.id <> 0 AND s.id <> 0 AND x.org_nm='$orgId' AND y.id='$empId'" );
        
	    $empVls = mysqli_fetch_object($qry);
	    
        $response = [
            'prjNm'      => $empVls->pname,
            'prjId'      => $empVls->prjId,
            'subprjNm'   => $empVls->spname,
            'subprjId'   => $empVls->subprjId
        ];
        
        echo json_encode($response);
        exit; 
    }
    
?>