<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtdown_treport']))
{
	 $cond='';
    $cond2='';
    $search ='';
    if($_REQUEST['empid']){
        $empid=$_REQUEST['empid'];
        if($empid=='ALL'){
            $cond='';
            $cond2="WHERE x.status='1'  ";
            $cond3=" ";
            $search='&empid='.$empid; 
        }else{
           $cond="AND x.createdby_id='$empid' ";
            $cond2="WHERE x.status='1' and  x.createdby_id='$empid' ";
            $cond3=" and  x.createdby_id='$empid' ";
            $search='&empid='.$empid; 
        }
        
    }else{
        $id = $_SESSION['ERP_SESS_ID'];
        $cond="AND x.`createdby_id`=".$id;
        $cond2="WHERE x.status='1' and x.`createdby_id`=".$id;
        $cond3=" and  x.createdby_id='$empid' ";
        $search ='';
    }
    if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
    {
        $start_date=$_REQUEST['from_date'];
        $end_date=$_REQUEST['to_date'];
      /*  if($_REQUEST['colname']=='date'){
            $cond.=" ";
            $cond2.="  ";
        }else{*/
            $cond.=" and DATE(x.`created_on`) between '$start_date' and '$end_date' ";
            $cond2.=" and DATE(x.`created_on`) between '$start_date' and '$end_date' ";
        //}
        
        $search.='&from_date='.$start_date.'&to_date='.$end_date;
    }
$filename = "crmmed_masterdata_report_sheet.csv";

$file = fopen($filename,"w");


    $lineData = array("DATE","CUSTOMER SEARCHED","NO OF CUSTOMER CONTACTED","NO OF ORDER COMPLETED","QUOTATION PREPARED","S.O PREPARED","ORDER AMOUNT","COLLECTION AMOUNT");
    fputcsv($file,$lineData);


$enqryqry = mysqli_query($con,"SELECT x.* FROM `crmmed_enquiry` x $cond2 group by DATE(x.`created_on`) ORDER BY x.`id` DESC      ");

while($start_date<=$end_date){ 

$dt=new DateTime($start_date);
 $created_on =  $dt->format('Y-m-d');
 $date=date('Y-m-d',strtotime($start_date));
    $sqlnm="SELECT x.* FROM crmmed_enquiry  x where x.status='1' and DATE(x.created_on)='$date' $cond3";
    $resnm=mysqli_query($con,$sqlnm);
    $totalsearched=mysqli_num_rows($resnm); 

    $sqlnm="SELECT x.* FROM crmmed_enquiry x INNER JOIN crmmed_enquiry_updates y ON x.id=y.enquiry_id where y.status='1' and DATE(y.created_on)='$date' $cond3 group by y.enquiry_id";
    $resnm=mysqli_query($con,$sqlnm);
    $totalcontacted=mysqli_num_rows($resnm);

    $sqlnm="SELECT x.* FROM crmmed_enquiry x where x.status='1' and DATE(x.created_on)='$date' and x.enqry_status='5' $cond3 ";
    $resnm=mysqli_query($con,$sqlnm);
    $totalcompleted=mysqli_num_rows($resnm);

    $sqlnm="SELECT x.* FROM crmmed_enquiry x INNER JOIN crmmed_quotation y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.quote_status='Accepted' $cond3 ";
    $resnm=mysqli_query($con,$sqlnm);
    $totalquotation=mysqli_num_rows($resnm); 

    $sqlnm="SELECT x.* FROM crmmed_enquiry x INNER JOIN crmmed_sales_order y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.so_status='Approved' $cond3 ";
    $resnm=mysqli_query($con,$sqlnm);
    $totalso=mysqli_num_rows($resnm);

    $sqlnm="SELECT SUM(grnd_totl_amnt) as total_orderamt FROM crmmed_enquiry x INNER JOIN crmmed_sales_order y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.so_status='Approved' $cond3 ";
    $resnm=mysqli_query($con,$sqlnm);
    $resultso=mysqli_fetch_object($resnm);
    $orderamot=$resultso->total_orderamt;

    $sqlnm="SELECT SUM(amnt_val) as total_collamt FROM crmmed_enquiry x INNER JOIN crmmed_payment_entry y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' $cond3 ";
    $resnm=mysqli_query($con,$sqlnm);
    $resultso=mysqli_fetch_object($resnm);
    $collectionamt=$resultso->total_collamt;
    //Total sum
    $tottotalsearched+=$totalsearched;
    $tottotalcontacted+=$totalcontacted;



	
$lineData = array($created_on,$totalsearched,$totalcontacted);//,$totalcompleted,$totalquotation,$totalso,$orderamot,$collectionamt
fputcsv($file,$lineData);


unset($hold_datas); // Emptying an Array before start a new loop.
unset($hold_datas2); // Emptying an Array before start a new loop.
$start_date = date ("Y-m-d", strtotime("+1 days", strtotime($start_date)));
}
$lineData = array('',$tottotalsearched,$tottotalcontacted);//,$totalcompleted,$totalquotation,$totalso,$orderamot,$collectionamt
fputcsv($file,$lineData);

fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
										
} 
function getStateName($con,$stateid)
    {
        $sql="Select * from `crmwtp_state`  WHERE `status`='1' and  `id`=".$stateid;
        $res = mysqli_query($con , $sql);
        $row=mysqli_fetch_object($res);
        return $row->sname;
     
    }
    function getDistName($con,$distid)
    {
        $sql="Select * from `crmwtp_district`  WHERE `status`='1' and  `id`=".$distid;
        $res = mysqli_query($con , $sql);
        $row=mysqli_fetch_object($res);
        return $row->distname;
     
    }
    function getUserName($con,$cretdid)
    {
        $sql="Select * from `mstr_emp`  WHERE `status`='1' and  `id`=".$cretdid;
        $res = mysqli_query($con , $sql);
        $row=mysqli_fetch_object($res);
        return $row->fullname;
     
    }
?>