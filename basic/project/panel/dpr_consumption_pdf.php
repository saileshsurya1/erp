<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');

$mpdf->SetHTMLHeader('
    <div style="font-weight: 600;">
        <h2 align="center">DPR Consumption Report</h2>
    </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "consumption_report") {

    $wherecon = "";
    $wherecon1 = "";

    $vendor_name = $_REQUEST['vendor_name'];
    $material_name = $_REQUEST['material_name'];
    $project = $_REQUEST['project'];
    $subproject = $_REQUEST['subproject'];
    $state_name = $_REQUEST['state_name'];
    $dist_name = $_REQUEST['dist_name'];
    $habitat_name = $_REQUEST['habitat_name'];
    $job_id = $_REQUEST['job_id'];
    $block_name = $_REQUEST['block_name'];
    $gpname = $_REQUEST['gpname'];
    $vg_name = $_REQUEST['vg_name'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $searchall = trim($_REQUEST['search_input_all']);
    $tab_listdata =  $_REQUEST['tab_listdata'];

    
    if ($vendor_name != "") {
        $wherecon .= "AND prj_vendor.id = '$vendor_name'";
    }else if ($material_name != "") {
        $wherecon .= "AND prj_material.id = '$material_name'";
    }else if ($project != "") {
        $wherecon .= "AND prj_project.id ='$project'";
    } else if ($subproject != "") {
        $wherecon .= "AND prj_subproject.id ='$subproject'";
    } else if ($state_name != "") {
        $wherecon .= "AND prj_state.id='$state_name' ";
    } else if ($dist_name != "") {
        $wherecon .= "AND prj_district.id='$dist_name' ";
    } else if ($habitat_name != "") {
        $wherecon .= "AND prj_dpr_subwork.habitat='$habitat_name' ";
    }else if ($job_id != "") {
        $wherecon .= "AND prj_joborder_req.jon='$job_id' ";
    }else if ($block_name != "") {
        $wherecon .= "AND prj_block.id='$block_name' ";
    }else if ($gpname != "") {
        $wherecon .= "AND prj_gpanchayat.id='$gpname' ";
    }else if ($vg_name != "") {
        $wherecon .= "AND prj_village.id='$vg_name' ";
    }
    else {
        $wherecon .= "";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(prj_dpr_work.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }
    //- for all search
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND (DATE(prj_dpr_work.created_on) = '$searchall1')";

                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $wherecon .= " AND (
            prj_vendor.vendor_name LIKE '%$searchall%' OR 
            prj_material.material_name LIKE '%$searchall%' OR 
            prj_project.pname LIKE '%$searchall%' OR 
            prj_subproject.spname LIKE '%$searchall%' OR 
            prj_state.sname LIKE '%$searchall%' OR 
            prj_district.distname LIKE '%$searchall%' OR
            prj_dpr_subwork.habitat LIKE '%$searchall%' OR
            mstr_emp.fullname LIKE '%$searchall%' OR   
            prj_joborder_req.jon LIKE '%$searchall%' OR
            prj_block.blockname LIKE '%$searchall%' OR
            prj_gpanchayat.gpname LIKE '%$searchall%' OR
            prj_village.villagename LIKE '%$searchall%' 
                    
                )";
                
        }

    }

     $query = "SELECT 
    prj_dpr.*, 
    prj_dpr.id AS mainid, 
    prj_dpr.status AS dpr_sts, 
    prj_dpr.dpr_value AS dpr_val, 
    prj_dpr.created_on AS dpr_created_on,
    mstr_emp.fullname, 
    prj_inventory.inventory_name, 
    prj_dpr_work.*, 
    prj_dpr_work.id AS dprid, 
    prj_dpr_work.created_on AS dprcreate,
    prj_dpr_work.unique_id AS unqid, 
    prj_dpr_subwork.*, 
    prj_dpr_subwork.habitat, 
    prj_dpr_material.*, 
    prj_dpr_material.lastdpr_id, 
    prj_sub_bms.*, 
    prj_sub_bms.sub_bms, 
    prj_vendor.vendor_name AS vendor_name, 
    prj_village.villagename,
    prj_gpanchayat.gpname,
    prj_block.blockname,
    prj_district.distname,
    prj_state.sname,
    prj_project.pname,
    prj_subproject.spname,
    prj_material.material_name,
    prj_material.uom,
    prj_material.id AS ide,
    prj_dpr_subwork.vendor_name AS vndrnm
    
FROM 
    prj_dpr 
LEFT JOIN 
    mstr_emp ON prj_dpr.created_by = mstr_emp.id 
LEFT JOIN 
    prj_inventory ON prj_dpr.godown = prj_inventory.id 
LEFT JOIN 
    prj_dpr_work ON prj_dpr.id = prj_dpr_work.last_dpr_id   
