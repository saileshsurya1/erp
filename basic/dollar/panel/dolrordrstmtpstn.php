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
    <title>Dollar Single Order Position Statement : Suryam Group</title>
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
          //   $('#dlrtbl').DataTable({
          //   "pagingType": "simple_numbers"
          //   });
          // });
        
//         $(document).ready(function() {
//     $('#dlrtbl').DataTable();
// } );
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
                  <h4 class="page-header"> Dollar Single Order Position Statement </h4>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <div>
              <span style="float:right;">
                <a href="viewdlrorderstmtdtls.php?id=<?php $id=$_GET['id']; echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;"> Back </a>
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
        $sqlcmd=mysqli_query($con,"SELECT ordr_no FROM `dolr_ordr_gnrt` WHERE id='$dolrorderno'" );
        $data=mysqli_fetch_object($sqlcmd); 
        echo $data->ordr_no;
      }else{
        $dolrorderno="NA";
        echo $dolrorderno;
      }
  }
?>
</div>
          <!-- SIMPLE SEARCH -->
          <div class="panel-body">
            <!-- sELECT ORGANISATION NAME -->
            <table id="dlrtbl" class="table table-striped table-hover table-bordered" style="width:100%">
            <!-- <table id="dlrtbl"   class="display table table-striped table-hover table-bordered" width="100%"> -->
                  <thead>
                      <tr>
                          <th class="text-center">Sl.No.</th>
                          <th class="text-center">Date</th>
                          <th class="text-center"><a href="dolrordrstmtorderptclr.php?id=<?php $id=$_GET['id']; echo $id; ?>">ORDER</a></th>
<?php  
$id=$_GET['id'];
$result = mysqli_query($con,"SELECT distinct x.`postn`,y.`id` as posid,y.`postn` as posnm FROM `dolr_ordr_stmt_postn_dtls` x,`dolr_postn` y WHERE x.`postn`=y.`id` AND x.`status`='1' and x.`orderno`='$id' AND x.`aprv_status`='3' order by x.`entry_dt` desc");
$total_results = mysqli_num_rows($result);
while($fetch=mysqli_fetch_object($result))
{ ?>
                          <th class="text-center"><a href="dolrordrstmtpstnptclr.php?pstn=<?php echo $fetch->postn; ?>&id=<?php $id=$_GET['id']; echo $id; ?>"><?php echo $fetch->posnm; ?></a></th>
<?php }  ?>
                          <th class="text-center">Total</th>
                      </tr>
                  </thead>
                  <tbody>





                    <tr>
                      <td colspan="2"><b>Eligible</b></td>
                     <?php 
                     $ttlelgbl=0;
                     $result = mysqli_query($con,"SELECT agr_amnt FROM `dolr_pymnt_entry` WHERE id='$id' AND `status`='1'  ");
                     $fetch=mysqli_fetch_object($result);
                     $agr_amnt=$fetch->agr_amnt;
                     $ttlposamntelgbl=0;
                     ?>
                      <td align="center">&#x20B9;  <?php  $elgblordrblnc=$agr_amnt; $ttlposamntelgbl=$agr_amnt; echo  $agr_amnt; $ttlelgbl=$ttlelgbl+$agr_amnt;  ?></td>
<?php 
$result = mysqli_query($con,"SELECT distinct x.`postn`,y.`id` as posid,y.`postn` as posnm FROM `dolr_ordr_stmt_postn_dtls` x,`dolr_postn` y WHERE x.`postn`=y.`id` AND x.`status`='1' and x.`orderno`='$id' AND x.`aprv_status`='3' order by x.`entry_dt` desc");
$total_results = mysqli_num_rows($result); 
while($fetch=mysqli_fetch_object($result))
{ 
$posid=$fetch->posid;
$sqlqwerty=mysqli_query($con,"SELECT x.`calcamnt` as elgbl FROM `dolr_pymnt_entry_detls` x,`dolr_pymnt_entry` y WHERE x.`postn`='$posid' and y.`id`='$id' and x.`dlr_pymnt_entry_id`=y.`id` and y.`status`='1' ");
$total_posidrslts = mysqli_num_rows($sqlqwerty);
$posfetch=mysqli_fetch_object($sqlqwerty);
$newposamnt=$posfetch->elgbl;
?> 
                      <td align="center">&#x20B9; <?php echo $newposamnt;
                      $ttlelgbl=$ttlelgbl+$newposamnt; ?></td>
  <?php }  ?>
                      <td align="center">&#x20B9; <?php echo $ttlelgbl; ?></td>
                    </tr>









                    <tr>
                      <td colspan="2" ><b>Total Paid</b></td>

