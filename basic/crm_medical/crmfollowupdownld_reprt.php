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
            $search='&empid='.$empid; 
        }else{
           $cond="AND x.createdby_id='$empid' ";
            $cond2="WHERE x.status='1' and  x.createdby_id='$empid' ";
            $search='&empid='.$empid; 
        }
        
    }else{
        $id = $_SESSION['ERP_SESS_ID'];
        $cond="AND x.`createdby_id`=".$id;
        $cond2="WHERE x.status='1' and x.`createdby_id`=".$id;
        $search ='';
    }
    if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
    {

        $start_date=$_REQUEST['from_date'];
        $end_date=$_REQUEST['to_date'];
        $p_name=$_REQUEST['p_name'];
        if($p_name=='followup')
          {
           $cond.=" and DATE(z.`created_on`) between '$start_date' and '$end_date' ";
              $cond2.=" and DATE(z.`created_on`) between '$start_date' and '$end_date' "; 
          }
          else{
            
              $cond.=" and z.`new_follow_date` between '$start_date' and '$end_date' ";
            $cond2.=" and z.`new_follow_date` between '$start_date' and '$end_date' ";
          }
           
        
        $search.='&from_date='.$start_date.'&to_date='.$end_date;
    }
     if($_REQUEST['colname']!='' and $_REQUEST['p_name']!='')
    {
        $colname=$_REQUEST['colname'];
        $p_name=$_REQUEST['p_name'];
       
        if($colname=='status'){
            $filed='x.enqry_status';
        }
          if($colname=='product'){
            $filed='y.prdct_id';
        }
        if($colname=='product_category'){
            $filed='y.sub_prdct_id';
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
       

        if($p_name=='ALL')
        {
             $cond.=" ";
             $cond2.=" ";
        }
        else if($p_name=='TODAY'){
            $dte  = date('Y-m-d');
             $cond.="   AND x.`follow_date`='$dte' ";
             $cond2.="  AND x.`follow_date`='$dte'";
        }
        else if($p_name=='follwupsc'){
            $dte  = date('Y-m-d');
             $cond.=" ";
             $cond2.=" ";
        }
        else if($p_name=='notfollwup'){
            $dte  = date('Y-m-d');
            // $cond.="  AND y.`delay_time` > '0' ";
             //$cond2.="  AND y.`delay_time` > '0' ";
             $cond.="  AND   x.`follow_date`<'$dte'  and x.enqry_status IN (1,2,3,6)";
             $cond2.="  AND  x.`follow_date`<'$dte' and x.enqry_status IN (1,2,3,6)";
        }
        else if($p_name=='followup'){
            $dte  = date('Y-m-d');
             $cond.="  AND DATE(z.`created_on`)<=  DATE(x.`enqry_follwup_dt`) ";
             $cond2.=" AND DATE(z.`created_on`)<=  DATE(x.`enqry_follwup_dt`)";
             

        }
        else{
             $cond.=" and $filed= '$p_name'";
             $cond2.=" and $filed= '$p_name'"; 
        }
        
        $search.='&colname='.$colname.'&p_name='.$p_name;
    }
$filename = "crmmed_followup_report_sheet.csv";

$file = fopen($filename,"w");
 if($p_name=='followup'){ $date="Followup Date";  }else{ $date="Schedule Date";  } 

    $lineData = array($date,"FOLLOWUP BY","CUSTOMER NAME","CONTACT PERSON","NUMBER","EMAIL","STATE","DIST","SEGMENT","STAGE","ENQUIRY STATUS","ADDRESS","FEEDBACK");
    fputcsv($file,$lineData);

/*if($p_name=='notfollwup'){
$enqryqry = mysqli_query($con,"SELECT x.*,z.new_follow_date FROM `crmmed_enquiry` x  INNER JOIN crmmed_enquiry_updates z ON z.enquiry_id=x.id INNER JOIN crmmed_enquiry_delays y ON z.enquiry_id=y.enquiry_id $cond2 group by z.`enquiry_id` ORDER BY z.`id` DESC  ");
                }
                else{*/
$enqryqry = mysqli_query($con,"SELECT x.*,z.new_follow_date FROM `crmmed_enquiry` x INNER JOIN crmmed_enquiry_updates z ON z.enquiry_id=x.id LEFT JOIN crmmed_enquiry_prdcts y ON x.unique_id=y.unique_id $cond2 group by z.`enquiry_id` ORDER BY x.`follow_date` DESC  ");
//}

while($fetch = mysqli_fetch_object($enqryqry)){ 

$cond4='';
   if($start_date!='' and $end_date!='')
   {
    $cond4=" and DATE(created_on)  between '$start_date' and '$end_date' ";
   }
$result3 = mysqli_query($con, "SELECT * FROM `crmmed_enquiry_updates` WHERE `status` = '1' AND `enquiry_id` =". $fetch->id." $cond4  ORDER BY `id` DESC LIMIT 1");
$fetch3=mysqli_fetch_object($result3);

$fullname     = getUserName($con,$fetch->createdby_id); 
$custmr_name  = $fetch->com_name; 
$contactp_name  = $fetch->custmr_name; 
$mob_no = $fetch->mob_no;
if($p_name=='followup'){
  $dt=new DateTime($fetch3->created_on);
}
else{
  $dt=new DateTime($fetch->follow_date);
}
 $created_on =  $dt->format('Y-m-d');

 $state= getStateName($con,$fetch->state_id);
 $dist= getDistName($con,$fetch->district_id);
 $sls_stg=$fetch->sls_stg;
 $portal_name=$fetch->portal_name;
 $email=$fetch->email_id;
 $enquiry_status=getStatus($con,$fetch->enqry_status);

 $feed_qry = mysqli_query($con,"SELECT * FROM `crmmed_enquiry_updates`  WHERE `enquiry_id` = ".$fetch->id." order by id desc LIMIT 1"); 
                                if(mysqli_num_rows($feed_qry) > 0)
                                            {
                                        $l = 1;
                                        $hold_fd=[];
                                        while($fdbck = mysqli_fetch_object($feed_qry))
                                                {                                           
                                                
                                                $hold_fd[] = '('.$l.') '.$fdbck->follow_msg;
                                                
                                                $l++;
                                                } 
                                                $feedback = implode("  ", $hold_fd);

                                            } else { $feedback = "";}

  

$ftch_qry = mysqli_query($con,"SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme`,a.`model_name`,a.`price`  FROM `crmmed_enquiry_prdcts` x,`crmmed_prdct_ctg` y,`crmmed_subprdct` z,`crmmed_product_details` a WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`=z.`id` AND x.`model_id`=a.`id` AND x.`unique_id`=".$fetch->unique_id." AND x.`status`='1' group by x.`prdct_id`"); //SELECT x.*,y.`model_name` FROM `crmmed_enquiry_prdcts` x,`crmmed_product_details` y WHERE x.`model_id`=y.`id`  AND x.`unique_id` = ".$fetch->unique_id ." GROUP BY x.`unique_id` 
										$k = 1;
										while($ftch_dtls = mysqli_fetch_object($ftch_qry))
												{											
												
												$hold_datas[] = '('.$k.') '.$ftch_dtls->prdct_name;
												$hold_datas2[] = '('.$k.') '.$ftch_dtls->sub_prdct_nme;
												
												$k++;
												} 
$product = implode("  ", $hold_datas);
$subproduct = implode("  ", $hold_datas2);


	
$lineData = array($created_on,$fullname,$custmr_name,$contactp_name,$mob_no,$email,$state,$dist,$product,$sls_stg,$enquiry_status,$fetch->ship_address,$feedback );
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
    function getStatus($con,$status)
        {
            $sql="Select * from `mstr_status`  WHERE `status`='1' and  `id`=".$status;
            $res = mysqli_query($con , $sql);
            $row=mysqli_fetch_object($res);
            return $row->sname;
         
        }
?>