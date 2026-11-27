<?php
require_once("../../../auth.php");
require_once("../../../config.php");
require_once("../../../new_header.php");

?>
<title>
    <?php if (isset($_GET["id"])) {
        echo "Update Case Type Form :";
    } else {
        echo "Case Type Form :";
    } ?> : Suryam Group
</title>


<?php
$sessionid = $_SESSION["ERP_SESS_ID"];
$ip_address = $_SERVER["REMOTE_ADDR"];

$id = isset($_GET["id"]) ? $_GET["id"] : "";

if (isset($_POST['submit'])) {

    $case_type = htmlspecialchars(trim($_POST["case_type"]));
    $comment = htmlspecialchars(trim($_POST["comment"]));
    $created_on = date('Y-m-d H:i:s');
    $status = $_POST['status'];

    $sql = "INSERT INTO case_type (case_type, comment,  created_on, created_by, status, ip_address) 
            VALUES ('$case_type', '$comment', '$created_on', '$sessionid', '1', '$ip_address')";

    $query = mysqli_query($con, $sql);

    if ($query) {
        ?>
        <script>
            alert("Case Type Save Successfully!");
        </script>
    <?php       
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
    $comment = htmlspecialchars(trim($_POST["comment"]));

    // Update existing case type
    $sql = "UPDATE case_type SET case_type = '$case_type', comment = '$comment' WHERE id = '$id'";
    $query = mysqli_query($con, $sql);

    // Optionally, check if update was successful
    if ($query) {
    ?>
        <script>
            alert("Case Type Updated Successfully!");
        </script>
    <?php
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
    $fetch = mysqli_query($con, "SELECT * FROM case_type WHERE id = '$id'");
    $row = mysqli_fetch_object($fetch);
}
?>
<!-- Validation JS -->
 <script>
// alert("valid_script.js loaded successfully!");
function validation() {
    var casetype = document.getElementById("case_type").value;
    var comments = document.getElementById("comment").value;
    // case type
    if (casetype == "") {
        document.getElementById("case").innerHTML = "** Case Type cannot be empty! **";
        return false;
    }
    if (casetype.length < 3) {
        document.getElementById("case").innerHTML = "** please enter more than 3 charachter! **";
        return false;
    }
    
    else {
        document.getElementById("case").innerHTML = "";
    }
    // comment
    if (comments == "") {
        document.getElementById("coment").innerHTML = "** Comment cannot be empty! **";
        return false;
    }
    else {
        document.getElementById("coment").innerHTML = "";
    }

}
    </script>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">
                CASE TYPE FORM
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
                            <h3 class="fw-bolder text-primary text-center" style="color: #148c98;">CASE TYPE INFORMATION</h3>
                            <hr>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label for="case_type">Case Type</label>
                                    <input type="text" name="case_type" value="<?php if (isset($_GET['action'])) {echo $row->case_type;} ?>" placeholder="Enter Your Case Type" id="case_type" class="form-control" >
                                    <span id="case" style="color: red;"></span>
                                    </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label for="comment">Comment</label>
                                    <textarea class="form-control" name="comment" id="comment" placeholder="Please comment here.."><?php if (isset($_GET['action'])) {echo htmlspecialchars($row->comment);} ?></textarea>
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