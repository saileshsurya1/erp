<?php

ob_start();

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/vendor/autoload.php');
include_once('other_function.php');


/*
|--------------------------------------------------------------------------
| MPDF CONFIGURATION
|--------------------------------------------------------------------------
*/

$mpdf = new \Mpdf\Mpdf([
    'mode'              => 'c',
    'format'            => 'A4',
    'default_font_size' => 11,
    'default_font'      => 'Arial',

    'margin_left'       => 10,
    'margin_right'      => 10,
    'margin_top'        => 20,
    'margin_bottom'     => 15,
    'margin_header'     => 5,
    'margin_footer'     => 8,

    'orientation'       => 'P'
]);


/*
|--------------------------------------------------------------------------
| GET VIEW ID
|--------------------------------------------------------------------------
*/

$id = isset($_GET['view_id'])
    ? trim($_GET['view_id'])
    : '';

if ($id === '') {
    die('Missing view_id parameter');
}


/*
|--------------------------------------------------------------------------
| SECURITY
|--------------------------------------------------------------------------
*/

$safe_id = mysqli_real_escape_string(
    $con,
    $id
);


$sql = "
    SELECT

        /* Main DD request */
        x.id AS all_pay_id,
        x.pay_request_id,
        x.payreq_dt,
        x.request_for,
        x.payreq_by_id,
        x.organisation_id,
        x.project_id AS main_project_id,
        x.sub_prj AS main_sub_project_id,
        x.pr_num,
        x.emergency_pay,
        x.payreq_status,
        x.bank_payment_sts,
        x.payment_status,

        /* Payment request DD */
        f.id AS dd_payment_id,
        f.payreq_id AS dd_payreq_id,
        f.created_on,
        f.dd_head,
        f.beneficiary_name,
        f.payable_branch,
        f.dd_accntno,
        f.dd_banknm,
        f.dd_bnkifsc,
        f.dd_ciforcrno,
        f.prj_value_amnt,
        f.prj_credit_lmt_amnt,
        f.prj_drCr_blnc_amnt,
        f.prj_inprcs_amnt,
        f.prj_blnc_amnt,
        f.amount,
        f.remark,
        f.attachment

    FROM fin_dd_pay_request x

    LEFT JOIN fin_payment_request_dd f
        ON f.payreq_id = x.pay_request_id

    WHERE x.id = '$safe_id'
      AND LOWER(x.request_for) = 'dd'

    LIMIT 1
";


$result = mysqli_query(
    $con,
    $sql
);


if (!$result) {
    die(
        'SQL Error: ' .
        mysqli_error($con)
    );
}


$fthpr = mysqli_fetch_object(
    $result
);


if (!$fthpr) {
    die(
        'No DD Payment Request Found for ID: ' .
        htmlspecialchars($id)
    );
}


/*
|--------------------------------------------------------------------------
| DATE FORMAT
|--------------------------------------------------------------------------
*/

$dateformat = getdateformat($con);


/*
|--------------------------------------------------------------------------
| REQUEST DATE
|--------------------------------------------------------------------------
*/

$reqdt = 'N/A';

if (
    !empty($fthpr->payreq_dt) &&
    $fthpr->payreq_dt !== '0000-00-00 00:00:00'
) {

    $reqdt = date(
        $dateformat,
        strtotime($fthpr->payreq_dt)
    );
}


/*
|--------------------------------------------------------------------------
| CREATED DATE
|--------------------------------------------------------------------------
*/

$createdon = 'N/A';

if (
    !empty($fthpr->created_on) &&
    $fthpr->created_on !== '0000-00-00 00:00:00'
) {

    $createdon = date(
        $dateformat . ' h:i:s A',
        strtotime($fthpr->created_on)
    );
}


/*
|--------------------------------------------------------------------------
| ORGANISATION
|--------------------------------------------------------------------------
*/

$org_name = 'Not Available';

