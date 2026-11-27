<?php 
require_once('../auth.php');
require_once('../config.php'); 
require_once ('../new_header.php');
?>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script>
  $(document).ready(function() {
     $('#tbl1').DataTable({
        pagingType: "full_numbers",
        stateSave: true
     });
  });
</script>
<div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <ul class="nav nav-tabs">
                              <li class="active"><a href="#tab-info-4" data-toggle="tab" aria-expanded="true">All</a></li>
                             
                           </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder text-center">Manage Status</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1" style="padding-top: 5px;">
                                <a href="addstatus.php" class="btn btn-primary btn-xs fw-bolder">Add Status</a>
                            </div>
                        </div>
                     </div>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                           <div class="tab-pane fade active in" id="tab-info-4">
                                <div class="panel-heading">
                                   <div class="row">
                                      <form class="" name="search" method="get" action="">
                                           
                                      </form>
                                   </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="tbl1">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th>SN</th>
                                                <th>Status Name</th>
                                                <th>Status Value</th>
                                                <th>Created On</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = mysqli_query($con,"SELECT * FROM `mstr_status`"); 
                                            $i = 1;
                                            while($fetch=mysqli_fetch_object($result))
                                            {
                                            ?>
                                            <tr> 
                                                <td><?php echo $i; ?></td> 
                                                <td><?php echo $fetch->sname; ?></td>
                                                <td><?php echo $fetch->svalue; ?></td>
                                                <td><?php echo $fetch->created_on; ?></td>
                                            </tr> 
                                            <?php  $i++; } ?>
                                            
                                        </tbody>
                                    </table>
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

<?php require_once('../new_footer.php'); ?>

