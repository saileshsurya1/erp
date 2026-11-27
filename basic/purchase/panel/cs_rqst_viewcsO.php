<?php require_once('../../auth.php'); ?>



<?php require_once('../../config.php'); ?>



<?php



if(isset($_POST['cssbmt'])){





$prjct_id = $_POST['prjct_id'];

//$req_no = $_POST['req_no'];

//$req_date = $_POST['req_date'];

$rfq_no = $_POST['rfq_no'];

$rfq_date = $_POST['rfq_date'];

$quote_no = $_POST['quote_no']; 

$dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);

$prsnid = $_SESSION['ERP_SESS_ID'];

$dt = date('Y-m-d');

$created_on = date('Y-m-d H:i:s');

//$unqe_id = date('Ymdhis');

$selqry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE `status`='1' AND `rfq_no`=".$rfq_no);

$count_cs = mysqli_num_rows($selqry);



if($count_cs <= 0 ){



//$insqry = mysqli_query($con,"INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`, `req_date`, `rfq_no`, `rfq_date`, `created_on`, `status`,`apprval_flag`,`raised_by_id`,`apprvl_flag_dt`) VALUES ('$prjct_id', '$req_no', '$req_date', '$rfq_no', '$rfq_date', '$created_on', '1','1','$prsnid','$dt') ");

$insqry = mysqli_query($con,"INSERT INTO `prj_cs_approval`( `prjct_id`, `rfq_no`, `rfq_date`, `created_on`, `status`,`apprval_flag`,`raised_by_id`,`apprvl_flag_dt`) VALUES ('$prjct_id', '$rfq_no', '$rfq_date', '$created_on', '1','1','$prsnid','$dt') ");

} else {

$last_id_qry = mysqli_query($con,"SELECT `rechecked_flag`,`apprval_flag` FROM `prj_cs_approval` WHERE `rfq_no`='$rfq_no' order by `id` DESC limit 1");

$count = mysqli_num_rows($last_id_qry);               

               if($count >= 1) {

              $get_last_id = mysqli_fetch_object($last_id_qry);

              $req_auto_id = $get_last_id->apprval_flag+1;

              $req_auto_id_msg = $get_last_id->rechecked_flag;

              $insdt = 0;

              if($req_auto_id_msg == 1 ){ $insdt = 1;

              $insqry = mysqli_query($con,"UPDATE `prj_cs_approval` SET `rechecked_flag` = '0', `apprval_flag` = '$req_auto_id',`apprvl_flag_dt`='$dt' WHERE `rfq_no`='$rfq_no' ");}

                }

if(($get_last_id->apprval_flag == 1 && ($_SESSION['ERP_SESS_ID'] == 82)) || ($get_last_id->apprval_flag == 2 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID']==541 || $_SESSION['ERP_SESS_ID'] == 6 )) || ($get_last_id->apprval_flag == 3 && ($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] == 12))) {



$insqry = mysqli_query($con,"UPDATE `prj_cs_approval` SET `rechecked_flag` = '0', `apprval_flag` = '$req_auto_id',`apprvl_flag_dt`='$dt' WHERE `rfq_no`='$rfq_no' ");

}

}

if($insqry){



    $selmsg = mysqli_query($con,"SELECT * FROM `prj_cs_approval_msg` WHERE `status`='1' AND `rfq_no`=".$rfq_no);

$cnt = mysqli_num_rows($selmsg);

 if($cnt <= 0){



$msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`) VALUES ('$rfq_no','$quote_no','1','$dtls_msg','$prsnid','$dt','$created_on','1')");

}



else {



    $last_st = mysqli_query($con,"SELECT `cs_status` FROM `prj_cs_approval_msg` WHERE `rfq_no`='$rfq_no' order by `id` DESC limit 1");

$count_st = mysqli_num_rows($last_st);

               

               if($count_st >= 1) {

              $get_last_st = mysqli_fetch_object($last_st);

              $req_auto_st = $get_last_st->cs_status+1;

              if($insdt==1){ $req_auto_st = 1;}

              }

$msg_ins = mysqli_query($con,"INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`) VALUES ('$rfq_no','$quote_no','$req_auto_st','$dtls_msg','$prsnid','$dt','$created_on','1')");

}

$last_id = mysqli_insert_id($con);

}

if($insqry){

include_once('tlgrm_cs_aprvl_ntfcn.php'); 

    $msg = "CS Approved Successfully.";

     echo '<script type="text/javascript">window.history.go(-2)</script>';

exit();

      //header("location:comparison_statement_rqst.php?msg=".$msg);



}else{



    $msg= "CS Already Approved.";

}

}







 ?>





<?php