if (!empty($fthpr->organisation_id)) {

    $org_name = getDtls(
        $con,
        'organisation',
        'prj_organisation',
        'id',
        $fthpr->organisation_id
    );

    if (empty($org_name)) {
        $org_name = 'Not Available';
    }
}


/*
|--------------------------------------------------------------------------
| PROJECT
|--------------------------------------------------------------------------
|
| IMPORTANT:
| Use x.project_id
|
|--------------------------------------------------------------------------
*/

$prj_name = 'Not Available';

if (!empty($fthpr->main_project_id)) {

    $prj_name = getDtls(
        $con,
        'pname',
        'prj_project',
        'id',
        $fthpr->main_project_id
    );

    if (empty($prj_name)) {
        $prj_name = 'Not Available';
    }
}


/*
|--------------------------------------------------------------------------
| SUB PROJECT
|--------------------------------------------------------------------------
|
| IMPORTANT:
| Use x.sub_prj
|
|--------------------------------------------------------------------------
*/

$subp_name = 'Not Available';

if (!empty($fthpr->main_sub_project_id)) {

    $subp_name = getDtls(
        $con,
        'spname',
        'prj_subproject',
        'id',
        $fthpr->main_sub_project_id
    );

    if (empty($subp_name)) {
        $subp_name = 'Not Available';
    }
}


/*
|--------------------------------------------------------------------------
| DD HEAD
|--------------------------------------------------------------------------
*/

$dd_head = 'Not Available';

if (!empty($fthpr->dd_head)) {

    $dd_head = getDtls(
        $con,
        'subtypenm',
        'fin_grouping_subtype',
        'id',
        $fthpr->dd_head
    );

    if (empty($dd_head)) {
        $dd_head = 'Not Available';
    }
}


/*
|--------------------------------------------------------------------------
| PAYMENT CREDIT TO
|--------------------------------------------------------------------------
*/

$pay_to = 'Not Available';

if (
    !empty($fthpr->dd_head) &&
    !empty($fthpr->beneficiary_name)
) {

    $pay_to = getpartynmFromotherhead(
        $con,
        $fthpr->dd_head,
        $fthpr->beneficiary_name
    );

    if (empty($pay_to)) {
        $pay_to = 'Not Available';
    }
}


/*
|--------------------------------------------------------------------------
| REQUEST BY
|--------------------------------------------------------------------------
*/

$req_by = 'Not Available';

if (!empty($fthpr->payreq_by_id)) {

    $req_by = getAllemployeedetails(
        $con,
        $fthpr->payreq_by_id
    );

    if (empty($req_by)) {
        $req_by = 'Not Available';
    }
}


/*
|--------------------------------------------------------------------------
| EMPLOYEE CODE
|--------------------------------------------------------------------------
*/

$emp_code = 'Not Available';

$empid_safe = mysqli_real_escape_string(
    $con,
    (string)$fthpr->payreq_by_id
);


$getempcodedtls = mysqli_query(
    $con,
    "
    SELECT
        x.employee_id AS empcode

    FROM hr_employee_service_register x

    INNER JOIN mstr_emp y
        ON x.emp_name = y.id

    WHERE x.ref_id = 0
      AND y.status = '1'
      AND y.id = '$empid_safe'

    UNION

    SELECT
        x.employee_id AS empcode

    FROM hr_employee_service_register x

    INNER JOIN mstr_emp y
        ON y.mstr_ref_id = x.ref_id

    WHERE x.ref_id <> 0
      AND y.status = '1'
      AND y.id = '$empid_safe'

    LIMIT 1
    "
);


if ($getempcodedtls) {

    $getempcode = mysqli_fetch_object(
        $getempcodedtls
    );

    if (
        $getempcode &&
        !empty($getempcode->empcode)
    ) {

        $emp_code = $getempcode->empcode;
    }
}


/*
|--------------------------------------------------------------------------
| AMOUNT
|--------------------------------------------------------------------------
*/

$amount_clean = preg_replace(
    "/[^0-9.]/",
    "",
    $fthpr->amount ?? '0'
);

