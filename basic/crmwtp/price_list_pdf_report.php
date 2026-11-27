<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('mpdf/mpdf.php');

 ?>
<?php
if (isset($_POST['smtpdf_treport']))
{
        if (isset($_GET['id'])) {
                           
            $pid=$_GET['id'];
             $search='id='.$sid;
          ?>
          <?php
          $cond='';
         
          if(isset($_GET['p_name'])) {
             $p_name=$_GET['p_name'];
          if($p_name!=''){
            $cond.="AND x.model_name like '%$p_name%'";
            $search.='&p_name='.$p_name;
          }
          }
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
    Price list Data Report 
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

       

        <title>Pricelist MIS : Suryam Group</title>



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
                        <td colspan="9"></td>
                        <td colspan="4">Transportation Charge</td>
                        <td colspan="4">FOR RATE ACTUAL PRICE</td>
                        <td colspan="4">OFFER  PRICE- FOR AT SITE</td>
                      </tr>
                      <tr> 
                        <th>#</th>
                        <th>Material</th>
                        <th>Uom</th>
                        <th>Rate</th>
                        <th>Vary By</th>
                        <th>Current rate</th>
                         <th>Offer Rate</th>
                        <th>Offer Hike</th>
                        <th>200 Km</th>
                        <th>400 Km</th>
                        <th>600 Km</th>
                        <th>800 Km</th>

                        <th>200 Km</th>
                        <th>400 Km</th>
                        <th>600 Km</th>
                        <th>800 Km</th>

                        <th>200 Km</th>
                        <th>400 Km</th>
                        <th>600 Km</th>
                        <th>800 Km</th>
                      </tr> 
                    </thead> 
                     <tbody id="product_list">

<?php
 
   $i=1;

           $sql="SELECT x.model_name,x.id as pid,y.*,z.attachment,z.approved_date FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE z.`id` = '$pid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc  ";  
            $result=mysqli_query($con,$sql);
            $i=1;
             while($fetch=mysqli_fetch_object($result))
                          {
                          
?>
                <tr> 
                      <td><?php echo $i; ?>
                      <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                        
                      </td> 
                      <td><?php echo $fetch->model_name; ?></td>
                        
                      </td>
                      <td><?php echo $fetch->uom; ?></td> 
                      <td><?php echo $fetch->rate; ?></td> 
                      <td><?php echo $fetch->vary_by; ?></td> 
                      <td><?php echo @$fetch->crate; ?></td> 
                      <td><?php echo @$fetch->offer_rate; ?></td> 
                      <td><?php echo @$fetch->offer_hike; ?></td> 
                      <td><?php echo @$fetch->transport_1st; ?></td> 
                      <td><?php echo @$fetch->transport_2nd; ?></td> 
                      <td><?php echo @$fetch->transport_3rd; ?></td> 
                      <td><?php echo @$fetch->transport_4th; ?></td> 
                      <td><?php echo @$fetch->for_rate1st_transport; ?></td> 
                      <td><?php echo @$fetch->for_rate2nd_transport; ?></td> 
                      <td><?php echo @$fetch->for_rate3rd_transport; ?></td> 
                      <td><?php echo @$fetch->for_rate4th_transport; ?></td> 
                      <td><?php echo @$fetch->offer_rate1st_transport; ?></td> 
                      <td><?php echo @$fetch->offer_rate2nd_transport; ?></td> 
                      <td><?php echo @$fetch->offer_rate3rd_transport; ?></td> 
                      <td><?php echo @$fetch->offer_rate4th_transport; ?></td>
                  </tr> 
            <?php
             $i++; } ?>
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
$mpdf->Output("Pricelistreport".date("Y-m-d").".pdf", 'D');


//out put in browser below output function
$mpdf->Output();
}

?>