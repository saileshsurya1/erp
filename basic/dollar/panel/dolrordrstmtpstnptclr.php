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
    <title>Particular Position Details  : Suryam Group</title>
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
                  <h4 class="page-header"> Particular Position Details </h4>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <div>
            <span style="float:right;">
              <a href="dolrordrstmtpstn.php?id=<?php $id=$_GET['id']; echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;"> Back </a>
            </span> 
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
                <form name='search' method='get'>
                <table>
                  <tr>
                    <?php $amnttype='';
                    $id=$_GET['id']; $pstn=$_GET['pstn']; ?>                                     
                    <input type="hidden" name="id" id="id"  value="<?php echo $id; ?>" class="form-control">
                    <input type="hidden" name="pstn" id="pstn"  value="<?php echo $pstn; ?>" class="form-control">
                  <td style="text-align:left;" width="15%">
                    <h5>From Date</h5>
                  </td>
                  <td style="text-align:center;" width="35%">                
                      <div class="input-group"  id='datepicker1'>
                          <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if (isset($_GET['fdt'])){ $fdt = $_GET['fdt']; echo $fdt;  } ?>" placeholder="From Date" autocomplete="off" required>
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                  </td>
                  <td style="text-align:center;" width="15%">
                      <h5>To Date</h5>
                  </td>
                  <td style="text-align:center;" width="35%">
                      <?php  ?>
                      <div class="input-group"  id='datepicker2'>
                          <input type="text" name="tdt" id="tdt" class="form-control" value="<?php if (isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt;  }?>" placeholder="To Date" autocomplete="off" required>
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                  </td>
                  <td style="text-align:center;" width="5%"></td>
                  <td style="text-align:left;" width="5%">
                    <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" >
                  </td>              
            </form>
                <?php 
                  if(isset($_GET['fdt']) || isset($_GET['tdt']))
                  { ?>
                      <td width="95%"></td>
                      <td>
                        <form name='refresh' method='get'>
                          <?php $id=$_GET['id'];  $pstn=$_GET['pstn']; ?>                                     
                        <input type="hidden" name="id" id="id"  value="<?php echo $id; ?>" class="form-control">
                        <input type="hidden" name="pstn" id="pstn"  value="<?php echo $pstn; ?>" class="form-control">
                        <input type="submit" name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                        </form>
                    </td>
                  <?php } ?>
                  </tr>
              </table>
              </div>
            </div>
          </div>
<div>
<label>For Order Number : </label>
<?php 
  if(isset($_GET['id']))
  {
      $id=$_GET['id'];
      $ecsql=mysqli_query($con,"SELECT y.`ordr_no` FROM `dolr_orderno_statement` x,`dolr_pymnt_entry` y WHERE x.`status`='1' AND y.`id` ='$id' AND x.`orderno_id`=y.`id`");
      $cnt=mysqli_num_rows($ecsql);
      if($cnt>0)
      {
        $sbtpnmdta=mysqli_fetch_object($ecsql);
        $dolrorderno=$sbtpnmdta->ordr_no;
        echo $dolrorderno;
      }else{
        $dolrorderno="NA";
        echo $dolrorderno;
      }
  }
?>
</div><!-- $pstn=$_GET['pstn']; -->
<div>
<label>For Position: </label>
<?php 
  if(isset($_GET['pstn']))
  {
      $pstn=$_GET['pstn'];
      $sqlqwerty=mysqli_query($con,"SELECT `id`,`postn` FROM `dolr_postn` WHERE `id`='$pstn'  ");
       $fetchpostn=mysqli_fetch_object($sqlqwerty);
       echo $fetchpostn->postn;
  }
?>
</div>
          <!-- SIMPLE SEARCH -->
          <div class="panel-body">
            <!-- sELECT ORGANISATION NAME -->
            <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th class="text-center">Sl.No.</th>
                          <th class="text-center">Date</th>
                          <th class="text-center">Name</th>
                          <th class="text-center">Amount</th>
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
  $whr .= "AND `entry_dt` >= '" . $fdt . "' AND `entry_dt` <= '" . $tdt . "'";
}
$id=$_GET['id'];
$pstn=$_GET['pstn'];
  $result = mysqli_query($con,"SELECT * FROM `dolr_ordr_stmt_postn_dtls` WHERE status='1' and orderno = '$id'  and postn='$pstn' and `aprv_status`='3' ".$whr." order by entry_dt asc");
  $total_results = mysqli_num_rows($result);
  $st=1;
  $amntrcd=0;
  $ttlpd=0;
  $ttlblnc=0;
  while($fetch=mysqli_fetch_object($result))
  {  ?>
    <tr>
      <td align="center">
        <?php  echo $st; ?>                
      </td>
      <td align="center">
        <?php  $date=$fetch->entry_dt;
               echo $date;
         ?>             
      </td>
      <td align="center"><!-- opening  -->
        <?php  $prsnnm=$fetch->prsnnm;
        echo $prsnnm;
         ?> 
      </td>
      <td align="center">&#8377; <?php  
        $amount=$fetch->amount;
        echo $amount;
        $amntrcddata=$fetch->amount;
        $amntrcd=$amntrcd+$amntrcddata;
        ?>
      </td>
      <td align="center">
        <a href="viewdolrexp.php?id=<?php echo $fetch->enterid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs">View</a>         
      </td>
    </tr>
    <?php $st++; 
        }  ?>
    </tbody>
    <tfoot> 
      <th></th>
      <th></th>
      <th class="text-center">Total</th>
      <th class="text-center">&#8377; <?php  echo $amntrcd; ?></th>
      <th></th>
    </tfoot>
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