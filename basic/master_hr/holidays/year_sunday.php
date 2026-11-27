<?php
if(isset($_POST['year'])){
    $year = intval($_POST['year']);

    // Create an array to store Sundays for each month
    $sundays_by_month = array();

    // Loop through each month
    for ($month = 1; $month <= 12; $month++) {
        // Create a DateTime object for the first day of the month
        $date = new DateTime($year . '-' . sprintf('%02d', $month) . '-01');

        // Create an array to store Sundays for the current month
        $sundays = array();

        // Loop through each day of the month
        while ($date->format('n') == $month) {
            // Check if the current day is a Sunday
            if ($date->format('l') == 'Sunday') {
                // Add the Sunday to the array
                $sundays[] = $date->format('d-m-Y');
            }

            // Move to the next day
            $date->modify('+1 day');
        }

        // Add the Sundays for the current month to the main array
        $sundays_by_month[$month] = $sundays;
    }

    // Output the Sundays in twelve side-by-side td elements
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered">';
    echo '<thead class="bg-primary">
	    		<tr>
					<th class="text-center">Jan Sundays</th>
					<th class="text-center">Feb Sundays</th>
					<th class="text-center">Mar Sundays</th>
					<th class="text-center">Apr Sundays</th>
					<th class="text-center">May Sundays</th>
					<th class="text-center">Jun Sundays</th>
					<th class="text-center">Jul Sundays</th>
					<th class="text-center">Aug Sundays</th>
					<th class="text-center">Sep Sundays</th>
					<th class="text-center">Oct Sundays</th>
					<th class="text-center">Nov Sundays</th>
					<th class="text-center">Dec Sundays</th>
				</tr>
			</thead>';
    echo '<tbody class="text-center">';

    // Iterate through the Sundays, displaying twelve dates per row
    for ($i = 0; $i < max(array_map('count', $sundays_by_month)); $i++) {
        echo '<tr>';
        for ($j = 1; $j <= 12; $j++) {
            $month_sundays = $sundays_by_month[$j];

            if ($i < count($month_sundays)) {
                echo '<td>' . $month_sundays[$i] . '</td>';
            } else {
                // If there is no Sunday for the current month, add an empty td
                echo '<td></td>';
            }
        }
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
} else {
    // If the 'year' parameter is not set in the POST request
    echo 'Please provide a valid year.';
}
?>


