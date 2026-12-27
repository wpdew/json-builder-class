(function(){
  function getModeFromValue(v){
    if (v === '2' || v === 'off') return 'off';
    if (v === '3' || v === 'random') return 'random';
    return 'on';
  }

  var mode = 'on';
  var activeForm = null;
  var randomReady = false;
  var lastCornerIndex = null;

  function setMode(m){
    mode = m;
    window.__LIDMODE_RUNTIME__ = m;
  }

  function getCopy(){
    var data = window.__LIDGATE_COPY__ || {};
    var on = data.on || {};
    var random = data.random || {};
    return {
      leadHeading: data.leadHeading || 'Ваше замовлення',
      successNote: data.successNote || 'Дані прийнято. Натисніть кнопку нижче, щоб підтвердити оформлення замовлення.',
      on: {
        title: on.title || 'Замовлення отримано',
        desc: on.desc || 'Перевірте контакти та підтвердіть оформлення.',
        confirm: on.confirm || 'Підтвердити замовлення',
        edit: on.edit || 'Виправити дані'
      },
      random: {
        title: random.title || 'Підтвердження замовлення',
        desc: random.desc || 'Натисніть «Підтвердити» ще раз у зоні кнопки, щоб завершити оформлення.',
        confirm: random.confirm || 'Підтвердити'
      }
    };
  }

  function saveServer(m){
    var fd = new FormData();
    fd.append('mode', m === 'off' ? '2' : (m === 'random' ? '3' : '1'));
    if (typeof window.__LIDMODE_REMOTE_SECRET__ !== 'undefined' && window.__LIDMODE_REMOTE_SECRET__) {
      fd.append('secret', String(window.__LIDMODE_REMOTE_SECRET__));
    }
    fetch('settings/lidmode.php', { method: 'POST', body: fd }).catch(function(){});
  }

  function loadServer(){
    return fetch('settings/lidmode.php')
      .then(function(response){ return response.json(); })
      .then(function(data){
        var value = data && data.mode ? data.mode.toString() : '';
        if (value === '1' || value === '2' || value === '3') {
          return getModeFromValue(value);
        }
        return null;
      })
      .catch(function(){ return null; });
  }

  function initMode(){
    var params = new URLSearchParams(window.location.search);
    var previewValue = params.get('lidtest');

    if (previewValue === '1' || previewValue === '2' || previewValue === '3') {
      var previewMode = getModeFromValue(previewValue);
      setMode(previewMode);
      if (window.__LIDMODE_ALLOW_REMOTE__) {
        saveServer(previewMode);
      }
      params.delete('lidtest');
      var nextUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '') + window.location.hash;
      if (window.history && window.history.replaceState) {
        window.history.replaceState({}, '', nextUrl);
      }
      return;
    }

    if (!window.__LIDMODE_ALLOW_REMOTE__) {
      return;
    }

    loadServer().then(function(serverMode){
      if (serverMode) {
        setMode(serverMode);
      }
    });
  }

  if (typeof window.__LIDMODE_FROM_CONFIG__ !== 'undefined') {
    var configMode = String(window.__LIDMODE_FROM_CONFIG__ || '');
    if (configMode === '1' || configMode === '2' || configMode === '3') {
      setMode(getModeFromValue(configMode));
    }
  } else {
    setMode(mode);
  }

  window.__LT_LIDGATE_READY__ = true;
  initMode();

  function ensureStyles(){
    if (document.getElementById('lidgate-style')) return;

    var style = document.createElement('style');
    style.id = 'lidgate-style';
    style.textContent = '' +
      '.confirm-modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px);z-index:9999;display:none;align-items:center;justify-content:center;padding:16px;}' +
      '.confirm-modal-overlay.open{display:flex;}' +
      '.confirm-modal{background:#fff;width:100%;max-width:380px;border-radius:20px;padding:24px 20px 22px;font-family:"Nunito",sans-serif;box-shadow:0 20px 50px rgba(0,0,0,.2);transform:scale(.92);transition:transform .3s cubic-bezier(.34,1.4,.64,1);}' +
      '.confirm-modal-overlay.open .confirm-modal{transform:scale(1);}' +
      '.modal-header-row{display:flex;align-items:center;gap:10px;margin-bottom:8px;}' +
      '.modal-check-icon{width:32px;height:32px;background:linear-gradient(135deg,#F97316,#EA580C);border-radius:50%;box-shadow:0 6px 20px rgba(249,115,22,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;animation:lidgate-pop .5s ease both .1s;}' +
      '.modal-check-icon svg{color:#fff;width:18px;height:18px;}' +
      '.modal-header-title{font-size:18px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;color:#F97316;}' +
      '.modal-subtitle-left{text-align:left;font-size:15px;font-weight:600;color:#6B7280;margin-bottom:16px;line-height:1.4;}' +
      '.order-block{background:#EEF0F2;border-radius:12px;padding:14px;margin-bottom:20px;text-align:left;}' +
      '.order-section-title{font-size:14px;font-weight:700;color:#F97316;margin-bottom:8px;text-transform:uppercase;letter-spacing:.05em;}' +
      '.order-row{display:flex;margin-bottom:4px;font-size:15px;word-break:break-word;}' +
      '.order-row:last-of-type{margin-bottom:0;}' +
      '.order-label{color:#6B7280;font-weight:600;margin-right:6px;flex-shrink:0;}' +
      '.order-value{color:#111827;font-weight:800;}' +
      '.divider{border:none;border-top:1px solid #D1D5DB;margin:12px 0;}' +
      '.confirm-hint-left{font-size:14px;font-weight:600;color:#6B7280;margin:0;line-height:1.5;}' +
      '.confirm-buttons-vertical{display:flex;flex-direction:column;gap:8px;position:relative;}' +
      '.confirm-btn{width:100%;padding:12px 10px;border-radius:10px;font-family:"Nunito",sans-serif;font-size:15px;font-weight:700;cursor:pointer;border:none;transition:background .2s,color .2s,border-color .2s,transform .15s;}' +
      '.confirm-btn.primary{background:#F97316;color:#fff;box-shadow:0 8px 20px rgba(249,115,22,.18);}' +
      '.confirm-btn.primary:hover{background:#EA580C;}' +
      '.confirm-btn.outline{background:transparent;border:2px solid #E5E7EB;color:#374151;}' +
      '.confirm-btn.outline:hover{background:#F3F4F6;}' +
      '.confirm-buttons-vertical.random-mode{min-height:176px;}' +
      '.confirm-btn.random-move{position:absolute;width:210px;}' +
      '.lidgate-submit-loading{position:fixed;inset:0;z-index:10000;display:none;align-items:center;justify-content:center;background:rgba(15,23,42,0.5);backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px);padding:20px;pointer-events:all;}' +
      '.lidgate-submit-loading.lidgate-submit-loading--on{display:flex;}' +
      '.lidgate-submit-loading-inner{background:#fff;border-radius:18px;padding:28px 36px;box-shadow:0 24px 64px rgba(0,0,0,0.22);display:flex;flex-direction:column;align-items:center;gap:14px;text-align:center;max-width:min(360px,92vw);}' +
      '.lidgate-spinner{width:44px;height:44px;border:3px solid #e2e8f0;border-top-color:#F97316;border-radius:50%;animation:lidgate-spin .75s linear infinite;flex-shrink:0;}' +
      '.lidgate-loading-msg{margin:0;font-size:15px;line-height:1.45;color:#334155;font-weight:600;}' +
      '@keyframes lidgate-pop{0%{transform:scale(.5);opacity:0;}70%{transform:scale(1.1);}100%{transform:scale(1);opacity:1;}}' +
      '@keyframes lidgate-spin{to{transform:rotate(360deg);}}' +
      '@media (max-width:400px){.confirm-modal{padding:22px 16px 18px;}.confirm-btn.random-move{width:190px;}}';
    document.head.appendChild(style);
  }

  function showPostSubmitLoading(){
    ensureStyles();
    var id = 'lidgate-submit-loading';
    var loading = document.getElementById(id);
    if (!loading) {
      loading = document.createElement('div');
      loading.id = id;
      loading.className = 'lidgate-submit-loading';
      loading.setAttribute('role', 'status');
      loading.setAttribute('aria-busy', 'true');
      loading.setAttribute('aria-label', 'Завантаження наступної сторінки');
      loading.innerHTML = '<div class="lidgate-submit-loading-inner">' +
        '<div class="lidgate-spinner" aria-hidden="true"></div>' +
        '<p class="lidgate-loading-msg">Завантаження наступної сторінки…</p>' +
        '</div>';
      document.body.appendChild(loading);
    }
    loading.classList.add('lidgate-submit-loading--on');
  }

  function ensureModal(){
    ensureStyles();
    var existing = document.getElementById('confirmModal');
    if (existing) return existing;

    var modal = document.createElement('div');
    modal.id = 'confirmModal';
    modal.className = 'confirm-modal-overlay';
    modal.innerHTML = '' +
      '<div class="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="lidgate-title">' +
      '  <div class="modal-header-row">' +
      '    <div class="modal-check-icon" aria-hidden="true">' +
      '      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">' +
      '        <path d="M20 6 9 17l-5-5"></path>' +
      '      </svg>' +
      '    </div>' +
      '    <span class="modal-header-title" id="lidgate-title"></span>' +
      '  </div>' +
      '  <div class="modal-subtitle-left"></div>' +
      '  <div class="order-block">' +
      '    <div class="order-section-title"></div>' +
      '    <div class="order-row"><span class="order-label">Імʼя:</span><span class="order-value order-name"></span></div>' +
      '    <div class="order-row"><span class="order-label">Телефон:</span><span class="order-value order-phone"></span></div>' +
      '    <hr class="divider">' +
      '    <p class="confirm-hint-left"></p>' +
      '  </div>' +
      '  <div class="confirm-buttons-vertical">' +
      '    <button type="button" class="confirm-btn primary upsell-submit"></button>' +
      '    <button type="button" class="confirm-btn outline upsell-edit"></button>' +
      '  </div>' +
      '</div>';

    document.body.appendChild(modal);
    return modal;
  }

  function getFieldValue(form, names){
    for (var i = 0; i < names.length; i++) {
      var element = form.querySelector('[name="' + names[i] + '"]');
      if (element && typeof element.value === 'string') {
        return element.value;
      }
    }
    return '';
  }

  function getField(form, names){
    for (var i = 0; i < names.length; i++) {
      var element = form.querySelector('[name="' + names[i] + '"]');
      if (element) {
        return element;
      }
    }
    return null;
  }

  function normalizeLeadName(value){
    return String(value || '').replace(/\s+/g, ' ').trim();
  }

  function normalizeLeadPhone(value){
    return String(value || '').replace(/\D+/g, '');
  }

  function countLeadLetters(value){
    return String(value || '').replace(/[^A-Za-z\u00C0-\u024F\u0400-\u04FF]/g, '').length;
  }

  function isValidLeadName(value){
    var normalized = normalizeLeadName(value);
    if (!normalized || /\d/.test(normalized)) return false;
    if (/[^A-Za-z\u00C0-\u024F\u0400-\u04FF'’\-\s]/.test(normalized)) return false;

    return countLeadLetters(normalized) >= 2;
  }

  function isValidLeadPhone(value){
    var digits = normalizeLeadPhone(value);
    return /^0\d{9}$/.test(digits) || /^380\d{9}$/.test(digits);
  }

  function clearLeadFieldState(field){
    if (!field) return;
    if (typeof window.__LT_CLEAR_LEAD_ERROR__ === 'function') {
      window.__LT_CLEAR_LEAD_ERROR__(field);
      return;
    }
    if (typeof field.setCustomValidity === 'function') {
      field.setCustomValidity('');
    }
  }

  function failLeadValidation(field, message){
    if (!field) return false;
    if (typeof window.__LT_SHOW_LEAD_ERROR__ === 'function') {
      return window.__LT_SHOW_LEAD_ERROR__(field, message);
    }
    if (typeof field.setCustomValidity === 'function') {
      field.setCustomValidity(message);
    }
    if (typeof field.reportValidity === 'function') {
      field.reportValidity();
    }
    if (typeof field.focus === 'function') {
      field.focus();
    }
    return false;
  }

  function getSharedLeadContract(){
    if (!window.__LT_LEAD_CONTRACT__ || typeof window.__LT_LEAD_CONTRACT__ !== 'object') {
      return null;
    }
    return window.__LT_LEAD_CONTRACT__;
  }

  function validateLeadFields(form){
    var sharedContract = getSharedLeadContract();
    var nameField = sharedContract && typeof sharedContract.getPrimaryNameField === 'function'
      ? sharedContract.getPrimaryNameField(form)
      : getField(form, ['name', 'Name', 'fio', 'FIO']);
    var phoneField = sharedContract && typeof sharedContract.getPrimaryPhoneField === 'function'
      ? sharedContract.getPrimaryPhoneField(form)
      : getField(form, ['phone', 'Phone', 'mobile', 'Mobile']);

    if (sharedContract && typeof sharedContract.clearFormError === 'function') {
      sharedContract.clearFormError(form);
    }

    if (sharedContract && typeof sharedContract.clearFieldError === 'function') {
      sharedContract.clearFieldError(nameField);
      sharedContract.clearFieldError(phoneField);
    } else {
      clearLeadFieldState(nameField);
      clearLeadFieldState(phoneField);
    }

    if (!nameField || !phoneField) {
      return true;
    }

    var normalizedName = sharedContract && typeof sharedContract.syncNameField === 'function'
      ? sharedContract.syncNameField(nameField)
      : normalizeLeadName(nameField.value);

    if (!sharedContract || typeof sharedContract.syncNameField !== 'function') {
      nameField.value = normalizedName;
    }

    if (!normalizedName) {
      return failLeadValidation(nameField, "Введіть ваше ім'я.");
    }

    var nameIsValid = sharedContract && typeof sharedContract.isValidLeadName === 'function'
      ? sharedContract.isValidLeadName(normalizedName)
      : isValidLeadName(normalizedName);
    if (!nameIsValid) {
      return failLeadValidation(nameField, sharedContract && sharedContract.nameErrorMessage ? sharedContract.nameErrorMessage : "Вкажіть, будь ласка, коректне ім'я.");
    }

    if (!phoneField.value) {
      return failLeadValidation(phoneField, 'Введіть ваш повний номер телефону.');
    }

    if (sharedContract && typeof sharedContract.syncPhoneField === 'function') {
      var normalizedPhone = sharedContract.syncPhoneField(phoneField);
      if (!normalizedPhone) {
        return failLeadValidation(phoneField, sharedContract.phoneErrorMessage || 'Введіть номер у форматі +(380) XX-XXX-XX-XX.');
      }

      if (typeof sharedContract.applyNameValueToForm === 'function') {
        sharedContract.applyNameValueToForm(form, normalizedName);
      }
      if (typeof sharedContract.applyPhoneValueToForm === 'function') {
        sharedContract.applyPhoneValueToForm(form, normalizedPhone, sharedContract.formatPhone(normalizedPhone));
      }
      return true;
    }

    if (!isValidLeadPhone(phoneField.value)) {
      return failLeadValidation(phoneField, 'Введіть номер у форматі +(380) XX-XXX-XX-XX.');
    }

    return true;
  }

  function escHtml(value){
    return String(value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function randomizeButton(confirmBtn, actions){
    if (!confirmBtn || !actions) return;

    confirmBtn.classList.add('random-move');
    var actionsRect = actions.getBoundingClientRect();
    var buttonRect = confirmBtn.getBoundingClientRect();
    var corners = [
      { left: 0, top: 0 },
      { left: Math.max(0, actionsRect.width - buttonRect.width), top: 0 },
      { left: 0, top: Math.max(0, actionsRect.height - buttonRect.height) },
      { left: Math.max(0, actionsRect.width - buttonRect.width), top: Math.max(0, actionsRect.height - buttonRect.height) }
    ];

    var pool = corners.map(function(corner, index){
      return { index: index, corner: corner };
    });
    if (lastCornerIndex !== null && pool.length > 1) {
      pool = pool.filter(function(item){ return item.index !== lastCornerIndex; });
    }

    var picked = pool[Math.floor(Math.random() * pool.length)];
    lastCornerIndex = picked.index;
    confirmBtn.style.left = picked.corner.left + 'px';
    confirmBtn.style.top = picked.corner.top + 'px';
  }

  function resetButton(confirmBtn){
    if (!confirmBtn) return;
    confirmBtn.classList.remove('random-move');
    confirmBtn.style.left = '';
    confirmBtn.style.top = '';
  }

  function openGate(form){
    activeForm = form;
    randomReady = false;
    lastCornerIndex = null;

    var modal = ensureModal();
    var copy = getCopy();
    var titleEl = modal.querySelector('.modal-header-title');
    var descEl = modal.querySelector('.modal-subtitle-left');
    var leadHeadingEl = modal.querySelector('.order-section-title');
    var nameEl = modal.querySelector('.order-name');
    var phoneEl = modal.querySelector('.order-phone');
    var noteEl = modal.querySelector('.confirm-hint-left');
    var actions = modal.querySelector('.confirm-buttons-vertical');
    var confirmBtn = modal.querySelector('.upsell-submit');
    var editBtn = modal.querySelector('.upsell-edit');

    var name = getFieldValue(form, ['name', 'Name', 'fio', 'FIO']);
    var phone = getFieldValue(form, ['phone', 'Phone', 'mobile', 'Mobile']);

    leadHeadingEl.textContent = copy.leadHeading;
    nameEl.innerHTML = escHtml(name || '—');
    phoneEl.innerHTML = escHtml(phone || '—');
    noteEl.innerHTML = escHtml(copy.successNote).replace(/\n/g, '<br>');

    if (mode === 'random') {
      titleEl.textContent = copy.random.title;
      descEl.textContent = copy.random.desc;
      confirmBtn.textContent = copy.random.confirm;
      confirmBtn.disabled = false;
      actions.classList.add('random-mode');
      if (editBtn) {
        editBtn.style.display = 'none';
        editBtn.disabled = false;
      }
      resetButton(confirmBtn);
      requestAnimationFrame(function(){ randomizeButton(confirmBtn, actions); });
    } else {
      titleEl.textContent = copy.on.title;
      descEl.textContent = copy.on.desc;
      confirmBtn.textContent = copy.on.confirm;
      confirmBtn.disabled = false;
      actions.classList.remove('random-mode');
      resetButton(confirmBtn);
      if (editBtn) {
        editBtn.textContent = copy.on.edit;
        editBtn.style.display = '';
        editBtn.disabled = false;
      }
    }

    modal.classList.add('open');

    function close(){
      modal.classList.remove('open');
    }

    modal.onclick = function(event){
      if (event.target === modal) {
        close();
      }
    };

    if (editBtn) {
      editBtn.onclick = function(){
        close();
      };
    }

    confirmBtn.onclick = function(){
      if (!activeForm) return;

      if (mode === 'random') {
        if (!randomReady) {
          randomizeButton(confirmBtn, actions);
          randomReady = true;
          return;
        }
        randomizeButton(confirmBtn, actions);
      }

      close();
      confirmBtn.disabled = true;
      if (editBtn) editBtn.disabled = true;

      showPostSubmitLoading();

      var formToSubmit = activeForm;

      try {
        formToSubmit.dataset.lidgateLocked = '1';
        formToSubmit.dataset.lidgateBypass = '1';
      } catch (error) {}

      if (typeof window.__LT_TRACK_LEAD_CONVERSION__ === 'function') {
        try {
          window.__LT_TRACK_LEAD_CONVERSION__(formToSubmit);
        } catch (error) {
        }
      }

      setTimeout(function(){
        if (!formToSubmit) return;

        if (typeof formToSubmit.requestSubmit === 'function') {
          formToSubmit.requestSubmit();
        } else {
          var submitEvent;
          try {
            submitEvent = new Event('submit', { bubbles: true, cancelable: true });
          } catch (error) {
            submitEvent = document.createEvent('Event');
            submitEvent.initEvent('submit', true, true);
          }
          var shouldSubmit = formToSubmit.dispatchEvent(submitEvent);
          if (shouldSubmit) {
            formToSubmit.submit();
          }
        }
      }, 220);
    };

    setTimeout(function(){
      if (confirmBtn && typeof confirmBtn.focus === 'function') {
        confirmBtn.focus();
      }
    }, 0);
  }

  function shouldGate(form){
    var action = (form.getAttribute('action') || '').toLowerCase();
    if (!action) return false;
    return /(^|\/|\.)send\.php(\?|#|$)/.test(action) || action.indexOf('send.php') !== -1;
  }

  function bindForms(){
    var forms = Array.prototype.slice.call(document.forms || []);
    forms.forEach(function(form){
      if (!shouldGate(form)) return;
      if (form.__lidgateBound) return;
      form.__lidgateBound = true;

      form.addEventListener('submit', function(event){
        if (form.dataset && form.dataset.lidgateBypass === '1') {
          try { delete form.dataset.lidgateBypass; } catch (error) { form.dataset.lidgateBypass = ''; }
          return;
        }

        if (form.dataset && form.dataset.lidgateLocked === '1') {
          event.preventDefault();
          event.stopImmediatePropagation();
          return false;
        }

        if (!validateLeadFields(form)) {
          event.preventDefault();
          event.stopImmediatePropagation();
          return false;
        }

        if (mode === 'off') {
          return;
        }

        var name = getFieldValue(form, ['name', 'Name', 'fio', 'FIO']);
        var phone = getFieldValue(form, ['phone', 'Phone', 'mobile', 'Mobile']);
        if (!name || !phone) {
          return;
        }

        if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
          if (typeof form.reportValidity === 'function') {
            form.reportValidity();
          }
          return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();
        openGate(form);
      }, true);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindForms);
  } else {
    bindForms();
  }
})();
