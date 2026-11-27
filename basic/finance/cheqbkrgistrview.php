<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{    
  $id=$_GET['id'];
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Cheque Book Register View: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
      <!-- // Used For Auto Typing Search-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!--//Clock-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <script>
      $(document).ready(function() { 
      startclock ();
      })
      </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php require_once('../header.php'); // include Header Portion ?>
          <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header"><b>Cheque Book Register View Details</b></h4>
            </div>
          </div>
          <?php
          $query = mysqli_query($con,"SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x,`fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d  WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`id`='$id' AND x.`apvl_status`='1'");
              $fetch = mysqli_fetch_object($query);
         
          ?>
          <div class="row">
            <span style="float:right;">
              <button onClick='javascript:location.href="cheqbkrgistrlist.php"' class="btn btn-warning" style="font-weight: bold;">Back To List</button>
            </span>    
            <div class="col-lg-12">
              <legend><h5><b>Basic Info:-</b></h5></legend>          
              <div class="panel-body">
                <div class="table-responsive">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Organization : </label>
                      <?php echo $fetch->orgstn; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Date Of Issue :</label>
                      <?php echo $fetch->issudt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Bank Name : </label>
                      <?php echo $fetch->bankname; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Number Of Leafs:</label>
                      <?php echo $no_leaf = $fetch->no_of_leaf; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Bank A/C Number :</label>
                      <?php echo $fetch->accnum; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>1st Cheque Number : </label>
                      <?php echo $fstchqno = $fetch->fst_chqkno; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Cheque Book Number :</label>
                      <?php echo $fetch->chkbk_no; ?>
                    </div>
                  </div>
                
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Last Cheque Number :</label>
                      <?php echo $lstchqno = $fetch->lst_chkbkno; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Entered By :</label>
                      <?php echo $fetch->fullname; ?>
                    </div>
                  </div>
                </div><!-- input here -->
                
                <div class="col-lg-12">
                  <table class="table table-bordered">
                    <tr>
                    <th>Sl. No</th>
                    <th>Cheque Number</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Party Name</th>
                    <th>Amount</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    </tr>
                    <?php 
                    $i=0;                    
                    //$getchqno = mysqli_query($con,"SELECT * FROM `chq_bkno_list` WHERE `chqbkenty_id`='$id'");
                    //$getchqno = mysqli_query($con,"SELECT x.*, y.* FROM `chq_bkno_list` x, `chqissueentry` y WHERE x.`id` = y.`chqno` AND x.`chqbkenty_id`='$id' ");
                    $getchqno = mysqli_query($con,"SELECT x.*, y.issuedate, y.validupto, y.prps_typ, y.party_other_nm, y.party_rl_nm, y.amount, y.prps_rl_nm , y.approvestatus FROM `chq_bkno_list` x LEFT JOIN `chqissueentry` y ON y.chqno = x.id WHERE x.chqbkenty_id = '$id' ORDER BY x.`no_ofchq` ASC");
                    while ($ftchqno = mysqli_fetch_object($getchqno))
                    {
                      $i++;
                    ?>
                    <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $ftchqno->no_ofchq; ?></td>
                    <td><?php if($ftchqno->status=='2') { echo "<span style='color:red'>Reject</span>";}else{
                      echo $ftchqno->issuedate; }?></td>
                    <td><?php if($ftchqno->status=='2') { echo "<span style='color:red'>Reject</span>";}else{
                      echo $ftchqno->validupto; }?></td>
                    <td>
                      <?php
                      if($ftchqno->status=='2') { echo "<span style='color:red'>Reject</span>";}else{
                        if($ftchqno->prps_typ=='0' ){
                          echo $ftchqno->party_other_nm;
                        }
                        else{
                          $sql = mysqli_query($con, "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$ftchqno->party_rl_nm' ");
                          if(mysqli_num_rows($sql) >0){
                            $fthsplr = mysqli_fetch_object($sql);
                            echo $fthsplr->supplier_name;
                          }
                        }
                      }
                      ?>
                    </td>

                    <td><?php if($ftchqno->status=='2') { echo "<span style='color:red'>Reject</span>";}else{
                      echo $ftchqno->amount; }?></td>
                    <td>
                      <?php 
                      if($ftchqno->status=='2') { echo "<span style='color:red'>Reject</span>";}else{
                        if($ftchqno->prps_rl_nm=='') {
                          echo "";
                        }
                        else
                        {
                        if($ftchqno->prps_rl_nm==0) {
                          echo "OTHERS(SPECIFY DETAILS)";
                        }else if($ftchqno->prps_rl_nm==2){  
                          echo "Insurance";
                        }else if($ftchqno->prps_rl_nm==3){  
                          echo "Finance";                       
                        }else if($ftchqno->prps_rl_nm==4){  
                          echo "New account Opening";                       
                        }else if($ftchqno->prps_rl_nm==5){  
                          echo "For Unsecured Loan";                     
                        }else if($ftchqno->prps_rl_nm==6){  
                          echo "DD";                       
                        }else if($ftchqno->prps_rl_nm==7){  
                          echo "FD";                       
                        }else if($ftchqno->prps_rl_nm==8){  
                          echo "Vendor";                       
                        }else if($ftchqno->prps_rl_nm==9){  
                          echo "Transporter";                       
                        }else if($ftchqno->prps_rl_nm==10){ 
                          echo "Employee";                      
                        }else if($ftchqno->prps_rl_nm==1){
                          echo "SUPPLY";
                        } 
                        }
                      }?>
                    </td>
                    <td>
                      <?php
                      if($ftchqno->status=='2') { echo "<span style='color:red'>Reject</span>";}else{
                        if($ftchqno->approvestatus=='0' ){ echo "<span style='color:red'>Live</span>"; } if($ftchqno->approvestatus=='1'){ echo "Expired"; } if($ftchqno->approvestatus=='2'){ echo "Cancelled"; } if($ftchqno->approvestatus=='3'){ echo "Returned"; } if($ftchqno->approvestatus=='4'){ echo "<span style='color:green'>Completed</span>"; } if($ftchqno->approvestatus=='5'){ echo "<span style='color:blue'>Recheck</span>"; } 
                      } ?>
                    </td>
                    <?php
                    }
                    ?>
                    </tr>
                 
                  </table>
                </div>
                
              </div>
            <!-- /.panel -->
            </div>
            <!--// col-12 -->
          </div>
        <!-- /.row -->
        </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- ############################################### -->
      <script type="text/javascript">
      </script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
    </body>
  </html>
<?php
}
?>