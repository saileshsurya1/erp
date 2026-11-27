<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];


    $mpdf = new mPDF('c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L');  // L - landscape, P - portrait

    //Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');
    ob_start();
?>

    <div id="page_print">
        <div id="print_header"></div>
            <div id="print_body">
            <div class="full_page">
                <h2 align="center">WITNESS TYPE</h2>
                <table border="1" align="center"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                    <tr bgcolor="#bce8f1;">
                        <th>Sl No</th>
                        <th>Witness Type</th>
                        <th>Comment Type</th>
                        <th>Created By</th>
                        <th>Created On</th>
                    </tr>

                    </thead>
                    <tbody>
                        <?php
                            if(isset($_GET['query'])){
                                $query = $_GET['query'];
                            }
                            
                                $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
                                $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';                       
                                $searchwitness_type = isset($_GET['searchwitness_type']) ? $_GET['searchwitness_type'] : '';
                                $search_comment = isset($_GET['search_comment']) ? $_GET['search_comment'] : '';
                                $creator = isset($_GET['creator']) ? $_GET['creator'] : '';
                                $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';
                
                                if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                                    $query .= " AND date(c.`created_on`) BETWEEN '$newfrmDate' AND '$newtoDate'";
                                } else if ($newfrmDate !== 'null') {
                                    $query .= " AND c.`created_on` LIKE '%$newfrmDate%'";
                                } else if ($newtoDate !== 'null') {
                                    $query .= " AND c.`created_on` LIKE '%$newtoDate%'";
                                }               
                                    
                                 else if ($searchwitness_type !== '') {
                                    $query .= " AND c.`witness_type`='$searchwitness_type'";
                                }                
                              
                                else if ($creator != '') {
                                    $query .= " AND c.`created_by`='$creator'";
                                }           
                        
                                else if ($search_input_all != '') {
                                    $query .= " AND (c.`id` LIKE '%" . $search_input_all . "%' OR c.`witness_type` LIKE '%" . $search_input_all . "%' OR c.`comment` LIKE '%" . $search_input_all . "%')";
                                }
                                
                                $sortby = " ORDER BY c.`id` ASC";
                                $query .= $sortby;
                                
                                $result = mysqli_query($con,$query);
                               $i=1;
                            while ($fetch = mysqli_fetch_object($result))
                            {
                            
                                //for data fetching...
                                 $empid = $fetch->created_by;
                                $witness_type = $fetch->witness_type;
                                $comment = $fetch->comment;
                                $emp_name = getAllemployeedetails($con, $fetch->created_by, true);
                                $created_on = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
                                    ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $witness_type; ?></td>
                                            <td><?php echo $comment; ?></td>
                                            <td><?php echo $emp_name; ?></td>
                                            <td><?php echo $created_on; ?></td>
                                        </tr>
                                <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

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
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('witness_type_report.pdf', 'D');
exit;
?>
