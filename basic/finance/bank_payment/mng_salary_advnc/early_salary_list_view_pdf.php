<?php

ob_start();
session_start();

require_once('../../../auth.php');
require_once('../../../config.php');
require_once('payfunction.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);


require_once __DIR__ . '/../../../mpdf/vendor/autoload.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {



    // $query = isset($_POST['query']) ? $_POST['query'] : '';

    // if (empty($query)) {
    //     echo "No data found.";
    //     exit;
    // }
 $sessionid            = $_SESSION['ERP_SESS_ID'];
        $fromDate             = isset($_POST['fromDate']) ? $_POST['fromDate'] : '';
        $toDate               = isset($_POST['toDate']) ? $_POST['toDate'] : '';
        $Processed_by         = isset($_POST['Processed_by']) ? $_POST['Processed_by'] : '';
        $request_id           = isset($_POST['request_id']) ? $_POST['request_id'] : '';
        $organisation         = isset($_POST['organisation']) ? $_POST['organisation'] : '';
        $project              = isset($_POST['project']) ? $_POST['project'] : '';
        $subproject           = isset($_POST['subproject']) ? $_POST['subproject'] : '';
        $joining_date         = isset($_POST['joining_date']) ? $_POST['joining_date'] : '';
        $department           = isset($_POST['department']) ? $_POST['department'] : '';
        $location             = isset($_POST['location']) ? $_POST['location'] : '';
        $status               = isset($_POST['status']) ? $_POST['status'] : '';
        $query                = isset($_POST['query']) ? $_POST['query'] : '';
        $search_input_all     = isset($_POST['search_input_all']) ? trim($_POST['search_input_all']) : '';

        if ($fromDate != '' && $toDate != '') {
            $query .= " AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' ";
        }

        if ($Processed_by != '') {
            $query .= " AND x.fullname_id = '$Processed_by' ";
        }

        if ($request_id != '') {
            $query .= " AND x.early_sal_req_id = '$request_id' ";
        }

        if ($joining_date != '') {
            $query .= " AND x.doj = '$joining_date' ";
        }

        if ($organisation != '') {
            $query .= " AND x.org_id = '$organisation' ";
        }

        if ($project != '') {
            $query .= " AND x.prj_id = '$project' ";
        }

        if ($subproject != '') {
            $query .= " AND x.subj_id = '$subproject' ";
        }


        if ($search_input_all != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            $is_datetime = false;

            foreach ($possible_formats as $format) {
                $dateObj = DateTime::createFromFormat($format, $search_input_all);

                if ($dateObj !== false) {
                    if (strpos($format, 'H') !== false) {
                        $search_dt = $dateObj->format('Y-m-d H:i:s');
                        $query .= " AND (x.created_on = '$search_dt' OR x.doj = '$search_dt')";
                        $is_datetime = true;
                    } else {
                        $search_dt = $dateObj->format('Y-m-d');
                        $query .= " AND (DATE(x.created_on) = '$search_dt' OR DATE(x.doj) = '$search_dt')";
                        $is_date = true;
                    }
                    break;
                }
            }

            if (!$is_date) {
                $query .= " AND (
                                x.fullname_id LIKE '%$search_input_all%' OR
                                x.early_sal_req_id LIKE '%$search_input_all%' OR
                                x.doj LIKE '%$search_input_all%' OR
                                y.fullname LIKE '%$search_input_all%' OR
                                l.organisation LIKE '%$search_input_all%' OR
                                p.pname LIKE '%$search_input_all%' OR
                                sp.spname LIKE '%$search_input_all%' OR
                                x.created_on LIKE '%$search_input_all%' OR
                                z.lname LIKE '%$search_input_all%' OR
                                x.salary LIKE '%$search_input_all%' OR
                                x.esal_amount LIKE '%$search_input_all%'
                            )";
            }
        }
    $query .= " ORDER BY x.id DESC";


    $result = mysqli_query($con, $query);

    if (!$result) {
        echo "Query Error: " . mysqli_error($con);
        exit;
    }



    ?>

    <div id="page_print">

        <div id="print_header"></div>

        <div id="print_body">

            <div class="full_page">

                <table border="1" style="
                           border-collapse: collapse;
                           width: 100%;
                           font-family: Arial;
                           font-size: 9px;
                       ">

                    <thead>

                        <tr>

                            <th class="text-center">
                                SL.NO
                            </th>

                            <th class="text-center">
                                Organisation Name
                            </th>

                            <th class="text-center">
                                Request No
                            </th>

                            <th class="text-center">
                                Request By
                            </th>

                            <th class="text-center">
                                Request Date
                            </th>

                            <th class="text-center">
                                Request To
                            </th>

                            <th class="text-center">
                                Project Name
                            </th>

                            <th class="text-center">
                                Sub Project
                            </th>

                            <th class="text-center">
                                Salary
                            </th>

                            <th class="text-center">
                                Request Amount
                            </th>

                            <th class="text-center">
                                Payment Amount<br>
                                (Total Amount)
                            </th>

                            <th class="text-center">
                                Beneficiary Name
                            </th>

                            <th class="text-center">
                                Beneficiary Account
                            </th>

                            <th class="text-center">
                                Beneficiary Bank
                            </th>

                            <th class="text-center">
                                Bank Branch
                            </th>

                            <th class="text-center">
                                Beneficiary Sub Type
                            </th>

                            <th class="text-center">
                                Beneficiary Code
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php

                        $i = 1;


                        if (mysqli_num_rows($result) > 0) {

                            while ($fetch = mysqli_fetch_object($result)) {



                                $emp_id = $fetch->fullname_id;

                                $bene_id = $fetch->fullname_id;


                                $emp_name = getAllemployeedetails(
                                    $con,
                                    $emp_id
                                );



                                $early_sal_req = $fetch->early_sal_req_id;




                                $created_on = !empty($fetch->created_on)
                                    ? date(
                                        'd-m-Y H:i:s',
                                        strtotime($fetch->created_on)
                                    )
                                    : '00-00-0000 00:00:00';




                                $doj = !empty($fetch->doj)
                                    ? date(
                                        'd-m-Y',
                                        strtotime($fetch->doj)
                                    )
                                    : '00-00-0000';


                                $organization_name = !empty($fetch->organisation)
                                    ? $fetch->organisation
                                    : "N/A";



                                $esadv_id = !empty($fetch->esadv_id)
                                    ? $fetch->esadv_id
                                    : "N/A";




                                $project_name = !empty($fetch->pname)
                                    ? $fetch->pname
                                    : "N/A";




                                $subproject_name = !empty($fetch->spname)
                                    ? $fetch->spname
                                    : "N/A";



                                $department = !empty($fetch->dept_name)
                                    ? $fetch->dept_name
                                    : "N/A";



                                $location = !empty($fetch->lname)
                                    ? $fetch->lname
                                    : "N/A";



                                $salary = $fetch->salary;



                                $req_amount = $fetch->esal_amount;




                                $app_amnt_query = "
                                SELECT esalapproved_amount
                                FROM hr_earlysalary_emi_details
                                WHERE early_sal_req_id = '$early_sal_req'
                                LIMIT 1
                            ";


                                $app_amnt_result = mysqli_query(
                                    $con,
                                    $app_amnt_query
                                );


                                $approve_amount = 0;


                                if ($app_amnt_result) {

                                    $app_amnt = mysqli_fetch_object(
                                        $app_amnt_result
                                    );


                                    if ($app_amnt) {

                                        $approve_amount =
                                            $app_amnt->esalapproved_amount;

                                    }
                                }



                                if (!empty($req_amount)) {

                                    $request_amount = $req_amount;

                                } else {

                                    $request_amount = $approve_amount;

                                }



                                $benedeatils = getBeneficiaryDetails(
                                    $con,
                                    $bene_id,
                                    "mstr_emp"
                                );

                                if (
                                    isset($benedeatils->account_no) &&
                                    !empty($benedeatils->account_no)
                                ) {

                                    $bene_account_no =
                                        $benedeatils->account_no;

                                } else {

                                    $bene_account_no =
                                        'Not Available';

                                }


                                if (
                                    isset($benedeatils->banknm) &&
                                    !empty($benedeatils->banknm)
                                ) {

                                    $bene_bankname =
                                        $benedeatils->banknm;

                                } else {

                                    $bene_bankname =
                                        'Not Available';

                                }


                                if (
                                    isset($benedeatils->branchnam) &&
                                    !empty($benedeatils->branchnam)
                                ) {

                                    $bene_branchname =
                                        $benedeatils->branchnam;

                                } else {

                                    $bene_branchname =
                                        'Not Available';

                                }



                                if (
                                    isset($benedeatils->domtic_ifsc) &&
                                    !empty($benedeatils->domtic_ifsc)
                                ) {

                                    $bene_ifsccode =
                                        $benedeatils->domtic_ifsc;

                                } else {

                                    $bene_ifsccode =
                                        'Not Available';

                                }


                                $bene_subtyname = 'Not Available';


                                if (
                                    isset($benedeatils->subtype) &&
                                    !empty($benedeatils->subtype)
                                ) {

                                    $bene_subtyname = getDtls(
                                        $con,
                                        'subtypenm',
                                        'fin_grouping_subtype',
                                        'id',
                                        $benedeatils->subtype
                                    );


                                    if (empty($bene_subtyname)) {

                                        $bene_subtyname =
                                            'Not Available';

                                    }
                                }



                                $benificiary_name =
                                    getBeneficiaryName(
                                        $con,
                                        $benedeatils
                                    );


                                if (empty($benificiary_name)) {

                                    $benificiary_name =
                                        'Not Available';

                                }



                                ?>

                                <tr>

                                    <td>
                                        <?= $i ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $organization_name
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $esadv_id
                                        ) ?>

                                        <span style="color:red;">
                                            (
                                            <?= htmlspecialchars(
                                                $early_sal_req
                                            ) ?>
                                            )
                                        </span>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $emp_name
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $created_on
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $emp_name
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $project_name
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $subproject_name
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $salary
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $req_amount
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $approve_amount
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $benificiary_name
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $bene_account_no
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $bene_bankname
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $bene_branchname
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $bene_subtyname
                                        ) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars(
                                            $bene_ifsccode
                                        ) ?>
                                    </td>

                                </tr>

                                <?php

                                $i++;

                            }

                        } else {

                            ?>

                            <tr>

                                <td colspan="17" style="text-align:center;">
                                    No Records Found
                                </td>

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



    $stylesheet = '

        <style>

            @page {
                margin: 10mm;
            }

            body {
                font-family: Arial, sans-serif;
                font-size: 9px;
            }

            table {
                border-collapse: collapse;
                width: 100%;
            }

            th {
                background-color: #bce8f1;
                font-weight: bold;
                text-align: center;
                vertical-align: middle;
            }

            th,
            td {
                border: 1px solid #000;
                padding: 4px;
            }

            td {
                vertical-align: top;
            }

        </style>

    ';



    $mpdf = new \Mpdf\Mpdf([

        'mode' => 'c',

        'format' => 'A4',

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

        <div style="
            text-align:center;
            font-size:14px;
            font-weight:bold;
            padding-bottom:5px;
        ">

            Early Salary Advance

        </div>

    ');


    $mpdf->SetHTMLFooter('

        <div style="
            text-align:center;
            font-size:9px;
        ">

            Page {PAGENO}

        </div>

    ');



    $mpdf->WriteHTML(
        $stylesheet,
        \Mpdf\HTMLParserMode::HEADER_CSS
    );


    $mpdf->WriteHTML(
        $html,
        \Mpdf\HTMLParserMode::HTML_BODY
    );



    $mpdf->Output(
        'Salary_Advance_List.pdf',
        \Mpdf\Output\Destination::DOWNLOAD
    );


    exit;
}

?>