<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php'; ?>
<title>Manage Import Statements : Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec animatePageIn" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-center">Statement Imports</h5>
                     <marquee>
                        <p class="mb-0 text-danger">Imports Bank Statement For Assignment</p>
                     </marquee>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/mngbankacc.php" class="btn btn-primary btn-xs fw-bolder">Bank Accounts </a>
                        <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/importbnk_statement.php" class="btn btn-success btn-xs"><strong>IMPORT BANK STATEMENT</strong></a>
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="tab-pane fade active in" id="listing_reqtab">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered" id="bnkaccs">
                              <thead>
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
                                    $result = mysqli_query($con,"SELECT x.*, y.organisation, z.accnm, a.fullname FROM `fin_statement_preview` x, `prj_organisation` y, `fin_bankaccount` z, `mstr_emp` a WHERE x.`orgnstn_id`=y.`id` AND x.`bnkacc_id`=z.`id` AND x.`upload_by`=a.`id` AND x.`status`='1' ORDER BY x.`id` DESC");
                                    $i=1;
                                    while($fetch=mysqli_fetch_object($result))
                                    {
                                    ?>
                                 <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->upload_dt; ?></td>
                                    <td><?php echo $fetch->organisation; ?></td>
                                    <td><?php echo $fetch->accnm; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                   <td><a href="<?php echo SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file; ?>" download><?php echo $fetch->upload_file; ?> </a></td>
                                    <td>
                                       <?php 
                                          if ($fetch->is_approved == 0) {
                                            echo "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
                                          }
                                          else if ($fetch->is_approved == 1) {
                                            echo "<span style='font-weight: bold; color: green;'>Approved</span>";
                                          }
                                          else {
                                            echo "<span style='font-weight: bold; color: red;'>Rejected</span>";
                                          }
                                          ?>
                                    </td>
                                    <td nowrap>
                                       <!-- <a href="addbankacc.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                       <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/vwstatement.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b><?php if (($fetch->is_approved == 0) && ($_SESSION['ERP_SESS_ID'] = '43' || $_SESSION['ERP_SESS_ID'] = '520') ) { echo "Review"; } else { echo "View"; } ?></b></a>
                                    </td>
                                 </tr>
                                 <?php $i++; } ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
   $(document).ready(function() {
     $('#bnkaccs').DataTable({
       pagingType: "full_numbers",
       stateSave: true
     }); 
   });
</script>