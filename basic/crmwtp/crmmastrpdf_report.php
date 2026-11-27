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
    Master Data Report 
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

       

        <title>Masterdata MIS : Suryam Group</title>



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
                        <th>Date</th>
                        <th>Customer Searched</th>
                        <th>No Of Customer Contacted</th>
                        <th>No of Order Completed</th>
                        <th>Quotation Prepared</th>
                        <th>S.O Prepared</th>
                        <th>Order Amount</th>
                        <th>Collect Amount</th>

                    </tr> 

                </thead>

                <tbody>

<?php
 
   $i=1;

                    while($start_date<=$end_date)

                        {
                            $uid = $fetch->unique_id;
                        //print_r($fetch) ;exit();
                            $date=date('Y-m-d',strtotime($start_date));
                           $sqlnm="SELECT x.* FROM crmwtp_enquiry  x where x.status='1' and DATE(x.created_on)='$date' $cond3";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalsearched=mysqli_num_rows($resnm); 

                           $sqlnm="SELECT x.* FROM crmwtp_enquiry x INNER JOIN crmwtp_enquiry_updates y ON x.id=y.enquiry_id where y.status='1' and DATE(y.created_on)='$date' $cond3 group by y.enquiry_id";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalcontacted=mysqli_num_rows($resnm);

                            $sqlnm="SELECT x.* FROM crmwtp_enquiry x where x.status='1' and DATE(x.created_on)='$date' and x.enqry_status='5' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalcompleted=mysqli_num_rows($resnm);

                            $sqlnm="SELECT x.* FROM crmwtp_enquiry x INNER JOIN crmwtp_quotation y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.quote_status='Accepted' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalquotation=mysqli_num_rows($resnm); 

                           $sqlnm="SELECT x.* FROM crmwtp_enquiry x INNER JOIN crmwtp_sales_order y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.so_status='Approved' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalso=mysqli_num_rows($resnm);

                           $sqlnm="SELECT SUM(grnd_totl_amnt) as total_orderamt FROM crmwtp_enquiry x INNER JOIN crmwtp_sales_order y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.so_status='Approved' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $resultso=mysqli_fetch_object($resnm);
                           $orderamot=$resultso->total_orderamt;

                            $sqlnm="SELECT SUM(amnt_val) as total_collamt FROM crmwtp_enquiry x INNER JOIN crmwtp_payment_entry y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $resultso=mysqli_fetch_object($resnm);
                           $collectionamt=$resultso->total_collamt;
?>
                <tr>

                      <td><?php echo $i+$start; ?></td> 
                        <td><?php 
                        $dt=new DateTime($start_date);
                        echo $dt->format('Y-m-d'); ?></td> 

                        <td><?php echo $totalsearched;  ?></td>
                        <td><?php echo $totalcontacted;  ?></td>
                        <td><?php //echo $totalcompleted;  ?></td>
                        <td><?php //echo $totalquotation; ?></td>

                        <td><?php //echo $totalso;  ?></td>
                        <td><?php //echo $orderamot; ?></td>


                        <td><?php //echo $collectionamt; ?></td> 
                </tr>
            <?php
            $tottotalsearched+=$totalsearched;
            $tottotalcontacted+=$totalcontacted;
            $start_date = date ("Y-m-d", strtotime("+1 days", strtotime($start_date)));
             $i++; } ?>
            </tbody>
            <tfoot>
               <tr>
                <td colspan="2">Total</td>
                <td><?php echo $tottotalsearched; ?></td>
                <td><?php echo $tottotalcontacted; ?></td>
                <td colspan="5"></td>
              </tr>
             </tfoot>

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
$mpdf->Output("Masterdatareport".date("Y-m-d").".pdf", 'D');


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