console.log('Hello, design4 template!');
//.date-range
document.addEventListener("DOMContentLoaded", function () {
	const dateRanges = document.querySelectorAll(".date-range");
	if (dateRanges.length) {
		const now = new Date();

		// "Неделю назад"
		const weekAgo = new Date();
		weekAgo.setDate(now.getDate() - 7);

		// "Завтра"
		const tomorrow = new Date();
		tomorrow.setDate(now.getDate() + 1);

		// Функция для форматирования даты в dd.mm.yyyy
		function formatDate(date) {
			let d = date.getDate().toString().padStart(2, "0");
			let m = (date.getMonth() + 1).toString().padStart(2, "0");
			let y = date.getFullYear();
			return `${d}.${m}.${y}`;
		}

		dateRanges.forEach(el => {
			el.textContent = `з ${formatDate(weekAgo)} по ${formatDate(tomorrow)}`;
		});
	}
});
jQuery(document).ready(function($) {

	function update() {
		var Now = new Date(), Finish = new Date();
		Finish.setHours( 23);
		Finish.setMinutes( 59);
		Finish.setSeconds( 59);
		if( Now.getHours() === 23  &&  Now.getMinutes() === 59  &&  Now.getSeconds === 59) {
			Finish.setDate( Finish.getDate() + 1);
		}
		var sec = Math.floor( ( Finish.getTime() - Now.getTime()) / 1000);
		var hrs = Math.floor( sec / 3600);
		sec -= hrs * 3600;
		var min = Math.floor( sec / 60);
		sec -= min * 60;
		$(".timer .hours").html( pad(hrs));
		$(".timer .minutes").html( pad(min));
		$(".timer .seconds").html( pad(sec));
		setTimeout( update, 200);
	}
	function pad(s) {
		s = ("00"+s).substr(-2);
		return "<span>" + s[0] + "</span><span>" + s[1] + "</span>";
	}
	update();

	$(".owl-carousel").owlCarousel({
		items: 1,
		loop: true,
		smartSpeed: 300,
		mouseDrag: false,
		pullDrag: false,
		dots: false,
		nav: true,
		navText: ""
	});

});



					
			