<?php include("../config.php"); ?>

<!--Fetch Content into MODAL in Listing Section for inputter employee view -->

<html>

<body>
    <div>
        <table class="table table-hover table-bordered" id="appstage" style="margin-bottom: 0px;" width="100%">
            <thead>
                <tr>
                    <th>Sl.No.</th>
                    <th>Label</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>No. Of Employees</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_POST['parameter']) && ($_POST['parameter'] == 'employee_modal')) {
                    $n = 1;

                    $inputterqry = "SELECT * FROM `module_inputter_matrix_details` where parent_id = '" . $_POST['rowid'] . "'";
                    $getinpt = mysqli_query($con, $inputterqry);
                    $i = 0;
                    while ($getinputter = mysqli_fetch_array($getinpt)) {
                        if ($getinputter['category'] == 'Department') {
                            $getdeptqry = "SELECT * FROM hr_department WHERE id = '" . $getinputter['category_type'] . "'";
                            $getdept = mysqli_query($con, $getdeptqry);
                            $departmentdtls = mysqli_fetch_array($getdept);
                            $categorytype = $departmentdtls['dept_name'];
                        } elseif ($getinputter['category'] == 'Employee') {
                            if ($getinputter['category_type'] == 1) {
                                $categorytype = 'Site Employee';
                            } else {
                                $categorytype = 'Office Employee';
                            }
                        }

                        $getlabelquery = "SELECT * FROM module_inputter_matrix_details WHERE id ='" . $getinputter['id'] . "'";
                        $getlabel = mysqli_query($con, $getlabelquery);
                        $getlabeldtls = mysqli_fetch_object($getlabel);
                        $getlbl = $getlabeldtls->label;

                        $empquery = "SELECT * FROM `module_inputter_employee_details` where parent_id = '" . $getinputter['id'] . "'";
                        $empqueyde = mysqli_query($con, $empquery);
                ?>
                        <td><?php echo ++$i; ?></td>
                        <td><?php echo $getlbl; ?></td>
                        <td><?php echo $getinputter['category']; ?></td>
                        <td><?php echo $categorytype; ?></td>
                        <td>

                            <?php
                            while ($fetch_emp = mysqli_fetch_array($empqueyde)) {
                                $empdetail = "SELECT * FROM `mstr_emp` where id = '" . $fetch_emp['emp_id'] . "'";
                                $empdetailrr = mysqli_query($con, $empdetail);
                                $empdetailrrdd = mysqli_fetch_object($empdetailrr);
                                echo "<ul><li>$empdetailrrdd->fullname</li></ul>" . "<br>";
                            }
                            ?>
                        </td>
                        </tr>

                <?php }
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>