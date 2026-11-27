<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View Sub BMS Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $id = $_GET['sbms'];  

    $query = mysqli_query($con,"SELECT x.*,p.pname,p.id as pride,o.organisation,sp.spname FROM prj_manpower_tow x LEFT JOIN prj_project p ON p.id = x. project_id LEFT JOIN prj_organisation o ON o.id = x.org_id LEFT JOIN prj_subproject sp ON sp.id = x.sproject_id  WHERE x.id = '$id'");
    $fetch = mysqli_fetch_object($query);

    $main_id = $fetch->id;
    $req_no = $fetch->req_no;
    $org_nm = $fetch->organisation;
    $prj_nm = $fetch->pname;
    $pride = $fetch->pride;
    $sprj_nm = $fetch->spname;
    $prj_id = $fetch ->project_id;
    $sprj_id = $fetch ->sproject_id;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
    
?>
<h2><b><center>Sub Billing Milestone Details</center></b></h2></td>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="3"><span style=" font-weight: 600;">Organisation Name</span>: <?php echo $org_nm; ?></td>
            <td colspan="3"><span style=" font-weight: 600;">Project Name</span>: <?php echo $prj_nm; ?></td>
            <td colspan="3"><span style=" font-weight: 600;">Subproject Name</span>: <?php echo $sprj_nm; ?></td>
            <td colspan="3"><span style=" font-weight: 600;">Request No</span>: <?php echo $req_no; ?></td>
        </tr> 
        <tr>
            <td colspan="12"><b>Supply :</b></td>
        </tr>

        <tr>
            <th colspan="1">Sl</th>
            <th colspan="2">Billing Milestone</th>
            <th colspan="2">Description</th>
            <th colspan="2">Alias</th>
            <th colspan="2">HSN Code</th>
            <th colspan="1">UOM</th>
            <th colspan="2">Status</th>
        </tr>

        <?php
        $sql = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow x LEFT JOIN prj_bms_supply_mstr y ON y.unique_id = x.unique_id WHERE  x.`status`='1' AND x.`id` = $id");

        $i = 1;
        while($row = mysqli_fetch_object($sql)){
            ?>

            <tr>
                <td colspan="1" class="text-center"><?php echo $i++; ?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_supply; ?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_supply_desc;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_supply_alias;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_supply_ssc;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_supply_uom;?></td>
                <td colspan="2" class="text-center">
                    <?php 
                        $sub_bms = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE main_bms_id = $row->id AND bms_type = 'Supply' ORDER BY id DESC limit 1");
                        $qys = mysqli_fetch_object($sub_bms);
                        $count = mysqli_num_rows($sub_bms);
                        
                        if($count>0){
                            

                            if( $qys->sec_stage_approve == '1')
                            {
                            echo "<b style='color:green;'>Approved</b>";
                            }
                            if($qys->sec_stage_approve == '3'){
                            echo "<b style='color:orange;'>Recheck</b>";
                            }
                            if($qys->sec_stage_approve == '0'){
                            echo "<b style='color:orange;'>Pending</b>";
                            }
                            if( $qys->sec_stage_approve == '2'){
                            echo "<b style='color:orange;'>Pending</b>";
                            }
                            if($qys->sec_stage_approve == '6'){
                            echo "<b style='color:red;'>Rejected </b>";
                            }
                            if($qys->sec_stage_approve == '4'){
                            echo "<b style='color:blue;'>Hold </b>";
                            }
                        }else{
                            if(isset($_GET['page'])){
                            //     echo "<b style='color:orange;'>Pending</b>";
                            // }else{
                                echo "<b style='color:blue;'>Not Initiated</b>"; 
                            } 
                        }
                    ?>
                </td>
            </tr>

            <!-- SUB BILLING -->
            <tr>
                <td colspan="12">
                    <table border="1" width="100%" style="border-collapse: collapse;">
                        <tr>
                            <th colspan="2">Sub BMS:</th>
                            <th colspan="2">Alias:</th>
                            <th colspan="2">Material:</th>
                            <th colspan="2">HSN Code::</th>
                            <th colspan="2">UOM:</th>
                            <th colspan="4">Status:</th>
                        </tr>

                        <?php
                        $sub_bms = mysqli_query($con,"SELECT sb.*, pm.material_name
                            FROM `prj_sub_bms` sb
                            LEFT JOIN `prj_material` pm ON pm.id = sb.material_id
                            WHERE sb.main_bms_id = $row->id AND sb.bms_type = 'Supply'");
                            while($ftch_bms = mysqli_fetch_object($sub_bms)){
                                $count = mysqli_num_rows($sub_bms);

                                if($count>0){
                                ?>
                                    <tr>
                                        <td  colspan="2"><?php echo $ftch_bms->sub_bms; ?></td>
                                        <td  colspan="2"><?php echo $ftch_bms->alias_name; ?></td>
                                        <td colspan="2"><?php echo !empty($ftch_bms->material_name) ? htmlspecialchars($ftch_bms->material_name, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                                        <td  colspan="2"><?php echo $ftch_bms->code; ?></td>
                                        <td  colspan="2"><?php echo $ftch_bms->uom; ?></td>
                                        <td  colspan="4"> 
                                            <?php 
                                                if($ftch_bms->sec_stage_approve == '1'){
                                                    echo "<b style='color:green;'>Approved</b>";
                                                }
                                                if($ftch_bms->sec_stage_approve == '3'){
                                                    echo "<b style='color:orange;'>Recheck</b>";
                                                }
                                                if($ftch_bms->sec_stage_approve == '0'){
                                                    echo "<b style='color:orange;'>Pending</b>";
                                                }
                                                if( $ftch_bms->sec_stage_approve == '2'){
                                                    echo "<b style='color:orange;'>Pending</b>";
                                                }
                                                if($ftch_bms->sec_stage_approve == '4'){
                                                    echo "<b style='color:blue;'>Hold </b>";
                                                }
                                                if( $ftch_bms->sec_stage_approve == '6'){
                                                    echo "<b style='color:red;'>Rejected </b>";
                                                }
                                                }else{
                                                    if(isset($_GET['page'])){
                                                        echo "<b style='color:orange;'>Pending</b>";
                                                    }else{
                                                        echo "<b style='color:blue;'>Not Initiated</b>"; 
                                                    }   
                                                } 
                                            ?>
                                        </td>
                                    </tr>
                                <?php 
                            } 
                        ?>
                    </table>
                </td>
            </tr>

        <?php } ?>
        <tr>
            <td colspan="12"><b>Work :</b></td>
        </tr>

        <tr>
            <th colspan="1">Sl</th>
            <th colspan="2">Billing Milestone</th>
            <th colspan="2">Description</th>
            <th colspan="2">Alias</th>
            <th colspan="2">SAC Code</th>
            <th colspan="1">UOM</th>
            <th colspan="2">Status</th>
        </tr>

        <?php
       
        $sql = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow x LEFT JOIN prj_bms_work_mstr y ON y.unique_id = x.unique_id WHERE x.`status`='1' AND x.`id` = $id");
            $sqlsuppl = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow x LEFT JOIN prj_bms_supply_mstr y ON y.unique_id = x.unique_id WHERE x.`status`='1' AND x.`id` = $id");

        $i = 1;
        while($row = mysqli_fetch_object($sql)){
            ?>

            <tr>
                <td colspan="1" class="text-center"><?php echo $i++; ?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_work;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_work_desc;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_work_alias;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_work_ssc;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_work_uom;?></td>
                <td colspan="2" class="text-center">
                    <?php 
                        $sub_bms = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE main_bms_id = $row->id AND bms_type = 'Work' ORDER BY id DESC limit 1");
                        $qys = mysqli_fetch_object($sub_bms);
                        $count = mysqli_num_rows($sub_bms);

                        if ($count > 0) {
                            if( $qys->sec_stage_approve == '1')
                            {
                            echo "<b style='color:green;'>Approved</b>";
                            }
                            if($qys->sec_stage_approve == '3'){
                            echo "<b style='color:orange;'>Recheck</b>";
                            }
                            if($qys->sec_stage_approve == '0'){
                            echo "<b style='color:orange;'>Pending</b>";
                            }
                            if( $qys->sec_stage_approve == '2'){
                            echo "<b style='color:orange;'>Pending</b>";
                            }
                            if($qys->sec_stage_approve == '6'){
                            echo "<b style='color:red;'>Rejected </b>";
                            }
                            if($qys->sec_stage_approve == '4'){
                            echo "<b style='color:blue;'>Hold </b>";
                            }
                        } else {
                            if(isset($_GET['page'])){
                            //     echo "<b style='color:orange;'>Pending</b>";
                            // }else{
                                echo "<b style='color:blue;'>Not Initiated</b>"; 
                            } 
                        }
                    ?>
                </td>
            </tr>

            <!-- SUB BILLING -->
            <tr>
                <td colspan="12">
                    <table border="1" width="100%" style="border-collapse: collapse;">
                        <tr>
                            <th colspan="2">Sub BMS</th>
                            <th colspan="2">Alias</th>
                            <th colspan="2">Material</th>
                            <th colspan="2">HSN Code</th>
                            <th colspan="2">UOM</th>
                            <th colspan="4">Status</th>
                        </tr>

                        <?php
                           $sub_bms = mysqli_query($con, "SELECT sb.*, pm.material_name
                               FROM `prj_sub_bms` sb
                               LEFT JOIN `prj_material` pm ON pm.id = sb.material_id
                               WHERE sb.main_bms_id = $row->id AND sb.bms_type = 'Work' AND sb.project_id='$pride'");
                                                            
                            while ($ftch_bms = mysqli_fetch_object($sub_bms)) {
                                $count = mysqli_num_rows($sub_bms);
                                if ($count > 0) {
                                    ?>
                                        <tr>
                                            <td><?php echo $ftch_bms->sub_bms; ?></td>
                                            <td><?php echo $ftch_bms->alias_name; ?></td>
                                            <td colspan="2"><?php echo !empty($ftch_bms->material_name) ? htmlspecialchars($ftch_bms->material_name, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                                            <td><?php echo $ftch_bms->code; ?></td>
                                            <td><?php echo $ftch_bms->uom; ?></td>
                                            <td>
                                                <?php
                                                    if($ftch_bms->sec_stage_approve == '1'){
                                                        echo "<b style='color:green;'>Approved</b>";
                                                    }
                                                    if($ftch_bms->sec_stage_approve == '3'){
                                                        echo "<b style='color:orange;'>Recheck</b>";
                                                    }
                                                    if($ftch_bms->sec_stage_approve == '0'){
                                                        echo "<b style='color:orange;'>Pending</b>";
                                                    }
                                                    if( $ftch_bms->sec_stage_approve == '2'){
                                                        echo "<b style='color:orange;'>Pending</b>";
                                                    }
                                                    if($ftch_bms->sec_stage_approve == '4'){
                                                        echo "<b style='color:blue;'>Hold </b>";
                                                    }
                                                    if( $ftch_bms->sec_stage_approve == '6'){
                                                        echo "<b style='color:red;'>Rejected </b>";
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php
                                } else {
                                    if(isset($_GET['page'])){
                                        echo "<b style='color:orange;'>Pending</b>";
                                    }else{
                                        echo "<b style='color:blue;'>Not Initiated</b>"; 
                                    } 
                                }
                            }
                        ?>
                    </table>
                </td>
            </tr>

        <?php } ?>
        <tr>
            <td colspan="12">
                <?php
                $resultapp = mysqli_query($con,"SELECT * FROM `prj_subbms_aprrove`  WHERE prjmp_id = '$main_id' ORDER BY id DESC");
                if($resultapp->num_rows > 0){
                    ?>
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="12" >Approved Trail</th></tr>
                            <tr class="bg-dark">
                                <th class="text-center" colspan="1">Sl.NO</th>
                                <th class="text-center" colspan="2">Status</th>
                                <th class="text-center" colspan="3">Approved By</th>
                                <th class="text-center" colspan="2">IP Address</th>
                                <th class="text-center" colspan="2">Action Date & Time</th>
                                <th class="text-center" colspan="2">Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1; 
                            while ($row = mysqli_fetch_object($resultapp)) {
                                $approve_date = date('d-m-Y H:i:s', strtotime($row->approve_date));
                                $emp_name =  getAllemployeedetails($con, $row->approve_by);
                                $remarks      = $row->remark;
                                $message_all  = $row->dtlmsg;
                                ?>
                                <tr>
                                    <td colspan="1">><?php echo $i; ?></td>
                                    <td colspan="2"><?php echo $remarks;?></td>
                                    <td colspan="3"><?php echo $emp_name;?></td>
                                    <td colspan="2"><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                    <td colspan="2"><?php echo $approve_date?></td>
                                    <td colspan="2"><?php echo $message_all; ?></td>
                                    
                                    
                                </tr>
                                <?php
                                $i++;
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                }
                ?>
            </td>
        </tr>
    </table>




             