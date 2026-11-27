<?php require_once('auth.php'); ?>

<?php require_once('config.php'); ?>

<?php require_once 'new_header.php' ?>

<link href="<?php echo SITE_URL; ?>/basic/css/pending-actions.css" rel="stylesheet">



<div id="page-wrapper">

   <section class="top-sec">

   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-4">

         <div class="form-group btn-showcase">

            <button class="btn btn-pill btn-dashboard-hover mb-1" type="button">All</button>

            <a class="btn btn-pill btn-dashboard-hover btn-primary mb-1" href="pending_actions.php" role="button" data-filter=".prnding">Pending Actions</a>

            <!-- <button class="btn btn-pill btn-dashboard-hover mb-1" type="button" data-filter=".prnding">Pending Actions</button> -->

            <a class="btn btn-pill btn-dashboard-hover mb-1" href="dashboard.php" role="button" data-filter=".report">Report</a>

            <a class="btn btn-pill btn-dashboard-hover mb-1" href="dashboard.php" role="button" data-filter=".form">Form</a>

            <a class="btn btn-pill btn-dashboard-hover mb-1" href="dashboard.php" role="button" data-filter=".setting">Setting</a>

         </div>

      </div>



      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

         <div class="panel panel-info">

            <!-- .panel-heading -->

            <div class="panel-body p-1">

               <div class="panel-group" id="accordion">

                  <!---------pending approvals------------------>

                  <div class="panel panel-default">

                  

                     <div id="pendingapproval" class="panel-collapse collapse in" aria-expanded="true">

                        <div class="panel-body p-1">

                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                              <h3 class="fw-bolder m-0">Pending Approvals</h3>

                             <div class="pending_panel">

                                <div class="pending-heading">

                                   <!-- Nav tabs -->

                                   <ul class="nav nav-pills parent-panel">

                                      <li><a class="fancy-button px-2 py-2" data-attr="TENDER"><span>TENDER <span class="badge">5</span></span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="NBI"><span>NBI <span class="badge">6</span></span></a></li>

                                     <li>

                                       <a class="fancy-button px-2 py-2" data-attr="PROJECT"><span>PROJECT</span><span class="badge">8</span></a>

                                    </li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="PURCHASE"><span>PURCHASE </span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="MAINTENANCE"><span>MAINTENANCE</span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="CRMWTP"><span>CRMWTP</span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="COLLECTION"><span>COLLECTION</span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="HR"><span>HR</span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="RETAIL"><span>RETAIL</span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="RESCO"><span>RESCO</span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="LETTER"><span>LETTER</span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="ASSET"><span>ASSET</span></a></li>

                                      <li><a class="fancy-button px-2 py-2" data-attr="MASTER"><span>MASTER</span></a></li>

                                   </ul>

                                   <!-- Tab panes -->

                                </div>

                                <!-- /.panel-heading -->

                                <div class="panel-body p-1">

                                   <div class="tab-content p-0">

                                      <div class="child-panel d-none" data-value="TENDER">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">TENDER</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                   <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#tender-sear1" role="tab"><span>Searching <span class="badge">0</span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#tender-bidding" role="tab"><span>Tech Bidding <span class="badge">0</span></span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#tender-costing" role="tab"><span>Costing <span class="badge">0</span></span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#tender-testing" role="tab"><span>Testing </span></a></li>

                                                     </ul>

                                                   </div>

                                               </div>



                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="tender-sear1" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="tender-bidding" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="tender-costing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="tender-testing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!----End tender-->

                                      <div class="child-panel d-none" data-value="NBI">

                                         <div class="tender-sec">

                                            <div class="row">

                                              <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">NBI</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#nbi-sear1" role="tab"><span>Searching</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#nbi-bidding" role="tab"><span>Tech Bidding</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#nbi-costing" role="tab"><span>Costing</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#nbi-testing" role="tab"><span>Testing</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="nbi-sear1" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="nbi-bidding" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="nbi-costing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="nbi-testing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!----End NBI-->

                                      <div class="child-panel d-none" data-value="PROJECT">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">PROJECT</h5>

                                               </div>

                                             

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#project-pro" role="tab"><span>Procurment Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#project-rate" role="tab"><span>Vendor Rate Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#project-credit" role="tab"><span>Credit Limit Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#project-job" role="tab"><span>Job Order Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#projec-drawing" role="tab"><span>Drawing</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#project-bms" role="tab"><span>Bms Approval </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#project-sub-bms" role="tab"><span>SUB-BMS Approval</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="project-pro" role="tabpanel">

                                                       <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5 class="m-1">Procurment Request</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#epc-project" role="tab"><span>EPC Requisitions</span></a></li>

                                                                       <li><a href="#" class=" btn btn-outline" data-toggle="pill" data-target="#office-project" role="tab"><span>Office Requisitions</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 col-sm-12">

                                                                 <div class="tab-content p-0">

                                                                    <div class="tab-pane fade px-2" id="epc-project" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="office-project" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>



                                                     <div class="tab-pane fade" id="project-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Vendor Rate Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="project-credit" role="tabpanel">

                                                         <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                               <h5 class="m-1">Credit Limit Request</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#project-vendor" role="tab"><span>Vendor</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#project-supplier" role="tab"><span>Supplier</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#project-employee" role="tab"><span>Employee</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#project-others" role="tab"><span>Others</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12">

                                                                 <div class="tab-content p-0">

                                                                    <div class="tab-pane fade px-2" id="project-vendor" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="project-supplier" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="project-employee" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Employee</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="project-others" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Others</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="project-job" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Job Order Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="projec-drawing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Drawing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="project-bms" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Bms Approval / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="project-sub-bms" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">SUB-BMS Approval / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!----End Project-->

                                      <div class="child-panel d-none" data-value="PURCHASE">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">PURCHASE</h5>

                                               </div>

                                            

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#purch-rate" role="tab"><span>Rate Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#purch-csreq" role="tab"><span>CS Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#purch-po" role="tab"><span>PO Term </span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="purch-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="purch-csreq" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="purch-po" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!----End Purchase-->

                                      <div class="child-panel d-none" data-value="MAINTENANCE">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">MAINTENANCE</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#maintenance-rate" role="tab"><span>Rate Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#maintenance-csreq" role="tab"><span>CS Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#maintenance-po" role="tab"><span>PO Term </span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="maintenance-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="maintenance-csreq" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="maintenance-po" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!----End Maintenance-->

                                      <div class="child-panel d-none" data-value="CRMWTP">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">CRMWTP</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#crmwtp-so" role="tab"><span>SO Entry</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#crmwtp-collection" role="tab"><span>Collection</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#crmwtp-do" role="tab"><span>DO Entry</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#crmwtp-dispatch" role="tab"><span>Dispatch</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="crmwtp-so" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">SO Entry / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="crmwtp-collection" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Collection/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="crmwtp-do" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">DO Entry / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="crmwtp-dispatch" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Dispatch / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!----End CRMWTP-->

                                      <div class="child-panel d-none" data-value="COLLECTION">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">COLLECTION</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#collect-bill" role="tab"><span>Bill Print</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#collect-cmc" role="tab"><span>CMC Bill Print</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#collect-deduction" role="tab"><span>Deduction</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#collect-cmc-deduct" role="tab"><span>CMC Deduction</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="collect-bill" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Bill Print / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL.NO.</th>

                                                                    <th>DATE</th>

                                                                    <th>REQ&nbsp;NO</th>

                                                                    <th>INSTRUMENT&nbsp;DATE</th>

                                                                    <th>BILL&nbsp;TYPE</th>

                                                                    <th>VALUE</th>

                                                                    <th>PROJ</th>

                                                                    <th>SUB&nbsp;PROJ</th>

                                                                    <th>COLLEXE</th>

                                                                    <th>OPERATION</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="collect-cmc" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CMC Bill Print / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="collect-deduction" role="tabpanel">

                                                        <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5>Deduction</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#colldeduction-deduct" role="tab"><span>Collection of Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#colldeduction-gst" role="tab"><span>Collection of GST Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#colldeduction-tds" role="tab"><span>Collection of  TDS Deduction</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 p-0">

                                                                 <div class="tab-content">

                                                                    <div class="tab-pane fade px-2" id="colldeduction-deduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="colldeduction-gst" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="colldeduction-tds" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="collect-cmc-deduct" role="tabpanel">

                                                        <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5>CMC Deduction</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-deduct" role="tab"><span>CMC Collection of Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-gstdeduct" role="tab"><span>CMC Collection of GST Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-tdsdeduct" role="tab"><span>CMC Collection of  TDS Deduction</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 p-0">

                                                                 <div class="tab-content">

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-deduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of Deduction / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-gstdeduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of GST Deduction/ All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-tdsdeduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of  TDS Deduction / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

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

                                            </div>

                                         </div>

                                      </div>

                                       <!--end Collection -->

                                       <div class="child-panel d-none" data-value="HR">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">HR</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-loan" role="tab"><span>Loan Advance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-salary" role="tab"><span>Salary Advance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-asset" role="tab"><span>Asset Finance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-other" role="tab"><span>Other Deduction</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-leave-apply" role="tab"><span>Leave Apply</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-leave-cancel" role="tab"><span>Leave Cancel</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-attendance" role="tab"><span>Attendance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-resignation" role="tab"><span>Resignation</span></a></li>



                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-od" role="tab"><span>OD</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-ol" role="tab"><span>OD Leave</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-out-od" role="tab"><span>Out OD</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-mr" role="tab"><span>Manpower Recruitment</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-onboarding" role="tab"><span>Onboarding</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-leave" role="tab"><span>Leave Assignment</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-promotion" role="tab"><span>Promotion</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-increment" role="tab"><span>Increment </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-transfer" role="tab"><span>Transfer </span></a></li> 

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#hr-tx-deduction" role="tab"><span>Tax Deduction </span></a></li> 

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="hr-loan" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Loan Advance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="hr-salary" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Salary Advance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="hr-asset" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Asset Finance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="hr-other" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Other Deduction</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="hr-leave-apply" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Leave Apply</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="hr-leave-cancel" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Leave Cancel</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="hr-attendance" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Attendance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="hr-resignation" role="tabpanel">

                                                         <h5 class="bg-success p-1 text-center">Resignation</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="hr-tx-deduction" role="tabpanel">

                                                         <h5 class="bg-success p-1 text-center">Tax Deduction</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                       <!----end HR------>

                                      <div class="child-panel d-none" data-value="PROJECT">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">RETAIL</h5>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end retail -->

                                      <!----RESCO---->

                                      <div class="child-panel d-none" data-value="RESCO">

                                         <div class="tender-sec">

                                               <div class="row">

                                                   <div class="col-lg-12 col-md-12 col-sm-12">

                                                      <h5 class="m-0">ASSET</h5>

                                                   </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#resco-procurment-appro" role="tab"><span>Procurment Approval</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="resco-procurment-appro" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>SL No</th>

                                                                       <th>Asset PR No</th>

                                                                       <th>Date</th>

                                                                       <th>Placed By</th>

                                                                       <th>Cost Center</th>

                                                                       <th>Location</th>

                                                                       <th>Position</th>

                                                                       <th>Status</th>

                                                                       <th>Operation</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="9">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div> 

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      <!----End RESCO---->

                                      <div class="child-panel d-none" data-value="LETTER">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">LETTER</h5>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end letter -->

                                      <!-- Asset-->

                                      <div class="child-panel d-none" data-value="ASSET">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">ASSET</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#asset-procurment" role="tab"><span>Procurment Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#asset-maintenance" role="tab"><span>Maintenance Request</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="asset-procurment" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL No</th>

                                                                    <th>Asset PR No</th>

                                                                    <th>Date</th>

                                                                    <th>Placed By</th>

                                                                    <th>Cost Center</th>

                                                                    <th>Location</th>

                                                                    <th>Position</th>

                                                                    <th>Status</th>

                                                                    <th>Operation</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="9">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="asset-maintenance" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Maintenance Pending Request</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL No</th>

                                                                    <th>Date</th>

                                                                    <th>REQ NO</th>

                                                                    <th>REQ BY</th>

                                                                    <th>Position</th>

                                                                    <th>Status</th>

                                                                    <th>Operation</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="7">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end letter -->

                                   </div>

                                </div><!-- /.panel-body -->

                             </div>

                          </div>



                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                           <h3 class="fw-bolder m-0">Query</h3>

                             <div class="pending_panel">

                                <div class="pending-heading-query">

                                   <!-- Nav tabs -->

                                   <ul class="nav nav-pills">

                                      <li><a data-toggle="pill" href="#demotender" class="fancy-button px-2 py-2"><span>TENDER</span></a></li>

                                      <li><a data-toggle="pill" href="#demonbi" class="fancy-button px-2 py-2"><span>NBI</span></a></li>

                                      <li><a data-toggle="pill" href="#demoproject" class="fancy-button px-2 py-2"><span>PROJECT</span></a></li>

                                      <li><a data-toggle="pill" href="#demopurchase" class="fancy-button px-2 py-2"><span>PURCHASE </span></a></li>

                                      <li><a data-toggle="pill" href="#demomaintenance" class="fancy-button px-2 py-2"><span>MAINTENANCE</span></a></li>

                                      <li><a data-toggle="pill" href="#democrmwtp" class="fancy-button px-2 py-2"><span>CRMWTP <span class="badge">2</span></span></a></li>

                                      <li><a data-toggle="pill" href="#democollection" class="fancy-button px-2 py-2"><span>COLLECTION</span></a></li>

                                      <li><a data-toggle="pill" href="#demohr" class="fancy-button px-2 py-2"><span>HR <span class="badge">5</span></span></a></li>

                                      <li><a data-toggle="pill" href="#demoretail" class="fancy-button px-2 py-2"><span>RETAIL</span></a></li>

                                      <li><a data-toggle="pill" href="#demoresco" class="fancy-button px-2 py-2"><span>RESCO</span></a></li>

                                      <li><a data-toggle="pill" href="#demoLetter" class="fancy-button px-2 py-2"><span>LETTER</span></a></li>

                                      <li><a data-toggle="pill" href="#demoasset" class="fancy-button px-2 py-2"><span>ASSET</span><span class="badge">7</span></a></li>

                                      <li><a data-toggle="pill" href="#" class="fancy-button px-2 py-2"><span>MASTER</span></a></li>

                                   </ul>

                                   <!-- Tab panes -->

                                </div>

                                <!-- /.panel-heading -->

                                <div class="panel-body p-1">

                                   <div class="tab-content p-0">

                                      <div class="tab-pane fade" id="demotender">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">TENDER</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                   <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demotender-sear1" role="tab"><span>Searching <span class="badge">0</span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demotender-bidding" role="tab"><span>Tech Bidding <span class="badge">0</span></span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demotender-costing" role="tab"><span>Costing <span class="badge">0</span></span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demotender-testing" role="tab"><span>Testing </span></a></li>

                                                     </ul>

                                                   </div>

                                               </div>



                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="demotender-sear1" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demotender-bidding" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demotender-costing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demotender-testing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="demonbi">

                                         <div class="tender-sec">

                                            <div class="row">

                                              <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">NBI</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demonbi-sear1" role="tab"><span>Searching</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demonbi-bidding" role="tab"><span>Tech Bidding</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demonbi-costing" role="tab"><span>Costing</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demonbi-testing" role="tab"><span>Testing</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="demonbi-sear1" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demonbi-bidding" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demonbi-costing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demonbi-testing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="demoproject">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">PROJECT</h5>

                                               </div>

                                             

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoproject-pro" role="tab"><span>Procurment Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoproject-rate" role="tab"><span>Vendor Rate Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoproject-credit" role="tab"><span>Credit Limit Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoproject-job" role="tab"><span>Job Order Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoprojec-drawing" role="tab"><span>Drawing</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoproject-bms" role="tab"><span>Bms Approval </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoproject-sub-bms" role="tab"><span>SUB-BMS Approval</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="demoproject-pro" role="tabpanel">

                                                       <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5 class="m-1">Procurment Request</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoepc-project" role="tab"><span>EPC Requisitions</span></a></li>

                                                                       <li><a href="#" class=" btn btn-outline" data-toggle="pill" data-target="#demooffice-project" role="tab"><span>Office Requisitions</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 col-sm-12">

                                                                 <div class="tab-content p-0">

                                                                    <div class="tab-pane fade px-2" id="demoepc-project" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demooffice-project" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demoproject-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Vendor Rate Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demoproject-credit" role="tabpanel">

                                                         <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                               <h5 class="m-1">Credit Limit Request</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-vendor" role="tab"><span>Vendor</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-supplier" role="tab"><span>Supplier</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-employee" role="tab"><span>Employee</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-others" role="tab"><span>Others</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12">

                                                                 <div class="tab-content p-0">

                                                                    <div class="tab-pane fade px-2" id="demoproject-vendor" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-supplier" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-employee" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Employee</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-others" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Others</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demoproject-job" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Job Order Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demoprojec-drawing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Drawing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demoproject-bms" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Bms Approval / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demoproject-sub-bms" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">SUB-BMS Approval / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="demopurchase">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">PURCHASE</h5>

                                               </div>

                                            

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demopurch-rate" role="tab"><span>Rate Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demopurch-csreq" role="tab"><span>CS Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demopurch-po" role="tab"><span>PO Term </span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="demopurch-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demopurch-csreq" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demopurch-po" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="demomaintenance">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">MAINTENANCE</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demomaintenance-rate" role="tab"><span>Rate Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demomaintenance-csreq" role="tab"><span>CS Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demomaintenance-po" role="tab"><span>PO Term </span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="demomaintenance-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demomaintenance-csreq" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demomaintenance-po" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="democrmwtp">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">CRMWTP</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democrmwtp-so" role="tab"><span>SO Entry</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democrmwtp-collection" role="tab"><span>Collection</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democrmwtp-do" role="tab"><span>DO Entry</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democrmwtp-dispatch" role="tab"><span>Dispatch</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="democrmwtp-so" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">SO Entry / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="democrmwtp-collection" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Collection/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="democrmwtp-do" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">DO Entry / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="democrmwtp-dispatch" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Dispatch / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                       <!--Collection -->

                                      <div class="tab-pane fade" id="democollection">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">COLLECTION</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democollect-bill" role="tab"><span>Bill Print</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democollect-cmc" role="tab"><span>CMC Bill Print</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democollect-deduction" role="tab"><span>Deduction</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democollect-cmc-deduct" role="tab"><span>CMC Deduction</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="democollect-bill" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Bill Print / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL.NO.</th>

                                                                    <th>DATE</th>

                                                                    <th>REQ&nbsp;NO</th>

                                                                    <th>INSTRUMENT&nbsp;DATE</th>

                                                                    <th>BILL&nbsp;TYPE</th>

                                                                    <th>VALUE</th>

                                                                    <th>PROJ</th>

                                                                    <th>SUB&nbsp;PROJ</th>

                                                                    <th>COLLEXE</th>

                                                                    <th>OPERATION</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="democollect-cmc" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CMC Bill Print / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="democollect-deduction" role="tabpanel">

                                                        <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5>Deduction</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democolldeduction-deduct" role="tab"><span>Collection of Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democolldeduction-gst" role="tab"><span>Collection of GST Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democolldeduction-tds" role="tab"><span>Collection of  TDS Deduction</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 p-0">

                                                                 <div class="tab-content">

                                                                    <div class="tab-pane fade px-2" id="democolldeduction-deduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="democolldeduction-gst" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="democolldeduction-tds" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="democollect-cmc-deduct" role="tabpanel">

                                                        <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5>CMC Deduction</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-deduct" role="tab"><span>CMC Collection of Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-gstdeduct" role="tab"><span>CMC Collection of GST Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-tdsdeduct" role="tab"><span>CMC Collection of  TDS Deduction</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 p-0">

                                                                 <div class="tab-content">

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-deduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of Deduction / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-gstdeduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of GST Deduction/ All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-tdsdeduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of  TDS Deduction / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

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

                                            </div>

                                         </div>

                                      </div>

                                       <!--end Collection -->

                                       <!----HR------>

                                       <div class="tab-pane fade" id="demohr">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">HR</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-loan" role="tab"><span>Loan Advance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-salary" role="tab"><span>Salary Advance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-asset" role="tab"><span>Asset Finance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-other" role="tab"><span>Other Deduction</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-leave-apply" role="tab"><span>Leave Apply</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-leave-cancel" role="tab"><span>Leave Cancel</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-attendance" role="tab"><span>Attendance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-resignation" role="tab"><span>Resignation</span></a></li>



                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-od" role="tab"><span>OD</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-ol" role="tab"><span>OD Leave</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-out-od" role="tab"><span>Out OD</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-mr" role="tab"><span>Manpower Recruitment</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-onboarding" role="tab"><span>Onboarding</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-leave" role="tab"><span>Leave Assignment</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-promotion" role="tab"><span>Promotion</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-increment" role="tab"><span>Increment </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-transfer" role="tab"><span>Transfer </span></a></li> 

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demohr-tx-deduction" role="tab"><span>Tax Deduction </span></a></li> 

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="demohr-loan" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Loan Advance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demohr-salary" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Salary Advance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demohr-asset" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Asset Finance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demohr-other" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Other Deduction</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demohr-leave-apply" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Leave Apply</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demohr-leave-cancel" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Leave Cancel</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demohr-attendance" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Attendance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demohr-resignation" role="tabpanel">

                                                         <h5 class="bg-success p-1 text-center">Resignation</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demohr-tx-deduction" role="tabpanel">

                                                         <h5 class="bg-success p-1 text-center">Tax Deduction</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                       <!----end HR------>

                                        <!--retail -->

                                      <div class="tab-pane fade" id="demoretail">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">RETAIL</h5>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end retail -->

                                      <!----RESCO---->

                                      <div class="tab-pane fade" id="demoresco">

                                         <div class="tender-sec">

                                               <div class="row">

                                                   <div class="col-lg-12 col-md-12 col-sm-12">

                                                      <h5 class="m-0">ASSET</h5>

                                                   </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoresco-procurment-appro" role="tab"><span>Procurment Approval</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="demoresco-procurment-appro" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>SL No</th>

                                                                       <th>Asset PR No</th>

                                                                       <th>Date</th>

                                                                       <th>Placed By</th>

                                                                       <th>Cost Center</th>

                                                                       <th>Location</th>

                                                                       <th>Position</th>

                                                                       <th>Status</th>

                                                                       <th>Operation</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="9">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div> 

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      <!----End RESCO---->

                                      <!--letter -->

                                      <div class="tab-pane fade" id="demoLetter">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">LETTER</h5>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end letter -->

                                      <!-- Asset-->

                                      <div class="tab-pane fade" id="demoasset">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">ASSET</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoasset-procurment" role="tab"><span>Procurment Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#demoasset-maintenance" role="tab"><span>Maintenance Request</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="demoasset-procurment" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL No</th>

                                                                    <th>Asset PR No</th>

                                                                    <th>Date</th>

                                                                    <th>Placed By</th>

                                                                    <th>Cost Center</th>

                                                                    <th>Location</th>

                                                                    <th>Position</th>

                                                                    <th>Status</th>

                                                                    <th>Operation</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="9">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="demoasset-maintenance" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Maintenance Pending Request</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL No</th>

                                                                    <th>Date</th>

                                                                    <th>REQ NO</th>

                                                                    <th>REQ BY</th>

                                                                    <th>Position</th>

                                                                    <th>Status</th>

                                                                    <th>Operation</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="7">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end letter -->

                                   </div>

                                </div><!-- /.panel-body -->

                             </div>

                          </div>

                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <h3 class="fw-bolder m-0">Object</h3>

                             <div class="pending_panel">

                                <div class="pending-heading_object">

                                   <!-- Nav tabs -->

                                   <ul class="nav nav-pills">

                                      <li><a data-toggle="pill" href="#objecttender" class="fancy-button px-2 py-2"><span>TENDER</span></a></li>

                                      <li><a data-toggle="pill" href="#objectnbi" class="fancy-button px-2 py-2"><span>NBI</span></a></li>

                                      <li><a data-toggle="pill" href="#objectproject" class="fancy-button px-2 py-2"><span>PROJECT <span class="badge">7</span></span></a></li>

                                      <li><a data-toggle="pill" href="#objectpurchase" class="fancy-button px-2 py-2"><span>PURCHASE <span class="badge">2</span></span></a></li>

                                      <li><a data-toggle="pill" href="#objectmaintenance" class="fancy-button px-2 py-2"><span>MAINTENANCE</span></a></li>

                                      <li><a data-toggle="pill" href="#objectcrmwtp" class="fancy-button px-2 py-2"><span>CRMWTP</span></a></li>

                                      <li><a data-toggle="pill" href="#objectcollection" class="fancy-button px-2 py-2"><span>COLLECTION</span></a></li>

                                      <li><a data-toggle="pill" href="#objecthr" class="fancy-button px-2 py-2"><span>HR <span class="badge">5</span></span></a></li>

                                      <li><a data-toggle="pill" href="#objectretail" class="fancy-button px-2 py-2"><span>RETAIL</span></a></li>

                                      <li><a data-toggle="pill" href="#objectresco" class="fancy-button px-2 py-2"><span>RESCO</span></a></li>

                                      <li><a data-toggle="pill" href="#objectLetter" class="fancy-button px-2 py-2"><span>LETTER</span></a></li>

                                      <li><a data-toggle="pill" href="#objectasset" class="fancy-button px-2 py-2"><span>ASSET</span></a></li>

                                      <li><a data-toggle="pill" href="#" class="fancy-button px-2 py-2"><span>MASTER</span></a></li>

                                   </ul>

                                   <!-- Tab panes -->

                                </div>

                                <!-- /.panel-heading -->

                                <div class="panel-body p-1">

                                   <div class="tab-content p-0">

                                      <div class="tab-pane fade" id="objecttender">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">TENDER</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                   <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecttender-sear1" role="tab"><span>Searching <span class="badge">0</span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecttender-bidding" role="tab"><span>Tech Bidding <span class="badge">0</span></span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecttender-costing" role="tab"><span>Costing <span class="badge">0</span></span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectender-testing" role="tab"><span>Testing </span></a></li>

                                                     </ul>

                                                   </div>

                                               </div>



                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objecttender-sear1" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecttender-bidding" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecttender-costing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecttender-testing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="objectnbi">

                                         <div class="tender-sec">

                                            <div class="row">

                                              <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">NBI</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectnbi-sear1" role="tab"><span>Searching</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectnbi-bidding" role="tab"><span>Tech Bidding</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectnbi-costing" role="tab"><span>Costing</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectnbi-testing" role="tab"><span>Testing</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objectnbi-sear1" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectnbi-bidding" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectnbi-costing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectnbi-testing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="objectproject">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">PROJECT</h5>

                                               </div>

                                             

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectproject-pro" role="tab"><span>Procurment Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectproject-rate" role="tab"><span>Vendor Rate Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectproject-credit" role="tab"><span>Credit Limit Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectproject-job" role="tab"><span>Job Order Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectprojec-drawing" role="tab"><span>Drawing</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectproject-bms" role="tab"><span>Bms Approval </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectproject-sub-bms" role="tab"><span>SUB-BMS Approval</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objectproject-pro" role="tabpanel">

                                                       <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5 class="m-1">Procurment Request</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#objectepc-project" role="tab"><span>EPC Requisitions</span></a></li>

                                                                       <li><a href="#" class=" btn btn-outline" data-toggle="pill" data-target="#objectoffice-project" role="tab"><span>Office Requisitions</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 col-sm-12">

                                                                 <div class="tab-content p-0">

                                                                    <div class="tab-pane fade px-2" id="objectepc-project" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="objectoffice-project" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectproject-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Vendor Rate Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectproject-credit" role="tabpanel">

                                                         <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                               <h5 class="m-1">Credit Limit Request</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-vendor" role="tab"><span>Vendor</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-supplier" role="tab"><span>Supplier</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-employee" role="tab"><span>Employee</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-others" role="tab"><span>Others</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12">

                                                                 <div class="tab-content p-0">

                                                                    <div class="tab-pane fade px-2" id="demoproject-vendor" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-supplier" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-employee" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Employee</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-others" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Others</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectproject-job" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Job Order Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectprojec-drawing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Drawing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectproject-bms" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Bms Approval / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectproject-sub-bms" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">SUB-BMS Approval / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="objectpurchase">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">PURCHASE</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectpurch-rate" role="tab"><span>Rate Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectpurch-csreq" role="tab"><span>CS Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectpurch-po" role="tab"><span>PO Term </span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objectpurch-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectpurch-csreq" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectpurch-po" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="objectmaintenance">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">MAINTENANCE</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectmaintenance-rate" role="tab"><span>Rate Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectmaintenance-csreq" role="tab"><span>CS Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectmaintenance-po" role="tab"><span>PO Term </span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objectmaintenance-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectmaintenance-csreq" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectmaintenance-po" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="objectcrmwtp">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">CRMWTP</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectcrmwtp-so" role="tab"><span>SO Entry</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectcrmwtp-collection" role="tab"><span>Collection</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectcrmwtp-do" role="tab"><span>DO Entry</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectcrmwtp-dispatch" role="tab"><span>Dispatch</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objectcrmwtp-so" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">SO Entry / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectcrmwtp-collection" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Collection/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectcrmwtp-do" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">DO Entry / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectcrmwtp-dispatch" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Dispatch / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                       <!--Collection -->

                                      <div class="tab-pane fade" id="objectcollection">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">COLLECTION</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectcollect-bill" role="tab"><span>Bill Print</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectcollect-cmc" role="tab"><span>CMC Bill Print</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectcollect-deduction" role="tab"><span>Deduction</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectcollect-cmc-deduct" role="tab"><span>CMC Deduction</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objectcollect-bill" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Bill Print / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL.NO.</th>

                                                                    <th>DATE</th>

                                                                    <th>REQ&nbsp;NO</th>

                                                                    <th>INSTRUMENT&nbsp;DATE</th>

                                                                    <th>BILL&nbsp;TYPE</th>

                                                                    <th>VALUE</th>

                                                                    <th>PROJ</th>

                                                                    <th>SUB&nbsp;PROJ</th>

                                                                    <th>COLLEXE</th>

                                                                    <th>OPERATION</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectcollect-cmc" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CMC Bill Print / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectcollect-deduction" role="tabpanel">

                                                        <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5>Deduction</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democolldeduction-deduct" role="tab"><span>Collection of Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democolldeduction-gst" role="tab"><span>Collection of GST Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#democolldeduction-tds" role="tab"><span>Collection of  TDS Deduction</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 p-0">

                                                                 <div class="tab-content">

                                                                    <div class="tab-pane fade px-2" id="democolldeduction-deduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="democolldeduction-gst" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="democolldeduction-tds" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectcollect-cmc-deduct" role="tabpanel">

                                                        <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5>CMC Deduction</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-deduct" role="tab"><span>CMC Collection of Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-gstdeduct" role="tab"><span>CMC Collection of GST Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-tdsdeduct" role="tab"><span>CMC Collection of  TDS Deduction</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 p-0">

                                                                 <div class="tab-content">

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-deduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of Deduction / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-gstdeduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of GST Deduction/ All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-tdsdeduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of  TDS Deduction / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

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

                                            </div>

                                         </div>

                                      </div>

                                       <!--end Collection -->

                                       <!----HR------>

                                       <div class="tab-pane fade" id="objecthr">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">HR</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-loan" role="tab"><span>Loan Advance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-salary" role="tab"><span>Salary Advance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-asset" role="tab"><span>Asset Finance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-other" role="tab"><span>Other Deduction</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-leave-apply" role="tab"><span>Leave Apply</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-leave-cancel" role="tab"><span>Leave Cancel</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-attendance" role="tab"><span>Attendance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-resignation" role="tab"><span>Resignation</span></a></li>



                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-od" role="tab"><span>OD</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-ol" role="tab"><span>OD Leave</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-out-od" role="tab"><span>Out OD</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-mr" role="tab"><span>Manpower Recruitment</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-onboarding" role="tab"><span>Onboarding</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-leave" role="tab"><span>Leave Assignment</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-promotion" role="tab"><span>Promotion</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-increment" role="tab"><span>Increment </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-transfer" role="tab"><span>Transfer </span></a></li> 

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objecthr-tx-deduction" role="tab"><span>Tax Deduction </span></a></li> 

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objecthr-loan" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Loan Advance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecthr-salary" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Salary Advance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecthr-asset" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Asset Finance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecthr-other" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Other Deduction</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecthr-leave-apply" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Leave Apply</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecthr-leave-cancel" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Leave Cancel</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecthr-attendance" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Attendance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecthr-resignation" role="tabpanel">

                                                         <h5 class="bg-success p-1 text-center">Resignation</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objecthr-tx-deduction" role="tabpanel">

                                                         <h5 class="bg-success p-1 text-center">Tax Deduction</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                       <!----end HR------>

                                        <!--retail -->

                                      <div class="tab-pane fade" id="objectretail">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">RETAIL</h5>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end retail -->

                                      <!----RESCO---->

                                      <div class="tab-pane fade" id="objectresco">

                                         <div class="tender-sec">

                                               <div class="row">

                                                   <div class="col-lg-12 col-md-12 col-sm-12">

                                                      <h5 class="m-0">ASSET</h5>

                                                   </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectresco-procurment-appro" role="tab"><span>Procurment Approval</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="objectresco-procurment-appro" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>SL No</th>

                                                                       <th>Asset PR No</th>

                                                                       <th>Date</th>

                                                                       <th>Placed By</th>

                                                                       <th>Cost Center</th>

                                                                       <th>Location</th>

                                                                       <th>Position</th>

                                                                       <th>Status</th>

                                                                       <th>Operation</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="9">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div> 

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      <!----End RESCO---->

                                      <!--letter -->

                                      <div class="tab-pane fade" id="objectLetter">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">LETTER</h5>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end letter -->

                                      <!-- Asset-->

                                      <div class="tab-pane fade" id="objectasset">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">ASSET</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectasset-procurment" role="tab"><span>Procurment Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#objectasset-maintenance" role="tab"><span>Maintenance Request</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="objectasset-procurment" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL No</th>

                                                                    <th>Asset PR No</th>

                                                                    <th>Date</th>

                                                                    <th>Placed By</th>

                                                                    <th>Cost Center</th>

                                                                    <th>Location</th>

                                                                    <th>Position</th>

                                                                    <th>Status</th>

                                                                    <th>Operation</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="9">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="objectasset-maintenance" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Maintenance Pending Request</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL No</th>

                                                                    <th>Date</th>

                                                                    <th>REQ NO</th>

                                                                    <th>REQ BY</th>

                                                                    <th>Position</th>

                                                                    <th>Status</th>

                                                                    <th>Operation</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="7">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end letter -->

                                   </div>

                                </div><!-- /.panel-body -->

                             </div>

                          </div>

                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                              <div class="pending_panel">

                                 <h3 class="fw-bolder m-0">Hold</h3>

                                   <div class="pending-heading_hold">

                                      <!-- Nav tabs -->

                                      <ul class="nav nav-pills">

                                         <li><a data-toggle="pill" href="#holdtender" class="fancy-button px-2 py-2"><span>TENDER</span></a></li>

                                         <li><a data-toggle="pill" href="#holdnbi" class="fancy-button px-2 py-2"><span>NBI</span></a></li>

                                         <li><a data-toggle="pill" href="#holdproject" class="fancy-button px-2 py-2"><span>PROJECT <span class="badge">5</span></span></a></li>

                                         <li><a data-toggle="pill" href="#holdpurchase" class="fancy-button px-2 py-2"><span>PURCHASE </span></a></li>

                                         <li><a data-toggle="pill" href="#holdmaintenance" class="fancy-button px-2 py-2"><span>MAINTENANCE</span></a></li>

                                         <li><a data-toggle="pill" href="#holdcrmwtp" class="fancy-button px-2 py-2"><span>CRMWTP</span></a></li>

                                         <li><a data-toggle="pill" href="#holdcollection" class="fancy-button px-2 py-2"><span>COLLECTION</span></a></li>

                                         <li><a data-toggle="pill" href="#holdhr" class="fancy-button px-2 py-2"><span>HR</span></a></li>

                                         <li><a data-toggle="pill" href="#holdretail" class="fancy-button px-2 py-2"><span>RETAIL</span></a></li>

                                         <li><a data-toggle="pill" href="#holdresco" class="fancy-button px-2 py-2"><span>RESCO <span class="badge">2</span></span></a></li>

                                         <li><a data-toggle="pill" href="#holdLetter" class="fancy-button px-2 py-2"><span>LETTER</span></a></li>

                                         <li><a data-toggle="pill" href="#holdasset" class="fancy-button px-2 py-2"><span>ASSET</span><span class="badge">7</span></a></li>

                                         <li><a data-toggle="pill" href="#" class="fancy-button px-2 py-2"><span>MASTER</span></a></li>

                                      </ul>

                                      <!-- Tab panes -->

                                   </div>

                                   <!-- /.panel-heading -->

                                   <div class="panel-body p-1">

                                      <div class="tab-content p-0">

                                         <div class="tab-pane fade" id="holdtender">

                                            <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">TENDER</h5>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                      <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                          <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdtender-sear1" role="tab"><span>Searching <span class="badge">0</span></span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdtender-bidding" role="tab"><span>Tech Bidding <span class="badge">0</span></span></span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdtender-costing" role="tab"><span>Costing <span class="badge">0</span></span></span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdtender-testing" role="tab"><span>Testing </span></a></li>

                                                        </ul>

                                                      </div>

                                                  </div>



                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdtender-sear1" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdtender-bidding" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdtender-costing" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdtender-testing" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                         <div class="tab-pane fade" id="holdnbi">

                                            <div class="tender-sec">

                                               <div class="row">

                                                 <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">NBI</h5>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdnbi-sear1" role="tab"><span>Searching</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdnbi-bidding" role="tab"><span>Tech Bidding</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdnbi-costing" role="tab"><span>Costing</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdnbi-testing" role="tab"><span>Testing</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdnbi-sear1" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdnbi-bidding" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdnbi-costing" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdnbi-testing" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                         <div class="tab-pane fade" id="holdproject">

                                             <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">PROJECT</h5>

                                                  </div>

                                                

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdproject-pro" role="tab"><span>Procurment Request</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdproject-rate" role="tab"><span>Vendor Rate Request </span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdproject-credit" role="tab"><span>Credit Limit Request</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdproject-job" role="tab"><span>Job Order Request</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdprojec-drawing" role="tab"><span>Drawing</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdproject-bms" role="tab"><span>Bms Approval </span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdproject-sub-bms" role="tab"><span>SUB-BMS Approval</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdproject-pro" role="tabpanel">

                                                          <div class="tender-sec">

                                                              <div class="row">

                                                                 <div class="col-lg-12 col-md-12">

                                                                    <h5 class="m-1">Procurment Request</h5>

                                                                    <div class="ten-vertical">

                                                                       <ul class="nav nav-pills">

                                                                          <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#objectepc-project" role="tab"><span>EPC Requisitions</span></a></li>

                                                                          <li><a href="#" class=" btn btn-outline" data-toggle="pill" data-target="#objectoffice-project" role="tab"><span>Office Requisitions</span></a></li>

                                                                       </ul>

                                                                    </div>

                                                                 </div>

                                                                 <div class="col-lg-12 col-md-12 col-sm-12">

                                                                    <div class="tab-content p-0">

                                                                       <div class="tab-pane fade px-2" id="objectepc-project" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                       <div class="tab-pane fade px-2" id="objectoffice-project" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdproject-rate" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Vendor Rate Request/ All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdproject-credit" role="tabpanel">

                                                            <div class="tender-sec">

                                                              <div class="row">

                                                                 <div class="col-lg-12 col-md-12">

                                                                  <h5 class="m-1">Credit Limit Request</h5>

                                                                    <div class="ten-vertical">

                                                                       <ul class="nav nav-pills">

                                                                          <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-vendor" role="tab"><span>Vendor</span></a></li>

                                                                          <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-supplier" role="tab"><span>Supplier</span></a></li>

                                                                          <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-employee" role="tab"><span>Employee</span></a></li>

                                                                          <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-others" role="tab"><span>Others</span></a></li>

                                                                       </ul>

                                                                    </div>

                                                                 </div>

                                                                 <div class="col-lg-12 col-md-12">

                                                                    <div class="tab-content p-0">

                                                                       <div class="tab-pane fade px-2" id="demoproject-vendor" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                       <div class="tab-pane fade px-2" id="demoproject-supplier" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                       <div class="tab-pane fade px-2" id="demoproject-employee" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">Employee</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                       <div class="tab-pane fade px-2" id="demoproject-others" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">Others</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdproject-job" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Job Order Request / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdprojec-drawing" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Drawing / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdproject-bms" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Bms Approval / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdproject-sub-bms" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">SUB-BMS Approval / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                         <div class="tab-pane fade" id="holdpurchase">

                                            <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">PURCHASE</h5>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdpurch-rate" role="tab"><span>Rate Request</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdpurch-csreq" role="tab"><span>CS Request </span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdpurch-po" role="tab"><span>PO Term </span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdpurch-rate" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdpurch-csreq" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdpurch-po" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                         <div class="tab-pane fade" id="holdmaintenance">

                                             <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">MAINTENANCE</h5>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdmaintenance-rate" role="tab"><span>Rate Request</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdmaintenance-csreq" role="tab"><span>CS Request </span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdmaintenance-po" role="tab"><span>PO Term </span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdmaintenance-rate" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdmaintenance-csreq" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdmaintenance-po" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                         <div class="tab-pane fade" id="holdcrmwtp">

                                            <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">CRMWTP</h5>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcrmwtp-so" role="tab"><span>SO Entry</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcrmwtp-collection" role="tab"><span>Collection</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcrmwtp-do" role="tab"><span>DO Entry</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcrmwtp-dispatch" role="tab"><span>Dispatch</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdcrmwtp-so" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">SO Entry / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdcrmwtp-collection" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Collection/ All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdcrmwtp-do" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">DO Entry / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdcrmwtp-dispatch" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Dispatch / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                          <!--Collection -->

                                         <div class="tab-pane fade" id="holdcollection">

                                            <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">COLLECTION</h5>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcollect-bill" role="tab"><span>Bill Print</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcollect-cmc" role="tab"><span>CMC Bill Print</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcollect-deduction" role="tab"><span>Deduction</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcollect-cmc-deduct" role="tab"><span>CMC Deduction</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdcollect-bill" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Bill Print / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>SL.NO.</th>

                                                                       <th>DATE</th>

                                                                       <th>REQ&nbsp;NO</th>

                                                                       <th>INSTRUMENT&nbsp;DATE</th>

                                                                       <th>BILL&nbsp;TYPE</th>

                                                                       <th>VALUE</th>

                                                                       <th>PROJ</th>

                                                                       <th>SUB&nbsp;PROJ</th>

                                                                       <th>COLLEXE</th>

                                                                       <th>OPERATION</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                       <td>No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdcollect-cmc" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">CMC Bill Print / All</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdcollect-deduction" role="tabpanel">

                                                           <div class="tender-sec">

                                                              <div class="row">

                                                                 <div class="col-lg-12 col-md-12">

                                                                    <h5>Deduction</h5>

                                                                    <div class="ten-vertical">

                                                                       <ul class="nav nav-pills">

                                                                          <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcolldeduction-deduct" role="tab"><span>Collection of Deduction</span></a></li>

                                                                          <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcolldeduction-gst" role="tab"><span>Collection of GST Deduction</span></a></li>

                                                                          <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcolldeduction-tds" role="tab"><span>Collection of  TDS Deduction</span></a></li>

                                                                       </ul>

                                                                    </div>

                                                                 </div>

                                                                 <div class="col-lg-12 col-md-12 p-0">

                                                                    <div class="tab-content">

                                                                       <div class="tab-pane fade px-2" id="holdcolldeduction-deduct" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                       <div class="tab-pane fade px-2" id="holdcolldeduction-gst" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                       <div class="tab-pane fade px-2" id="holdcolldeduction-tds" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdcollect-cmc-deduct" role="tabpanel">

                                                           <div class="tender-sec">

                                                              <div class="row">

                                                                 <div class="col-lg-12 col-md-12">

                                                                    <h5>CMC Deduction</h5>

                                                                    <div class="ten-vertical">

                                                                       <ul class="nav nav-pills">

                                                                          <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-deduct" role="tab"><span>CMC Collection of Deduction</span></a></li>

                                                                          <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-gstdeduct" role="tab"><span>CMC Collection of GST Deduction</span></a></li>

                                                                          <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-tdsdeduct" role="tab"><span>CMC Collection of  TDS Deduction</span></a></li>

                                                                       </ul>

                                                                    </div>

                                                                 </div>

                                                                 <div class="col-lg-12 col-md-12 p-0">

                                                                    <div class="tab-content">

                                                                       <div class="tab-pane fade px-2" id="cmc-collection-deduct" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">CMC Collection of Deduction / All</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                       <div class="tab-pane fade px-2" id="cmc-collection-gstdeduct" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">CMC Collection of GST Deduction/ All</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

                                                                                </tbody>

                                                                             </table>

                                                                          </div>

                                                                       </div>

                                                                       <div class="tab-pane fade px-2" id="cmc-collection-tdsdeduct" role="tabpanel">

                                                                          <h5 class="bg-success p-1 text-center">CMC Collection of  TDS Deduction / All</h5>

                                                                          <div class="table-responsive">

                                                                             <table class="table table-striped table-bordered" id="searchings">

                                                                                <thead>

                                                                                   <tr>

                                                                                      <th>#</th>

                                                                                      <th>Tender Number</th>

                                                                                      <th>Segment Type</th>

                                                                                      <th>Estimated Cost (INR)</th>

                                                                                      <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                      <th>Operations</th>

                                                                                   </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                   <tr class="text-center">

                                                                                      <td colspan="6">No Records Found</td>

                                                                                   </tr>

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

                                               </div>

                                            </div>

                                         </div>

                                          <!--end Collection -->

                                          <!----HR------>

                                          <div class="tab-pane fade" id="holdhr">

                                             <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">HR</h5>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-loan" role="tab"><span>Loan Advance</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-salary" role="tab"><span>Salary Advance</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-asset" role="tab"><span>Asset Finance</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-other" role="tab"><span>Other Deduction</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-leave-apply" role="tab"><span>Leave Apply</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-leave-cancel" role="tab"><span>Leave Cancel</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-attendance" role="tab"><span>Attendance</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-resignation" role="tab"><span>Resignation</span></a></li>



                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-od" role="tab"><span>OD</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-ol" role="tab"><span>OD Leave</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-out-od" role="tab"><span>Out OD</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-mr" role="tab"><span>Manpower Recruitment</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-onboarding" role="tab"><span>Onboarding</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-leave" role="tab"><span>Leave Assignment</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-promotion" role="tab"><span>Promotion</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-increment" role="tab"><span>Increment </span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-transfer" role="tab"><span>Transfer </span></a></li> 

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdhr-tx-deduction" role="tab"><span>Tax Deduction </span></a></li> 

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdhr-loan" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Loan Advance</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdhr-salary" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Salary Advance</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdhr-asset" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Asset Finance</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdhr-other" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Other Deduction</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdhr-leave-apply" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Leave Apply</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdhr-leave-cancel" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Leave Cancel</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdhr-attendance" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Attendance</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdhr-resignation" role="tabpanel">

                                                            <h5 class="bg-success p-1 text-center">Resignation</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdhr-tx-deduction" role="tabpanel">

                                                            <h5 class="bg-success p-1 text-center">Tax Deduction</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>#</th>

                                                                       <th>Tender Number</th>

                                                                       <th>Segment Type</th>

                                                                       <th>Estimated Cost (INR)</th>

                                                                       <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                       <th>Operations</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="6">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                          <!----end HR------>

                                           <!--retail -->

                                         <div class="tab-pane fade" id="holdretail">

                                            <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">RETAIL</h5>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                         <!-- end retail -->

                                         <!----RESCO---->

                                         <div class="tab-pane fade" id="holdresco">

                                            <div class="tender-sec">

                                                  <div class="row">

                                                      <div class="col-lg-12 col-md-12 col-sm-12">

                                                         <h5 class="m-0">ASSET</h5>

                                                      </div>

                                                     <div class="col-lg-12 col-md-12">

                                                        <div class="ten-vertical">

                                                           <ul class="nav nav-pills">

                                                              <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdresco-procurment-appro" role="tab"><span>Procurment Approval</span></a></li>

                                                           </ul>

                                                        </div>

                                                     </div>

                                                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                        <div class="tab-content p-0">

                                                           <div class="tab-pane fade" id="holdresco-procurment-appro" role="tabpanel">

                                                              <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                              <div class="table-responsive">

                                                                 <table class="table table-striped table-bordered" id="searchings">

                                                                    <thead>

                                                                       <tr>

                                                                          <th>SL No</th>

                                                                          <th>Asset PR No</th>

                                                                          <th>Date</th>

                                                                          <th>Placed By</th>

                                                                          <th>Cost Center</th>

                                                                          <th>Location</th>

                                                                          <th>Position</th>

                                                                          <th>Status</th>

                                                                          <th>Operation</th>

                                                                       </tr>

                                                                    </thead>

                                                                    <tbody>

                                                                       <tr class="text-center">

                                                                          <td colspan="9">No Records Found</td>

                                                                       </tr>

                                                                    </tbody>

                                                                 </table>

                                                              </div>

                                                           </div> 

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         <!----End RESCO---->

                                         <!--letter -->

                                         <div class="tab-pane fade" id="holdLetter">

                                            <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">LETTER</h5>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                         <!-- end letter -->

                                         <!-- Asset-->

                                         <div class="tab-pane fade" id="holdasset">

                                            <div class="tender-sec">

                                               <div class="row">

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <h5 class="m-0">ASSET</h5>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdasset-procurment" role="tab"><span>Procurment Request</span></a></li>

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdasset-maintenance" role="tab"><span>Maintenance Request</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="holdasset-procurment" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>SL No</th>

                                                                       <th>Asset PR No</th>

                                                                       <th>Date</th>

                                                                       <th>Placed By</th>

                                                                       <th>Cost Center</th>

                                                                       <th>Location</th>

                                                                       <th>Position</th>

                                                                       <th>Status</th>

                                                                       <th>Operation</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="9">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                        <div class="tab-pane fade" id="holdasset-maintenance" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Maintenance Pending Request</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>SL No</th>

                                                                       <th>Date</th>

                                                                       <th>REQ NO</th>

                                                                       <th>REQ BY</th>

                                                                       <th>Position</th>

                                                                       <th>Status</th>

                                                                       <th>Operation</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="7">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                         <!-- end letter -->

                                      </div>

                                   </div><!-- /.panel-body -->

                              </div>

                          </div>

                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                           <h3 class="fw-bolder m-0">Audit</h3>

                             <div class="pending_panel">

                                <div class="pending-heading_audit">

                                   <!-- Nav tabs -->

                                   <ul class="nav nav-pills">

                                      <li><a data-toggle="pill" href="#audittender" class="fancy-button px-2 py-2"><span>TENDER <span class="badge">5</span></span></a></li>

                                      <li><a data-toggle="pill" href="#auditnbi" class="fancy-button px-2 py-2"><span>NBI</span></a></li>

                                      <li><a data-toggle="pill" href="#auditproject" class="fancy-button px-2 py-2"><span>PROJECT</span></a></li>

                                      <li><a data-toggle="pill" href="#auditpurchase" class="fancy-button px-2 py-2"><span>PURCHASE <span class="badge">2</span></span></a></li>

                                      <li><a data-toggle="pill" href="#auditmaintenance" class="fancy-button px-2 py-2"><span>MAINTENANCE</span></a></li>

                                      <li><a data-toggle="pill" href="#auditcrmwtp" class="fancy-button px-2 py-2"><span>CRMWTP</span></a></li>

                                      <li><a data-toggle="pill" href="#auditcollection" class="fancy-button px-2 py-2"><span>COLLECTION</span></a></li>

                                      <li><a data-toggle="pill" href="#audithr" class="fancy-button px-2 py-2"><span>HR</span></a></li>

                                      <li><a data-toggle="pill" href="#auditretail" class="fancy-button px-2 py-2"><span>RETAIL</span></a></li>

                                      <li><a data-toggle="pill" href="#auditresco" class="fancy-button px-2 py-2"><span>RESCO</span></a></li>

                                      <li><a data-toggle="pill" href="#auditLetter" class="fancy-button px-2 py-2"><span>LETTER</span></a></li>

                                      <li><a data-toggle="pill" href="#auditasset" class="fancy-button px-2 py-2"><span>ASSET</span><span class="badge">7</span></a></li>

                                      <li><a data-toggle="pill" href="#" class="fancy-button px-2 py-2"><span>MASTER</span></a></li>

                                   </ul>

                                   <!-- Tab panes -->

                                </div>

                                <!-- /.panel-heading -->

                                <div class="panel-body p-1">

                                   <div class="tab-content p-0">

                                      <div class="tab-pane fade" id="audittender">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">TENDER</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                   <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audittender-sear1" role="tab"><span>Searching <span class="badge">0</span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audittender-bidding" role="tab"><span>Tech Bidding <span class="badge">0</span></span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audittender-costing" role="tab"><span>Costing <span class="badge">0</span></span></span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audittender-testing" role="tab"><span>Testing </span></a></li>

                                                     </ul>

                                                   </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="audittender-sear1" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audittender-bidding" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audittender-costing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audittender-testing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="auditnbi">

                                         <div class="tender-sec">

                                            <div class="row">

                                              <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">NBI</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditnbi-sear1" role="tab"><span>Searching</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditnbi-bidding" role="tab"><span>Tech Bidding</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditnbi-costing" role="tab"><span>Costing</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditnbi-testing" role="tab"><span>Testing</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="auditnbi-sear1" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Searching / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditnbi-bidding" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Tech Bidding / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditnbi-costing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Costing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditnbi-testing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Testing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="auditproject">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">PROJECT</h5>

                                               </div>

                                             

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditproject-pro" role="tab"><span>Procurment Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditproject-rate" role="tab"><span>Vendor Rate Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditproject-credit" role="tab"><span>Credit Limit Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditproject-job" role="tab"><span>Job Order Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditprojec-drawing" role="tab"><span>Drawing</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditproject-bms" role="tab"><span>Bms Approval </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditproject-sub-bms" role="tab"><span>SUB-BMS Approval</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="auditproject-pro" role="tabpanel">

                                                       <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5 class="m-1">Procurment Request</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#objectepc-project" role="tab"><span>EPC Requisitions</span></a></li>

                                                                       <li><a href="#" class=" btn btn-outline" data-toggle="pill" data-target="#objectoffice-project" role="tab"><span>Office Requisitions</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 col-sm-12">

                                                                 <div class="tab-content p-0">

                                                                    <div class="tab-pane fade px-2" id="objectepc-project" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="objectoffice-project" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditproject-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Vendor Rate Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditproject-credit" role="tabpanel">

                                                         <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                               <h5 class="m-1">Credit Limit Request</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-vendor" role="tab"><span>Vendor</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-supplier" role="tab"><span>Supplier</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-employee" role="tab"><span>Employee</span></a></li>

                                                                       <li><a href="#" class="btn btn-outline" data-toggle="pill" data-target="#demoproject-others" role="tab"><span>Others</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12">

                                                                 <div class="tab-content p-0">

                                                                    <div class="tab-pane fade px-2" id="demoproject-vendor" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Vendor</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-supplier" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Supplier</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-employee" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Employee</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="demoproject-others" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Others</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditproject-job" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Job Order Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditprojec-drawing" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Drawing / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditproject-bms" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Bms Approval / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditproject-sub-bms" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">SUB-BMS Approval / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="auditpurchase">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">PURCHASE</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditpurch-rate" role="tab"><span>Rate Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditpurch-csreq" role="tab"><span>CS Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditpurch-po" role="tab"><span>PO Term </span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="auditpurch-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditpurch-csreq" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditpurch-po" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="hauditmaintenance">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">MAINTENANCE</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditmaintenance-rate" role="tab"><span>Rate Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditmaintenance-csreq" role="tab"><span>CS Request </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditmaintenance-po" role="tab"><span>PO Term </span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="auditmaintenance-rate" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditmaintenance-csreq" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditmaintenance-po" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <div class="tab-pane fade" id="auditcrmwtp">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">CRMWTP</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditcrmwtp-so" role="tab"><span>SO Entry</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditcrmwtp-collection" role="tab"><span>Collection</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditcrmwtp-do" role="tab"><span>DO Entry</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditcrmwtp-dispatch" role="tab"><span>Dispatch</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="auditcrmwtp-so" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">SO Entry / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditcrmwtp-collection" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Collection/ All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditcrmwtp-do" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">DO Entry / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditcrmwtp-dispatch" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Dispatch / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                       <!--Collection -->

                                      <div class="tab-pane fade" id="auditcollection">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">COLLECTION</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditcollect-bill" role="tab"><span>Bill Print</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditcollect-cmc" role="tab"><span>CMC Bill Print</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditcollect-deduction" role="tab"><span>Deduction</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditcollect-cmc-deduct" role="tab"><span>CMC Deduction</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="auditcollect-bill" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Bill Print / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL.NO.</th>

                                                                    <th>DATE</th>

                                                                    <th>REQ&nbsp;NO</th>

                                                                    <th>INSTRUMENT&nbsp;DATE</th>

                                                                    <th>BILL&nbsp;TYPE</th>

                                                                    <th>VALUE</th>

                                                                    <th>PROJ</th>

                                                                    <th>SUB&nbsp;PROJ</th>

                                                                    <th>COLLEXE</th>

                                                                    <th>OPERATION</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                    <td>No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditcollect-cmc" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">CMC Bill Print / All</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditcollect-deduction" role="tabpanel">

                                                        <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5>Deduction</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcolldeduction-deduct" role="tab"><span>Collection of Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcolldeduction-gst" role="tab"><span>Collection of GST Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#holdcolldeduction-tds" role="tab"><span>Collection of  TDS Deduction</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 p-0">

                                                                 <div class="tab-content">

                                                                    <div class="tab-pane fade px-2" id="holdcolldeduction-deduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">Rate Request / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="holdcolldeduction-gst" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CS Request/ All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="holdcolldeduction-tds" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">PO Term / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                 </div>

                                                              </div>

                                                           </div>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditcollect-cmc-deduct" role="tabpanel">

                                                        <div class="tender-sec">

                                                           <div class="row">

                                                              <div class="col-lg-12 col-md-12">

                                                                 <h5>CMC Deduction</h5>

                                                                 <div class="ten-vertical">

                                                                    <ul class="nav nav-pills">

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-deduct" role="tab"><span>CMC Collection of Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-gstdeduct" role="tab"><span>CMC Collection of GST Deduction</span></a></li>

                                                                       <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#cmc-collection-tdsdeduct" role="tab"><span>CMC Collection of  TDS Deduction</span></a></li>

                                                                    </ul>

                                                                 </div>

                                                              </div>

                                                              <div class="col-lg-12 col-md-12 p-0">

                                                                 <div class="tab-content">

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-deduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of Deduction / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-gstdeduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of GST Deduction/ All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

                                                                             </tbody>

                                                                          </table>

                                                                       </div>

                                                                    </div>

                                                                    <div class="tab-pane fade px-2" id="cmc-collection-tdsdeduct" role="tabpanel">

                                                                       <h5 class="bg-success p-1 text-center">CMC Collection of  TDS Deduction / All</h5>

                                                                       <div class="table-responsive">

                                                                          <table class="table table-striped table-bordered" id="searchings">

                                                                             <thead>

                                                                                <tr>

                                                                                   <th>#</th>

                                                                                   <th>Tender Number</th>

                                                                                   <th>Segment Type</th>

                                                                                   <th>Estimated Cost (INR)</th>

                                                                                   <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                                   <th>Operations</th>

                                                                                </tr>

                                                                             </thead>

                                                                             <tbody>

                                                                                <tr class="text-center">

                                                                                   <td colspan="6">No Records Found</td>

                                                                                </tr>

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

                                            </div>

                                         </div>

                                      </div>

                                       <!--end Collection -->

                                       <!----HR------>

                                       <div class="tab-pane fade" id="audithr">

                                          <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">HR</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-loan" role="tab"><span>Loan Advance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-salary" role="tab"><span>Salary Advance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-asset" role="tab"><span>Asset Finance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-other" role="tab"><span>Other Deduction</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-leave-apply" role="tab"><span>Leave Apply</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-leave-cancel" role="tab"><span>Leave Cancel</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-attendance" role="tab"><span>Attendance</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-resignation" role="tab"><span>Resignation</span></a></li>



                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-od" role="tab"><span>OD</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-ol" role="tab"><span>OD Leave</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-out-od" role="tab"><span>Out OD</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-mr" role="tab"><span>Manpower Recruitment</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-onboarding" role="tab"><span>Onboarding</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-leave" role="tab"><span>Leave Assignment</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-promotion" role="tab"><span>Promotion</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-increment" role="tab"><span>Increment </span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-transfer" role="tab"><span>Transfer </span></a></li> 

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#audithr-tx-deduction" role="tab"><span>Tax Deduction </span></a></li> 

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="audithr-loan" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Loan Advance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audithr-salary" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Salary Advance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audithr-asset" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Asset Finance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audithr-other" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Other Deduction</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audithr-leave-apply" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Leave Apply</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audithr-leave-cancel" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Leave Cancel</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audithr-attendance" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Attendance</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audithr-resignation" role="tabpanel">

                                                         <h5 class="bg-success p-1 text-center">Resignation</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="audithr-tx-deduction" role="tabpanel">

                                                         <h5 class="bg-success p-1 text-center">Tax Deduction</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>#</th>

                                                                    <th>Tender Number</th>

                                                                    <th>Segment Type</th>

                                                                    <th>Estimated Cost (INR)</th>

                                                                    <th>Pre-Bid Meeting Date &amp; Time</th>

                                                                    <th>Operations</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="6">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                       <!----end HR------>

                                        <!--retail -->

                                      <div class="tab-pane fade" id="auditretail">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">RETAIL</h5>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end retail -->

                                      <!----RESCO---->

                                      <div class="tab-pane fade" id="auditresco">

                                         <div class="tender-sec">

                                               <div class="row">

                                                   <div class="col-lg-12 col-md-12 col-sm-12">

                                                      <h5 class="m-0">ASSET</h5>

                                                   </div>

                                                  <div class="col-lg-12 col-md-12">

                                                     <div class="ten-vertical">

                                                        <ul class="nav nav-pills">

                                                           <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditresco-procurment-appro" role="tab"><span>Procurment Approval</span></a></li>

                                                        </ul>

                                                     </div>

                                                  </div>

                                                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                     <div class="tab-content p-0">

                                                        <div class="tab-pane fade" id="auditresco-procurment-appro" role="tabpanel">

                                                           <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                           <div class="table-responsive">

                                                              <table class="table table-striped table-bordered" id="searchings">

                                                                 <thead>

                                                                    <tr>

                                                                       <th>SL No</th>

                                                                       <th>Asset PR No</th>

                                                                       <th>Date</th>

                                                                       <th>Placed By</th>

                                                                       <th>Cost Center</th>

                                                                       <th>Location</th>

                                                                       <th>Position</th>

                                                                       <th>Status</th>

                                                                       <th>Operation</th>

                                                                    </tr>

                                                                 </thead>

                                                                 <tbody>

                                                                    <tr class="text-center">

                                                                       <td colspan="9">No Records Found</td>

                                                                    </tr>

                                                                 </tbody>

                                                              </table>

                                                           </div>

                                                        </div> 

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      <!----End RESCO---->

                                      <!--letter -->

                                      <div class="tab-pane fade" id="auditLetter">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">LETTER</h5>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end letter -->

                                      <!-- Asset-->

                                      <div class="tab-pane fade" id="auditasset">

                                         <div class="tender-sec">

                                            <div class="row">

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <h5 class="m-0">ASSET</h5>

                                               </div>

                                               <div class="col-lg-12 col-md-12">

                                                  <div class="ten-vertical">

                                                     <ul class="nav nav-pills">

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditasset-procurment" role="tab"><span>Procurment Request</span></a></li>

                                                        <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#auditasset-maintenance" role="tab"><span>Maintenance Request</span></a></li>

                                                     </ul>

                                                  </div>

                                               </div>

                                               <div class="col-lg-12 col-md-12 col-sm-12">

                                                  <div class="tab-content p-0">

                                                     <div class="tab-pane fade" id="auditasset-procurment" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Procurement Pending Request</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL No</th>

                                                                    <th>Asset PR No</th>

                                                                    <th>Date</th>

                                                                    <th>Placed By</th>

                                                                    <th>Cost Center</th>

                                                                    <th>Location</th>

                                                                    <th>Position</th>

                                                                    <th>Status</th>

                                                                    <th>Operation</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="9">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                     <div class="tab-pane fade" id="auditasset-maintenance" role="tabpanel">

                                                        <h5 class="bg-success p-1 text-center">Maintenance Pending Request</h5>

                                                        <div class="table-responsive">

                                                           <table class="table table-striped table-bordered" id="searchings">

                                                              <thead>

                                                                 <tr>

                                                                    <th>SL No</th>

                                                                    <th>Date</th>

                                                                    <th>REQ NO</th>

                                                                    <th>REQ BY</th>

                                                                    <th>Position</th>

                                                                    <th>Status</th>

                                                                    <th>Operation</th>

                                                                 </tr>

                                                              </thead>

                                                              <tbody>

                                                                 <tr class="text-center">

                                                                    <td colspan="7">No Records Found</td>

                                                                 </tr>

                                                              </tbody>

                                                           </table>

                                                        </div>

                                                     </div>

                                                  </div>

                                               </div>

                                            </div>

                                         </div>

                                      </div>

                                      <!-- end letter -->

                                   </div>

                                </div><!-- /.panel-body -->

                             </div>

                          </div>

                        </div>

                     </div>

                  </div>

                  <!---------End pending approvals------------------>

               </div>

            </div>

            <!--panel-body -->

         </div>

      </div>

   </section>

