<?php require_once('../config.php'); ?>
<script>
   $(document).ready(function(){
     //Pagination numbers
     $('#dlrtbl').DataTable({
         dom: 'lBfrtip',
          pagingType: "simple_numbers",
          //scrollX: true,
          buttons: [
            {extend: 'copy'},
            {extend: 'csv'},
            {extend: 'excel'},
            {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
            {extend: 'print',
              customize: function(win) {
                $(win.document.body).addClass('white-bg');
                $(win.document.body).css('font-size', '10px');
                $(win.document.body).find('table')
                    .addClass('compact')
                    .css('font-size', 'inherit');
                }
            }
         ]
     });
   });
</script>
<?php
$action=$_REQUEST['action'];
if($action=="showlcdtls"){
  $from_date=$_REQUEST['from_date'];
  $to_date=$_REQUEST['to_date'];
  $orgns=$_REQUEST['orgns'];
  $status=$_REQUEST['status'];
  $fmfd=date("Y-m-d",strtotime($from_date));
  $fmtd=date("Y-m-d",strtotime($to_date));
?>
<table id="dlrtbl" class="table table-hover table-bordered" width="100%">
  <thead>
    <tr class="info">
      <th>Sl. No.</th>
      <th>LC Number</th>
      <th>Issuing Bank</th>
      <th>Acc No.</th>
      <th>Date</th>
      <th>Amount</th>
      <th>Used</th>
      <th>LC Balance</th>
      <th>Paid</th>
      <th>Balance</th>
      <th>Limit Used</th>
      <th>Client</th>
      <th class="noprint">Action</th>
    </tr> 
  </thead>
  <tbody>
    <?php
      $result = mysqli_query($con,"SELECT DISTINCT x.`lcnumid` , x.`orgid`, y.`lcnum`, y.`aprv_status`,x.`lcamnt`, z.`bnkname`, z.`id` AS bankid, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x ,fin_lce y,`fin_bank` z,`prj_supplier` a WHERE x.`bnkid`=z.`id` and x.`splrid`=a.`id` and x.`orgid`='$orgns' and x.`lcnumid`=y.`id` and y.`aprv_status`='$status' and x.`invcdt` >= '$fmfd' AND x.`invcdt` <= '$fmtd' ORDER BY x.`invcdt` DESC");
      $total_results = mysqli_num_rows($result); 
      $st=1;
      $ttllimitused=0;
      while($fetch=mysqli_fetch_object($result))
      {  
    ?>
    <tr>
      <td><?php  echo $st; ?></td>
      <td><?php echo $fetch->lcnum; ?></td>
      <td><?php echo $fetch->bnkname; ?></td>
      <td><?php echo $fetch->accnum; ?></td>
      <td>
        <?php
          $rslt = mysqli_query($con,"SELECT `lcisuedt` FROM `fin_lcasgn`  WHERE lcnumid='$fetch->lcnumid'");
          $fth=mysqli_fetch_object($rslt);
          $lcdte=$fth->lcisuedt;
          echo $lcdte; 
        ?>
      </td>
      <td><?php $amount=$fetch->lcamnt; echo $amount; ?></td>
      <td>
        <?php 
          $usedshow=0;
          $rsltusd = mysqli_query($con,"SELECT sum(invcamnt) as suminvcamnt FROM `fin_lcasgn_stmt` WHERE `orgid`='$fetch->orgid' AND `bnkid`='$fetch->bankid' AND `lcnumid`='$fetch->lcnumid' and typ='invc'");
          $fthusd=mysqli_fetch_object($rsltusd);
          $used=$fthusd->suminvcamnt;
          if($used!=''){
            $usedshow=$used;
          }
          echo $usedshow; 
        ?>
      </td>
      <td>
        <?php 
          $lcbal=$amount-$used;
          echo $lcbal; 
        ?>
      </td>
      <td>
        <?php 
          $paidshow=0;
          $rsltpaid = mysqli_query($con,"SELECT sum(invcamnt) as paidsum FROM `fin_lcasgn_stmt` WHERE `orgid`='$fetch->orgid' AND `bnkid`='$fetch->bankid' AND `lcnumid`='$fetch->lcnumid' and typ<>'invc'");
          $fthpaid=mysqli_fetch_object($rsltpaid);
          $paid=$fthpaid->paidsum;
          if($paid!=''){
            $paidshow=$paid;
          }
          echo $paidshow; 
        ?>
      </td>
      <td><?php $balance=$used-$paidshow; echo $balance; ?></td>
      <td>
        <?php if($usedshow==$paidshow){  
          $limitused=$amount-$paidshow-$lcbal;
          $ttllimitused=$ttllimitused+$limitused;
        }else{  
          $limitused=$amount-$paidshow;
          $ttllimitused=$ttllimitused+$limitused;
        } 
        echo $limitused; ?>
      </td>
      <td><?php echo $fetch->supplier_name; ?></td>
      <td class="noprint">
      <button class="btn btn-primary" data-toggle="modal" onclick="getmodal(<?php echo $fetch->lcnumid; ?>)" data-target="#myModal">View</button>
      </td>
    </tr>
    <?php $st++; } ?>
  </tbody>
</table>
<?php } ?>