$amount = (float)$amount_clean;


/*
|--------------------------------------------------------------------------
| AMOUNT IN WORDS
|--------------------------------------------------------------------------
*/

$amountinwords = '';

if (function_exists('AmountInWords')) {

    $amountinwords = AmountInWords(
        $amount
    );

} elseif (function_exists('convertToIndianCurrency')) {

    $amountinwords = convertToIndianCurrency(
        $amount
    );
}


/*
|--------------------------------------------------------------------------
| SAFE DISPLAY FUNCTION
|--------------------------------------------------------------------------
*/

function ePdf($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}


/*
|--------------------------------------------------------------------------
| PDF HEADER
|--------------------------------------------------------------------------
*/

$filename = 'DD_Payment_Request_Details_' .
    $fthpr->pr_num .
    '.pdf';

$header_title = 'DD Payment Request Details';


$mpdf->SetHTMLHeader(
    '
    <div style="
        text-align:center;
        font-weight:bold;
        font-size:16px;
        padding-bottom:5px;
        border-bottom:1px solid #000;
    ">
        ' . ePdf($header_title) . '
    </div>
    '
);


$mpdf->SetHTMLFooter(
    '
    <div style="
        text-align:center;
        font-size:9px;
    ">
        Page {PAGENO} of {nbpg}
    </div>
    '
);

?>




<!-- ========================================================= -->
<!-- REQUEST SUMMARY -->
<!-- ========================================================= -->

<table>

    <tr>

        <th colspan="4">
            Request No
        </th>

        <th colspan="4">
            Request Date
        </th>

        <th colspan="4">
            Employee Code
        </th>

    </tr>

    <tr>

        <td colspan="4" class="center">
            <?php echo ePdf($fthpr->pr_num); ?>
        </td>

        <td colspan="4" class="center">
            <?php echo ePdf($reqdt); ?>
        </td>

        <td colspan="4" class="center">
            <?php echo ePdf($emp_code); ?>
        </td>

    </tr>


    <tr>

        <th colspan="4">
            Payment Request For
        </th>

        <th colspan="4">
            Created On
        </th>

        <th colspan="4">
            Request By
        </th>

    </tr>


    <tr>

        <td colspan="4" class="center">
            <?php
            echo ePdf(
                $fthpr->request_for
            );
            ?>
        </td>

        <td colspan="4" class="center">
            <?php echo ePdf($createdon); ?>
        </td>

        <td colspan="4" class="center">
            <?php echo ePdf($req_by); ?>
        </td>

    </tr>

</table>


<!-- ========================================================= -->
<!-- DD PAYMENT REQUEST DETAILS -->
<!-- ========================================================= -->

<table>

    <tr>

        <th colspan="12"
            class="section-title">

            DD Payment Request Details

        </th>

    </tr>


    <tr>

        <th colspan="3">
            Organization
        </th>

        <th colspan="3">
            Project
        </th>

        <th colspan="3">
            Sub Project
        </th>

        <th colspan="3">
            Head
        </th>

    </tr>


    <tr>

        <td colspan="3">
            <?php echo ePdf($org_name); ?>
        </td>

        <td colspan="3">
            <?php echo ePdf($prj_name); ?>
        </td>

        <td colspan="3">
            <?php echo ePdf($subp_name); ?>
        </td>

        <td colspan="3">
            <?php echo ePdf($dd_head); ?>
        </td>

    </tr>


    <tr>

        <th colspan="3">
            Payment Credited To
        </th>

        <th colspan="3">
            Payable Branch
        </th>

        <th colspan="3">
            Payment Type
        </th>

        <th colspan="3">
            Remark
        </th>

    </tr>


    <tr>

        <td colspan="3">
            <?php echo ePdf($pay_to); ?>
        </td>

        <td colspan="3">
            <?php
            echo !empty($fthpr->payable_branch)
                ? ePdf($fthpr->payable_branch)
                : 'Not Available';
            ?>
        </td>

        <td colspan="3">

            <?php
            echo (
                isset($fthpr->emergency_pay) &&
                $fthpr->emergency_pay == '1'
            )
                ? 'Urgent'
                : 'Normal';
            ?>

        </td>

        <td colspan="3">

            <?php
            echo !empty($fthpr->remark)
                ? ePdf($fthpr->remark)
                : 'Not Available';
            ?>

        </td>

    </tr>

