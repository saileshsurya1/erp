<?php
require_once('../auth.php');
require_once('../config.php');

$fdt = "";
$tdt = "";

	$firdt = date('Y-m-d');
    $firdts = date('Y-m-01', strtotime($firdt));

$orgns = $_REQUEST['orgns'];  

 	$ddt = "";
	$ddtsm = "";
	
	if(isset($_REQUEST['fdts']) && isset($_REQUEST['tdts']))
	{

	$fdt = date('Y-m-d', strtotime($_REQUEST['fdts']));
	$tdt = date('Y-m-d', strtotime($_REQUEST['tdts']));
	$ddt = " and (`main_table_inv_dt` between '$fdt' and '$tdt')";
	
	$rbcr = " and main_table_inv_dt < '$fdt'";
	
	}
	else
	{

	$ddt = " and (`main_table_inv_dt` between '$firdts' and '$firdt')";
	
	$rbcr = " and main_table_inv_dt < '$firdts'";
	
	}

?>

        <div class="row">	
		<div class="col-lg-12">		
<div class="panel-body" >	

<table id="supltbl" class="table table-striped table-bordered table-hover" width="100%">
<thead class="thead-dark"> 
	<tr> 
		
		<th width="18%"><b><u>Supplier</u></b></th>
		<th width="10%"><b><u>Phone</u></b></th>
		<th width="14%"><b><u>Openning</u></b></th>
		<th width="14%"><b><u>Debit</u></b></th>
		<th width="14%"><b><u>Credit</u></b></th>
		<th width="14%"><b><u>Closing</u></b></th>
		<th width="14%"><b><u>Gstin</u></b></th>
	</tr>
</thead> 
<tbody>

<?php
// Pagination

 
  $debt = 0;	 
  $running_bal = 0;
  $totalamnt = 0;
  $opvalsp = 0;
  $vals = 0;
  $rem = 0;
  $dbt =0;
  $crd =0;
  
  

 
