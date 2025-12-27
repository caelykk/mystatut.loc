<?php
require_once __DIR__ . "/data_helpers.php";

function validateLength($value, $minLength, $maxLength = null): bool
{
	$length = mb_strlen($value);
	return $length >= $minLength && ($maxLength === null || $length <= $maxLength);
}

function validateName($name): bool
{
//	$namePattern = '/^[a-zA-Zа-яА-ЯёЁ]+([ \'-][a-zA-Zа-яА-ЯёЁ]+)*$/u';
//	$namePattern = '/^[1a-zA-Zа-яА-ЯёЁ]+([0-9]*)*([\'-][1a-zA-Zа-яА-ЯёЁ]+([0-9]*)*)*$/u';
	$namePattern = '/^[1a-zA-Zа-яА-ЯёЁ]*([\' -][1a-zA-Zа-яА-ЯёЁ]*)*$/u';
	return preg_match($namePattern, $name);
}

function validateEmail($email): bool
{
	return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}


function validatePhone($phone): bool
{
	$phonePattern = '/^(\+7|7|8)?[\s\-]?\(?[489][0-9]{2}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{2}[\s\-]?[0-9]{2}$/';
	return preg_match($phonePattern, $phone);
}

function validatePassword($password): bool
{
	$passwPattern = '/^(.{0,7}|[^0-9]*|[^A-Z]*|[^a-z]*|[a-zA-Z0-9]*)$/';
	return !preg_match($passwPattern, $password);
}

function validatePrivacy($privacyCheck): bool
{
	return $privacyCheck === 'on' || $privacyCheck === '1';
}


function regValidation($name, $email, $phone, $password, $privacy_policy, $last_name=null): bool | array
{
	$is_valid = true;
	$errors = [];

	if (empty($name) || empty($email) || empty($phone) || empty($password)) {
		$is_valid = false;
		$errors["required"] = 'Заполните все поля отмеченные *';
	}
	else if (!validateName($name) && !validateLength($name, 2, 10))
	{
		$is_valid = false;
		$errors[] = 'Некорректное имя';
	}

	else if (!validateEmail($email))
	{
		$is_valid = false;
		$errors[] = 'Некорректный email';
	}

	else if (!validatePhone($phone))
	{
		$is_valid = false;
		$errors[] = 'Некорректный телефон';
	}

	else if (!validatePassword($password))
	{
		$is_valid = false;
		$errors[] = 'Некорректный Пароль';
	}

	else if (!validatePrivacy($privacy_policy))
	{
		$is_valid = false;
		$errors[] = 'Отметь галочку';
	}
	return $is_valid ? true : $errors;
}

function cabinetValidation( $email='', $name='', $last_name='', $second_name='', $phone='', $add_phone='', $gender='', $birthday=''): bool|array
{
	$is_valid = true;
	$errors = [];

//	if (empty($name) || empty($email) || empty($phone)) {
//		$is_valid = false;
//		$errors["required"] = 'Заполните все поля отмеченные *';
////		$errors[] = 'Имя, e-mail и телефон обязательны';
//	}

	if(!validateName($name)) {
		$is_valid = false;
		$errors["name"] = 'Имя может содержать символы: 1, апостроф \', тире - и символы русского и английского алфавитов';
		$errors[] = 'Некорректное имя';
	} else if (!validateLength($name, 2, 26)) {
		$is_valid = false;
		$errors["name"] = 'Имя не может содержать менее 2 и более 26 символов';
	}


	if (!validateName($last_name))
	{
		$is_valid = false;
		$errors["last_name"] = 'Фамилия может содержать символы: 1, апостроф \', тире - и символы русского и английского алфавитов';
	} else if (!validateLength($last_name, 2, 26)) {
		$is_valid = false;
		$errors["last_name"] = 'Фамилия не может содержать менее 2 и более 26 символов';
	}

	if (!validateName($second_name))
	{
		$is_valid = false;
		$errors["second_name"] = 'Отчество может содержать символы: 1, апостроф \', тире - и символы русского и английского алфавитов';
	} else if (!validateLength($second_name, 0, 26)) {
		$is_valid = false;
		$errors["second_name"] = 'Отчество не может содержать более 26 символов';
	}

	if (!validateEmail($email))
	{
		$is_valid = false;
		$errors["email"] = 'Некорректный email';
	}

	if (!validatePhone($phone))
	{
		$is_valid = false;
		$errors["phone"] = 'Некорректный телефон';
	}

	if (($add_phone && !validatePhone($add_phone)))
	{
		$is_valid = false;
		$errors["add_phone"] = 'Некорректный телефон';
	}

	return $is_valid ? true : $errors;
}