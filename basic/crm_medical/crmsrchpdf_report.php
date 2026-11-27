<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('mpdf/mpdf.php');
 ?>
<?php
if (isset($_POST['smtpdf_treport']))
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
    Searched Report 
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

       

        <title>Searched MIS : Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



    
        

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



</head>
<body>
    <div class="panel-body" id="divtopdf">

         <div class="table-responsive">

            <table class="table table-responsive" >

                <thead> 

                    <tr> 

                        <th>#</th>
                        <th>Date</th>
                        <th>Searched By</th>
                        <th>Customer Name</th>
                        <th>Contact Person</th>
                        <th>Number</th>
                        <th>State</th>
                        <th>District</th>
                        <th>Segment</th>
                        <!-- <th>Product</th> -->
                        <th>Stage</th>
                        <th>Source</th>

                    </tr> 

                </thead>

                <tbody>

<?php
 $result = mysqli_query($con,"SELECT x.* FROM `crmmed_enquiry` x $prdsrch $cond2 $groupby ORDER BY x.`id` DESC ");
 $total_results = mysqli_num_rows($result);
   $i=1;

                    while($fetch=mysqli_fetch_object($result))

                        {
                            $uid = $fetch->unique_id;
                        //print_r($fetch) ;exit();
                            $produts='';
                            $subproduts='';
                            $sql_prd="SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme`,a.`model_name`,a.`price`  FROM `crmmed_enquiry_prdcts` x,`crmmed_prdct_ctg` y,`crmmed_subprdct` z,`crmmed_product_details` a WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`=z.`id` AND x.`model_id`=a.`id` AND x.`unique_id`=".$uid." AND x.`status`='1' group by x.`prdct_id` ";
                            $res_prd = mysqli_query($con, $sql_prd);
                            while($fetch_prd = mysqli_fetch_object($res_prd)) {
                                $produts.=$fetch_prd->prdct_name.'<br>';
                                $subproduts.=$fetch_prd->sub_prdct_nme.'<br>';
                            }
?>
                <tr>

                    <td><?php echo $i; ?></td> 
                    <td><?php 
                    $dt=new DateTime($fetch->created_on);
                    echo $dt->format('Y-m-d'); ?></td> 

                    <td><?php echo getUserName($con,$fetch->createdby_id);  ?></td>
                    <td><?php echo $fetch->com_name;  ?></td>
                    <td><?php echo $fetch->custmr_name;  ?></td>
                    <td><?php echo $fetch->mob_no; ?></td>

                    <td><?php echo getStateName($con,$fetch->state_id);  ?></td>
                    <td><?php echo getDistName($con,$fetch->district_id); ?></td>


                    <td><?php echo $produts; ?></td> 

                    <!-- <td> <?php //echo $subproduts; ?></td> -->
                    <td> <?php echo $fetch->sls_stg; ?></td>
                    <td> <?php echo $fetch->portal_name; ?></td>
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
$mpdf->Output("Searchedreport".date("Y-m-d").".pdf", 'D');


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
?>