$query = mysqli_query($con, "SELECT * FROM fin_common_for_report WHERE org ='$orgns' AND typ_nm='Supplier' group by type_nm_id ") or die(mysqli_error($con));

        $i=1;
		
        while($fetch=mysqli_fetch_object($query))
    	    {
				$idw = $fetch->main_tbl_id;
				$challan_dt = $fetch->main_table_inv_dt;
				$challan_no = $fetch->main_table_inv_no;
				$tbl_nm = $fetch->tbl_nm;
				
				$suplr_id = $fetch->type_nm_id;
				$org_id = $fetch->org;
				$suplr_ids = $fetch->type_nm_id;
			
	$supplr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$suplr_id' AND status ='1'") or die(mysqli_error($con)); 		
		while($ro=mysqli_fetch_object($supplr))
    	     {
				 $supplier_name = $ro->supplier_name;
				 $supplier_contact = $ro->supplier_contact;
				 $sup_tin_no = $ro->sup_tin_no;
 
			 }	
			 
			/* if($tbl_nm == 'fin_inv_proc_supplier')
			 {
				$supplier_name = $supplier_name; 
			 }
			 else if($tbl_nm == 'exp_journal_expenditure')
			 {
				 $supplier_name = 
			 }*/

        			 
				
			
	$opnbalamts = 0;			
	$amt_type="";			
	$qus = mysqli_query($con, "SELECT * FROM fin_opening_balance WHERE opnbalfor ='Supplier' AND seltypname='$suplr_id'") or die(mysqli_error($con));			
	while($fes=mysqli_fetch_object($qus))
	{
	$opnbalamts = $fes->opnbalamt;
	$amt_type = $fes->amt_type;
	
	}		
 
 $opvalsp = str_replace("-", " ", $opnbalamts);

	$runb = 0;
    $rb = 0;
	$totp = 0;
	$totps = 0;
	

	$getimp = mysqli_query($con, "select s.*,
	s.credit - s.debit as Balance,
	@RunningBalance:= @RunningBalance + s.credit - s.debit RunningBalance
	from 
	(
	select min(main_table_inv_no) main_table_inv_no,t.type_nm_id,
	sum(case when cr_dr_typ = 'debit' then total_amnt else 0 end) as Debit,
	sum(case when cr_dr_typ = 'credit' then total_amnt else 0 end) as Credit
	from  fin_common_for_report t WHERE typ_nm='Supplier' AND main_tbl_id='$idw' AND type_nm_id='$suplr_id' AND `org`='$orgns' $rbcr
	group by main_table_inv_dt 
	order by main_table_inv_dt
	) s,
	(Select @RunningBalance:=0) rb") or die(mysqli_error($con));
	while( $row = mysqli_fetch_array($getimp))
	{
	$totpm = $row['RunningBalance'];

	}
	
	
	
	if($amt_type !='')
	{
		if($amt_type == 'Credit')
		{
			 $op = $totpm + $opvalsp;
			
		}
		else if($amt_type == 'Debit')
		{
			
			if($opvalsp > $totpm)
			{
				$op =  $totpm - $opvalsp;
			}
			else
			{
				$op =  $opvalsp - $totpm;
			}
			
		}
		else
		{
			 $op = $totpm;
		}
	}
	
	if($amt_type =='' && $totpm > 0)
	{
		 $op = $totpm;
	}
	
	if($amt_type =='' && $totpm <= 0)
	{
		 $op = 0;
	}
	
/*
	$getimps = mysqli_query($con, "select s.*,
        s.credit - s.debit as Balance,
        @RunningBalance:= @RunningBalance + s.credit - s.debit RunningBalance
from 
(
select min(main_table_inv_no) main_table_inv_no,t.type_nm_id,t.main_table_inv_dt, t.po_no, t.cr_dr_typ, t.refno, t.id, t.main_tbl_id, sum(case when cr_dr_typ = 'debit' then total_amnt else 0 end) as Debit,
    sum(case when cr_dr_typ = 'credit' then total_amnt else 0 end) as Credit
from  fin_common_for_report t WHERE typ_nm='Supplier' AND main_tbl_id='$idw' AND type_nm_id='$suplr_id' AND `org`='$orgns' $ddt
group by main_table_inv_dt 
order by main_table_inv_dt
) s,
(Select @RunningBalance:=0) rb") or die(mysqli_error($con)); */




$getimps = mysqli_query($con, "SELECT *, sum(total_amnt) as totp FROM `fin_common_for_report` WHERE typ_nm='Supplier' AND main_tbl_id='$idw' AND type_nm_id='$suplr_id' AND cr_dr_typ='Credit' AND `org`='$orgns' $ddt") or die(mysqli_error($con));


$i=1;
while( $rows = mysqli_fetch_array($getimps))
	{
	$Credit = $rows['totp'];
	$crd = $Credit;	 
	}
	
	
	$getimpss = mysqli_query($con, "SELECT *, sum(total_amnt) as totps FROM `fin_common_for_report` WHERE typ_nm='Supplier' AND main_tbl_id='$idw' AND type_nm_id='$suplr_id' AND cr_dr_typ='Debit' AND `org`='$orgns' $ddt") or die(mysqli_error($con));


$i=1;
while( $rows = mysqli_fetch_array($getimpss))
	{
	$idr = $rows['id'];
	$challan_dt = $rows['main_table_inv_dt'];
	$challan_no = $rows['main_table_inv_no'];
	$po_no = $rows['po_no'];
	$main_tbl_id = $rows['main_tbl_id'];
	$cr_dr_typ = $rows['cr_dr_typ'];
	$refno = $rows['refno'];
	$Debit = $rows['totps'];
	$dtt = date('d-m-Y', strtotime($challan_dt));
	
	
	$dbt = $Debit; 
	}
	
	
	
	
	
	
	
	
	
	$rem = $dbt - $crd ;
	
	$rems = str_replace("-", " ", $rem);
	$ops = str_replace("-", " ", $op);
	
	if($amt_type != '')
	{
		if($amt_type == 'Credit')
		{
			if($dbt > $crd)
			{
				
				$vs = $ops - $rems;
			}
			else
			{
				$vs = $ops + $rems;
			}
			
			//$vs = $ops + $rems;
			
		}
		else if($amt_type == 'Debit')
		{
			$vs = $ops - $rems;
		}
	}
	else
	{
		    if($dbt > $crd)
			{
				
				$vs = $ops - $rems;
			}
			else
			{
				$vs = $rems - $ops;
			}
			
	}
	


    ?>
        <tr>
			
            <td><a href="suplrs.php?ids=<?php echo $idw; ?>&orgns=<?php echo $org_id; ?>&tbl_nm=<?php echo $tbl_nm; ?>&fdt=<?php echo $_REQUEST['fdts']; ?>&tdt=<?php echo $_REQUEST['tdts']; ?>"><?php echo $supplier_name; ?></a></td>
            <td><?php echo $supplier_contact; ?></td>
            <td><b>&#8377;<?php echo $op; ?></b></td>
            <td><b>&#8377;<?php echo $dbt;//debit ?></b></td>
			<td><b>&#8377;<?php echo $crd;//credit ?></b></td>
            <td><b>&#8377;<?php echo $vs; ?></b></td>
            <td><?php echo $sup_tin_no; ?></td>
		</tr>
<?php 
$i++;		
}
?>

                </tbody>
            </table>
			</div>
			</div>
			</div>

<script>
$(document).ready(function() {
   $('#supltbl').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
});
</script>