<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once '../new_header.php' ?>
<?php
  if(isset($_GET['approvercrd'])) {
    $id = $_GET['id'];
    $sql = mysqli_query($con, "UPDATE fin_local_supplier SET isapprove='1' WHERE id='$id'");
    $msg = "Approval Done !!!";
  }
?>
    <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Local Supplier Details</h4>
          </div>
        </div>      <!-- /.row -->
        <?php $id=$_GET['id'];
        $query = mysqli_query($con,"select * from `fin_local_supplier` where id='$id'");
        $fetch = mysqli_fetch_object($query); ?>
        
        
        <div class="row">
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <span style="float:right;">
            <?php if(isset($msg)){ ?>
              <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs"><b>Back</b> to List</button>
            <?php }else{  ?>
              <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs"><b>Back</b> to List</button>
            <?php } ?>
            <a href="mng_local_supplier_view_pdf.php" class="btn btn-default" onclick="downloadPDF(<?php echo $id ?>)" title="Download PDF"  target="_blank">Download PDF</a>
          </span>
          <div class="col-lg-12" id="divID">
            <?php if (isset($_GET['onclick']) && $_GET['onclick'] === 'convertHTMLtoPDF') { ?>
              <h5>Local Supplier Details PDF</h5>
            <?php } ?>

            <legend><h5><b>Basic Info:-</b></h5></legend>
            <div class="panel-body">
              <div class="table-responsive">
                <div class="col-lg-12">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Primary Contact : </label>
                      <?php if($fetch->prmcontnm!=''){  $prmcontnm=$fetch->prmcontnm; }else{  $prmcontnm="NA"; } echo $prmcontnm; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Company Name : </label>
                      <?php echo $fetch->companynm; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Supplier Email :</label>
                      <?php if($fetch->cusmail!=''){ $cusmail=$fetch->cusmail; }else{ $cusmail="NA"; } echo "$cusmail"; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Designation :  </label>
                      <?php if($fetch->dsgntn!=''){ $dsgntn=$fetch->dsgntn; }else{ $dsgntn="NA"; } echo "$dsgntn"; ?>                         
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Department : </label>
                      <?php if($fetch->dprtmnt!=''){ $dprtmnt=$fetch->dprtmnt; }else{ $dprtmnt="NA"; } echo $dprtmnt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label> Website : </label>
                      <?php if($fetch->website!=''){ $website=$fetch->website; }else{ $website="NA"; } echo $website; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Supplier Phone : </label><br>
                      <?php 
                      if($fetch->workph!=''){ $workph=$fetch->workph; }else{ $workph="NA"; }
                      if($fetch->mobileno!=''){ $mobileno=$fetch->mobileno; }else{ $mobileno="NA"; }
                      ?>
                      <?php echo "Work Phone : $workph "; ?><br>
                      <?php echo "Mobile Number : $mobileno "; ?>
                    </div>
                  </div>    
                </div>
              </div>
              <legend><h5><b> Other Details :-</b></h5></legend>
              <div class="table-responsive">
                <div class="col-lg-12">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>GST Treatment : </label>
                      <?php if($fetch->gsttreat!=''){ $gsttreat=$fetch->gsttreat; }else{ $gsttreat="NA"; } echo $gsttreat; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Place Of Supply : </label> 
                      <?php
                      if($fetch->supplyplace!=''){
                        $querysnm = mysqli_query($con,"select sname from `prj_state` where id=$fetch->supplyplace");
                        
                        $dcnt=mysqli_num_rows($querysnm);

                        if($dcnt>0){
                          $prstate = mysqli_fetch_object($querysnm);
                          $sname=$prstate->sname;
                        }else{ $sname="NA"; }
                      }else{ $sname="NA"; }                            
                      echo $sname; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                    <label>Tax Preference :</label>                       
                      <?php if($fetch->taxprefer!=''){ $taxprefer=$fetch->taxprefer; }else{ $taxprefer="NA"; } echo $taxprefer; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Exemption Reason :</label>
                      <?php if($fetch->exmrsn!=''){ echo $fetch->exmrsn; }else{ echo "NA"; } ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>GSTIN / UIN :  </label>                           
                      <?php if($fetch->gstin!=''){ $gstin=$fetch->gstin; }else{ $gstin="NA"; }; echo $gstin; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>GSTIN Attachment : </label>
                      <?php if($fetch->gstin_attach!=''){ ?>
                        <a href="downldfiles.php?download_file=<?php echo $fetch->gstin_attach; ?>"><?php  echo $fetch->gstin_attach; ?></a>
                      <?php }else{ echo "NA"; } ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label> PAN : </label>
                      <?php if($fetch->pan!=''){ $pan=$fetch->pan; }else{ $pan="NA"; } echo $pan; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label> PAN Attach : </label>
                      <?php if($fetch->pan_attach!=''){  ?>
                      <a href="downldfiles.php?download_file=<?php echo $fetch->pan_attach; ?>"><?php echo $fetch->pan_attach;?></a>
                      <?php }else{ echo "NA"; } ?>
                    </div>
                  </div>                        
                </div>
              </div>
              <legend><h5><b> BILLING ADDRESS :-</b></h5></legend>
              <div class="table-responsive">
                <div class="col-lg-12">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Attention : </label>
                      <?php if($fetch->bilattn!=''){ $bilattn=$fetch->bilattn; }else{ $bilattn="NA"; } echo $bilattn; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Country : </label>
                      <?php if($fetch->bilcntry!=''){  $bilcntry=$fetch->bilcntry; }else{ $bilcntry="NA"; } echo $bilcntry; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Address :</label>
                      <?php if($fetch->biladd!=''){ $biladd=$fetch->biladd; }else{ $biladd="NA"; } echo "$biladd"; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>City :</label>
                      <?php if($fetch->bilcity!=''){ $bilcity=$fetch->bilcity; }else{ $bilcity="NA"; } echo $bilcity; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>State:  </label>
                      <?php
                      if($fetch->bilstate!=0){
                        $querybilst = mysqli_query($con,"select sname from `prj_state` where id=$fetch->bilstate");
                        $dcnt=mysqli_num_rows($querybilst);
                        $prstate = mysqli_fetch_object($querybilst);
                        $sname=$prstate->sname;
                      }else{ $sname="NA"; }
                      echo $sname; ?> 
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Zip Code : </label>
                      <?php if($fetch->bilattn!=''){ $bilattn=$fetch->bilattn; }else{ $bilattn="NA"; } echo $fetch->bilzip; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label> Phone : </label>
                      <?php if($fetch->bilphone!=''){ $bilphone=$fetch->bilphone; }else{ $bilphone="NA"; } echo $bilphone; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label> Fax : </label>
                      <?php if($fetch->bilattn!=''){ $bilattn=$fetch->bilattn; }else{ $bilattn="NA"; } echo $bilattn; ?>
                    </div>
                  </div>
                </div>
              </div>
              <legend><h5><b> SHIPPING ADDRESS :-</b></h5></legend>
              <div class="table-responsive">
                <div class="col-lg-12">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Attention : </label>
                      <?php if($fetch->shpattn!=''){ $shpattn=$fetch->shpattn; }else{ $shpattn="NA"; } echo $shpattn;  ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Country : </label>
                      <?php if($fetch->shpcntry!=''){ $shpcntry=$fetch->shpcntry; }else{ $shpcntry="NA";  }; echo $shpcntry; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Address :</label>                       
                      <?php if($fetch->shpadd!=''){ $shpadd=$fetch->shpadd; }else{ $shpadd="NA"; }; echo $shpadd; ?>
                  </div>
                </div>                <!-- //   -->
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>City :</label>
                    <?php if($fetch->shpcity!=''){ $shpcity=$fetch->shpcity; }else{ $shpcity="NA"; };  echo $shpcity; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>State:  </label>
                    <?php if($fetch->shpstate!=0){
                      $queryshpst = mysqli_query($con,"select sname from `prj_state` where id=$fetch->shpstate");
                      $dcnt=mysqli_num_rows($queryshpst);
                      $prstate = mysqli_fetch_object($queryshpst);
                      $sname=$prstate->sname;
                    }else{ $sname="NA"; }
                    echo $sname; ?>
                  </div>    <!--  -->
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Zip Code : </label>
                    <?php if($fetch->shpzip!=''){ $shpzip=$fetch->shpzip; }else{ $shpzip="NA"; }; echo $shpzip; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label> Phone : </label>
                    <?php if($fetch->shpphone){ $shpphone=$fetch->shpphone; }else{ $shpphone="NA"; }; echo "NA"; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label> Fax : </label>
                    <?php  if($fetch->shpfax!=''){ $shpfax=$fetch->shpfax; }else{ $shpfax="NA"; } echo $shpfax; ?>
                  </div>
                </div>
              </div>
            </div>
            <legend><h5><b>Other Documents:-</b></h5></legend>
            <table class="table table-bordered">                        
              <tr>    
                <td align="center">Document :</td>
                <td align="center">Document Attachments :</td>
              </tr>
              <?php
              $suplr_id=$fetch->id;
              $suplrdocs = mysqli_query($con,"select x.* from fin_local_supplier_otherdocs x ,fin_local_supplier y where x.suplr_id=y.id and x.suplr_id='$suplr_id' ORDER BY x.id ");
              $cntsuplrdocs=mysqli_num_rows($suplrdocs);
              if($cntsuplrdocs>0){
                while($suplrdocsdata = mysqli_fetch_object($suplrdocs)) {  ?>
                  <tr>                        
                    <td> <?php echo $suplrdocsdata->document_name; ?></td>
                    <td>
                      <?php if($suplrdocsdata->doc_attach!=''){ ?> <a href="downldfiles.php?download_file=<?php echo $suplrdocsdata->doc_attach; ?>"><?php  echo $suplrdocsdata->doc_attach; ?></a>
                      <?php }else{ echo "NA"; } ?>
                    </td>
                  </tr>
                <?php } 
              }else{ ?>
                <tr><td colspan="2" align="center"><b>No Records Found.</b></td></tr>
              <?php } ?>
            </table>
            <?php
            $sessionid=$_SESSION['ERP_SESS_ID'];
            $createdby=$fetch->created_by;

            if($fetch->isapprove==0 && ($sessionid==18 || $sessionid==74)){ ?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">  
                <div class="panel panel-default">
                  <div class="panel-heading clearfix p-1 bg-dark">
                    <div class="pull-left">
                      <div class="nav nav-pills">
                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel</a>
                        <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="panel-body p-1">
                  <div class="tab-content p-0">
                    <div class="tab-pane fade active in" id="approvel-pills">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="approve_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                            <input type="hidden" value="<?php echo $_GET['id'];?>" name="supplier_id" id="supplier_id">
                            <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to approve it"></textarea>
                            <div id="approver-error" class="text-danger"></div>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="button" name="fapprove" id="submittedText2" value="Submit"  class="btn btn-success mr-2 mt-4">
                        </div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="reject-pills">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                            <input type="hidden" value="<?php echo $_GET['id'];?>" name="supplier_id" id="supplier_id">
                            <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                            <div id="reject-error" class="text-danger"></div>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="button" name="fcancel" id="submittedText" value="Submit" class="btn btn-success mr-2 mt-4">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php } ?>
            <!-- Approval trail -->
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                  <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0">Approval Trail:</h5>
                  </div>
                  <div class="panel-body">
                    <div class="panel-group" id="accordion">
                      <div class="panel panel-default">
                        <div class="panel-heading">
                          <h4 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                          </h4>
                        </div>
                        <div id="collapseOne" class="panel-collapse collapse in">
                          <div class="panel-body">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                  <thead>
                                    <tr class="bg-success">
                                      <th style="width: 73px;">Sl.NO</th>
                                      <th>Status</th>
                                      <th>By</th>
                                      <th>Date</th>
                                      <th>Message</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                        <?php
                                            $Date = date('Y-m-d H:i:s', strtotime($row->created_at)); // Format the date and time
                                            $renthistry = mysqli_query($con, "SELECT fslhd.status, CASE WHEN fslhd.status = 1 THEN 'approve' WHEN fslhd.status = 3 THEN 'reject' END AS StatusDescription, me.fullname, me.id,
                                                                            fslhd.created_at AS Date, fslhd.message FROM fin_local_supplier_history_details AS fslhd JOIN mstr_emp AS me ON fslhd.created_by = me.id
                                                                            JOIN fin_local_supplier AS fls ON fls.id = fslhd.supplier_id WHERE fls.id = '$id'");
                                            $i = 1;
                                            while ($row = mysqli_fetch_object($renthistry)) {
                                                $status = ($row->status == 1) ? 'Approve' : (($row->status == 3) ? 'Reject' : 'Unknown');
                                                ?>
                                                <tr>
                                                    <td><?php echo $i ?></td>
                                                    <td><?php echo $status; ?></td>
                                                    <td><?php echo $row->fullname; ?></td>
                                                    <td><?php echo $row->Date; ?></td>
                                                    <td><?php echo $row->message; ?></td>
                                                </tr>
                                                <?php
                                                $i++;
                                            }
                                        ?>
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
            <!-- approval trail end -->
          </div>                        <!-- /.table-responsive -->
        </div>                    <!-- /.panel-body -->
        </div>                <!-- /.panel -->      
      </div>  
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
  
<script type="text/javascript"> </script>
    <!-- Metis Menu Plugin JavaScript -->  <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->      <script src="../js/startmin.js"></script>



<!-- PDF --> 
<script>
  function downloadPDF(id) {
    // Construct the URL with the ID parameter
    var url = 'mng_local_supplier_view_pdf.php?id=' + id;

    // Open the URL in a new tab/window
    window.open(url, '_blank');
  }
</script>

    <!-- js validation -->
   
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(document).ready(function() {
    // Submit form for the Approve tab
    function submitApproverForm() {
        var reason = $('#approve_rf').val();
        var supplierid = $('#supplier_id').val();
        var parameter = 'Approval';
        if (reason == '') {
            $('#approver-error').text('Please provide a reason.');
        } else {
            $.ajax({
                url: 'submit_approve.php', // Replace with the actual backend URL
                type: 'POST',
                data: { reason: reason, supplierid: supplierid, parameter: parameter },
                success: function(response) {
                    // Handle the response from the server
                    if (response == 1) {
                        Swal.fire({
                            title: 'Success',
                            text: 'Approval submitted successfully',
                            icon: 'success'
                        }).then(function() {
                            window.location.href = 'mnglclsuplr.php'; // Replace with the desired redirect URL
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Failed to submit approval',
                            icon: 'error'
                        });
                    }
                }
            });
        }
    }

    // Submit form for the Reject tab
    function submitRejectForm() {
        var reason = $('#cancel_rf').val();
        var supplierid = $('#supplier_id').val();
        var parameter = 'Reject';
        if (reason == '') {
            $('#reject-error').text('Please provide a reason.');
        } else {
            $.ajax({
                url: 'submit_approve.php', // Replace with the actual backend URL
                type: 'POST',
                data: { reason: reason, supplierid: supplierid, parameter: parameter },
                success: function(response) {
                    // Handle the response from the server
                    if (response == 1) {
                        Swal.fire({
                            title: 'Success',
                            text: 'Rejection submitted successfully',
                            icon: 'success'
                        }).then(function() {
                            window.location.href = 'mnglclsuplr.php'; // Replace with the desired redirect URL
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Failed to submit rejection',
                            icon: 'error'
                        });
                    }
                }
            });
        }
    }

    // Attach click event handlers to the submit buttons
    $('#approvel-pills').on('click', '#submittedText2', submitApproverForm);
    $('#reject-pills').on('click', '#submittedText', submitRejectForm);
  });
</script>