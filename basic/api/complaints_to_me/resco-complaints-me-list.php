<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id)){    
    
    $user_id = $data->user_id;

    $resultset = array();

        $sql =  mysqli_query($con,"SELECT x.*,y.ticket_number,z.pname,a.sname,c.spname,b.complain_name FROM `main_complaints` x, `main_complaints_assigned_to` y, 
        `prj_project` z, `mstr_status` a,`prj_subproject` c,`mstr_resco_complain_type` b WHERE x.`ticket_number`= y.`ticket_number` 
        AND x.`costcent`= z.`id` AND x.`complaint_status`= a.`id` AND x.`sub_proj`= c.`id` AND x.`cid`= b.`id` AND y.`cmplnt_assignedto`!= x.`complaintby_id` 
        AND x.`status`='2' AND y.`cmplnt_assignedto` = ".$user_id." AND x.`complaint_status` IN (1,2,3,6) ORDER BY `id` DESC");
        
        $i = 0;
        while($fetch=mysqli_fetch_object($sql))
        {
            $qry = mysqli_query($con, "SELECT x.*,y.* FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`ticket_number`= '$fetch->ticket_number' AND x.`cmplnt_assignedto`!=".$fetch->complaintby_id);
            $a = 0;
            $asignTo = [];
            while($fch = mysqli_fetch_object($qry)) {
                $asignTo[$a]= $fch->fullname;
                $a++;
            }
            $resultset[$i]['complaint_id'] = $fetch->id;
            $resultset[$i]['complaint_by'] = $fetch->complaint_by;
            $resultset[$i]['assigned_to'] = $asignTo;
            $resultset[$i]['ticket_number'] = $fetch->ticket_number;
            $resultset[$i]['pname'] = $fetch->pname;
            $resultset[$i]['spname'] = $fetch->spname;
            $resultset[$i]['created_on'] = $fetch->created_on;
            $resultset[$i]['complain_name'] = $fetch->complain_name;
            $resultset[$i]['sname'] = $fetch->sname;
            
            $tktexist = mysqli_query($con, "SELECT `ticket_number` FROM `main_sitereports` WHERE `ticket_number`='$fetch->ticket_number'");
            $cnttkt = mysqli_num_rows($tktexist);

            // If Sitereports given under a ticket number
            if ($cnttkt > 0) {
                $fthclsdt = mysqli_query($con, "SELECT `created_on` FROM `main_sitereports` WHERE `ticket_number`='$fetch->ticket_number' AND `complaint_status` IN (1,2,3,6) ORDER BY `created_on` DESC");
                $getclsdt = mysqli_fetch_object($fthclsdt);
                $count = mysqli_num_rows($fthclsdt);

                // Sitereports given & status not closed
                if ($count >= 1) {
                    $close = date("Y-m-d", strtotime($fetch->closedt));
                    $current = date("Y-m-d");

                    if ($current > $close) {
                        $fdt = date_create($close);
                        $sdt = date_create($current);
                        $diffcal = date_diff($sdt,$fdt);
                        $differ = $diffcal->format("%a");

                        // Sitereports given & status not closed but closing date exceeded
                        $dlystat = $differ." Days (Delayed)";
                    }

                    else {
                        // Sitereports given & status not closed but closing date not exceeded
                        $dlystat = "On Time";
                    }
                }
            }

            // If Sitereports not given under a ticket number
            else if ($cnttkt == 0) {
                $clsdt = date("Y-m-d", strtotime($fetch->closedt));
                $crntdt = date("Y-m-d");

                if ($crntdt > $clsdt) {
                    $dta = date_create($clsdt);
                    $dtb = date_create($crntdt);
                    $dtdiff = date_diff($dtb,$dta);
                    // $difference = $dtdiff->format("%R%a");
                    $difference = $dtdiff->format("%a");

                    // Sitereports not given & closing date exceeded
                    $dlystat = $difference." Days (Delayed)";
                }

                else {
                    // Sitereports not given but closing date not exceeded
                    $dlystat = "On Time";
                }
            }
            
            $resultset[$i]['closingStatus'] = $dlystat;
            
            $i++;
        }
        
   


    $result['status'] = "200";
    $result['message'] = "Credential Matched.";
    $result['resultset'] = $resultset;

}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>