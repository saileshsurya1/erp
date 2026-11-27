<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
ini_set('display_errors', 0); 
error_reporting(E_ALL);
include('payment_ajax.php');


$sessionid = $_SESSION['ERP_SESS_ID'] ?? '';
$indusindAccountNumber = ['259692205054', '650014140074', '650014137098']; // IndusInd Single
$bobAccountNumbers  = ['61500200000013', '61500500000028']; // Bank of Baroda
$AxisAccountNumbers = ['920030057733759']; // Axis Bank
$canaraBankAccounts = ['125002084639', '120001274405', '120000122419']; // Canara Bank
$indusBatchAccounts = ['201001926690','201003713946','201003055947','255502112018','201002791761']; // IndusInd Batch

$bankquery = "SELECT DISTINCT debit_account FROM fin_online_payment_details WHERE debit_account IS NOT NULL AND TRIM(debit_account) != '' ORDER BY debit_account ASC";
$bankresult = mysqli_query($con, $bankquery);
$bank_accounts = [];

if ($bankresult) {
    while ($row = mysqli_fetch_assoc($bankresult)) {
        $bank_accounts[] = $row['debit_account'];
    }
}

$baseQuery = "SELECT x.* FROM fin_online_payment_details x";
$account_conditions = [];

$sessionid = trim((string)$sessionid);

if (in_array($sessionid, ['42', '43', '520'], true)) {
    foreach ($indusindAccountNumber as $account) {
        $account = trim((string)$account);
        if ($sessionid == '43' || $sessionid == '520') {
            $account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND x.status_code IS NULL AND TRIM(x.pending_status) = 'Success' AND TRIM(x.pending_code) = 'R000' AND x.status_description IS NULL AND TRIM(x.IBLRefNo) != '' AND x.expire_status = '0')";
        } else {
            $account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND x.status_code IS NOT NULL AND x.status_description IS NOT NULL AND x.status_code NOT IN ('S','F','J') AND x.expire_status = '0')";
        }
    }

    foreach ($bobAccountNumbers as $account) {
        $account = trim((string)$account);
        if ($sessionid == '43' || $sessionid == '520') {
            $account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND x.`status_code` IS NULL AND x.`status_description` IS NULL AND x.`IBLRefNo` IS NOT NULL AND x.`IBLRefNo` != '' AND x.expire_status = '0')";
        } else {
            $account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND x.status_code IS NOT NULL AND x.status_description IS NOT NULL AND x.status_code NOT IN ('S','F','R') AND x.expire_status = '0')";
        }
    }

    foreach ($AxisAccountNumbers as $account) {
        $account = trim((string)$account);
        if ($sessionid == '43' || $sessionid == '520') {
            $account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND x.status_description IS NULL AND x.status_code IS NULL AND x.`IBLRefNo` IS NOT NULL AND x.`IBLRefNo` != '' AND x.expire_status = '0')";
        } else {
            //$account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND x.status_code IS NOT NULL AND x.status_description IS NOT NULL AND TRIM(x.status_code) NOT IN ('S','F','PROCESSED') AND x.expire_status = '0')";
            $account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND (x.`status_code` = 'PENDING' OR x.`status_code` NOT IN ('S','F','PROCESSED')) AND x.`IBLRefNo` IS NOT NULL AND x.`IBLRefNo` != '' AND x.expire_status = '0')";
        }
    }

    foreach ($canaraBankAccounts as $account) {
        $account = trim((string)$account);
        if ($sessionid == '43' || $sessionid == '520') {
            $account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND x.status_description IS NULL AND x.status_code IS NULL AND x.expire_status = 0)";
        } else {
            $account_conditions[$account] = "(TRIM(x.debit_account) = '$account' AND x.status_code IS NOT NULL AND x.status_description IS NOT NULL AND TRIM(x.status_code) NOT IN ('SUCCESSFUL') AND x.expire_status = 0)";
        }
    }
}


function getBankPendingCounts($con, $bank_accounts, $account_conditions) {
    $bank_pending_counts = [];
    $total_pending_count = 0;
    foreach ($bank_accounts as $account) {
        if (!isset($account_conditions[$account])) continue;
        $condition = $account_conditions[$account];
        $query = "SELECT COUNT(*) AS pending_count FROM fin_online_payment_details x WHERE $condition";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);
        $count = (int)($row['pending_count'] ?? 0);
        $bank_pending_counts[$account] = $count;
        $total_pending_count += $count;
    }
    return ['bank_counts' => $bank_pending_counts, 'total_count' => $total_pending_count];
}

