<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include('function.php'); ?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#dolrtbl').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#dollartbl').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>


<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
      <!-- uy -->
        <div class="panel tabbed-panel panel-info">
          <?php
            $adtn='';
            $commhdid = array("327","18","328"); // Commercial Dept Approval IDs
                      // Ashutosh=327   sisr sir = 18  Sambit=328
            $finempid = array("281","74"); // Financial Dept Approval IDs   
                      // lalit sir =216    Bikash Sir=281   Sushant sir=74
            $finhdid = array("13","8","216");    // Financial Dept Approval IDs
                      // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir
            if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {
              $adtn=" AND x.`aprvl_status`= '0' ";
            }
            else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
              $adtn=" AND x.`aprvl_status`= '1'";
            }
            else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
              $adtn=" AND x.`aprvl_status`= '2'";
            }
          ?>
          <div class="panel-heading clearfix">
              <div style="margin-left:20px;">
                  <ul class="nav nav-tabs" style="font-weight: bold">
                      <li><a href="#tab-primary-2" data-toggle="tab">My Pendings (<?php echo chqRqstPendings($con,$adtn); ?>)</a></li>
                      <li><a href="#tab-primary-3" data-toggle="tab">My Holds (<?php echo chqRqstHolds($con,$adtn); ?>)</a></li>
                  </ul>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="tab-content">