<?php 
$ttlpaid=0;
$result = mysqli_query($con,"SELECT * FROM `dolr_ordr_stmt_postn_dtls`  WHERE `agnst_typ`='order' AND `status`='1' and `orderno`='$id' AND `aprv_status`='3' order by `entry_dt` desc ");
$total_results = mysqli_num_rows($result); 
if($total_results>0){
$result = mysqli_query($con,"SELECT   sum(`amount`) as ordrsum FROM `dolr_ordr_stmt_postn_dtls`  WHERE `agnst_typ`='order' AND `status`='1' and `orderno`='$id' AND `aprv_status`='3' order by `entry_dt` desc");
$fetch=mysqli_fetch_object($result);
$ordersum=$fetch->ordrsum;  ?>
                      <td align="center">&#x20B9; <?php $ttlpaid=$ttlpaid+$ordersum; echo $ordersum; ?></td>
<?php 
}
else{
$ordersum=0; ?>
                      <td align="center">&#x20B9; <?php $ttlpaid=$ttlpaid+$ordersum; echo $ordersum; ?></td>
                      <?php
}   
$ttlposamnt=0;
$result = mysqli_query($con,"SELECT distinct x.`postn`,y.`id` as posid,y.`postn` as posnm FROM `dolr_ordr_stmt_postn_dtls` x,`dolr_postn` y WHERE x.`postn`=y.`id` AND x.`status`='1' and x.`orderno`='$id' AND x.`aprv_status`='3' order by x.`entry_dt` desc");
$total_results = mysqli_num_rows($result); 
while($fetch=mysqli_fetch_object($result))
{ 
$posid=$fetch->posid;
$posidrslt = mysqli_query($con,"SELECT sum(`amount`) as posamnt FROM `dolr_ordr_stmt_postn_dtls` WHERE `postn`='$posid' AND `status`='1' and `orderno`='$id' AND aprv_status='3'");
$total_posidrslts = mysqli_num_rows($posidrslt);
if($total_posidrslts>0){
$posfetch=mysqli_fetch_object($posidrslt);
$paidposamnt=$posfetch->posamnt;

?>
                      <td align="center">&#x20B9; <?php //$ttlposamnt=$ttlposamnt+$paidposamnt;
                         $ttlpaid=$ttlpaid+$paidposamnt;   echo $paidposamnt; ?></td>
<?php
}else{
?>
                      <td align="center">&#x20B9; <?php $paidposamnt=0; $ttlpaid=$ttlpaid+$paidposamnt; echo $paidposamnt; ?></td>
<?php  
}
}  ?>

                      <td align="center">&#x20B9; <?php echo $ttlpaid; ?></th>
</tr>








<tr>
                      <td colspan="2" ><b>Balance</b></td>
                      <td align="center">&#x20B9;   <?php $blncordr=$agr_amnt-$ordersum; $baltt=0;  $baltt=$blncordr;   echo $blncordr ; ?></td>
<?php 
$result = mysqli_query($con," SELECT distinct x.`postn`,y.`id` as posid,y.`postn` as posnm FROM `dolr_ordr_stmt_postn_dtls` x,`dolr_postn` y WHERE x.`postn`=y.`id` AND x.`status`='1' and x.`orderno`='$id' AND x.`aprv_status`='3' order by x.`entry_dt` desc ");
$total_results = mysqli_num_rows($result); 
while($fetch=mysqli_fetch_object($result))
{ 
$posid=$fetch->posid;
$sqlqwerty=mysqli_query($con," SELECT x.`calcamnt` as elgbl FROM `dolr_pymnt_entry_detls` x,`dolr_pymnt_entry` y WHERE x.`postn`='$posid' and y.`id`='$id' and x.`dlr_pymnt_entry_id`=y.`id` and y.`status`='1' ");
$total_posidrslts = mysqli_num_rows($sqlqwerty);
$posfetch=mysqli_fetch_object($sqlqwerty);
$newposamnt=$posfetch->elgbl;
//ttlpaid
$posidrslt = mysqli_query($con,"SELECT sum(`amount`) as posamnt FROM `dolr_ordr_stmt_postn_dtls` x WHERE `postn`='$posid' AND `status`='1' and `orderno`='$id'AND x.`aprv_status`='3'");
$total_posidrslts = mysqli_num_rows($posidrslt);
if($total_posidrslts>0){
$posfetch=mysqli_fetch_object($posidrslt);
$paidposamnt=$posfetch->posamnt; 
}else{
$paidposamnt=0;
}
$blnc=$newposamnt-$paidposamnt; $baltt=$baltt+$blnc;  ?>
                      <td align="center">&#x20B9; <?php echo  $blnc; ?></td>

<?php } 

// $baltt=$ttlposamntelgbl-$ttlposamnt;
 ?>
                      <td align="center">&#x20B9; <?php echo $baltt; ?></td>
</tr>
</tbody>












