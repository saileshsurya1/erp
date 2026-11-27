<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 

require_once('../../new_header.php'); 
?>
<title>View Complaint Details: Suryam Group</title>

    <?php
        $id = $_GET['id'];
        $page_id= $_GET['page_id'];
        $sub_proj = $_GET['sub_proj'];
        if (isset($_GET['sub_proj']) == $sub_proj) {

            $sql_fetch = mysqli_query($con, "SELECT 
            a.*, 
            b.pname, 
            c.spname, 
            d.sname AS status, 
            e.sname, 
            f.distname, 
            g.blockname, 
            h.gpname, 
            i.villagename, 
            a.created_on AS created_dt, 
            k.cname, 
            m.fullname AS complaint_by_name, 
            o.organisation
        FROM 
            main_complaints a
        LEFT JOIN prj_project b ON a.costcent = b.id
        LEFT JOIN prj_subproject c ON a.sub_proj = c.id
        LEFT JOIN mstr_status d ON a.complaint_status = d.id
        LEFT JOIN prj_state e ON a.sid = e.id
        LEFT JOIN prj_district f ON a.did = f.id
        LEFT JOIN prj_block g ON a.bid = g.id
        LEFT JOIN prj_gpanchayat h ON a.gpid = h.id
        LEFT JOIN prj_village i ON a.vid = i.id
        LEFT JOIN main_complain_mstr k ON a.cid = k.id
        LEFT JOIN mstr_emp m ON a.complaintby_id = m.id
        LEFT JOIN prj_organisation o ON b.ptype_org = o.id
        WHERE 
    a.status = '1' 
    AND a.id = $id");
        } else {
            $sql_fetch = mysqli_query($con, " SELECT 
        a.*, 
        b.sname, 
        c.pname, 
        d.sname AS status, 
        a.created_on AS created_dt, 
        e.distname, 
        f.blockname, 
        g.gpname, 
        h.villagename, 
        m.fullname AS complaint_by_name, 
        o.organisation
    FROM 
        main_complaints a
    LEFT JOIN prj_state b ON a.sid = b.id
    LEFT JOIN prj_project c ON a.costcent = c.id
    LEFT JOIN mstr_status d ON a.complaint_status = d.id
    LEFT JOIN prj_district e ON a.did = e.id
    LEFT JOIN prj_block f ON a.bid = f.id
    LEFT JOIN prj_gpanchayat g ON a.gpid = g.id
    LEFT JOIN prj_village h ON a.vid = h.id
    LEFT JOIN mstr_emp m ON a.complaintby_id = m.id
    LEFT JOIN prj_organisation o ON b.ptype_org = o.id
    WHERE 
        a.status = '1' 
        AND a.id = $id ");
        }
        $fetch = mysqli_fetch_object($sql_fetch);

        $sqll_fetch = mysqli_query($con, " SELECT 
        a.*, 
        b.pname, 
        c.spname, 
        d.sname AS status, 
        e.sname, 
        f.distname, 
        g.blockname, 
        h.gpname, 
        i.villagename, 
        a.created_on AS created_dt, 
        j.habitatname, 
        k.cname
    FROM 
        main_complaints a
    LEFT JOIN prj_project b ON a.costcent = b.id
    LEFT JOIN prj_subproject c ON a.sub_proj = c.id
    LEFT JOIN mstr_status d ON a.complaint_status = d.id
    LEFT JOIN prj_state e ON a.sid = e.id
    LEFT JOIN prj_district f ON a.did = f.id
    LEFT JOIN prj_block g ON a.bid = g.id
    LEFT JOIN prj_gpanchayat h ON a.gpid = h.id
    LEFT JOIN prj_village i ON a.vid = i.id
    LEFT JOIN prj_order_add j ON a.hid = j.id
    LEFT JOIN main_complain_mstr k ON a.cid = k.id
    WHERE 
        a.status = '1' 
        AND a.id = $id
");

        $fetch1 = mysqli_fetch_object($sqll_fetch);

        ?>
        <div id="page-wrapper">
            <section class="top-sec" id="pageContent">
                <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center">
                    Complaint Details
                    <span class="pull-right">
                        <!-- Download PDF -->
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="download_excelpdf(1, <?= $id ?>);">
                            <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>

                        <!-- Download Excel -->
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="download_excelpdf(2, <?= $id ?>);">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>

                        <!-- Back Button Based on page_id -->
                        <?php if ($page_id == 1): ?>
                            <a  href="<?= SITE_URL ?>/basic/maintenance/manage_complaints/givencomplaints.php" class="btn btn-social-icon" data-toggle="tooltip" title="Go Back">
                                <i class="fa-solid fa-square-left fa-2xl"></i> 
                            </a>
                        <?php elseif ($page_id == 2): ?>
                            <a href="<?= SITE_URL ?>/basic/maintenance/manage_complaints/complaints_to_me.php" class="btn btn-social-icon" data-toggle="tooltip" title="Go Back">
                                <i class="fa-solid fa-square-left fa-2xl"></i>
                            </a>
                        <?php elseif ($page_id == 3): ?>
                            <a href="<?= SITE_URL ?>/basic/maintenance/manage_complaints/cmpltcomplaints.php" class="btn btn-social-icon" data-toggle="tooltip" title="Go Back">
                                <i class="fa-solid fa-square-left fa-2xl"></i>
                            </a>
                        <?php elseif ($page_id == 4): ?>
                            <a href="<?= SITE_URL ?>/basic/maintenance/manage_complaints/complaints_all.php" class="btn btn-social-icon" data-toggle="tooltip" title="Go Back">
                                <i class="fa-solid fa-square-left fa-2xl"></i>
                            </a>
                        <?php elseif ($page_id == 5): ?>
                            <a href="<?= SITE_URL ?>/basic/maintenance/manage_complaints/main_com_pending.php" class="btn btn-social-icon" data-toggle="tooltip" title="Go Back">
                                <i class="fa-solid fa-square-left fa-2xl"></i>
                            </a>
                        <?php elseif ($page_id == 6): ?>
                            <a href="<?= SITE_URL ?>/basic/maintenance/manage_complaints/all_complete_complaints.php">
                                <i class="fa-solid fa-square-left fa-xl"></i>
                            </a>
                       <?php else: ?>
                    <a href="vwcomplaint.php" >
                        <i class="fa-solid fa-square-left fa-xl"></i>
                    </a>
                        <?php endif; ?>
                    </span>
                </h4>
            </div>
        </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-xs-12">
                        <button id="track<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs pull-right"><strong>Track WorkReport</strong></button>
                        <script>
                            // This Script is Dynamic Hide/Show for "Tracking Report" Table
                            $(document).ready(function() {
                                $("#showtrack<?php echo $fetch->id; ?>").hide();

                                $("#track<?php echo $fetch->id; ?>").click(function() {
                                    $("#showtrack<?php echo $fetch->id; ?>").show();
                                });

                                $("#ctrack<?php echo $fetch->id; ?>").click(function() {
                                    $("#showtrack<?php echo $fetch->id; ?>").hide();
                                });
                            });
                        </script>
                    </div>
                    
                    <?php if (isset($msg)) {
                        echo "<i style=color:#33D15B;>" . "<strong>" . $msg . "</strong>" . "</i>";
                    } ?>
                    <div class="col-lg-12 col-md-12 col-xs-12">
                        <h4 class="fw-bolder text-info">Complaint Ticket Number: <?php echo $fetch->ticket_number ?></h4>
                    </div>
                    <div class="col-lg-12 col-md-12 col-xs-12">
                        <h5 class="fw-bolder text-primary">Complaint Under Project:</h5>
    
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="CostCenter">Project Name: </label>
                                <?php echo $fetch->pname; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="CostCenter">SubProject Name: </label>
                                <?php echo $fetch->spname; ?>
                            </div>
                        </div>    
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5><b style="color: #148c98; margin-left: 20px;">Site Details Complaint Related To:</b></h5>

                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="State">State: </label>
                                <?php echo $fetch->sname; ?>
                            </div>
                         </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="District">District: </label>
                                <?php echo $fetch->distname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Block">Block: </label>
                                <?php echo $fetch->blockname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="GramPanchayat">Gram Panchayat: </label>
                                <?php echo $fetch->gpname; ?>
                            </div>
                        </div>
                       <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                                <label for="Village">Village: </label>
                                <?php echo $fetch->villagename; ?>
                            </div>
                       </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Village">Habitat: </label>
                            <?php if (isset($fetch1->habitatname)) {
                                echo $fetch1->habitatname;
                            } else {
                                echo $fetch->hid;
                            } ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                             <div class="form-group">
                                <label for="bfrwrkpic">Complain Image: </label>

                                <?php

                                if ($fetch->bfrwrkpic != '') {

                                ?>

                                    <a href="../images/beforewrk/<?php echo $fetch->bfrwrkpic; ?>" target="_blank">

                                        <img src="../images/beforewrk/<?php echo $fetch->bfrwrkpic; ?>" width="100px" height="100px">

                                    </a>

                                <?php

                                } else {

                                    echo "No Image";
                                }

                                ?>

                            </div>
                     </div>
                     <div class="clearfix"></div>
                    <h5><b style="color: #148c98; margin-left: 20px;">Complaint Description:</b></h5>

                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="">Customer's Contact Number: </label>
                            <?php echo $fetch->cuscontact; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="">Issue: </label>
                            <?php echo $fetch->complaint; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="">Organisation Name: </label>
                            <?php echo $fetch->organisation; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="">Complaint Type: </label>
                            <?php echo $fetch->cname; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="">Complaint Status: </label>
                            <span style="color: #ff0000; font-weight: bold;"><?php echo $fetch->status; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="">Complaint Raised On: </label>
                            <?php
                            $dt = $fetch->created_dt;
                            echo date("d-m-Y H:i:s A", strtotime("$dt"));
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="">Closing Duration of The Complaint: </label>
                            <?php echo $fetch->clsdur . " Days"; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">    
                        <div class="form-group">
                            <label for="">Total Unit Assigned of The Complaint: </label>
                            <?php echo $fetch->usdhbtt; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="">Created By: </label>
                            <?php echo $fetch->complaint_by_name; ?>
                        </div>
                    </div>
              
                    </div>
        
                    <div class="col-lg-12 col-md-12 col-xs-12">                    
                        <table class="table table-striped" id="showtrack<?php echo $fetch->id; ?>" border='5' bordercolor="<?php echo $color; ?>">
                                <tr>
                                    <th>SlNo</th>
                                    <th>Report By</th>
                                    <th>Work Update</th>
                                    <th>Status</th>
                                    <th>Reported Date</th>
                                    <th><button id="ctrack<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                                </tr>
                                <?php
                                $selqry = mysqli_query($con, "SELECT x.wrkdtls,x.created_on,x.empfname,y.sname,x.id FROM `main_sitereports` x, `mstr_status` y WHERE x.`complaint_status`= y.`id` AND x.`complaint_id` = " . $fetch->id . " AND x.status='1'");
                                $k = 1;

                                while ($fchqry = mysqli_fetch_object($selqry)) {
                                ?>

                                    <tr>
                                        <td><?php echo $k; ?></td>
                                        <td><?php echo $fchqry->empfname; ?></td>
                                        <td><?php echo $fchqry->wrkdtls; ?></td>
                                        <td><?php echo $fchqry->sname; ?></td>
                                        <td><?php echo date('d-m-Y H:i:s A', strtotime($fchqry->created_on)); ?></td>
                                        <td>
                                            <a href="vw_site_visit_complaint.php?id=<?php echo $fchqry->id; ?>&sub_proj=<?php echo $fetch->sub_proj; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View Details</b></a>
                                        </td>
                                        <td>&nbsp;</td>
                                    </tr>
                                <?php $k++;
                                }   ?>
                        </table>
                    </div>
                </div>
            </section>
        </div>
        <?php require_once('../../new_footer.php'); ?>
   
    <script>
        function download_excelpdf(option) {

            if (option == 1) {
                var cmcid = "<?= $id; ?>";
                window.location.replace("vwcomplaint_pdf.php?cmcid=" + cmcid);
            }
            if (option == 2) {
                var cmcid = "<?= $id; ?>";
                window.location.replace("vwcomplaint_excel.php?cmcid=" + cmcid);
            }

        }
    </script>

