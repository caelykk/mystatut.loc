<?php
function Redirect($url, $permanent = false)
{
	if (headers_sent() === false)
	{
		header('Location: ' . $url, true, ($permanent === true) ? 301 : 302);
	}

	exit();
}

function prepareDate($day, $month, $year) {
	return (is_numeric($day) && is_numeric($month) && is_numeric($year))
			? date('Y-m-d', strtotime("$year-$month-$day"))
			: '';
}
