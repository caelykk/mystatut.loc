<?php ob_start();?>

<?php require_once __DIR__ . "/../include_parts/header.php"; ?>
<?php require_once __DIR__ . "/../../helpers/globals.php"; ?>
<?php require_once __DIR__ . "/../../helpers/data_helpers.php"; ?>
<?php require_once __DIR__ . "/../../helpers/validation.php"; ?>
<?php require_once __DIR__ . "/../../helpers/functions.php"; ?>
<?php require_once __DIR__ . "/../../helpers/mailer.php"; ?>

<?php
print_r($success);

if (!empty($_SESSION) && $_SESSION["IS_AUTHORIZED"]):
	$user = getUser($_SESSION["USER_ID"]);
	$local_db_path = ROOT . "/local_db";
	$filename = getDbFile($local_db_path, 'Users', $user["ID"] . '.json');

	if ($filename)
	{
		$file = json_decode(file_get_contents($filename), true);

		// Проверка на наличие даты рождения и разбиение её на день, месяц, год
		if (!empty($file["BIRTHDAY"])) {
			list($selectedYear, $selectedMonth, $selectedDay) = explode('-', $file["BIRTHDAY"]);
			$selectedDay = (int)$selectedDay;
			$selectedMonth = (int)$selectedMonth;
			$selectedYear = (int)$selectedYear;
		}
	}

	if ($_SERVER["REQUEST_METHOD"] == "POST")
	{
		$email = strtolower(cleanInput($_POST["EMAIL"]));
		$phone = cleanInput($_POST["PHONE"]);
		$add_phone = cleanInput($_POST["ADD_PHONE"]);
		$last_name = cleanInput($_POST["LAST_NAME"]);
		$name = cleanInput($_POST["NAME"]);
		$second_name = cleanInput($_POST["SECOND_NAME"]);
		$gender = !empty($_POST["GENDER"]) ? cleanInput($_POST["GENDER"]) : '';

		$birthday_date = prepareDate(cleanInput($_POST["day"]), cleanInput($_POST["month"]), cleanInput($_POST["year"]));

		$fields = [$email, $phone, $add_phone, $last_name, $name, $second_name];

		$validate_result = cabinetValidation(email: $email, name: $name, last_name: $last_name, second_name: $second_name, phone: $phone, add_phone: $add_phone, gender: $gender);

		if($validate_result === true && $filename)
		{
			$file["NAME"] = $name;
			$file["PHONE"] = $phone;
			$file["ADD_PHONE"] = $add_phone;
			$file["EMAIL"] = $email;
			$file["LAST_NAME"] = $last_name;
			$file["SECOND_NAME"] = $second_name;
			$file["GENDER"] = $gender;
			$file["BIRTHDAY"] = $birthday_date ?? '';

			file_put_contents($filename, json_encode($file, JSON_UNESCAPED_UNICODE));
		}
	}


?>


