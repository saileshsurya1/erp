<?php
ob_start();
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once "../../../../erp_reports/all_activity/function.php";
//include("../../../../mpdf/mpdf/mpdf.php");
require_once '../../mpdf/autoload.php';
$mpdf = new \Mpdf\Mpdf();

$id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id)) {
    die('No Order ID provided');
}

// $mpdf = new mPDF(
//     'c',
//     '',
//     9,
//     'Calibri',
//     15, 15, 16, 16, 9, 9,
//     'P'
// );

$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center">Material Credit Limit Details</h2>
        </div>');

$mpdf->SetHTMLFooter('
<div style="text-align:center;">
    Page {PAGENO} of {nbpg}
</div>
');

$allqry = mysqli_query($con,"SELECT x.*, y.fullname FROM invt_mtrl_crdlmt x INNER JOIN mstr_emp y ON x.created_by = y.id WHERE x.id = '$id'");
$ftcallq = mysqli_fetch_object($allqry);

$existing_materials = [];
$mtrl_sel = mysqli_query($con, "SELECT a.*, b.material_name, b.hsn_code, b.uom 
                                FROM invt_mtrl_crdlmt_mtrl a 
                                JOIN prj_material b ON a.mtrl_name = b.id 
                                WHERE a.par_id = '$id'");
while ($row = mysqli_fetch_object($mtrl_sel)) {
    $existing_materials[] = $row;
}
?>

<html>
    <head>
        <style>
            body { font-family: Calibri; font-size: 11px; }
            table { width:100%; border-collapse: collapse; margin-bottom: 15px; }
            th, td { border:1px solid #000; padding:6px; text-align:left; }
            th { background:#f2f2f2; }
            h3 { margin-bottom:6px; }
        </style>
    </head>
    <body>
        <table>
            <tr style="background:#f5f5f5;">
                <th>Request Number</th>
                <th>Date</th>        
                <th>Created By</th>      
                <th>Created On</th>  
            </tr>
            <tr>
                <td><?php echo $ftcallq->req_no; ?></td>
                <td>
                    <?php $req_dt =  $ftcallq->created_on;
                        $req_dts = date('d-m-Y', strtotime($req_dt));
                        echo $req_dts;
                    ?>
                </td>
                <td>
                    <?php 
                        $emp_host = $ftcallq->created_by;
                        $emp_name = getAllemployeedetails($con, $emp_host); 
                        echo $emp_name
                    ?>
                </td>
                <td>
                    <?php $dt =  $ftcallq->created_on;
                        $dts = date('d-m-Y H:i:s', strtotime($dt));
                        echo $dts;
                    ?>
                </td>
            </tr>
        </table>

        <h3 align="center">Material Details</h3>
        <table>
            <tr style="background:#f5f5f5;">
                <th>Material Name</th>
                <th>HSN Code</th>
                <th>UOM</th>
                <th>Minimum</th>
                <th>Maximum</th>
                <th>Stock Availability Planing</th>
            </tr>
            <?php if(!empty($existing_materials)): ?>
                <?php foreach($existing_materials as $mtrl): ?>
                    <tr>
                        <td><?php echo $mtrl->material_name; ?></td>
                        <td><?php echo $mtrl->hsn_code; ?></td>
                        <td><?php echo $mtrl->uom; ?></td>
                        <td><?php echo $mtrl->min; ?></td>
                        <td><?php echo $mtrl->max; ?></td>
                        <td><?php echo $mtrl->sap; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
        <?php
            $sql3 = mysqli_query($con,"SELECT invt_mtrl_crdlmt_hist.* FROM invt_mtrl_crdlmt_hist WHERE invt_mtrl_crdlmt_hist.par_id = '$id' ORDER BY id DESC");
        ?>
        <h3 align="center">Project Credit Limit Action Trail</h3>
        <table>
            <tr style="background:#f5f5f5;">
                <th>Sl No</th>
                <th>Status</th>
                <th>Approval Action By</th>
                <th>Date</th>
                <th>Messgae</th>
                <th>IP address</th>
            </tr>
            <?php
            $i = 0;
            if (mysqli_num_rows($sql3) > 0) {
            while($fetchtq = mysqli_fetch_object($sql3)){ $i++;
                $crt_at = $fetchtq->created_on;
                $crt_ats = date("d-m-Y H:i:s", strtotime($crt_at));
                $approve_prsn = getAllemployeedetails($con,$fetchtq->created_by);
                $stat = $fetchtq->remark;
            ?><tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $stat; ?></td>
                <td><?php echo $approve_prsn; ?></td>
                <td><?php echo $crt_ats; ?></td>
                <td><?php echo $fetchtq->dtl_msg; ?></td>
                <td><?php echo $fetchtq->ip_address; ?></td>
            </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="6" align="center">No Records Found</td>
                </tr>
            <?php } ?>
        </table>
    </body>
</html>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output("Material_Credit_Limit_Approval_Details.pdf", "D");
exit;
?>