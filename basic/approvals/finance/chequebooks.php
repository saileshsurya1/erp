<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>

            
<?php 
  $sessionid=$_SESSION['ERP_SESS_ID'];
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo totalChqbook($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">

              <div class="tab-pane fade in active" id="pending">
                <div class="table-responsive">
                  <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr> 
                        <th>SL.No.</th>
                        <th>ORGANIZATION</th>
                        <th>BANK</th>
                        <th>ACCOUNT NO</th>
                        <th>CHEQUE BOOK NO</th>
                        <th>ISSUE DATE</th>
                        <th>TOTAL CHEQUE</th>
                        <th>STATUS</th>
                        <th>VIEW</th>
                      </tr> 
                    </thead>
                    <tbody>
                    <?php 
                    $result = mysqli_query($con,"SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x, `fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`apvl_status`='0' ORDER BY x.`id` DESC");
                    $total_results = mysqli_num_rows($result);
                    $i=0;
                    while($fetch=mysqli_fetch_object($result))  
                    {
                      $i++; ?>
                      <tr>
                        <td><?php  echo $i; ?></td>
                        <td><?php echo $fetch->orgstn;?></td>
                        <td><?php  echo $fetch->bankname; ?></td>
                        <td><?php  echo $fetch->accnum; ?></td>
                        <td><?php  echo $fetch->chkbk_no; ?></td>
                        <td><?php echo $fetch->issudt; ?></td>
                        <td><?php echo $fetch->no_of_leaf; ?></td>
                        <th>
                          <?php 
                          if($fetch->apvl_status=='0'){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->apvl_status=='3'){ echo "<span style='color:red'>Cancel</span>"; }if($fetch->apvl_status=='1'){ echo "<span style='color:green'>Approved </span>"; } ?>
                        </th>
                        <td>
                          <a href="../finance/cheqbkentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                        </td>
                      </tr>
                    <?php
                    }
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