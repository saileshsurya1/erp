<?php
 require_once('../../auth.php');
 require_once('../../config.php');

if ((!empty($_POST['prj_id']))) {
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    $sp_id = mysqli_real_escape_string($con, $_POST['sp_id']);
    $orgn_id = mysqli_real_escape_string($con, $_POST['orgn_id']);
    $to_store = mysqli_real_escape_string($con, $_POST['to_store']);
    $reqNo = mysqli_real_escape_string($con, $_POST['reqNo']);
    
    if($sp_id == ''){
        $cond = '1=1';
    }else{
        $cond = "transac_subProject = '".$sp_id."'";
    }

}
?>
<table class="table table-bordered"  width="100%">
              <tr>
                <td>#</td>
                <td>Material Name</td>
                <td>Avaiable Quantity</td>
                <td>Requested Quantity</td>
                <td>Previously Dispatched Quantity</td>
                <td>Pending Quantity</td>
                <td>Issue Quantity</td>
                <td>Action</td>
              </tr>
    
              <?php
                $sql2="SELECT prj_str_dispatch_req_mtrl_svp.*,prj_material.material_name FROM prj_str_dispatch_req_mtrl_svp
                INNER JOIN prj_material ON prj_str_dispatch_req_mtrl_svp.dispatchReqMtrl_mtrl = prj_material.id
                WHERE dispatchReqMtrl_reqNo = '$reqNo'";
    
                $res2 = mysqli_query($con,$sql2);
                $i = 0;
                while($row2 = mysqli_fetch_assoc($res2)){ $i++;
    
                  $sqlSum = "SELECT SUM(`dispatchIssueMtrl_qty`) as DeliveredQty FROM `prj_str_dispatch_issue_mtrl_svp` 
                  WHERE `dispatchIssueMtrl_reqMtrlTbl` = '".$row2['dispatchReqMtrl_id']."' AND dispatchIssueMtrl_stat = 1";
                  $resSum = mysqli_query($con,$sqlSum);
                  $rowSum = mysqli_fetch_assoc($resSum);
    
                  $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance FROM prj_store_material_transaction_svp 
                  WHERE transac_material = '".$row2['dispatchReqMtrl_mtrl']."' AND transac_organisation='$orgn_id' AND transac_project = '$prj_id' AND $cond AND transac_store = '$to_store' AND transac_stat = 1";
                  $childFetchQuery1 = mysqli_query($con,$childSql1);
                  $childFetch1 = mysqli_fetch_assoc($childFetchQuery1);
    
                  if(($row2['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty']) < $childFetch1['openingBalance']){
                    $max = $row2['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty'];
                  }
                  else{
                    $max = $childFetch1['openingBalance'];
                  }
              ?>
              
                <tr>
                  <td><?= $i ?></td>
                  <td><textarea class="form-control" readonly><?= $row2['material_name'] ?></textarea></td>
                  <td><input type="text" value="<?= $childFetch1['openingBalance'] ?>" class="form-control" readonly></td>
                  <td><input type="text" value="<?= $row2['dispatchReqMtrl_qty'] ?>" class="form-control" readonly></td>
                  <td><input type="text" value="<?= $rowSum['DeliveredQty'] ?>" class="form-control" readonly></td>
                  <td><input type="text" value="<?= $row2['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty'] ?>" class="form-control" readonly></td>
                  <td>
                    <input type="number" name="issueQty" class="form-control" value="0" Min="0" max="<?=$max?>">
                    <input type="hidden" name="reqMtrlTblId" value="<?= $row2['dispatchReqMtrl_id'] ?>" />
                  </td>
                  <td>
                    <?php 
                      if(($row2['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty']) > 0){
                        echo '<button type="submit" name="issue" class="btn btn-success"> Submit </button>';
                      } 
                    ?>
                  </td>
                </tr>
              
              <?php } ?>
            </table>


  