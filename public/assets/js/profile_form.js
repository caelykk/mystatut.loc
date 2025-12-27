const tabsItemEls = document.querySelectorAll('.personal__profile-menu--item');
const activeEl = document.querySelector('.personal__profile-menu--item.active');

tabsItemEls.forEach(tabsItemEl => {
	tabsItemEl.addEventListener('click', (e) => {
		e.preventDefault();
		// activeEl?.classList.remove("active");
		document.querySelector('.personal__profile-menu--item.active')?.classList.remove('active');
		tabsItemEl.classList.add('active');

	});

});



const genderInputs = document.querySelectorAll("input[type=radio]")
// const genderLabels = document.querySelectorAll('.profile__form-gender--button label');
// // console.log(genders);
//
//
//
// genderLabels.forEach(label => {
// 	if(label.control.checked) {
// 		document.querySelector("label.active")?.classList.remove("active");
// 		label.classList.add("active");
// 	}
//
// });
//
// genderLabels.forEach(label => {
// 	label.addEventListener('click', function(e) {
// 		document.querySelector("label.active")?.classList.remove("active");
// 		this.classList.toggle("active");
// 	})
//
// });

// ChatGPT
const genderLabels = document.querySelectorAll('.profile__form-gender--button label');

genderLabels.forEach(label => {
	label.addEventListener('click', () => {
		// Если label уже активен, снимаем класс "active" и убираем флажок с радио-кнопки
		if (label.classList.contains("active")) {
			label.classList.remove("active");
			label.control.checked = false;
		} else {
			// Если label не активен, снимаем "active" с других и устанавливаем его на текущий
			document.querySelector("label.active")?.classList.remove("active");
			label.classList.add("active");
			label.control.checked = true;
		}
	});
});









// Функция для проверки високосного года
// function isLeapYear(year) {
// 	return (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);
// }
//
// const yearSelect = document.getElementById('year');
// const currentYear = new Date().getFullYear();
//
// for (let i = currentYear; i >= 1900; i--)
// {
// 	const option = document.createElement('option');
// 	option.value = i;
// 	option.textContent = i;
// 	yearSelect.appendChild(option);
// }


// Функция для обновления дней в зависимости от выбранного месяца и года
// function updateDays()
// {
// 	const daySelect = document.getElementById('day');
// 	const month = document.getElementById('month').value;
// 	const year = parseInt(document.getElementById('year').value);

	// Определение количества дней в месяце
	// let daysInMonth = 31; // По умолчанию
	//
	// if (month === 4 || month === 6 || month === 9 || month === 11)
	// {
	// 	daysInMonth = 30;
	// }
	// else if (month === 2)
	// {
	// 	daysInMonth = isLeapYear(year) ? 29 : 28;
	// }

	// Очистка существующих опций
	// daySelect.innerHTML = '<option value="">День</option>';

	// Добавление новых опций
	// for (let i = 1; i <= daysInMonth; i++)
	// {
	// 	const option = document.createElement('option');
	// 	option.value = i;
	// 	option.textContent = i;
	// 	daySelect.appendChild(option);
	// }
// }
	// Заполнение опций для годов
	// const currentYear = new Date().getFullYear();
	// const yearSelect = document.getElementById('year');
	// for (let i = currentYear; i >= 1900; i--)
	// {
	// 	const option = document.createElement('option');
	// 	option.value = i;
	// 	option.textContent = i;
	// 	yearSelect.appendChild(option);
	// }


	// Добавление обработчиков событий для обновления дней
	// document.getElementById('month').addEventListener('change', updateDays);
	// document.getElementById('year').addEventListener('change', updateDays);
	//
	// const genButtons = document.querySelectorAll('.profile__gender-button label');
	// genButtons.forEach(genButtonsEl => {
	// 	genButtonsEl.addEventListener('click', () => {
	// 		document.querySelector('.active')?.classList.remove('active');
	// 		genButtonsEl.classList.add('active');
	// 	});
	// });