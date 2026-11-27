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
    <title>Dollar Order Statement : Suryam Group</title>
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
              <div>
                  <h4 class="page-header"> Dollar Order Statement </h4>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
              <div class="col-lg-12">
                <div class="panel panel-default">
          <!-- SIMPLE SEARCH -->
          <div class="panel-body">
            <!-- sELECT ORGANISATION NAME -->
            <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th class="text-center">Sl.No.</th>
                          <th class="text-center">Order No.</th>
                          <th class="text-center">Order Date</th>
                          <th class="text-center">Order Value</th>
                          <th class="text-center">Dollar Value</th>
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
  $result = mysqli_query($con,"SELECT id,ordr_no,ordr_dt,ordr_val,col_agr_amnt FROM `dolr_pymnt_entry` WHERE status='1' ");
  $total_results = mysqli_num_rows($result); 
  $st=1;
  while($fetch=mysqli_fetch_object($result))
  {  ?>
    <tr>
      <td align="center">
        <?php  echo $st; ?>                
      </td>
      <td align="center">
        <?php  //echo $fetch->ordr_no;
                $sqlcmd=mysqli_query($con,"SELECT ordr_no FROM `dolr_ordr_gnrt` WHERE id='$fetch->ordr_no'" );
                $data=mysqli_fetch_object($sqlcmd); 
                echo $data->ordr_no; ?>                    
      </td>
      <td align="center"><!-- opening  -->
        <?php  echo $fetch->ordr_dt;
                         ?>
      </td>
      <td align="center">&#8377;
        <?php  echo $fetch->ordr_val; ?>
      </td>
      <td align="center">&#8377;
        <?php  echo $fetch->col_agr_amnt; ?></td>
      <td align="center"> &#8377;
          <?php 

              $sqlqry = mysqli_query($con,"SELECT * FROM `dolr_orderno_statement` WHERE orderno_id='$fetch->id' AND typ='debit' AND aprv_status='5' ");
              $sqlcnt = mysqli_num_rows($sqlqry);
              if($sqlcnt>0){
                  $res = mysqli_query($con,"SELECT sum(amnt) as debitamnt FROM `dolr_orderno_statement` WHERE orderno_id='$fetch->id' AND typ='debit'  AND aprv_status='5' ");
                  $data=mysqli_fetch_object($res);
                  $debitamnt=$data->debitamnt;
                  echo "<a href='#' style='color:brown'> $debitamnt</a>";
                }else{
                  $debitamnt=0;
                  echo "<a href='#' style='color:brown'> $debitamnt</a>";
                } ?>
      </td>
      <td align="center">&#8377;
          <?php 
          $sqlqry = mysqli_query($con,"SELECT * FROM `dolr_orderno_statement` WHERE orderno_id='$fetch->id' AND typ='credit' AND aprv_status='3' ");
              $sqlcnt = mysqli_num_rows($sqlqry);
              if($sqlcnt>0){
                  $res = mysqli_query($con,"SELECT sum(amnt) as creditamnt FROM `dolr_orderno_statement` WHERE orderno_id='$fetch->id' AND typ='credit'  AND aprv_status='3' ");
                  $data=mysqli_fetch_object($res);
                  $creditamnt=$data->creditamnt;
                  echo "<a href='#' style='color:green'> $creditamnt</a>";
                }else{
                  $creditamnt=0;
                  echo "<a href='#' style='color:green'> $creditamnt</a>";
                }  ?>
      </td>
      <td align="center">&#8377; 
        <?php $balnc=$creditamnt-$debitamnt;
            if($balnc>0)
            {
              echo "<a href='#' style='color:green'> $balnc</a>";
            }else if($balnc<0){
              echo "<a href='#' style='color:brown'> $balnc</a>";
            }else{
              echo "<a href='#' style='color:blue'> $balnc</a>";
            } 

           ?>
      </td>
      <td align="center">
          <a href="viewdlrorderstmtdtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs">
            <b>View</b>
          </a>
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