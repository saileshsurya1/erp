<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once("../../../mpdf/mpdf/vendor/autoload.php");
    include_once('../../../approvalmatrixfunction.php');

    // $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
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
                <h4 colspan="16" align="center"> Tender Scoring Details</h4>
            </div>');
    $mpdf->setFooter('{PAGENO}');
    $id = $_GET['tend_score']; 
   
    $query = mysqli_query($con,"SELECT x.id,x.tender_score,x.created_by,x.created_on FROM mstr_tender_scoring x WHERE x.id = '$id'");

    $fetch = mysqli_fetch_object($query);
    $main_id = $fetch->id;
    $tender_score = $fetch->tender_score;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
    
?>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Tender Score</span>: <?php echo $tender_score; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created By</span>: <?php echo $created_bynm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>
        </tr>
    </table>
    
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

    $mpdf->Output('View Tender score details.pdf', 'D');
?>

