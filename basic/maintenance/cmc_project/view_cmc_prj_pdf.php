<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once("../../mpdf/mpdf/mpdf.php");
    include_once('../../approvalmatrixfunction.php');

    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
            <div style="text-align: center; font-weight: 600;">
                <h2 colspan="16" align="center"> CMC Project Details</h2>
            </div>');
    $mpdf->setFooter('{PAGENO}');
    $id = $_GET['cmcprj']; 
   
    $query = mysqli_query($con,"SELECT x.id,x.organisation,x.project_id,x.subprj_id,x.sid,SUM(y.qty) AS total_qty,x.start_date,x.present_date,x.create_by,x.approval_by,x.apval_status,x.apval_stage,p.pname,sp.spname,o.organisation AS org_nm,ps.sname FROM main_cmc_prj x LEFT JOIN main_prj_add y ON y.cmprj_id = x.id LEFT JOIN prj_organisation o ON o.id = x.organisation LEFT JOIN prj_project p ON p.id = x.project_id LEFT JOIN prj_subproject sp ON sp.id = x.subprj_id LEFT JOIN prj_state ps ON ps.id = x.sid WHERE x.id ='$id'");

    $fetch = mysqli_fetch_object($query);
    $main_id = $fetch->id;
    $proj_id = $fetch->project_id;
    $sproj_id = $fetch->subprj_id;
    $org_nm = $fetch->org_nm;
    $prj_nm = $fetch->pname;
    $sprj_nm = $fetch->spname;
    $state_nm = $fetch->sname;
    $qty = $fetch->total_qty;
    $created_by = $fetch->create_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->present_date));
    $start_dt = date('d-m-Y ', strtotime($fetch->start_date));
    
?>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Organisation Name  </span>: <?php echo $org_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Project Name</span>: <?php echo $prj_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Subproject Name </span>:<?php echo $sprj_nm; ?></td>
        </tr>        
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">State Name  </span>: <?php echo $state_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Quantity </span> : <?php echo $qty; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Start date</span>: <?php echo $start_dt; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Created By</span>: <?php echo $created_bynm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>
            <td colspan="4"></td>
        </tr>
    </table>
    <div class="col-lg-12">
        <div class="table-responsive">
            <table border="1" cellpadding="5" cellspacing="5" width="100%" style="border-collapse: collapse; font-family: Arial; text-align:center;">
                <thead>
                    <tr>
                        <th>District Name</th>
                        <th>Block Name</th>
                        <th>Gramapanchayat Name</th>
                        <th>Village Name</th>
                        <th>Habitat Name</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT mp.habitatname,mp.qty,pd.distname,pb.blockname,pg.gpname,pv.villagename FROM main_prj_add mp LEFT JOIN prj_district pd ON pd.id = mp.did LEFT JOIN prj_block pb ON pb.id = mp.bid LEFT JOIN prj_gpanchayat pg ON pg.id = mp.gid LEFT JOIN prj_village pv ON pv.id = mp.vid LEFT JOIN main_cmc_prj mc ON mc.id = mp.cmprj_id  WHERE mp.cmprj_id ='$id'";
                        $sql_rlt = mysqli_query($con,$sql);
                        if ($sql_rlt->num_rows > 0) {
                            while ($rownm = mysqli_fetch_object($sql_rlt)) {
                                $dist_nm = $rownm->distname;
                                $blk_nm = $rownm->blockname;
                                $gp_nm = $rownm->gpname;
                                $vill_nm = $rownm->villagename;
                                $habit_nm = $rownm->habitatname;
                                $qty = $rownm->qty;
                                ?>
                                    <tr>
                                        <td><?php echo $dist_nm ;?></td>
                                        <td><?php echo $blk_nm ;?></td>
                                        <td><?php echo $gp_nm ;?></td>
                                        <td><?php echo $vill_nm ;?></td>
                                        <td><?php echo $habit_nm ;?></td>
                                        <td><?php echo $qty ;?></td>
                                    </tr>
                                <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-12">
        <?php
        $resultapp = mysqli_query($con,"SELECT a.remarks,a.ip_address,a.approve_date,a.dtlmsg,a.approve_by FROM `main_cmc_approval`a WHERE a.prjm_id = '$id' ORDER BY a.id DESC");
        if($resultapp->num_rows > 0){
            ?>
            <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr><th colspan="6" style="text-align: center;">Approved Trail</th></tr>
                    <tr class="bg-dark">
                        <th>Sl.NO</th>
                        <th>Status</th>
                        <th>Approved By</th>
                        <th>IP Address</th>
                        <th>Approved Date</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1; 
                    while ($row = mysqli_fetch_object($resultapp)) {
                        $approve_date = date('d-m-Y h:i:s', strtotime($row->approve_date));
                        $emp_name =  getAllemployeedetails($con, $row->approve_by);
                        $remark_stat      = $row->remarks;
                        $message_all  = $row->dtlmsg;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $remark_stat;?></td>
                            <td><?php echo $emp_name;?></td>
                            <td><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                            <td><?php echo $approve_date?></td>
                            <td><?php echo $message_all; ?></td>
                            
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
    </div>
    

    
<?php  
$content = ob_get_contents();
    ob_end_clean();
    $customCss = '
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        .table td, .table th {
            font-size: 11px;
        }
        .bordn {
            border-bottom: none;
        }
    ';

    $mpdf->WriteHTML($customCss, 1);
    $mpdf->WriteHTML($content, 2);

    $mpdf->Output('View CMC Project.pdf', 'D');
?>

