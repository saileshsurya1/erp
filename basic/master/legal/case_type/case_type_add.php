<?php
require_once("../../../auth.php");
require_once("../../../config.php");
require_once("../../../new_header.php");

?>
<title>
    <?php if (isset($_GET["id"])) {
        echo "Update Case Type Form :";
    } else {
        echo "Add Case Type Form :";
    } ?> : Suryam Group
</title>

<style>
    .required::after {
        content: '*';
        color: red;
    }
</style>

<?php
$sessionid = $_SESSION["ERP_SESS_ID"];
$ip_address = $_SERVER["REMOTE_ADDR"];
// // for device id
// ob_start();
// system("ipconfig /all");
// $mycomsys = ob_get_contents();
// ob_clean();
// $find_mac = "Physical";
// $pmac = strpos($mycomsys, $find_mac);
// $macaddress = substr($mycomsys, $pmac + 36, 17);

$id = isset($_GET["id"]) ? $_GET["id"] : "";

// Generate a unique device ID
$deviceId = hash('sha256', $ip_address . $userAgent);
//echo "Device ID: " . $deviceId;

// $last_id_qry = mysqli_query($con, "SELECT `id` FROM `case_type` ORDER BY `id` DESC LIMIT 1;");
// $last_id = mysqli_fetch_assoc($last_id_qry);

if (isset($_POST['submit'])) {

    $case_type = htmlspecialchars(trim($_POST["case_type"]));
    $comment_type = htmlspecialchars(trim($_POST["comment"]));
    $created_on = date('Y-m-d H:i:s');
    $status = $_POST['status'];

    $sql = "INSERT INTO leg_case_type (case_type, comment,  created_on, created_by, status, ip_address) 
            VALUES ('$case_type', '$comment_type', '$created_on', '$sessionid', '1', '$ip_address')";

    $sql_query = mysqli_query($con, $sql);

    $case_id = mysqli_insert_id($con);


    if ($sql_query) {
        $hstry_query = "INSERT INTO  leg_case_type_history(case_rel_id, created_by, message, device_id, approval_date, ip_address, status) VALUES ('$case_id','$sessionid', 'Request. $case_type  Raised','$deviceId','$created_on', '$ip_address','0' )";
        // echo $hstry_query;exit();
        $hstry_sql = mysqli_query($con, $hstry_query);
        
    } else {
?>
        <script>
            alert("Database Error.. Please try again.");
        </script>
    <?php
    }
    if ($sql_query) {
    ?>
        <script>
            alert("Case Type Save Successfully!");
        </script>
    <?php
    echo '<script>location.href="case_type.php"</script>';
    } else {
    ?>
        <script>
            alert("Error.. Please try again.");
        </script>
    <?php
    }
}

if (isset($_POST['update'])) {
    $case_type = htmlspecialchars(trim($_POST["case_type"]));
    $comment_type = htmlspecialchars(trim($_POST["comment"]));
    $created_on = date('Y-m-d H:i:s');
    $status = $_POST['status'];

    // Update existing case type
    $sql = "UPDATE leg_case_type SET case_type = '$case_type', comment = '$comment_type' WHERE id = '$id'";
    $query = mysqli_query($con, $sql);

    if ($query) {
        $history_query = "INSERT INTO  leg_case_type_history(case_rel_id, created_by, message, device_id, approval_date, ip_address, status) VALUES ('$id','$sessionid', 'Request. $case_type Updated','$deviceId','$created_on', '$ip_address','7' )";
        // echo $hstry_query;exit();
        $history_sql = mysqli_query($con, $history_query);
    } else {
?>
        <script>
            alert("Databse Error.. Please try again.");
        </script>
    <?php
    }
    // Optionally, check if update was successful
    if ($query) {
    ?>
        <script>
            alert("Case Type Updated Successfully!");
        </script>
    <?php
    echo '<script>location.href="case_type.php"</script>';
    } else {
    ?>
        <script>
            alert("Error updating case type. Please try again.");
        </script>
<?php
    }
}

if (isset($_GET["id"])) {
    // Fetch query w.r.t `id`
    $fetch = mysqli_query($con, "SELECT * FROM leg_case_type WHERE id = '$id'");
    $row = mysqli_fetch_object($fetch);
}
?>
<!-- Validation JS -->
<script>
    // alert("valid_script.js loaded successfully!");
    function validation() {
        var casetype = document.getElementById("case_type").value;
        var comments = document.getElementById("cmt_type").value;
        // case type
        if (casetype == "") {
            document.getElementById("case").innerHTML = "** Case Type cannot be empty! **";
            return false;
        }
        if (casetype.length < 3) {
            document.getElementById("case").innerHTML = "** please enter more than 3 charachter! **";
            return false;
        } else {
            document.getElementById("case").innerHTML = "";
        }
        // comment
        if (comments == "") {
            document.getElementById("coment").innerHTML = "** Comment cannot be empty! **";
            return false;
        } else {
            document.getElementById("coment").innerHTML = "";
        }

    }
</script>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">
            ADD CASE TYPE
                <span class="float-right list_icon mt-1">
                    <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-body p-1">

                    <form name="form" method="post" onsubmit="return validation()" class="form-row" id="case_type_form">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label for="case_type" class="required">Case Type</label>
                                    <input type="text" name="case_type" value="<?php if (isset($_GET['action'])) {echo $row->case_type;}
                                                    ?>" placeholder="Enter Your Case Type" id="case_type" class="form-control">      
                                                                                 
                                    <span id="case" style="color: red;"></span>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label for="comment" class="required">Comment</label>
                                    <textarea class="form-control" name="comment" id="cmt_type" placeholder="Please comment here.."><?php if (isset($_GET['action'])) {echo htmlspecialchars($row->comment);} ?></textarea>
                                  
                                    <span id="coment" style="color: red;"></span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-right">
                                <div class="form-group">
                                    <?php if (isset($_GET["action"])) { ?>
                                        <input type="submit" name="update" id="update" value="UPDATE" class="btn btn-success mt-3">
                                    <?php } else { ?>
                                        <input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-success mt-3">
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php require_once('../../../new_footer.php'); ?>