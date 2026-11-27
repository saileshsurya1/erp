<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php   
$enteredid=$_SESSION['ERP_SESS_ID'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Expense Head Ledger : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">
    
    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!-- Data tables-->
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href=
    "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
        <script>
        $(document).ready(function() { 
          startclock();
        })
        </script>
        <script>
          $(document).ready(function () {
          //Pagination numbers
            $('#dlrtbl').DataTable({
            "pagingType": "simple_numbers"
            });
          });
        </script>
        <!--///// Date picker JS-->
        <script>
          $(function(){
            $('#datepicker1, #datepicker2').datetimepicker({
              format:'YYYY-MM-DD',
            });
          });
        </script>
    </head>

    <body>
      <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
        <div id="page-wrapper">
            <div class="row">
              <div class="col-lg-12">
                  <h4 class="page-header"> Dollar Head Statement </h4>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
           <div class="col-lg-12">
          <div class="panel panel-default">
          <div class="panel-heading">
            <div class="row">
              <div class="col-lg-2">
              </div>
              <div class="col-lg-2">&nbsp;</div>
              <div class="col-lg-8">
                <table>
                  <tr>
                    <form name='search' method='get'>
                  <td style="text-align:left;" width="10%">
                    <h5>From Date</h5>
                  </td>

                  <td style="text-align:center;" width="25%">
                      <?php // $org=$_GET['org']; ?>
                      
                      <div class="input-group"  id='datepicker1'>
                          <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $fdt = $_GET['fdt'];  echo $fdt; }?>" placeholder="From Date" autocomplete="off" required>
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                  </td>                
                  <td style="text-align:center;" width="7%">
                      <h5>To Date</h5>
                  </td>
                  <td style="text-align:center;" width="25%">
                      <?php  ?>
                      <div class="input-group"  id='datepicker2'>
                          <input type="text" name="tdt" id="tdt" class="form-control" placeholder="To Date" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt; }?>" autocomplete="off" required>
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                  </td>
                  <td style="text-align:center;" width="1%"></td>
                  <td style="text-align:left;" width="5%">
                    <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success">
                  </td>
                </form>
                <?php 
                  if(isset($_GET['fdt']) || isset($_GET['tdt'])){ ?>
                    <td style="text-align:center;" width="1%"></td>
                    <td align="center">
                      <form name='refresh' method='get' action="dolrhdstmt.php">
                      <input type="submit" name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                      </form>
                    </td>
                  <?php 
                  } ?>
                  </tr>
              </table>
              </div>
            </div>
          </div>


          <!-- SIMPLE SEARCH -->
          <div class="panel-body">
            <!-- sELECT ORGANISATION NAME -->
            <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th class="text-center">Sl.No.</th>
                          <th class="text-center">Head (SecName)</th>
                          <th class="text-center">Opening</th>
                          <th class="text-center">Debit</th>
                          <th class="text-center">Credit</th>
                          <th class="text-center">Balance</th>
                          <th class="text-center">Details</th>
                      </tr>
                  </thead>
                  <tbody>
