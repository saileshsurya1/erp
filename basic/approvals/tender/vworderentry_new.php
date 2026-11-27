<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php



    $history="-1";

?>



<!DOCTYPE html> 

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">



        <title>View Order Entry: Suryam Group</title>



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



		    <link rel="shortcut icon" href="../../images/favicon.png" />



        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->



        <script>

          $(document).ready(function() { 

            startclock ();

          })

        </script>



    </head>

    <body>

        <div>

          <!-- Navigation -->

          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

            <?php require_once('../../header.php'); // include Header Portion ?>


          </nav>



          <?php   



            $id=$_GET['id'];



            $sql_fetch = mysqli_query($con,"SELECT x.* FROM `tend_orderentry` x WHERE x.`id`=".$id);
            $fetch = mysqli_fetch_object($sql_fetch);

            $sql_loi = mysqli_query($con,"SELECT x.* FROM `tend_loi` x WHERE x.`order_entry_id`='$fetch->unique_code'");
            $loi_count = mysqli_num_rows($sql_loi);
            if($loi_count != 0){
            $fetch_loi = mysqli_fetch_object($sql_loi);
            }else{
                $fetch_loi = '';
            }

            $sql_loa = mysqli_query($con,"SELECT x.* FROM `tend_loa` x WHERE x.`order_entry_id`='$fetch->unique_code'");
            $loa_count = mysqli_num_rows($sql_loa);
            if($loa_count != 0){
            $fetch_loa = mysqli_fetch_object($sql_loa);
            }else{
                $fetch_loa = '';
            }
            $sql_ga = mysqli_query($con,"SELECT x.* FROM `tend_ga` x WHERE x.`order_entry_id`='$fetch->unique_code'");
            $ga_count = mysqli_num_rows($sql_ga);
            echo $ga_count;
            if($ga_count != 0){
            $fetch_ga = mysqli_fetch_object($sql_ga);
            }else{
                $fetch_ga = '';
            }
          ?>


            <?php
              $status_acess_loi = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOI'");
              $loi_acess=mysqli_fetch_object($status_acess_loi);
              $status_acess_loa = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOA'");
              $loa_acess=mysqli_fetch_object($status_acess_loa);
              $status_acess_ga = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry Agreement'");
              $ag_acess=mysqli_fetch_object($status_acess_ga);
            ?>




            <div id="page-wrapper"  style="margin-left:0px;">

            <div class="row">

<div class="col-lg-12">

  <div class="col-lg-12">

    <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Order Entry Details</h3>

  </div>

</div>

<!-- /.col-lg-12 -->

</div>

<!-- /.row -->



<div class="row">

<!-- Body Starts Here -->







<?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>



<div class="row">

  <div class="col-lg-12">

    <fieldset>

      <legend><h5><b style="color: #148c98; margin-left: 20px;">Tender Details</b></h5></legend>

      <div class="col-lg-12">

        <div class="col-lg-12">

          <div class="form-group">

            <label for="tname" style="text-decoration: underline;">Tender Name: </label>

            <?php echo $fetch->otndrname; ?>

          </div>

        </div>

      </div>

      <div class="col-lg-12">    

        <div class="col-lg-6 col-md-6 col-sm-6">

          <div class="form-group">

            <label for="tcode">Tender Name: </label>

            <?php echo $fetch->otndrname; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6 col-sm-6">

          <div class="form-group">

            <label for="tnum">Tender Number: </label>

            <?php echo $fetch->tndrnum; ?>

          </div>

        </div>

      </div>

      <div class="col-lg-12">

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label for="onsublast">Submission Last Date (Online): </label>

            <?php echo $fetch->onsubdtoe; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label for="offsublast">Submission Last Date (Offline): </label>

            <?php echo $fetch->offsubdtoe; ?>

          </div>

        </div>

      </div>



