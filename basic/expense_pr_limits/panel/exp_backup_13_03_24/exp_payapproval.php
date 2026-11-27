<?php 
  require_once('../../auth.php'); 
  require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible 
  require_once('../../config.php'); 
  require_once '../../new_header.php';
?>

    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <!-- fetch of Amount Ranges -->
    <script type="text/javascript">
      function getAmounts(stat) {
        $.ajax({
          url:"exp_amounts.php",
          data:{sts:stat},
          type:'POST',
          success:function(result) {
            //alert(result);
            var res = $.trim(result);
            $("#vwAmts").html(res);
          }
        });
      }
    </script>

<div id="page-wrapper">
   <section class="top-sec" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
              <div class="panel-heading clearfix p-0">     
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center">Payment Approval</h4>
                  </div>                     
              </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="tab-pane fade active in" id="listing_reqtab">
                        <div class="panel-heading">
                          <div class="row">
                           <div class="form-row">
                            <div class="col-lg-12">
                              <div class="panel panel-default">
                                <!-- /.panel-heading -->
                                  <div class="panel-body">
                                    <ul class="nav nav-pills">
                                      <li class="m-1"><a data-toggle="tab" href="#pending" onclick="getAmounts('pending')" class="btn btn-outline btn-primary">Pending</a></li>
                                    <?php // if ($_SESSION['ERP_SESS_ID'] == '215') { ?>
                                      <li class="m-1"><a data-toggle="tab" href="#holdobj" onclick="getAmounts('holdobj')" class="btn btn-outline btn-primary">Hold / Object</a></li>
                                    <?php // } ?>
                                    </ul>
                                    <div class="tab-content" id="vwAmts">
                                    </div>
                                  </div>
                                <!-- /.panel-body -->
                              </div><!-- /.panel -->
                            </div>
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