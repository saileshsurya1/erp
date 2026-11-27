<?php
require_once('../../config.php');
//======================================================================================
// Module Name: mYcUSTOMEcONTROLpANEL
// Page Name: CustomeControlpanelSqlServer
// About Page: This page is used as a ControlPanel of SQL Server (for fetching only, no modifications).
// Creation By: Sreedhar Panigrahi
// Creation Date: 26-10-2023
// Modification By: Sreedhar Panigrahi
// Modification Date: 26-10-2024
// Database Tables: All tables can be used. This is only for fetching table data, not modifications.
//======================================================================================
?>
<?php
session_start();
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// Database connection (ensure you add your connection)
// $con = new mysqli('localhost', 'user', 'pass', 'dbname');

$sessionid = $_SESSION['ERP_SESS_ID'] ? $_SESSION['ERP_SESS_ID'] : null;
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'] ? $_SESSION['ERP_SESS_FULLNAME'] : null;
$queryResult = null;
$error = null;
$success = null;
$codeSent = false;
$tableNames = [];

// Telegram Bot Configuration
$botToken = '8181906500:AAHU4vPcqZDBVfIO-apOwzRYAAs6_DIcWfQ';
$chatID = '-4552798791';

// Functions
function clean($con, $str)
{
    $str = trim($str);
    return mysqli_real_escape_string($con, $str);
}

function isSelectQuery($query)
{
    $query = trim($query);
    if (stripos($query, 'SELECT') === 0) {
        $restrictedPatterns = '/\b(INSERT|UPDATE|DELETE|CREATE|DROP|ALTER|TRUNCATE|RENAME|EXECUTE|MERGE)\b/i';
        if (preg_match($restrictedPatterns, $query)) {
            return false;
        }
        return true;
    }
    return false;
}

// Send verification code
if (isset($_POST['get_code'])) {
    $verificationCode = rand(100000, 999999);
    $message = "Your verification code is: $verificationCode";
    file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatID&text=" . urlencode($message));
    $_SESSION['verificationCode'] = $verificationCode;
    $success = "A verification code has been sent to your Telegram.";
    $codeSent = true;
}

// Verify entered code
if (isset($_POST['verify'])) {
    if ($_POST['code'] == $_SESSION['verificationCode']) {
        $_SESSION['codeverified'] = true;
    } else {
        $error = "Invalid verification code. Please try again.";
    }
}

// Login
if (isset($_POST['login']) && isset($_SESSION['codeverified']) && $_SESSION['codeverified'] === true) {
    $usertype = $_POST['usertype'];
    $username = clean($con, $_POST['user']);
    $password = md5(clean($con, $_POST['pass']));

    $query = "SELECT * FROM `mstr_emp` WHERE `uname`='$username' AND `utype`='$usertype' AND `status`='1'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['ERP_SESS_ID'] = $data['id'];
        $_SESSION['ERP_SESS_FULLNAME'] = $data['fullname'];
        $_SESSION['ERP_SESS_USER'] = $data['uname'];
        $_SESSION['ERP_SESS_USERTYPE'] = $data['utype'];
        $_SESSION['loginVerified'] = true;
    } else {
        $error = "Login failed. Please check your credentials.";
    }
}

// ✅ Always fetch table names if logged in
if (isset($_SESSION['loginVerified']) && $_SESSION['loginVerified'] === true) {
    $result = mysqli_query($con, "SHOW TABLES");
    if ($result) {
        while ($row = $result->fetch_array()) {
            $tableNames[] = $row[0];
        }
    }
}

// Execute SQL query
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Executequery']) && isset($_SESSION['loginVerified']) && $_SESSION['loginVerified'] === true && !empty($_POST['sql_query'])) {
    $sqlQuery = trim($_POST['sql_query']);
    $sqlQueryTrimmed = rtrim($sqlQuery, "; \t\n\r\0\x0B"); // Remove trailing semicolon safely

    if (strpos($sqlQueryTrimmed, ';') !== false) {
        $error = "Multiple queries are not allowed.";
    }
    if (isSelectQuery($sqlQuery)) {
        if ($result = $con->query($sqlQuery)) {
            $queryResult = [];
            while ($row = $result->fetch_object()) {
                $queryResult[] = $row;
            }
            $result->free();
        } else {
            $error = $con->error;
        }
    } else {
        $error = "Only SELECT queries are allowed, and no database modifications can be made.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Verification and SQL Query Execution</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Query Executor (Login Style)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.0/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .centered-box {
            max-width: 400px;
            margin: 50px auto;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            background-color: #f8f9fa;
        }

        .form-container {
            max-width: 800px;
            margin: auto;
        }

        .dataTables_wrapper {
            overflow: auto;
            width: 100%;
        }

        table.dataTable {
            width: 100%;
            overflow-x: auto;
        }
    </style>


</head>

