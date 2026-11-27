<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
    require_once('../../new_header.php'); //-  for header
?>
<title>View CMC Project Details </title>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $created_on = date('Y-m-d H:i:s'); // dynamic approval

    $prj_id = $_GET['pid'];
    $subprj_id = $_GET['sub_id'];
    $habitat = $_GET['habitat'];
  
    $test = "SELECT 
            b.id  AS order_id,
            NULL AS  main_id,
            a.created_by AS created_by,
            a.project_name   AS project_id,
            c.sp_name        AS subprj_id,
            b.did     AS district_id,
            b.bid     AS block_id,
            b.gid     AS gp_id,
            b.vid     AS village_id,
            b.habitatname AS habitat_name,
            b.qty AS unit,
            pd.distname AS dist_name,
            pb.blockname AS blk_name,
            pg.gpname AS gp_name,
            pv.villagename AS vlg_name,
            pst.sname   AS state_name,
            po.organisation    AS organisation,
            pr.pname           AS pname,
            ps.spname          AS spname
            
        FROM prj_order a
        LEFT JOIN prj_order_add b 
            ON b.unique_id = a.unique_id
        LEFT JOIN prj_order_details c 
            ON c.unique_id = a.unique_id
        LEFT JOIN prj_organisation po
            ON po.id = a.orgn_name
        LEFT JOIN prj_project pr 
            ON pr.id = a.project_name
        LEFT JOIN prj_subproject ps 
            ON ps.id = c.sp_name
        LEFT JOIN prj_district pd
            ON pd.id = b.did
        LEFT JOIN prj_block pb 
            ON pb.id = b.bid
        LEFT JOIN prj_gpanchayat pg
            ON pg.id = b.gid
        LEFT JOIN prj_village pv
            ON pv.id = b.vid
        LEFT JOIN prj_state pst
            ON pst.id = b.sid    
        WHERE pr.ptype = 'EPC'
        AND pr.status = '1'
        AND ps.status = '1'
        AND a.project_name = '$prj_id'
        AND c.sp_name = '$subprj_id'
        AND b.habitatname = '$habitat'

        UNION ALL

        SELECT 
            NULL AS  order_id,
            x.id  AS main_id,
            x.create_by AS created_by,
            x.project_id       AS project_id,
            x.subprj_id        AS subprj_id,
            x.did     AS district_id,
            x.bid     AS block_id,
            x.gid     AS gp_id,
            x.vid     AS village_id,
            x.habitatname AS habitat_name,
            x.qty AS unit,
            d.distname AS dist_name,
            bk.blockname AS blk_name,
            g.gpname AS gp_name,
            v.villagename AS vlg_name,
            s.sname   AS state_name,
            o.organisation     AS organisation,
            p.pname            AS pname,
            sp.spname          AS spname
            
        FROM main_prj_add x
        LEFT JOIN prj_project p 
            ON p.id = x.project_id
        LEFT JOIN prj_subproject sp 
            ON sp.id = x.subprj_id
        LEFT JOIN prj_organisation o 
            ON o.id = x.organisation    
        LEFT JOIN prj_district d
            ON d.id = x.did
        LEFT JOIN prj_block bk 
            ON bk.id = x.bid
        LEFT JOIN prj_gpanchayat g
            ON g.id = x.gid
        LEFT JOIN prj_village v
            ON v.id = x.vid
        LEFT JOIN prj_state s
            ON s.id = x.sid   
        WHERE p.ptype = 'EPC'
        AND p.status = '1'
        AND sp.status = '1'
        AND x.project_id = '$prj_id'
        AND x.subprj_id = '$subprj_id'
        AND x.habitatname = '$habitat' ";

    $result = mysqli_query($con,$test);
    $fetch = mysqli_fetch_object($result);

    $org_nm = $fetch->organisation;
    $prj_nm = $fetch->pname;
    $sprj_nm = $fetch->spname;
    $st_nm = $fetch->state_name;
    $dist_nm = $fetch->dist_name;
    $block_nm = $fetch->blk_name;
    $gp_nm = $fetch->gp_name;
    $vlg_nm = $fetch->vlg_name;
    $habitat_nm = $fetch->habitat_name;
    $qty = $fetch->unit;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-2 text-center">CMC Project View Details
                    <span class="pull-right">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1,<?= $id ?>);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2,<?= $id ?>)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-lg"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <legend style="color: #5bc0de; ">
                    <h5><b>CMC Project Details:</b></h5>
                </legend>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Organisation Name :</strong></label>
                        <?php echo $org_nm; ?>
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
                        <label><strong>Subproject Name :</strong></label>
                        <?php echo $sprj_nm; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>State Name :</strong></label>
                        <?php echo $st_nm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>District Name :</strong></label>
                        <?php echo $dist_nm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Block Name :</strong></label>
                        <?php echo $block_nm; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Grampanchayat Name :</strong></label>
                        <?php echo $gp_nm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Village Name :</strong></label>
                        <?php echo $vlg_nm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Habitat :</strong></label>
                        <?php echo $habitat_nm; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Unit :</strong></label>
                        <?php echo $qty; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Raised By :</strong></label>
                        <?php echo $created_bynm; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="table-responsive">
                <table class="table table-bordered text-center ">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Sl.no</th>
                            <th class="text-center">Testing Type</th>
                            <th class="text-center">Type Of Project</th>
                            <th class="text-center">Periodic Testing</th>
                            <th class="text-center">Person Assigned</th>
                            <th class="text-center">Mode</th>
                            <th class="text-center">Initial Month/Week</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $result = mysqli_query($con, "SELECT * FROM `main_test` WHERE `project_id` = '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat' AND status='1'");
                            $result1 = mysqli_query($con, "SELECT * FROM `main_backwash` WHERE `project_id` = '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat' AND status='1'");
                            $i = 1;

                            if (mysqli_num_rows($result) == 0 && mysqli_num_rows($result1) == 0) {
                                ?>
                                <tr>
                                    <td colspan="7" class="text-center text-danger">
                                        <b>Record Not Found</b>
                                    </td>
                                </tr>
                                <?php
                            } else {

                                if (mysqli_num_rows($result) > 0) {
                                    while ($fetch = mysqli_fetch_object($result)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo "Test Assignment"; ?></td>
                                                <td><?php echo $fetch->project_type; ?></td>
                                                <td><?php echo $fetch->req_testing; ?></td>
                                                <td><?php
                                                    $fullname_query = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->assign_person'");

                                                    $fetch_fullname = mysqli_fetch_object($fullname_query);
                                                    echo $fetch_fullname->fullname;
                                                    ?></td>
                                                <td><?php echo $fetch->mode; ?></td>

                                                <td><?php echo $fetch->initial_month; ?></td>
                                            </tr>
                                        <?php 
                                        $i++;
                                    }
                                }
                                if (mysqli_num_rows($result1) > 0) {
                                    while ($fetch_back = mysqli_fetch_object($result1)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo "Back Wash"; ?></td>
                                                <td></td>
                                                <td><?php echo $fetch_back->req_testing; ?></td>
                                                <td><?php
                                                    $fullname_query = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_back->assign_person'");

                                                    $fetch_fullname = mysqli_fetch_object($fullname_query);
                                                    echo $fetch_fullname->fullname;

                                                    ?></td>
                                                <td><?php echo $fetch_back->mode; ?></td>
                                                <td><?php echo $fetch_back->weekday; ?></td>
                                            </tr>
                                        <?php 
                                        $i++;
                                    }
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>