// $bank_pending_counts = [];

// if (!empty($account_conditions)) {
//     foreach ($account_conditions as $account => $condition) {
//         $countQuery = "SELECT COUNT(*) AS pending_count FROM fin_online_payment_details x WHERE $condition";
//         $countResult = mysqli_query($con, $countQuery);
//         $countRow = mysqli_fetch_assoc($countResult);
//         $bank_pending_counts[$account] = (int)($countRow['pending_count'] ?? 0);
//     }
// }

$pendingCounts = getBankPendingCounts($con, $bank_accounts, $account_conditions);
$bank_pending_counts = $pendingCounts['bank_counts'];
$total_pending_count = $pendingCounts['total_count'];


?>

<title>Online Payment Approval</title>

<style>
.bank-tabs{display:flex;flex-wrap:wrap;gap:5px;margin:10px 0 15px;padding:0;list-style:none}
.bank-tabs li a{display:block;padding:9px 14px;border:1px solid #ddd;border-radius:4px;background:#f5f5f5;color:#333;text-decoration:none;cursor:pointer}
.bank-tabs li.active a{background:#337ab7;color:#fff;border-color:#337ab7}
.table-responsive{max-height:500px;overflow:auto}
#listing_tableID thead th{position:sticky;top:0;background:#eee;z-index:2}
#pagination{margin:15px 0}
#pagination button{margin:0 3px}
#pagination span{display:inline-block;margin:0 8px}
      #listing_tableID thead  {
            position: sticky;
            top: 0px !important;
            z-index: 999;
            background: #f9f9f9;
      }

      .bank-tabs li a .badge {
    margin-left: 5px;
    font-size: 11px;
    background: #337ab7;
    color: #fff;
    border-radius: 10px;
}
.bank-tabs li a .badge {
    margin-left: 5px;
    font-size: 11px;
    color: #fff;
    border-radius: 10px;
}
.bank-tabs li:first-child a .badge {
    background: #d9534f;
}
.bank-tabs li:not(:first-child) a .badge {
    background: #337ab7;
}
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="panel panel-info">
            <div class="panel-heading text-center">
                <h4><b>Online Payment Approval</b></h4>
                <p>Net Banking Online Payment Approval</p>

            </div>

            <div class="panel-body">
                <h5><b>Bank Account Wise Listing</b></h5>

                <!-- <ul class="nav nav-tabs bank-tabs" id="bankTabs">
                    <?php foreach ($bank_accounts as $i => $account) { ?>
                        <li class="<?php echo $i === 0 ? 'active' : ''; ?>">
                            <a href="#" data-account="<?php echo htmlspecialchars($account, ENT_QUOTES, 'UTF-8'); ?>" onclick="load_data(this.dataset.account,0,this);return false;"><?php echo htmlspecialchars($account, ENT_QUOTES, 'UTF-8'); ?></a>
                        </li>
                    <?php } ?>
                </ul> -->

                <ul class="nav nav-tabs bank-tabs" id="bankTabs">
                    <li class="active">
                        <a href="#" data-account="ALL" onclick="load_data('ALL',0,this);return false;">
                            All <span class="badge badge-danger"><?php echo $total_pending_count; ?></span>
                        </a>
                    </li>

                    <?php $tabIndex = 0; foreach ($bank_accounts as $account) {
                        if (!isset($account_conditions[$account])) continue;
                        $count = $bank_pending_counts[$account] ?? 0;
                    ?>
                        <li>
                            <a href="#" data-account="<?php echo htmlspecialchars($account, ENT_QUOTES, 'UTF-8'); ?>" onclick="load_data(this.dataset.account,0,this);return false;">
                                <?php echo htmlspecialchars($account, ENT_QUOTES, 'UTF-8'); ?>
                                <span class="badge badge-primary"><?php echo $count; ?></span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100 text-nowrap" id="listing_tableID">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>SN</th>
                                <th>Organization Name</th>
                                <th>Request Number</th>
                                <th>Request To/For</th>
                                <th>Request BY</th>
                                <th>Request Date</th>
                                <th>Request Amount</th>
                                <th>Beneficiary Name</th>
                                <th>Beneficiary Account</th>
                                <th>Demant Account</th>
                                <th>Customer Refnum</th>
                                <th>Transaction Date</th>
                                <th>IBLRefNo</th>
                                <th>Status Code</th>
                                <th>Status Description</th>
                                <th>Payment Mode</th>
                                <th>Payment By</th>
                                <th>Operations</th>
                            </tr>
                        </thead>
                        <tbody id="table_data">
                            <tr><td colspan="18" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>

                <div id="pagination" class="text-center"></div>
            </div>
        </div>
    </section>

    <?php
    
    require_once('../../../new_footer.php');
    
    
    
    ?>
</div>

<script>
var currentPage = 0;
var pageLimit = 10;
var selectedAccount = '';
var accountConditions = <?php echo json_encode($account_conditions); ?>;

// function load_data(account, start, element) {
//     if (account !== null && account !== undefined) selectedAccount = String(account);
//     currentPage = parseInt(start, 10) || 0;

//     if (element) {
//         $('#bankTabs li').removeClass('active');
//         $(element).parent().addClass('active');
//     }

//     var approvalCondition = accountConditions[selectedAccount];

//     if (!approvalCondition) {
//         $('#table_data').html('<tr><td colspan="18" class="text-center">No approval condition found for this account.</td></tr>');
//         $('#pagination').empty();
//         return;
//     }

//     var query = <?php echo json_encode($baseQuery); ?> + " WHERE " + approvalCondition + " ORDER BY x.id DESC";
//     console.log("Final Query:", query);

//     $.ajax({
//         url: 'get_data__approvallist.php',
//         type: 'POST',
//         dataType: 'json',
//         data: {query: query, start: currentPage, limit: pageLimit},
//         success: function(response) {
//             $('#table_data').html(response.rows);
//             $('#pagination').html(response.pagination);
//         },
//         error: function(xhr, status, error) {
//             $('#table_data').html('<tr><td colspan="18" class="text-center">Error loading data</td></tr>');
//             console.log("AJAX Error:", error);
//             console.log("Server Response:", xhr.responseText);
//         }
//     });
// }

function load_data(account, start, element) {
    if (account !== null && account !== undefined) selectedAccount = String(account);
    currentPage = parseInt(start, 10) || 0;

    if (element) {
        $('#bankTabs li').removeClass('active');
        $(element).parent().addClass('active');
    }

    var approvalCondition = '';

    if (selectedAccount === 'ALL') {
        approvalCondition = Object.values(accountConditions).join(' OR ');
    } else {
        approvalCondition = accountConditions[selectedAccount] || '';
    }

    if (!approvalCondition) {
        $('#table_data').html('<tr><td colspan="18" class="text-center">No approval condition found.</td></tr>');
        $('#pagination').empty();
        return;
    }

    var query = <?php echo json_encode($baseQuery); ?> + " WHERE (" + approvalCondition + ") ORDER BY x.id DESC";

    $.ajax({
        url: 'get_data__approvallist.php',
        type: 'POST',
        dataType: 'json',
        data: {
            query: query,
            start: currentPage,
            limit: pageLimit
        },
        success: function(response) {
            $('#table_data').html(response.rows);
            $('#pagination').html(response.pagination);
        },
        error: function(xhr, status, error) {
            $('#table_data').html('<tr><td colspan="18" class="text-center">Error loading data</td></tr>');
            console.log("AJAX Error:", error);
            console.log("Server Response:", xhr.responseText);
        }
    });
}

// $(document).ready(function() {
//     var firstTab = $('#bankTabs li:first a');
//     if (firstTab.length) {
//         load_data(firstTab.attr('data-account'), 0, firstTab[0]);
//     } else {
//         $('#table_data').html('<tr><td colspan="18" class="text-center">No bank accounts found.</td></tr>');
//     }
// });
$(document).ready(function() {
    var firstTab = $('#bankTabs li:first a');

    if (firstTab.length) {
        load_data(firstTab.attr('data-account'), 0, firstTab[0]);
    } else {
        $('#table_data').html('<tr><td colspan="18" class="text-center">No bank accounts found.</td></tr>');
    }
});
</script>

</body>
</html>