if(isset($_POST['cnclcs'])){

$prjct_id = $_POST['prjct_id'];

//$req_no = $_POST['req_no'];

//$req_date = $_POST['req_date'];

$rfq_no = $_POST['rfq_no'];

$rfq_date = $_POST['rfq_date'];

$quote_no = $_POST['quote_no']; 

$dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);

$prsnid = $_SESSION['ERP_SESS_ID'];

$dt = date('Y-m-d');

$created_on = date('Y-m-d H:i:s');

//$unqe_id = date('Ymdhis');

$selqry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE `status`='1' AND `rfq_no`=".$rfq_no);

$count_cs = mysqli_num_rows($selqry);



if($count_cs <= 0 ){



//$insqry = mysqli_query($con,"INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`, `req_date`, `rfq_no`, `rfq_date`, `canceled_flag`,`canceled_dt`,`canceled_resn`,`canceled_by`,`created_on`, `status`) VALUES ('$prjct_id', '$req_no', '$req_date', '$rfq_no', '$rfq_date','1','$dt','$dtls_msg','$prsnid','$created_on', '1') ");

$insqry = mysqli_query($con,"INSERT INTO `prj_cs_approval`( `prjct_id`, `rfq_no`, `rfq_date`, `canceled_flag`,`canceled_dt`,`canceled_resn`,`canceled_by`,`created_on`, `status`) VALUES ('$prjct_id', '$rfq_no', '$rfq_date','1','$dt','$dtls_msg','$prsnid','$created_on', '1') ");

} else {





$insqry = mysqli_query($con,"UPDATE `prj_cs_approval` SET `canceled_flag` = '1',`canceled_dt`='$dt',`canceled_resn`='$dtls_msg',`canceled_by`='$prsnid' WHERE `rfq_no`='$rfq_no' ");

}



if($insqry){

include_once('tlgrm_cs_cncl_ntfcn.php'); 

    $msg = "CS Canceled Successfully.";

echo '<script type="text/javascript">window.history.go(-2)</script>';

exit();

     // header("location:comparison_statement_rqst.php?msg=".$msg);

}





} 

?>

<?php

if(isset($_POST['rechkcs'])){

$prjct_id = $_POST['prjct_id'];

//$req_no = $_POST['req_no'];

//$req_date = $_POST['req_date'];

$rfq_no = $_POST['rfq_no'];

$rfq_date = $_POST['rfq_date'];

$quote_no = $_POST['quote_no']; 

$dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);

$prsnid = $_SESSION['ERP_SESS_ID'];

$dt = date('Y-m-d');

$created_on = date('Y-m-d H:i:s');

//$unqe_id = date('Ymdhis');

$selqry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE `status`='1' AND `rfq_no`=".$rfq_no);

$count_cs = mysqli_num_rows($selqry);



if($count_cs <= 0 ){



//$insqry = mysqli_query($con,"INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`, `req_date`, `rfq_no`, `rfq_date`, `rechecked_flag`,`created_on`, `status`) VALUES ('$prjct_id', '$req_no', '$req_date', '$rfq_no', '$rfq_date','1','$created_on', '1') ");

$insqry = mysqli_query($con,"INSERT INTO `prj_cs_approval`( `prjct_id`, `rfq_no`, `rfq_date`, `rechecked_flag`,`created_on`, `status`) VALUES ('$prjct_id', ''$rfq_no', '$rfq_date','1','$created_on', '1') ");

} else {





$insqry = mysqli_query($con,"UPDATE `prj_cs_approval` SET `rechecked_flag` = '1', `apprval_flag` = '0' WHERE `rfq_no`='$rfq_no' ");

}