</div>

<?php require_once('new_footer.php'); ?>



<script type="text/javascript">

   $(document).ready(function() {

       startclock ();

       $('.form-row').isotope({

           itemSelector: '.form-row>div.col-lg-3',              

       }); 

       // filter items on button click

      $('.btn-showcase').on( 'click', 'button', function() {

         $('#misreport').hide();

         var filterValue = $(this).attr('data-filter');

         $('.form-row ul').isotope({ filter: filterValue });

         $('.form-row').isotope({ filter: filterValue });

         

         $('.btn-showcase button').removeClass('btn-primary');

         if($(this).hasClass('misreport')){$('#misreport').show();;}

         $(this).addClass('btn-primary');

      });



      // Dashboard pending actions page for closing another table 28/6/23
      $('.parent-panel li a').click(function() {
         const parentThis = $(this);
         const dataAttr = parentThis.data('attr').toLowerCase();
         $('.parent-panel li').removeClass('active');
         parentThis.parent().addClass('active');
         $('.panel-body .child-panel').each(function() {
            if($(this).data('value').toLowerCase() == dataAttr) {
               $(this).slideToggle();
               setTimeout(() => {
                  if ($(this).css('display') == 'none') {
                     parentThis.parent().removeClass('active');
                  }
               }, 1000)
            } else {
               $(this).slideUp();
            }
         });
      });      

   });



</script>