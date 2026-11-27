<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: text/csv');
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "CMCmaterial" . time() . ".xls";
header("Content-Disposition: attachment; filename=$filename");
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header("Expires: 0");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
?>


<table border="1">
    <thead class="bg-dark">
        <tr>
            <td colspan='16'>
                <h2><b>
                        <center>CMC Material  List </center>
                    </b></h2>
            </td>
        </tr>
        <tr>
            <th class="text-center">Sl.no</th>
            <th class="text-center">Organisation Name</th>
            <th class="text-center">Project Name</th>
            <th class="text-center">Sub Project Name</th>
            <th class="text-center">Material Name</th>
            <th class="text-center">UOM</th>
            <th class="text-center">HSN Code</th>
            <th class="text-center">Created By</th>
            <th class="text-center">Created On</th>
            
        </tr>
    </thead>
    <tbody>
        <?php
            $action = $_REQUEST['action'];
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $orgn = $_REQUEST['orgn'] ;
            $prj_id = $_REQUEST['p_id'];
            $subprj_id = $_REQUEST['sub_id'];
            $material_name = $_REQUEST['material_name'];
            $created_id = $_REQUEST['created_id'];
            $uom = $_REQUEST['uom'];
            $hsncode = $_REQUEST['hsncode'];
            $from_dt = $_REQUEST['from_dt'];
            $to_dt = $_REQUEST['to_dt'];
            $searchall = trim($_REQUEST['searchall']);

            $wherecon = "";

            if($orgn != ""){
                $wherecon .= "AND o.organisation='$orgn' ";
            }else if ($prj_id != "") {
                $wherecon .= "AND x.project_id='$prj_id' ";
            } else if ($subprj_id != "") {
                $wherecon .= "AND x.subproject_id='$subprj_id' ";
            }else if ($material_name != "") {
                $wherecon .= "AND x.material='$material_name' ";
            }else if($created_id != ""){
                $wherecon .= "AND x.created_by='$created_id' ";
            }else if($uom != ""){
                $wherecon .= "AND y.uom='$uom' ";
            }else if($hsncode != ""){
                $wherecon .= "AND y.hsn_code='$hsncode' ";
            }else {
                $wherecon .= "";
            }
        
            if ($from_dt != '' && $to_dt != '') {
                $fdt = date('Y-m-d', strtotime($from_dt));
                $tdt = date('Y-m-d', strtotime($to_dt));
                $wherecon .=" AND Date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."'";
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
                        $wherecon .= " AND Date(x.`created_on`) = '" . $searchall1 . "'";
                        $is_date = true;
                        break;
                    }
                }
                
                if (!$is_date) {
                    // Check if the input is a number with commas (e.g., 195,000.00)
                      // Treat as a text search if not a number
                        $wherecon .= " AND (
                            o.organisation LIKE '%$searchall%'OR
                            p.pname LIKE '%$searchall%' OR 
                            sp.spname LIKE '%$searchall%' OR 
                            y.material_name LIKE '%$searchall%' OR
                            y.uom LIKE '%$searchall%' OR
                            y.hsn_code LIKE '%$searchall%'OR
                            m.fullname LIKE '%$searchall%' OR
                            x.created_on LIKE '%$searchall%'
                        )";
                    
                }
            }

              $test = "SELECT  x.*,x.id as main_id,x.created_on as createon,
                            p.pname, sp.spname, y.* ,m.fullname,o.organisation
                            FROM `main_material_add` x 
                            LEFT JOIN `prj_project` p ON x.project_id = p.`id` 
                            LEFT JOIN `prj_subproject` sp ON x.subproject_id = sp.`id` 
                            LEFT JOIN `prj_material` y ON   x.material = y.`id`
                            LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id`
                            LEFT JOIN `prj_organisation` o ON p.ptype_org = o.id  
                            WHERE y.`status` = '1' $wherecon ORDER BY x.id DESC" ; 

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }

        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($fetchp = mysqli_fetch_object($result)) {
                $main_id = $fetchp->main_id;
                $orgn = $fetchp->organisation;
                $prj_nm = $fetchp->pname;
                $subprj_nm = $fetchp->spname;
                $material_name = $fetchp->material_name;
                $uom = $fetchp->uom;
                $hsn_code = $fetchp->hsn_code;
                $created_by = (!empty($fetchp->created_by) && $fetchp->created_by != 0) 
              ? $fetchp->fullname 
              : 'NA';
         
           $created_on = (!empty($fetchp->createon) && $fetchp->createon !== '0000-00-00 00:00:00') 
              ? date('d-m-Y H:i:s', strtotime($fetchp->createon)) 
              : 'NA';
               

        ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $orgn; ?></td>
                    <td><?php echo $prj_nm; ?></td>
                    <td><?php echo $subprj_nm; ?></td>
                    <td><?php echo $material_name; ?></td>
                    <td><?php echo $uom; ?></td>
                    <td><?php echo $hsn_code; ?></td> 
                     <td><?php echo $created_by; ?></td>
                    <td><?php echo $created_on; ?></td>
                   
                </tr>
        <?php
                $i++;
            }
        } else {
            echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
        }
        ?>
    </tbody>

</table>