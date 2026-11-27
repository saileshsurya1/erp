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

<table id="vndrtbl" class="table table-striped table-hover" width="100%">
<thead class="thead-dark"> 
	<tr> 
		<th width="2%"><b><u>#</u></b></th>
		<th width="18%"><b><u>Vendor</u></b></th>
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

  $debt = 0;	 
  $running_bal = 0;
  $totalamnt = 0;
  $opvalsp = 0;
  $vals = 0;
  $rem = 0;
  $dbt =0;
  $crd =0;
  
  
  
$query = mysqli_query($con, "SELECT * FROM fin_common_for_report WHERE org ='$orgns' AND typ_nm='Vendor' group by type_nm_id ") or die(mysqli_error($con));

	/*$query = mysqli_query($con, "SELECT * FROM `fin_voucher` WHERE org ='$orgns' AND status='3' group by vendornm ") or die(mysqli_error($con)); */
	
        $i=0;
        while($fetch=mysqli_fetch_object($query))
    	    {
				$idw = $fetch->main_tbl_id;
				$challan_dt = $fetch->main_table_inv_dt;
				$challan_no = $fetch->main_table_inv_no;
				$tbl_nm = $fetch->tbl_nm;
				$org_id = $fetch->org;
				$vendornm = $fetch->type_nm_id;
				$uniqid = $fetch->uniqid;
				
				if($tbl_nm == 'fin_voucher')
				{
				$tbl_nmx = 'fin_voucher'; 
				
				}
				else if($tbl_nm == 'vendor_tds')
				{
				$tbl_nmx = 'fin_voucher';
				}
				else if($tbl_nm == 'exp_journal_expenditure')
				{
					$tbl_nmx = 'exp_journal_expenditure';
				}
				
				
				
$supplr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$vendornm' AND status ='1'") or die(mysqli_error($con)); 		
		while($ro=mysqli_fetch_object($supplr))
    	     {
				 $vendor_name = $ro->vendor_name;
				 $vendor_contact = $ro->vendor_contact;
				 $tin_no = $ro->tin_no;
 
			 }			
				
			
	$amt_type="";			
	$qus = mysqli_query($con, "SELECT * FROM fin_opening_balance WHERE opnbalfor ='Vendor' AND seltypname='$vendornm'") or die(mysqli_error($con));			
	while($fes=mysqli_fetch_object($qus))
	{
	$opnbalamts = $fes->opnbalamt;
	$amt_type = $fes->amt_type;
	$opnbalamt = str_replace("-", " ", $opnbalamts);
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
	from  fin_common_for_report t WHERE typ_nm='Vendor' AND type_nm_id='$vendornm' AND `org`='$orgns' $rbcr
	group by main_table_inv_dt 
	order by main_table_inv_dt
	) s,
	(Select @RunningBalance:=0) rb") or die(mysqli_error($con));
	while( $row = mysqli_fetch_array($getimp))
	{
	$totpm = $row['RunningBalance'];

	}
	
	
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
	
	

	
	
	$getimps = mysqli_query($con, "select s.*,
        s.credit - s.debit as Balance,
        @RunningBalance:= @RunningBalance + s.credit - s.debit RunningBalance
from 
(
select min(main_table_inv_no) main_table_inv_no,t.type_nm_id,t.main_table_inv_dt, t.po_no, t.cr_dr_typ, t.refno, t.id, t.main_tbl_id, sum(case when cr_dr_typ = 'debit' then total_amnt else 0 end) as Debit,
    sum(case when cr_dr_typ = 'credit' then total_amnt else 0 end) as Credit
from  fin_common_for_report t WHERE typ_nm='Vendor' AND type_nm_id='$vendornm' AND `org`='$orgns' $ddt
group by main_table_inv_dt 
order by main_table_inv_dt
) s,
(Select @RunningBalance:=0) rb") or die(mysqli_error($con));

$i=1;

while( $rows = mysqli_fetch_array($getimps))
	{
	$idr = $rows['id'];
	$challan_dt = $rows['main_table_inv_dt'];
	$challan_no = $rows['main_table_inv_no'];
	$po_no = $rows['po_no'];
	$main_tbl_id = $rows['main_tbl_id'];
	$cr_dr_typ = $rows['cr_dr_typ'];
	$refno = $rows['refno'];
	$Debit = $rows['Debit'];
	$Credit = $rows['Credit'];
	$RunningBalance = $rows['RunningBalance'];
	
	$dtt = date('d-m-Y', strtotime($challan_dt));
	
	$dbt += $Debit;
	$crd += $Credit;
		 
	}
	
	
	$rem = $dbt - $crd ;
	$rems = str_replace("-", " ", $rem);
	$ops = str_replace("-", " ", $op);

			 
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
		//$vs = $ops - $rems;
		
		if($rems > $ops)
		{
			
			$vs = $rems - $ops;
			//$vsl = '<font color="Green">C</font>';
		}
		else
		{
			$vs = $ops - $rems;
			//$vsl = '<font color="Red">D</font>';
		}
		
	}
    else
	{
		if($rems > $ops)
		{
			
			$vs = $rems - $ops;
		}
		else
		{
			$vs = $ops - $rems;
		}
		
	}		
				

    ?>
        <tr>
			<td><b><?php echo $i; ?>.</b></td>
            <td><a href="vndrs.php?ids=<?php echo $idw; ?>&orgns=<?php echo $org_id; ?>&tbl_nm=<?php echo $tbl_nmx; ?>&fdt=<?php echo $_REQUEST['fdts']; ?>&tdt=<?php echo $_REQUEST['tdts']; ?>"><?php echo $vendor_name; ?></a></td>
            <td><?php echo $vendor_contact; ?></td>
            <td><b>&#8377;<?php echo $op; ?></b></td>
            <td><b>&#8377;<?php echo $dbt;//debit ?></b></td>
			<td><b>&#8377;<?php echo $crd;//credit ?></b></td>
            <td><b>&#8377;<?php echo $vs; ?> <?php //echo $vsl; ?></b></td>
            <td><?php echo $tin_no; ?></td>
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
   $('#vndrtbl').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
});
</script>