</table>


<!-- ========================================================= -->
<!-- BANK DETAILS -->
<!-- ========================================================= -->

<table>

    <tr>

        <th colspan="3">
            Account No
        </th>

        <th colspan="3">
            Bank Name
        </th>

        <th colspan="3">
            Bank IFSC Code
        </th>

        <th colspan="3">
            CIF No / CRN No
        </th>

    </tr>


    <tr>

        <td colspan="3">

            <?php
            echo !empty($fthpr->dd_accntno)
                ? ePdf($fthpr->dd_accntno)
                : 'Not Available';
            ?>

        </td>


        <td colspan="3">

            <?php
            echo !empty($fthpr->dd_banknm)
                ? ePdf($fthpr->dd_banknm)
                : 'Not Available';
            ?>

        </td>


        <td colspan="3">

            <?php
            echo !empty($fthpr->dd_bnkifsc)
                ? ePdf($fthpr->dd_bnkifsc)
                : 'Not Available';
            ?>

        </td>


        <td colspan="3">

            <?php
            echo !empty($fthpr->dd_ciforcrno)
                ? ePdf($fthpr->dd_ciforcrno)
                : 'Not Available';
            ?>

        </td>

    </tr>

</table>


<!-- ========================================================= -->
<!-- REQUEST AMOUNT -->
<!-- ========================================================= -->

<table>

    <tr>

        <th colspan="12"
            class="section-title">

            Request Amount

        </th>

    </tr>


    <tr>

        <td colspan="12">

            <span class="amount">

                &#8377;
                <?php
                echo number_format(
                    $amount,
                    2
                );
                ?>

            </span>


            <?php if (!empty($amountinwords)) { ?>

                <span class="amount-words">

                    (
                    <?php
                    echo ePdf(
                        $amountinwords
                    );
                    ?>
                    Only
                    )

                </span>

            <?php } ?>

        </td>

    </tr>

</table>


<!-- ========================================================= -->
<!-- PROJECT FINANCIAL DETAILS -->
<!-- ========================================================= -->

<table>

    <tr>

        <th colspan="10"
            class="section-title">

            Project Financial Details

        </th>

    </tr>


    <tr>

        <th colspan="2">
            Project Value
        </th>

        <th colspan="2">
            Credit Limit
        </th>

        <th colspan="2">
            Dr / Cr Balance
        </th>

        <th colspan="2">
            In Process Amount
        </th>

        <th colspan="2">
            Balance Amount
        </th>

    </tr>


    <tr>

        <td colspan="2" class="right">

            <?php
            echo !empty(
                $fthpr->prj_value_amnt
            )
                ? ePdf(
                    $fthpr->prj_value_amnt
                )
                : '0.00';
            ?>

        </td>


        <td colspan="2" class="right">

            <?php
            echo !empty(
                $fthpr->prj_credit_lmt_amnt
            )
                ? ePdf(
                    $fthpr->prj_credit_lmt_amnt
                )
                : '0.00';
            ?>

        </td>


        <td colspan="2" class="right">

            <?php
            echo !empty(
                $fthpr->prj_drCr_blnc_amnt
            )
                ? ePdf(
                    $fthpr->prj_drCr_blnc_amnt
                )
                : '0.00';
            ?>

        </td>


        <td colspan="2" class="right">

            <?php
            echo !empty(
                $fthpr->prj_inprcs_amnt
            )
                ? ePdf(
                    $fthpr->prj_inprcs_amnt
                )
                : '0.00';
            ?>

        </td>


        <td colspan="2" class="right">

            <?php
            echo !empty(
                $fthpr->prj_blnc_amnt
            )
                ? ePdf(
                    $fthpr->prj_blnc_amnt
                )
                : '0.00';
            ?>

        </td>

    </tr>

