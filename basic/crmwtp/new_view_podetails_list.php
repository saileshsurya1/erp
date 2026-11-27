<?php
    require_once('../auth.php'); 
    require_once('../config.php');
    include('../approvalmatrixfunction.php');
    include_once('../workflownotif.php');
    require_once '../new_header.php' ;

    $sessionid=$_SESSION['ERP_SESS_ID'];
    $id=$_GET['id'];
     $result = mysqli_query($con,"SELECT x.*,z.fullname,c.companynm,c.prmcontnm FROM crmwtp_po_details x,mstr_emp z,fin_customers c WHERE  x.created_by=z.id  AND c.id=x.customer AND x.id=".$id." ORDER BY x.id DESC");
     $row=mysqli_fetch_object($result);
?>
    <div id="page-wrapper">
      <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">View SO Details
                   <span class="float-right list_icon mt-1">
                       <a href="user_so_details.php?so_type=user_all" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
              </div>
            </div>
         <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row">
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="enter_by">Enter By :</label>
                              <?php echo $row->fullname; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Date:</label>
                              <?php echo date('d-m-Y', strtotime($row->date)); ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="cmpny_nme">Company Name:</label>
                              <?php echo getCompanyName($con,$row->organisation); ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="compny_addrss">Company Address:</label>
                              <?php echo getCompanyAddress($con,$row->company_address); ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="po_no">Customer PO</label>
                              <?php echo $row->po_no; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="po_date">PO Date</label>
                              <?php echo date('d-m-Y', strtotime($row->po_date)); ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="group_subtype">SO NO</label>
                              <?php echo $row->ref_id; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="group_subtype">Sub Type</label>
                              <?php echo $row->subtypenm; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                           <label for="customer_id">Customer Name</label>
                              <?php echo $row->companynm; ?>                          
                         </div>
                      </div>
                  </div>
                       <?php    
                          $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname,a.typenm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=".$row->customer);
                          
                            $fetch = mysqli_fetch_object($sql_fetch);
                       ?>
                     <div class="clearfix"></div>
                    
                     <div id="add_resp">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <h5 class="fw-bolder text-decoration-underline text-info"> BILLING ADDRESS</h5>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Customer Name: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->companynm; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Country: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->bilcntry; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Address: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->biladd; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>City: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->bilcity; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>State: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo getStateName($con,$fetch->bilstate); ?>
                                 
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Zip Code: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->bilzip; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Phone: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->bilphone; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Fax: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->bilfax; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Contact Person: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->prmcontnm; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>GSTIN: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->gstin; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Cell: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->mobileno; ?>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <h5 class="fw-bolder text-decoration-underline text-info"> SHIPPING ADDRESS</h5>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Customer Name: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->companynm; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Country: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $row->shipping_country; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Address: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $row->shipping_address; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>City: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $row->shipping_city; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>State: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo getStateName($con,$row->shipping_state); ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Zip Code: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $row->shipping_pin; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Phone: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $row->shipping_phone; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Fax: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $row->shipping_fax; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Contact Person: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $row->shipping_contperson; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>GSTIN: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->gstin; ?>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                 <label>Cell: </label>
                              </div>
                              <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                                 <?php echo $fetch->mobileno; ?>
                              </div>
                           </div>
                        </div>
                     </div>
                   
                </form>
             </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover">
                      <thead>
                         <tr class="bg-dark">
                            <th>Material</th>
                            <th>HSN</th>
                            <th>Quantity</th>
                            <th>UOM</th>
                            <th>Rate</th>
                            <th>IGST</th>
                            <th>CGST</th>
                            <th>SGST</th>
                            <th>GST Amount</th>
                            <th>Total Amount</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                            $total_igst = 0;
                            $total_cgst = 0;
                            $total_sgst = 0;
                            $total_gst = 0;
                            $total_amt = 0;
                            $result2 = mysqli_query($con,"SELECT x.* FROM `crmwtp_po_items` x WHERE  x.`po_id`=".$id." ORDER BY x.`id` ASC ");
                               while($row2=mysqli_fetch_object($result2))
                               {
                             ?>
                         <tr>
                            <th><?php if($row2->material_type==2){ echo  $row2->material_id;}else{ echo  getMaterialName($con,$row2->material_id);} ?></th>
                            <th><?php echo  $row2->hsn; ?></th>
                            <th><?php echo  $row2->qty; ?></th>
                            <th><?php echo  $row2->uom; ?></th>
                            <th><?php echo  $row2->rate; ?></th>
                            <th><?php echo  $row2->igst; ?></th>
                            <th><?php echo  $row2->cgst; ?></th>
                            <th><?php echo  $row2->sgst; ?></th>
                            <th><?php echo  $row2->total_gst; ?></th>
                            <th><?php echo  $row2->total_amt; ?></th>
                         </tr>
                         <?php 
                            $total_igst+=$row2->igst_amt;
                            $total_cgst+=$row2->cgst_amt;
                            $total_sgst+=$row2->sgst_amt;
                            $total_gst+=$row2->total_gst;
                            $total_amt+=$row2->total_amt;
                             
                            } ?>
                         <tr>
                            <td colspan="7" ><span style="float: right;">IGST </span>  </td>
                            <td></td>
                            <td><?php echo $total_igst; ?></td>
                            <td><?php echo $total_amt; ?></td>
                         </tr>
                         <tr>
                            <td colspan="7" ><span style="float: right;">CGST </span>  </td>
                            <td></td>
                            <td><?php echo $total_cgst; ?></td>
                            <td><?php echo $total_amt; ?></td>
                         </tr>
                         <tr>
                            <td colspan="7" ><span style="float: right;">SGST </span>  </td>
                            <td></td>
                            <td><?php echo $total_sgst; ?></td>
                            <td><?php echo $total_amt; ?></td>
                         </tr>
                         <tr>
                            <td colspan="7" ><span style="float: right;">TOTAL</span>   </td>
                            <td></td>
                            <td><?php echo $total_gst; ?></td>
                            <td><?php echo $total_amt; ?></td>
                         </tr>
                      </tbody>
                   </table>
                </div>
             </div>

             <div class="form-row col-xs-12">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                   <div class="form-group">
                      <label for="customer_id">PAY TERMS : </label>
                   </div>
                </div>
                <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                   <div class="form-group">
                      <?php echo  $row->pay_terms; ?>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                   <div class="form-group">
                      <label for="customer_id">DELIVERY SCHEDULE : </label>
                   </div>
                </div>
                <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                   <div class="form-group">
                      <?php echo  $row->delivery_schedule; ?>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                   <div class="form-group">
                      <label for="customer_id">OTHER TERMS & CONDITIONS: </label>
                   </div>
                </div>
                <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                   <div class="form-group">
                      <?php echo  $row->terms_conditions; ?>
                   </div>
                </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                 <div class="form-group">
                   <label for="customer_id">Attach PO  </label>
                   <a href="upload/po_attachment/<?php echo  $row->attach_po; ?>">  <?php echo  $row->attach_po; ?></a>
                   <img src="upload/po_attachment/<?php echo  $row->attach_po; ?>" width="150" class="thumbnail" height="100">
                 </div>
               </div>
               <?php if($row->po_status==1 and $row->pi_status==0){ ?>
               <div class="col-lg-9 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group" style="float: right;">
                     <label for="customer_id">&nbsp; </label>
                     <a href="new_convert_pidetails.php?id=<?php echo $row->id?>"><button  type="button" class="btn btn-warning" onclick="return confirm('Are you sure convert this SO to PI ?');">Convert to PI</button></a>
                  </div>
               </div>
               <?php } ?>
            </div>
         </div>
         <div class="clearfix"></div>

         <?php
            $created_by = $row->created_by;
           

            $url = 'crmwtp/add_so_details.php';
            $menuid = getMenuById($con,$url);
            $deptid = getdeptid($con,$created_by);
            $stage = $row->stage;
            $status = $row->po_status;
      
           $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
            $empdtls = explode(',',$action_button_show);
            if( $status != '3' && in_array($sessionid, $empdtls)){
          ?> 
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="panel panel-default">
                 <div class="panel-heading clearfix p-1 bg-dark">
                    <div class="pull-left">
                       <div class="nav nav-pills">
                          <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                          <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                          <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>

                          <?php if( $status != '4' && $status != '3' && in_array($sessionid, $empdtls)){ ?>
                            <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold "id="<?= $id; ?>">Hold</a>
                          <?php } ?>
                       </div>
                    </div>
                    <div class="panel-title pull-right p-0">
                       <div class="list_icon text-right">
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                       </div>
                    </div>
                 </div>
                <!-- /.panel-heading -->
                 <div class="panel-body p-1">
                    <div class="tab-content p-0">
                       <div class="tab-pane fade active in" id="approvel-pills">
                          <div class="row" id="approveform">
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <div class="form-group">
                                      <input type="hidden" name="so_id" id="so_id" value="<?php echo $_GET['id']; ?>">
                                      <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                      <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                      <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                      <input type="hidden" name="itemmsg" id="itemmsg" value="<?php echo $itemmsg; ?>">
                                      <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                      <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                   </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                   <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                                   <div class="" style="padding-top: 20px;text-align: left;">
                                      <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                   </div>
                                </div>
                             </form>
                          </div>
                       </div>
                       <div class="tab-pane fade" id="recheck-pills">
                          <div class="row">
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <div class="form-group">
                                      <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                      <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                   </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                   <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
                                   <div class="" style="padding-top: 20px;text-align: left;"> 
                                      <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                                   </div>
                                </div>
                             </form>
                          </div>
                       </div>
                       <div class="tab-pane fade" id="reject-pills">
                          <div class="row">
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <div class="form-group">
                                      <label for="cancel_rf"><h5 class="fw-bolder m-0">Cancel Reason</h5></label>
                                      <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                   </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                   <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
                                      <div class="" style="padding-top: 20px;text-align: left;"> 
                                        <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                      </div>
                                </div>
                             </form>
                          </div>
                       </div>
                       <div class="tab-pane fade" id="hold-pills">
                          <div class="row">
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                      <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                   </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                   <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                   <div class="" style="padding-top: 20px;text-align: left;"> 
                                      <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                  </div>
                                </div>
                             </form>
                          </div>
                       </div>
                    </div>
                 </div>
                <!-- /.panel-body -->
              </div>
            </div>
             <?php }?>

             <!-----------------Collapsible Panel: ------------->        
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                 <div class="panel-heading bg-dark">
                     <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                 </div>
                  <div class="panel-body p-1">
                     <div class="mb-0 panel-group" id="accordion">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                              <h4 class="panel-title">
                                 <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                              </h4>
                           </div>
                           <div id="collapseOne" class="panel-collapse collapse in">
                                 <div class="table-responsive">
                                    <table class="mb-0 table table-bordered table-hover table-striped">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>Status</th>
                                             <th>Action By</th>
                                             <th>Date</th> 
                                             <th>Message</th>
                                             <th>IP Address</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                           <?php
                                           $query_action = mysqli_query($con , "SELECT * FROM  crmwtp_po_details_history WHERE so_id = '$id' ORDER BY `id` DESC");
                                         
                                           $i=1;
                                            while($fatch=mysqli_fetch_object($query_action)){
                                      
                                            ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td class="text-warning2 fw-bolder">
                                               <?php
                                                if($fatch->app_status == 4){ echo "Hold";
                                                   }else if($fatch->app_status == 6){ echo "Reject";
                                                   }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                }else if($fatch->app_status == 0){ echo " Request Raised ";
                                                   } else{
                                             echo $fatch->stage_remark; }?>
                                            
                                             </td>
                                             <td>
                                                <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->action_by'");
                                          
                                                 $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                 
                                             <td><?php echo date('d-m-Y H:i:s', strtotime($fatch->created_on)); ?> 
                                                </td>
                                             <td><?php echo $fatch->msg;?></td>
                                             <td><?php echo $fatch->ip_add;?></td>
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
           <div class="clearfix"></div>
            <!----- /Collapsible Panel: ---->
          </div>
      </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>


   <?php  
      function getMaterialName($con,$id)
      {
      
          $query = mysqli_query($con,"SELECT model_name  FROM crmwtp_product_details WHERE id='$id' order by id DESC limit 1;");
      
        $row = mysqli_fetch_object($query);
        return $row->model_name;
      
      }
      function getStateName($con,$stid)
        {
          $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
          $fthst = mysqli_fetch_object($splyqr);
          return $fthst->sname;
        }
        function getCompanyName($con,$comid)
        {
          $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
          $fthst = mysqli_fetch_object($splyqr);
          return $fthst->organisation;
        }
        function getCompanyAddress($con,$addrid)
        {
          $splyqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id`='$addrid'");
          $fthst = mysqli_fetch_object($splyqr);
          return $fthst->addrs_1.' ,'.$fthst->addrs_2.' ,'.$fthst->addrs_2;
        }
      ?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'crmwtp/add_so_details.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
$sql = mysqli_query($con, "SELECT * FROM `crmwtp_po_details` WHERE `id`=".$id );
$fetch = mysqli_fetch_object($sql);
$status = $fetch->po_status;
?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });

</script>



<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
   var msg     = $('#message').val();
   var so_id = $('#so_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var action  = 'approve';
   //alert(msg);
   if (msg == '') {
      $('#emessage').html(" Enter Message !");
      $('#errormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "approval_function.php",
         data: {msg:msg,so_id:so_id,menu_id:menu_id,action:action,status:status,stageno:stageno},
         type: 'POST',
         success: function(data) {
             alert('Approved successfully!!');
             document.location.href='approval_SO_listing.php?so_type=pending';
             // console.log(data)  
         }
      });
   }
});
$('#rechecksubmit').click(function() {
   var msg = $('#recheckmessage').val();
   var so_id = $('#so_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var actionrecheck = 'recheck';
   //alert(msg);
   if (msg == '') {
      
      $('#recheckemessage').html(" Enter Message !");
      $('#recheckerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "approval_function.php",
         data: {msg:msg,so_id:so_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno},     
         type: 'POST',
         success: function(data) {
            console.log(data);
             alert('Rechecked successfully!!');
              document.location.href='approval_SO_listing.php?so_type=pending';   
         }
      });
   }
});
$('#cancelsubmit').click(function() {
   var msg = $('#cancelmessage').val();
   var so_id = $('#so_id').val();
   var menu_id = $('#menu_id').val();
   var status = $('#status').val();
   var stageno = $('#stage').val();
   var actioncancel = 'cancel';
   //alert(stageno);
   if (msg == '') {
      $('#cancelemessage').html(" Enter Message !");
      $('#cancelerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "approval_function.php",
         data: {msg:msg,so_id:so_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno},
         type: 'POST',
         success: function(data) {
            alert('cancelled!!');
             document.location.href='approval_SO_listing.php?so_type=pending';
            // console.log(data);
         }
      });
   } 
});
$('#holdsubmit').click(function() {
      var msg = $('#holdmessage').val();
      var so_id = $('#so_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var actionhold = 'hold';
     // alert(menu_id);
      if (msg == '') {
         $('#holdemessage').html(" Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "approval_function.php",
            data: {msg:msg,so_id:so_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                alert('hold successfully!!');
                document.location.href='approval_SO_listing.php?so_type=pending';
            }
         });
      }
   });
});
</script>

   
 <script type="text/javascript">
         $(document).ready(function(){
      ezoom.onInit($('#imgDiv img'), {
         hideControlBtn: false,
         onClose: function (result) {
            console.log(result);
         },
         onRotate: function (result) {
            console.log(result);
         },
      });
   
   });
</script>