<!-- LOI START -->
<?php if($loi_count != 0){?>
   

      <legend><h5><b style="color: #148c98; margin-left: 20px;">LOI Entry Details</b></h5></legend>

      <div class="col-lg-12">

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI Latter No : </label>

            <?php echo $fetch_loi->loi_no; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI Latter No Date : </label>

            <?php echo $fetch_loi->loi_date;?>
        
          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI Latter Attachment: </label>

            <a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_loi->id; ?>&&download_file=<?php echo $fetch_loi->loi_doc; ?>"><strong><?php echo $fetch_loi->loi_doc; ?></strong></a>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI ACPT DEAD LINE RE : </label>

            <?php echo $fetch_loi->loi_ac_dateline; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI ACPT DEAD LINE RE VALUE : </label>

            <?php echo $fetch_loi->loi_ac_re_value; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI ACPT LETTER NO : </label>

            <?php echo $fetch_loi->loi_ac_letter_no; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI ACPT LETTER UPLOAD : </label>

            <a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_loi->id; ?>&&download_file=<?php echo $fetch_loi->loi_ac_letter_doc; ?>"><strong><?php echo $fetch_loi->loi_ac_letter_doc; ?></strong></a>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI QTY : </label>

            <?php echo $fetch_loi->loi_qty; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>QTY : </label>

            <?php echo $fetch_loi->loi_qty_entry; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>EMD Amount : </label>

            <?php echo "₹ ".$fetch_loi->emd_amount; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>Can convert to any other SD : </label>

            <?php echo $fetch_loi->	loi_convert_sd; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>EMD VALIDITY : </label>

            <?php echo $fetch_loi->loi_sd_validaty; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>EMD SUBMIT DATE: </label>

            <?php echo $fetch_loi->loi_sd_submit_date;?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

<div class="form-group">

<label>EMD DOCUMENT: </label>

<a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_loi->id; ?>&&download_file=<?php echo $fetch_loi->loi_sd_doc; ?>"><strong><?php echo $fetch_loi->loi_sd_doc; ?></strong></a>

</div>

</div>

      </div>  



  

      <div class="col-lg-12">

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>CPBG: </label>

            <?php echo $fetch_loi->cpbg; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-12">

<div class="form-group">

<label style="text-decoration: underline;">CPBG Detail: </label>

<table class="table table-bordered table-responsive">

<thead>

<tr style="color: #900c09;background:#f9ff00">

<th>#</th>

<th>Amount</th>

<th>Format</th>

<th>Validity</th>

<th>Date</th>

</tr>

</thead>

<?php

$sl = 1;

$sp_cpbg = mysqli_query($con, "SELECT * FROM `tend_cpbg` WHERE `unique_code`='$fetch->unique_code' AND `f_name` = 'loi'");

$count_cpbg = mysqli_num_rows($sp_cpbg);

if ($count_cpbg > 0) {

while ($cpbg_loi = mysqli_fetch_object($sp_cpbg)) {

?>

<tbody>

<tr>

<td><?php echo $sl; ?></td>

<td><?php echo $cpbg_loi->amount; ?></td>

<td><?php echo $cpbg_loi->format; ?></td>

<td><?php echo $cpbg_loi->validity; ?></td>

<td><?php echo $cpbg_loi->date; ?></td>

</tr>

</tbody>

<?php

$sl++;

}

} else { ?>

<tbody>

<tr>

<td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

</tr>

</tbody>

<?php } ?>

</table>

</div>

</div>



        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>SPBG: </label>

            <?php echo $fetch_loi->spbg; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-12">

<div class="form-group">

<label style="text-decoration: underline;">SPBG Detail: </label>

<table class="table table-bordered table-responsive">

<thead>

<tr style="color: #900c09;background:#f9ff00">

<th>#</th>

<th>Amount</th>

<th>Format</th>

<th>Validity</th>

<th>Date</th>

</tr>

</thead>

<?php

$sl = 1;

$sp_spbg = mysqli_query($con, "SELECT * FROM `tend_spbg` WHERE `unique_code`='$fetch->unique_code' AND `f_name` = 'loi'");

$count_spbg = mysqli_num_rows($sp_spbg);

if ($count_spbg > 0) {

while ($spbg_loi = mysqli_fetch_object($sp_spbg)) {

?>

<tbody>

<tr>

<td><?php echo $sl; ?></td>

<td><?php echo $spbg_loi->amount; ?></td>

<td><?php echo $spbg_loi->format; ?></td>

<td><?php echo $spbg_loi->validity; ?></td>

<td><?php echo $spbg_loi->date; ?></td>

</tr>

</tbody>

<?php

$sl++;

}

} else { ?>

<tbody>

<tr>

<td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

</tr>

</tbody>

<?php } ?>

</table>

</div>

</div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>APS : </label>

            <?php echo $fetch_loi->aps; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-12">

<div class="form-group">

<label style="text-decoration: underline;">APS Detail: </label>

<table class="table table-bordered table-responsive">

<thead>

<tr style="color: #900c09;background:#f9ff00">

<th>#</th>

<th>Amount</th>

<th>Format</th>

<th>Validity</th>

<th>Date</th>

</tr>

</thead>

<?php

$sl = 1;

$sp_aps = mysqli_query($con, "SELECT * FROM `tend_aps` WHERE `unique_code`='$fetch->unique_code' AND `f_name` = 'loi'");

$count_aps = mysqli_num_rows($sp_aps);

if ($count_aps > 0) {

while ($aps_loi = mysqli_fetch_object($sp_aps)) {

?>

<tbody>

<tr>

<td><?php echo $sl; ?></td>

<td><?php echo $aps_loi->amount; ?></td>

<td><?php echo $aps_loi->format; ?></td>

<td><?php echo $aps_loi->validity; ?></td>

<td><?php echo $aps_loi->date; ?></td>

</tr>

</tbody>

<?php

$sl++;

}

} else { ?>

<tbody>

<tr>

<td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

</tr>

</tbody>

<?php } ?>

</table>

</div>

</div>                        



        <div class="col-lg-6 col-md-12">

          <div class="form-group">

            <label style="text-decoration: underline;">AMT Detail: </label>

            <table class="table table-bordered table-responsive">

              <thead>

                <tr style="color: #900c09;background:#f9ff00">

                  <th>#</th>

                  <th>Product</th>

                  <th>Amount</th>

                  <th>Date</th>

                </tr>

              </thead>

              <?php

                $sl = 1;

                $splrqr = mysqli_query($con, "SELECT * FROM `tend_loi_amt` WHERE `unique_code`='$fetch->unique_code'");

                $count_splr = mysqli_num_rows($splrqr);

                if ($count_splr > 0) {

                  while ($splr = mysqli_fetch_object($splrqr)) {

              ?>

              <tbody>

                <tr>

                  <td><?php echo $sl; ?></td>

                  <td><?php echo $splr->product; ?></td>

                  <td><?php echo $splr->amount; ?></td>

                  <td><?php echo $splr->created_on; ?></td>

                </tr>

              </tbody>

              <?php

                $sl++;

                }

               } else { ?>

              <tbody>

                <tr>

                  <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                </tr>

              </tbody>

              <?php } ?>

            </table>

          </div>

        </div>



        <div class="col-lg-6 col-md-12">

          <div class="form-group">

            <label style="text-decoration: underline;">Letter Details: </label>

            <table class="table table-bordered table-responsive">

              <thead>

                <tr style="color: #900c09;background:#f9ff00">

                  <th>#</th>

                  <th>Letters And Communication</th>

                  <th>Date of Communication</th>

                  <th>Letter</th>

                </tr>

              </thead>

              <?php

                $sl = 1;

                $ltrsqr = mysqli_query($con, "SELECT * FROM `tend_orderentry_letters` WHERE `unq_code`='$fetch->unique_code' AND `stage` = 'loi'");

                $count_ltrs = mysqli_num_rows($ltrsqr);



                if ($count_ltrs > 0) {

                  while ($ltr = mysqli_fetch_object($ltrsqr)) {

              ?>

              <tbody>

                <tr>

                  <td><?php echo $sl; ?></td>

                  <td><?php echo $ltr->ltrcomm; ?></td>

                  <td><?php echo $ltr->commdt; ?></td>

                  <td>

                    <a style="text-decoration: none;" href="dwnldltr.php?id=<?php echo $fetch_loi->id; ?>&&download_file=<?php echo $ltr->upldltr; ?>"><strong><?php echo $ltr->upldltr; ?></strong></a>

                  </td>

                </tr>

              </tbody>

              <?php

                $sl++;

                }

               } else { ?>

              <tbody>

                <tr>

                  <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td>

                </tr>

              </tbody>

              <?php } ?>

            </table>

          </div>

        </div>

      </div>

      

      <div class="col-lg-12">

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>LOI HARD COPY HANDED OVER TO : </label>

            <?php echo $fetch_loi->hard_copy_handover; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>RECVD DATE BY TENDER : </label>

            <?php echo $fetch_loi->rec_date_tender; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>HANDED OVER TO : </label>

            <?php echo $fetch_loi->hard_copy_handover_to; ?>

          </div>

        </div>

        <div class="col-lg-6 col-md-6">

          <div class="form-group">

            <label>DATE : </label>

            <?php echo $fetch_loi->hard_copy_date; ?>

          </div>

        </div>

      </div>

   
    <?php } else{

    } ?>

    <!-- LOI END -->


    <!-- LOA START -->

    

  </div>
  <?php if($loa_count != 0){?>
<hr>

<legend><h5><b style="color: #148c98; margin-left: 20px;">LOA Entry Details</b></h5></legend>

<div class="col-lg-12">

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA Latter No : </label>

<?php echo $fetch_loa->loa_no; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA Latter No Date : </label>

<?php echo $fetch_loa->loa_date;?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA Latter Attachment: </label>

<a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_loa->id; ?>&&download_file=<?php echo $fetch_loa->loa_doc; ?>"><strong><?php echo $fetch_loa->loa_doc; ?></strong></a>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA ACPT DEAD LINE RE : </label>

<?php echo $fetch_loa->loa_ac_dateline; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA ACPT DEAD LINE RE VALUE : </label>

<?php echo $fetch_loa->loa_ac_re_value; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA ACPT LETTER NO : </label>

<?php echo $fetch_loa->loa_ac_letter_no; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA ACPT LETTER UPLOAD : </label>

<a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_loa->id; ?>&&download_file=<?php echo $fetch_loa->loa_ac_letter_doc; ?>"><strong><?php echo $fetch_loa->loa_ac_letter_doc; ?></strong></a>

</div>

</div>





<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA QTY : </label>

<?php echo $fetch_loa->loa_qty; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>QTY : </label>

<?php echo $fetch_loa->loa_qty_entry; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>EMD Amount : </label>

<?php echo "₹ ".$fetch_loa->emd_amount; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>Can convert to any other SD : </label>

<?php echo $fetch_loa->loa_convert_sd; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>EMD VALIDITY : </label>

<?php echo $fetch_loa->loa_sd_validaty; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>EMD SUBMIT DATE: </label>

<?php echo $fetch_loa->loa_sd_submit_date;?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>EMD DOCUMENT: </label>

<a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_loa->id; ?>&&download_file=<?php echo $fetch_loa->loa_sd_doc; ?>"><strong><?php echo $fetch_loa->loa_sd_doc; ?></strong></a>

</div>

</div>

</div>  





<div class="col-lg-12">

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>CPBG: </label>

<?php echo $fetch_loa->cpbg; ?>

</div>

</div>

<div class="col-lg-6 col-md-12">

<div class="form-group">

<label style="text-decoration: underline;">CPBG Detail: </label>

<table class="table table-bordered table-responsive">

<thead>

<tr style="color: #900c09;background:#f9ff00">

<th>#</th>

<th>Amount</th>

<th>Format</th>

<th>Validity</th>

<th>Date</th>

</tr>

</thead>

<?php

$sl = 1;

$loa_cpbg = mysqli_query($con, "SELECT * FROM `tend_cpbg` WHERE `unique_code`='$fetch->unique_code' AND `f_name` = 'loa'");

$count_cpbg_loa = mysqli_num_rows($loa_cpbg);

if ($count_cpbg_loa > 0) {

while ($cpbg_loa = mysqli_fetch_object($loa_cpbg)) {

?>

<tbody>

<tr>

<td><?php echo $sl; ?></td>

<td><?php echo $cpbg_loa->amount; ?></td>

<td><?php echo $cpbg_loa->format; ?></td>

<td><?php echo $cpbg_loa->validity; ?></td>

<td><?php echo $cpbg_loa->date; ?></td>

</tr>

</tbody>

<?php

$sl++;

}

} else { ?>

<tbody>

<tr>

<td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

</tr>

</tbody>

<?php } ?>

</table>

</div>

</div>      

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>SPBG: </label>

<?php echo $fetch_loa->spbg; ?>

</div>

</div>

<div class="col-lg-6 col-md-12">

<div class="form-group">

<label style="text-decoration: underline;">SPBG Detail: </label>

<table class="table table-bordered table-responsive">

<thead>

<tr style="color: #900c09;background:#f9ff00">

<th>#</th>

<th>Amount</th>

<th>Format</th>

<th>Validity</th>

<th>Date</th>

</tr>

</thead>

<?php

$sl = 1;

$loa_spbg = mysqli_query($con, "SELECT * FROM `tend_spbg` WHERE `unique_code`='$fetch->unique_code' AND `f_name` = 'loa'");

$count_spbg_loa = mysqli_num_rows($loa_spbg);

if ($count_spbg_loa > 0) {

while ($spbg_loa = mysqli_fetch_object($loa_spbg)) {

?>

<tbody>

<tr>

<td><?php echo $sl; ?></td>

<td><?php echo $spbg_loa->amount; ?></td>

<td><?php echo $spbg_loa->format; ?></td>

<td><?php echo $spbg_loa->validity; ?></td>

<td><?php echo $spbg_loa->date; ?></td>

</tr>

</tbody>

<?php

$sl++;

}

} else { ?>

<tbody>

<tr>

<td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

</tr>

</tbody>

<?php } ?>

</table>

</div>

</div>                       

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>APS : </label>

<?php echo $fetch_loa->aps; ?>

</div>

</div>

<div class="col-lg-6 col-md-12">

<div class="form-group">

<label style="text-decoration: underline;">APS Detail: </label>

<table class="table table-bordered table-responsive">

<thead>

<tr style="color: #900c09;background:#f9ff00">

<th>#</th>

<th>Amount</th>

<th>Format</th>

<th>Validity</th>

<th>Date</th>

</tr>

</thead>

<?php

$sl = 1;

$loa_aps = mysqli_query($con, "SELECT * FROM `tend_aps` WHERE `unique_code`='$fetch->unique_code' AND `f_name` = 'loa'");

$count_aps_loa = mysqli_num_rows($loa_aps);

if ($count_aps_loa > 0) {

while ($aps_loa = mysqli_fetch_object($loa_aps)) {

?>

<tbody>

<tr>

<td><?php echo $sl; ?></td>

<td><?php echo $aps_loa->amount; ?></td>

<td><?php echo $aps_loa->format; ?></td>

<td><?php echo $aps_loa->validity; ?></td>

<td><?php echo $aps_loa->date; ?></td>

</tr>

</tbody>

<?php

$sl++;

}

} else { ?>

<tbody>

<tr>

<td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

</tr>

</tbody>

<?php } ?>

</table>

</div>

</div>                        
</div>









<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>COMPLETION PERIOD : </label>

<?php echo $fetch_loa->complain_period; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>COMPLETION DAYS : </label>

<?php echo $fetch_loa->complain_days; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>COMPLAIN FROM : </label>

<?php echo $fetch_loa->complain_from; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>BOQ REVISED OR NOT : </label>

<?php echo $fetch_loa->boq; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>TENDER TECH SPEC REQ : </label>

<?php echo $fetch_loa->req;?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>REQ SPECIFICATION : </label>

<?php echo $fetch_loa->req_spci;?>

</div>

</div>

</div>  





<div class="col-lg-12">

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>REQ SUPPLIER : </label>

<?php echo $fetch_loa->req_supply; ?>

</div>

</div>



<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>IS MAKE MANDATORY : </label>

<?php echo $fetch_loa->mendotary; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>MANDATORY SELECT : </label>

<?php echo $fetch_loa->mendotary_select; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>TEST REPORT SUBMITTED : </label>

<?php echo $fetch_loa->test_report; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>Test Reoprt Document: </label>

<a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_loa->id; ?>&&download_file=<?php echo $fetch_loa->test_report_doc; ?>"><strong><?php echo $fetch_loa->test_report_doc; ?></strong></a>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>AGREEMENT DEADLINE DATE : </label>

<?php echo $fetch_loa->agreement_date; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>SPBG FORMAT : </label>

<?php echo $fetch_loi->spbg_format; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>DOCUMENTS REQUIRED FOR AGREEMENT : </label>

<?php echo $fetch_loa->agrement; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>LOA HARD COPY HANDED OVER TO: </label>

<?php echo $fetch_loa->hard_copy_hand_over; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>RECVD DATE BY TENDER : </label>

<?php echo $fetch_loa->rec_date_tender; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>HANDED OVER TO : </label>

<?php echo $fetch_loa->hard_copy_handover_to; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>Handover Date : </label>

<?php echo $fetch_loa->hard_copy_date; ?>

</div>

</div>



</div>


<div class="col-lg-6 col-md-12">

<div class="form-group">

<label style="text-decoration: underline;">AMT Detail: </label>

<table class="table table-bordered table-responsive">

<thead>

<tr style="color: #900c09;background:#f9ff00">

<th>#</th>

<th>Product</th>

<th>Amount</th>

<th>Date</th>

</tr>

</thead>

<?php

$sl = 1;

$splrqr_loa = mysqli_query($con, "SELECT * FROM `tend_loa_amt` WHERE `unique_code`='$fetch->unique_code'");

$count_splr_loa = mysqli_num_rows($splrqr_loa);

if ($count_splr_loa > 0) {

while ($splr_loa = mysqli_fetch_object($splrqr_loa)) {

?>

<tbody>

<tr>

<td><?php echo $sl; ?></td>

<td><?php echo $splr_loa->product; ?></td>

<td><?php echo $splr_loa->amount; ?></td>

<td><?php echo $splr_loa->created_on; ?></td>

</tr>

</tbody>

<?php

$sl++;

}

} else { ?>

<tbody>

<tr>

<td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

</tr>

</tbody>

<?php } ?>

</table>

</div>

</div>



<div class="col-lg-6 col-md-12">

<div class="form-group">

<label style="text-decoration: underline;">Letter Details: </label>

<table class="table table-bordered table-responsive">

<thead>

<tr style="color: #900c09;background:#f9ff00">

<th>#</th>

<th>Letters And Communication</th>

<th>Date of Communication</th>

<th>Letter</th>

</tr>

</thead>

<?php

$sl = 1;

$ltrsqr = mysqli_query($con, "SELECT * FROM `tend_orderentry_letters` WHERE `unq_code`='$fetch->unique_code' AND `stage` = 'loa'");

$count_ltrs = mysqli_num_rows($ltrsqr);



if ($count_ltrs > 0) {

while ($ltr = mysqli_fetch_object($ltrsqr)) {

?>

<tbody>

<tr>

<td><?php echo $sl; ?></td>

<td><?php echo $ltr->ltrcomm; ?></td>

<td><?php echo $ltr->commdt; ?></td>

<td>

<a style="text-decoration: none;" href="dwnldltr.php?id=<?php echo $fetch_loa->id; ?>&&download_file=<?php echo $ltr->upldltr; ?>"><strong><?php echo $ltr->upldltr; ?></strong></a>

</td>

</tr>

</tbody>

<?php

$sl++;

}

} else { ?>

<tbody>

<tr>

<td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td>

</tr>

</tbody>

<?php } ?>

</table>

</div>

</div>

</div>



<?php }else{

}?>
<!-- LOA END -->

