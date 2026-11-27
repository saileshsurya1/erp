<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once("../../../mpdf/mpdf/vendor/autoload.php");
    include_once('../../../approvalmatrixfunction.php');

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c', 
        'format' => 'A4', // Note: Make sure your layout targeting '7' uses a valid string format like 'A4'
        'default_font_size' => 15, 
        'default_font' => 'Arial',
        'margin_left' => 15, 
        'margin_right' => 15, 
        'margin_top' => 16, 
        'margin_bottom' => 16, 
        'margin_header' => 9, 
        'margin_footer' => 9, 
        'orientation' => 'P'
    ]);
    $mpdf->SetHTMLHeader('
            <div style="text-align: center; ">
                <h2 colspan="16" align="center" style="font-size: 14px;"> View Village Details</h2>
            </div>');
    $mpdf->setFooter('{PAGENO}');
    $id = $_GET['vlg']; 
   
    $query = mysqli_query($con,"SELECT x.*,y.sname,z.distname,b.blockname,g.gpname FROM prj_village x LEFT JOIN prj_gpanchayat g ON g.id = x.gid LEFT JOIN prj_block b ON b.id = x.bid LEFT JOIN prj_state y ON y.id = x.sid LEFT JOIN prj_district z ON z.id = x.did WHERE x.id = '$id'");

    $fetch = mysqli_fetch_object($query);
    $main_id = $fetch->id;
    $unq_id = $fetch->unique_id;
    $org_id = $fetch->org_id;
    $prj_id = $fetch->prj_id;
    $sprj_id = $fetch->sprj_id;
    $st_nm = $fetch->sname;
    $dist_nm = $fetch->distname;
    $blk_nm = $fetch->blockname;
    $gp_nm = $fetch->gpname;
    $vlg_nm = $fetch->villagename;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
    
?>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">State Name  </span>: <?php echo $st_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">District Name</span>: <?php echo $dist_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Block Name</span>: <?php echo $blk_nm; ?></td>
        </tr> 
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Gramapanchayat Name</span>: <?php echo $gp_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Village Name</span>: <?php echo $vlg_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Unique Id</span>: <?php echo $unq_id; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Created By</span>: <?php echo $created_bynm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>
            <td colspan="4"></td>
        </tr> 
    </table>
    <div class="col-lg-12">
        <?php
        $resultapp = mysqli_query($con,"SELECT * FROM `prj_village_history_details` WHERE parent_id = '$id' ORDER BY id DESC ");
        if($resultapp->num_rows > 0){
            ?>
            <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr><th colspan="12" style="text-align: center;">Approved Trail</th></tr>
                    <tr class="bg-dark">
                        <th colspan="2">Sl.NO</th>
                        <th colspan="2">Status</th>
                        <th colspan="2">Approved By</th>
                        <th colspan="2">IP Address</th>
                        <th colspan="2">Action Date</th>
                        <th colspan="2">Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1; 
                    while ($row = mysqli_fetch_object($resultapp)) {
                        $approve_date = date('d-m-Y H:i:s', strtotime($row->created_at));
                        $emp_name =  getAllemployeedetails($con, $row->created_by);
                        $remarks      = $row->remark;
                        $message_all  = $row->message;
                        ?>
                        <tr>
                            <td colspan="2"><?php echo $i; ?></td>
                            <td colspan="2"><?php echo $remarks;?></td>
                            <td colspan="2"><?php echo $emp_name;?></td>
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
    </div>
    

    
<?php  
$content = ob_get_contents();
    ob_end_clean();
    $customCss = '
        table {
            border-collapse: collapse;
            font-family: Arial;
        }
        table, th, td {
            border: 1px solid black;
        }
        table td, table th {
            font-size: 11px;
            padding: 4px;
        }
    ';

    $mpdf->WriteHTML($customCss, 1);
    $mpdf->WriteHTML($content, 2);

    $mpdf->Output('View village details.pdf', 'D');
?>

