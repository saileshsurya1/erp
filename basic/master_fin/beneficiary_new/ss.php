<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include('../../../functions.php');
  include_once('../../../approvalmatrixfunction.php'); //-dynamic approval matrix
  $sessionid = $_SESSION['ERP_SESS_ID'];

  $url = "master_fin/beneficiary/beneficiary_acuntlist.php";
  $menuid = getMenuById($con, $url);
  $maintable = "fin_beneficiary_accuntdtls";
  $histrytable = "fin_beneficiary_accunt_apvl";
  $mainstatus = "apvl_status"; //= main table
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";

  $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
  if($pending_count[0] > 0) {
    $totl_pcunt = $pending_count[0];
  }else{
    $totl_pcunt= 0;
  }

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
      $(document).ready(function() {
        $('#dlrtbl').DataTable({
          "pagingType": "simple_numbers"
        });
      });
    </script>
    <style>
      .head_style {
        background-color: #e7ecf3;
      }

      .table>thead>tr>th,
      .table>tbody>tr>td {
        text-align: center;
        vertical-align: middle;
      }
    </style>
  </head>

  <body>
    <div class="panel panel-default mt-1">
      <div class="panel-heading p-3" style="background-color: #6eaef2eb;color:black">
            <label class="">My Pendings(<?php echo $totl_pcunt; ?>)</label>
      </div>
      <div class="panel-body" style="padding:5px" style="background-color: #6aedf2;">
        <table id="dlrtbl" class="table table-hover table-bordered" width="100%">
          <thead class="head_style">
            <tr>
              <th>Sl.No.</th>
              <th>Beneficiary Name</th>
              <th>SubType</th>
              <th>Account Type</th>
              <th>Account Number</th>
              <th>Bank Name</th>
              <th>IFSC/SWIFT Code</th>
              <th>Branch Name</th>
              <th>Status</th>
              <th>Pending With</th>
              <th>View</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $j = 0;
            $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
              LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
              LEFT JOIN `mstr_emp` z ON x.created_by=z.id
              WHERE x.entry_stats='1' AND (x.`apvl_status`= '0' OR x.`apvl_status`= '2') ORDER BY x.id DESC");
            while($ftch_dtls = $result->fetch_object()){
              $j++;
              $id = $ftch_dtls->id; 
              $subtype = $ftch_dtls->subtype; 
              $beneficiary_nmid = $ftch_dtls->beneficiary_nm;

              $subtype_name = $ftch_dtls->subtypenm;
              $account_type = $ftch_dtls->accunt_type;
              $account_no = $ftch_dtls->account_no;
              $banknm = $ftch_dtls->banknm;
              $branchnam = $ftch_dtls->branchnam;
              $apvl_status = $ftch_dtls->apvl_status;
              $stage_no = $ftch_dtls->stage_no;
              $created_by = $ftch_dtls->created_by;
              $creation_on = $ftch_dtls->creation_on;
              $deptid = getdeptid($con, $created_by);

              //== Benificiary name
              $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
              $res = $sql->fetch_object();
              $lnkwith=$res->lnkwith;
              $col_nm=$res->col_nm;

              $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
              $fthbnficiary = $gtbnficiary->fetch_object();
              $benificiary_name = $fthbnficiary->$col_nm;

              //==IFSC/Swift Code
              if($ftch_dtls->accunt_type == 'Domestic')$code = $ftch_dtls->domtic_ifsc;
              if($ftch_dtls->accunt_type == 'International')$code =$ftch_dtls->swift_code;
              
              //=pending with======
              $history_fornid = 'benficary_acunt_id'; //= history table foran id
              $histry_apvlid = 'aprvl_id'; //= history table
              $histry_act_status = 'act_status'; //= history table
              $histry_remrk = "remarks"; //history table 

              if ($apvl_status == 0 || $apvl_status == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, '', $created_by);
                $color = 'color:Red';
              } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $id, $apvl_status, $histry_apvlid);
                $color = 'color:Green';
              }
              //= status
              if ($apvl_status == 0 || $apvl_status == 2){
                if($apvl_status == 0){
                  $stat = 'Request Raised';
                  $color = 'color:Orange';
                }else if($apvl_status == 2){
                  $stat =  getstatus($con,$histrytable,$history_fornid,$id,$histry_remrk,$histry_act_status);
                  $color = 'color:blue';
                }
              }
              $appr_arr = pendingcount($con,$stage_no,$apvl_status,$creation_on,$menuid,$created_by);
              if(in_array($sessionid,$appr_arr)){
                ?>
                <tr>
                  <td><?php echo $j;?></td>
                  <td><?php echo $benificiary_name;;?></td>
                  <td><?php echo $subtype_name;?></td>
                  <td><?php echo $account_type;?></td>
                  <td><?php echo $account_no;?></td>
                  <td><?php echo $banknm;?></td>
                  <td><?php echo $code; ?></td>
                  <td><?php echo $branchnam;?></td>
                  <td><span style="<?php echo $color;?>"><b><?php echo $stat;?></b></span></td>
                  <td><span style="<?php echo $color;?>"><b><?php echo $data;?></b></span></td>
                  <td>
                    <a href="../master_fin/beneficiary/view_beneficiary_accunt.php?id=<?php echo $id;?>&menu_id=<?php echo $menuid;?>&types=pendings " class="text-decoration-none">
                      <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                    </a>
                  </td>
                </tr>
                <?php
              }
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </body>
</html>
<?php
function pendingcount($con,$stage_no,$stat,$createddate,$menuid,$created_by){
  $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
  $getapproval=mysqli_fetch_object($approval_sqry);
  $parent_id = $getapproval->id;
  $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
  $stage_number = mysqli_num_rows($approval_sqrydtls1);
  if($stage_number==0){
      $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
      $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
      $dtls_emp_type = $getapproval_final->emp_type;
  }else{
      $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
      $getapproval_emp=mysqli_fetch_object($approval_emp);
      $dtls_emp_type = $getapproval_emp->emp_type;
  }
  $dept_id=getdeptid($con,$created_by);
  $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
  $appr_arr=explode(",",$approvar);
  return $appr_arr;
}
?>