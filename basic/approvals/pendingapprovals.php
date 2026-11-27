<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php include_once('conditionsformatrix.php'); ?>

<?php require_once('../approvalmatrixfunction.php');

  include_once('functions.php');
  include_once('../new_header.php'); 
  include "../misapprovalcount.php";
  include "../manufacturing_approval.php";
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
    require_once('../includes/pendingapprovals-button-css.php');?>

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
                   <div class="col-lg-12 col-md-12 mb-2">
                       <div class="pending_panel border-bottom">
                           <div class="pending-heading">
                               <ul class="nav nav-pills">
                                      <li class="asd">
                                    <a href="https://mis.dev-test-erp.co.in/" target="_blank" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>MIS&nbsp;<span class="badge"><?php  echo $totalMISCount; ?></span></span>
                                    </a>
                                </li>
                                <li class="asd">
                                    <a href="https://manufacturing.dev-test-erp.co.in" target="_blank" class="fancy-button px-2 py-2 w-100" onclick="hidecontent(this)"><span>Manufacturing &nbsp;<span class="badge"><?php echo ttl_approval(); ?></span></span>
                                    </a>
                                </li>
                               </ul>
                           </div>
                       </div>
                   </div>
                  <div class="col-lg-12 col-md-12">
                     <div class="pending_panel">
                        <div class="pending-heading">
                           <!-- Nav tabs -->
                           <!-- Nav tabs -->
                           <ul class="nav nav-pills">
                              <li class="asd"><a href="#Tender" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>TENDER &nbsp;<span class="badge"><?php echo tendRequests($con,$sessionid); ?></span></span></a></li>
                              <li class="asd"><a href="#NBI" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>NBI<span class="badge"><?php echo nbiRequests($con,$sessionid); ?></span></span></a></li>
                              <li  class="asd"><a href="#Project" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>PROJECT&nbsp;<span class="badge"><?php if(projtotall($con,$jobapp,$drawapp)){ echo projtotall($con,$jobapp,$drawapp); }?></span></span></a></li>
                             <li class="asd">
                                 <a href="#Purchase" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>PURCHASE&nbsp;<span class="badge"><?php echo purRequests($con,$sessionid); ?></span></span>
                                 </a>
                              </li>
                              <li class="asd">
                                 <a href="#Expense" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>EXPENSE&nbsp;<span class="badge"><?php if(cntTotPenExp($con,$sessionid) > 0){ echo cntTotPenExp($con,$sessionid); }?></span></span>
                                 </a>
                              </li>
                              <li class="asd"><a href="#Maintenance" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>Maintenace <span class="badge">
                                 <?php 
                                        echo total_cmcprj($con, $sessionid) + cmccomp_assign($con, $sessionid) + sitereport_pending($con, $sessionid);
                                    ?></span></span></a>
                              </li>
                              <li class="asd"><a href="#CRMWTP" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>CRMWTP 
                                 <?php  
                                 if(crmwtp_totalpending($con,$bill_approve,$bill_approve_ded)){?> <span class="badge"> <?php  echo crmwtp_totalpending($con,$bill_approve,$bill_approve_ded);?></span><?php } ?></span></a>
                              </li>
                               <li class="asd"><a href="#HR" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>HR &nbsp;<span class="badge"><?php if(ttl_hr($con,$depts,$sessionid,$loc_typs,$h_levels,$repo_prsns,$supadm,$loc_ids,$ldtt)){ echo ttl_hr($con,$depts,$sessionid,$loc_typs,$h_levels,$repo_prsns,$supadm,$loc_ids,$ldtt); } ?></span></span></a></li>
                                <li class="asd"><a href="#Retail" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>RETAIL</a></li>
                                
                                 <li class="asd"><a href="#Hitomi" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>HITOMI <span class="badge"><?php if(hitomiRequests($con,$sessionid)>0){ echo hitomiRequests($con,$sessionid);} ?></span></span></a></li>
                                 <li class="asd"><a href="#Telecaller" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>TELE CALLER <span class="badge"><?php if(total_telecaller($con,$sessionid)){ echo total_telecaller($con,$sessionid);}?></span></span></a></li>
                                 <li class="asd"><a href="#mySales" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>SALES DPR&nbsp;<span class="badge"><?php if(SALES($con,$sessionid)>0) {?><?php echo SALES($con,$sessionid);?><?php } ?></span></span></a>
                              </li>
                              <li class="asd"><a href="#myspecialcase" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>SPECIAL DPR&nbsp;<span class="badge"><?php if(specialcase($con,$sessionid)>0) {?><?php echo specialcase($con,$sessionid);?><?php } ?></span></span></a>
                              </li>
                               <li class="asd"><a href="#Letter" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>LETTER <span class="badge"><?php if( TotalLtr($con,$sessionid) >0) {echo TotalLtr($con,$sessionid);} ?></span></span></a></li>
                               <li class="asd">
                                 <a href="#Asset" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>ASSET <span class="badge"><?php if(totalAsset($con,$sessionid)){ echo totalAsset($con,$sessionid);}?></span></span>
                                 </a>
                              </li>
                              <li class="asd"><a href="#TargetVsAchievement" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>Tgt Vs Ach<span class="badge"><?php if(totalTarVsAch($con,$sessionid)){ echo totalTarVsAch($con,$sessionid);}?></span></span></a></li>
                              

                              
                              <li class="asd"><a href="#Resco" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>RESCO <span class="badge"><?php if(Alltotal_of_resco_cunt($con,$sessionid)>0){ echo Alltotal_of_resco_cunt($con,$sessionid);} ?></span></span></a></li>
                              

                              <li class="asd"> <a href="#Collection" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"> <span>COLLECTION <?php

                                    if ( colltotalpending($con,$sessionid)>0 ) 
                                    {  
                                    ?> <span class="badge"><?php echo colltotalpending($con,$sessionid);?></span> <?php 
                                    }
                               
                                ?> </span> </a> 
                            </li>
                            <!-- general approval STARTS gHere -->
                                 <li class="asd"><a href="#GeneralApproval" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>GENERAL<span class="badge"><?php if(genaprvlpend($con,$sessionid)){ echo genaprvlpend($con,$sessionid);}?></span></span></a></li>
                              <!-- general approval ENDS gHere -->
                               <!-- IT Development STARTS gHere -->
                                 <li class="asd"><a href="#Itdevelopment" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>IT DEV<span class="badge"><?php if(Totalcomplain($con,$sessionid)>0){ echo Totalcomplain($con,$sessionid);} ?></span></span></a></li>
                              <!-- IT Development ENDS gHere -->
                                <!-- DD-CRM Start -->
                                <li class="asd"><a href="#ddcrm" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>DD CRM<span class="badge"><?php if(Totalddcrm($con,$sessionid)>0){ echo Totalddcrm($con,$sessionid);} ?></span></span></a></li>
                                   
                                <!-- DD-CRM ENDS gHere -->
                                <!-- Factory CRM Start -->
                                <li class="asd"><a href="#factory_crm" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>Factory CRM<span class="badge"><?php if(Totalfactorycrm($con,$sessionid)>0){ echo Totalfactorycrm($con,$sessionid);} ?></span></span></a></li>
                                <!-- Factory CRM End -->
                                <!-- Added by Rakesh for Penalty module dt:06/09/24-->
                                <li class="asd"><a href="#penalty" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>PENALTY&nbsp;<span class="badge"><?php if(TotalPenalty($con,$sessionid)>0) { echo TotalPenalty($con,$sessionid); } ?></span></span></a></li>
                                <!-- End by Rakesh for Penalty module dt:06/09/24-->
                                <!-- Added by Rakesh for Penalty module dt:06/09/24-->
                                <li class="asd"><a href="#waveoff" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>WAVE OFF&nbsp;<span class="badge"><?php if(Totalwaveoff($con,$sessionid)>0) {echo Totalwaveoff($con,$sessionid); } ?></span></span></a></li>
                                 <!-- End by Rakesh for Penalty module dt:06/09/24-->
                                 <li class="asd">
                                    <a href="#Insurance" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>INSURANCE&nbsp;<span class="badge"><?php  if(cntTotPenInsc($con,$sessionid) > 0){ echo cntTotPenInsc($con,$sessionid); }?></span></span>
                                     </a>
                                </li>
                                <li class="asd">
                                    <a href="#Meeting" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>MEETING&nbsp;<span class="badge"><?php  if(cntTotPenMeet($con,$sessionid) > 0){ echo cntTotPenMeet($con,$sessionid); }?></span></span>
                                    </a>
                                </li>
                                <li class="asd">
                                    <a href="#Audit" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>Audit&nbsp;<span class="badge"><?php  if(TotalAuditData($con,$sessionid) > 0){ echo TotalAuditData($con,$sessionid); }?></span></span>
                                    </a>
                                </li>
                                 <li class="asd">
                                    <a href="<?php echo SITE_URL; ?>/basic/mng_format_control/all_format_control_list.php?lo_type=pending" target="_blank" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>Format Controll&nbsp;<span class="badge"><?php  if(format_count($con,$sessionid) > 0){ echo format_count($con,$sessionid); }?></span></span>
                                    </a>
                                </li>
                                <li class="asd">
                                    <a href="#Inventory" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>Inventory&nbsp;<span class="badge"><?php  if(TotalInventoryData($con,$sessionid) > 0){ echo TotalInventoryData($con,$sessionid); }?></span></span>
                                    </a>
                                </li>
                                <li class="asd">
                                    <a href="#DirectCustomer" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>Direct Customer&nbsp;<span class="badge"><?php  if(TotalDirectCustomerData($con,$sessionid) > 0){ echo TotalDirectCustomerData($con,$sessionid); }?></span></span>
                                    </a>
                                </li>
                                <li class="asd"><a href="#Master" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>Master <span class="badge"><?php if(TotalMaster($con,$sessionid)){ echo TotalMaster($con,$sessionid);}?></span></span></a></li>
                                <li class="asd"><a href="#Amendment" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>AMENDMENT&nbsp;<span class="badge"><?php if(amendment($con,$sessionid)>0) {?><?php echo amendment($con,$sessionid);?><?php } ?></span></span></a>
                                
                                <li class="asd"><a href="#Rent" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>RENT <span class="badge"><?php if(rentRequests($con,$sessionid)>0){ echo rentRequests($con,$sessionid);} ?></span></span></a></li>
                                <li class="asd"><a href="#Finance" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent(this)"><span>FINANCE<span class="badge"><?php if(finRequests($con,$sessionid,$adtn,$pndngassign_status,$recheckid,$adttn,$myhold) > 0){ echo finRequests($con,$sessionid,$adtn,$pndngassign_status,$recheckid,$adttn,$myhold); }?></span></span></a></li>
                               

                              </li>
                                
                           </ul>
                           <!-- Tab panes -->
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="p-0">
                               <p class="tab-content-1"></p>
                              
                              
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
       <?php include_once('../new_footer.php'); ?>
    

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
         function hidecontent(ele) {
           $("#aprvtypes").html('');
           $("#aprvSection").html('');
           $(".tab-content-1").html('');
           var module=$(ele).attr('href');
           $.ajax({
               url:"get_approval_types.php",
               data:{module:module},
               type:'POST',
               beforeSend: function() {
                        $('.tab-content-1').html('<h4 class="text-center text-danger">Loading...</h4>');
                    }, 
               success:function(result) {
                  var res = $.trim(result);
                  $(".tab-content-1").html(res);
                  
               }
            });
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

            /*Purchase Start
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
            else if (aprvtyp == 'mrnreqall') {
               $.ajax({
                  url:"purchase/purmrnaprvl.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }*/
            else if (aprvtyp == 'poreplanall') {
              $.ajax({
                url:"purchase/poreplanaprvl.php",
                success:function(result) {
                  var res = $.trim(result);
                  $("#aprvSection").html(res);
                }
              });
            }
            else if (aprvtyp == 'vendorassn') {
               $.ajax({
                  url:"<?php echo SITE_URL;?>/basic/purchase/panel/vendor_assessment/pending_aprvl_vendor_assessment.php",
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
            
            /*else if(aprvtyp == 'assetmainreq'){ //----20-01-2024(Chinmayee)
               $.ajax({
                  url:"asset/maintenance_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }*/
            else if(aprvtyp == 'assetrecovreq'){ //----01-04-2024(Chinmayee)
               $.ajax({
                  url:"asset/recovery_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            
            else if(aprvtyp == 'assetinsurancereq'){ //----06-04-2024(Chinmayee)
               $.ajax({
                  url:"asset/insurance_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            
            else if(aprvtyp == 'assetpollutionreq'){
               $.ajax({
                  url:"asset/pollution_pending.php",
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
            } else if (aprvtyp == 'pendMeeting') {
              $.ajax({
                url:"<?php echo SITE_URL; ?>/basic/master/meeting/pending_meeting_approval.php",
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
