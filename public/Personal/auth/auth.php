<?php
session_start();
require_once __DIR__ . "/../../../helpers/validation.php";
require_once __DIR__ . "/../../../helpers/data_helpers.php";
require_once __DIR__ . "/../../../helpers/globals.php";

$err = [];
if ($_SERVER["REQUEST_METHOD"] == "POST")
{

	$local_db_path = ROOT . "/local_db/";

	$users_db_path = "$local_db_path/Users/";

  $users = getUsersData($users_db_path);


  if(!empty($_POST["REGISTER"]))
  {
		createDatabase($local_db_path, "Users");

		$name = cleanInput($_POST["REGISTER"]["name"]);
		$last_name = cleanInput($_POST["REGISTER"]["lastName"]);
		$email = strtolower(cleanInput($_POST["REGISTER"]["email"]));
//    $login = strtolower(cleanInput($_POST["REGISTER"]["email"]));
		$phone = cleanInput($_POST["REGISTER"]["phone"]);
		$password = cleanInput($_POST["REGISTER"]["password"]);
		$privacy_policy = $_POST["REGISTER"]["privacy"] ?? '';

		$errors = [];

    $validate_result = regValidation($name, $email, $phone, $password, $privacy_policy);

    if ($validate_result === true)
    {

      foreach ($users as $user) {
        if ($user["EMAIL"] == $email) {
          print_r('Пользователь с таким e-mail уже существует');
          die();
        }
        if ($phone == $user["PHONE"]) {
          print_r('Пользователь с таким телефоном уже существует');
          die();
        }
      }

      $user_id = uniqid();

      $hashed_password = password_hash($password, PASSWORD_BCRYPT);

      $user_data = setUserData(id: $user_id, email: $email, password: $hashed_password, phone: $phone, name: $name, last_name: $last_name);

      $create_user = createLocalUser($users_db_path, $user_id, $user_data);


      if ($create_user === false) {
        echo "Ошибка записи данных пользователя в файл.";
      } else {

        $_SESSION['USER_ID'] = $user_id;
        $_SESSION['IS_AUTHORIZED'] = true;
        header('Location: /public/Personal/cabinet.php');
        die();
      }
    } else {
      if (is_array($validate_result)) {
        echo "<ul>";
        foreach ($validate_result as $error) {
          echo "<li>$error</li>";
        }
        echo "</ul>";
      }
    }
  }


  if (isset($_POST['exit-button']))
  {
    session_unset();
    session_destroy();
    header('Location: /public');
    die();
  }

  if(!empty($_POST["LOGIN"]))
  {
    $email = strtolower(cleanInput($_POST["LOGIN"]["email"]));
    $password = cleanInput($_POST["LOGIN"]["password"]);


    foreach ($users as $user) {
      if ($user["EMAIL"] == $email) {
        if (password_verify($password, $user["PASSWORD"])) {
          $_SESSION['USER_ID'] = $user['ID'];
          $_SESSION['IS_AUTHORIZED'] = true;
          header('Location: /public/Personal/cabinet.php');
          die();
        }
      }
    }
    $err["wrong"] = "Неправильный email или пароль.";
  }

}
