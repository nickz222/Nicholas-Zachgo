/*
 * Turning Point Homes: turns the lead form into 3 short steps (address and phone first, then
 * a few one-tap questions, then name and email). Tapping the step-1 button (under the call/text
 * consent notice) sends the lead right away, and every later "Next" sends what was added
 * (see "Step-by-step leads" in turning-point-seo.php). It is the same Elementor form underneath:
 * the same fields go to the same place, so lead delivery is unchanged. Without JavaScript
 * the plain form still works.
 * It also sends call, text and form events to Google Analytics / Tag Manager when they're installed.
 */
(function () {
	'use strict';
	var dl = (window.dataLayer = window.dataLayer || []);
	function track(name, extra) {
		var e = { event: name };
		for (var k in extra || {}) e[k] = extra[k];
		dl.push(e);
		if (typeof window.gtag === 'function') window.gtag('event', name, extra || {});
	}

	document.addEventListener('click', function (ev) {
		var a = ev.target.closest && ev.target.closest('a[href^="tel:"],a[href^="sms:"]');
		if (a) track(a.getAttribute('href').indexOf('sms:') === 0 ? 'text_click' : 'phone_call', { link_url: a.getAttribute('href') });
	});

	var QUESTIONS = [
		{ key: 'Condition', label: 'What shape is the house in?', opts: ['Move-in ready', 'Needs some work', 'Needs major work'] },
		{ key: 'Timeline', label: 'When would you like to sell?', opts: ['As soon as possible', 'Within 30 days', '1 to 3 months', 'Just exploring'] },
		{ key: 'Situation', label: 'Anything going on? (optional)', opts: ['Inherited', 'Behind on payments', 'Rental / tenants', 'Divorce', 'Moving', 'Other'] },
	];

	function el(tag, cls, text) {
		var e = document.createElement(tag);
		if (cls) e.className = cls;
		if (text) e.textContent = text;
		return e;
	}

	function token() {
		var a = new Uint8Array(16), s = '';
		(window.crypto || window.msCrypto).getRandomValues(a);
		for (var i = 0; i < a.length; i++) s += ('0' + a[i].toString(16)).slice(-2);
		return s;
	}
	function digits(v) { var d = String(v || '').replace(/\D/g, ''); return d.length === 11 && d[0] === '1' ? d.slice(1) : d; }
	function fmtPhone(v) {
		var d = digits(v).slice(0, 10);
		if (d.length < 4) return d;
		if (d.length < 7) return '(' + d.slice(0, 3) + ') ' + d.slice(3);
		return '(' + d.slice(0, 3) + ') ' + d.slice(3, 6) + '-' + d.slice(6);
	}

	function setup(form) {
		if (form.getAttribute('data-tph-steps')) return;
		var wrap = form.querySelector('.elementor-form-fields-wrapper');
		var g = function (id) { return form.querySelector('.elementor-field-group-' + id); };
		var addr = g('name'), name = g('field_69feae3'), phone = g('email'), email = g('field_9c7cf18'),
			reason = g('field_b62ee84'), submit = form.querySelector('.elementor-field-type-submit');
		if (!wrap || !addr || !name || !phone || !email || !reason || !submit) return;
		form.setAttribute('data-tph-steps', '1');
		form.classList.add('tph-steps');

		var reasonInput = reason.querySelector('textarea');
		var answers = {};
		var notes = el('textarea', 'elementor-field elementor-field-textual tph-notes');
		notes.rows = 2;
		notes.placeholder = 'Anything else we should know? (optional)';
		notes.setAttribute('aria-label', 'Anything else we should know? (optional)');
		function sync() {
			var parts = [];
			QUESTIONS.forEach(function (q) { if (answers[q.key]) parts.push(q.key + ': ' + answers[q.key]); });
			if (notes.value.trim()) parts.push('Notes: ' + notes.value.trim());
			reasonInput.value = parts.length ? parts.join(' | ') : 'Not specified';
		}
		reasonInput.removeAttribute('required');
		sync();
		notes.addEventListener('input', sync);

		// Step 2: one-tap questions.
		var quiz = el('div', 'elementor-field-group elementor-column elementor-col-100 tph-quiz');
		QUESTIONS.forEach(function (q) {
			var box = el('div', 'tph-q');
			box.appendChild(el('p', 'tph-q-label', q.label));
			var row = el('div', 'tph-opts');
			row.setAttribute('role', 'group');
			row.setAttribute('aria-label', q.label);
			q.opts.forEach(function (o) {
				var b = el('button', 'tph-opt', o);
				b.type = 'button';
				b.setAttribute('aria-pressed', 'false');
				b.addEventListener('click', function () {
					var on = answers[q.key] !== o;
					answers[q.key] = on ? o : '';
					row.querySelectorAll('.tph-opt').forEach(function (x) { x.setAttribute('aria-pressed', x === b && on ? 'true' : 'false'); });
					sync();
					if (typeof saveSoon === 'function') saveSoon();
				});
				row.appendChild(b);
			});
			box.appendChild(row);
			quiz.appendChild(box);
		});
		var notesGroup = el('div', 'elementor-field-group elementor-column elementor-col-100 tph-notes-group');
		notesGroup.appendChild(notes);
		reason.classList.add('tph-hidden-field');

		// New order: address first.
		var accepts = Array.prototype.slice.call(form.querySelectorAll('.elementor-field-type-acceptance'));
		[addr, quiz, notesGroup, reason, name, phone, email].concat(accepts, [submit]).forEach(function (n) { wrap.appendChild(n); });
		wrap.insertBefore(phone, quiz);
		var steps = [[addr, phone], [quiz, notesGroup], [name, email].concat(accepts, [submit])];
		var titles = ['Where is the house?', 'Tell us a little about it', 'Who should we make the offer to?'];

		// Saving the seller's progress (address + phone from step 1 on).
		var addrIn = addr.querySelector('input'), phoneIn = phone.querySelector('input'),
			nameIn = name.querySelector('input'), emailIn = email.querySelector('input');
		phoneIn.placeholder = 'Mobile phone (for your offer)';
		phoneIn.setAttribute('aria-label', 'Mobile phone (for your offer)');
		phoneIn.addEventListener('input', function () {
			var f = fmtPhone(phoneIn.value);
			if (f !== phoneIn.value && digits(phoneIn.value).length <= 10) phoneIn.value = f;
		});
		var tok = token(), saved = false, saveTimer = null;
		var endpoint = '/?rest_route=/tph/v1/partial';
		function field(n) { var i = form.querySelector('input[name="' + n + '"]'); return i ? i.value : ''; }
		function save(step, advance) {
			if (!saved) return;
			var data = new FormData();
			data.append('t', tok);
			data.append('step', step || cur + 1);
			if (advance) data.append('advance', '1');
			data.append('address', addrIn.value.trim());
			data.append('phone', phoneIn.value.trim());
			data.append('name', nameIn.value.trim());
			data.append('email', emailIn.value.trim());
			data.append('condition', answers.Condition || '');
			data.append('timeline', answers.Timeline || '');
			data.append('situation', answers.Situation || '');
			data.append('notes', notes.value.trim());
			data.append('page', location.href.split('#')[0]);
			data.append('hp', field('tph_website'));
			data.append('sec', field('tph_t') || '9');
			try { fetch(endpoint, { method: 'POST', body: data, credentials: 'same-origin', keepalive: true }).catch(function () {}); } catch (e) {}
		}
		function saveSoon() { clearTimeout(saveTimer); saveTimer = setTimeout(function () { save(); }, 1200); }
		[nameIn, emailIn, notes].forEach(function (i) { i.addEventListener('change', function () { save(); }); });
		notes.addEventListener('input', saveSoon);

		var head = el('div', 'tph-step-head');
		var bar = el('div', 'tph-step-bar');
		var fill = el('span');
		bar.appendChild(fill);
		var count = el('p', 'tph-step-count');
		var title = el('p', 'tph-step-title');
		head.appendChild(bar);
		head.appendChild(count);
		head.appendChild(title);
		wrap.parentNode.insertBefore(head, wrap);

		var nav = el('div', 'elementor-field-group elementor-column elementor-col-100 tph-step-nav');
		var next = el('button', 'elementor-button tph-next');
		next.type = 'button';
		var micro = el('p', 'tph-micro', 'Free · No obligation · No fees · We never share your info');
		var consent = el('p', 'tph-consent');
		consent.innerHTML = 'By tapping “Get My Cash Offer,” you agree that Turning Point Homes may call and text you at the number above, including by autodialer and automated texts, about selling your property. Consent is not required to get an offer. Msg &amp; data rates may apply; msg frequency varies. Reply STOP to opt out. <a href="/privacy-policy/">Privacy</a> · <a href="/terms-of-use/">Terms</a>';
		var back = el('button', 'tph-back', '← Back');
		back.type = 'button';
		nav.appendChild(consent);
		nav.appendChild(next);
		nav.appendChild(micro);
		wrap.appendChild(nav);
		submit.appendChild(back.cloneNode(true));
		var back2 = submit.querySelector('.tph-back');
		var btnText = submit.querySelector('.elementor-button-text');
		if (btnText) btnText.textContent = 'Send Me My Offer';

		var cur = 0, started = false;
		function show(i, focus) {
			cur = i;
			steps.forEach(function (s, n) { s.forEach(function (x) { x.classList.toggle('tph-off', n !== i); }); });
			var last = i === steps.length - 1;
			nav.classList.toggle('tph-off', last);
			next.textContent = i === 0 ? 'Get My Cash Offer →' : 'Next →';
			back.style.display = i === 0 ? 'none' : '';
			micro.style.display = i === 0 ? '' : 'none';
			consent.style.display = i === 0 ? '' : 'none';
			fill.style.width = Math.round(((i + 1) / steps.length) * 100) + '%';
			count.textContent = 'Step ' + (i + 1) + ' of ' + steps.length;
			title.textContent = titles[i];
			if (focus) {
				var r = form.getBoundingClientRect();
				if (r.top < 0 || r.top > window.innerHeight * 0.6) head.scrollIntoView({ behavior: 'smooth', block: 'start' });
				var f = steps[i][0].querySelector('input,button,textarea');
				if (f && f.focus) setTimeout(function () { f.focus({ preventScroll: true }); }, 250);
			}
			track('lead_form_step', { step: i + 1 });
		}
		next.addEventListener('click', function () {
			if (cur === 0) {
				var a = addrIn;
				if (!a.value.trim() || a.value.trim().length < 5) {
					a.setCustomValidity('Please enter the property address.');
					a.reportValidity();
					a.setCustomValidity('');
					return;
				}
				if (digits(phoneIn.value).length !== 10) {
					phoneIn.setCustomValidity('Please enter a 10-digit phone number so we can send your offer.');
					phoneIn.reportValidity();
					phoneIn.setCustomValidity('');
					return;
				}
				if (!started) { started = true; track('lead_form_start'); }
				saved = true;
				save(1, true);
			} else {
				save(cur + 2, true);
			}
			show(cur + 1, true);
		});
		function goBack() { show(Math.max(0, cur - 1), true); }
		back.addEventListener('click', goBack);
		back2.addEventListener('click', goBack);
		// Enter in the address box moves to the next step instead of submitting.
		[addrIn, phoneIn].forEach(function (inp) {
			inp.addEventListener('keydown', function (e) {
				if (e.key === 'Enter') { e.preventDefault(); if (inp === addrIn) phoneIn.focus(); else next.click(); }
			});
		});
		// If Elementor reports a problem with any field, show every field so nothing is hidden.
		new MutationObserver(function () {
			if (form.querySelector('.elementor-error, .elementor-message-danger')) {
				form.classList.remove('tph-steps');
				form.querySelectorAll('.tph-off').forEach(function (x) { x.classList.remove('tph-off'); });
				nav.classList.add('tph-off');
				head.style.display = 'none';
				if (btnText) btnText.textContent = 'Send Me My Offer';
			}
		}).observe(form, { subtree: true, attributes: true, attributeFilter: ['class'], childList: true });
		form.addEventListener('submit', function () {
			sync();
			track('lead_form_submit');
			if (btnText) btnText.textContent = 'Sending…';
		}, true);
		// Elementor sends the seller to the thank-you page; if that's ever slow, don't leave them guessing.
		if (window.jQuery) window.jQuery(form).on('submit_success', function () {
			if (btnText) btnText.textContent = 'Sent ✓';
			setTimeout(function () { if (!/thank-you/.test(location.pathname)) location.href = '/thank-you/'; }, 2500);
		});
		show(0, false);
	}

	// Backup sender: if Elementor's own form script didn't load (weak signal, blocked file), its
	// submit handler never runs and the browser would just reload the page, losing the lead.
	// Elementor's handler cancels the event first, so this only runs when it's missing.
	document.addEventListener('submit', function (ev) {
		var form = ev.target;
		if (ev.defaultPrevented || !form || form.getAttribute('name') !== 'Sell Your House Form') return;
		ev.preventDefault();
		if (form.getAttribute('data-tph-sending')) return;
		form.setAttribute('data-tph-sending', '1');
		var data = new FormData(form);
		if (!data.get('action')) data.append('action', 'elementor_pro_forms_send_form');
		data.append('referrer', location.href);
		var btn = form.querySelector('.elementor-button-text');
		if (btn) btn.textContent = 'Sending…';
		function fail() {
			form.removeAttribute('data-tph-sending');
			if (btn) btn.textContent = 'Send Me My Offer';
			var m = form.querySelector('.tph-send-error') || form.appendChild(el('p', 'tph-send-error'));
			m.innerHTML = 'That didn’t go through. Please tap the button again, or call/text <a href="tel:+18163070725">(816) 307-0725</a>.';
		}
		fetch('/wp-admin/admin-ajax.php', { method: 'POST', body: data, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (j) {
				if (!j || !j.success) return fail();
				track('generate_lead', { form: 'sell_your_house' });
				location.href = (j.data && j.data.data && j.data.data.redirect_url) || '/thank-you/';
			})
			.catch(fail);
	});

	function init() {
		document.querySelectorAll('form.elementor-form[name="Sell Your House Form"]').forEach(setup);
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
	// Elementor confirms a sent form with a jQuery event.
	if (window.jQuery) window.jQuery(document).on('submit_success', function () { track('generate_lead', { form: 'sell_your_house' }); });
})();
