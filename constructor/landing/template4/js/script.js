
$('select[name="comment"]').on('change', function() {
		var count = $(this).find('option:selected').data('count');
		var prise = $(this).find('option:selected').data('prise');
		var product_id = $(this).find('option:selected').data('productid');
		$('input[name="count"]').val(count);
		$('input[name="product_price"]').val(prise);
		$('input[name="product_id"]').val(product_id);
	});
	//.btn-order scroll to form
	document.querySelector('.btn-order').addEventListener('click', function(e) {
		e.preventDefault();
		document.getElementById('order_form').scrollIntoView({
			behavior: 'smooth'
		});
	});
	// Функція для додавання нуля до чисел < 10
	function addZero(num) {
		return num < 10 ? '0' + num : num;
	}

	// Функція для оновлення таймера
	function updateTimer() {
		const now = new Date();
		const endOfDay = new Date();
		endOfDay.setHours(23, 59, 59, 999);

		// Розрахунок різниці в мілісекундах
		const diff = endOfDay - now;

		if (diff <= 0) {
			// Якщо день закінчився, встановлюємо нулі і перезапускаємо таймер
			document.querySelector('.timer .hours').textContent = '00';
			document.querySelector('.timer .minutes').textContent = '00';
			document.querySelector('.timer .seconds').textContent = '00';
			return;
		}

		// Розрахунок годин, хвилин та секунд
		const hours = Math.floor(diff / (1000 * 60 * 60));
		const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
		const seconds = Math.floor((diff % (1000 * 60)) / 1000);

		// Оновлення DOM
		document.querySelector('.timer .hours').textContent = addZero(hours);
		document.querySelector('.timer .minutes').textContent = addZero(minutes);
		document.querySelector('.timer .seconds').textContent = addZero(seconds);
	}

	// Запуск таймера при завантаженні сторінки
	//updateTimer();
	//setInterval(updateTimer, 1000);


(function() {
    // 1. Функція для створення стилів та HTML
    function injectStructure() {
        // Додаємо стилі в head
        const style = document.createElement('style');
        style.textContent = `
            .yved {
                position: fixed;
                top: 10px;
                left: 50%;
                transform: translateX(-50%);
                width: 300px;
                text-align: center;
                color: white;
                padding: 12px;
                font-size: 15px;
                border-radius: 10px;
                display: none;
                z-index: 9999;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                font-family: Arial, sans-serif;
            }
            .yvedf1 { background-color: #363636; }
            .yvedf2 { background-color: #FF5A00; }
            .yvedf3 {background-color: #32bb00;}
        `;
        document.head.appendChild(style);

        // Додаємо HTML в body
        const container = document.createElement('div');
        container.className = 'yvedw';
        container.innerHTML = `
            <div class="yved yvedf1">Разом з Вами на сайті 7 відвідувачів</div>
            <div class="yved yvedf2">Підгурська Лілія, м.Рівне, залишила заявку</div>
            <div class="yved yvedf1">Олег Степанець, м.Київ, оформив замовлення</div>
            <div class="yved yvedf2">Віктор Майборода, м.Косів, залишив заявку</div>
            <div class="yved yvedf1">Разом з Вами на сайті 6 відвідувачів</div>
            <div class="yved yvedf3">Разом з Вами на сайті 10 відвідувачів</div>
            <div class="yved yvedf1">Крапов Олег, м.Івано-Франківськ, оформив замовлення</div>
            <div class="yved yvedf1">Разом з Вами на сайті 9 відвідувачів</div>
        `;
        document.body.appendChild(container);
    }

    // 2. Логіка анімації
    function startLogic() {
        var i = 0;
        var items = window.jQuery('.yved');
        var total = items.length;

        function showNext() {
            items.hide(); 
            i++;
            if (i > total) i = 1;
            window.jQuery('.yved:nth-child(' + i + ')')
                .fadeIn(500)
                .delay(7000)
                .fadeOut(500);
        }

        setTimeout(function() {
            showNext();
            setInterval(showNext, 30000);
        }, 10000);
    }

    // 3. Перевірка завантаження сторінки та jQuery
    function main() {
        injectStructure();
        
        if (window.jQuery) {
            startLogic();
        } else {
            var script = document.createElement('script');
            script.src = "https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js";
            script.onload = startLogic;
            document.head.appendChild(script);
        }
    }

    // Запускаємо після завантаження DOM
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', main);
    } else {
        main();
    }
})();

