<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('mpdf/mpdf.php');

 ?>
<?php
if (isset($_POST['smtpdf_treport']))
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
             $cond.="  AND   x.`follow_date`<'$dte'  and x.enqry_status IN (1,2,3,6)";
             $cond2.="  AND  x.`follow_date`<'$dte' and x.enqry_status IN (1,2,3,6)";
            /* $cond.="  AND y.`delay_time` > '0' ";
             $cond2.="  AND y.`delay_time` > '0' ";*/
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

$mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Followup Report 
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();

?>
<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title>Followup MIS : Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->

        

         <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="images/favicon.png" />



        <style>

            label{

                text-align: center;

            }

            .glyphicon{

                line-height: 0 !important;

            }

        </style>

<!-- DATETIMEPICKER CDNs -->

    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<!-- DATETIMEPICKER CDNs -->

        

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->   





<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
</head>
<body onload="window.print();">
    <div class="panel-body">

         <div class="table-responsive">

            <table class="table table-striped">

                <thead> 

                    <tr> 

                         <th>#</th>
                        <th><?php if($p_name=='followup'){ ?> Followup Date <?php }else{ ?> Schedule Date <?php } ?></th>
                        <th>Followup By</th>
                        <th>Customer Name</th>
                        <th>Contact Person</th>
                        <th>Number</th>
                        <th>Email</th>
                        <th>State</th>
                        <th>District</th>
                        <th>Segment</th>
                        <!-- <th>Product</th> -->
                        <th>Stage</th>
                        <!-- <th>Source</th> -->
                        <th>Enquiry Status</th>
                        <!-- <th>Enquiry Status</th> -->

                    </tr> 

                </thead>

                <tbody>

<?php
/*if($p_name=='notfollwup'){
  $result = mysqli_query($con,"SELECT x.*,z.new_follow_date FROM `crmwtp_enquiry` x  INNER JOIN crmwtp_enquiry_updates z ON z.enquiry_id=x.id INNER JOIN crmwtp_enquiry_delays y ON z.enquiry_id=y.enquiry_id $cond2 group by z.`enquiry_id` ORDER BY z.`id` DESC  ");
}
else{*/
$result = mysqli_query($con,"SELECT x.* FROM `crmwtp_enquiry` x  INNER JOIN crmwtp_enquiry_updates z ON z.enquiry_id=x.id LEFT JOIN crmwtp_enquiry_prdcts y ON x.unique_id=y.unique_id $cond2 group by z.`enquiry_id` ORDER BY x.`follow_date` DESC  ");
//}

 $total_results = mysqli_num_rows($result);
   $i=1;

                    while($fetch=mysqli_fetch_object($result))

                        {
                            $cond4='';
                           if($start_date!='' and $end_date!='')
                           {
                            $cond4=" and DATE(created_on)  between '$start_date' and '$end_date' ";
                           }
                    $result3 = mysqli_query($con, "SELECT * FROM `crmwtp_enquiry_updates` WHERE `status` = '1' AND `enquiry_id` =". $fetch->id." $cond4  ORDER BY `id` DESC LIMIT 1");
                    $fetch3=mysqli_fetch_object($result3); 
                            $uid = $fetch->unique_id;
                        //print_r($fetch) ;exit();
                            $produts='';
                            $subproduts='';
                             $sql_prd="SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme`,a.`model_name`,a.`price`  FROM `crmwtp_enquiry_prdcts` x,`crmwtp_prdct_ctg` y,`crmwtp_subprdct` z,`crmwtp_product_details` a WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`=z.`id` AND x.`model_id`=a.`id` AND x.`unique_id`=".$uid." AND x.`status`='1' group by x.`prdct_id` ";
                            $res_prd = mysqli_query($con, $sql_prd);
                            while($fetch_prd = mysqli_fetch_object($res_prd)) {
                                $produts.=$fetch_prd->prdct_name.'<br>';
                                $subproduts.=$fetch_prd->sub_prdct_nme.'<br>';
                            }
?>
                <tr>

                     <td><?php echo $i+$start; ?></td> 
                    <td><?php 
                    if($p_name=='followup'){
                          $dt=new DateTime($fetch3->created_on);
                        }
                        else{
                          $dt=new DateTime($fetch->follow_date);
                        }
                    echo $dt->format('Y-m-d'); ?></td> 

                    <td><?php echo getUserName($con,$fetch->createdby_id);  ?></td>
                    <td><?php echo $fetch->com_name;  ?></td>
                    <td><?php echo $fetch->custmr_name;  ?></td>
                    <td><?php echo $fetch->mob_no; ?></td>
                    <td><?php echo $fetch->email_id; ?></td>

                    <td><?php echo getStateName($con,$fetch->state_id);  ?></td>
                    <td><?php echo getDistName($con,$fetch->district_id); ?></td>


                    <td><?php echo $produts; ?></td> 

                    <!-- <td> <?php //echo $subproduts; ?></td> -->
                    <td> <?php echo $fetch->sls_stg; ?></td>
                    <!-- <td> <?php //echo $fetch->portal_name; ?></td> -->
                     <td> <?php echo getStatus($con,$fetch->enqry_status); ?></td>
                </tr>
            <?php $i++; } ?>
            </tbody>

         </table>
     </div>
 </div>
 </body>

</html>
<?php
$content = ob_get_contents();

ob_end_clean();
//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);


//save the file put which location you need folder/filname
$mpdf->Output("Followupreport".date("Y-m-d").".pdf", 'D');


//out put in browser below output function
$mpdf->Output();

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