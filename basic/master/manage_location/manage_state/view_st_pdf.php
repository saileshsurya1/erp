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
                <h2 colspan="16" align="center" style="font-size: 14px;">State Details</h2>
            </div>');
    $mpdf->setFooter('{PAGENO}');
    $id = $_GET['st']; 
   
    $query = mysqli_query($con,"SELECT * FROM prj_state WHERE id = '$id'");

    $fetch = mysqli_fetch_object($query);
    $main_id = $fetch->id;
    $unq_id = $fetch->unique_id;
    $st_nm = $fetch->sname;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
    
?>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">State Name  </span>: <?php echo $st_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Unique Id</span>: <?php echo $unq_id; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created By</span>: <?php echo $created_bynm; ?></td>
            
        </tr> 
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>
            <td colspan="4"></td>
            <td colspan="4"></td>
        </tr> 
    </table>
    <div class="col-lg-12">
        <?php
        $resultapp = mysqli_query($con,"SELECT * FROM `prj_state_history_details`   WHERE parent_id = '$id' ORDER BY id DESC ");
        if($resultapp->num_rows > 0){
            ?>
            <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr><th colspan="12" style="text-align: center;">Approved Trail</th></tr>
                    <tr class="bg-dark">
                        <th>Sl.NO</th>
                        <th>Status</th>
                        <th>Approved By</th>
                        <th>IP Address</th>
                        <th>Action Date</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1; 
                    while ($row = mysqli_fetch_object($resultapp)) {
                        $approve_date = date('d-m-Y h:i:s', strtotime($row->created_at));
                        $emp_name =  getAllemployeedetails($con, $row->created_by);
                        $remarks      = $row->remark;
                        $message_all  = $row->message;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $remarks;?></td>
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

    $mpdf->Output('View state details.pdf', 'D');
?>

