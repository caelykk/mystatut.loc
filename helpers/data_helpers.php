<?php
require_once __DIR__ . "/globals.php";

function cleanInput($field, $type = 'string'): mixed
{
	$cleaned = htmlspecialchars(trim((string)$field), ENT_QUOTES, 'UTF-8');

	// Дополнительная фильтрация в зависимости от типа
	return match ($type) {
		'email' => filter_var($cleaned, FILTER_SANITIZE_EMAIL),
		'url' => filter_var($cleaned, FILTER_SANITIZE_URL),
		'int' => filter_var($cleaned, FILTER_VALIDATE_INT),
		default => $cleaned,
	};
}

function getDbFile($path, $db, $name): string
{
	return file_exists("$path/$db/$name") ? "$path/$db/$name" : false;
}


function createDatabase($path, $name): void
{
	if(!file_exists("$path/$name"))
		mkdir("$path/$name", 0777, true);
}


function getUsersIdList($path, $users = [])
{

	if (is_dir($path))
	{
		$files = scandir($path);
		if (!empty($files)) {
			foreach ($files as $file) {
				if ($file !== '.' && $file !== '..') {
					$users[] = trim($file, '.json');
				}
			}
		}
	}

	return $users;
}


function getUsersData($path): array
{
  $users_id_list = getUsersIdList($path, $users = []);
  $users_list = [];

  if (!empty($users_id_list)) {
    foreach ($users_id_list as $user) {

      $user_data = json_decode(file_get_contents("$path$user.json"), true);
      $id = $user_data["ID"];

      $users_list[$id] = $user_data;
    }
  }

  return $users_list;
}


function createLocalUser($path, $id, $user_data = []): false|int
{
  $user =  $path . $id . ".json";
  return file_put_contents($user, json_encode($user_data, JSON_UNESCAPED_UNICODE));
}

function setUserData(
		$id=null,
		$login=null,
		$email=null,
		$password=null,
		$phone=null,
		$addPhone=null,
		$name=null,
		$last_name=null,
		$secondName=null,
		$birthday=null,
		$gender=null

): array

{
  return [
      "ID" => $id,
			"LOGIN" => $login,
			"EMAIL" => $email,
			"PASSWORD" => $password,
			"PHONE"=> $phone,
			"ADD_PHONE"=> $addPhone,
			"NAME" => $name,
			"LAST_NAME" => $last_name,
      "SECOND_NAME" => $secondName,
      "BIRTHDAY" => $birthday,
      "GENDER" => $gender,
  ];
}

function isAuth(): bool
{
	return !empty($_SESSION);
}


function getUser($id)
{

	$users = getUsersData(__DIR__ . '/../local_db/Users/');
	if(!empty($users) && isAuth()) {
			return $users[$id];
		}
	return '';
}

//function getUserData($id, $data)
//{
//	if(!empty($users))
//	{
//		foreach ($users as $user) {
//			print_r($user[]);
//		}
//	}
//	return $users[$id][$data];
//}