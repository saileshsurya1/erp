<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../new_header.php'); //-  for header
?>
<title>CMC Client View : Suryam Group</title>
<?php
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$id = $_GET['id'];
// echo $id;exit;
$menulink_url = 'maintenance/cmc_client/client_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];

$test = "SELECT 
                x.*, x.id AS main_id,x.created_on AS create_date,
                y.*,
                p.pname,
                sp.spname,
                o.organisation,
                m.fullname
            FROM 
                main_client_add x
            LEFT JOIN 
             fin_customers y ON x.client_id = y.id
            LEFT JOIN 
            `prj_project` p ON x.`project_id` = p.`id`
            LEFT JOIN 
            `prj_subproject` sp ON x.`subprj_id` = sp.`id`
             LEFT JOIN 
            `mstr_emp` m ON x.`create_by` = m.`id`
             LEFT JOIN 
             `prj_organisation` o ON p.ptype_org = o.id
            WHERE x.`status` = '1' AND x.id = '$id'";

$result = mysqli_query($con, $test);
$fetchp = mysqli_fetch_object($result);
$main_id = $fetchp->main_id;
$org_name = $fetchp->organisation;
$created_byName = $fetchp->fullname;
$created_on = date('d-m-Y H:i:s', strtotime($fetchp->create_date));
$prj_id = $fetchp->project_id;
$subprj_id = $fetchp->subprj_id;
$prj_nm = $fetchp->pname;
$subprj_nm = $fetchp->spname;
$client_name = $fetchp->prmcontnm;
$bil_address = $fetchp->biladd;
$gstin = $fetchp->gstin;
$cusmail = $fetchp->cusmail;
$mobile_no = $fetchp->mobileno;
$dsgntn = $fetchp->dsgntn;
$dprtmnt = $fetchp->dprtmnt;
$approve_status = $fetchp->approved_status;
$stage_no = $fetchp->apprv_stage;
$deptid = getdeptid($con, $created_by); //- dipartment id

?>
<div id="page-wrapper">
  <section class="top-sec">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success p-3 text-center">CMC Client Details
          <span class="pull-right">
            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1,<?= $id ?>);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2,<?= $id ?>)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-xl"></i></a>
          </span>
        </h4>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <legend style="color: #5bc0de; ">
          <h5><b>CMC Client Details:</b></h5>
        </legend>

        <div class="col-lg-4">
          <div class="form-group">
            <label><strong>Organisation :</strong></label>
            <?php echo $org_name; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label><strong>created On :</strong></label>
            <?php echo $created_on; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label><strong>Project Name :</strong></label>
            <?php echo $prj_nm; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label><strong>Sub Project Name :</strong></label>
            <?php echo $subprj_nm; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label><strong>Client Name :</strong> </label>
            <?php echo $client_name; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>Client Address : </label>
            <?php echo $bil_address; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>Client GST : </label>
            <?php echo $gstin; ?>

          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>Client Contact Number : </label>
            <?php echo $mobile_no; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>Client Email : </label>
            <?php echo $cusmail; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>Client Designation : </label>
            <?php echo $dsgntn; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>Client Department : </label>
            <?php echo $dprtmnt; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label><strong>Created By :</strong></label>
            <?php echo $created_byName; ?>
          </div>
        </div>
      </div>
    </div>
    <!--action history start--->
    <?php
    $resultapp = mysqli_query($con, "SELECT DISTINCT 
            a.*,
            m.fullname AS empflnm
        FROM 
            `main_client_aprrove` a 
        LEFT JOIN 
            `mstr_emp` m ON a.`approve_by` = m.`id`

        WHERE  a.prjm_id = $id  ORDER BY a.id DESC");
    if ($resultapp) {
    ?>
     <div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body scrollable-msg">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr class="bg-success" id="disp1">
                                <th style="width: 73px;">Sl.NO</th>
                                <th>Status</th>
                                <th>Approved By</th>
                                <th>IP Address</th>
                                <th>Approved Date</th>
                                <th>Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $a = 0;
                            while ($ftchappv = $resultapp->fetch_object()) {
                                $a++;
                                $remark = $ftchappv->remark;
                                $emp_name =  $ftchappv->empflnm;
                                $stats = $ftchappv->status;
                                $ip_address = $ftchappv->ip_address;
                                $message_all = $ftchappv->dtlmsg;
                            ?>
                                <tr>
                                    <td><?php echo $a; ?></td>
                                    <td><b><i><?php echo $remark; ?></i></b></td>
                                    <td><?php echo $emp_name; ?></td>
                                    <td><?php echo $ip_address; ?></td>
                                    <td><?php echo date('d-m-Y H:i:s', strtotime($ftchappv->approve_date)); ?></td>
                                    <td><?php echo $message_all; ?></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div> <!-- <-- Close here -->
        </div>
    </div>
</div>

  </section>
</div>
<?php
    }
?>
<!--action history end --->
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
  function download_excelpdf(option) {

    if (option == 1) {
      var cmcid = "<?= $id; ?>";
      window.location.replace("view_client_pdf.php?cmcid=" + cmcid);
    }
    if (option == 2) {
      var cmcid = "<?= $id; ?>";
      window.location.replace("view_client_excel.php?cmcid=" + cmcid);
    }

  }
</script>