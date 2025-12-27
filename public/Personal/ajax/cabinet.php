<?php
/**
 * @var array $errors
 */

$a= 123;
if (!empty($_SESSION) && $_SESSION["IS_AUTHORIZED"]){
	$user = getUser($_SESSION["USER_ID"]);

	$local_db_path = ROOT . "/local_db";
	$filename = getDbFile($local_db_path, 'Users', $user["ID"] . '.json');

	if ($filename) {
		$file = json_decode(file_get_contents($filename), true);

		// Проверка на наличие даты рождения и разбиение её на день, месяц, год
		if (!empty($file["BIRTHDAY"])) {
			list($selectedYear, $selectedMonth, $selectedDay) = explode('-', $file["BIRTHDAY"]);
			$selectedDay = (int)$selectedDay;
			$selectedMonth = (int)$selectedMonth;
			$selectedYear = (int)$selectedYear;
		} else {
			$selectedDay = '';
			$selectedMonth = '';
			$selectedYear = '';
		}
	}

	if ($_SERVER["REQUEST_METHOD"] == "POST") {
		$email = strtolower(cleanInput($_POST["EMAIL"]));
		$phone = cleanInput($_POST["PHONE"]);
		$add_phone = cleanInput($_POST["ADD_PHONE"]);
		$last_name = cleanInput($_POST["LAST_NAME"]);
		$name = cleanInput($_POST["NAME"]);
		$second_name = cleanInput($_POST["SECOND_NAME"]);

//	$day = isset($_POST['day']) ? (int)$_POST['day'] : null;
//	$month = isset($_POST['month']) ? (int)$_POST['month'] : null;
//	$year = isset($_POST['year']) ? (int)$_POST['year'] : null;


		$birthday_day = cleanInput($_POST["day"]);
		$birthday_month = cleanInput($_POST["month"]);
		$birthday_year = cleanInput($_POST["year"]);

		if ((is_numeric($birthday_day) && is_numeric($birthday_month) && is_numeric($birthday_year))) {
			$birthday_date = "$birthday_year-$birthday_month-$birthday_day";
			$birthday_date = date('Y-m-d', strtotime($birthday_date));
		}

		$gender = !empty($_POST["GENDER"]) ? cleanInput($_POST["GENDER"]) : '';

		$fields = [$email, $phone, $add_phone, $last_name, $name, $second_name];

//	$filename = getDbFile($local_db_path, 'Users', $user["ID"] . '.json');

		if ($filename) {
			$file = file_get_contents($filename);
			$file = json_decode($file, true);

			$validate_result = cabinetValidation(email: $email, name: $name, last_name: $last_name, second_name: $second_name, phone: $phone, add_phone: $add_phone, gender: $gender);
			if ($validate_result === true) {
				$file["NAME"] = $name;
				$file["PHONE"] = $phone;
				$file["ADD_PHONE"] = $add_phone;
				$file["EMAIL"] = $email;
				$file["LAST_NAME"] = $last_name;
				$file["SECOND_NAME"] = $second_name;
				$file["GENDER"] = $gender;
				$file["BIRTHDAY"] = $birthday_date ?? '';
			}
			file_put_contents($filename, json_encode($file, JSON_UNESCAPED_UNICODE));
		}


	}
}
