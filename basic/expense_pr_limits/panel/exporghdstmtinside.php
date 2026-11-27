<?php
require_once('../../auth.php');
require_once('../../config.php');
?>
<?php
  $todaydate = date("Y-m-d");
  $prsntdate=$todaydate;
  $whr = "";
  $xwhr = "";
  $mainwhr="";
if( isset($_GET['org'])){
  $org = $_GET['org'];
  $whr.=  " AND organisation = '$org'";
  $xwhr.=" AND x.organisation = '$org'";
}

//search box
if( isset($_GET['srchbx'])){
  $srchbx = $_GET['srchbx'];
  $mainwhr.=" AND subtypenm like '%$srchbx%' ";
}

// DATE Search ######
if(isset($_GET['fdt']) && isset($_GET['tdt']))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= " AND `dt` >= '" . $fdt . "' AND `dt` <= '" . $tdt . "'";
    $xwhr .= " AND x.`dt` >= '" . $fdt . "' AND x.`dt` <= '" . $tdt . "'";
    $prsntdate=$fdt; ?>
  <?php }
}else{
  $todaydate = date("Y-m-d");
  $firstdate = date('Y-m-01');
  $whr .= " AND `dt` >= '".$firstdate."' AND `dt` <= '" .$todaydate."'";
  $xwhr .= " AND x.`dt` >= '".$firstdate . "' AND x.`dt` <= '".$todaydate."'"; ?>
<?php } ?>
    <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel" style="border-color: BurlyWood;">
          <div class="panel-heading clearfix" style="background-color: BurlyWood;">
              <div style="margin-left:20px;">
                  <ul class="nav nav-tabs" style="font-weight: bold">
                      <li class="active">
                        <a href="#tab-primary-1" data-toggle="tab" style="color:darkcyan;">
                          <?php
                          $result = mysqli_query($con,"SELECT * FROM fin_grouping_subtype WHERE status='1' ".$mainwhr." ");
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
                    <form method="POST" class="form-inline" action="exporghdstmt_dwnlod.php">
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
                      if( isset($_GET['srchbx'])){
                      $srchbx = $_GET['srchbx']; ?>
                            <input type="hidden" name="srchbx" id="srchbx" value="<?php echo $srchbx; ?>">
                      <?php } ?>
                      <input type="submit" name="smtdown_treport" value="Download List" style="color:white;font-weight: bold;background-color: darkcyan;" class="btn btn-xs">
                    </form>
                  </span>
              </div>
            <?php } ?>
              <table class="table table-striped table-hover table-bordered" width="100%" style="border-width:thick;border-color:BurlyWood;">
                  <thead style="background-color: BurlyWood;color:brown">
                      <tr>
                        <th style="text-align:center">Sl. No.</th>
                        <th style="text-align:center">Particular</th>
                        <th style="text-align:center">Opening</th>
                        <th style="text-align:center">Debit</th>
                        <th style="text-align:center">Credit</th>
                        <th style="text-align:center">Closing</th>
                      </tr> 
                  </thead>
                  <tbody> 
<?php   $result = mysqli_query($con,"SELECT * FROM fin_grouping_subtype WHERE status='1' ".$mainwhr." ");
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
              <td align="center"><?php echo $st; $st++; ?></td>
              <td><?php
                if(isset($_GET['org']) && isset($_GET['fdt'])  && isset($_GET['srchbx'])){ ?>
                  <a href="particularsdetails.php?prid=<?php echo $fetch->id; ?>&org=<?php echo $org; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>&srchbx=<?php echo $srchbx; ?>"  style="font-weight:bold;color:brown"><?php echo $fetch->subtypenm; ?></a>
                <?php }else if(isset($_GET['org']) && isset($_GET['fdt'])){ ?>
                  <a href="particularsdetails.php?prid=<?php echo $fetch->id; ?>&org=<?php echo $org; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>"  style="font-weight:bold;color:brown"><?php echo $fetch->subtypenm; ?></a>
                <?php }else{ ?>
                 <a href="particularsdetails.php?prid=<?php echo $fetch->id; ?>&org=<?php echo $org; ?>"  style="font-weight:bold;color:brown"><?php echo $fetch->subtypenm; ?></a>
                <?php } ?>
              </td>
<?php 
//opening balance calculation 
$openbal=0;
$openfltr="";
if(isset($_GET['fdt']) && isset($_GET['tdt']))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  $openfltr.=" AND `dt`< '$fdt'";
 }
if( isset($_GET['org']))
{
  $org = $_GET['org'];
  $openfltr.=" AND `organisation`='$org'";
}
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_head_stmt` where expense_reasons='$fetch->id' and amnttyp='credit' ".$openfltr." ");
//echo "<br><br><br><br>SELECT sum(amount) as sumamount FROM `exp_head_stmt` where expense_reasons='$fetch->id' and amnttyp='credit' ".$openfltr." <br><br><br><br>";
$rows=mysqli_num_rows($sqlamount);
$prvscredit=0;
$dataamount=mysqli_fetch_object($sqlamount);
if($dataamount->sumamount!='')
{
  $prvscredit=$dataamount->sumamount;
}
$prvsdebit=0;
$openbal=$openbal+$prvscredit-$prvsdebit;


//debit
$ext=mysqli_query($con,"SELECT sum(amount) AS sumamount FROM `exp_head_stmt` WHERE expense_reasons='$fetch->id' AND amnttyp='debit' ".$whr."");
$rows=mysqli_num_rows($ext);
$singledebit=0;
if($rows>0){
$dataamount=mysqli_fetch_object($ext);
  if($dataamount->sumamount!=''){
    $singledebit=$dataamount->sumamount;
  }else{
    $singledebit=0;
  }
}


//credit
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_head_stmt` where expense_reasons='$fetch->id' and amnttyp='credit' ".$whr." ");
$rows=mysqli_num_rows($sqlamount);
$singlecredit=0;
if($rows>0){
$dataamount=mysqli_fetch_object($sqlamount);
if($dataamount->sumamount!=''){
    $singlecredit=$dataamount->sumamount;
  }else{
    $singlecredit=0;
  }
}

//total debit
$ttldebit=$ttldebit+$singledebit;
//total credit
$ttlcredit=$ttlcredit+$singlecredit;
//single closing
$singleclosing=$openbal+$singlecredit-$singledebit;
?>
              <td>&#x20B9; <?php echo $openbal; ?></td>
              <td>&#x20B9; <?php echo $singledebit; ?></td>
              <td>&#x20B9; <?php echo $singlecredit; ?></td>
              <td align="right">&#x20B9; <?php echo $singleclosing; ?></td>
            </tr>
        <?php
          }
        }else{?>

<tr>
  <th style="text-align:center;color:red" colspan="6">No Records Found !!!</th>
</tr>
<?php } //if ends here
// Error Message For Record Not Found.
?>
      </tbody>
      <tfoot>
        <?php if($total_results>0){?>
        <tr style="color:darkcyan;font-weight:bold">
          <td colspan="3"  align="center">Total</td>
          <td align="right">&#x20B9; <?php echo $ttldebit; ?></td>
          <td align="right">&#x20B9; <?php echo $ttlcredit; ?></td>
<!-- <td align="right">&#x20B9; <?php // echo $bal; ?></td> -->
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