(function () {
    var DEFAULT_DISCOUNT_OPTIONS = [0, 5, 10, 15];
    var DISCOUNT_OPTIONS = resolveDiscountOptions();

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
    `;
    document.head.appendChild(style);

    function parsePrice(rawValue) {
        return Number(
            String(rawValue || '')
                .replace(/[^\d.,-]/g, '')
                .replace(',', '.')
        ) || 0;
    }

    function resolveDiscountOptions() {
        var scriptElement = document.currentScript || document.querySelector('script[src*="simple-select-persent.js"][data-discount]');
        if (!scriptElement) return DEFAULT_DISCOUNT_OPTIONS;

        var rawDiscounts = scriptElement.dataset.discount;
        if (!rawDiscounts) return DEFAULT_DISCOUNT_OPTIONS;

        try {
            var parsedDiscounts = JSON.parse(rawDiscounts);
            return Array.isArray(parsedDiscounts) ? parsedDiscounts : DEFAULT_DISCOUNT_OPTIONS;
        } catch (error) {
            console.error('Invalid data-discount JSON:', error);
            return DEFAULT_DISCOUNT_OPTIONS;
        }
    }

    function formatPrice(value) {
        return Math.round(value).toLocaleString('uk-UA') + ' грн';
    }

    function resolveBasePrice() {
        var priceNewElement = document.querySelector('[data-pricenew]');
        if (priceNewElement && priceNewElement.dataset.pricenew) {
            return parsePrice(priceNewElement.dataset.pricenew);
        }

        var formPriceInput = document.querySelector('.order_form input[name="product_price"]');
        if (formPriceInput) {
            return parsePrice(formPriceInput.value);
        }

        var shownPriceElement = document.querySelector('.price_item.new .value');
        if (shownPriceElement) {
            return parsePrice(shownPriceElement.textContent);
        }

        return 0;
    }

    function getOptions(basePrice) {
        return DISCOUNT_OPTIONS.map(function (item) {
            if (typeof item === 'number' || typeof item === 'string') {
                return {
                    count: 1,
                    discount: Number(item),
                    label: '1 шт'
                };
            }

            if (!item || typeof item !== 'object') return null;

            return {
                count: Number(item.count),
                discount: Number(item.discount),
                label: String(item.label || '')
            };
        })
            .filter(function (item) {
                return item &&
                    Number.isFinite(item.count) &&
                    item.count > 0 &&
                    Number.isFinite(item.discount) &&
                    item.discount >= 0;
            })
            .map(function (item) {
            var count = item.count;
            var discountNumber = item.discount;
            var fullTotal = basePrice * count;
            var total = Math.round(fullTotal - (fullTotal * discountNumber / 100));
            var saving = Math.round(fullTotal - total);
            var name = item.label || (count + ' шт');

            return {
                count: count,
                discount: discountNumber,
                total: total,
                saving: saving,
                offer: discountNumber > 0 ? (name) : name
            };
        });
    }

    function createSelector(options) {
        var wrapper = document.createElement('div');
        wrapper.className = 'offer-selector';

        var buttons = options.map(function (option, index) {
            var isActive = index === 0 ? ' active' : '';
            var badge = option.discount > 0
                ? '<span class="offer-option__badge">-' + option.discount + '%</span>'
                : '';
            var note = option.discount > 0
                ? 'Економія ' + formatPrice(option.saving)
                : 'Базова ціна';

            return (
                '<button type="button" class="offer-option' + isActive + '" data-discount="' + option.discount + '" data-count="' + option.count + '" data-total="' + option.total + '" data-offer="' + option.offer + '">' +
                    badge +
                    '<span class="offer-option__name">' + option.offer + '</span>' +
                    '<span class="offer-option__note">' + note + '</span>' +
                    '<span class="offer-option__price">' + formatPrice(option.total) + '</span>' +
                '</button>'
            );
        }).join('');

        wrapper.innerHTML =
            '<div class="offer-selector__title">Оберіть знижку:</div>' +
            '<div class="offer-selector__options">' + buttons + '</div>';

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

    function applySelection(discount, count, total, offer) {
        var selectedDiscount = Number(discount) || 0;
        var selectedCount = Number(count) || 1;
        var selectedTotal = Number(total) || 0;
        var selectedUnitPrice = selectedTotal / selectedCount;

        document.querySelectorAll('.offer-selector').forEach(function (selector) {
            selector.querySelectorAll('.offer-option').forEach(function (option) {
                option.classList.toggle('active',
                    Number(option.dataset.discount) === selectedDiscount &&
                    Number(option.dataset.count) === selectedCount
                );
            });
        });

        document.querySelectorAll('.price_item.new .value').forEach(function (priceElement) {
            priceElement.textContent = formatPrice(selectedTotal);
        });
        updateTotalDisplay(selectedTotal);

        document.querySelectorAll('.order_form').forEach(function (form) {
            var offerInput = form.querySelector('input[name="offer"]');
            var quantityInput = form.querySelector('input[name="count"]');
            var unitPriceInput = form.querySelector('input[name="product_price"]');
            var totalInput = form.querySelector('input[name="total_price"]');
            var discountInput = form.querySelector('input[name="discount"]');

            if (offerInput) offerInput.value = offer;
            if (quantityInput) quantityInput.value = selectedCount;
            if (unitPriceInput) unitPriceInput.value = selectedUnitPrice.toFixed(2);
            if (totalInput) totalInput.value = selectedTotal.toFixed(2);
            if (discountInput) discountInput.value = selectedDiscount;
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var basePrice = resolveBasePrice();
        if (!basePrice) return;

        var options = getOptions(basePrice);
        if (!options.length) return;

        document.querySelectorAll('.order_form').forEach(function (form) {
            form.insertAdjacentElement('beforebegin', createSelector(options));
            form.insertAdjacentElement('beforebegin', createTotalBlock(options[0].total));
        });

        document.addEventListener('click', function (event) {
            var option = event.target.closest('.offer-option');
            if (!option) return;

            applySelection(
                option.dataset.discount,
                option.dataset.count,
                option.dataset.total,
                option.dataset.offer
            );
        });

        applySelection(
            options[0].discount,
            options[0].count,
            options[0].total,
            options[0].offer
        );
    });
})();