<hr>

<!-- GA START -->
<?php if($ga_count != 0){?>



<legend><h5><b style="color: #148c98; margin-left: 20px;">AGREEMENT Entry Details</b></h5></legend>

<div class="col-lg-12">

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>EMD RETURNED : </label>

<?php echo $fetch_ga->emd_return; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>FOLLOW UP LETTER : </label>

<a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_ga->id; ?>&&download_file=<?php echo $fetch_ga->lowup_latter_doc; ?>"><strong><?php echo $fetch_ga->lowup_latter_doc; ?></strong></a>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>DATE : </label>

<?php echo $fetch_ga->flowup_date; ?>
</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>NEW TEST REPIORT REQ : </label>

<?php echo $fetch_ga->req; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>REQ REPORT: </label>

<?php echo $fetch_ga->req_report; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>UPLOAD Report: </label>

<a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch_ga->id; ?>&&download_file=<?php echo $fetch_ga->agreement_doc; ?>"><strong><?php echo $fetch_ga->agreement_doc; ?></strong></a>


</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>AGGREMENT LETTER NO : </label>

<?php echo $fetch_ga->agreement_latter; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>AGGREMENT LETTER DATE : </label>

<?php echo $fetch_ga->agreement_date; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>AGGREMENT LETTER DOCUMENT : </label>

<a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->upldloa; ?>"><strong><?php echo $fetch->upldloa; ?></strong></a>


</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>AGREMENT ORIGINAL HARD COPY RECEVIED : </label>

<?php echo $fetch_ga->hard_copy_handover; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>RECVD DATE BY TENDER : </label>

<?php echo $fetch_ga->rec_date_tender; ?>

</div>

</div>

<div class="col-lg-6 col-md-6">

<div class="form-group">

<label>HANDED OVER TO : </label>

<?php echo $fetch_ga->hard_copy_handover_to;?>

</div>

</div>


</div>  

</fieldset>
<?php } else{

}?>
</div>
<!-- AG END -->
</div>

