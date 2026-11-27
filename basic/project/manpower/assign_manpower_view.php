<?php
require_once('../../auth.php');
require_once('../../config.php');
// include_once('../../workflownotif.php');  // Workflow Notification 
// include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../new_header.php'); //-  for header
?>
<title>Manpower Assign View : Suryam Group</title>
<?php
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$id = $_GET['id'];
// echo $id;exit;
?>

<!-- To Fix table header -->
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center">Order Details
                    <span class="pull-right">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1,<?= $id ?>);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2,<?= $id ?>)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
            
                <h5><b>Assigned Manpower Details :-</b></h5>
                    <?php
                        $pr_id = $_GET['id'];
                        $mnpwr = mysqli_query($con, "SELECT `unique_id` FROM `prj_manpower_temp` WHERE `prj_id` = $pr_id ");
                        $ftchmnpwr = mysqli_fetch_object($mnpwr);

                        $qr = mysqli_query($con, "SELECT * FROM prj_manpower_temp WHERE prj_id = $pr_id ");
                        $cntr = mysqli_num_rows($qr);
                    ?>
                <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-dark">
                        <tr>
                            <th>Sl. No</th>
                            <th>District</th>
                            <th>Block</th>
                            <th>Gramapanchayat</th>
                            <th>Village</th>
                            <th>Habitat</th>
                            <th>Supervisor Assign</th>
                        </tr>
                    </thead>

                    <?php
                    $prid = $_GET['id'];
                    $sql_fetchm = mysqli_query($con, "SELECT 
                                                        x.habitat, 
                                                        x.sprv_assign, 
                                                        y.distname, 
                                                        z.blockname, 
                                                        a.gpname, 
                                                        b.villagename
                                                    FROM 
                                                        prj_manpower_person_assign_temp x
                                                    LEFT JOIN prj_district y ON x.did = y.id
                                                    LEFT JOIN prj_block z ON x.bid = z.id
                                                    LEFT JOIN prj_gpanchayat a ON x.gid = a.id
                                                    LEFT JOIN prj_village b ON x.vid = b.id
                                                    LEFT JOIN prj_manpower_temp d ON d.unique_id = x.unique_id
                                                    WHERE 
                                                       x.status='1'
                                                    ORDER BY 
                                                        x.id DESC LIMIT 1;");
                    $i = 1;

                    while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                        <tbody>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td>
                                    <?php
                                    if (isset($fetchm->distname)) {
                                        echo $fetchm->distname;
                                    } ?>
                                </td>
                                <td>
                                    <?php if (isset($fetchm->blockname)) {
                                        echo $fetchm->blockname;
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if (isset($fetchm->gpname)) {
                                        echo $fetchm->gpname;
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if (isset($fetchm->villagename)) {
                                        echo $fetchm->villagename;
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if (isset($fetchm->habitat)) {
                                        echo $fetchm->habitat;
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    $spr  = $fetchm->sprv_assign;
                                    $exp = explode(",", $spr);
                                    $cn  = count($exp);

                                    for ($ic = 0; $ic < $cn; $ic++) {
                                        $ft = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$exp[$ic]' ");
                                        $nf = mysqli_fetch_object($ft);
                                        if (isset($nf)) {
                                            $ss = $nf->fullname;
                                            if (isset($ss)) {
                                                echo $ss . ", ";
                                            }
                                        }
                                    }
                                    ?>
                                </td>
                            </tr>
                        </tbody>
                    <?php
                        $i++;
                    } ?>
                </table>
                </div>
                <div class="col-lg-12" style="border: 2px solid darkgrey;">
                    <div class="col-lg-4">
                        <h5><b>Project Manager :</b></h5>
                        <?php
                        $sql_fetchm = mysqli_query($con, "SELECT DISTINCT y.fullname FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id`= $prid AND x.project_manager = y.id");

                        while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                            <h5> <?php if (isset($fetchm->fullname)) {
                                        echo $fetchm->fullname;
                                    } ?></h5>
                        <?php } ?>
                    </div>

                    <div class="col-lg-4">
                        <h5><b>Project Co-ordinator :</b></h5>
                        <?php
                        $sql_fetchname = mysqli_query($con, "SELECT DISTINCT y.fullname FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id`= $prid AND x.project_crdntr = y.id");
                        while ($vname = mysqli_fetch_object($sql_fetchname)) {
                        ?>
                            <h5><?php if (isset($vname->fullname)) {
                                    echo $vname->fullname;
                                } ?></h5>
                        <?php } ?>
                    </div>

                    <div class="col-lg-4">
                        <h5><b>Site Employee :</b></h5>
                        <?php
                        $sql_fetchname = mysqli_query($con, "SELECT DISTINCT y.fullname FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id`= $prid AND x.site_empl = y.id");
                        while ($vname = mysqli_fetch_object($sql_fetchname)) {
                        ?>
                            <h5><?php if (isset($vname->fullname)) {
                                    echo $vname->fullname;
                                } ?></h5>
                        <?php } ?>
                    </div>
                </div>
                    
            </div>
        </div>
        <!--action history start--->
        <br><br>
        <?php
        $resultapp = mysqli_query($con, "SELECT DISTINCT 
            a.*,
            m.fullname AS empflnm
        FROM 
            `prj_manpower_history` a 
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
                        <div class="panel-body">
                                <table class="table table-striped table-bordered">
                                    <thead class="bg-success">
                                        <tr id="disp1">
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
                                                <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
                                                <td><?php echo $message_all; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            
                        </div> <!-- <-- Close here -->
                    </div>
                </div>
            </div>
<?php
        }
?>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        startclock();
    })
</script>
<script>
    $(document).ready(function() {
        $("#site_named").change(function() {
            var site_idm = $(this).val();
            var prj_id = '<?php echo $_GET['id'] ?>';
            if (site_idm != "") {
                $.ajax({
                    url: "view_manpower.php",
                    data: {
                        s_id: site_idm,
                        pid: prj_id
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        $("#vwman").html(resp);
                    }
                });
            } else {
                $("#vwman").html("<option value=''>------- Select --------</option>");
            }
        });
    });
</script>