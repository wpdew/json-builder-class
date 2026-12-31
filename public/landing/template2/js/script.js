(function () {
	/* === TIMER (etalon logic — countdown to midnight) === */
	function pad(s) {
		return ('00' + s).substr(-2);
	}

	function updateTimer() {
		var Now = new Date(),
			Finish = new Date();
		Finish.setHours(23, 59, 59, 999);
		if (Now.getHours() === 23 && Now.getMinutes() === 59 && Now.getSeconds() === 59) {
			Finish.setDate(Finish.getDate() + 1);
		}
		var sec = Math.floor((Finish.getTime() - Now.getTime()) / 1000);
		if (sec < 0) sec = 0;
		var hrs = Math.floor(sec / 3600);
		sec -= hrs * 3600;
		var min = Math.floor(sec / 60);
		sec -= min * 60;
		$('.hours').text(pad(hrs));
		$('.minutes').text(pad(min));
		$('.seconds').text(pad(sec));
		setTimeout(updateTimer, 250);
	}

	/* === FOMO TOAST === */
	var fomoNames = [{
			n: 'Таня',
			c: 'Луцьк'
		}, {
			n: 'Олег',
			c: 'Київ'
		}, {
			n: 'Марія',
			c: 'Харків'
		},
		{
			n: 'Дмитро',
			c: 'Одеса'
		}, {
			n: 'Наталя',
			c: 'Львів'
		}, {
			n: 'Андрій',
			c: 'Дніпро'
		},
		{
			n: 'Ірина',
			c: 'Запоріжжя'
		}, {
			n: 'Сергій',
			c: 'Вінниця'
		}, {
			n: 'Оксана',
			c: 'Полтава'
		},
		{
			n: 'Юлія',
			c: 'Тернопіль'
		}
	];
	var fomoIdx = 0;

	function showFomo() {
		var d = fomoNames[fomoIdx % fomoNames.length];
		fomoIdx++;
		var qty = Math.floor(Math.random() * 3) + 1;
		$('#fomoTitle').text(d.n + ' (м. ' + d.c + ')');
		$('#fomoDesc').text('щойно замовив(ла) ' + qty + ' шт');
		var m = Math.floor(Math.random() * 14) + 1;
		$('#fomoTime').text(m + ' хв тому');
		var toast = $('#fomoToast');
		toast.addClass('show');
		setTimeout(function () {
			toast.removeClass('show');
		}, 4000);
	}

	function scheduleFomo() {
		var delay = Math.floor(Math.random() * 15000) + 8000;
		setTimeout(function () {
			showFomo();
			scheduleFomo();
		}, delay);
	}

	/* === STICKY BAR === */
	function handleStickyBar() {
		var bar = document.getElementById('sticky-bar');
		var order2 = document.getElementById('order2');
		if (!bar) return;
		var scrollY = window.scrollY || window.pageYOffset;
		var triggerAt = 400;
		var hideAt = order2 ? order2.getBoundingClientRect().top + window.scrollY - window.innerHeight : Infinity;
		if (scrollY > triggerAt && scrollY < hideAt) {
			bar.classList.add('visible');
		} else {
			bar.classList.remove('visible');
		}
	}

	$(function () {
		updateTimer();
		scheduleFomo();

		// Smooth scroll for anchors
		$('a[href^="#"]').on('click', function () {
			var t = $(this).attr('href');
			if (t.length > 1 && $(t).length) {
				$('html,body').animate({
					scrollTop: $(t).offset().top
				}, 400);
			}
			return false;
		});

		// Sticky bar on scroll
		$(window).on('scroll', handleStickyBar);
		handleStickyBar();
	});
})();

$('select[name="comment"]').on('change', function () {
	var count = $(this).find('option:selected').data('count');
	var prise = $(this).find('option:selected').data('prise');
	var product_id = $(this).find('option:selected').data('productid');
	$('input[name="count"]').val(count);
	$('input[name="product_price"]').val(prise);
	$('input[name="product_id"]').val(product_id);
});