<?php
require_once('../../auth.php');
require_once('../../config.php');
?>
<?php
  $todaydate = date("Y-m-d");
  $prsntdate=$todaydate;
  $whr = "";
  $xwhr = "";
  $prvwhr = "";
  $sbx="";
if( isset($_GET['org'])){
  $org = $_GET['org'];
  $whr.=  " AND org = '$org'";
  $xwhr.=" AND x.org = '$org'";
  $prvwhr .= " AND org = '$org'";
}

//search box
if( isset($_GET['srchbx'])){
  $srchbx = $_GET['srchbx'];
  $sbx.=" AND fullname like '%$srchbx%' ";
}

// DATE Search ######
if(isset($_GET['fdt']) && isset($_GET['tdt']))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= " AND `dt` >= '" . $fdt . "' AND `dt` <= '" . $tdt . "'";
    $xwhr .= " AND x.`dt` >= '" . $fdt . "' AND x.`dt` <= '" . $tdt . "'";
    $prvwhr .= " AND `dt` < '" . $fdt .  "'";
    $prsntdate=$fdt; ?>
  <?php }
}else{
  $todaydate = date("Y-m-d");
  $firstdate = date('Y-m-01');
  $whr .= " AND `dt` >= '".$firstdate . "' AND `dt` <= '" .$todaydate."'";
  $xwhr .= " AND x.`dt` >= '".$firstdate . "' AND x.`dt` <= '".$todaydate."'"; 
  $prvwhr .= " AND `dt` < '".$firstdate ."'";?>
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
                      $result = mysqli_query($con,"SELECT * FROM `mstr_emp` where status='1' ".$sbx." order by fullname");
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
                    <form method="POST" class="form-inline" action="empstmtoveralldwnlod.php">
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
                        <th style="text-align:center">Employees Name</th>
                        <th style="text-align:center">Employees Code</th>
                        <th style="text-align:center">Opening Balance</th>
                        <th style="text-align:center">Debit</th>
                        <th style="text-align:center">Credit</th>
                        <th style="text-align:center">Balance</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php   $result = mysqli_query($con,"SELECT * FROM `mstr_emp` where status='1' ".$sbx." order by fullname asc");
        $total_results = mysqli_num_rows($result);
        $ttlcredit=0;
        $ttldebit=0;
        $bal=0;
        $ttlbal=0;
        if($total_results>0)
        {
          $st=1;
          while($fetch=mysqli_fetch_object($result))
          { ?>
            <tr>
              <td>
                <?php echo $st; $st++; ?>                
              </td>
              <td align="center">
<?php            if(isset($_GET['org']) && isset($_GET['fdt'])  && isset($_GET['srchbx'])){ ?>
                  <a href="empstmtreport.php?empid=<?php echo $fetch->id; ?>&org=<?php echo $org; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>&srchbx=<?php echo $srchbx; ?>" style="font-weight:bold;color:brown"><?php echo $fetch->fullname; ?></a>
                <?php }else if(isset($_GET['org']) && isset($_GET['fdt'])){ ?>
                  <a href="empstmtreport.php?empid=<?php echo $fetch->id; ?>&org=<?php echo $org; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>" style="font-weight:bold;color:brown"><?php echo $fetch->fullname; ?></a>
                <?php }else{ ?>
                 <a href="empstmtreport.php?empid=<?php echo $fetch->id; ?>" style="font-weight:bold;color:brown"><?php echo $fetch->fullname; ?></a>
                <?php } ?>
              </td>
<?php
//Employee Code
$empcode=mysqli_query($con,"SELECT emp_cre_id from hr_assign_department WHERE empname_id ='$fetch->id' and status='1'");
$rows=mysqli_num_rows($empcode);
if($rows>0){
  $empcode=mysqli_fetch_object($empcode);
  $empcode=$empcode->emp_cre_id;
}else{
  $empcode="NA";
}
//credit before date
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where empname='$fetch->id' and amnttyp='credit'  ".$prvwhr." ORDER BY `id` DESC");
$fch=mysqli_fetch_object($sqlamount);
  if($fch->sumamount!=''){
    $prvsttlcredit=$fch->sumamount;
  }else{
    $prvsttlcredit=0;
  }
$prvsdebit=0;

//initial opening
$ext=mysqli_query($con,"SELECT * from fin_opening_balance where seltypname='$fetch->id'");
if(mysqli_num_rows($ext)>0){
  $dta=mysqli_fetch_object($ext);
  $amount=$dta->opnbalamt;
}else{
  $amount=0;
} 
$openingamount=$amount+$prvsttlcredit-$prvsdebit; 

//total credit
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where empname='$fetch->id' and amnttyp='credit'  ".$whr." ORDER BY `id` DESC");
$rows=mysqli_num_rows($sqlamount);
$singlecredit=0;
$dataamount=mysqli_fetch_object($sqlamount);
$fch=mysqli_fetch_object($sqlamount);
  if($dataamount->sumamount!=''){
    $singlecredit=$dataamount->sumamount;
  }else{
    $singlecredit=0;
  }

//total debit
$singledebit=0;

//balance
//initial balance to for particular Employee
$bal=$openingamount-$singledebit+$singlecredit;

//sum of balance of all Emloyee
$ttlbal=$ttlbal+$bal;
?>
              <td><?php echo $empcode; ?></td>
              <td align="right">&#x20B9; <?php echo $openingamount; ?></td>
              <td align="right">&#x20B9; <?php echo $singledebit; $ttldebit=$ttldebit+$singledebit; ?></td>
              <td align="right">&#x20B9; <?php echo $singlecredit; $ttlcredit=$ttlcredit+$singlecredit; ?></td>
              <td align="right">&#x20B9; <?php echo $bal; ?></td>
            </tr>
    <?php }
        }else{ ?>
          <tr>
              <th style="text-align:center" colspan="7"><span style="color:darkcyan">No Records Found !!!</span></th>
            </tr>
          <?php } ?>
      </tbody>
      <tfoot>
        <?php if($total_results>0){ ?>
        <tr style="color:darkcyan;font-weight:bold">
          <td colspan="4"  align="center">Total</td>
          <td align="right">&#x20B9; <?php echo $ttldebit; ?></td>
          <td align="right">&#x20B9; <?php echo $ttlcredit; ?></td>
          <td align="right">&#x20B9; <?php echo $ttlbal; ?></td>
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