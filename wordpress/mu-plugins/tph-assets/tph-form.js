/*
 * Turning Point Homes: turns the lead form into 3 short steps (address first, then a few
 * one-tap questions, then contact details). It is the same Elementor form underneath:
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
		var steps = [[addr], [quiz, notesGroup], [name, phone, email].concat(accepts, [submit])];
		var titles = ['Where is the house?', 'Tell us a little about it', 'Where should we send your offer?'];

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
		var micro = el('p', 'tph-micro', 'Free · No obligation · Takes about 60 seconds');
		var back = el('button', 'tph-back', '← Back');
		back.type = 'button';
		nav.appendChild(next);
		nav.appendChild(micro);
		wrap.appendChild(nav);
		submit.appendChild(back.cloneNode(true));
		var back2 = submit.querySelector('.tph-back');

		var cur = 0, started = false;
		function show(i, focus) {
			cur = i;
			steps.forEach(function (s, n) { s.forEach(function (x) { x.classList.toggle('tph-off', n !== i); }); });
			var last = i === steps.length - 1;
			nav.classList.toggle('tph-off', last);
			next.textContent = i === 0 ? 'Get My Cash Offer →' : 'Next →';
			back.style.display = i === 0 ? 'none' : '';
			micro.style.display = i === 0 ? '' : 'none';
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
				var a = addr.querySelector('input');
				if (!a.value.trim() || a.value.trim().length < 5) {
					a.setCustomValidity('Please enter the property address.');
					a.reportValidity();
					a.setCustomValidity('');
					return;
				}
				if (!started) { started = true; track('lead_form_start'); }
			}
			show(cur + 1, true);
		});
		function goBack() { show(Math.max(0, cur - 1), true); }
		back.addEventListener('click', goBack);
		back2.addEventListener('click', goBack);
		// Enter in the address box moves to the next step instead of submitting.
		addr.querySelector('input').addEventListener('keydown', function (e) {
			if (e.key === 'Enter') { e.preventDefault(); next.click(); }
		});
		// If Elementor reports a problem with any field, show every field so nothing is hidden.
		new MutationObserver(function () {
			if (form.querySelector('.elementor-error, .elementor-message-danger')) {
				form.classList.remove('tph-steps');
				form.querySelectorAll('.tph-off').forEach(function (x) { x.classList.remove('tph-off'); });
				nav.classList.add('tph-off');
				head.style.display = 'none';
			}
		}).observe(form, { subtree: true, attributes: true, attributeFilter: ['class'], childList: true });
		form.addEventListener('submit', function () { sync(); track('lead_form_submit'); }, true);
		show(0, false);
	}

	function init() {
		document.querySelectorAll('form.elementor-form[name="Sell Your House Form"]').forEach(setup);
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
	// Elementor confirms a sent form with a jQuery event.
	if (window.jQuery) window.jQuery(document).on('submit_success', function () { track('generate_lead', { form: 'sell_your_house' }); });
})();