LEFT JOIN 
    prj_dpr_subwork ON prj_dpr_work.unique_id = prj_dpr_subwork.unique_id AND prj_dpr_work.id = prj_dpr_subwork.dprwrk_id 
LEFT JOIN 
    prj_dpr_material  ON prj_dpr_work.unique_id = prj_dpr_material.unique_id 
LEFT JOIN 
    prj_sub_bms ON prj_dpr_subwork.sub_work = prj_sub_bms.id
LEFT JOIN 
    prj_material ON prj_dpr_material.material_name = prj_material.id 
LEFT JOIN 
    prj_vendor ON prj_dpr_subwork.vendor_name = prj_vendor.id 
LEFT JOIN 
    prj_village ON prj_dpr.vid = prj_village.id
LEFT JOIN 
    prj_gpanchayat ON prj_dpr.gid = prj_gpanchayat.id
LEFT JOIN 
    prj_block ON prj_dpr.bid = prj_block.id
LEFT JOIN 
    prj_district ON prj_dpr.did = prj_district.id
LEFT JOIN 
    prj_state ON prj_dpr.sid = prj_state.id
LEFT JOIN 
    prj_joborder_req ON prj_dpr_subwork.jo_no = prj_joborder_req.jon
 JOIN 
    prj_project ON prj_dpr.projectID = prj_project.id
 JOIN 
    prj_subproject ON prj_dpr.subprojectID = prj_subproject.id 
     
    $wherecon 
    GROUP BY 
    prj_dpr.id DESC ";

 $result = mysqli_query($con, $query);
 if (!$result) {
     die('SQL Error: ' . mysqli_error($con));
 }

 // Generate PDF content
?>
 <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse; font-family: Arial; font-size: 11px;">
     <thead>
         <tr>
                    <th>Sl.No</th>
                    <th>Consumption Date</th>
                    <th>Consumption By</th>
                    <th>DPR Reference NO</th>
                    <th>WP Reference NO</th>
                    <th>Project Name</th>
                    <th>SubProject Name</th>
                    <th>State</th>
                    <th>District</th>
                    <th>Block</th>
                    <th>Grampanchayat</th>
                    <th>Villge</th>
                    <th>Habitat</th>
                    <th>JobOrder No</th>
                    <th>Vendor Name</th>
                    <th>Material Name</th>
                    <th>UOM</th>
                    <th>Used Quantity</th>
                    <th>Damaged Quantity</th>
                    <th>Theft Quantity</th>
                    <th>LPP</th>
                    <th>Total Amount</th>
         </tr>
     </thead>
     <tbody>
    <?php
    $i = 1;
    while ($fetchp = mysqli_fetch_object($result)) {
      
        $result123 = ($fetchp->used_quantity + $fetchp->quantity_dmg + $fetchp->theft_qty) * $fetchp->mat_lpp;
        
        echo '<tr>
            <td>' . $i . '</td>                        
            <td>' . date('d-m-Y H:i:s A', strtotime($fetchp->dprcreate)) . '</td>                        
            <td>' . $fetchp->fullname . '</td>
            <td>' . $fetchp->mainid . '</td>
            <td>' . $fetchp->dprid . '</td>
            <td>' . $fetchp->pname . '</td>
            <td>' . $fetchp->spname . '</td>
            <td>' . $fetchp->sname . '</td>
            <td>' . $fetchp->distname . '</td>
            <td>' . $fetchp->blockname . '</td>
            <td>' . $fetchp->gpname . '</td>
            <td>' . $fetchp->villagename . '</td>
            <td>' . $fetchp->habitat . '</td>
            <td>' . $fetchp->jo_no . '</td>
            <td>' . $fetchp->vendor_name . '</td>
            <td>' . $fetchp->material_name . '</td>
            <td>' . $fetchp->uom . '</td>
            <td>' . $fetchp->used_quantity . '</td>
            <td>' . $fetchp->quantity_dmg . '</td>
            <td>' . $fetchp->theft_qty . '</td>
            <td>' . ($fetchp->mat_lpp != '' ? $fetchp->mat_lpp : '0') . '</td>
            <td>' . $result123 . '</td>
            
        </tr>';

        $i++;
    }
    ?>
</tbody>

    </table>
<?php
  
  $html = ob_get_contents();
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $stylesheet = '<style>
            table {
                border-collapse: collapse;
                width: 100%;
            }
            th, td {
                border: 1px solid black;

                text-align: left;
            }
            th {
                background-color: #bce8f1;
            }

        </style>';

    $mpdf->WriteHTML($stylesheet, 1);
   
    // send the captured HTML from the output buffer to the mPDF class for processing.
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('DPR_Consumption_report.pdf', 'D');
  
}
?>