if($insqry){

$new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = $rfq_no AND status='1' ");

$fetchmX = mysqli_fetch_object($new);

$quote_no = $fetchmX->quote_no;



    

$msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`) VALUES ('$rfq_no','$quote_no','5','$dtls_msg','$prsnid','$dt','$created_on','1')");







    $msg = "CS is sent for rechecking Successfully.";



      //header("location:all_comparison_statement.php?msg=".$msg);

    echo '<script type="text/javascript">window.history.go(-2)</script>';

    exit();

}





} ?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Quotation Details: Suryam Group</title>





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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

    

     <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

    

    <link rel="shortcut icon" href="images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->



<style>table > tbody > tr.no-border > td, table > tbody > tr.no-border > th { border:0}</style>



<script>

$(document).ready(function() { 

  startclock ();

})



</script>

    </head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >

               

         <?php require_once('../../header.php'); // include Header Portion ?>

               

         <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

         <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Quotatiton Details</h4>





<span style="float:right;">

    

    <a href="comparison_statement_rqst.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>

    </span> 

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

  

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

    

 <fieldset>

        <legend>Quotation Details</legend>



        <!-- Nav tabs -->

<form name="form" method="POST" class="forms-sample">





        



<?php



    $reid = $_GET['rfq_no'];

$prjid = $_GET['prj_id'];

        $newpp = mysqli_query($con, "SELECT x.*,y.`pname`,z.`created_on` as rfq_dt, a.`prj_type` as ptype FROM `prj_cs_quotation` x,`prj_project` y,`prj_rfq` z, `mstr_rate_rqst_type` a WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`='$reid' AND x.`rfq_no`=z.`rfq_no` ORDER BY x.`total_sum_all` ASC");

        $fets = mysqli_fetch_object($newpp);



 ?>





 <div class="col-lg-12">

		  <div class="col-lg-3">

            <label for="prj">Project Type: </label>

            <span><?php echo $fets->ptype; ?></span>            

          </div>

          <div class="col-lg-3">

            <label for="prj">Project Name: </label>

            <span><?php echo $fets->pname; ?></span>

            <input type="hidden" name="prjct_id" id="prjct_id" value="<?php echo $fets->prj_id; ?>">

          </div>



        </div>



        <div class="col-lg-12" style="margin-bottom: 20px;margin-top: 20px;">





          

          <div class="col-lg-3">

            <label for="req">RFQ No</label>

            <span><?php echo $fets->rfq_no; ?></span>

             <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fets->rfq_no; ?>">

          </div>

          <div class="col-lg-3">

            <label for="req">RFQ Date</label>

            <span><?php echo $fets->rfq_dt; ?></span>

            <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fets->rfq_dt; ?>">

          </div>

                         <!--<div class="col-lg-3">

            

            

            <input type="hidden" name="req_no" id="req_no" value="">

          </div>

          <div class="col-lg-3">

           

           

            <input type="hidden" name="req_date" id="req_date" value="">

          </div>-->

        </div>  

 <!--<div class="col-lg-12" style="margin-bottom: 20px;margin-top: 20px;">



               <span style="float: right;">

                <a href="rfq_quote_mnl.php?rfq_no=<?php echo $reid; ?>" class="btn btn-xs btn-warning" ><b style="color:black;">ADD SUPPLIER</b></a>

            </span>

</div>-->

<?php 

 

 $arrSupAmnt = array();

 $arrSupgst = array();

 $arrSupSum = array();



 $new6 = mysqli_query($con, "SELECT y.`material_id` FROM `prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid ");

       $j = 0;

                    while($fetchml4 = mysqli_fetch_object($new6)){



                         $new7= mysqli_query($con, "SELECT x.`amount`, x.`gst_amount` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y. `rfq_no` = $reid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND x.`rate` <> 0 AND x.`matid`= ".$fetchml4->material_id."  ORDER BY y.`total_sum_all` ASC");

                        

 $arrRate[$j] = array();

 $arrGST[$j] = array();

 while($fetchmX5 = mysqli_fetch_object($new7)){

     

     $arrRate[$j][] = $fetchmX5->amount;

     $arrGST[$j][] = $fetchmX5->gst_amount;

     

     

                    } 



                $j++;    }

                

                                                            



        

                     

        

 



                    

     $new5 = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

     $k = 0; $data = array();

                    while($fetchmX3 = mysqli_fetch_object($new5)){ 



                    $arrSupAmnt[] = $fetchmX3->total_sum_amount;

                    $arrSupgst[] = $fetchmX3->total_sum_gst;

                    $arrSupSum[] = $fetchmX3->total_sum_all; 

$new8 = mysqli_query($con, "SELECT y.`material_id` FROM `prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid ");

       $l = 0; 

                    while($fetchml6 = mysqli_fetch_object($new8)){



                        

                       

                       

                       $supRate = MIN($arrRate[$l]);

                       $supGST = MIN($arrGST[$l]);



                       $new9= mysqli_query($con, "SELECT x.`rate` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y.`rfq_no` = $reid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND y.`unique_id` = '$fetchmX3->unique_id' AND x.`matid`= ".$fetchml6->material_id." ORDER BY y.`total_sum_all` ASC");

                       $fetchmPa1 = mysqli_fetch_object($new9);

                         if($fetchmPa1->rate == 0){ $arrSupAmnt[$k] = $arrSupAmnt[$k] + $supRate;

                            $arrSupgst[$k] = $arrSupgst[$k] + $supGST;

                            $arrSupSum[$k] = $arrSupAmnt[$k] +  $arrSupgst[$k];

                          } 



                  $l++;  }

                    //array_push($data, array("y" => $arrSupSum[$k],"label" => $fetchmX3->supl_name ));


                  $k++;  

                   }



                  

                    

                    

               

                    



                   ?>





                            <table class="table table-bordered table-hover" style="margin-top: 20px;" >

                 

 

                            

                            <tbody>

                              <tr>



                                <td colspan="5" width="10%"><b>Supplier Name</b></td>

                                                  <?php

                   

                    $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                    $i = 0;

                    while($fetchmX = mysqli_fetch_object($new)){

                        $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"> <?php echo $fetchmX->supl_name; ?></td>

<?php 
$perSupSum = (($arrSupSum[$i]-min($arrSupSum))/max($arrSupSum))*100;
                $lebel = "";
                  if($perSupSum<3){$lebel = 'Competitive';}

                    array_push($data, array("y" => $arrSupSum[$i], "label" => $fetchmX->supl_name, "z" => $arrSupSum[$i]-min($arrSupSum), "w" => number_format($perSupSum,2), "v" => $lebel));
                     $i++;} ?>

                                

       <td rowspan="5" colspan="2"></td>

                      

                              </tr>

                                                 



                              <tr><td colspan="5"><b>Mail ID</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"> <?php echo $fetchml->supl_mail; ?></td>



                

                <?php $i++; } ?>

                                

       

                      

                              </tr>

                                                                            <tr><td colspan="5"><b>Address</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"> <?php echo $fetchml->supl_address; ?></td>



                

                <?php $i++; } ?>

                                

       

                      

                              </tr>

                              <tr><td colspan="5"><b>Contact No</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"> <?php echo $fetchml->supl_contact; ?></td>



                

                <?php $i++; } ?>

                                

       

                      

                              </tr>

                              <tr><td colspan="5"><b>Quote No</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"> <?php echo $fetchml->quote_no; ?></td>



                

                <?php $i++; } ?>

                                

       

                      

                              </tr>

                                                     <tr class="no-border">



                             

        <th style="

    width: 500px;

