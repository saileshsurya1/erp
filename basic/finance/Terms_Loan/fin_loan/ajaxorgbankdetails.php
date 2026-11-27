<option value="">---Select---</option>
<?php require_once('../../../config.php'); ?>
<?php
if(isset($_POST['id']) && $_POST['id']!=""){
    $orgid = $_POST['id'];

    $sql = "SELECT id, bnkname, branch, accnum FROM fin_bank WHERE orgname='$orgid'";
    $result = mysqli_query($con, $sql);
    $numrows = mysqli_num_rows($result);
    if($numrows > 0){
        while($data = mysqli_fetch_object($result)){
            $bankid = $data->id;
            $bankname = $data->bnkname;
            $branchname = $data->branch;
            $accntnum = $data->accnum;
            echo "<option value='$bankid'>$bankname - $branchname ($accntnum)</option>";
        }
    }else{
        echo "<option value=''>Not Available</option>";
    }
}?>