<div class="tab-pane fade" id="tab-primary-2">
<div class="table-responsive">
              <table id="dolrtbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr> 
                          <th>Sl.No.</th>
                          <th>Date</th>
                          <th>Cheques Request Number</th>
                          <th>Purpose</th>
                          <th>Cheque Type</th>
                          <th>Amount</th>
                          <th>Status</th>
                          <th>Operations</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php 
  $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` AND x.`holdstatus`='0' ".$adtn." ORDER BY x.`id` DESC");

  if($adtn!=''){
    $total_results = mysqli_num_rows($result);
  }else{
    $total_results = 0;
  }

  if($total_results>0){
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { 
          $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->entrydate; ?></td>
              <td><?php  echo $fetch->chquniqnm; ?></td>
              <td>
              <?php 
                if($fetch->propstyp=='1') {
                  echo "SUPPLY</option>";
                }else{
                    if($fetch->prpsnm==0) {
                      echo "OTHERS(SPECIFY DETAILS)";
                    }else if($fetch->prpsnm==2){  
                      echo "Insurance";
                    }else if($fetch->prpsnm==3){  
                      echo "Finance";                       
                    }else if($fetch->prpsnm==4){  
                      echo "New account Opening";                       
                    }else if($fetch->prpsnm==5){  
                      echo "For Unsecured Loan";                     
                    }else if($fetch->prpsnm==6){  
                      echo "DD";                       
                    }else if($fetch->prpsnm==7){  
                      echo "FD";                       
                    }else if($fetch->prpsnm==8){  
                      echo "Vendor";                       
                    }else if($fetch->prpsnm==9){  
                      echo "Transporter";                       
                    }else if($fetch->prpsnm==10){ 
                      echo "Employee";                      
                    }
                }
              ?> 
              </td>
              <td><?php  echo $fetch->chqtyp; ?></td>
              <td><?php  echo $fetch->amount; ?></td>
              <td>
                  <?php 
                  $holdstatus=$fetch->holdstatus;
                  if($holdstatus=='1'){ ?>                
                  <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                  <?php }else{ 
                  $aprv=$fetch->aprvl_status;
                  if($aprv=='0'){ ?>
                  <button class="btn btn-link btn-xs"><b>Raised</b></button>
                  <?php  } 
                  if($aprv=='1'){ ?>
                  <button class="btn btn-info btn-xs"><b>Passed</b></button>
                  <?php  } 
                  if($aprv=='2'){ ?>
                  <button class="btn btn-primary btn-xs"><b>Approved</b></button>
                  <?php } 
                  if($aprv=='3'){ ?>
                  <button class="btn btn-success btn-xs"><b>Released</b></button>
                  <?php  }
                  if($aprv=='4'){ ?>
                    <button class="btn btn-secondary btn-xs"><b>Cancel</b></button>
                  <?php } 
                  } ?>
              </td>
              <td>
              <?php 
              $aprvstg=$fetch->aprvl_status;  
              $created_by=$fetch->created_by; 
              if( $aprvstg=='0' && $created_by==$sessionid ){?> 
                <a href="finance/cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
           <?php } ?> 
                <a href="finance/chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr>  
    <?php $st++; 
        } } ?>
      </tbody>
  </table>
</div>
</div>                                    
<div class="tab-pane fade" id="tab-primary-3">
  <div class="table-responsive">
      <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr> 
                          <th>Sl.No.</th>
                          <th>Date</th>
                          <th>Cheques Request Number</th>
                          <th>Purpose</th>
                          <th>Cheque Type</th>
                          <th>Amount</th>
                          <th>Status</th>
                          <th>Operations</th>
                      </tr>  
                  </thead>
                  <tbody>
                    
<?php  $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` AND x.`holdstatus`='1' ".$adtn." ORDER BY x.`id` DESC");
  $total_results = mysqli_num_rows($result); 

        if($adtn!=''){
          $total_results = mysqli_num_rows($result);
        }else{
          $total_results = 0;
        }
        $st=1;
        if($total_results>0){
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->entrydate; ?></td>
              <td><?php  echo $fetch->chquniqnm; ?></td>
              <td><?php if($fetch->propstyp=='1') {
                        echo "SUPPLY</option>";
                      }else{
                          if($fetch->prpsnm==0) {
                            echo "OTHERS(SPECIFY DETAILS)";
                          }else if($fetch->prpsnm==2){  
                            echo "Insurance";
                          }else if($fetch->prpsnm==3){  
                            echo "Finance";                       
                          }else if($fetch->prpsnm==4){  
                            echo "New account Opening";                       
                          }else if($fetch->prpsnm==5){  
                            echo "For Unsecured Loan";                     
                          }else if($fetch->prpsnm==6){  
                            echo "DD";                       
                          }else if($fetch->prpsnm==7){  
                            echo "FD";                       
                          }else if($fetch->prpsnm==8){  
                            echo "Vendor";                       
                          }else if($fetch->prpsnm==9){  
                            echo "Transporter";                       
                          }else if($fetch->prpsnm==10){ 
                            echo "Employee";                      
                          }
                      }
                     ?> 
              </td>
              <td><?php  echo $fetch->chqtyp; ?></td>
              <td><?php  echo $fetch->amount; ?></td>
              <td>
                  <?php 
                  $holdstatus=$fetch->holdstatus;
                  if($holdstatus=='1'){ ?>                
                  <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                  <?php }else{ 
                  $aprv=$fetch->aprvl_status;
                  if($aprv=='0'){ ?>
                  <button class="btn btn-link btn-xs"><b>Raised</b></button>
                  <?php  } 
                  if($aprv=='1'){ ?>
                  <button class="btn btn-info btn-xs"><b>Passed</b></button>
                  <?php  } 
                  if($aprv=='2'){ ?>
                  <button class="btn btn-primary btn-xs"><b>Approved</b></button>
                  <?php } 
                  if($aprv=='3'){ ?>
                  <button class="btn btn-success btn-xs"><b>Released</b></button>
                  <?php  }
                  if($aprv=='4'){ ?>
                    <button class="btn btn-secondary btn-xs"><b>Cancel</b></button>
                  <?php } 
                  } ?>
              </td>
              <td>
              <?php $aprvstg=$fetch->aprvl_status;  $created_by=$fetch->created_by; if( $aprvstg=='0' && $created_by==$sessionid ){?> 
                <a href="finance/cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
           <?php } ?> 
                <a href="finance/chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr>              
    <?php $st++;
        } }
// Error Message For Record Not Found.
?>
      </tbody>
  </table>
</div>
                          </div>
                      </div>
                  </div>
              </div>
<!-- uy -->
<!-- /.table-responsive -->
      </div>
		<!-- panel body ends-->
           </div>
      </div>
  </div>
<!-- /row ends here -->