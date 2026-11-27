<?php
require_once('../../auth.php');
require_once('../../config.php');
?>
<?php
  $todaydate = date("Y-m-d");
  $prsntdate=$todaydate;
  $whr = "";
  $xwhr = "";
  if( isset($_GET['prid'])){
    $prid = $_GET['prid'];
  }
if( isset($_GET['org'])){
  $org = $_GET['org'];
  $whr.=  " AND organisation = '$org'";
  $xwhr.=" AND x.organisation = '$org'";
}

//input search box
if( isset($_GET['srchbox'])){
  $srchbox = $_GET['srchbox'];
  $xwhr.=" AND (y.`fullname` like '%$srchbox%' or b.`pname`  like '%$srchbox%' or c.`spname`  like '%$srchbox%') ";
}

// DATE Search ######
if(isset($_GET['fdt']) && isset($_GET['tdt']))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= " AND `dt` >= '" . $fdt . "' AND `dt` <= '" . $tdt . "'";
    $xwhr .= " AND x.`dt` >= '" . $fdt . "' AND x.`dt` <= '" . $tdt . "'";
    $prsntdate=$fdt; 
  }
}else{
  $todaydate = date("Y-m-d");
  $firstdate = date('Y-m-01');
  $whr .= " AND `dt` >= '".$firstdate."' AND `dt` <= '" .$todaydate."'";
  $xwhr .= " AND x.`dt` >= '".$firstdate . "' AND x.`dt` <= '".$todaydate."'"; ?>
<?php 
}

