<?php
require_once('../../auth.php');
require_once('../../config.php');

$todaydate = date("Y-m-d");
$prsntdate=$todaydate;
$whr = "";
$emplyid=$_GET['emplyid'];
if( isset($_GET['org'])){
  $org = $_GET['org'];
  $whr.=  " AND org = '$org'";
}
// DATE Search ######
if (isset($_GET['fdt']) && isset($_GET['tdt']))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= " AND `dt` >= '".$fdt."' AND `dt` <= '".$tdt."'";
    $prsntdate=$fdt;
  }
}else{
  $todaydate = date("Y-m-d");
  $firstdate = date('Y-m-01');
  $whr .= " AND `dt` >= '".$firstdate."' AND `dt` <= '".$todaydate."'";
} ?>

<?php
$todaydate = date("Y-m-d");
$prsntdate=$todaydate;
if( isset($_GET['org'])){
$org = $_GET['org'];
$whr.=  " AND org = '$org'";
}

//opening balance start 
$opblnce=0;
$spnrml="";
if( isset($_GET['fdt']) && isset($_GET['tdt']) ){
  $spnrml.=" AND `dt` < '" . $fdt ."'";
}else{
  $firstdate = date('Y-m-01');
  $spnrml.=" AND `dt` < '" . $firstdate ."'";
}

if( isset($_GET['org'])){
  $org = $_GET['org'];
  $spnrml.=" AND org = '$org'";
}
$ext=mysqli_query($con,"SELECT * from fin_opening_balance where seltypname='$emplyid' and orgnsn ='$org'"); //$emplyid'
if(mysqli_num_rows($ext)>0){
  $dta=mysqli_fetch_object($ext);
  $amount=$dta->opnbalamt;
}else{
  $amount=0;
}
$opblnce=$opblnce+$amount;
//<!-- previous debit -->
$prdebt=0;
//<!-- previous credit -->
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where amnttyp='credit' AND empname='$emplyid'".$spnrml."");
$fch=mysqli_fetch_object($sqlamount);
$totlrslt = mysqli_num_rows($sqlamount);
if($fch->sumamount!=''){
  $prcrdt=$fch->sumamount;
}else{
  $prcrdt=0;
}
  $openbal=$opblnce-$prdebt+$prcrdt;
  $bal=$opblnce-$prdebt+$prcrdt;

//total credit
  $ttlcrdt=0;
  $sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where amnttyp='credit' AND empname='$emplyid' ".$whr."");
  $fch=mysqli_fetch_object($sqlamount);
  if($fch->sumamount!=''){
    $ttlcrdt=$fch->sumamount;
  }else{
    $ttlcrdt=0;
  } 

  //total debit
  $ttldbt=0;
  $sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where amnttyp='debit' AND empname='$emplyid' ".$whr."");
  $fch=mysqli_fetch_object($sqlamount);
  if($fch->sumamount!=''){
    $ttldbt=$fch->sumamount;
  }else{
    $ttldbt=0;
  }

//total closing end
  $ttlclsg=0;
  $ttlclsg=$openbal+$ttlcrdt-$ttldbt;

//emloyee name
  $emplyid=$_GET['emplyid'];
  $sql=mysqli_query($con,"SELECT * FROM mstr_emp where id='$emplyid'");
  $data=mysqli_fetch_object($sql);
  $empname=$data->fullname;

//Employee Code
$ecsql=mysqli_query($con,"SELECT * FROM hr_assign_department WHERE empname_id =$emplyid");
$cnt=mysqli_num_rows($ecsql);
if($cnt>0)
{
  $ecdata=mysqli_fetch_object($ecsql);
  $ecdata=$ecdata->emp_cre_id;
}else{
  $ecdata="NA";
}  

