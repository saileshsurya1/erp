<?php

function getallEmployeeselectOption_DataDetails($con,$table= '',$idColumn   = ''): string {
    $filter = '';
    if ($table !== '' && $idColumn !== '') {

        // Very basic name validation (avoid SQL injection)
        $isSafe = preg_match('/^[a-zA-Z0-9_]+$/', $table)
               && preg_match('/^[a-zA-Z0-9_]+$/', $idColumn);

        if ($isSafe) {
            $filter = " AND y.id IN (SELECT DISTINCT `{$idColumn}`FROM `{$table}` WHERE status = '1')";
        }
    }

    /* ---------------------------------------------
     * 2.  Main union query (unchanged apart from $filter)
     * --------------------------------------------- */
    $query = "
        SELECT x.position, x.employee_id, y.id, y.fullname AS name,
               d.dept_name, y.status
        FROM   hr_employee_service_register x
               JOIN mstr_emp      y ON x.emp_name    = y.id
               JOIN hr_department d ON x.department_id = d.id
        WHERE  x.ref_id = 0{$filter}

        UNION

        SELECT x.position, x.employee_id, y.id, y.fullname AS name,
               d.dept_name, y.status
        FROM   hr_employee_service_register x
               JOIN mstr_emp      y ON y.mstr_ref_id = x.ref_id
               JOIN hr_department d ON x.department_id = d.id
        WHERE  x.ref_id <> 0{$filter}

        ORDER BY y.id ASC";

    $sql = mysqli_query($con, $query);

    /* ---------------------------------------------
     * 3.  Build the <option> list
     * --------------------------------------------- */
    $options = '<option value="">---- Select Created By ----</option>';

    while ($data = mysqli_fetch_object($sql)) {

        $isActive     = ($data->status === '1');
        $statusClass  = $isActive ? 'text-success font-weight-bold'
                                  : 'text-danger font-weight-bold';
        $statusText   = $isActive ? '(Active Employee)'
                                  : '(Inactive Employee / Resigned)';

        if ($data->id === '0') {
            $details = 'Other';
        } else {
            $details = $data->name;
            if ($data->dept_name && $data->position) {
                $details .= " ({$data->dept_name}, {$data->position}, {$data->employee_id})";
            }
        }

        $options .= sprintf(
            '<option value="%s" class="%s">%s %s</option>',
            htmlspecialchars($data->id,      ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($statusClass,   ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($details,       ENT_QUOTES, 'UTF-8'),
            $statusText
        );
    }

    return $options;
}
?>