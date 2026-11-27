<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: HR
# Page Name: raise_deduction.php
# About Page: This page is used for raise .
        
# Creation By: Sradha Suman Behera
# Creation Date: 
# Modification By: Sradha Suman Behera
# Modification Date: 2022-07-25,2023-04-17

# Linked Page(s): mng_deduction_statement.php
# Database Tables: hr_monthly_deduction
-->



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Raise Other Deduction: Suryam Group</title>

        <style>
            #abd:active {
                background: red !important;
            }
        </style>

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

            <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>

            <![endif]-->


        <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

        <link rel="shortcut icon" href="../../images/favicon.png" />

        <!-- Data tables start-->
        <!-- jQuery Data Table CDN -->
        <link href="../../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../../css/dataTables/dataTables.responsive.css" rel="stylesheet">


        <!--  Data tables end// -->
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->

        <script>
            $(document).ready(function() {
                startclock();
            });
        </script>
        <!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->


        <!-- Script for DateTimepickers -->
        <script>
            $(function() {
                $('#datetimepicker1,#datetimepicker2').datetimepicker({
                    format: 'YYYY-MM',
                });
            });
        </script>
        <!-- End of Script for DateTimepickers -->
        

    </head>

    <body>

        <div id="wrapper">
            <!-------------------------------------------Navigation for header and side bar------------------------------------------------->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

                <?php require_once('../../header.php'); // include Header Portion 
                ?>

                <?php require_once('../../menu.php'); // include Menu Portion 
                ?>

            </nav>
            <!----------End of Navigation---------------------------->

            <!--------------------------------------------Page Wrapper---------------------------------->
            <div id="page-wrapper">

                <div class="row"><!--------------------------------Form Start------------------------------------------>

                    <div class="panel panel-default" style="margin-top:10px;">
                        <form id="myForm">
                            <div class="col-lg-12">
                                <?php 
                                    $ddcn_name = mysqli_fetch_object(mysqli_query($con, "SELECT deduction_type FROM hr_mstr_deductions WHERE id='".$_GET['id']."'"));
                                ?>
                                <h5 class="text-center"><?= $ddcn_name->deduction_type;?></h5>
                                <div id="header">
                                    <h4 class="page-header">Deduction Entry</h4>
                                </div>

                                <span style="float:right;padding-bottom:4px;">

                                    <button onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight:bold;">Back</button>
                                </span>

                                <div class="col-lg-3" style="padding-bottom:7px;">
                                    <label for="org_id">Organisation</label>
                                    <select name="org_id" id="org_id" class="form-control" required>
                                        <option value="">--Select Organisation--</option>
                                        <?php
                                        $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                        $efq = mysqli_query($con, $eq);

                                        while ($egq = mysqli_fetch_object($efq)) {
                                            echo '<option value="' . $egq->id . '">' . $egq->organisation . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-3" style="padding-bottom:7px;">
                                    <label for="my_details">Select Year and Month</label>

                                    <div class='input-group date' id='datetimepicker1'>
                                        <input type="text" name="mon_yr" id="datepicker1" class="form-control mon_yr" placeholder="mm-yyyy" autocomplete="off">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-3" style="padding-bottom:7px;">
                                    <label for="org_id">Location</label>
                                    <select name="loc_id" id="loc_id" class="form-control" required>
                                        <option value="">--Select Location--</option>
                                        <?php
                                        $loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                        $locq = mysqli_query($con, $loc);

                                        while ($locq_rs = mysqli_fetch_object($locq)) {
                                            echo '<option value="' . $locq_rs->id . '">' . $locq_rs->lname . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <input type="hidden" name="ddoc_type" id="ddoc_type" class="form-control " value="<?php if (isset($_GET['getdd'])) { echo $_SESSION["ddoc_id"]; } else { $_SESSION["ddoc_id"] = $_GET['id']; echo $_SESSION["ddoc_id"]; } ?>">
                                </div>

                            </div>

                            <div class="col-lg-12" style="margin-top:10px; margin-left:15px; padding-bottom:15px;">
                                <input type="hidden" name="flw_id" value="<?php if (isset($_GET['flw_id'])) { echo $_GET['flw_id']; } else { echo ''; } ?>">
                                <input type="button" name="getdd" value="SUBMIT" class="btn btn-success mr-2" onclick="getDataOfDeduction()">
                            </div>

                        </form>
                        <div class="col-lg-12">
                            <?php if (isset($echomsg)) { echo "<i style=color:#33D15B;><b>" . $echomsg . "</b></i>"; } ?>
                        </div>
                        <div class="panel-body">
                            
                            <div class="col-lg-12 py-2">
                                <div class="row" style="text-align: center;">
                                    <h5><b><u>Deduction Details </u>:-</b></h5>
                                </div>

                                <div class="row" style="position: relative;display: flex;justify-content: space-between;align-items: center;">
                                    <p><b>Organisation:</b> <span id="organisations"></span></p>
                                    <p><b>Location:</b> <span id="lnames"></span></p>
                                    <p><b>Year:</b> <span id="years"></span></p>
                                    <p><b>Month:</b> <span id="months"></span></p>
                                </div>
                            </div>

                            <div class="text-right">
                                <span style="font-weight: bold;">Search Emp. Name</span> <b>:</b> <input type="text" class="" name="searchEmpName" id="searchEmpName" onkeyup="getDataOfDeduction(this.value)"> 
                                <span style="margin-left:-15px; cursor: pointer; color: red; font-weight: bold; display: none;" onclick="getDataOfDeduction(this.value)" id="closeSerBtn">X</span>
                            </div>
                            <input type="hidden" id="getCount">
                            <input type="hidden" id="idsVls_dd">
                            <input type="hidden" id="saveAllIdsVls_dd">

                            <form name="frmpage" method="post" id="frmpage">
                                <table class="table table-striped" id="ddtable">
                                    <thead>

                                        <tr>
                                            <th> <input type="checkbox" class="ddAll" id="ddCheck" value="" onclick="allCheckFn('All','dd'), saveIdsVls('All', '0','dd')" style="position: absolute;"> <span style="margin-left:20px;">All</span></th>

                                            <th>SL No.</th>

                                            <th>Employee Name</th>

                                            <th>Department</th>

                                            <th>Location</th>

                                            <th>Location Type</th>

                                            <th>Amount</th>
                                        </tr>

                                    </thead>

                                    <tbody id="tbody_result">
                                    </tbody>
                                </table>
                                <div class="col-lg-12">
                                    <lable for="message"><b>Message:</b> </lable><textarea col="70" row="70" class="form-control" name="message" placeholder="Add any message here." id="raisemsg" style="margin-bottom:15px;"></textarea>
                                    <span style="float: right;">
                                        <span id="errorMsg" style="color: red; font-weight: bold;"></span>
                                        <input type="hidden" name="flw_id" value="<?php if (isset($_GET['flw_id'])) { echo $_GET['flw_id']; } else { echo ''; } ?>">
                                        <input type="button" name="raisededuc" value="SUBMIT" class="btn btn-success mr-2" onclick="deductionSubmit()">
                                    </span>
                                </div>
                                <div class="col-lg-12">
                                   <?php if(isset($echomsg)) { echo "<i style=color:#33D15B;><b>".$echomsg."</b></i>"; } ?>
                               </div>
                            </form>
                        </div>
                        
                    </div><!-- /panel default ends here -->
                </div>
                <!-- /row ends here -->
            </div><!-- /page-wrapper -->


            <?php require_once('../../footer.php'); ?>


        </div>
        <!-- /#wrapper -->


        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>

        <!-- DataTables JavaScript -->
        <script src="../../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../../js/dataTables/dataTables.bootstrap.min.js"></script>

        <script type="text/javascript" src="deduction_js_function.js"></script>

        <!-- All Request Tables - call -->
        <script>
                // $('#myForm_backup').submit(function (e) {
                //     e.preventDefault(); // Prevent the form from submitting traditionally

                //     // Get the data from the form
                //     var formData = $(this).serialize();
                //     var org_id = $('#org_id').val();
                //     var mon_yr = $('#datepicker1').val();
                //     var loc_id = $('#loc_id').val();
                //     var ddoc_type = $('#ddoc_type').val();

                //     $.ajax({
                //         type: 'POST',
                //         url: 'dedeuctionenrtyprocessajax.php', // Replace with the actual URL of your PHP script
                //         data: formData+"&action=fetch_list_of_deduction",
                //         success: function (response) {
                //             $('#tbody_result').html(response);
                //             getIdsNum(org_id, mon_yr, loc_id,ddoc_type);
                //         }
                //     });
                // });


                function getDataOfDeduction(empNames='0'){

                    var formData = $('#myForm').serialize();
                    var org_id = $('#org_id').val();
                    var mon_yr = $('#datepicker1').val();
                    var loc_id = $('#loc_id').val();
                    var ddoc_type = $('#ddoc_type').val();

                    $.ajax({
                        type: 'POST',
                        url: 'dedeuctionenrtyprocessajax.php', 
                        data: formData+"&action=fetch_list_of_deduction&empNames="+empNames,
                        success: function (response) {
                            $('#tbody_result').html(response);
                            getIdsNum(empNames,org_id, mon_yr, loc_id,ddoc_type);
                        }
                    });

                    $('#closeSerBtn').on('click', function(){
                        $('#searchEmpName').val('');
                        $('#closeSerBtn').hide();
                    });
                }


                function getIdsNum(empNames, org_id, mon_yr, loc_id, ddoc_type){
                    // console.log('SS :- '+org_id+'---'+mon_yr+'---'+loc_id+'---'+ddoc_type+'---'+empNames);                                   
                    var getCount = $('#getCount').val(); 
                    var idsList = $('#idsVls_dd').val();
                     $.ajax({
                        type: 'POST',
                        url: 'dedeuctionenrtyprocessajax.php', 
                        data: {action:'fetch_data_of_deduction',empNames:empNames,org_id:org_id,mon_yr:mon_yr,loc_id:loc_id,ddoc_type:ddoc_type},
                        success: function (response) {

                            console.log(response);
                            // return false;

                            var jsonData = JSON.parse(response);
                            // console.log(jsonData.length);
                            // return false;
                            $('#getCount').val(jsonData.length);
                            $('#organisations').html(jsonData[0]['organisation']);
                            $('#lnames').html(jsonData[0]['location']);
                            $('#years').html(jsonData[0]['years']);
                            $('#months').html(jsonData[0]['months']);

                            var saveIds = '';
                            var chkAlls = 0; //checkboxAllCount
                            for (var i = 0; i < jsonData.length; i++) {
                                var counter = i+1;
                                var idVls = jsonData[i]['ids'];

                                //*******Add Checkbox checked Start
                                    if (jsonData.length==counter) {
                                        saveIds += idVls;
                                    }else{
                                        saveIds += idVls+', ';
                                    }

                                    if (idsList!='') {
                                        var listId = $('#listId_'+counter).val();
                                        var splListVls = idsList.split(', ');
                                        var chkAry = [];
                                        for (var a = 0; a < splListVls.length; a++) {
                                            if (splListVls[a]!='') {
                                                chkAry.push(splListVls[a].trim());
                                            }
                                        }
                                        if (chkAry.includes(listId)==true) {
                                            document.getElementById('listId_'+counter).checked=true;
                                        }

                                        if (document.getElementById('listId_'+counter).checked==true) {
                                            chkAlls = chkAlls+1;
                                        }

                                        // console.log(chkAry.length+'---'+jsonData['empArray'].length+'---'+chkAlls);

                                        if (jsonData.length!=chkAlls) {
                                            document.getElementById('ddCheck').checked=false;
                                        }else{
                                            document.getElementById('ddCheck').checked=true;
                                        }
                                    }

                                //*******Add Checkbox checked End
                            }
                            $('#saveAllIdsVls_dd').val('');
                            $('#saveAllIdsVls_dd').val(saveIds);  

                        }
                    });
                };


                function deductionSubmit(){

                    var getCount = $('#getCount').val();
                    var raisemsg = $('#raisemsg').val();
                    var checkArray=[];
                    var count = 0;
                    var count_a = 0;

                    for (var i = 0; i < getCount; i++) {
                        var counter = i+1;
                        var listvalue = $('#ddraiseamount'+counter).val();
                        if (document.getElementById('listId_'+counter).checked==true) {
                            if (listvalue != '') {
                                $('#ddraiseamount'+counter).css('border-color','#000');
                                $('#inputError_'+counter).html('');
                                count_a = count_a+1;
                                checkArray.push(2);
                            }else{
                                $('#ddraiseamount'+counter).css('border-color','red');
                                $('#inputError_'+counter).html('Fill in this field');
                                checkArray.push(3);
                            }
                            checkArray.push(1);
                            count = count+1;
                        }else{
                            if (listvalue != '') {
                                $('#ddraiseamount'+counter).css('border-color','red');
                                $('#inputError_'+counter).html('Please check this row...!!');
                            }
                            checkArray.push(0);
                        }
                    }

                    if (checkArray.includes(1)==false) {
                        $('#errorMsg').html('Please check any checkBox...!!');
                        return false;
                    }else{
                        if (count!=count_a) {
                            $('#errorMsg').html('Please enter amount...!!');
                            return false;
                        }else{
                            if (raisemsg == '') {
                                $('#errorMsg').html('Please enter your message...!!');
                                return false;
                            }else{
                                $('#errorMsg').html('');
                            }
                        }
                    }

                    var formData = $('#frmpage').serialize();

                    $.ajax({
                        type: 'POST',
                        url: 'dedeuctionenrtyprocessajax.php',
                        data: formData+"&action=store_data_of_deduction",
                        success: function (response) {
                            window.location.href='mng_deduction_statement.php';
                        }
                    });
                }



        </script>

    </body>

</html>