//organisation
$org=$_GET['org'];
$sqll = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE status='1' AND id='$org'");
$orgdt = mysqli_fetch_object($sqll);
$orgname=$orgdt->organisation;
 ?>
            <div class="row">
              <div class="col-lg-12" style="padding-left:18px;padding-right:18px;padding-top:5px;">
                <table class="table table-bordered" style="border-color: BlanchedAlmond;border-width: thick;">
                  <thead>
                      <tr style="color:brown"> 
                        <th style="text-align:center">Organisation</th>
                        <th style="text-align:center">Employee Name</th>
                        <th style="text-align:center">Employee Code</th>                         
                        <th style="text-align:center">Current Opening Balance</th>
                        <th style="text-align:center">Total Credit</th>
                        <th style="text-align:center">Total Debit</th>
                          <th style="text-align:center">Balance</th>
                      </tr> 
                  </thead>
                  <tbody>
                    <tr style="font-weight: bold;">
                      <td  align="center">
                        <?php                        
                        echo $orgname;
                        ?>
                      </td>
                      <td  align="center">
                        <?php
                          echo $empname;
                        ?>
                      </td>
                      <td  align="center">
                        <?php
                        echo $ecdata;
                        ?>
                      </td>
                      <td align="center">&#x20B9;
                          <?php
                            echo $openbal;                          
                          ?>
                      </td>
                      <td  align="center">&#x20B9;
                          <?php
                           echo $ttlcrdt;
                          ?>
                      </td>
                      <td  align="center">&#x20B9;
                          <?php
                           echo $ttldbt;
                          ?>
                      </td>
                      <td  align="center">&#x20B9;
                        <?php                        
                        echo $ttlclsg;
                        ?>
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
                          $result = mysqli_query($con,"SELECT x.* , z.`subtypenm` , z.`col_nm` ,z.`lnkwith` ,b.`pname` from exp_employee_ledger x ,fin_grouping_subtype z,`prj_project` b  where x.`empname`='$emplyid' and z.`id`=x.`expense_reasons` and x.`projectnm`=b.`id`  " .$whr." order by x.`dt` desc ");
                          $total_results = mysqli_num_rows($result); ?>
                          All (<?php echo "$total_results"; ?>)
                        </a>
                      </li>
                </ul>
              </div>
          </div>
    <div class="panel-body">
      <div class="tab-content">
          <div class="tab-pane fade in active" id="tab-primary-1">
            <div class="table-responsive">
              <div>
                  <span style="float:right;margin-bottom: 10px;">
                    <?php if($total_results>0){ ?> 
                    <form method="post" class="form-inline" action="myexpensereportdwnload.php">
                      <?php if (isset($fdt) && isset($tdt)){ ?>
                      <input type="hidden" name="fdt" value="<?php echo $fdt; ?>">
                      <input type="hidden" name="tdt" value="<?php echo $tdt; ?>">
                      <?php } ?>
                      <?php
                        if(isset($_GET['org'])){ 
                          $org=$_GET['org']; ?>
                          <input type="hidden" name="org" id="org" value="<?php echo $org; ?>">
                      <?php } ?>
                      <?php $emplyid=$_GET['emplyid']; ?>
                      <input type="hidden" name="emplyid" id="emplyid" value="<?php echo $emplyid; ?>">
                      <input type="submit" name="smtdown_treport" value="Download List" style="color:white;font-weight: bold;background-color: darkcyan;" class="btn btn-xs">
                    </form>
                  <?php } ?>
                  </span>
              </div>
              <table class="table table-striped table-hover table-bordered" width="100%" style="border-width:thick;border-color:BurlyWood;">
                  <thead style="background-color: BurlyWood;color:brown">
                      <tr>
                          <th style="text-align:center">Sl. No.</th>
                          <th style="text-align:center">Date</th>
                          <th style="text-align:center">Project</th>
                          <th style="text-align:center">Particulars</th>
                          <th style="text-align:center">Debit</th>
                          <th style="text-align:center">Credit</th>
                          <th style="text-align:center">Balance</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php  
        $obdata=$bal;
        $ttldebit=0;
        $ttlcredit=0;
        $emplyid=$_GET['emplyid'];
        $result = mysqli_query($con,"SELECT x.* , z.`subtypenm` , z.`col_nm` ,z.`lnkwith` ,b.`pname` from exp_employee_ledger x ,fin_grouping_subtype z,`prj_project` b  where x.`empname`='$emplyid' and z.`id`=x.`expense_reasons` and x.`projectnm`=b.`id`  " .$whr." order by x.`dt` desc ");
        $total_results = mysqli_num_rows($result); 
        if($total_results>0){
        $st=1;
        while($fetch=mysqli_fetch_object($result))
        { ?>
          <tr>
              <td align="center"><?php echo $st; ?></td>
              <td align="center"><?php echo $fetch->dt; ?></td>
              <td align="center"><a href="viewjournalentry.php?id=<?php echo $fetch->refid; ?>&org=<?php echo $org; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>&emplyid=<?php echo $emplyid; ?>" style="font-weight:bold;color:brown"><?php echo $fetch->pname; ?></a></td>
<?php
if($fetch->expense_reasons_subgroup==0){
   $particular=$fetch->subtypenm;
}else{ 
  $colmn=$fetch->col_nm;
  $rsnsql=mysqli_query($con,"SELECT $colmn from $fetch->lnkwith where id='$fetch->expense_reasons_subgroup'");
  $datarsn=mysqli_fetch_object($rsnsql);
  $particular=$datarsn->$colmn;
} ?>
              <td align="center"><?php echo $particular; ?></td>
              <td align="right">&#x20B9;
                <?php
                $debit=0;
                if($fetch->amnttyp=="debit"){
                  $debit=$fetch->amount; 
                  echo $debit;
                }
                echo $debit; $ttldebit=$ttldebit+$debit; ?></td>
              <td align="right">&#x20B9; 
                <?php 
                $credit=0;
                if($fetch->amnttyp=="credit"){
                  $credit=$fetch->amount;
                }
                echo $credit;
                $ttlcredit=$ttlcredit+$credit; ?>
              </td>
              <td align="right">&#x20B9; <?php $obdata=$obdata-$debit+$credit; $shob=number_format((float)$obdata, 2, '.', ''); echo $shob; ?>
              </td>
          </tr>
    <?php
    $st++;
  } 
}else{ ?>
<tr>
  <th colspan="7"  style="text-align:center" ><span style="color:crimson">No Records Found !!!</span></th>
</tr>
<?php } //if ends here
// Error Message For Record Not Found.
?>
      </tbody>
      <tfoot style="color:darkcyan">
        <?php 
        if($total_results>0){ ?>
            <th colspan="4"  style="text-align:center">Total</th>
            <th style="text-align:right">&#x20B9; <?php echo $ttldebit; ?></th>
            <th style="text-align:right">&#x20B9; <?php echo $ttlcredit; ?></th>
            <th style="text-align:right">&#x20B9; <?php echo $obdata; ?></th>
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