">Mat name</th>

<th style="

    width: 500px;

">Specification</th>

                <th style="

    width: 80px;

">Qnty</th>

                <th style="

    width: 80px;

">UOM</th>



                <th>LPP</th>

				<?php   $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                    //$fetchmX1 = mysqli_fetch_object($new);

                    while($fetchmX = mysqli_fetch_object($new)){ ?>

                   

				

				<th style="width: 300px; border-left: 1px solid #ddd;">Rate</th>

                <th style="width: 300px;">Amount</th>

				<?php } ?>

				<th>Loss against L1 item</th>

                <th>Loss against LPP</th>

        </tr>



        <?php  $new = mysqli_query($con, "SELECT z.`material_name`,z.`uom`,y.`qty`,y.`material_id` FROM `prj_material` z,`prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid AND y.`material_id`=z.`id` ");

       $totl_lpp_item = 0;
        $totl_spl_item = 0;

                    while($fetchml = mysqli_fetch_object($new)){  ?>



                      <tr class="no-border">



        <td><?php echo $fetchml->material_name?></td>

        <td><?php echo stripcslashes($fetchml->spec)?></td>

         <td><?php echo $fetchml->qty; ?></td>

        <td><?php echo $fetchml->uom; ?></td>



<td>

        <?php

$m_id = $fetchml->material_id;

$test2 = "SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' ) as L  ORDER BY L.created_on DESC "; 

 $result2 = mysqli_query($con,$test2);

$lpp_item = 0;

if($rw = mysqli_num_rows($result2) > 0){

   $fetchp2=mysqli_fetch_object($result2);

                                                  $rate_ft = mysqli_query($con,"SELECT a.`rate`, z.`supl_name` AS spl_nm FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT t.`rate`, s.`supplier` AS spl_nm FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id'");

if($rww = mysqli_num_rows($rate_ft) > 0){



   $rt=mysqli_fetch_object($rate_ft);

   $lpp_item = $rt->rate * $fetchml->qty;

   echo $rt->rate.'<br />'.$rt->spl_nm; 

}



  } ?>

       </td>

       

 <?php  

 $new2= mysqli_query($con, "SELECT x.`rate` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y. `rfq_no` = $reid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND x.`rate` <> 0 AND x.`matid`= ".$fetchml->material_id." ORDER BY y.`total_sum_all` ASC");

 $arrRate = array();

 

 while($fetchmX1 = mysqli_fetch_object($new2)){

     

     $arrRate[] = $fetchmX1->rate;

     

                    } 

                    $new1 = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                    //$fetchmX1 = mysqli_fetch_object($new);

                    $i = 0;

                    $arrSupRate = array();

                    while($fetchmX = mysqli_fetch_object($new1)){ ?>

                                                            

<?php $bgClor1 = ''; $bgClor2 = '';

                        $newPa = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_material` x WHERE x.`matid`= ".$fetchml->material_id." AND x.`unique_id` =".$fetchmX->unique_id);

                       // $k = 1;

                        $fetchmPa = mysqli_fetch_object($newPa);

                        if($arrSupSum[$i] == MIN($arrSupSum)){ $bgClor2 = "background: #a7ffeb;";}

         if($fetchmPa->rate == MIN($arrRate)){ $bgClor1 = "background:#ffccbc;";}

          if($fetchmPa->rate == 0){ $item_rate = MIN($arrRate); $bgClor1 = "background:#fff9c4;"; } else{$item_rate = $fetchmPa->rate;}

          $spl_item = MIN($arrRate) * $fetchml->qty;?> 

                     

        <td style="border-left:1px solid #ddd; <?php echo $bgClor2.''.$bgClor1;?>"><?php echo "<b>RS. </b>".$item_rate ?></td>

        <td style="<?php echo $bgClor2.''.$bgClor1;?>"><?php echo "<b>RS. </b>".number_format($fetchml->qty * $item_rate, 2)?></td>

   

       



                  

<?php $arrSupRate[] = $fetchml->qty * $item_rate; $i++; } ?>

<td style="background:#ccff90;">

<?php  

$keySup = array_keys($arrSupSum, min($arrSupSum));

$spl_item2 = $arrSupRate[$keySup[0]];

echo "<b>RS. </b>".number_format($spl_item2 - $spl_item, 2);

$totl_spl_item = $totl_spl_item + ($spl_item2 - $spl_item);

?>

</td>

<td style="background: #cfd8dc;">

    <?php

   if($lpp_item!=0){  

    $totl_lpp_item = $totl_lpp_item + ($lpp_item - $spl_item2);

echo "<b>RS. </b>".number_format($lpp_item - $spl_item2, 2);

}

    ?>

</td>

</tr> <?php } ?>

                                                        <tr><td colspan="5"><b>Transporter Details</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"> Transport Amount : Rs. <?php echo "<b>".$fetchml->transport_amount."</b>"; ?><br>

                  Transport GST : Rs. <?php echo "<b>".$fetchml->transport_gst_amount."</b>"; ?><br>

                  Transport Total : Rs. <?php echo "<b>".$fetchml->transport_total."</b>"; ?><br></td>



                

                <?php $i++; } ?>

                                

        

                      

                              </tr>

                                 <tr><td colspan="5"><b>Inspection Details</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"> Inspection Amount : Rs. <?php echo "<b>".$fetchml->inspection_amount."</b>"; ?><br>

                  Inspection GST : Rs. <?php echo "<b>".$fetchml->inspection_gst_amount."</b>"; ?><br>

                  Inspection Total : Rs. <?php echo "<b>".$fetchml->inspection_total."</b>"; ?><br></td>



                

                <?php $i++; } ?>

                                

       

                      

                              </tr>

                                                     <tr><td colspan="5"><b>Total Amount</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"> Sum Amount : Rs. <?php echo "<b>".$fetchml->total_sum_amount."</b>"; ?><br>

                  Total GST : Rs. <?php echo "<b>".$fetchml->total_sum_gst."</b>"; ?><br>

                  Total Amount : Rs. <?php echo "<b>".$fetchml->total_sum_all."</b>"; ?><br></td>



                

                <?php $i++; } ?>

                                

       
<td style="background:#ccff90;">

<?php  



echo "RS. <b>".number_format($totl_spl_item, 2)."</b>";

?>

</td>

<td style="background: #cfd8dc;">

    <?php 





echo "RS. <b>".number_format($totl_lpp_item, 2)."</b>";



    ?>

</td>
                      

                              </tr>

                                                                                   <tr><td colspan="5"><b>Warranty</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"><?php echo $fetchml->warranty; ?> <br></td>



                

                <?php $i++; } ?>

                                

       

                      

                              </tr>

                              <tr><td colspan="5"><b>Delivery Schedule</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"><?php echo $fetchml->delivery_schedule; ?><br></td>



                

                <?php $i++; } ?>

                                

       

                      

                              </tr>

                                                        <tr><td colspan="5"><b>Pay Terms</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"><!-- <?php //echo $fetchml->unique_id; ?>

 -->                  

                  <?php $nw_qry = mysqli_query($con,"SELECT * FROM `prj_cs_quotation_payterm` WHERE `unique_id`=".$fetchml->unique_id);

                  while($nw_ft= mysqli_fetch_object($nw_qry)) {?>



                    <?php echo $nw_ft->pay_terms; }?>

                </td>



                

                <?php  $i++; }?>

                                

       

                      

                              </tr>

                               <tr><td colspan="5"><b>Other Conditions</b></td>

                                                  <?php

                   

                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                 $i = 0;

                    while($fetchml = mysqli_fetch_object($new)){

                    $bgClor2 = '';

                    if($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum)>1){ $bgClor2 = "background: #a7ffeb";}?>

                <td colspan="2" style="<?php echo $bgClor2;?>"><?php echo $fetchml->other_terms; ?><br></td>



                

                <?php $i++; } ?>

                                

       

                      

                              </tr>



                              <tr><td colspan="5"><b>Operations</b></td>



<?php  $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                    while($fetchml = mysqli_fetch_object($new)){



                               $nw_ft = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE `rfq_no` =".$fetchml->rfq_no);



                               $nww_ftch = mysqli_fetch_object($nw_ft);



                               $cnt_nw = mysqli_num_rows($nw_ft); 

?>

                        <?php if($cnt_nw <= 0) {?>

                <td colspan="2">  <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id;?>"  style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;"  class="btn btn-danger btn-xs">Edit</a>



            <input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >

                  </td>

<script>

$("input:checkbox").on('click', function() {

  // in the handler, 'this' refers to the box clicked on

  var $box = $(this);

  if ($box.is(":checked")) {

    // the name of the box is retrieved using the .attr() method

    // as it is assumed and expected to be immutable

    var group = "input:checkbox[name='" + $box.attr("name") + "']";

    // the checked state of the group/box on the other hand will change

    // and the current value is retrieved using .prop() method

    $(group).prop("checked", false);

    $box.prop("checked", true);



    $("#vw").show();

    $("#vw1").hide();

  } else {

    $box.prop("checked", false);

     $("#vw").hide();

      $("#vw1").show();

  }

});

</script>

<?php } else if(($cnt_nw >= 0) && $nww_ftch->canceled_flag != '1' && $nww_ftch->rechecked_flag == '1' && $nww_ftch->apprval_flag == 0){?>

    <td colspan="2">  <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id;?>"  style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;"  class="btn btn-danger btn-xs">Edit</a>



            <input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >

                  </td>

<script>

$("input:checkbox").on('click', function() {

  // in the handler, 'this' refers to the box clicked on

  var $box = $(this);

  if ($box.is(":checked")) {

    // the name of the box is retrieved using the .attr() method

    // as it is assumed and expected to be immutable

    var group = "input:checkbox[name='" + $box.attr("name") + "']";

    // the checked state of the group/box on the other hand will change

    // and the current value is retrieved using .prop() method

    $(group).prop("checked", false);

    $box.prop("checked", true);



    $("#vw").show();

    $("#vw1").hide();

  } else {

    $box.prop("checked", false);

     $("#vw").hide();

      $("#vw1").show();

  }

});

</script>

<?php }else if(($cnt_nw >= 0) && $nww_ftch->canceled_flag != '1' && $nww_ftch->apprval_flag == 0){?>

                               <td colspan="2">  <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id;?>"  style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;"  class="btn btn-danger btn-xs">Edit</a>



            

                  </td>  



  

       

                  <?php }  else { ?>

<td colspan="2">

<?php  if($nww_ftch->canceled_flag != 1  && $nww_ftch->apprval_flag != 4 ){?>





<?php if($nww_ftch->apprval_flag == 1 && ($_SESSION['ERP_SESS_ID'] == 82 || $_SESSION['ERP_SESS_ID']==74) ) {?>

<input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >

                  <script>

$("input:checkbox").on('click', function() {

  // in the handler, 'this' refers to the box clicked on

  var $box = $(this);

  if ($box.is(":checked")) {

    // the name of the box is retrieved using the .attr() method

    // as it is assumed and expected to be immutable

    var group = "input:checkbox[name='" + $box.attr("name") + "']";

    // the checked state of the group/box on the other hand will change

    // and the current value is retrieved using .prop() method

    $(group).prop("checked", false);

    $box.prop("checked", true);



    $("#vw").show();

    $("#vw1").hide();

  } else {

    $box.prop("checked", false);

     $("#vw").hide();

      $("#vw1").show();

  }

});

</script>

<?php } else if($nww_ftch->apprval_flag == 2 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID']==541 || $_SESSION['ERP_SESS_ID'] == 6 || $_SESSION['ERP_SESS_ID']==74) ){?>





<input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >

                  <script>

$("input:checkbox").on('click', function() {

  // in the handler, 'this' refers to the box clicked on

  var $box = $(this);

  if ($box.is(":checked")) {

    // the name of the box is retrieved using the .attr() method

    // as it is assumed and expected to be immutable

    var group = "input:checkbox[name='" + $box.attr("name") + "']";

    // the checked state of the group/box on the other hand will change

    // and the current value is retrieved using .prop() method

    $(group).prop("checked", false);

    $box.prop("checked", true);



    $("#vw").show();

    $("#vw1").hide();

  } else {

    $box.prop("checked", false);

     $("#vw").hide();

      $("#vw1").show();

  }

});

</script>



<?php } else if($nww_ftch->apprval_flag == 3 && ($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] == 12 || $_SESSION['ERP_SESS_ID']==74)) {?>



<input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >

                  <script>

$("input:checkbox").on('click', function() {

  // in the handler, 'this' refers to the box clicked on

  var $box = $(this);

  if ($box.is(":checked")) {

    // the name of the box is retrieved using the .attr() method

    // as it is assumed and expected to be immutable

    var group = "input:checkbox[name='" + $box.attr("name") + "']";

    // the checked state of the group/box on the other hand will change

    // and the current value is retrieved using .prop() method

    $(group).prop("checked", false);

    $box.prop("checked", true);



    $("#vw").show();

    $("#vw1").hide();

  } else {

    $box.prop("checked", false);

     $("#vw").hide();

      $("#vw1").show();

  }

});

</script>

<?php } else{?>



<b>In Progress.</b>



<?php }} else if($nww_ftch->canceled_flag == 1){?>

<b>CS Canceled.</b>

<?php } else if($nww_ftch->apprval_flag >= 4 ){?>

<b>CS Approved.</b>

<?php } ?>

</td>

                  <?php } }?>  

                     



                 

            



                              </tr>



                              <tr><td colspan="5"><b>Download</b></td>



<?php $d_load = mysqli_query($con,"SELECT * FROM `prj_cs_quotation_original` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ") ;



while($dld_ft = mysqli_fetch_object($d_load)){?>



           <td colspan="2">  <a href="dnload_cs_orgnl_quote.php?id=<?php echo $dld_ft->id;?>" target="blanck" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" ><img src="images/pdf.png"   width="20" height="20"></a>



          

                  </td>

<?php } ?>



                              </tr>



                            </tbody>



                    

                    </table>









<?php if($nww_ftch->apprval_flag != 4 && $nww_ftch->canceled_flag != 1){

    if(($nww_ftch->apprval_flag == 1 && ($_SESSION['ERP_SESS_ID'] == 82 || $_SESSION['ERP_SESS_ID']==74)) || ($nww_ftch->apprval_flag == 2 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID']==541 || $_SESSION['ERP_SESS_ID'] == 6 || $_SESSION['ERP_SESS_ID']==74)) || ($nww_ftch->apprval_flag == 3 && ($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] == 12 || $_SESSION['ERP_SESS_ID']==74))){?>

  





        <div class="col-lg-12">



                    <div class="col-lg-3">

              

              <div class="form-group">

                <label for="dtls_msg">Message</label>

          <textarea name="dtls_msg" id="dtls_msg" placeholder="Message" autocomplete="off" class="form-control" required=""></textarea>

              </div>

            </div>

<div id="vw" style="display:none;">

 

              <div class="col-lg-3"  >

              

              <div class="form-group">

                <!-- <label for="msg">Approve</label> -->

               <input type="submit" name="cssbmt" id="cssbmt" value= "Approve"  class="btn btn-success mr-2" style="float:right;" >

              </div>

            </div>

            </div>

            <div id="vw1">

<?php if($nww_ftch->rechecked_flag != '1'){?>

            <div class="col-lg-3"  >

              

              <div class="form-group">

                <!-- <label for="msg">Approve</label> -->

               

               <input type="submit" name="rechkcs" id="rechkcs" value= "Recheck"  class="btn btn-warning mr-2" style="float:right;" >

              </div>

            </div>



              <div class="col-lg-3"  >

              

              <div class="form-group">

                <!-- <label for="msg">Approve</label> -->

               

               <input type="submit" name="cnclcs" id="cnclcs" value= "Cancel"  class="btn btn-danger mr-2" style="float:right;" >

              </div>

            </div>

                   

            <?php }?> 

            </div>

        </div>

    <?php } else if($cnt_nw <= 0 || ($cnt_nw >= 0 && $nww_ftch->canceled_flag != '1' && $nww_ftch->rechecked_flag == '1' && $nww_ftch->apprval_flag == 0)) {

        ?>

        <div class="col-lg-12" id="vw" style="display:none;">

          

                    <div class="col-lg-3">

              

              <div class="form-group">

                <label for="dtls_msg">Message</label>

          <textarea name="dtls_msg" id="dtls_msg" placeholder="Message" autocomplete="off" class="form-control" required=""></textarea>

              </div>

            </div>



 

              <div class="col-lg-3"  >

              

              <div class="form-group">

                <!-- <label for="msg">Approve</label> -->

               <input type="submit" name="cssbmt" id="cssbmt" value= "Approve"  class="btn btn-success mr-2" style="float:right;" >

              </div>

            </div>

        </div>



    <?php }}?>

  </form>  



  <div id="chartContainer" style="height: 370px; width: 100%; clear: both;"></div>   

 <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">

    



  

  <tr style="background-color:#a2fc8b;">

    <th>Sl. No</th>

     <th>Quote No.</th>

    <th>Status</th>

    <th>By</th>

    <th>Date</th>

    <th>Supplier</th>

    <th>Messgae</th>

     

    

  </tr>



<?php

 $sql_fetchm = mysqli_query($con,"SELECT *,y.`fullname`, z.`supl_name` FROM `prj_cs_approval_msg` x,`mstr_emp` y, `prj_cs_quotation` z  WHERE x.`prsn_id`=y.`id` AND z.`quote_no` = x.`quote_no` AND x.`rfq_no`='$reid' ORDER BY x.`id` ");



    $j = 1;

  while($show = mysqli_fetch_object($sql_fetchm)){

 ?>



  <tr>

    <td><?php echo $j; ?></td>

    <td><?php echo $show->quote_no; ?></td>

    <td><?php   



    if($show->cs_status == '1'){



      echo 'INITIATED';



    }

    else if($show->cs_status == '2'){

      echo 'CHECKED';

    }

    else if($show->cs_status == '3'){

      echo 'PASSED';

    }

    else if($show->cs_status == '5'){

      echo 'RECHECKED';

    }

    else{

      echo 'APPROVED';

    }?>

      

    </td>

    <td><?php echo $show->fullname; ?></td>

    <td><?php echo $show->status_dt; ?></td>

    <td><?php if($show->cs_status != '5') {echo $show->supl_name;} ?></td>

    <td><?php echo $show->dtls_msg; ?></td>

  </tr>





    <?php $j++; } ?>

</table>

   <!-- </div> -->

</fieldset>

              

         <!-- //Body Ends Here -->      

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../../footer.php'); ?>

        </div>

        <!-- /#wrapper -->

        <script type="text/javascript">

            window.onload = function() {

 

            /*var chart = new CanvasJS.Chart("chartContainer", {

                animationEnabled: true,

                title:{

                    text: ""

                },

                axisY: {

                    title: "Amount (in INR)",

                    includeZero: false,

                    prefix: "Rs. ",

                    suffix:  ".00"

                },

                data: [{

                    type: "line",

                    yValueFormatString: "Rs#",

                    indexLabel: "{y}",

                    indexLabelPlacement: "inside",

                    indexLabelFontWeight: "bolder",

                    indexLabelFontColor: "black",

                    dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK); ?>

                }]

            });

           */


            var axisMaximum = <?php echo max($arrSupSum);?>;

            var axisMinimum = <?php echo min($arrSupSum);?>;
            function convertToPercentage(e) {
              var axisMaximum = chart.axisY[0].get("maximum");   
                
              return CanvasJS.formatNumber((e.value/axisMaximum) * 100, "##") + "%"
            }   
           

            var chart = new CanvasJS.Chart("chartContainer", {

                animationEnabled: true,

                title:{

                    text: ""

                },

                axisY: {

                    title: "Amount (in %)",

                    //includeZero: false,                                    
                    
                    //interval: convertToPercentage1(),
                     gridThickness: 0,
                    
                   stripLines:[
                      {                
                            value: axisMinimum + (axisMaximum/100),
                            label: "1%",
                            labelPlacement:"outside",
                            
                      },
                      {                
                            value: axisMinimum + (axisMaximum/100)*2,
                            label: "2%",
                            labelPlacement:"outside",
                           
                      },
                      {                
                            value: axisMinimum + (axisMaximum/100)*3,
                            label: "3%",
                            labelPlacement:"outside",
                           
                      },
                      {                
                            value: axisMinimum + (axisMaximum/100)*5,
                            label: "5%",
                            labelPlacement:"outside",
                           
                      },
                      {                
                            value: axisMinimum + (axisMaximum/100)*7,
                            label: "7%",
                            labelPlacement:"outside",
                           
                      },
                      {                
                            value: axisMinimum + (axisMaximum/100)*9,
                            label: "9%",
                            labelPlacement:"outside",
                           
                      },
                      {                
                            value: axisMinimum + (axisMaximum/100)*14,
                            label: "14%",
                            labelPlacement:"outside",
                           
                      },
                      {                
                            value: axisMinimum + (axisMaximum/100)*19,
                            label: "19%",
                            labelPlacement:"outside",
                           
                      },
                      {                
                            value: axisMinimum + (axisMaximum/100)*24,
                            label: "24%",
                            labelPlacement:"outside",
                           
                      }

                    ] ,
                    
                   labelFormatter: function(){
                      return " ";
                    }

                    //labelFormatter: convertToPercentage, 

                },

                toolTip:{
                   content:"Amount: {y}<br/> Difference: Rs {z}<br/> Percentage: {w}%" ,
                 },

                data: [{

                    type: "line",                    

                    yValueFormatString: "Rs #",

                    indexLabel: "{v}",

                    indexLabelPlacement: "inside",

                    indexLabelFontWeight: "bolder",

                    indexLabelFontColor: "black",

                    dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK); ?>

                }]
            });

            chart.render();             

            }

        </script>


       <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>