<?php 
$whr = "";
// DATE Search ######    
if (isset($_GET['fdt']) && $_GET['fdt'] !== "" && isset($_GET['tdt']) && $_GET['fdt'] !== "")
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  $whr .= "AND `entrydate` >= '" . $fdt . "' AND `entrydate` <= '" . $tdt . "'";
}
  $result = mysqli_query($con,"SELECT name,secname,id FROM `dolr_head` WHERE status='1' ");
  $total_results = mysqli_num_rows($result); 
  $st=1;
  while($fetch=mysqli_fetch_object($result))  
  {  ?>
    <tr>
      <td align="center">
        <?php  echo $st; ?>                
      </td>
      <td align="center">
        <?php  echo $fetch->name." ".$fetch->secname; ?>                    
      </td>
      <td align="center"><!-- opening  -->
          <?php 
          if (isset($_GET['fdt']) && $_GET['fdt'] !== "" && isset($_GET['tdt']) && $_GET['fdt'] !== "")
          {
                    $fdt=$_GET['fdt'];
                    $tdt=$_GET['tdt'];
                    $res = mysqli_query($con,"SELECT * FROM `dolr_head_opening` WHERE dolrhd='$fetch->id' ");
                    $cnt = mysqli_num_rows($res);
                    if($cnt>0){
                      $data=mysqli_fetch_object($res);
                      $amnttype=$data->amnttyp;
                      $initialopeng=$data->amount;
                    }else{
                      $initialopeng=0;
                    }
                    //total debit
                    $sqlqry = mysqli_query($con,"SELECT * FROM `dolr_head_statement` WHERE dollar_head='$fetch->id' AND amnttype='debit' AND aprov_status='5' AND `entrydate` < '" . $fdt . "' ");
                    $sqlcnt = mysqli_num_rows($sqlqry);
                    if($sqlcnt>0){
                        $res = mysqli_query($con,"SELECT sum(amount) as debitamnt FROM `dolr_head_statement` WHERE dollar_head='$fetch->id' AND amnttype='debit'  AND aprov_status='5'  AND `entrydate` < '" . $fdt . "' ");
                        $data=mysqli_fetch_object($res);
                        $debitamnt=$data->debitamnt;
                    }else{
                        $debitamnt=0;
                    }
                    /// total credit
                    $sqlqry = mysqli_query($con,"SELECT * FROM `dolr_head_statement` WHERE dollar_head='$fetch->id' AND amnttype='credit'  AND aprov_status='3' AND `entrydate` < '" . $fdt . "' ");
                    $sqlcnt = mysqli_num_rows($sqlqry);
                    if($sqlcnt>0){
                      $res = mysqli_query($con,"SELECT sum(amount) as creditamnt FROM `dolr_head_statement` WHERE dollar_head='$fetch->id' AND amnttype='credit'  AND aprov_status='3' AND `entrydate` < '" . $fdt . "' ");
                      $data=mysqli_fetch_object($res);
                      $creditamnt=$data->creditamnt;
                    }else{
                      $creditamnt=0;
                    }
                    ///final opening
                    if($amnttype=='credit'){
                      $openg=$initialopeng+$creditamnt-$debitamnt;
                      echo "<a href='#' style='color:green'>$openg</a>";
                    }else{
                      $openg=$creditamnt-$debitamnt-$initialopeng;
                      echo "<a href='#' style='color:brown'>$openg</a>";
                    }
          }else
          {
                  $res = mysqli_query($con,"SELECT * FROM `dolr_head_opening` WHERE dolrhd='$fetch->id' ");
                  $cnt = mysqli_num_rows($res);
                  if($cnt>0){
                    $data=mysqli_fetch_object($res);
                    $amnttype=$data->amnttyp;
                    $openg=$data->amount;
                    if($amnttype=='credit'){
                      echo "<a href='#' style='color:green'>$openg</a>";
                    }else{
                      echo "<a href='#' style='color:brown'>$openg</a>";
                    }
                  }else{
                   $openg=0; 
                   echo "<a href='#' style='color:blue'> $openg</a>";
                  }
          } ?> 
      </td>
      <td align="center">&#8377;

          <?php 
          $sqlqry = mysqli_query($con,"SELECT * FROM `dolr_head_statement` WHERE dollar_head='$fetch->id' AND amnttype='debit' AND aprov_status='5' ".$whr);
          $sqlcnt = mysqli_num_rows($sqlqry);
          if($sqlcnt>0){
          $res = mysqli_query($con,"SELECT sum(amount) as debitamnt FROM `dolr_head_statement` WHERE dollar_head='$fetch->id' AND amnttype='debit'  AND aprov_status='5' ".$whr);
          $data=mysqli_fetch_object($res);
          $debitamnt=$data->debitamnt;
          echo "<a href='#' style='color:brown'> $debitamnt</a>";
          }else{
          $debitamnt=0;
          echo "<a href='#' style='color:blue'> $debitamnt</a>";
          } ?>
      </td>
      <td align="center"> &#8377;
          <?php 
           $sqlqry = mysqli_query($con,"SELECT * FROM `dolr_head_statement` WHERE dollar_head='$fetch->id' AND amnttype='credit'  AND aprov_status='3' ".$whr);
          $sqlcnt = mysqli_num_rows($sqlqry);
          if($sqlcnt>0){
            $res = mysqli_query($con,"SELECT sum(amount) as creditamnt FROM `dolr_head_statement` WHERE dollar_head='$fetch->id' AND amnttype='credit'  AND aprov_status='3' ".$whr);
            $data=mysqli_fetch_object($res);
            $creditamnt=$data->creditamnt;
            echo "<a href='#' style='color:green'>$creditamnt</a>";
          }else{
            $creditamnt=0;
           // echo $creditamnt;
            echo "<a href='#' style='color:blue'>$creditamnt</a>";
          } ?>
      </td>
      <td align="center">&#8377;
          <?php
          $balnc=0; 
          if (isset($_GET['fdt']) && $_GET['fdt'] !== "" && isset($_GET['tdt']) && $_GET['fdt'] !== "")
          {   
            $balnc=$openg+$creditamnt-$debitamnt;
          }else{
            if($amnttype=='credit'){
              $balnc=$openg+$creditamnt-$debitamnt;
            }else{
              $balnc=$creditamnt-$debitamnt-$openg;
            }
          }
          if($balnc>0){
            echo "<a href='#' style='color:green'>$balnc</a>";
          }else if($balnc<0){
            echo "<a href='#' style='color:brown'>$balnc</a>";
          }else{
            echo "<a href='#' style='color:blue'>$balnc</a>";    
          } ?>
      </td>
      <td align="center">
          <a href="viewdlrhdstmtdtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
      </td>
    </tr> 
    <?php $st++; 
        }  ?>
    </tbody>
  </table>
            <!-- LOAD TABLE FROM OTHER PAGE -->
          </div>
             <!-- /.panel-body -->
          </div>
          <!-- /.panel -->
        </div>
            </div>
<!-- /row ends here -->
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
      </div>
<!-- /#wrapper -->
 <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
</body>
</html>