<tfoot>
<?php 
    // pagination    
        $query = mysqli_query($con,"SELECT COUNT(*) as num FROM `dolr_ordr_stmt_postn_dtls` WHERE orderno='$id' and aprv_status='3' AND status='1' ");
        $total_pages = mysqli_fetch_array($query);
        $total_pages = $total_pages['num'];
        $limit = 10;                                // How many items to show per page        
        if(isset($_GET['page'])) { 
            $page = $_GET['page'];
        } else {
            $page = 0;
        }        
        if($page) 
            $start = ($page - 1) * $limit;          // First item to display on this page
        else
            $start = 0;                             // If no page var is given, set start to 

        /* Setup page vars for display. */
        if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
        $prev = $page - 1;                         // Previous page is page - 1        
        $first_number = $prev+1;                    // Mid Portion 
        $showing_limit = $first_number+2;           // Pagination        
        $next = $showing_limit + 1;                 // Next page is page + 1        
        $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
        $last_number = $lastpage-2;
        $pagination = "";
        if($lastpage > 1)
        {   
            $pagination .= "<div class=\"pagination\">";           
            // Previous button
            if ($page > 1) 
             {
                $pagination.= "<a href=\"?page=1&id=$id\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                $pagination.= "<a href=\"?page=$prev&id=$id\">« Previous</a> &nbsp;&nbsp;&nbsp;";
             }
            else
             {
                $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
             }           
            
            if ($page > $last_number)
             {
                for($i = $last_number; $i <= $last_number+2; $i++)         
                {
                  $pagination .= '<a href="?page='.$i.'&id='.$id.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }        
            else
              {
                for($i = $first_number; $i <= $showing_limit; $i++)
                {
                 $pagination .= '<a href="?page='.$i.'&id='.$id.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
              }        
            // Next button
            if ($page < $last_number)
                {  
                    $pagination.= "<a href=\"?page=$next&id=$id\">Next »</a> &nbsp;&nbsp;&nbsp;";
                    $pagination.= "<a href=\"?page=$lastpage&id=$id\">Last »|</a>";
                }
            else
                {
                    $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                    $pagination.= "<span class=\"disabled\">Last »|</span>";
                } 
           $pagination.= "</div>\n";       
        }

$slno=1;
$ttlcalcu=0;
$sqlqwerty=mysqli_query($con,"SELECT * FROM `dolr_ordr_stmt_postn_dtls` WHERE orderno='$id' and aprv_status='3' AND status='1' ORDER BY entry_dt DESC LIMIT $start,$limit  ");
$ttl_dt_rslt = mysqli_num_rows($sqlqwerty);
while($fetchpostn=mysqli_fetch_object($sqlqwerty)){
  $recrdid=$fetchpostn->id;
  
?>
<tr>
                      <td align="center"><?php echo $slno; $slno++; ?></td>
                      <td align="center"><?php echo $fetchpostn->entry_dt;   $entdt=$fetchpostn->entry_dt; ?></td>
<?php if($fetchpostn->agnst_typ=='order'){ ?>
                      <td align="center">&#x20B9;  
                        <?php $orderamnt=$fetchpostn->amount;  echo $orderamnt;  $ttlcalcu=$ttlcalcu+$orderamnt; ?>
                      </td>
<?php
}else{ ?>
                      <td align="center">&#x20B9;  <?php $orderamnt=0; echo $orderamnt; $ttlcalcu=$ttlcalcu+$orderamnt;  ?></td>
<?php }  ?>






<?php 
$resultspos = mysqli_query($con,"   SELECT DISTINCT postn  FROM `dolr_ordr_stmt_postn_dtls` WHERE orderno='$id' and  status='1' AND agnst_typ='collection' AND aprv_status='3'  order by `entry_dt` desc  ");
$total_results = mysqli_num_rows($resultspos);
while($fetch=mysqli_fetch_object($resultspos))
{
          $postn=$fetch->postn;
          $result = mysqli_query($con,"  SELECT amount FROM `dolr_ordr_stmt_postn_dtls` WHERE orderno='$id' AND postn='$postn' AND entry_dt='$entdt' AND aprv_status='3' AND agnst_typ='collection' AND id='$recrdid' ");
          $total_results = mysqli_num_rows($result);
          if($total_results>0){?>
              <td align="center">&#x20B9;  <?php $postnamnt=$fetchpostn->amount; echo $postnamnt; $ttlcalcu=$ttlcalcu+$postnamnt; ?></td>
          <?php
          }else{ ?>
              <td align="center">&#x20B9;  <?php $postnamnt=0; echo $postnamnt; $ttlcalcu=$ttlcalcu+$postnamnt; ?></td>
          <?php
          }
} ?>
               <td align="center">&#x20B9; <?php echo $ttlcalcu;  //$orderamnt=0; echo $ttlcalcu." here";  ?></td>

          </tr> 
          <?php } ?>         
  </tfoot>

</table>


<?php
//Displaying Pagination.
if(!isset($_GET['colname']) || isset($_GET['fname']))
{
echo $pagination;
}
?>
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