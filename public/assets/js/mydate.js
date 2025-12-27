
// Мой код (не доделан)

// isLeapYear = (year) => {
//     return (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);
// }
//
// getFebDays = (year) => {
//     return isLeapYear(year) ? 29 : 28;
// }
//
// let calendar = document.querySelector('.calendar')
//
// const monthNames = [
//     "Январь", "Февраль", "Март",
//     "Апрель", "Май", "Июнь",
//     "Июль", "Август", "Сентябрь",
//     "Октябрь", "Ноябрь", "Декабрь"
// ]
//
// let daysPicker = document.querySelector("#days-picker")
// let monthPicker = document.querySelector("#month-picker")
// let yearPicker = document.querySelector("#year-picker")
//
// const combine = (keys, values) =>
//     keys.reduce((acc, n, i) => (acc[n] = values[i], acc), {});
//
//
// gencal = (year) => {
//
// }
//
//
// createDays = (month, year) => {
//
//     let daysOfMonth = [31, getFebDays(year), 31, 30, 31, 30, 31, 31, 30, 31, 30, 31]
//
//     let days = daysPicker.options
//
//     for (let i = 1; i <= daysOfMonth[month]; i++) {
//         let day = document.createElement('option')
//         day.value = `${i}`
//         day.text = `${i}`
//         day.classList.add('calendar__day')
//         days.add(day)
//     }
//
//     // return obj;
// }
//
// createMonth = () => {
//     let months = monthPicker.options
//     for (let i = 0; i <= 11; i++) {
//         let month = document.createElement('option')
//         month.value = `${i + 1}`
//         month.text = `${monthNames[i]}`
//
//
//         monthPicker.onchange = () => {
//             if (i !== months.selectedIndex) {
//                 // months[months.selectedIndex].removeAttribute('selected')
//
//                 console.log(months)
//             }
//             months[months.selectedIndex].toggleAttribute('selected', true)
//         }
//         months.add(month)
//     }
//     return months
// }
//
// createYears = (start, end) => {
//     let years = yearPicker.options
//
//     for (let i = start; i <= end; i++) {
//         let year = document.createElement('option')
//         year.value = `${i}`
//         year.text = `${i}`
//         years.add(year)
//     }
//     // return years
// }
// const n = document.querySelectorAll('.calendar__month-select')
//
// // monthPicker.addEventListener('change', function () {
// //     let m = monthPicker.options
// //     console.log(m[m.selectedIndex].selected)
// // })
//
// generateCalendar = (month, year) => {
//     let currDate = new Date();
//     let currYear = {value: currDate.getFullYear()}
//
//
//     // monthPicker.onchange = () => {
//     //     console.log(monthPicker.options[month].value)
//     // }
//
//     let m = createMonth()
//     createYears(1900, currYear.value)
//     // createMonth()
//     createDays(month, year)
//     console.log()
//
// }
//
// // let  selectedMonth =
//
// generateCalendar(10, 2024)
//
//
//
// document.addEventListener('DOMContentLoaded', function(){
//     daysPicker.value = localStorage.getItem('days-picker');
//     monthPicker.value = localStorage.getItem('month-picker');
//     yearPicker.value = localStorage.getItem('year-picker');
// });
// function submitForm(){
//     const day = daysPicker.options[daysPicker.selectedIndex].value;
//     const month = monthPicker.options[monthPicker.selectedIndex].value;
//     const year = yearPicker.options[yearPicker.selectedIndex].value;
//     localStorage.setItem('days-picker', day);
//     localStorage.setItem('month-picker', month);
//     localStorage.setItem('year-picker', year);
// }

//
document.addEventListener('DOMContentLoaded', () => {
    const daysPicker = document.querySelector("#days-picker");
    const monthPicker = document.querySelector("#month-picker");
    const yearPicker = document.querySelector("#year-picker");

    if (!daysPicker || !monthPicker || !yearPicker) {
        console.error("Не найдены необходимые элементы календаря.");
        return;
    }

    // Массивы для месяцев
    const monthNames = [
        "Январь", "Февраль", "Март", "Апрель", "Май", "Июнь",
        "Июль", "Август", "Сентябрь", "Октябрь", "Ноябрь", "Декабрь"
    ];

    // Функция для проверки високосного года
    const isLeapYear = (year) => (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);
    // Функция для получения количества дней в месяце
    const getDaysInMonth = (month, year) => [31, isLeapYear(year) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31][month];

    // Функция для заполнения options в select
    const populateOptions = (element, values, placeholder, displayValues = values) => {
        const currentValue = element.value;

        const fragment = document.createDocumentFragment();
        const defaultOption = document.createElement("option");
        defaultOption.value = "";
        defaultOption.textContent = placeholder;
        fragment.appendChild(defaultOption);

        values.forEach((value, index) => {
            const option = document.createElement("option");
            option.value = value;
            option.textContent = displayValues[index];
            fragment.appendChild(option);
        });

        // Очищаем и добавляем новые опции
        while (element.firstChild) {
            element.removeChild(element.firstChild);
        }
        element.appendChild(fragment);

        // Устанавливаем значение, если оно допустимо
        if (values.includes(parseInt(currentValue))) {
            element.value = currentValue;
        } else {
            element.value = ""; // Если значение невалидно
        }
    };

    // Функция для обновления дней в зависимости от месяца и года
    const updateDays = () => {
        const month = parseInt(monthPicker.value) - 1;
        const year = parseInt(yearPicker.value);

        if (isNaN(month) || isNaN(year)) {
            populateOptions(daysPicker, [], "День");
            return;
        }

        const daysInMonth = getDaysInMonth(month, year);
        const selectedDay = parseInt(daysPicker.value);

        // Заполняем день в зависимости от месяца
        populateOptions(daysPicker, Array.from({ length: daysInMonth }, (_, i) => i + 1), "День");

        // Устанавливаем выбранный день, если он допустим
        if (selectedDay && selectedDay <= daysInMonth) {
            daysPicker.value = selectedDay;
        } else {
            daysPicker.value = ""; // Если день не допустим, сбрасываем
        }
    };

    // Инициализация значений для select элементов
    populateOptions(monthPicker, Array.from({ length: 12 }, (_, i) => i + 1), "Месяц", monthNames);

    const currentYear = new Date().getFullYear();
    populateOptions(yearPicker, Array.from({ length: currentYear - 1890 }, (_, i) => 1900 + i), "Год");

    // Получаем данные из атрибутов data-* и устанавливаем их в соответствующие select элементы
    const selectedMonth = monthPicker.getAttribute("data-selected-month");
    const selectedYear = yearPicker.getAttribute("data-selected-year");
    const selectedDay = parseInt(daysPicker.getAttribute("data-selected-day")); // Преобразуем в число

    // Устанавливаем значения месяца, года и дня
    monthPicker.value = selectedMonth || "";
    yearPicker.value = selectedYear || "";

    // Обновляем дни, если выбран месяц и год
    updateDays();

    // Устанавливаем выбранный день
    if (selectedDay) {
        daysPicker.value = selectedDay;
    }

    // Установка обработчиков событий
    monthPicker.addEventListener('change', () => {
        updateDays();
    });
    yearPicker.addEventListener('change', () => {
        updateDays();
    });
});
