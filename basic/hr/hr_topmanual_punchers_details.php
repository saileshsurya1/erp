<?php 

    require_once('../config.php');

    require_once('../new_header.php');

    

    $getdetails     = mysqli_query($con, "SELECT * FROM hr_attendance_mstr WHERE id = '".$_GET['id']."'");

    $res_getdetails = mysqli_fetch_object($getdetails);

    $monthyear      = date('Y-m', strtotime($res_getdetails->pdate));

    

    $getEmpname     = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '".$res_getdetails->mstr_emp_id."'");

    $res_getEmpname = mysqli_fetch_object($getEmpname);

?>

<title>Manual Punching Report</title>

    <div id="page-wrapper">

        <section class="top-sec">

            <div class="row">

                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">

                    <h4 class="">View Page</h4>

                </div>

                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8"></div>

                <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">

                    <div class="list_icon text-right mt-1">

                        <a href="hr_topmanual_punchers.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>

                    </div>

                </div>

            </div>

            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                    <form name="form" method="post" class="forms-sample">

                        <div class="form-row mt-1">

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                                <div class="form-group" style="font-size: 14px;">

                                    <label for="cmpny_nme">NAME  : </label>

                                    <?php echo $res_getEmpname->fullname; ?>                        

                                </div>

                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                                <div class="form-group" style="font-size: 14px;">

                                    <label for="cmpny_nme">YEAR/MONTH  : </label>

                                    <?php echo $monthyear ?>                        

                                </div>

                            </div>

                        </div>

                    </form>

                </div>  

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                    <div class="table-responsive">

                        <table class="table table-striped table-bordered table-hover">

                            <thead class="bg-dark">

                                <tr>

                                    <th style="width: 53px;">SL NO</th>

                                    <th>RAISED DATE</th>

                                    <th>APPLIED DATE</th>

                                    <th>TYPE</th>

                                    <th>APPROVAL ACTION</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                $i = 1;

                                //echo "SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id = '".$res_getdetails->mstr_emp_id."' AND DATE_FORMAT(pdate,'%Y-%m') = '$monthyear'";

                                $getindetailsData = mysqli_query($con, "SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id = '".$res_getdetails->mstr_emp_id."' AND DATE_FORMAT(pdate,'%Y-%m') = '$monthyear'");

                                while($res = mysqli_fetch_object($getindetailsData)) {

                                   if($res->in_status == '2') {

                                ?>

                                <tr>

                                    <td><?php echo $i; ?></td>

                                    <td><?php echo $res->created_on; ?></td>

                                    <td><?php echo $res->pdate; ?></td>

                                    <td><?php echo 'IN'; ?></td>

                                    <td><a href="hr_topmanual_punchers_approvaltrails.php?id=<?php echo $res->id; ?>&date=<?php echo $res->pdate; ?>&type=<?php echo 'IN'; ?>" class="btn btn-info">View</a></td>

                                </tr>

                                <?php } if($res->out_status == '2') { ?>

                                <tr>

                                    <td><?php if($res->in_status=='2'){ echo $j=$i+1; $i=$j;} else { echo $i; } ?></td>

                                    <td><?php echo $res->created_on; ?></td>

                                    <td><?php echo $res->pdate; ?></td>

                                    <td><?php echo 'OUT'; ?></td>

                                    <td><a href="hr_topmanual_punchers_approvaltrails.php?id=<?php echo $res->id; ?>&date=<?php echo $res->pdate; ?>&type=<?php echo 'OUT'; ?>" class="btn btn-info">View</a></td>

                                </tr>

                                <?php } if($res->in_status == '2' || $res->out_status == '2') {$i++;} } ?>

                            </tbody>

                        </table>

                    </div>

                </div>  

            </div>

        </section>

    </div>

    <?php require_once('../new_footer.php'); ?>