<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php';
include "funcation_gen_ledg.php";
$db = new Dbfunctions($con);
$firdt = date('Y-m-d');
$firdts = date('Y-m-01', strtotime($firdt));
?>
<style>
      .df {
            position: relative;
      }
      .df .df-btn {
            font-weight: 600;
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
      }
      @media screen and (max-width: 480px) {
            .df h4 {
                  text-align: left !important;
                  font-size: 15px;
            }
      }

</style>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<title>General Ledger Report</title>

<div id="page-wrapper" style="overflow: hidden;">
      <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-1">
                        <div class="panel  panel-info" style="margin-bottom: -2px;">
                              <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 df">
                                          <h4 class="fw-bolder m-1 p-1 text-center">Finance Reports of General Ledger</h4>
                                          <form method="POST" id="excelpdfrm" target="_blank" action="legermis_exptocsv.php">
                                                <input type="hidden" name="action" id="axntype" value="genlist4ledgr">
                                                <input type="hidden" id="organisation_id" name="organisation_id" value="">
                                                <input type="hidden" id="frm_date" name="frm_date" value="">
                                                <input type="hidden" id="t_date" name="t_date" value="">
                                                <input type="hidden" id="c_id" name="c_id" value="">
                                                <input type="hidden" id="pnamed" name="pname" value="">
                                                <input type="hidden" id="spnamed" name="spname" value="">
                                          </form>
                                          <button onclick="excelprint(1)" class="btn df-btn btn-primary" style="font-weight:600">Excel</button>
                                    </div>
                              </div>
                              <div class="panel-body p-0">
                                    <div class="tab-content">
                                          <div class="row">
                                                <!-- <form class="" name="search" method="get" action=""> -->
                                                <div class="form-row">
                                                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <label for="pname">Form Date</label>
                                                                  <div class="from-group">
                                                                        <input type="date" name="fdate" class="form-control" id="fdate" value="<?php echo $firdts ?>" onchange="getdate(this)">
                                                                  </div>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <label for="pname">To Date</label>
                                                                  <div class="form-group">
                                                                        <input type="date" name="tdate" class="form-control" id="tdate" value="<?php echo $firdt; ?>" onchange="getdate(this)">
                                                                  </div>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <label for="pname">Organisaton</label>
                                                                  <select name="org" id="org" class="form-control select2" onchange="getdataSrGenledg()">
                                                                        <option value="1000">Select Organisation</option>
                                                                        <?php
                                                                        $sqll = mysqli_query($con, "select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                                                        while ($rr = mysqli_fetch_object($sqll)) {
                                                                              $ids = $rr->id;
                                                                              $organisation = $rr->organisation;
                                                                              $organisation = strtoupper($organisation);
                                                                        ?>
                                                                              <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                                                                        <?php } ?>
                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <label for="pname">General Ledger Head</label>
                                                                  <select name="gledgHead" id="gledgHead" class="form-control select2" onchange="getdataSrGenledg()">
                                                                        <option value="">Select Head</option>
                                                                        <?php
                                                                        $custqry = $db->getRecordsfromDatabase("id,subtypenm", "fin_grouping_subtype", "(lnkwith='Indivisual' OR lnkwith='') AND status='1'", "subtypenm ASC", "");
                                                                        $sl = 0;
                                                                        while ($custrec = $custqry->fetch_assoc()) {
                                                                              $id = $custrec['id'];
                                                                              $subtypenm = $custrec['subtypenm'];
                                                                              $subtypenm = ucwords(strtolower($subtypenm));
                                                                        ?>
                                                                              <option value="<?php echo $id ?>"><?php echo $subtypenm ?></option>
                                                                        <?php } ?>
                                                                  </select>
                                                            </div>
                                                      </div>
                                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <label for="pname">Project Name</label>
                                                                  <select name="pname" id="pname" class="form-control select2" onchange="getdataSrGenledg()">
                                                                        <option value="">Select Project</option>
                                                                        <?php
                                                                        $custqry = $db->getRecordsfromDatabase("id,pname", "prj_project", "status='1'", "id ASC", "");
                                                                        $sl = 0;
                                                                        while ($custrec = $custqry->fetch_assoc()) {
                                                                              $id = $custrec['id'];
                                                                              $subtypenm = $custrec['pname'];
                                                                              $subtypenm = ucwords(strtolower($subtypenm));
                                                                        ?>
                                                                              <option value="<?php echo $id ?>"><?php echo $subtypenm ?></option>
                                                                        <?php } ?>
                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <label for="spname">Sub-Project Name</label>
                                                                  <select name="spname" id="spname" class="form-control select2" onchange="getdataSrGenledg()">
                                                                        <option value="">Select Sub-Project</option>
                                                                        <?php
                                                                        $custqry = $db->getRecordsfromDatabase("id,spname", "prj_subproject", "status='1'", "id ASC", "");
                                                                        $sl = 0;
                                                                        while ($custrec = $custqry->fetch_assoc()) {
                                                                              $id = $custrec['id'];
                                                                              $subtypenm = $custrec['spname'];
                                                                              $subtypenm = ucwords(strtolower($subtypenm));
                                                                        ?>
                                                                              <option value="<?php echo $id ?>"><?php echo $subtypenm ?></option>
                                                                        <?php } ?>
                                                                  </select>
                                                            </div>
                                                      </div> 
                                                      <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12" style="padding-top: 20px;">
                                                            <div class="mr-3">
                                                                  <form method="POST" id="excelpdfrm" target="_blank" action="legermis_exptocsv.php">
                                                                        <input type="hidden" name="action" id="axntype" value="genlist4ledgr">
                                                                        <input type="hidden" id="organisation_id" name="organisation_id" value="">
                                                                        <input type="hidden" id="frm_date" name="frm_date" value="">
                                                                        <input type="hidden" id="t_date" name="t_date" value="">
                                                                        <input type="hidden" id="c_id" name="c_id" value="">
                                                                  </form>
                                                                  <button onclick="excelprint(1)" class="btn btn-primary" style="font-weight:600">Excel</button>
                                                                  <button onclick="excelprint(2)" class="btn btn-primary" style="font-weight:600">PDF</button>
                                                            </div>
                                                      </div> -->
                                                </div>
                                                <!-- </form> -->
                                          </div>
                                    </div>
                              </div>
                        </div>

                        <div class="panel panel-info">
                              <div class="panel-body">
                                    <div class="table-responsive" id="tablContentLoad">

                                    </div>
                              </div>
                        </div>


                  </div>
            </div>
      </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
      function getdataSrGenledg(cstmrtype, custid) {
            var orgns = $("#org").val();
            var gledgHead = $("#gledgHead").val();
            var p_id =$("#pname").val();
            var sp_id =$("#spname").val();
            var fdts = "";
            var tdts = "";
            var fdts = $("#fdate").val();
            var tdts = $("#tdate").val();
    

            $("#frm_date").val(fdts);
            $("#t_date").val(tdts);
            $("#organisation_id").val(orgns);
            $("#c_id").val(gledgHead);
            $("#pnamed").val(p_id);      
            $("#spnamed").val(sp_id);
            $('#tablContentLoad').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            $("#tablContentLoad").load("getdatasrGenledg.php?action=tabledata&orgns=" + orgns + "&genHead=" + gledgHead + "&fdts=" + fdts + "&tdts=" + tdts + "&p_id=" + p_id + "&sp_id=" + sp_id).fadeIn("fast");

      }
      function showgeneralledger(cust_id) {
            var from_date = $("#from_date").val();
            var to_date = $("#to_date").val();
            var orgns = $("#orgns").val();
            var p_id = $("#pname").val();
            var sp_id = $("#spname").val();
            

            var us_type = 17;
            var url = "ntabveiw_report_genledger.php?action=showvgeneralledgerstmt" +
                  "&cust_id=" + encodeURIComponent(cust_id) +
                  "&from_date=" + encodeURIComponent(from_date) +
                  "&to_date=" + encodeURIComponent(to_date) +
                  "&us_type=" + encodeURIComponent(us_type) +
                  "&p_id=" + encodeURIComponent(p_id) +
                  "&sp_id=" + encodeURIComponent(sp_id) +
                  "&orgns=" + encodeURIComponent(orgns);
            console.log("Encoded URL:", url);
            var popup = window.open(url, "_blank", "width=1000,height=600,toolbar=0,location=0,menubar=0,status=0,scrollbars=1,resizable=1");
            if (popup) {
                  popup.focus();
            }
      }
      function excelprint(type) {
            var form = document.getElementById('excelpdfrm');
            if (type == 2) {
                  form.setAttribute('action', 'legermis_pdf.php');
            } else if (type == 1) {
                  form.setAttribute('action', 'legermis_exptocsv.php');
            }
            form.setAttribute('target', '_blank'); 
            form.submit();
            form.removeAttribute('action');
            form.removeAttribute('target');
      }
      function getdate(input) {
            var selectdate = input.value;
            getdataSrGenledg();
      }
      $(document).ready(function() {
            getdataSrGenledg();
      });
      // Add New function by ALok for Salary & Wages Report Start (03-11-2026)
      function showNewGeneralLedger(cust_id){
            let from_date = $("#from_date").val();
            let to_date = $("#to_date").val();
            let orgns = $("#orgns").val();
            let p_id = $("#pname").val();
            let sp_id = $("#spname").val();

            // console.log(`from_date - ${from_date} \n to_date - ${to_date} \n Organisation -${orgns} \n Project - ${p_id} \n Subproject - ${sp_id}`);
            var url = "salary_wages_ledger_report.php?action=showvgeneralledgerstmt" +
                  "&cust_id=" + encodeURIComponent(cust_id) +
                  "&from_date=" + encodeURIComponent(from_date) +
                  "&to_date=" + encodeURIComponent(to_date) +
                  "&us_type=" + encodeURIComponent(us_type) +
                  "&p_id=" + encodeURIComponent(p_id) +
                  "&sp_id=" + encodeURIComponent(sp_id) +
                  "&orgns=" + encodeURIComponent(orgns);
            console.log("Encoded URL:", url);
            
            // $('tbody').html('');

            var popup = window.open(url, "_blank", "width=1000,height=600,toolbar=0,location=0,menubar=0,status=0,scrollbars=1,resizable=1");
            if (popup) {
                  popup.focus();
            }
      }
      // End -----------------------------------------------------------------
</script>
<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: util4.php
# About Page: This page is used for Functionalities of tds Ledger,Epf Finance Reports.
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-01-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-01-2024
# Linked Page(s): gen_ledger_rep.php etc
# Database Tables: 
//======================================================================================
?>