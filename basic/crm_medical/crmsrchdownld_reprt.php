<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtdown_treport']))
{
	$cond2='';
    $prdsrch='';
    $groupby='';
	$empid=$_REQUEST['empid'];
    if($empid=='ALL'){
        $cond2="WHERE x.status='1'  ";
    }else{
        $cond2="WHERE x.status='1' and  x.createdby_id='$empid' ";
    }
 if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
    {
        $start_date=$_REQUEST['from_date'];
        $end_date=$_REQUEST['to_date'];
        $cond2.=" and DATE(x.`created_on`) between '$start_date' and '$end_date' ";
        
    }
    if($_REQUEST['colname']!='' and $_REQUEST['p_name']!='')
    {
        $colname=$_REQUEST['colname'];
        $p_name=$_REQUEST['p_name'];
        if($colname=='product'){
            $filed='y.prdct_id';
            $prdsrch="INNER JOIN crmmed_enquiry_prdcts y ON x.unique_id=y.unique_id";
            $groupby="group by y.`unique_id`";
        }
        if($colname=='product_category'){
            $filed='y.sub_prdct_id';
            $prdsrch="INNER JOIN crmmed_enquiry_prdcts y ON x.unique_id=y.unique_id";
             $groupby="group by y.`unique_id`";
        }
        if($colname=='stage'){
            $filed='x.sls_stg';
        }
        if($colname=='state'){
            $filed='x.state_id';
        }
        if($colname=='dist'){
            $filed='x.district_id';
        }
        if($colname=='date'){
            $filed='DATE(x.created_on)';
        }
        if($colname=='source'){
            $filed='x.portal_name';
        }

        $cond2.=" and $filed= '$p_name'";
    }
$filename = "crmmed_searched_report_sheet.csv";

$file = fopen($filename,"w");


    $lineData = array("DATE","SEARCHED BY","CUSTOMER NAME","CONTACT PERSON","NUMBER","STATE","DIST","SEGMENT","STAGE","SOURCE");
    fputcsv($file,$lineData);


$enqryqry = mysqli_query($con,"SELECT x.* FROM `crmmed_enquiry` x $prdsrch $cond2 $groupby ORDER BY x.`id` DESC ");

while($fetch = mysqli_fetch_object($enqryqry)){ 

$fullname     = getUserName($con,$fetch->createdby_id); 
$custmr_name  = $fetch->com_name; 
$contactp_name  = $fetch->custmr_name; 
$mob_no = $fetch->mob_no;
 $dt=new DateTime($fetch->created_on);
 $created_on =  $dt->format('Y-m-d');

 $state= getStateName($con,$fetch->state_id);
 $dist= getDistName($con,$fetch->district_id);
 $sls_stg=$fetch->sls_stg;
 $portal_name=$fetch->portal_name;

$ftch_qry = mysqli_query($con,"SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme`,a.`model_name`,a.`price`  FROM `crmmed_enquiry_prdcts` x,`crmmed_prdct_ctg` y,`crmmed_subprdct` z,`crmmed_product_details` a WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`=z.`id` AND x.`model_id`=a.`id` AND x.`unique_id`=".$fetch->unique_id." AND x.`status`='1' group by x.`unique_id`"); //SELECT x.*,y.`model_name` FROM `crmmed_enquiry_prdcts` x,`crmmed_product_details` y WHERE x.`model_id`=y.`id`  AND x.`unique_id` = ".$fetch->unique_id ." GROUP BY x.`unique_id` 
										$k = 1;
										while($ftch_dtls = mysqli_fetch_object($ftch_qry))
												{											
												
												$hold_datas[] = '('.$k.') '.$ftch_dtls->prdct_name;
												$hold_datas2[] = '('.$k.') '.$ftch_dtls->sub_prdct_nme;
												
												$k++;
												} 
$product = implode("  ", $hold_datas);
$subproduct = implode("  ", $hold_datas2);


	
$lineData = array($created_on,$fullname,$custmr_name,$contactp_name,$mob_no,$state,$dist,$product,$sls_stg,$portal_name );
fputcsv($file,$lineData);


unset($hold_datas); // Emptying an Array before start a new loop.
unset($hold_datas2); // Emptying an Array before start a new loop.
	
}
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