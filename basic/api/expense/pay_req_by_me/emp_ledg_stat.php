<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once '../../../config.php';
include_once('../../../approvalmatrixfunction.php');
include_once ('../../../expense/panel/payment_reqst_by_me/dbFunctions.php');
$data = json_decode(file_get_contents("php://input"));
$db = new Dbfunctions($con);

    $from_date = $data->from_date;
    $to_date   = $data->to_date;
    $orgns     = $data->orgns;
    $cust_id   = $data->cust_id;

    // if (empty($from_date) || empty($to_date) || empty($cust_id) || empty($orgns)) {
    //     echo json_encode([
    //         "status" => 400,
    //         "message" => "from_date, to_date, cust_id and orgns are required",
    //         "data" => []
    //     ]);
    //     exit;
    // }

    $fmfd = date("Y-m-d", strtotime($from_date));
    $fmtd = date("Y-m-d", strtotime($to_date));

    // Fetch ledger data
    $en_ledgdtls = $db->getEmpLedgerstatement($fmfd, $fmtd, $orgns, $cust_id);
    $ledgdtls    = json_decode($en_ledgdtls, true);

    if (!$ledgdtls) {
        echo json_encode([
            "status" => 204,
            "message" => "No ledger data found",
            "data" => []
        ]);
        exit;
    }

    $response = [
        "status"       => 200,
        "message"      => "Ledger statement fetched successfully",
        "fromdate"     => !empty($ledgdtls['fromdate']) ? $ledgdtls['fromdate'] : '',
        "todate"       => !empty($ledgdtls['todate']) ? $ledgdtls['todate'] : '',
        "organisation" => !empty($ledgdtls['organisation']) ? $ledgdtls['organisation'] : '',
        "employee_name"    => !empty($ledgdtls['companynm']) ? $ledgdtls['companynm'] : '',
        "opening_bal"  => !empty($ledgdtls['ob']) ? $ledgdtls['ob'] : '0.00',
        "transactions" => [],
        "totals"       => [
            "total_dr" => "0.00",
            "total_cr" => "0.00",
            "closing_bal" => "0.00"
        ]
    ];

    if (isset($ledgdtls['filter_ledg_array']) && count($ledgdtls['filter_ledg_array']) > 0) {
        $sl = 0;
        $all_dr = 0;
        $all_cr = 0;
        $all_bal = 0;

        foreach ($ledgdtls['filter_ledg_array'] as $custrec) {
            $sl++;
            $type = $custrec['type'];
            $id   = $custrec['id'];
            $invoice_no = $custrec['invoice_no'];

            if ($type == 6 || $type == 5 || $type == 3 || $type == 2) {
                $particular_name = $custrec['particular_name'];
                $reference       = $invoice_no;
            } else {
                $particular_name = $invoice_no;
                $reference       = '';
            }

            $dr  = (float) $custrec['dr'];
            $cr  = (float) $custrec['cr'];
            $bal = (float) $custrec['bal'];

            $all_dr  += $dr;
            $all_cr  += $cr;
            $all_bal = $bal; 

            $response['transactions'][] = [
                "sl_no"        => $sl,
                "date"         => date("d-m-Y", strtotime($custrec['createddate'])),
                "reference"    => $reference,
                "particulars"  => $particular_name,
                "dr"           => number_format($dr, 2, '.', ''),
                "cr"           => number_format($cr, 2, '.', ''),
                "balance"      => number_format($bal, 2, '.', '')
            ];
        }

        $response['totals'] = [
            "total_dr"    => number_format($all_dr, 2, '.', ''),
            "total_cr"    => number_format($all_cr, 2, '.', ''),
            "closing_bal" => number_format($all_bal, 2, '.', '')
        ];
    }

    echo json_encode($response, JSON_PRETTY_PRINT);

?>