<section class="personal">
  <div class="container">
    <div class="personal__wrapper">

      <h1 class="personal__title">Мой кабинет</h1>

      <div class="personal__wrapper-container">
        <?php require_once __DIR__ . "/../include_parts/cabinet_aside_menu.php" ?>

        <div class="personal__profile">

          <div class="personal__profile-title">
            <h2>Мой профиль</h2>
          </div>

          <ul class="personal__profile-menu">
            <li class="personal__profile-menu--item active"><a href="">Личные данные</a></li>
            <li class="personal__profile-menu--item"><a href="">Адреса доставки</a></li>
            <li class="personal__profile-menu--item"><a href="">Пароль</a></li>
          </ul>

          <div class="personal__profile-form">
            <form
		            action="#"
		            method="post"
		            name="profile_form"
		            enctype="multipart/form-data"
		            class="profile__form"
            >

              <div class="profile__form-wrapper">


                <?php // ********************* Поле e-mail ***************************************************?>
                <div class="profile__form-item profile__form-email">
                  <label for="EMAIL" class="profile__form-label">
                    <span class="starrequired">
	                    <span>E-Mail</span>
	                    *
                    </span>
                    <input type="text" name="EMAIL" id="EMAIL" maxlength="50" value="<?=$user["EMAIL"]?>" />
                  </label>
	                <small class="profile__form-error"><?=$validate_result["email"] ?? ''?></small>
                </div>
                <?php // ********************* Поле e-mail ***************************************************?>


                <?php // ********************* Поля телефонов ***************************************************?>
                <div class="profile__form-item profile__form-phone">
                  <div class="profile__form-phone--main">
                    <label for="PHONE" class="profile__form-label">
                      <span class="starrequired">
                        <span>Номер телефона</span>
                        *
                      </span>

                      <input type="text" name="PHONE" id="PHONE" maxlength="255" value="<?=$user["PHONE"]?>" />
                    </label>
	                  <small class="profile__form-error"><?=$validate_result["phone"] ?? ''?></small>
                  </div>

                  <div class="profile__form-phone--add">
                    <label for="ADD_PHONE" class="profile__form-label">
                        <span>Дополнительный номер</span>
                      <input type="text" name="ADD_PHONE" id="ADD_PHONE" maxlength="255" value="<?=$user["ADD_PHONE"]?>" />
                    </label>
	                  <small class="profile__form-error profile__form-error--add-phone"><?=$validate_result["add_phone"] ?? ''?></small>
                  </div>
                </div>
                <?php // ********************* Поля телефонов ***************************************************?>


                <?php // ********************* Поля Ф.И.О. ***************************************************?>
                <div class="profile__form-item profile__form-surname">
                  <label for="LAST_NAME" class="profile__form-label">
                    <span class="starrequired">
                      <span>Фамилия</span>
	                    *
                    </span>
                    <input type="text" name="LAST_NAME" id="LAST_NAME" maxlength="50" value="<?=$user["LAST_NAME"]?>" />
                  </label>
	                <small class="profile__form-error"><?=$validate_result["last_name"] ?? ''?></small>

                </div>

                <div class="profile__form-item profile__form-name">
                  <label for="NAME" class="profile__form-label">
	                  <span class="starrequired">
		                  <span>Имя</span>
		                  *
	                  </span>
	                  <input type="text" name="NAME" id="NAME" maxlength="50" value="<?=$user["NAME"]?>" />
                  </label>
									<small class="profile__form-error"><?=$validate_result["name"] ?? ''?></small>
                </div>

                <div class="profile__form-item profile__form-secondName">
                  <label for="SECOND_NAME" class="profile__form-label">
                    <span>Отчество</span>
                    <input type="text" name="SECOND_NAME" id="SECOND_NAME" maxlength="50" value="<?=$user["SECOND_NAME"]?>" />
                  </label>
	                <small class="profile__form-error"><?=$validate_result["second_name"] ?? ''?></small>
                </div>
                <?php // ********************* Поля Ф.И.О. ***************************************************?>


                <?php // ********************* Дата рождения ***************************************************?>
                <div class="profile__form-item profile__form-birthday">

                  <label for="BIRTHDAY" class="profile__form-label">
	                  <span>Дата рождения</span>
	                  <?php require_once __DIR__ . "/../include_parts/mydate.php"?>
                  </label>
	                <small class="profile__form-error"><?=$validate_result["birthday"] ?? ''?></small>

                </div>
                <?php // ********************* Дата рождения ***************************************************?>


                <?php // ********************* Пол ***************************************************?>
                <div class="profile__form-item profile__form-gender">
                  <span>Пол</span>
                  <div class="profile__form-gender--buttons">
                    <div class="profile__form-gender--button">
                      <label class="<?=$user["GENDER"] == "M" ? "active" : ''?>" for="male">Мужской</label>
                      <input type="radio" name="GENDER" id="male" value="M" <?=$user["GENDER"] == "M" ? " checked=\"checked\"" : ""?>/>
                    </div>

                    <div class="profile__form-gender--button">
                      <label class="<?=$user["GENDER"] == "F" ? "active" : ""?>" for="female">Женский</label>
                      <input type="radio" name="GENDER" id="female" value="F" <?=$user["GENDER"] == "F" ? " checked=\"checked\"" : ""?>/>
                    </div>
                  </div>
                </div>
                <?php // ********************* Пол ***************************************************?>


                <?php // ********************* Кнопка СОХРАНИТЬ ***************************************************?>
                <div class="profile__form-item profile__form-saveButton">
                  <label for="save">
                    <input type="submit" name="save" id="save" value="Сохранить">
                  </label>
                </div>
                <?php // ********************* Кнопка СОХРАНИТЬ ***************************************************?>


              </div>


              <div class="">
                <?php require_once ROOT . "/public/include_parts/mydate.php"?>
              </div>
            </form>
        </div>
      </div>
      </div>
    </div>
  </div>
</section>

	<script>
			const selectedDate = {
					day: <?php echo json_encode($selectedDay); ?>,
					month: <?php echo json_encode($selectedMonth); ?>,
					year: <?php echo json_encode($selectedYear); ?>
			};
	</script>

<?php else:
	Redirect('/public/404.php');?>
<?php  endif?>

<?php require_once __DIR__ . "/../include_parts/footer.php";

ob_end_flush(); ?>