</table>


<!-- ========================================================= -->
<!-- ATTACHMENTS -->
<!-- ========================================================= -->

<?php

$attachments = [];

if (!empty($fthpr->attachment)) {

    $attachments = explode(
        ',',
        $fthpr->attachment
    );

    $attachments = array_filter(
        array_map(
            'trim',
            $attachments
        )
    );
}

?>

<table>

    <tr>

        <th colspan="12"
            class="section-title">

            Attachment Details

        </th>

    </tr>


    <tr>

        <th style="width:10%;">
            Sl No
        </th>

        <th colspan="11">
            Attachment Name
        </th>

    </tr>


    <?php if (!empty($attachments)) { ?>

        <?php
        $i = 1;
        ?>

        <?php foreach ($attachments as $attachment) { ?>

            <tr>

                <td class="center">

                    <?php
                    echo $i++;
                    ?>

                </td>

                <td colspan="11">

                    <?php
                    echo ePdf(
                        basename(
                            $attachment
                        )
                    );
                    ?>

                </td>

            </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>

            <td colspan="12"
                class="center">

                No Attachment Found

            </td>

        </tr>

    <?php } ?>

</table>


<!-- ========================================================= -->
<!-- APPROVAL TRAIL -->
<!-- ========================================================= -->

<?php

$pay_request_id_safe = mysqli_real_escape_string(
    $con,
    (string)$fthpr->pay_request_id
);


$trailQry = mysqli_query(
    $con,
    "
    SELECT
        x.*,
        m.fullname

    FROM fin_dd_payreq_aprvl_msg x

    LEFT JOIN mstr_emp m
        ON x.stat_msg_by = m.id

    WHERE x.payreqid = '$pay_request_id_safe'

    ORDER BY x.id DESC
    "
);

?>


<?php if (
    $trailQry &&
    mysqli_num_rows($trailQry) > 0
) { ?>


<table>

    <tr>

        <th colspan="12"
            class="section-title">

            Approval Trail

        </th>

    </tr>


    <tr>

        <th colspan="2">
            Sl No
        </th>

        <th colspan="2">
            Status
        </th>

        <th colspan="2">
            Action By
        </th>

        <th colspan="2">
            IP Address
        </th>

        <th colspan="2">
            Date Time
        </th>

        <th colspan="2">
            Message
        </th>

    </tr>


    <?php

    $a = 1;

    while (
        $row = mysqli_fetch_object(
            $trailQry
        )
    ) {

    ?>

        <tr>

            <td colspan="2"
                class="center">

                <?php
                echo $a++;
                ?>

            </td>


            <td colspan="2">

                <?php
                echo ePdf(
                    $row->stage_remark ?? ''
                );
                ?>

            </td>


            <td colspan="2">

                <?php
                echo ePdf(
                    $row->fullname ?? ''
                );
                ?>

            </td>


            <td colspan="2">

                <?php
                echo ePdf(
                    $row->ipaddress ?? ''
                );
                ?>

            </td>


            <td colspan="2">

                <?php

                if (
                    !empty($row->created_on) &&
                    $row->created_on !==
                    '0000-00-00 00:00:00'
                ) {

                    echo date(
                        'd-m-Y h:i:s A',
                        strtotime(
                            $row->created_on
                        )
                    );

                } else {

                    echo '';

                }

                ?>

            </td>


            <td colspan="2">

                <?php
                echo ePdf(
                    $row->reqaprvlmsg ?? ''
                );
                ?>

            </td>

        </tr>

    <?php } ?>

</table>


<?php } ?>


<?php

/*
|--------------------------------------------------------------------------
| GET GENERATED HTML
|--------------------------------------------------------------------------
*/

$content = ob_get_contents();

ob_end_clean();


/*
|--------------------------------------------------------------------------
| PDF CSS
|--------------------------------------------------------------------------
*/

$customCss = '

    body {
        font-family: Arial, sans-serif;
        font-size: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 5px;
    }

    th {
        font-weight: bold;
        background-color: #eeeeee;
    }

    .section-title {
        font-weight: bold;
        text-align: center;
        background-color: #eeeeee;
    }

';


/*
|--------------------------------------------------------------------------
| WRITE PDF
|--------------------------------------------------------------------------
*/

$mpdf->WriteHTML(
    $customCss,
    \Mpdf\HTMLParserMode::HEADER_CSS
);


$mpdf->WriteHTML(
    $content,
    \Mpdf\HTMLParserMode::HTML_BODY
);


/*
|--------------------------------------------------------------------------
| OUTPUT PDF
|--------------------------------------------------------------------------
*/

$mpdf->Output(
    $filename,
    'D'
);


/*
|--------------------------------------------------------------------------
| AMOUNT IN WORDS
|--------------------------------------------------------------------------
|
| Fallback function if other_function.php does not contain
| convertToIndianCurrency().
|
|--------------------------------------------------------------------------
*/

function AmountInWords($amount)
{
    $amount = (float)$amount;

    $amount_after_decimal =
        round(
            $amount -
            floor($amount),
            2
        ) * 100;

    $num = floor($amount);

    if ($num == 0) {

        $rupees = 'Zero Rupees';

    } else {

        $rupees = convertIndianNumberToWords(
            $num
        ) . ' Rupees';
    }


    if ($amount_after_decimal > 0) {

        $paise = convertIndianNumberToWords(
            $amount_after_decimal
        );

        return $rupees .
            ' And ' .
            $paise .
            ' Paise';

    }


    return $rupees;
}


/*
|--------------------------------------------------------------------------
| INDIAN NUMBER TO WORDS
|--------------------------------------------------------------------------
*/

function convertIndianNumberToWords($number)
{
    $number = (int)$number;


    if ($number == 0) {
        return 'Zero';
    }


    $ones = [

        '',
        'One',
        'Two',
        'Three',
        'Four',
        'Five',
        'Six',
        'Seven',
        'Eight',
        'Nine',
        'Ten',
        'Eleven',
        'Twelve',
        'Thirteen',
        'Fourteen',
        'Fifteen',
        'Sixteen',
        'Seventeen',
        'Eighteen',
        'Nineteen'

    ];


    $tens = [

        '',
        '',
        'Twenty',
        'Thirty',
        'Forty',
        'Fifty',
        'Sixty',
        'Seventy',
        'Eighty',
        'Ninety'

    ];


    if ($number < 20) {

        return $ones[$number];

    }


    if ($number < 100) {

        return $tens[
            floor($number / 10)
        ] .
        (
            $number % 10
            ? ' ' .
            $ones[$number % 10]
            : ''
        );

    }


    if ($number < 1000) {

        return $ones[
            floor($number / 100)
        ] .
        ' Hundred' .
        (
            $number % 100
            ? ' ' .
            convertIndianNumberToWords(
                $number % 100
            )
            : ''
        );

    }


    if ($number < 100000) {

        return convertIndianNumberToWords(
            floor($number / 1000)
        ) .
        ' Thousand' .
        (
            $number % 1000
            ? ' ' .
            convertIndianNumberToWords(
                $number % 1000
            )
            : ''
        );

    }


    if ($number < 10000000) {

        return convertIndianNumberToWords(
            floor($number / 100000)
        ) .
        ' Lakh' .
        (
            $number % 100000
            ? ' ' .
            convertIndianNumberToWords(
                $number % 100000
            )
            : ''
        );

    }


    return convertIndianNumberToWords(
        floor($number / 10000000)
    ) .
    ' Crore' .
    (
        $number % 10000000
        ? ' ' .
        convertIndianNumberToWords(
            $number % 10000000
        )
        : ''
    );
}

?>