//closing start
$clsg=0;
$clsgfltr="";
if(isset($_GET['fdt']) && isset($_GET['tdt']))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  $clsgfltr.=" AND `dt`< '$fdt'";
 }
 if( isset($_GET['org'])){
  $org = $_GET['org'];
  $clsgfltr.=" AND `organisation`='$org'";
} 
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_head_stmt` where expense_reasons='$prid' and amnttyp='credit' ".$clsgfltr." ");
$rows=mysqli_num_rows($sqlamount);
$credit=0;
if($rows>0)
{
  $dataamount=mysqli_fetch_object($sqlamount);
  $credit=$dataamount->sumamount;
}
$debit=0;
$clsg=$clsg+$credit-$debit;

//closing end initial
$clsgend=0;

//totalcredit
$sqlamount=mysqli_query($con,"SELECT sum(x.`amount`) as sumamount FROM `exp_head_stmt` x, `prj_project` b,`prj_subproject` c, mstr_emp y WHERE x.`project`=b.`id` AND x.`expense_reasons`='$prid' AND c.`id`=x.`subproject` AND y.`id`=x.`enteredfor` and x.`amnttyp`='credit' ".$xwhr." ");
$rows=mysqli_num_rows($sqlamount);
$totalcreditamount=0;
if($rows>0)
{
  $dataamount=mysqli_fetch_object($sqlamount);
  if($dataamount->sumamount!=''){    
    $totalcreditamount=$dataamount->sumamount;
  }else{
    $totalcreditamount=0;
  }
}else{
  $totalcreditamount=0;
}

//totaldebit
$sqldebitamount=mysqli_query($con,"SELECT sum(x.`amount`) as sumamount FROM `exp_head_stmt` x, `prj_project` b,`prj_subproject` c, mstr_emp y WHERE x.`project`=b.`id` AND x.`expense_reasons`='$prid' AND c.`id`=x.`subproject` AND y.`id`=x.`enteredfor` and x.`amnttyp`='debit' ".$xwhr." ");
$rows=mysqli_num_rows($sqldebitamount);
$totaldebitamount=0;
if($rows>0)
{
  $dataamount=mysqli_fetch_object($sqldebitamount);
  if($dataamount->sumamount!=''){    
    $totaldebitamount=$dataamount->sumamount;
  }else{
    $totaldebitamount=0;
  }
}

// head name
$rslt = mysqli_query($con,"SELECT `subtypenm` FROM fin_grouping_subtype  WHERE `id`='$prid' ");
$ftch=mysqli_fetch_object($rslt);
$headname=$ftch->subtypenm;
$clsgend=$clsg+$totalcreditamount-$totaldebitamount; ?>

<div class="row">
  <div class="col-lg-12" style="padding-left:18px;padding-right:18px;padding-top:5px;">
    <table class="table table-bordered" style="border-color: BlanchedAlmond;border-width: thick;">
      <thead>
          <tr style="color:brown">
            <th style="text-align:center">Head Name</th>
            <th style="text-align:center">Opening</th>
            <th style="text-align:center">Total Debit</th>
            <th style="text-align:center">Total Credit</th>
            <th style="text-align:center">Closing</th>
          </tr> 
      </thead>
      <tbody>
        <tr>
          <td align="center">
              <?php echo $headname; ?>
          </td>
          <td align="center">&#x20B9; 
              <?php echo $clsg; ?>
          </td>
          <td  align="center">&#x20B9; 
            <?php echo $totaldebitamount; ?>
          </td>
          <td  align="center">&#x20B9; 
            <?php echo $totalcreditamount; ?>
          </td>
          <td  align="center">&#x20B9; 
            <?php echo $clsgend; ?>
          </td>
        </tr>
      </tbody>
      <tfoot>
      </tfoot>
    </table>
  </div>

</div>
    <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel" style="border-color: BurlyWood;">
          <div class="panel-heading clearfix" style="background-color: BurlyWood;">
              <div style="margin-left:20px;">
                  <ul class="nav nav-tabs" style="font-weight: bold">
                      <li class="active">
                        <a href="#tab-primary-1" data-toggle="tab" style="color:darkcyan;">
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,y.`fullname`, b.`pname`,c.`spname` FROM `exp_head_stmt` x, `prj_project` b,`prj_subproject` c, mstr_emp y WHERE x.`project`=b.`id` AND x.`expense_reasons`='$prid' AND c.`id`=x.`subproject` AND y.`id`=x.`enteredfor` ".$xwhr." ORDER BY x.`id` DESC");
                          $total_results = mysqli_num_rows($result); ?>
                          All (<?php echo $total_results; ?>)
                        </a>
                      </li>
                </ul>
              </div>
          </div>
    <div class="panel-body">
      <div class="tab-content">
          <div class="tab-pane fade in active" id="tab-primary-1">
            <div class="table-responsive">
              <?php if($total_results>0){ ?>
              <div>
                  <span style="float:right;margin-bottom: 10px;">
                    <form method="POST" class="form-inline" action="particularsdetails_dwnlod.php">
                      <?php if (isset($fdt) && isset($tdt)){
                        $fdt=$_GET['fdt'];
                        $tdt=$_GET['tdt'];
                      ?>
                      <input type="hidden" name="fdt" id="fdt" value="<?php echo $fdt; ?>">
                      <input type="hidden" name="tdt" id="tdt" value="<?php echo $tdt; ?>">
                      <?php }
                      if(isset($_GET['org'])){
                        $org=$_GET['org']; ?>
                            <input type="hidden" name="org" id="org" value="<?php echo $org; ?>">
                      <?php } 
                      if( isset($_GET['srchbox'])){ ?>
                        <input type="hidden" name="srchbox" id="srchbox" value="<?php echo $srchbox; ?>">
                      <?php } ?>
                      <input type="hidden" name="prid" id="prid" value="<?php echo $prid; ?>">
                      <input type="submit" name="smtdown_treport" value="Download List" style="color:white;font-weight: bold;background-color: darkcyan;" class="btn btn-xs">
                    </form>
                  </span>
              </div>
            <?php } ?>
              <table class="table table-striped table-hover table-bordered" width="100%" style="border-width:thick;border-color:BurlyWood;">
                  <thead style="background-color: BurlyWood;color:brown">
                      <tr>
                        <th style="text-align:center">Sl. No.</th>
                        <th style="text-align:center">Date</th>
                        <th style="text-align:center">Employee</th>
                        <th style="text-align:center">Employee code</th>
                        <th style="text-align:center">Debit</th>
                        <th style="text-align:center">Credit</th>
                        <th style="text-align:center">Closing</th>
                        <th style="text-align:center">Project</th>
                        <th style="text-align:center">Sub - Project</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php   
        if (isset($prid))
        {
            $prid=$_GET['prid'];
        }
        $ttldebit=0;
        $ttlcredit=0;

        $result = mysqli_query($con,"SELECT x.*,y.`fullname`, b.`pname`,c.`spname` FROM `exp_head_stmt` x, `prj_project` b,`prj_subproject` c, mstr_emp y WHERE x.`project`=b.`id` AND x.`expense_reasons`='$prid' AND c.`id`=x.`subproject` AND y.`id`=x.`enteredfor` ".$xwhr." ORDER BY x.`id` DESC");
        $total_results = mysqli_num_rows($result);
        $ttlcredit=0;
        $ttldebit=0;
        $bal=0;
        if($total_results>0)
        {
        $st=1;
        while($fetch=mysqli_fetch_object($result))
        { ?>
          <tr>
              <td align="center"><?php echo $st; ?></td>
              <td align="center">
                <?php echo $fetch->dt; ?></td>
              <td align="center"><a href="viewjournalentry.php?id=<?php echo $fetch->refid; ?>&org=<?php echo $org; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>&prid=<?php echo $prid; ?>" style="font-weight:bold;color:brown"><?php if($fetch->enteredfor!=''){ echo $fetch->fullname; }else{ echo "NA"; } ?></a></td>
              <td align="right"> <?php if($fetch->enteredfor_empcode!='' && $fetch->enteredfor_empcode!=0){ echo $fetch->enteredfor_empcode; }else{ echo "NA"; } ?></td>
              <td align="right">&#x20B9; <?php $debit=0; echo $debit; $ttldebit=$ttldebit+$debit; ?></td>
              <td align="right">&#x20B9; <?php if($fetch->amnttyp=="credit"){ $credit=$fetch->amount; echo $credit; $ttlcredit=$ttlcredit+$credit; } ?></td>
              <td align="right">&#x20B9; <?php $clsg=$clsg+$credit-$debit; echo $clsg; ?></td>
              <td align="center"><?php echo $fetch->pname; ?></td>
              <td align="center"><?php echo $fetch->spname; ?></td>
          </tr>
    <?php
    $st++;
  } 
}else{ ?>
<tr>
<th colspan="9" style="text-align:center;color:red"> No Records Found !!!</th>
</tr>
<?php } //if ends here
// Error Message For Record Not Found.
?>
      </tbody>
      <tfoot>
          <?php if($total_results>0){ ?>
            <tr style="color:darkcyan;font-weight:bold">
              <td colspan="4"  align="center">Total</td>
              <td align="right">&#x20B9; <?php echo $ttldebit; ?></td>
              <td align="right">&#x20B9; <?php echo $ttlcredit; ?></td>
            </tr>
          <?php } ?>
      </tfoot>
  </table>
</div>
</div>
          </div>
      </div>
  </div>
<!-- uy -->
<!-- /.table-responsive -->
</div>