<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
?>
<!-- 
::Page Nomenclature::

# Module Name: Tender Module <Tender JV Client>
# Page Name: vwjvclnt_agrmt.php <self page name>
# About Page: To see all jv client Details.
        
# Creation By: Reemarani Prusty <who created the page>
# Creation Date: 2021-08-18 <page creation date>

# Linked Page(s): vwjv_agrement.php,editjv_client.php <pages name that link with this page>

-->  
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>View JV Client : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> -->
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->

    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>
 <style type="text/css">
   .tabs-left {
  border-bottom: none;
  border-right: 1px solid #ddd;
}

.tabs-left>li {
  float: none;
 margin:0px;
  
}

.tabs-left>li.active>a,
.tabs-left>li.active>a:hover,
.tabs-left>li.active>a:focus {
  border-bottom-color: #ddd;
  border-right-color: transparent;
  background:#f90;
  border:none;
  border-radius:0px;
  margin:0px;
}
.nav-tabs>li>a:hover {
    /* margin-right: 2px; */
    line-height: 1.42857143;
    border: 1px solid transparent;
    /* border-radius: 4px 4px 0 0; */
}
.tabs-left>li.active>a::after{content: "";
    position: absolute;
    top: 10px;
    right: -10px;
    border-top: 10px solid transparent;
  border-bottom: 10px solid transparent;
  
  border-left: 10px solid #f90;
    display: block;
    width: 0;}
 </style>

<?php $basicid= $_GET['bid']; ?>

  <script type="text/javascript">

  $(document).ready(function(){

    $('#vwhb<?php echo $basicid; ?>').show();

    $('#vwscnd<?php echo $basicid; ?>').hide();

    $("#vwhb<?php echo $basicid; ?>").click(function(){

      $('#nvopt<?php echo $basicid; ?>').toggle('show');

      $('#dvoprt<?php echo $basicid; ?>').addClass('col-sm-12');

    $('#vwscnd<?php echo $basicid; ?>').show();

    $('#vwhb<?php echo $basicid; ?>').hide();

    });

     $("#vwscnd<?php echo $basicid; ?>").click(function(){ 

      $('#nvopt<?php echo $basicid; ?>').toggle('show');

       $('#dvoprt<?php echo $basicid; ?>').removeClass('col-sm-12');

      $('#vwhb<?php echo $basicid; ?>').show();

      $('#vwscnd<?php echo $basicid; ?>').hide();

     });

  });