<div style="text-align: right;">
<?php
$query_loi = mysqli_query($con, "SELECT * FROM `tend_loi` WHERE `order_entry_id` = '$fetch->unique_code'");
$loi_count = mysqli_num_rows($query_loi);
if($loi_count != 0){
  $loi=mysqli_fetch_object($query_loi);
  $loi_status = $loi->status_loi;
}else{
  $loi_no = '';
}
$query_loa = mysqli_query($con, "SELECT * FROM `tend_loa` WHERE `order_entry_id` = '$fetch->unique_code'");
$loa_count = mysqli_num_rows($query_loa);
if($loa_count != 0){
  $loa=mysqli_fetch_object($query_loa);
  $loa_status = $loa->status;
}else{
  $loa_no = '';
}
$query_ga = mysqli_query($con, "SELECT * FROM `tend_ga` WHERE `order_entry_id` = '$fetch->unique_code'");
$ga_count = mysqli_num_rows($query_ga);
if($ga_count != 0){
  $ga=mysqli_fetch_object($query_ga);
  $ag_status = $ga->approval_status;
}else{
  $ag_no = '';
}
 ?>
<!-- LOI START -->
<?php
 if($loi_count != 0){
  if($loi_status == 0){
    if(in_array($_SESSION['ERP_SESS_ID'], array($loi_acess->frstgemp,$loi_acess->scstgemp))){
?>
      <button class="btn btn-warning btn-xs" data-title="1" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_loi(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-type="<?php echo $fetch->unique_code; ?>" data-title="4" onclick = "reject_loi(this)">Reject</button>
<?php
    }
  }else if($loi_status == 1){
    if(in_array($_SESSION['ERP_SESS_ID'], array($loi_acess->thstgemp, 42))){
?>
      <button class="btn btn-success btn-xs" data-title ="2" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_loi(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-type="<?php echo $fetch->unique_code; ?>" data-title ="4" onclick = "reject_loi(this)">Reject</button>
      
<?php
    }
  }
}
?>
<script>

function approve_loi(id)
{
  if (confirm('Are you sure you want to Approve this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'loi';
    // console.log(unik_id+', '+approve_data+', '+stage);
    // return false;
    $.ajax({
      url:"aprove_order_entry.php",
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        console.log(response);
        window.location.reload();
      }
    });
  }
}
function reject_loi(id)
{
  if (confirm('Are you sure you want to Reject this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'loi';
    $.ajax({
      url:"reject_order_entry.php",
      data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}

</script>
<!-- LOI END -->

<!-- LOA START -->
<?php
if($loi_count == 0 && $loa_count != 0){
  if($loa_status == 0){
    if(in_array($_SESSION['ERP_SESS_ID'], array($loa_acess->frstgemp,$loa_acess->scstgemp))){
?>
      <button class="btn btn-warning btn-xs" data-title="1"  data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_loa(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-type="<?php echo $fetch->unique_code; ?>" data-title="4" onclick = "reject_loa(this)">Reject</button>
      
<?php
    }
  }else if($loa_status == 1){
    if(in_array($_SESSION['ERP_SESS_ID'], array($loa_acess->thstgemp, 42))){
?>
      <button class="btn btn-success btn-xs" data-title="2" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_loa(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-type="<?php echo $fetch->unique_code; ?>" data-title="4" onclick = "reject_loa(this)">Reject</button>
<?php
    }
  } 
}

if($loi_count != 0 && $loa_count != 0 && $loi_status == 2){
  if($loa_status == 0){
    if(in_array($_SESSION['ERP_SESS_ID'], array($loa_acess->frstgemp,$loa_acess->scstgemp))){
?>
      <button class="btn btn-warning btn-xs" data-title="1" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_loa(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php echo $fetch->unique_code; ?>" onclick = "reject_loa(this)">Reject</button>
<?php
    }
  }else if($loa_status == 1){
    if(in_array($_SESSION['ERP_SESS_ID'], array($loa_acess->thstgemp, 42))){
?>  
      <button class="btn btn-success btn-xs" data-title="2" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_loa(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php echo $fetch->unique_code; ?>" onclick = "reject_loa(this)">Reject</button>
<?php
    }
  } 
}
?>
<script>
  function approve_loa(id)
{
  if (confirm('Are you sure you want to Approve this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'loa';
    $.ajax({
      url:"aprove_order_entry.php",
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}

function reject_loa(id){
  if (confirm('Are you sure you want to Reject this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title')
    var stage = 'loa';
    $.ajax({
      url:"reject_order_entry.php",
      data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}
</script>
<!-- LOA END -->

<!-- AG START -->
<?php
if($loi_count == 0 && $loa_count == 0 && $ga_count != 0){
  if($ag_status == 0){
    if(in_array($_SESSION['ERP_SESS_ID'], array($ag_acess->frstgemp,$ag_acess->scstgemp))){
?>
    <button class="btn btn-warning btn-xs" data-title="1" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_ga(this)">Approve</button>
    <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php echo $fetch->unique_code; ?>" onclick = "reject_ga(this)">Reject</button>
<?php
    }
  }else if($ag_status == 1){
    if(in_array($_SESSION['ERP_SESS_ID'], array($ag_acess->thstgemp, 42))){
?>
      <button class="btn btn-success btn-xs" data-title="2" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_ga(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php echo $fetch->unique_code; ?>" onclick = "reject_ga(this)">Reject</button>
<?php
    }
  } 
}
?>
<?php
if($loa_count != 0 && $ga_count != 0 && $loa_status == 2){
  if($ag_status == 0){
    if(in_array($_SESSION['ERP_SESS_ID'], array($ag_acess->frstgemp,$ag_acess->scstgemp))){
?>
      <button class="btn btn-warning btn-xs" data-title="1" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_ga(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php echo $fetch->unique_code; ?>" onclick = "reject_ga(this)">Reject</button>
<?php
    }
  }else if($ag_status == 1){
    if(in_array($_SESSION['ERP_SESS_ID'], array($ag_acess->thstgemp, 42))){
?>
      <!-- <input type="hidden" id="unik_id" value="<?php echo $fetch->unique_code; ?>"> -->
      <button class="btn btn-success btn-xs" data-title="2" data-type="<?php echo $fetch->unique_code; ?>" onclick = "approve_ga(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php echo $fetch->unique_code; ?>" onclick = "reject_ga(this)">Reject</button>
<?php
    }
  }
}
?>
<script>
  function approve_ga(id)
{
  if (confirm('Are you sure you want to Approve this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'ga';
    $.ajax({
      url:"aprove_order_entry.php",
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}
function reject_ga(id)
{
  if (confirm('Are you sure you want to Reject this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'ga';
    $.ajax({
      url:"reject_order_entry.php",
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}
</script>
</div><br/>
<!-- AG END -->

    </div>


<!-- //Body Ends Here -->    	



</div>

<!-- /.row -->



</div>

<!-- /#page-wrapper -->



<?php require_once('../footer.php'); ?>



</div>

<!-- /#wrapper -->       



<!-- Metis Menu Plugin JavaScript -->

<script src="../js/metisMenu.min.js"></script>



<!-- Custom Theme JavaScript -->

<script src="../js/startmin.js"></script>

<script>    

function approve_loi(id)

{
    
if (confirm('Are you sure you want to Approve this?')) {
var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title');
var stage = 'loi';
// console.log(unik_id+', '+approve_data+', '+stage);
// return false;
$.ajax({

url:"aprove_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
    console.log(response);
window.location.reload();
}

});

}           

} 

</script>
<script>    

function approve_loa(id)

{
    
    if (confirm('Are you sure you want to Approve this LOA?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'loa';
$.ajax({

url:"aprove_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>

<script>    

function approve_ga(id)

{
    
    if (confirm('Are you sure you want to Approve this?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'ga';
$.ajax({

url:"aprove_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>




<script>    

function reject_loi(id)

{
    
    if (confirm('Are you sure you want to Reject this?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'loi';
$.ajax({

url:"tender/reject_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>
<script>    

function reject_loa(id)

{
    
    if (confirm('Are you sure you want to Reject this?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'loa';
$.ajax({

url:"tender/reject_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>

<script>    

function reject_ga(id)

{
    
    if (confirm('Are you sure you want to Reject this?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'ga';
$.ajax({

url:"tender/reject_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>

<script>
/*
function approve_loi(id)
{
  if (confirm('Are you sure you want to Approve this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'loi';
    // console.log(unik_id+', '+approve_data+', '+stage);
    // return false;
    $.ajax({
      url:"aprove_order_entry.php",
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        console.log(response);
        window.location.reload();
      }
    });
  }
}

function approve_loa(id)
{
  if (confirm('Are you sure you want to Approve this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'loa';
    $.ajax({
      url:"aprove_order_entry.php",
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}

function approve_ga(id)
{
  if (confirm('Are you sure you want to Approve this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'ga';
    $.ajax({
      url:"aprove_order_entry.php",
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}

function reject_loi(id)
{
  if (confirm('Are you sure you want to Reject this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'loi';
    $.ajax({
      url:"reject_order_entry.php",
      data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}

function reject_loa(id)
{
  if (confirm('Are you sure you want to Reject this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'loa';
    $.ajax({
      url:"reject_order_entry.php
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}

function reject_ga(id)
{
  if (confirm('Are you sure you want to Reject this?')) {
    var unik_id = id.getAttribute('data-type');
    var approve_data = id.getAttribute('data-title');
    var stage = 'ga';
    $.ajax({
      url:"reject_order_entry.php",
      data:{approve_data:approve_data, unik_id:unik_id, stage:stage},
      type:'POST',
      success:function(response) {
        window.location.reload();
      }
    });
  }
}
*/
</script>

</body>

</html>
 <!-- 
            ::Page Nomenclature::

            # Module Name: Tender
            # Page Name: vworderentry_new.php
            # About Page: For all data view.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-12-10

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: tend_orderentry,tend_ga,tend_loa,tend_loi,tend_loi_amt,tend_orderentry_letters.
        -->


