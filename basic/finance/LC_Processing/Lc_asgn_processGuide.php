<?php 
    require_once('../../auth.php');
    require_once('../../config.php');

    require_once('../../new_header.php'); //-  for header
    date_default_timezone_set("Asia/Calcutta"); //- for time zone
?>
<!--------------Script for Date timepicker------------------------------->

<script src="<?php echo SITE_URL;?>/basic/js/moment-with-locales.min.js"></script>
<script src="<?php echo SITE_URL;?>/basic/js/bootstrap-datetimepicker.min.js"></script>

<style>
    :root {
      --timeline-bg: #e9e9e9;
      --timeline-text: #3c3c3c;
      --timeline-accent: #ff4769;
      --timeline-title-size: 25px;
      --timeline-number-size: 8em;
      --timeline-padding: 15px;
      --timeline-title-indent: 25px;
      --timeline-radius: 5px;
      --timeline-z: 15;
    }
    .timeline {
      margin: 0 auto;
      overflow: hidden;
      position: relative;
      padding: 0;
      list-style-type: none;
    }
    .timeline .timeline-box {
      position: relative;
      float: left;
      clear: left;
      width: 45%;
      margin: 1em 2.5%;
      display: block;
      list-style-type: none;
      padding: var(--timeline-padding);
      background: var(--timeline-bg);
      z-index: var(--timeline-z);
      border-radius: var(--timeline-radius);
    }
    .timeline .timeline-box .timeline-title {
      color: var(--timeline-text);
      font-weight: 700;
      font-size: var(--timeline-title-size);
      float: left;
      padding-left: var(--timeline-title-indent);
    }
    .timeline .timeline-box .timeline-details {
      clear: both;
      padding-top: 5px;
    }
    .timeline .timeline-box span {
      position: absolute;
      top: -15px;
      right: 24px;
      font-size: var(--timeline-number-size);
      font-weight: 700;
      color: var(--timeline-accent);
      opacity: 0.1;
      z-index: -1;
    }

    @media all and (max-width: 600px) {
      .timeline .timeline-box {
        width: 100%;
        margin-left: 0;
        margin-right: 0;
      }
    }
    .timeline .timeline-box:hover:after {
      background: #ff4769;
    }
    @media all and (min-width: 650px) {
      .timeline .timeline-box:after {
        display: block;
        content: ' ';
        height: 9px;
        width: 9px;
        background: #fff;
        border-radius: 50%;
        position: absolute;
        right: -6.55%;
        top: 1.5em;
        border: 2px solid #ff4769;
      }
    }
    .timeline .timeline-box:first-child {
      margin-bottom: 2.5em;
    }
    .timeline .timeline-box:nth-of-type(1n):before {
      position: absolute;
      top: 15px;
      right: -10px;
      display: inline-block;
      border-top: 10px solid transparent;
      border-left: 10px solid #e9e9e9;
      border-right: 0 solid #e9e9e9;
      border-bottom: 10px solid transparent;
      content: " ";
    }
    .timeline .timeline-box:nth-of-type(2n) {
      float: right;
      clear: right;
    }
    .timeline .timeline-box:nth-of-type(2n):before {
      right: auto;
      left: -10px;
      position: absolute;
      top: 15px;
      display: inline-block;
      border-top: 10px solid transparent;
      border-right: 10px solid #e9e9e9;
      border-left: 0 solid #e9e9e9;
      border-bottom: 10px solid transparent;
      content: " ";
    }
    @media all and (min-width: 600px) {
      .timeline .timeline-box:nth-of-type(2n) {
        margin-top: 3em;
      }
    }
    .timeline .timeline-box:nth-child(2n):after {
      left: -6.5%;
      right: auto;
    }

    .timeline-box:hover, .timeline-box:focus {
      transform: translate(0, -5px);
      -webkit-transform: translate(0, -5px);
      -ms-transform: translate(0, -5px);
    }

    .timeline-box:hover, .timeline-box:focus {
      -webkit-box-shadow: 0px 3px 0px 0px #ff4769;
      -moz-box-shadow: 0px 3px 0px 0px #ff4769;
      box-shadow: 0px 3px 0px 0px #ff4769;
    }

    .timeline-box {
      transition: all 300ms ease-in-out;
      -webkit-transition: all 300ms ease-in-out;
      -moz-transition: all 300ms ease-in-out;
      -o-transition: all 300ms ease-in-out;
    }
    .steps-area {
      padding: 90px 0;
    }
</style>


<!--------------Script for Date timepicker------------------------------->
    <title>LC Assignment Process Guide: Suryam Group</title>

    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center"><?php if(isset($_GET['id'])) { echo "Process Guide to Update LC Assignment Request "; } else { echo "Process Guide to Add LC Assignment Request " ;} ?>
                        <span class="pull-right list_icon" style="font-size:25px" data-toggle="tooltip" data-placement="top" title="Back">
                            <a href="#" onclick="javascript:location.href ='lcasgnentry.php'"><i class="fa-1x fa-duotone fa-square-left"></i></a>
                        </span>
                    </h4>
                </div>     
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!-- <div class="panel panel-default"> -->
                    <div class="">
                        <div class="panel-heading text-center text-info">
                            <h4 class="fw-bolder m-0">Instruction</h4>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <ul class="timeline">
                                <li class="timeline-box wow fadeInLeft">
                                    <i class="icon-layers"></i>
                                    <p class="mb-0 timeline-title">STEP 1</p>
                                    <div class="timeline-details">
                                    <h5 class="m-0"> <ol> <li>Select the appropriate LC Number from the drop-down menu which are approved in LC Entry.</li> </ol>  </h5>
                                    </div>
                                    <span>1</span>
                                </li>
                                <li class="timeline-box wow fadeInRight">
                                    <i class="icon-chat"></i>
                                    <p class="timeline-title">STEP 2</p>
                                    <div class="timeline-details">
                                    <h5 class="m-0"> <ol>  <li>Verify the Letter of Credit (LC) number, the bank details, and the current LC amount.</li><li> The LC Amount Before Used should include all raised and approved funds but exclude any rejected amounts.</li><li>Please check the available balance carefully before raised any request.</li> </ol></h5>
                                    </div>
                                    <span>2</span>
                                </li>
                                <li class="timeline-box  wow fadeInLeft">
                                    <i class="icon-tools"></i>
                                    <p class="timeline-title">STEP 3</p>
                                    <div class="timeline-details">
                                    <h5 class="m-0"><ol><li>After Select the LC Number it fetch the invoice Drop Down Which are assign to this LC number with LC request and PO Number.</li><li>Select the invoice number from invoice dropdown which are related to lc number and PO number.</li></ol><br><b>Note:- If One Invoice assign with one LC Number it can't assign again with same lc, but it can assign with other lc number if it already assign in LC Request with coressponding PO.</b></h5>
                                    </div>
                                    <span>3</span>
                                </li>
                                <li class="timeline-box wow fadeInRight">
                                    <i class="icon-trophy"></i>
                                    <p class="timeline-title">STEP 4</p>
                                    <div class="timeline-details">
                                    <h5 class="m-0"><ol><li>No Need to Enter any amount now it take invoice amount as request amount automatically which is the request amount of this lc assignment.</li></ol></h5>
                                    </div>
                                    <span>4</span>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </section>      
    </div>
    <!-- /#page-wrapper -->




    <?php require_once('../../new_footer.php'); ?>
    