</script>
  </head>

  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
           
      <?php require_once('../header.php'); // include Header Portion ?>
             
      <?php require_once('../menu.php'); // include Menu Portion ?>
          
      </nav>
       <?php 
    $id = $_GET['bid'];
    $qrbi = mysqli_query($con,"SELECT * FROM `tend_jv_client_basic_info` WHERE `id`=".$id);
    $fetchbi = mysqli_fetch_object($qrbi);

   $qrcd = mysqli_query($con,"SELECT * FROM `tend_jv_client_company_dtls` WHERE `basic_id`=".$id);
   $fetchcd = mysqli_fetch_object($qrcd);

    $qrmd = mysqli_query($con,"SELECT * FROM `tend_jv_client_manpower_dtls` WHERE `basic_id`=".$id);
    $fetchmd = mysqli_fetch_object($qrmd);



       ?>
      <div id="page-wrapper">

        <div class="row">

          <div class="col-lg-12">
           
             <h4 class="page-header" style="color: #752c2c;">View JV Client</h4>

          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">

        <!-- Body Starts Here -->
        <?php
        $shrid= $_GET['srch_id'];
        ?>
        <span style="float:right;">
       
          <a href="vwjv_agrement.php?srch_id=<?php echo $shrid; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
        </span>
      
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

            <?php if(isset($_GET['bid'])){ ?>    
            
         <button type="button" id="vwhb<?php echo $basicid; ?>"><i class="fa fa-arrow-left"></i></button>

         <button type="button" id="vwscnd<?php echo $basicid; ?>"><i class="fa fa-arrow-right"></i></button>

       <?php } ?>

        <span style="float:right;">

          <a href="editjv_jvclent.php?basic_id=<?php echo $fetchbi->id; ?>&srch_id=<?php echo $shrid; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Update</b></a>

        </span>

            <fieldset style="margin-left: 10px;">

              <br><br>
               <div  class="col-sm-12">
       
        <hr/>

        <div id="nvopt<?php echo $basicid; ?>" class="col-xs-3"> <!-- required for floating -->
          <!-- Nav tabs -->
          <ul class="nav nav-tabs tabs-left sideways">

            <li class="active"><a href="#basic-v" data-toggle="tab">Basic Information</a></li>

            <li class="abc"><a href="#company-v" data-toggle="tab">Company Details</a></li>

            <li class="abc"><a href="#manpower-v" data-toggle="tab">Manpower Details</a></li>

            <li class="abc"><a href="#credential-v" data-toggle="tab">Credential Details</a></li>

            <li class="abc"><a href="#financial-v" data-toggle="tab">Financial Reports</a></li>

          </ul>

        </div>

        <div id="dvoprt<?php echo $basicid; ?>" class="col-xs-9">
          <!-- Tab panes -->
          <div class="tab-content">

            <div class="tab-pane active" id="basic-v">

           <legend>Basic Information</legend>

             <div class="col-lg-12">

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_companynm">Company Name: </label>

                     <?php echo $fetchbi->cmp_name; ?>

                  </div>      

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_address">Address: </label>

                     <?php echo $fetchbi->b_address; ?>

                  </div>         

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="line_o">Line 1: </label>

                     <?php echo $fetchbi->line_one; ?>

                  </div>      

               </div>

             </div>

          <div class="col-lg-12">

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="line_t">Line 2:</label>

                     <?php if(isset($fetchbi->line_two)) {echo $fetchbi->line_two;} ?>

                  </div> 

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="line_th">Line 3:</label>

                     <?php if(isset($fetchbi->line_three)) {echo $fetchbi->line_three;} ?>

                  </div>  

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_pin">Pin:</label>

                     <?php if(isset($fetchbi->b_pin)) {echo $fetchbi->b_pin;} ?>

                  </div>  

               </div>

             </div>

              <div class="col-lg-12">

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_state">State:</label>

                   <?php
                     $sql_fetch = mysqli_query($con,"SELECT x.*, z.sname FROM `tend_jv_client_basic_info` x,`tend_state` z WHERE x.`b_state`=z.`id` AND x.`status`='1' AND x.`id`='$id'");
                     $fetchbs= mysqli_fetch_object($sql_fetch);
                    ?>

                     <?php echo $fetchbs->sname; ?>

                  </div>   

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_dist">Dist: </label>

                   <?php
                     $sql_fetchd = mysqli_query($con,"SELECT x.*, z.dname FROM `tend_jv_client_basic_info` x,`tend_district` z WHERE x.`b_dist`=z.`id` AND x.`status`='1' AND x.`id`='$id'");
                     $fetchbd= mysqli_fetch_object($sql_fetchd);
                    ?>

                     <?php if(isset($fetchbd->b_dist)) {echo $fetchbd->dname;} ?>

                  </div> 

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_cntpr">Contact Person:</label>

                     <?php echo $fetchbi->b_cntperson; ?>

                  </div>    

               </div>

             </div>

              <div class="col-lg-12"> 

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_disg">Designation:</label>

                     <?php echo $fetchbi->b_designa; ?>

                  </div> 

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_cntno">Contact Number: </label>

                     <?php echo $fetchbi->b_cntno; ?>

                  </div> 

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_altcnt">alternate contact:</label>

                     <?php if(isset($fetchbi->b_altcnt)) {echo $fetchbi->b_altcnt;}?>

                  </div> 

               </div>

             </div>

              <div class="col-lg-12"> 

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_email">Email:</label>

                     <?php echo $fetchbi->b_email; ?>

                  </div> 

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="bi_tbussiness">Type Of Bussiness: </label>

                     <?php echo $fetchbi->b_business; ?>

                  </div>

               </div>

               <div class="col-lg-12">

                    <div class="form-group">

                             <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Address:</th>

                                </tr>

                              </thead>

                                <?php
                                $id= $_GET['bid'];
                                $sl = 1;
                                $bothra = mysqli_query($con, "SELECT * FROM `tend_jv_client_basic_othadres` WHERE `basicmn_id`='$id'");
                                $countothr = mysqli_num_rows($bothra);

                                if ($countothr > 0) {
                               while ($fetchbo = mysqli_fetch_object($bothra)) {
                              ?>    

                          <tbody>  

                          <tr>

                          <td><?php echo $sl; ?></td>

                          <td>
                          <strong><?php echo $fetchbo->othr_address; ?></strong>
                          </td>

                          </tr>     

                         </tbody>

                            <?php $sl++; } } else { ?>

                        <tbody>

                          <tr>

                          <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>
                        </tr>

                        </tbody>

                      <?php } ?>

                      </table>

                  </div>

                </div>

             </div>
          
            </div>

            <div class="tab-pane" id="company-v">

              <legend>Company Details</legend>

             <div class="col-lg-12">

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_cin">CIN: </label>

                     <?php if(isset($fetchcd->cin_cd)) {echo $fetchcd->cin_cd;} ?>

                  </div>  

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_nm">Company Name: </label>

                     <?php if(isset($fetchcd->cmpnm_cd)) {echo $fetchcd->cmpnm_cd;} ?>

                  </div>  

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_stus">Comapny Status:</label>

                     <?php if(isset($fetchcd->cmpst_cd)) {echo $fetchcd->cmpst_cd;} ?>

                  </div>  

               </div>

             </div>

              <div class="col-lg-12">

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_roc">RoC: </label>

                     <?php if(isset($fetchcd->roc_cd)) {echo $fetchcd->roc_cd;} ?>

                  </div>  

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_rgstno">Registration Number:</label>

                     <?php if(isset($fetchcd->rgstno_cd)) {echo $fetchcd->rgstno_cd;} ?>

                  </div>    

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_ctg">Company Category:</label>

                     <?php if(isset($fetchcd->cmpnyct_cd)) {echo $fetchcd->cmpnyct_cd;} ?>

                  </div> 

               </div>

             </div>

              <div class="col-lg-12">

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_sub_ctg">Company Sub Category: </label>

                     <?php if(isset($fetchcd->cmp_subct_cd)) {echo $fetchcd->cmp_subct_cd;} ?>

                  </div>

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_cls">Class of Company: </label>

                     <?php if(isset($fetchcd->cls_cmp_cd)) {echo $fetchcd->cls_cmp_cd;} ?>

                  </div>         

               </div>

               <?php if(isset($fetchcd->cls_cmp_cd)){ ?>

                <?php if($fetchcd->cls_cmp_cd == "Private") { ?>

                <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">  

               <legend><h6><strong>Private</strong></h6></legend>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmpregf">Registration Of Firm: </label>

                     <?php if(isset($fetchcd->prv_rgfcd)) {echo $fetchcd->prv_rgfcd;} ?>

                  </div>    

               </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmprupl">Upload:</label>

                   <?php if(isset($fetchcd->prv_rupcd)){ ?>

                     <a style="text-decoration: none;" href="dwnljvclientprg.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->prv_rupcd; ?>"><strong><?php echo $fetchcd->prv_rupcd; ?></strong></a>

                   <?php } ?>

                  </div>  

               </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmppdd">Private Deed:</label>

                     <?php if(isset($fetchcd->prv_pdcd)) {echo $fetchcd->prv_pdcd;} ?>

                  </div>         

               </div>

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmp_ctg">Upload:</label>

                   <?php if(isset($fetchcd->prv_pdup)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntpvpd.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->prv_pdup; ?>"><strong><?php echo $fetchcd->prv_pdup; ?></strong></a>

                   <?php } ?>

                  </div> 

               </div>

              </div>

            <?php } else if($fetchcd->cls_cmp_cd == "Partnership"){ ?>

              <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">  

               <legend><h6><strong>Partnership</strong></h6></legend>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmptregf">Registration Of Firm: </label>

                     <?php if(isset($fetchcd->ptr_rof)) {echo $fetchcd->ptr_rof;} ?>

                  </div>

               </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmptrupl">Upload:</label>

                   <?php if(isset($fetchcd->ptr_rupld)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntptrrg.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->ptr_rupld; ?>"><strong><?php echo $fetchcd->ptr_rupld; ?></strong></a>

                   <?php } ?>

                  </div>   

               </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmptrd">Partnership Deed:</label>

                     <?php if(isset($fetchcd->ptr_pded)) {echo $fetchcd->ptr_pded;} ?>

                  </div>   

               </div>

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmptrpd">Upload:</label>

                   <?php if(isset($fetchcd->ptr_pupd)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntptpd.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->ptr_pupd; ?>"><strong><?php echo $fetchcd->ptr_pupd; ?></strong></a>

                   <?php } ?>

                  </div>  

               </div>

              </div>

              <?php } else if($fetchcd->cls_cmp_cd == "Proprietorship"){ ?>

              <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">  

                <legend><h6><strong>Proprietorship</strong></h6></legend>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmproegf">Registration Of Firm: </label>

                     <?php if(isset($fetchcd->pro_rfirm)) {echo $fetchcd->pro_rfirm;} ?>

                  </div>  

               </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="crprogupl">Upload:</label>

                    <?php if(isset($fetchcd->pro_rupldcd)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntptnrg.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->pro_rupldcd; ?>"><strong><?php echo $fetchcd->pro_rupldcd; ?></strong></a>

                   <?php } ?>

                  </div>    

               </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmptrd">Proprietorship Deed:</label>

                     <?php if(isset($fetchcd->pro_pded)) {echo $fetchcd->pro_pded;} ?>

                  </div>      

               </div>

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmptrpd">Upload:</label>

                    <?php if(isset($fetchcd->pro_pupld)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntpnpd.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->pro_pupld; ?>"><strong><?php echo $fetchcd->pro_pupld; ?></strong></a>

                   <?php } ?>

                  </div>   

               </div>

              </div>

                <?php } else if($fetchcd->cls_cmp_cd == "Private Limited") { ?>

                <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;"> 

                <br>  

                <legend><h6><strong>Private Limited</strong></h6></legend>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plcoi">Cretificate Of Incorpation: </label>

                     <?php if(isset($fetchcd->pl_rfirm)) {echo $fetchcd->pl_rfirm;} ?>

                  </div>     

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plrgupl">Upload:</label>

                   <?php if(isset($fetchcd->pl_ruplcd)){ ?>

                     <a style="text-decoration: none;" href="dwjvclientplreg.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->pl_ruplcd; ?>"><strong><?php echo $fetchcd->pl_ruplcd; ?></strong></a>

                   <?php } ?>

                  </div>   

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plmoa">MOA:</label>

                     <?php if(isset($fetchcd->pl_plded)) {echo $fetchcd->pl_plded;} ?>

                  </div> 

               </div>

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plmoaup">Upload:</label>

                    <?php if(isset($fetchcd->pl_plupld)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntplmoa.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->pl_plupld; ?>"><strong><?php echo $fetchcd->pl_plupld; ?></strong></a>

                   <?php } ?>

                  </div>   

               </div>

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plaoa">AOA:</label>

                     <?php if(isset($fetchcd->pl_aoat)) {echo $fetchcd->pl_aoat;} ?>

                  </div>         

               </div>

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_ctg">Upload:</label>

                    <?php if(isset($fetchcd->upl_apvtl)){ ?>

                    <a style="text-decoration: none;" href="dwjvclntplaoa.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->upl_apvtl; ?>"><strong><?php echo $fetchcd->upl_apvtl; ?></strong></a>

                  <?php } ?>

                  </div>      

               </div>

             </div>

           <?php }elseif ($fetchcd->cls_cmp_cd == "Limited") { ?>

            <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">   

                <legend><h6><strong>Limited</strong></h6></legend>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="lmcoi">Cretificate Of Incorpation: </label>

                     <?php if(isset($fetchcd->lm_rfirm)) {echo $fetchcd->lm_rfirm;} ?>

                  </div>         

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plrgupl">Upload:</label>

                      <?php if(isset($fetchcd->lm_ruplcd)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntlmcoi.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->lm_ruplcd; ?>"><strong><?php echo $fetchcd->lm_ruplcd; ?></strong></a>

                   <?php } ?>

                  </div>        

               </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plmoa">MOA:</label>

                     <?php if(isset($fetchcd->lm_lded)) {echo $fetchcd->lm_lded;} ?>

                  </div> 

               </div>

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plmoaup">Upload:</label>

                      <?php if(isset($fetchcd->lm_ldupld)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntlmoa.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->lm_ldupld; ?>"><strong><?php echo $fetchcd->lm_ldupld; ?></strong></a>

                   <?php } ?>

                  </div>  

               </div>

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="plaoa">AOA:</label>

                     <?php if(isset($fetchcd->lm_aoa)) {echo $fetchcd->lm_aoa;} ?>

                  </div>

               </div>

               <div class="col-lg-4">

                 <div class="form-group">

                   <label for="cmp_ctg">Upload:</label>

                      <?php if(isset($fetchcd->updl_alm)){ ?>

                    <a style="text-decoration: none;" href="dwjvclntlmaoa.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->updl_alm; ?>"><strong><?php echo $fetchcd->updl_alm; ?></strong></a>

                  <?php } ?>

                  </div>     

               </div>

             </div>

              <?php } ?>

            <?php } ?>   

             </div>

              <div class="col-lg-12">

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmp_incr">Date of Incorporation:</label>

                     <?php if(isset($fetchcd->dt_incp_cd)) {echo $fetchcd->dt_incp_cd;} ?>

                  </div>

               </div>

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmp_age">Age of Company: </label>

                     <?php if(isset($fetchcd->age_cmp_cd)) {echo $fetchcd->age_cmp_cd;} ?>

                  </div>         

               </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmp_actv">Activity: </label>

                     <?php if(isset($fetchcd->activ_cd)) {echo $fetchcd->activ_cd;} ?>

                  </div>       

               </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmp_prof">Company Profile: </label>

                    <?php if(isset($fetchcd->cmpprf_cd)){ ?>

                     <a style="text-decoration: none;" href="dwjvclcmpprf.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->cmpprf_cd; ?>"><strong><?php echo $fetchcd->cmpprf_cd; ?></strong></a>

                   <?php } ?>

                  </div>   

               </div>

             </div>

             <div class="col-lg-12">

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmp_lnk">Company Link: </label>

                     <?php if(isset($fetchcd->cmplnk_cd)) {echo $fetchcd->cmplnk_cd;} ?>

                  </div> 

               </div>

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="panc">Pan:</label>

                     <?php if(isset($fetchcd->uppan_cd)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntcmpan.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->uppan_cd; ?>"><strong><?php echo $fetchcd->uppan_cd; ?></strong></a>

                   <?php } ?>

                  </div>   

               </div>

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="msmec">MSME: </label>

                    <?php if(isset($fetchcd->upmsme_cd)){ ?>

                     <a style="text-decoration: none;" href="dwjvclntcmsme.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->upmsme_cd; ?>"><strong><?php echo $fetchcd->upmsme_cd; ?></strong></a>

                   <?php } ?>

                  </div> 

               </div>

               
             </div>

            <div class="col-lg-12">

              <div class="col-lg-4">

                 <div class="form-group">

                   <label for="gstc">GST: </label>

                    <?php if(isset($fetchcd->upgst_cd)){ ?>

                    <a style="text-decoration: none;" href="dwjvclntcgst.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->upgst_cd; ?>"><strong><?php echo $fetchcd->upgst_cd; ?></strong></a>

                  <?php } ?>

                  </div>

               </div>

              <div class="col-lg-4">

                 <div class="form-group">

                   <label for="contlc">Contractor Licence: </label>

                    <?php if(isset($fetchcd->upcntlis_cd)){ ?>
                    <a style="text-decoration: none;" href="dwjvclntcntorl.php?id=<?php echo $fetchcd->id; ?>&&download_file=<?php echo $fetchcd->upcntlis_cd; ?>"><strong><?php echo $fetchcd->upcntlis_cd; ?></strong></a>

                  <?php } ?>

                  </div>   

               </div>  

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="ltighia">Litigation History If Any: </label>

                    <?php if(isset($fetchcd->litigh_cd)){ echo $fetchcd->litigh_cd;} ?>

                  </div>

               </div>  

              </div>

              <div class="col-lg-12">

                    <div class="col-lg-8">

                      <div class="form-group">

                           <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Department:</th>

                                  <th>Litigation From:</th>

                                  <th>Litigation to:</th>

                                </tr>

                              </thead>

                                <?php

                                $sl = 1;

                                if(isset($fetchcd->id)){

                                  $cid= $fetchcd->id;
                                }
                                else{
                                  $cid='';
                                }

                                $cmltg = mysqli_query($con, "SELECT * FROM `tend_jv_client_cmp_ligttnhist` WHERE `cmp_id`='$cid'");
                                $count_lig = mysqli_num_rows($cmltg);


                                if ($count_lig > 0) {

                               while ($getlig = mysqli_fetch_object($cmltg)) {

                              ?>            
                              <tbody>  

                              <tr>

                              <td><?php echo $sl; ?></td>

                              <td>
                              <strong><?php echo $getlig->cmp_deptm; ?></strong>
                              </td>

                              <td><strong><?php echo $getlig->ltg_form; ?></strong></td>

                              <td><strong><?php echo $getlig->ltg_to; ?></strong></td>

                              </tr>

                             </tbody>

                            <?php $sl++; } } else { ?>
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

                      <label>Other Attachments</label>

                         <div class="form-group">

                           <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Name:</th>

                                  <th>Attachments:</th>

                                </tr>
                              </thead>
                                <?php
                                $sl = 1;
                                if(isset($fetchcd->id)){
                                  $cid= $fetchcd->id;
                                }
                                else{
                                  $cid='';
                                }
                                $cmothinf = mysqli_query($con, "SELECT * FROM `tend_jv_client_company_otherinf` WHERE `cmpy_id`='$cid'");
                                $count_othi = mysqli_num_rows($cmothinf);

                                if ($count_othi > 0) {
                               while ($getothi = mysqli_fetch_object($cmothinf)) {
                              ?>            
                              <tbody>

                              <tr>

                              <td><?php echo $sl; ?></td>

                              <td><strong><?php echo $getothi->othename; ?></strong></td>

                              <td><strong><a href="dwjvclntcothrimfor.php?id=<?php echo $getothi->id; ?>&&download_file=<?php echo $getothi->upldothr; ?>"><?php echo $getothi->upldothr; ?></a></strong></td>

                              </tr>    

                             </tbody>

                            <?php $sl++; } } else { ?>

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
            <div class="tab-pane" id="manpower-v">

              <legend>Manpower Details</legend>

                     <div class="col-lg-12">   

                          <div class="form-group">

                             <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>
                                  <th>Name:</th>
                                  <th>Designation:</th>
                                  <th>Experience:</th>
                                  <th>Contact:</th>
                                  <th>Alt Contact:</th>
                                  <th>Email</th>
                                  <th>Attachments Of CV</th>

                                </tr>

                              </thead>
                                <?php
                                $sl = 1;
                                if(isset($fetchmd->id)){
                                 $manpwid =$fetchmd->id;
                              } else{
                                 $manpwid='';
                              }
                                $mndtlqr = mysqli_query($con, "SELECT * FROM `tend_jv_mnpr_apnd` WHERE `md_id`='$manpwid'");
                                $count_mndt = mysqli_num_rows($mndtlqr);

                                if ($count_mndt > 0) {
                               while ($getmndtls = mysqli_fetch_object($mndtlqr)) {
                              ?>            
                          <tbody>

                          <tr>

                          <td><?php echo $sl; ?></td>

                          <td>
                          <strong><?php echo $getmndtls->name_md; ?></strong>
                          </td>

                          <td><strong><?php echo $getmndtls->desgnt_md; ?></strong></td>

                          <td><strong><?php echo $getmndtls->exp_mn; ?></strong></td>

                          <td><strong><?php echo $getmndtls->cnt_md; ?></strong></td>

                          <td><strong><?php echo $getmndtls->altcnt_md; ?></strong></td>

                          <td><strong><?php echo $getmndtls->email_md; ?></strong></td>

                          <td><strong><a href="dwjvclntmnpdtl.php?id=<?php echo $getmndtls->id; ?>&&download_file=<?php echo $getmndtls->md_upld; ?>"><?php echo $getmndtls->md_upld; ?></a></strong></td>

                          </tr>       

                         </tbody>
                         
                            <?php $sl++; } } else { ?>
                        <tbody>
                          <tr>
                          <td colspan="8" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                        </tbody>
                      <?php } ?>
                      </table>
                  </div>                     
                </div>  

                <div class="col-lg-12">
                  <div class="col-lg-3">
                 <div class="form-group">
                   <label for="skl_lb">No. Of Skilled Labour:</label>
                     <?php if(isset($fetchmd->skld_lb)) { echo $fetchmd->skld_lb; } ?>
                  </div>         
               </div>
                <div class="col-lg-3">
                 <div class="form-group">
                   <label for="mn_non_skl">No. Of Non Skilled Labour: </label>
                     <?php if(isset($fetchmd->non_skl)){ echo $fetchmd->non_skl;} ?>
                  </div>         
               </div>
                <div class="col-lg-3">
                 <div class="form-group">
                   <label for="nos_staff">No. Of Office Staffs:</label>
                     <?php if(isset($fetchmd->ofic_staf)) {echo $fetchmd->ofic_staf;} ?>
                  </div>         
               </div>
               <div class="col-lg-3">
                 <div class="form-group">
                   <label for="nos_fild">No. Of field Staffs:</label>
                     <?php if(isset($fetchmd->fild_staf)) {echo $fetchmd->fild_staf;} ?>
                  </div>         
               </div>
                </div> 

            </div>
            <div class="tab-pane" id="credential-v">

                    <legend>Credential Details</legend> 
                      <div class="col-lg-12">      
                          <div class="form-group">
                             <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Segment:</th>
                                  <th>Dept:</th>
                                  <th>State:</th>
                                  <th>Capacity:</th>
                                  <th>Technology Used:</th>
                                  <th>Contact Value</th>
                                  <th>Experience cert</th>
                                  <th>Work Order</th>
                                </tr>
                              </thead>
                                <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $crdtlsqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_credential_apndetails` WHERE `basic_id`='$bid'");
                                $count_crdtl = mysqli_num_rows($crdtlsqury);

                                if ($count_crdtl > 0) {
                               while ($getcrdtl = mysqli_fetch_object($crdtlsqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $getcrdtl->sgm_crd; ?></strong>
                              </td>
                              <td><strong><?php echo $getcrdtl->dept_crd; ?></strong></td>
                              <td><strong><?php echo $getcrdtl->state_crd; ?></strong></td>
                              <td><strong><?php echo $getcrdtl->caty_crd; ?></strong></td>
                              <td><strong><?php echo $getcrdtl->tech_usd; ?></strong></td>
                              <td><strong><?php echo $getcrdtl->cntval; ?></strong></td>
                              <td><strong><a href="dwjvclntcexpcrtf.php?id=<?php echo $getcrdtl->id; ?>&&download_file=<?php echo $getcrdtl->expcrt; ?>"><?php echo $getcrdtl->expcrt; ?></a></strong></td>
                              <td><strong><a href="dwjvclntcwrkodr.php?id=<?php echo $getcrdtl->id; ?>&&download_file=<?php echo $getcrdtl->wrkod; ?>"><?php echo $getcrdtl->wrkod; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                                <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="8" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                        </table>
                     </div>                    
                </div>

            </div>
            <div class="tab-pane" id="financial-v">

                    <legend>Financial Details</legend>  
                       <div class="col-lg-12">
                        <div class="col-lg-6">
                         <label>Balance Sheet:</label>
                          <div class="form-group">
                            <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Financial Year:</th>
                                  <th>Attachments:</th>
                                </tr>
                              </thead>
                              <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $finblsqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_fbalancesht` WHERE `basic_id`='$bid'");
                                $cntbls = mysqli_num_rows($finblsqury);

                                if ($cntbls > 0) {
                               while ($getfbls = mysqli_fetch_object($finblsqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $getfbls->bls_finyr; ?></strong>
                              </td>
                              <td><strong><a href="dwjvclntfbls.php?id=<?php echo $getfbls->id; ?>&&download_file=<?php echo $getfbls->bls_att; ?>"><?php echo $getfbls->bls_att; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                            <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                         <?php } ?>
                        </table>
                      </div>
                    </div>
                        <div class="col-lg-6">
                         <label>Income Tax Return:</label>
                         <div class="form-group">
                           <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Financial Year:</th>
                                  <th>Attachments:</th>
                                </tr>
                              </thead>
                              <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $fintrqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_fincometaskr` WHERE `basic_id`='$bid'");
                                $cntitr = mysqli_num_rows($fintrqury);

                                if ($cntitr > 0) {
                               while ($getinctr = mysqli_fetch_object($fintrqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $getinctr->itr_finyr; ?></strong>
                              </td>
                              <td><strong><a href="dwjvclntfitrt.php?id=<?php echo $getinctr->id; ?>&&download_file=<?php echo $getinctr->itr_att; ?>"><?php echo $getinctr->itr_att; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                            <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                      </table>
                     </div>
                   </div>               
                </div>

                     <div class="col-lg-12">
                       <div class="col-lg-6">
                        <label>Credit Limit</label>
                         <div class="form-group">
                          <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Financial Year:</th>
                                  <th>Attachments:</th>
                                </tr>
                              </thead>
                              <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $fcrdlqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_fcredit_limit` WHERE `basic_id`='$bid'");
                                $cntclm = mysqli_num_rows($fcrdlqury);
                                if ($cntclm > 0) {
                               while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $getcrdlmt->crd_finyr; ?></strong>
                              </td>
                              <td><strong><a href="dwjvclntfcrdlm.php?id=<?php echo $getcrdlmt->id; ?>&&download_file=<?php echo $getcrdlmt->crd_att; ?>"><?php echo $getcrdlmt->crd_att; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                            <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                      </table>
                   </div>
                 </div>
                    <div class="col-lg-6">
                        <label>Cash Credit Limit</label>
                         <div class="form-group">
                          <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Financial Year:</th>
                                  <th>Attachments:</th>
                                </tr>
                              </thead>
                              <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $fcclmqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_fin_cashclimit` WHERE `basic_id`='$bid'");
                                $cntcclm = mysqli_num_rows($fcclmqury);
                                if ($cntcclm > 0) {
                               while ($getcclmt = mysqli_fetch_object($fcclmqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $getcclmt->ccl_finyr; ?></strong>
                              </td>
                              <td><strong><a href="dwjvclntfcshclim.php?id=<?php echo $getcclmt->id; ?>&&download_file=<?php echo $getcclmt->ccl_att; ?>"><?php echo $getcclmt->ccl_att; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                            <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                      </table>
                   </div>
                 </div>
               </div>

                    <div class="col-lg-12">
                       <div class="col-lg-6">
                        <label>Sovency Certificate Limit</label>
                         <div class="form-group">
                          <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Financial Year:</th>
                                  <th>Attachments:</th>
                                </tr>
                              </thead>
                              <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $fsclmqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_sovency_certificate_limit` WHERE `basic_id`='$bid'");
                                $cntsclm = mysqli_num_rows($fsclmqury);
                                if ($cntsclm > 0) {
                               while ($getsclmt = mysqli_fetch_object($fsclmqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $getsclmt->scl_finyr; ?></strong>
                              </td>
                              <td><strong><a href="dwjvclntfsvclm.php?id=<?php echo $getsclmt->id; ?>&&download_file=<?php echo $getsclmt->scl_att; ?>"><?php echo $getsclmt->scl_att; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                            <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                      </table>
                   </div>
                 </div>
                    <div class="col-lg-6">
                        <label>Turnover Summary Sheet</label>
                         <div class="form-group">
                          <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Financial Year:</th>
                                  <th>Attachments:</th>
                                </tr>
                              </thead>
                              <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $ftsshqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_turnover_summary_sheet` WHERE `basic_id`='$bid'");
                                $cntsht = mysqli_num_rows($ftsshqury);
                                if ($cntsht > 0) {
                               while ($getsht = mysqli_fetch_object($ftsshqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $getsht->tos_finyr; ?></strong>
                              </td>
                              <td><strong><a href="dwjvclntftsht.php?id=<?php echo $getsht->id; ?>&&download_file=<?php echo $getsht->tos_att; ?>"><?php echo $getsht->tos_att; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                            <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                      </table>
                   </div>
                 </div>
               </div>

               <div class="col-lg-12">
                       <div class="col-lg-6">
                        <label>Net Worth</label>
                         <div class="form-group">
                          <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Financial Year:</th>
                                  <th>Attachments:</th>
                                </tr>
                              </thead>
                              <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $ftsshtqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_net_worth` WHERE `basic_id`='$bid'");
                                $cnttsysh = mysqli_num_rows($ftsshtqury);
                                if ($cnttsysh > 0) {
                               while ($gettsysh = mysqli_fetch_object($ftsshtqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $gettsysh->nw_finyr; ?></strong>
                              </td>
                              <td><strong><a href="dwjvclntfnetwth.php?id=<?php echo $gettsysh->id; ?>&&download_file=<?php echo $gettsysh->nw_att; ?>"><?php echo $gettsysh->nw_att; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                            <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                      </table>
                   </div>
                 </div>
                    <div class="col-lg-6">
                        <label>Working Capital</label>
                         <div class="form-group">
                          <table class="table table-bordered">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Financial Year:</th>
                                  <th>Attachments:</th>
                                </tr>
                              </thead>
                              <?php
                                $bid= $_GET['bid'];
                                $sl = 1;
                                $fwrkcqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_fworking_capital` WHERE `basic_id`='$bid'");
                                $cntwrkc = mysqli_num_rows($fwrkcqury);
                                if ($cntwrkc > 0) {
                               while ($getwrkcptl = mysqli_fetch_object($fwrkcqury)) {
                              ?>            
                              <tbody>                       
                              <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                              <strong><?php echo $getwrkcptl->wrc_finyr; ?></strong>
                              </td>
                              <td><strong><a href="dwjvclntfwrkcptl.php?id=<?php echo $getwrkcptl->id; ?>&&download_file=<?php echo $getwrkcptl->wrc_att; ?>"><?php echo $getwrkcptl->wrc_att; ?></a></strong></td>
                              </tr>                     
                             </tbody>
                            <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                      </table>
                   </div>
                 </div>
               </div>

          </div>
        </div>

        <div class="clearfix"></div>

      </div>
 
            </fieldset><br>

       

        </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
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

  </body>
</html>