<body>
    <div class="row">
        <div class="col-lg-12">
            <?php if (!isset($_SESSION['codeverified']) || $_SESSION['codeverified'] !== true) : ?>
                <!-- Verification Form -->
                <div class="centered-box">
                    <h3 class="mb-4">Verification</h3>
                    <form method="POST" action="">
                        <button type="submit" name="get_code" class="btn btn-secondary mb-3">Get Code</button>
                        <?php if (isset($success)) : ?>
                            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="code" class="form-label">Enter Verification Code</label>
                            <input type="text" name="code" id="code" class="form-control" placeholder="Code sent to Telegram">
                        </div>
                        <button type="submit" name="verify" class="btn btn-primary w-100">Verify</button>
                        <?php if ($error) : ?>
                            <div class="alert alert-danger mt-4"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                    </form>
                </div>

            <?php elseif (!isset($_SESSION['loginVerified']) || $_SESSION['loginVerified'] !== true) : ?>
                <!-- Login Form -->
                <div class="centered-box">
                    <h3 class="mb-4">Login</h3>
                    <form method="POST" action="">
                        <input type="hidden" name="usertype" value="1">
                        <div class="mb-3">
                            <label for="user" class="form-label">Username</label>
                            <input type="text" name="user" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <label for="pass" class="form-label">Password</label>
                            <input type="password" name="pass" class="form-control" placeholder="Password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                        <?php if ($error) : ?>
                            <div class="alert alert-danger mt-4"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                    </form>
                </div>

            <?php else : ?>
                <style>
                    body,
                    html {
                        height: 100%;
                        margin: 0;
                    }

                    .fixed-top-navbar {
                        position: fixed;
                        top: 0;
                        width: 100%;
                        z-index: 1030;
                    }

                    .fixed-sidebar {
                        position: fixed;
                        top: 56px;
                        /* height of navbar */
                        bottom: 0;
                        left: 0;
                        width: 220px;
                        overflow-y: auto;
                        background-color: #343a40;
                        color: white;
                        padding-top: 20px;
                    }

                    .fixed-sidebar h5 {
                        text-align: center;
                        color: #fff;
                        margin-bottom: 20px;
                    }

                    .fixed-sidebar ul {
                        list-style: none;
                        padding: 0;
                    }

                    .fixed-sidebar ul li {
                        padding: 10px 20px;
                        cursor: pointer;
                        border-bottom: 1px solid #495057;
                        color: #ddd;
                    }

                    .fixed-sidebar ul li:hover {
                        background: #495057;
                    }

                    .main-content {
                        margin-top: 56px;
                        /* navbar height */
                        margin-left: 220px;
                        /* sidebar width */
                        padding: 20px;
                        height: calc(100vh - 56px);
                        overflow-y: auto;
                        background: #f8f9fa;
                    }
                </style>

                <div>
                    <!-- Top Header -->
                    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top-navbar">
                        <div class="container-fluid">
                            <span class="navbar-brand">SQL Panel SP</span>
                            <div class="d-flex ms-auto">
                                <span class="navbar-text text-white">
                                    <?= htmlspecialchars($_SESSION['ERP_SESS_FULLNAME'] ? $_SESSION['ERP_SESS_FULLNAME'] : 'Guest') ?>
                                </span>
                            </div>
                        </div>
                    </nav>

                    <!-- Sidebar -->
                    <div class="fixed-sidebar">
                        <h5>Tables</h5>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($tableNames as $tableName) : ?>
                                <li class="list-group-item bg-dark text-white" onclick="fillQuery('<?= htmlspecialchars($tableName) ?>')">
                                    <?= htmlspecialchars($tableName) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Main Content -->
                    <div class="main-content">
                        <h4>Run Your SQL Query</h4>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <textarea name="sql_query" id="sql_query" class="form-control" rows="3" placeholder="SELECT * FROM table_name;" required><?= isset($sqlQuery) ? htmlspecialchars($sqlQuery) : '' ?></textarea>
                            </div>
                            <button type="submit" name="Executequery" class="btn btn-primary">Execute Query</button>
                        </form>

                        <?php if ($error) : ?>
                            <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <?php if ($queryResult) : ?>
                            <div class="table-responsive mt-4">
                                <table id="resultsTable" class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <?php foreach (array_keys(get_object_vars($queryResult[0])) as $field) : ?>
                                                <th><?= htmlspecialchars($field) ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($queryResult as $row) : ?>
                                            <tr>
                                                <?php foreach ($row as $field) : ?>
                                                    <td><?= htmlspecialchars($field) ?></td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php elseif (isset($queryResult)) : ?>
                            <div class="alert alert-info mt-4">No records found.</div>
                        <?php endif; ?>

                    </div> <!-- Main Content End -->
                </div>

                <!-- Bonus Feature JavaScript -->
                <script>
                    function fillQuery(tableName) {
                        document.getElementById('sql_query').value = `SELECT * FROM ${tableName};`;
                        document.getElementById('sql_query').focus();
                    }
                </script>

            <?php endif; ?>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.0/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.0/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#resultsTable').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "scrollX": true,
                "scrollCollapse": true
            });

            $('#verifyButton').on('click', function(e) {
                var codeField = $('#code');
                var codeValue = codeField.val().trim();

                if (!codeValue) {
                    e.preventDefault();
                    codeField.addClass('is-invalid');
                } else {
                    codeField.removeClass('is-invalid');
                }
            });

            $('#code').on('input', function() {
                $(this).removeClass('is-invalid');
            });
        });
    </script>
</body>

</html>