<?php
require_once('../../../auth.php');
require_once('../../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$edt = date('Y-m-d');
?>
<section class="top-sec" id="pageContent">
    <div class="panel-heading p-3" style="background-color: #6eaef2eb;color:black">
        <label class="">My Pendings</label>
    </div>

    <div class="panel-body p-1">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover w-100">
                <thead style="background-color: antiquewhite;">
                    <tr>
                        <th>#</th>
                        <th>Statement Upload Date</th>
                        <th>Organisation</th>
                        <th>Bank Account Name</th>
                        <th>Uploaded By</th>
                        <th>Uploaded File</th>
                        <th>Approval Status</th>
                        <th>Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $result = mysqli_query($con,"SELECT x.*, y.organisation, z.accnm, a.fullname FROM `fin_statement_preview` x, `prj_organisation` y, `fin_bankaccount` z, `mstr_emp` a WHERE x.`orgnstn_id`=y.`id` AND x.`bnkacc_id`=z.`id` AND x.`upload_by`=a.`id` AND x.`status`='1' AND x.`is_approved`='0' ORDER BY x.`id` DESC");
                        $i=1;
                        while($fetch=mysqli_fetch_object($result)){
                    ?>
                    <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetch->upload_dt; ?></td>
                    <td><?php echo $fetch->organisation; ?></td>
                    <td><?php echo $fetch->accnm; ?></td>
                    <td><?php echo $fetch->fullname; ?></td>
                    <td><a href="<?php echo SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file; ?>" download><?php echo $fetch->upload_file; ?> </a></td>
                    <td>
                       <span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>
                    </td>
                    <td nowrap>
                       <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/vwstatement.php?id=<?php echo $fetch->id; ?>&types='pending'" style="text-decoration:none;" class="btn btn-primary btn-xs"><b><?php if (($_SESSION['ERP_SESS_ID'] == '43')) { echo "Review"; }?></b></a>
                    </td>
                 </tr>
                    <?php $i++; } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>