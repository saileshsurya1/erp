<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_id'])) {
    $id = $_POST['s_id'];
    $sessionId = array('1','12');
    if (!in_array($_SESSION['ERP_SESS_ID'], $sessionId)) {
?>

<div class="col-lg-4">
<label for="forto">Request To</label>
<?php
    $names = array();
    $vet = mysqli_query($con,"SELECT req_to FROM `aset_pr_req_to` WHERE `pr_id` = '$id'"); 
    while($row = mysqli_fetch_assoc($vet)) { 
        $names[] = $row['req_to'];

        $wet = mysqli_query($con,"SELECT * FROM `aset_pr` WHERE `id` = '$id'");
        $reqby = mysqli_fetch_object($wet);
        $req = $reqby->req_by;
        $rej_status = $reqby->status;
?>
           
    <select name="forto" id="forto" class="form-control-select" >
        <option value=''>Type to Select Name</option>
            <?php
                if ($rej_status == 2) {
                    $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' AND `id`  IN ( '" . implode( "', '" , $names ) . "' ) AND `id` != '".$req."'  ORDER BY `mstr_emp`.`id` ASC";
                }else{
                    $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' AND `id` NOT IN ( '" . implode( "', '" , $names ) . "' ) AND `id` != '".$req."'  ORDER BY `mstr_emp`.`id` ASC";
                }
                $efq=mysqli_query($con,$eq); 
                while ($egq = mysqli_fetch_object($efq)) { 
                    echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                }
            ?>
    </select>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#forto').selectize({
                sortField: 'text'
            });
        });
    </script>   
</div>
          
<?php } } } ?>
           