<?php
      require_once('../../auth.php');
      require_once('../../config.php');
      include_once('../../approvalmatrixfunction.php');
      require_once('../../new_header.php');
?>
<title>Meeting Types : Suryam Group</title>
<style type="text/css">
      @media (min-width: 320px) and (max-width: 767px){
            #listing_tableID thead{
                  position: sticky;
                  top: 0px;
                  z-index: 999;
                  background: #f9f9f9;
            }
      }
</style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-2">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="fw-bolder m-0 pt-1 text-center">MEETING TYPE</h4>
                     </div>
                  </div>
                  <!--...... table.... -->
                  <div class="panel-body p-0">
                     <div class="tab-content">
                           <div class="panel-body p-0" id="resultDetails">
                              <div class="tab-content">
                                 <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th>Sl No</th>
                                                <th>Meeting Type</th>
                                                <th>Created By</th>
                                                <th>Created On</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                                <?php
                                                      $qry = "SELECT x.*,y.`fullname` FROM `master_meeting_type` x, `mstr_emp` y WHERE X.`created_by`=y.`id` AND x.`status`='1'";
                                                      $res = mysqli_query($con,$qry);
                                                      $i = 1;
                                                      while($row = mysqli_fetch_object($res)){
                                                ?>
                                                      <tr>
                                                           <td><?= $i ;?></td>
                                                           <td><?= $row->meet_type ;?></td>
                                                           <td><?= $row->fullname ;?></td>
                                                           <td><?= date('d-m-Y g:i A', strtotime($row->created_on)) ;?></td>
                                                      </tr>
                                                <?php $i++; } ?>
                                          </tbody>
                                       </table>
                                       <div id="rows_count"></div>
                                    </div>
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

<?php require_once('../../new_footer.php'); ?>
