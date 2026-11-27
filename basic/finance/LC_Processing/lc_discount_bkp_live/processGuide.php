<?php
require_once('../../../auth.php');
require_once('../../../config.php');

require_once('../../../new_header.php'); //-  for header
date_default_timezone_set("Asia/Calcutta"); //- for time zone
?>
<!--------------Script for Date timepicker------------------------------->

<script src="<?php echo SITE_URL; ?>/basic/js/moment-with-locales.min.js"></script>
<script src="<?php echo SITE_URL; ?>/basic/js/bootstrap-datetimepicker.min.js"></script>

<style>
  :root {
    --timeline-bg: #e9e9e9;
    --timeline-text: #3c3c3c;
    --timeline-accent: #ff4769;
    --timeline-title-size: 15px;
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

  .timeline-box:hover,
  .timeline-box:focus {
    transform: translate(0, -5px);
    -webkit-transform: translate(0, -5px);
    -ms-transform: translate(0, -5px);
  }

  .timeline-box:hover,
  .timeline-box:focus {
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
<title>LC Discounting Process Guide: Suryam Group</title>

<div id="page-wrapper">
  <section class="top-sec">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h5 class="alert-success p-3 text-center"><?php if (isset($_GET['id'])) {
                                                    echo "Process Guide to Update LC Discounting Request ";
                                                  } else {
                                                    echo "Process Guide to Add LC Discounting Request ";
                                                  } ?>
          <span class="pull-right list_icon">
            <a href="#" onclick="javascript:location.href ='lc_discunt_req.php'"><i class="fa-2x fa-duotone fa-square-left"></i></a>
          </span>
        </h5>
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

              <!-- STEP 1 -->
              <li class="timeline-box wow fadeInLeft">
                <i class="icon-layers"></i>
                <p class="timeline-title">STEP 1</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Select the approved LC Number from the dropdown list.
                  </h5>
                </div>
                <span>1</span>
              </li>

              <!-- STEP 2 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-layers"></i>
                <p class="timeline-title">STEP 2</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    System automatically fetches LC details such as LC Date, Amount, Organisation, Party Name(supplier / vendor), and Project Name.
                  </h5>
                </div>
                <span>2</span>
              </li>

              <!-- STEP 3 -->
              <li class="timeline-box wow fadeInLeft">
                <i class="icon-chat"></i>
                <p class="timeline-title">STEP 3</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Verify party details including Credit Limit, Debit/Credit Balance, In-Process Amount, and Available Balance.
                  </h5>
                </div>
                <span>3</span>
              </li>

              <!-- STEP 4 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-chat"></i>
                <p class="timeline-title">STEP 4</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Verify Project details such as Project Value, Credit Limit, In-Process Amount, Debit/Credit Balance, and Project Balance.
                  </h5>
                </div>
                <span>4</span>
              </li>

              <!-- STEP 5 -->
              <li class="timeline-box wow fadeInLeft">
                <i class="icon-tools"></i>
                <p class="timeline-title">STEP 5</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Enter BOE (Bill of Exchange) Number, BOE Date, and select the Discounting Bank.
                  </h5>
                </div>
                <span>5</span>
              </li>

              <!-- STEP 6 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-tools"></i>
                <p class="timeline-title">STEP 6</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Review the list of invoices linked to the selected LC.
                  </h5>
                </div>
                <span>6</span>
              </li>

              <!-- STEP 7 -->
              <li class="timeline-box wow fadeInLeft">
                <i class="icon-tools"></i>
                <p class="timeline-title">STEP 7</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Check invoice details including Invoice Amount, LC/Trade In-Process Amount, Paid Amount, and Balance Amount.
                  </h5>
                </div>
                <span>7</span>
              </li>

              <!-- STEP 8 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 8</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Select the invoice checkbox to enable entering the Request Amount.
                  </h5>
                </div>
                <span>8</span>
              </li>

              <!-- STEP 9 -->
              <li class="timeline-box wow fadeInLeft">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 9</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Click on the "Request Amount" field to open the PO-wise or Jo-wise details modal.
                  </h5>
                </div>
                <span>9</span>
              </li>

              <!-- STEP 10 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 10</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Select the required PO or JO and review PO Amount, LC Amount, In-Process Amount, Paid Amount, and Balance.
                  </h5>
                </div>
                <span>10</span>
              </li>

              <!-- STEP 11 -->
              <li class="timeline-box wow fadeInLeft">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 11</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Enter the Request Amount ensuring it is less than or equal to the PO-wise or JO-wise available balance , It Will Check if the amount exceeds the available balance of JO or PO then it take available balance as request amount.
                  </h5>
                </div>
                <span>11</span>
              </li>

              <!-- STEP 12 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 12</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Click the "Apply" button to confirm the entered request amount.
                  </h5>
                </div>
                <span>12</span>
              </li>

              <!-- STEP 13 -->
              <li class="timeline-box wow fadeInLeft">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 13</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    The system validates that the request amount does not exceed the invoice balance amount.
                  </h5>
                </div>
                <span>13</span>
              </li>

              <!-- STEP 14 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 14</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Select the required attachment type and upload supporting documents.
                  </h5>
                </div>
                <span>14</span>
              </li>

              <!-- STEP 15 -->
              <li class="timeline-box wow fadeInLeft">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 15</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Enter a message or remarks related to the LC Discounting Request.
                  </h5>
                </div>
                <span>15</span>
              </li>

              <!-- STEP 16 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 16</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    Click the "Submit" button to complete and send the LC Discounting Request for approval.
                  </h5>
                </div>
                <span>16</span>
              </li>

              <!-- STEP 17 -->
              <li class="timeline-box wow fadeInRight">
                <i class="icon-trophy"></i>
                <p class="timeline-title">STEP 17</p>
                <div class="timeline-details">
                  <h5 class="m-0">
                    After submission, the request will be sent for approval and after approval it will show on ledger and After the final payment assignment it will be release lc limit value.
                  </h5>
                </div>
                <span>17</span>
              </li>

            </ul>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>
<!-- /#page-wrapper -->




<?php require_once('../../../new_footer.php'); ?>