


<div class="calendar">
	<div class="calendar__days">
		<label for="days-picker"></label>
		<select name="day" id="days-picker" class="calendar__days-select" autocomplete="on"
		        data-selected-day="<?= $selectedDay ?>">
		</select>
	</div>

	<div class="calendar__months">
		<label for="month-picker"></label>
		<select name="month" id="month-picker" class="calendar__month-select" autocomplete="on"
		        data-selected-month="<?= $selectedMonth ?>">
		</select>
	</div>

	<div class="calendar__years">
		<label for="year-picker"></label>
		<select name="year" id="year-picker" class="calendar__year-select" autocomplete="on"
		        data-selected-year="<?= $selectedYear ?>">
		</select>
	</div>
</div>