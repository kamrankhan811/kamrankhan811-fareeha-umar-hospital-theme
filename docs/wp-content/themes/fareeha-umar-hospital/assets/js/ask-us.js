/* "Ask us" assistant: keyword answers from the hospital's own settings. Runs only in the browser. */
(function () {
	'use strict';
	var btn = document.querySelector('.ask-open');
	var panel = document.getElementById('ask-panel');
	var dataEl = document.getElementById('ask-data');
	if (!btn || !panel || !dataEl) { return; }
	var D;
	try { D = JSON.parse(dataEl.textContent); } catch (e) { return; }
	var log = panel.querySelector('.ask-log');
	var chips = panel.querySelector('.ask-chips');
	var form = panel.querySelector('.ask-form');
	var input = panel.querySelector('#ask-input');

	// One reply = list of parts: a string (paragraph) or [label, href] (link).
	var link = function (label, href, ext) { return { t: label, h: href, x: !!ext }; };
	var waLink = function (label) { return D.whatsapp ? link(label || 'WhatsApp us', D.whatsapp, true) : link('Call ' + D.phone, D.tel); };
	var A = {
		timing: {
			en: ['OPD timings: ' + D.opd + ' (' + D.opdDays + ').', 'Emergency: ' + D.emergency + '.', link('Book an appointment', D.book)],
			ur: ['OPD ka waqt: ' + D.opd + ' (rozana).', 'Emergency ' + D.emergency + ' khuli hai.', link('Appointment book karein', D.book)]
		},
		book: {
			en: ['You can request an appointment online and our team will call you to confirm it.', link('Book online', D.book), waLink('Or WhatsApp us'), link('Call ' + D.phone, D.tel)],
			ur: ['Online appointment request bhejein, hamari team aap ko call kar ke confirm karegi.', link('Online book karein', D.book), waLink('Ya WhatsApp karein'), link('Call ' + D.phone, D.tel)]
		},
		location: {
			en: ['We are at: ' + D.address + '.', link('Get directions on Google Maps', D.directions, true)],
			ur: ['Hamara pata: ' + D.address + '.', link('Google Maps par rasta dekhein', D.directions, true)]
		},
		emergency: {
			en: ['Emergency care is available ' + D.emergency + '. Call now:', link('Call ' + D.phone, D.tel), 'For an ambulance in Punjab, call Rescue 1122.'],
			ur: ['Emergency ' + D.emergency + ' available hai. Abhi call karein:', link('Call ' + D.phone, D.tel), 'Ambulance ke liye Rescue 1122 par call karein.']
		},
		fees: {
			en: ['Fees depend on the doctor and the service. Please call or WhatsApp the hospital for current charges.', link('Call ' + D.phone, D.tel), waLink()],
			ur: ['Fees doctor aur service par depend karti hai. Maloomat ke liye call ya WhatsApp karein.', link('Call ' + D.phone, D.tel), waLink('WhatsApp karein')]
		},
		fertility: {
			en: ['Dr. Fareeha Umar is a Consultant Gynecologist & IVF Specialist. She sees couples for fertility assessment and IVF guidance in the OPD (' + D.opd + ').', link('Book a fertility consultation', D.book)],
			ur: ['Dr. Fareeha Umar Consultant Gynecologist aur IVF Specialist hain. Aulad na hone ke masle (infertility) aur IVF ke liye OPD mein consult karein (' + D.opd + ').', link('Appointment book karein', D.book)]
		},
		licence: {
			en: ['The hospital is licensed by the Punjab Healthcare Commission (PHC). Licence: ' + D.licence + '.'],
			ur: ['Hospital Punjab Healthcare Commission (PHC) se licensed hai. Licence: ' + D.licence + '.']
		},
		contact: {
			en: [link('Call ' + D.phone, D.tel), waLink(), D.email ? link(D.email, 'mailto:' + D.email) : ''],
			ur: [link('Call ' + D.phone, D.tel), waLink('WhatsApp karein'), D.email ? link(D.email, 'mailto:' + D.email) : '']
		},
		medical: {
			en: ['I can’t give medical advice here. Please see a doctor. If it is urgent, call the hospital now (emergency ' + D.emergency + ') or Rescue 1122.', link('Call ' + D.phone, D.tel)],
			ur: ['Main yahan medical mashwara nahi de sakta. Doctor se check karwayein. Emergency ho to abhi call karein (' + D.emergency + ') ya Rescue 1122.', link('Call ' + D.phone, D.tel)]
		},
		hello: {
			en: ['Wa Alaikum Assalam! Ask me about timings, booking, location, services, doctors or fees.'],
			ur: ['Wa Alaikum Assalam! Timing, appointment, pata, services, doctors ya fees ke bare mein poochein.']
		},
		unknown: {
			en: ['I could not find an answer to that. Pick an option below, or ask the hospital directly.', waLink(), D.faq ? link('Read our FAQs', D.faq) : ''],
			ur: ['Is sawal ka jawab mujhe nahi mila. Neeche se option chunein ya hospital se rabta karein.', waLink('WhatsApp karein'), D.faq ? link('FAQs parhein', D.faq) : '']
		}
	};
	A.services = {
		en: ['Our services:'].concat(D.services.map(function (s) { return link(s.name, s.url); })),
		ur: ['Hamari services:'].concat(D.services.map(function (s) { return link(s.name, s.url); }))
	};
	A.doctors = {
		en: ['Our doctors:'].concat(D.doctors.map(function (d) { return link(d.name + (d.quals ? ' (' + d.quals + ')' : '') + (d.role ? ', ' + d.role : ''), d.url); })),
		ur: ['Hamare doctors:'].concat(D.doctors.map(function (d) { return link(d.name + (d.quals ? ' (' + d.quals + ')' : '') + (d.role ? ', ' + d.role : ''), d.url); }))
	};

	// Checked in order; the first topic with a matching word wins. Medical words come first.
	var K = [
		['medical', /\b(pain|dard|bleed\w*|khoon|fever|bukhar|bukhaar|medicine|dawai|dawa|symptom\w*|tablet|diagnos\w*|treatment|ilaj|ilaaj)\b/],
		['emergency', /\b(emergenc\w*|urgent|foran|fauran|ambulance|1122)\b/],
		['fertility', /\b(ivf|iui|fertility|infertil\w*|conceiv\w*|aulad|bacha nahi|bachay nahi|baanjh|banjh|test ?tube)\b/],
		['fees', /\b(fee|fees|charge\w*|cost|price|rate|kitn[aei]|paise|paisay|rupees?|rs)\b/],
		['timing', /\b(tim(e|es|ing|ings)|waqt|kab|open|close[ds]?|opd|hours?|sunday|today|aaj|schedule)\b/],
		['book', /\b(book\w*|appointment|appoint|register|number lena)\b/],
		['location', /\b(where|location|address|pata|kahan|kahaan|direction\w*|map|lodhran|reach)\b/],
		['licence', /\b(licen[cs]e\w*|phc|registered|registration)\b/],
		['doctors', /\b(doctors?|dr|lady doctor|gyn\w*|specialist|consultant|fareeha|umar|farooq)\b/],
		['services', /\b(servic\w*|ultrasound|delivery|c-?section|operation|maternity|pregnan\w*|hamal|zachgi|lab\w*|peads|child|ent|ortho\w*|urolog\w*|surgery)\b/],
		['contact', /\b(contact|call|phone|whatsapp|email|rabta)\b/],
		['hello', /\b(hi|hello|salam|assalam\w*|aoa|hey)\b/]
	];
	var URDU = /\b(kya|hai|hain|kab|kahan|kaise|kitn[aei]|mein|main|ka|ki|ke|aap|ap|hamein|mujhe|karein|chahiye|nahi|krna|karna|waqt|pata)\b/;

	var add = function (who, parts) {
		var msg = document.createElement('div');
		msg.className = 'ask-msg ask-' + who;
		parts.forEach(function (p) {
			if (!p) { return; }
			var el;
			if (typeof p === 'string') { el = document.createElement('p'); el.textContent = p; }
			else {
				el = document.createElement('a');
				el.textContent = p.t;
				el.href = p.h;
				if (p.x) { el.target = '_blank'; el.rel = 'noopener'; }
			}
			msg.appendChild(el);
		});
		log.appendChild(msg);
		log.scrollTop = log.scrollHeight;
	};
	var answer = function (q) {
		var t = q.toLowerCase();
		var lang = URDU.test(t) ? 'ur' : 'en';
		var key = 'unknown';
		for (var i = 0; i < K.length; i++) { if (K[i][1].test(t)) { key = K[i][0]; break; } }
		add('user', [q]);
		window.setTimeout(function () { add('bot', A[key][lang]); }, 250);
	};

	[['Timings', 'timing'], ['Book an appointment', 'book'], ['Location', 'location'], ['Services', 'services'], ['Doctors', 'doctors'], ['Fertility & IVF', 'fertility'], ['Fees', 'fees'], ['Emergency', 'emergency'], ['Roman Urdu: Timing kya hai?', 'ur']].forEach(function (c) {
		var b = document.createElement('button');
		b.type = 'button';
		b.textContent = c[0];
		b.addEventListener('click', function () {
			if (c[1] === 'ur') { answer('Timing kya hai?'); return; }
			add('user', [c[0]]);
			window.setTimeout(function () { add('bot', A[c[1]].en); }, 250);
		});
		chips.appendChild(b);
	});

	var started = false;
	var open = function () {
		panel.hidden = false;
		btn.setAttribute('aria-expanded', 'true');
		document.body.classList.add('ask-is-open');
		if (!started) {
			started = true;
			add('bot', ['Assalam o Alaikum! I am the hospital assistant for ' + D.name + '. I can share timings, location, services and how to book. How can I help?', 'Main Roman Urdu mein bhi jawab de sakta hoon.']);
			add('note', ['General hospital information only, not medical advice. In an emergency call ' + D.phone + ' or Rescue 1122.']);
		}
		input.focus();
	};
	var close = function () {
		panel.hidden = true;
		btn.setAttribute('aria-expanded', 'false');
		document.body.classList.remove('ask-is-open');
		btn.focus();
	};
	btn.addEventListener('click', function () { if (panel.hidden) { open(); } else { close(); } });
	panel.querySelector('.ask-x').addEventListener('click', close);
	panel.addEventListener('keydown', function (e) { if (e.key === 'Escape') { close(); } });
	form.addEventListener('submit', function (e) {
		e.preventDefault();
		var q = input.value.trim();
		if (!q) { return; }
		input.value = '';
		answer(q);
	});
}());
