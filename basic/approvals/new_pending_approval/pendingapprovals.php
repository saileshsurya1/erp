<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../conditionsformatrix.php'); ?>
<?php require_once('../../approvalmatrixfunction.php');
  include_once('functions.php');
  include_once('../../new_header.php'); 
 ?>

   <title>Pending Approvals : Suryam Group</title>
   <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
   <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

   <script>
      $(document).ready(function() { 
         startclock ();
         /*$(".backto-top-menu").click(function(){
            $(".pending-heading").toggle("slow");
         });*/

         $(".backto-top-menu").click(function(){
            $(".pending-heading").slideToggle("slow");
            if ($('.backto-top-menu i').hasClass('fa-chevron-down')) {
               $('.backto-top-menu i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
            }
            else {
              $('.backto-top-menu i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            }
         });
      });
   </script>
    <?php
    require_once('../../includes/pendingapprovals-button-css.php');
?>

         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-md-6">
                     <div class="p-approvals float-left">
                        <h3>Pending Approval</h3>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="backto-top-menu float-right"><i class="fa fa-chevron-down"></i></div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <div class="pending_panel">
                        <div class="pending-heading">
                           <!-- Nav tabs -->
                           <!-- Nav tabs -->
                           <ul class="nav nav-pills">
                              
                             <li class="asd">
                                 <a href="#Purchase" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>PURCHASE&nbsp;<span class="badge"><?php echo purRequests($con,$sessionid); ?></span></span>
                                 </a>
                              </li>
                              
                           </ul>
                           <!-- Tab panes -->
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="tab-content p-0">
                              
                              
                              <div class="col-lg-12 col-md-12 p-0" id="aprvtypes">
                              </div>
                              <div class="ccol-lg-12 col-md-12 p-0" id="aprvSection">
                              </div>
                           </div>
                        </div>
                        <!-- /.panel-body -->
                     </div>
                  </div>
               </div>
            </section>
            <!-- /#page-wrapper -->
         </div>
       <?php include_once('../../new_footer.php'); ?>
    

      <?php if(isset($_SESSION['types'])) { ?>
      <script type="text/javascript">
         $(document).ready(function(){
            var modules ='<?php echo $_SESSION['module']; ?>';
            $('a[href="'+modules+'"]').click();
            var types='<?php echo $_SESSION['types']; ?>';
            //aprvltypes(types);
            $('a[href="#'+types+'"]').click();
         });
      </script>
      <?php } ?>

      <script type="text/javascript">
         function hidecontent() {
           $("#aprvtypes").html('');
           $("#aprvSection").html('');
         }
      </script>

      <!-- Fetching Form Names -->
      <script type="text/javascript">
         function aprvltypes(types) {
            var module=$('li.asd.active >a').attr('href');
            $.ajax({
               url:"approval_types.php",
               data:{aprvtyps:types,module:module},
               type:'POST',
               success:function(result) {
                  var res = $.trim(result);
                  $("#aprvtypes").html(res);
                  $("#aprvSection").html('');
               }
            });
         }

         function setSessiondata(aprvtyp) {
            var module=$('li.asd.active >a').attr('href');
            $.ajax({
               url:"set_sessiondata.php",
               data:{aprvtyp:aprvtyp,module:module},
               type:'POST',
               success:function(result) {
                  var res = $.trim(result);
                  if(res!=''){
                     //document.location=res;
                     header("Location: res");
                        exit;
                  }
               }
            });
         }

         function getAprvlPage(aprvtyp) {
            //Tender Start
            setSessiondata(aprvtyp);
            if (aprvtyp == 'tendsearchreqall') {
               $.ajax({
                  url:"<?php echo SITE_URL; ?>/basic/approvals/tender/tendsearchaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            else if (aprvtyp == 'tendtechbidreqall') {
               $.ajax({
                  url:"tender/tendtechbidaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }      
            else if (aprvtyp == 'tendcostreqall') {
               $.ajax({
                  url:"tender/tendcostaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            else if (aprvtyp == 'tendtestreqall') {
               $.ajax({
                  url:"tender/tendtestaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            else if (aprvtyp == 'tendorderentry') {
               $.ajax({
                  url:"tender/oderentryapproval.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            //---------Tender SECTION Ends
            //NBI Start
            else if (aprvtyp == 'nbisearchreqall') {
               $.ajax({
                  url:"nbi/nbisearchaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            else if (aprvtyp == 'nbitechbidreqall') {
               $.ajax({
                  url:"nbi/nbitechbidaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }      
            else if (aprvtyp == 'nbicostreqall') {
               $.ajax({
                  url:"nbi/nbicostaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            else if (aprvtyp == 'nbitestreqall') {
               $.ajax({
                  url:"nbi/nbitestaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            //---------NBI SECTION Ends

            //Purchase Start
            else if (aprvtyp == 'purratereqall') {
               $.ajax({
                  url:"purchase/purrateaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if (aprvtyp == 'purcsreqall') {
               $.ajax({
                  url:"purchase/purcsaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if (aprvtyp == 'potermreqall') {
               $.ajax({
                  url:"purchase/purpotermaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            //Asset Section Starts Here..
            else if(aprvtyp == 'assetitemreq'){
               $.ajax({
                  url:"<?php echo SITE_URL; ?>/basic/approvals/asset/item_pend.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetfieldreq'){
               $.ajax({
                  url:"asset/field_entry_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetstockreq'){
               $.ajax({
                  url:"asset/stock_entry_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetstockassign'){
               $.ajax({
                  url:"asset/stock_assign_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            // else if(aprvtyp == 'assetstockassgn'){
            //    $.ajax({
            //       url:"asset/pr_stock_assaignment.php",
            //       success:function(result) {
            //          var res = $.trim(result);
            //          $("#aprvSection").html(res);
            //       }
            //    });
            // }

            // else if(aprvtyp == 'assetstocrec'){
            //    $.ajax({
            //       url:"asset/recovery_pend.php",
            //       success:function(result) {
            //          var res = $.trim(result);
            //          $("#aprvSection").html(res);
            //       }
            //    });
            // }

            // else if(aprvtyp == 'assetprocreq'){
            //   $.ajax({
            //       url:"asset/pr_pend.php",
            //       success:function(result) {
            //          var res = $.trim(result);
            //          $("#aprvSection").html(res);
            //       }
            //   });
            // }
            
            else if(aprvtyp == 'assetprocreq'){
              $.ajax({
                  url:"asset/procurement_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
              });
            }

            // else if(aprvtyp == 'assetmainreq'){
            //   $.ajax({
            //       url:"asset/aset_req_pending.php",
            //       success:function(result) {
            //          var res = $.trim(result);
            //          $("#aprvSection").html(res);
            //       }
            //   });
            // }
            
            else if(aprvtyp == 'assetmainreq'){ //----20-01-2024(Chinmayee)
               $.ajax({
                  url:"asset/maintenance_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            //Asset Section Ends Here..

            //Telecaller Strat
            else if (aprvtyp == 'telecaller_request'){
               $.ajax({
                  url:"telecaller/officer_approve.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            } 
         }
      </script>
      <!-- End of Fetching Form Names -->
      
      <script>
         function aprvActn(aprv,joid){
            window.location = '<?php echo SITE_URL; ?>/basic/approvals/project/aprvupdt.php?id='+joid+'&aprv='+aprv; 
         }
         
         function aprvActn2(aprvs,joid){
            window.location = '<?php echo SITE_URL; ?>/basic/approvals/project/aprvupdt2.php?id='+joid+'&aprvs='+aprvs; 
         }
      </script>
