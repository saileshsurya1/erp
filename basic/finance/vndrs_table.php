<?php 	
require_once('../auth.php');	
require_once('../config.php');	
require_once('function.php');	
$firdt = date('Y-m-d');    
$firdts = date('Y-m-01', strtotime($firdt));	
$fdt = "";	
$tdt = "";	
$vndr_id = "";	
$orgns = "";	

		
$tblnm = $_REQUEST['tblnm'];
$vndr_id = $_REQUEST['vndr_id'];	
$orgns = $_REQUEST['orgns'];

	if($tblnm == 'fin_voucher')
	{
	$suplrn = getDtls($con,'vendornm','fin_voucher','id',$vndr_id); 
	}
	else if($tblnm == 'exp_journal_expenditure')
	{
	$suplrn = getDtls($con,'expense_reasons_subgroup','exp_journal_expenditure','id',$vndr_id); 
	}
	

$getss = mysqli_query($con, "SELECT * FROM `fin_opening_balance` WHERE opnbalfor='Vendor' AND `seltypname`='$suplrn'") or die(mysqli_error($con));	
$pcount = mysqli_num_rows($getss);
	
$amt_type = 0;	
$opnbalamt = 0;	
$opnbalfor = "";	

if($pcount > 0)	
{	
while($fet=mysqli_fetch_object($getss))	
{	
$opnbalfor = $fet->opnbalfor;	
$amt_type = $fet->amt_type;	
$opnbalamt = $fet->opnbalamt;	
}	
}	
$ddt = "";	
$ddtsm = "";			
if(isset($_REQUEST['fdt']) && isset($_REQUEST['tdt']))	
{	
$fdt = date('Y-m-d', strtotime($_REQUEST['fdt']));	
$tdt = date('Y-m-d', strtotime($_REQUEST['tdt']));	
$ddt = " and (`main_table_inv_dt` between '$fdt' and '$tdt')";		
$rbcr = " and main_table_inv_dt < '$fdt'";			
}	
else	
{	
$ddt = " and (`main_table_inv_dt` between '$firdts' and '$firdt')";		
$rbcr = " and main_table_inv_dt < '$firdts'";		
}
?>   
<table id="vndrtbls" class="table table-striped table-hover" width="100%" style="margin-top: 2px;">
<thead class="thead-dark">
 	<tr> 		
	<th width="5%" style="background-color: #566573;color: white;text-align:center;">#</th>		
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Date</th>		
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Particulars</th>		
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Ref No.</th>		
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Dr.</th>		
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Cr.</th>		
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">R.Bal</th>		
	<th width="15%" style="background-color: #566573;color: white;text-align:center;">Project</th>			
	</tr>
	</thead> 
	<tbody>	
	<?php	
	$v = "";	
	$prb = 0;		
	$getimp = mysqli_query($con, "select s.*,
	s.credit - s.debit as Balance,
	@RunningBalance:= @RunningBalance + s.credit - s.debit RunningBalance 
	from 
	( 
	select min(main_table_inv_no) main_table_inv_no,t.type_nm_id, 
	sum(case when cr_dr_typ ='debit' then total_amnt else 0 end) as Debit, 
	sum(case when cr_dr_typ = 'credit' then total_amnt else 0 end) as Credit 
	from 
	fin_common_for_report t WHERE typ_nm='Vendor' AND type_nm_id='$suplrn' AND `org`='$orgns' $rbcr
	group by main_table_inv_dt 
	order by main_table_inv_dt
	) s,
	(Select @RunningBalance:=0) rb") or die(mysqli_error($con));
	while( $row = mysqli_fetch_array($getimp))	
	{	
	$prb = $row['RunningBalance'];		
	}	
	
	$wwq = mysqli_query($con,"select x.*, b.expense_reasons,b.expense_reasons_subgroup,b.amount from `exp_journal_entry` x, `exp_journal_expenditure` b where x.id=b.journal_id AND b.expense_reasons='2' AND b.expense_reasons_subgroup='$suplrn'") or die(mysqli_error($con));
	while($fe = mysqli_fetch_object($wwq))
	{
	$projects = $fe->project;
	}
	$getprojxx = getDtls($con,'pname','prj_project','id',$projects);  
	
	
	
	
		

	
	$getimps = mysqli_query($con, "select s.*, 
	s.credit - s.debit as Balance, 
	@RunningBalance:= @RunningBalance + s.credit - s.debit RunningBalance 
	from 
	( 
	select min(main_table_inv_no) main_table_inv_no, t.type_nm_id, t.tbl_nm, t.main_table_inv_dt, t.po_no, t.cr_dr_typ, t.refno, t.id, t.main_tbl_id, 
	sum(case when cr_dr_typ = 'debit' then total_amnt else 0 end) as Debit, 
	sum(case when cr_dr_typ = 'credit' then total_amnt else 0 end) as Credit 
	from 
	fin_common_for_report t WHERE typ_nm='Vendor' AND type_nm_id='$suplrn' AND `org`='$orgns' $ddt  
	order by main_table_inv_dt
	) s,
	(Select @RunningBalance:=0) rb") or die(mysqli_error($con));
	
	$i=1;
	$opvalsp = str_replace("-", " ", $opnbalamt);
	
	
	while( $rows = mysqli_fetch_array($getimps))	
	{	
$idr = $rows['id'];	
$tbl_nm = $rows['tbl_nm'];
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

	if($tbl_nm =='exp_journal_expenditure')
	{
	  $sqlr=" select * from mstr_emp where id='$challan_no'";
	  $query=mysqli_query($con,$sqlr);
	  while($data=mysqli_fetch_object($query))
	  {
		$fullname = $data->fullname;  
	  }
	  
	  $journal = getDtls($con,'journal_id','exp_journal_expenditure','id',$main_tbl_id);
	  
	}
		
$getprojid = getDtls($con,'projnm','fin_voucher','id',$main_tbl_id); 	
$getproj = getDtls($con,'pname','prj_project','id',$getprojid); 



				
/*if($cr_dr_typ == "Debit")	
{	
$typs = "D";		
}	
else	
{	
$typs = "C";		
}*/

if($tbl_nm == "vendor_tds" or $tbl_nm == "fin_voucher")	
{	
$typs = "C";		
}	
else	
{	
$typs = "D";		
}



	
//$opvalsp = str_replace("-", " ", $opnbalamt);     
if($amt_type == 'Credit')	
{		 
$ops = $opvalsp + $prb;	
}	
else if($amt_type == 'Debit')	
{		
if($opvalsp > $prb)		
{						
$ops =  $opvalsp - $prb;		
}		
else		
{			
$ops =  $prb - $opvalsp;		
}				 
//$ops = $opvalsp - $prb;		
}	
else	
{		
$ops = 0;	
}



/*	
$getssy = mysqli_query($con, "SELECT * FROM `fin_voucher` WHERE id='$vndr_id' AND `trs`!='' AND `tprs`!='' AND `trspamnt`!=''") or die(mysqli_error($con));	
$tds_cnt = mysqli_num_rows($getssy);

while( $rowy = mysqli_fetch_array($getssy))	
{	
$trs = $rowy['trs'];	
$tdsamnt = $rowy['trspamnt'];	
$modify_dt_commer = $rowy['modify_dt_commer'];    
$tdsdt = date('d-m-Y', strtotime($modify_dt_commer));	
	
$getbmsqr = mysqli_query($con, "Select * FROM `fin_grouping_subtype`  where `id`='$trs'"); 	
while ($fthbms = mysqli_fetch_object($getbmsqr)) 	
{		
$subtypenm = $fthbms->subtypenm;	
}		
}*/		   
 ?> 
	<?php 
	
	 if($tbl_nm == 'exp_journal_expenditure')
	{
	 ?>
	 <tr align="center" style="cursor: pointer;" onClick="goDetailsw('<?php echo $journal; ?>')">
	 <?php
	}
	else if($tbl_nm == 'fin_voucher')
	{
	?>
	<tr align="center" style="cursor: pointer;" onClick="goDetails('<?php echo $main_tbl_id; ?>','<?php echo $typs; ?>')">
	<?php
	}
	else if($tbl_nm == 'vendor_tds')
	{
		?>
	<tr align="center" style="cursor: pointer;" onClick="goDetails('<?php echo $main_tbl_id; ?>','<?php echo $typs; ?>')">
	<?php
	}
	?>

 <td><?php echo $i; ?>.</td>	
 <td><?php echo $dtt; ?></td>	
 	<td>
	<?php 
	if($tbl_nm =='exp_journal_expenditure')
	{
		echo $fullname; 
	}
	else
	{
		echo $challan_no; 
	}
	
	?>
	</td>	
 <td><?php echo $refno; ?></td>	
 <td><?php echo $Debit; ?></td>	
 <td><?php echo $Credit; ?></td>			
 <td>	
 <?php 	
 //echo $RunningBalance; 		
 if($amt_type == 'Credit')	
 {		 
   $RunningBalances = $RunningBalance + $ops;	
 }	
else	
 {		
   $RunningBalances = $RunningBalance - $ops;
 }	
 echo $RunningBalances;		
 ?>	
 </td>	
 
 <td>
	<?php 
	if($tbl_nm =='exp_journal_expenditure')
	{
		echo $getprojxx; 
	}
	else
	{
		echo $getproj; 
	}
	
	?>
	</td>
 </tr>	
 
 
 
 
 
	
	
	<?php 
	/*<tr align="center" style="cursor: pointer;" onClick="goDetails('<?php echo $main_tbl_id; ?>','<?php echo $typs; ?>')">	
	<td></td>	
	<td><?php echo $tdsdt; ?></td>	
	<td><?php echo $subtypenm; ?></td>	
	<td><?php echo $challan_no; ?></td>	
	<td><?php echo $tdsamnt; ?></td>	
	<td></td>	
	<td>	
	<?php if($amt_type == 'Credit')	
	{		 
	$RunningBalances = $RunningBalance + $ops;	
	}	
	else	
	{		 
	$RunningBalances = $RunningBalance - $ops;	
	}	
	echo $RunningBalances;	
	?>	
	</td>	
	<td><?php echo $getproj; ?></td>	
	</tr>	
	*/?>
	
	



					
<?php 
$i++;
}
?>	



<b>Opening Balance : </b>
<font color="red">
<b>	
<?php 			
if($amt_type == 'Credit')	
{		 
$op = $prb + $opvalsp;			
}	
else if($amt_type == 'Debit')	
{		 		
if($opvalsp > $prb)		
{			
$op =  $prb - $opvalsp;		
}		
else if($opvalsp < $prb)		
{			
$op =  $opvalsp - $prb;		
}		
//$op =  $prb - $opvalsp;			
}	
else	
{		
$op = 0;	
}		
echo $op;		
if(substr($op,0,1) == '-')	
{		
$v = 'Debit';	
}	
else	
{		
$v = 'Credit';	
}			
?> 
</b>
</font>
&nbsp;&nbsp; 
<b>(<?php echo strtoupper($v); ?> )</b>  				
<div class="row">
           		        
	<div class="col-lg-8" style="text-align:right;">                     
	</div>		
	<div class="col-lg-4" style="text-align:right;margin-bottom:5px;">         
	<span style="float:right;">		
	<button onClick='back()' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>		
	</span>	           
	</div>          <!-- /.col-lg-12 -->        
	</div>               
	</tbody>            
	</table>		
	<script>		
	$(document).ready(function() 
	{		
	$('#vndrtbls').DataTable({searching: false,   		
	pagingType: "full_numbers",		
	stateSave: true		
	});	
    var oTable = $('#vndrtbls').dataTable();
    oTable.fnSort( [ [0,'desc'] ] );	
	});		
	</script>						
	<script>			
	function back()			
	{				
	javascript:history.go(-1);							
	}			
	</script>