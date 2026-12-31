/* === CSS === */
var style = document.createElement('style');
style.textContent = `
    .offer-selector {
        margin: 6px 15px;
        padding: 0;
        color: #222;
        box-sizing: border-box;
    }
    .offer-selector__title {
        margin: 0px 0px 20px 0px;
		font-size: 17px;
		padding-top: 10px;
		line-height: 1.2;
		font-weight: 800;
		text-align: center;
		text-transform: uppercase;
    }
    .offer-selector__options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .offer-option {
        position: relative;
        flex: 1;
        min-height: 74px;
        padding: 10px 6px 8px;
        border: 2px solid var(--glassed-border, #c7e1f1);
        border-radius: 8px;
        background: #fff;
        color: #222;
        font-family: inherit;
        cursor: pointer;
        box-sizing: border-box;
        transition: .15s ease;
    }
    .offer-option.active {
        border-color: var(--glassed-shadow, #004679);
        background: #f4fbf4;
		transform: translateY(-4px);
    	box-shadow: 0 14px 32px rgba(0, 0, 0, 0.09);
    }
    .offer-option__badge {
        position: absolute;
        top: -9px;
        right: 7px;
        padding: 3px 7px;
        border-radius: 5px;
        background: #004d36;
        color: #fff;
        font-size: 11px;
        line-height: 1.2;
        font-weight: 800;
        white-space: nowrap;
    }
    .offer-option__name {
        display: block;
        margin-bottom: 4px;
        font-size: 20px;
        line-height: 1.1;
        font-weight: 900;
        text-align: center;
    }
    .offer-option__note {
        display: block;
        min-height: 16px;
        margin-bottom: 2px;
        font-size: 11px;
        line-height: 1.15;
        font-weight: 700;
        text-align: center;
        color: #2e7d32;
    }
    .offer-option__price {
        display: block;
        font-size: 22px;
        line-height: 1.2;
        font-weight: 700;
        text-align: center;
        color: #555;
    }
    .offer-total {
        display: flex;
		gap: 10px;
		margin: 10px 15px 6px;
		padding: 4px 0px;
		border: 2px solid var(--glassed-shadow, #004679);
		border-radius: 10px;
		background: #f4fbf4;
		text-align: center;
		font-size: 18px;
		font-weight: 800;
		color: #222;
		line-height: 1.3;
		box-sizing: border-box;
		justify-content: center;
		align-items: center;
    }
    .offer-total__label {
        margin: 3px 0px 0px 0px;
		font-size: 14px;
		font-weight: 700;
		color: #555;
		text-transform: uppercase;
		letter-spacing: 0.02em;
    }
    .offer-total__value {
        font-size: 26px;
		font-weight: 900;
		color: #004679;
    }
    .promo-1p1 {
        margin: 15px 0;
        padding: 15px;
        border: 2px solid #4caf50;
        border-radius: 12px;
        text-align: center;
        background: #fff;
    }
    .promo-1p1 h3 {
        margin: 0;
        color: #2e7d32;
        font-size: 32px;
        font-weight: 900;
    }
    .promo-1p1 p {
        margin: 5px 0 0;
        color: #2e7d32;
        font-size: 20px;
        font-weight: 700;
    }
	.offer-total {
		display: flex;
		gap: 10px;
		margin: 10px 15px 6px;
		padding: 4px 0px;
		border: 2px solid var(--glassed-shadow, #004679);
		border-radius: 10px;
		background: #f4fbf4;
		text-align: center;
		font-size: 18px;
		font-weight: 800;
		color: #222;
		line-height: 1.3;
		box-sizing: border-box;
		justify-content: center;
		align-items: center;
	}
	.offer-total__label {
		margin: 3px 0px 0px 0px;
		font-size: 14px;
		font-weight: 700;
		color: #555;
		text-transform: uppercase;
		letter-spacing: 0.02em;
	}
	.offer-total__value {
		font-size: 26px;
		font-weight: 900;
		color: #004679;
	}
`;
document.head.appendChild(style);

	(function () {
		//data-pricenew 
		var priceNewElement = document.querySelector('[data-pricenew]');
		var unitPrice = Number(priceNewElement.dataset.pricenew.toString().replace(/[^\d.,-]/g, '').replace(',', '.')) || 0;

		function formatPrice(value) {
			return Math.round(value).toLocaleString('uk-UA') + ' грн';
		}

		function createSelector() {
			var wrapper = document.createElement('div');
			wrapper.className = 'offer-selector';
			wrapper.innerHTML =
				'<div class="offer-selector__title">Оберіть кількість:</div>' +
				'<div class="offer-selector__options">' +
				'<button type="button" class="offer-option active" data-multiplier="1" data-quantity="1" data-offer="1 шт">' +
				'<span class="offer-option__name">1 шт</span>' +
				'<span class="offer-option__note"> </span>' +
				'<span class="offer-option__price">' + formatPrice(unitPrice) + '</span>' +
				'</button>' +
				'<button type="button" class="offer-option" data-multiplier="2" data-quantity="3" data-offer="1+1=3">' +
				'<span class="offer-option__badge">Вигідно</span>' +
				'<span class="offer-option__name">1+1=3</span>' +
				'<span class="offer-option__note">3 шт за ціною 2</span>' +
				'<span class="offer-option__price">' + formatPrice(unitPrice * 2) + '</span>' +
				'</button>' +
				'<button type="button" class="offer-option" data-multiplier="4" data-quantity="6" data-offer="2+2=6">' +
				'<span class="offer-option__badge">Мега</span>' +
				'<span class="offer-option__name">2+2=6</span>' +
				'<span class="offer-option__note">6 шт за ціною 4</span>' +
				'<span class="offer-option__price">' + formatPrice(unitPrice * 4) + '</span>' +
				'</button>' +
				'</div>';
			return wrapper;
		}

		function createTotalBlock(initialTotal) {
			var total = document.createElement('div');
			total.className = 'offer-total';
			total.innerHTML =
				'<span class="offer-total__label">РАЗОМ ДО ОПЛАТИ</span>' +
				'<span class="offer-total__value">' + formatPrice(initialTotal) + '</span>';
			return total;
		}

		function updateTotalDisplay(total) {
			document.querySelectorAll('.offer-total__value').forEach(function (valueElement) {
				valueElement.textContent = formatPrice(total);
			});
		}

		function applySelection(multiplier, quantity, offer) {
			var selectedMultiplier = Number(multiplier) || 1;
			var selectedQuantity = Number(quantity) || 1;
			var total = unitPrice * selectedMultiplier;
			var pricePerItem = total / selectedQuantity;

			document.querySelectorAll('.offer-selector').forEach(function (selector) {
				selector.querySelectorAll('.offer-option').forEach(function (option) {
					option.classList.toggle(
						'active',
						Number(option.dataset.multiplier) === selectedMultiplier
					);
				});
			});

			document.querySelectorAll('.price_item.new .value').forEach(function (priceElement) {
				priceElement.textContent = formatPrice(total);
			});
			updateTotalDisplay(total);

			document.querySelectorAll('.order_form').forEach(function (form) {
				var offerInput = form.querySelector('input[name="offer"]');
				var quantityInput = form.querySelector('input[name="count"]');
				var unitPriceInput = form.querySelector('input[name="product_price"]');
				var totalInput = form.querySelector('input[name="total_price"]');

				if (offerInput) offerInput.value = offer;
				if (quantityInput) quantityInput.value = selectedQuantity;
				if (unitPriceInput) unitPriceInput.value = pricePerItem.toFixed(2);
				if (totalInput) totalInput.value = total.toFixed(2);
			});
		}

		document.addEventListener('DOMContentLoaded', function () {
			document.querySelectorAll('.order_form').forEach(function (form) {
				form.insertAdjacentElement('beforebegin', createSelector());
				form.insertAdjacentElement('beforebegin', createTotalBlock(unitPrice));
			});

			document.addEventListener('click', function (event) {
				var option = event.target.closest('.offer-option');
				if (!option) return;

				applySelection(
					option.dataset.multiplier,
					option.dataset.quantity,
					option.dataset.offer
				);
			});

			applySelection(1, 1, '1 шт');
		});
	})();