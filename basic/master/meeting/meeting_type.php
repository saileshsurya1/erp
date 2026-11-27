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
<?php
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $created_on = date('Y-m-d H:i:s');
   if(isset($_POST['meet_type_store'])) {
      $meet_type = $_POST['meet_type'];
      $query = "INSERT INTO `master_meeting_type` (`meet_type`,`created_by`,`created_on`,`status`) VALUES ('$meet_type','$sessionid','$created_on','1')";
      $sql = mysqli_query($con, $query);
      echo "<script>window.location.href = 'meeting_type.php'</script>";
   }
   if(isset($_POST['meet_type_edit'])) {
      $up_meet_id = $_POST['up_meet_id'];
      $up_meet_type = $_POST['up_meet_type'];
      $up_query = "UPDATE `master_meeting_type` SET `meet_type` = '$up_meet_type', `created_by` = '$sessionid', `created_on` = '$created_on' WHERE `id`='$up_meet_id'";
      $up_sql = mysqli_query($con, $up_query);
      echo "<script>window.location.href = 'meeting_type.php'</script>";
   }
?>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-2">
                     <div class="col-lg-2 col-md-2 col-sm-0 col-xs-0"></div>
                     <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">
                        <h4 class="fw-bolder m-0 text-center">MEETING TYPES</h4>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 text-right">
                        <a href="#" data-toggle="modal" data-target="#meetstypeModal" class="btn btn-primary btn-xs fw-bolder">ADD MEETING TYPE</a>
                        <div class="modal fade" id="meetstypeModal" tabindex="-1" role="dialog" aria-labelledby="meetstypelModalLabel" aria-hidden="true">
                         <div class="modal-dialog" role="document">
                           <div class="modal-content">
                             <div class="modal-header">
                               <h5 class="modal-title text-center fw-bolder" id="meetstypelModalLabel">Meeting Type Details Form
                               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                 <span aria-hidden="true">&times;</span>
                               </button></h5>
                             </div>
                             <div class="modal-body">
                                 <form name="form" method="post" class="form-row">
                                    <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
                                       <div class="form-group">
                                          <input type="text" name="meet_type" id="meet_type" value="" class="form-control" placeholder="Meet Type Details" autocomplete="off">
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                       <div class="form-group">
                                          <input type="submit" name="meet_type_store" Value="SUBMIT" class="btn btn-success">
                                       </div>
                                    </div>
                                 </form>
                             </div>
                           </div>
                         </div>
                        </div>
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
                                                <th class="text-center sorting">Sl No</th>
                                                <th class="text-center sorting">Meeting Type</th>
                                                <th class="text-center sorting">Created By</th>
                                                <th class="text-center sorting">Created On</th>
                                                <th class="text-center sorting">Operation</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                             <?php
                                                $qry = "SELECT x.*,y.`fullname` FROM `master_meeting_type` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC";
                                                $res = mysqli_query($con,$qry);
                                                $i = 1;
                                                while($row = mysqli_fetch_object($res)){
                                             ?>
                                                <tr class="text-center">
                                                   <td><?= $i ;?></td>
                                                   <td class="text-primary"><b><?= $row->meet_type ;?></b></td>
                                                   <td><?= $row->fullname ;?></td>
                                                   <td><?= date('d-m-Y g:i A', strtotime($row->created_on)) ;?></td>
                                                   <td>
                                                      <a href="#" data-toggle="modal" data-target="#meetstypeModalEdit<?= $row->id ?>" class="btn btn-success btn-xs fw-bolder"><i class="fa-solid fa-pen-to-square"></i> EDIT</a>
                                                      <div class="modal fade" id="meetstypeModalEdit<?= $row->id ?>" tabindex="-1" role="dialog" aria-labelledby="meetstypelModalLabelEdit" aria-hidden="true">
                                                       <div class="modal-dialog" role="document">
                                                         <div class="modal-content">
                                                           <div class="modal-header">
                                                             <h5 class="modal-title text-center fw-bolder" id="meetstypelModalLabelEdit">Meeting Type Edit Details Form
                                                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                               <span aria-hidden="true">&times;</span>
                                                             </button></h5>
                                                           </div>
                                                           <div class="modal-body">
                                                               <form name="form" method="post" class="form-row">
                                                                  <input type="hidden" name="up_meet_id" value="<?= $row->id ?>">
                                                                  <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
                                                                     <div class="form-group">
                                                                        <input type="text" name="up_meet_type" id="up_meet_type" value="<?= $row->meet_type ?>" class="form-control" placeholder="Meet Type Details" autocomplete="off">
                                                                     </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                                                     <div class="form-group">
                                                                        <input type="submit" name="meet_type_edit" Value="UPDATE" class="btn btn-warning">
                                                                     </div>
                                                                  </div>
                                                               </form>
                                                           </div>
                                                         </div>
                                                       </div>
                                                      </div>
                                                   </td>
                                                </tr>
                                             <?php $i++; } ?>
                                          </tbody>
                                       </table>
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
<script>

      // Sorting data
      $('.sorting').click(function () {
         var table = $(this).parents('table').eq(0)
         console.log(table);
         var rows = table.find('tr:gt(0)').toArray().sort(comparer($(this).index()))
         this.asc = !this.asc
         if (!this.asc) {
            rows = rows.reverse()
         }
         for (var i = 0; i < rows.length; i++) {
            table.append(rows[i])
         }
      })
      function comparer(index) {
         return function (a, b) {
            var valA = getCellValue(a, index), valB = getCellValue(b, index)
            return $.isNumeric(valA) && $.isNumeric(valB) ?
               valA - valB : valA.localeCompare(valB)
         }
      }
      function getCellValue(row, index) {
         return $(row).children('td').eq(index).html()
      }

   </script>