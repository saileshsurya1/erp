<?php
require_once("../../../auth.php");
require_once("../../../config.php");
require_once("../../../new_header.php");

?>
<title>
    <?php if (isset($_GET["id"])) {
        echo "Update Witness Type Form :";
    } else {
        echo "Witness Type Form :";
    } ?> : Suryam Group
</title>


<?php
$sessionid = $_SESSION["ERP_SESS_ID"];
$ip_address = $_SERVER["REMOTE_ADDR"];
// for device id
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

if (isset($_POST['submit'])) {

    $witness_type = htmlspecialchars(trim($_POST["witness_type"]));
    $comment_type = htmlspecialchars(trim($_POST["comment"]));
    $created_on = date('Y-m-d H:i:s');
    $status = $_POST['status'];

    $sql = "INSERT INTO leg_witness_type (witness_type, comment,  created_on, created_by, status, ip_address) 
            VALUES ('$witness_type', '$comment_type', '$created_on', '$sessionid', '1', '$ip_address')";

    $sql_query = mysqli_query($con, $sql);

    $witness_id = mysqli_insert_id($con);


    if ($sql_query) {
        $hstry_query = "INSERT INTO  leg_witness_type_history(witness_rel_id, created_by, message, device_id, approval_date, ip_address, status) VALUES ('$witness_id','$sessionid', 'Request. $witness_type  Raised','$deviceId','$created_on', '$ip_address','0' )";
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
            alert("Witness Type Save Successfully!");
        </script>
    <?php
    echo '<script>location.href="witness_type.php"</script>';
    } else {
    ?>
        <script>
            alert("Error.. Please try again.");
        </script>
    <?php
    }
}

if (isset($_POST['update'])) {
    $witness_type = htmlspecialchars(trim($_POST["witness_type"]));
    $comment_type = htmlspecialchars(trim($_POST["comment"]));
    $created_on = date('Y-m-d H:i:s');
    $status = $_POST['status'];

    // Update existing WITNESS type
    $sql = "UPDATE leg_witness_type SET witness_type = '$witness_type', comment = '$comment_type' WHERE id = '$id'";
    $query = mysqli_query($con, $sql);

    if ($query) {
        $history_query = "INSERT INTO  leg_witness_type_history(witness_rel_id, created_by, message, device_id, approval_date, ip_address, status) VALUES ('$id','$sessionid', 'Request. $witness_type Updated','$deviceId','$created_on', '$ip_address','7' )";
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
            alert("Witness Type Updated Successfully!");
        </script>
    <?php
    echo '<script>location.href="witness_type.php"</script>';
    } else {
    ?>
        <script>
            alert("Error updating witness type. Please try again.");
        </script>
<?php
    }
}

if (isset($_GET["id"])) {
    // Fetch query w.r.t `id`
    $fetch = mysqli_query($con, "SELECT * FROM leg_witness_type WHERE id = '$id'");
    $row = mysqli_fetch_object($fetch);
}
?>
<!-- Validation JS -->
<script>
    // alert("valid_script.js loaded successfully!");
    function validation() {
        var witnesstype = document.getElementById("witness_type").value;
        var comments = document.getElementById("cmt_type").value;
        // case type
        if (witnesstype == "") {
            document.getElementById("witness").innerHTML = "** Witness Type cannot be empty! **";
            return false;
        }
        if (witnesstype.length < 3) {
            document.getElementById("witness").innerHTML = "** please enter more than 3 charachter! **";
            return false;
        } else {
            document.getElementById("witness").innerHTML = "";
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
<style>
    .required::after {
        content: '*';
        color: red;
    }
</style>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">
            ADD WITNESS TYPE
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
                          
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label for="witness_type" class="required">Witness Type</label>
                                    <input type="text" name="witness_type" value="<?php if (isset($_GET['action'])) {echo $row->witness_type;}
                                                    ?>" placeholder="Enter Your Witness Type" id="witness_type" class="form-control">      
                                                                                 
                                    <span id="witness" style="color: red;"></span>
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