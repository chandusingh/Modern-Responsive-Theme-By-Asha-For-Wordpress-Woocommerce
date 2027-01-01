/* Asha Shop: menu, search, cart drawer, wishlist, gallery. No libraries. */
(() => {
	const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
	const SHOP = window.AshaShop || {};
	document.documentElement.classList.add('js');
	const el = (tag, props = {}, ...kids) => {
		const n = document.createElement(tag);
		for (const k in props) k in n && k !== 'list' ? (n[k] = props[k]) : n.setAttribute(k, props[k]);
		n.append(...kids.filter(k => k != null));
		return n;
	};
	const text = h => new DOMParser().parseFromString(h || '', 'text/html').body.textContent;
	const money = (v, c) => {
		const d = c.currency_minor_unit, n = Number(v) / 10 ** d;
		return text(c.currency_prefix) + n.toLocaleString(document.documentElement.lang || undefined, { minimumFractionDigits: n % 1 ? d : 0, maximumFractionDigits: d }) + text(c.currency_suffix);
	};
	const thumb = p => { const i = p.images && p.images[0]; return i ? el('img', { src: i.thumbnail || i.src, alt: '', loading: 'lazy' }) : el('span', { className: 'noimg' }); };

	/* dialogs */
	const open = id => { const d = $('#dlg-' + id); if (!d || !d.showModal) return false; $$('dialog[open]').forEach(x => x.close()); d.showModal(); return true; };
	document.addEventListener('click', e => {
		const o = e.target.closest('[data-open]');
		if (o && !(e.metaKey || e.ctrlKey)) {
			if (o.dataset.open === 'cart' && document.body.matches('.woocommerce-cart,.woocommerce-checkout')) return;
			if (open(o.dataset.open)) { e.preventDefault(); if (o.dataset.open === 'cart') loadCart(); if (o.dataset.open === 'search') $('#q').focus(); }
		}
		if (e.target.closest('[data-close]') || e.target.matches('dialog[open]')) e.target.closest('dialog').close();
	});

	/* cart, through the WooCommerce Store API. Works on cached pages because the nonce comes from the API. */
	let nonce = '';
	const api = async (path, body) => {
		if (body && !nonce) await api('cart');
		const r = await fetch(SHOP.api + path, { method: body ? 'POST' : 'GET', credentials: 'same-origin', cache: 'no-store', headers: body ? { 'Content-Type': 'application/json', Nonce: nonce } : {}, body: body ? JSON.stringify(body) : undefined });
		nonce = r.headers.get('Nonce') || nonce;
		const j = await r.json();
		if (!r.ok) throw new Error(text(j.message) || 'Something went wrong. Please try again.');
		return j;
	};
	const count = n => $$('[data-cart-count]').forEach(b => { b.textContent = n; b.hidden = !n; });
	const box = $('#cart-body');
	const draw = (c, err) => {
		count(c.items_count);
		const n = $('#cart-n'); if (n) n.textContent = c.items_count ? '(' + c.items_count + ')' : '';
		if (!box) return;
		box.replaceChildren();
		if (err) box.append(el('p', { className: 'note note-bad cart-err', role: 'alert' }, err));
		if (!c.items.length) {
			box.append(el('div', { className: 'cart-none' }, $('.head [data-open=cart] .ico').cloneNode(true), el('p', {}, 'Your cart is empty.'), el('a', { className: 'btn', href: SHOP.shop }, 'Go to the shop')));
			return;
		}
		const ul = el('ul', { className: 'cart-items' });
		c.items.forEach(i => {
			const name = text(i.name), q = i.quantity_limits || {}, step = q.multiple_of || 1;
			const change = d => act('cart/update-item', { key: i.key, quantity: i.quantity + d * step });
			const less = el('button', { type: 'button', 'aria-label': 'One less ' + name, onclick: () => i.quantity - step < (q.minimum || 1) ? act('cart/remove-item', { key: i.key }) : change(-1) }, '−');
			const more = el('button', { type: 'button', 'aria-label': 'One more ' + name, disabled: q.maximum && i.quantity + step > q.maximum, onclick: () => change(1) }, '+');
			ul.append(el('li', {}, thumb(i), el('div', {},
				el('div', { className: 'ci-top' }, el('a', { href: i.permalink }, name), el('b', {}, money(i.totals.line_subtotal, i.totals))),
				el('div', { className: 'ci-row' }, el('span', { className: 'qtybox' }, less, el('output', {}, String(i.quantity)), more),
					el('button', { type: 'button', className: 'rm', 'aria-label': 'Remove ' + name, onclick: () => act('cart/remove-item', { key: i.key }) }, 'Remove')))));
		});
		box.append(ul, el('div', { className: 'cart-foot' }, el('p', {}, el('span', {}, 'Subtotal'), el('span', {}, money(c.totals.total_items, c.totals))),
			el('small', {}, 'Shipping and tax are added at checkout.'), el('div', {}, el('a', { className: 'btn btn-line', href: SHOP.cart }, 'View cart'), el('a', { className: 'btn', href: SHOP.checkout }, 'Checkout'))));
	};
	let last = { items: [], items_count: 0 };
	const act = async (path, body) => {
		if (box) box.style.opacity = .5;
		try { last = await api(path, body); draw(last); return true; }
		catch (e) { draw(last, e.message); return false; }
		finally { if (box) box.style.opacity = 1; }
	};
	const loadCart = () => { if (box && !box.childElementCount) box.append(el('p', { className: 'cart-none' }, 'Loading…')); return act('cart'); };
	const addToCart = async (id, qty, btn) => {
		btn.setAttribute('aria-busy', 'true');
		await act('cart').then(() => act('cart/add-item', { id: Number(id), quantity: Number(qty) || 1 }));
		btn.removeAttribute('aria-busy');
		open('cart');
	};
	document.addEventListener('click', e => {
		const b = e.target.closest('[data-add]');
		if (!b || e.metaKey || e.ctrlKey || !SHOP.api || !box || !box.closest('dialog').showModal) return;
		e.preventDefault();
		addToCart(b.dataset.add, 1, b);
	});
	const form = $('.pdp form.cart:not(.variations_form):not(.grouped_form)');
	if (form) form.addEventListener('submit', e => {
		const b = e.submitter;
		if (!b || b.hasAttribute('formaction') || !b.value || !box) return;
		e.preventDefault();
		addToCart(b.value, (form.querySelector('.qty') || {}).value, b);
	});
	if (document.cookie.includes('woocommerce_items_in_cart') && SHOP.api) api('cart').then(c => { last = c; count(c.items_count); }).catch(() => {});

	/* quantity buttons */
	const qty = r => $$('.quantity', r).forEach(b => {
		const i = $('input.qty', b);
		if (!i || i.type === 'hidden' || $('.q', b)) return;
		const mk = (t, d, l) => el('button', { type: 'button', className: 'q', 'aria-label': l, onclick: () => { d > 0 ? i.stepUp() : i.stepDown(); i.dispatchEvent(new Event('change', { bubbles: true })); } }, t);
		b.prepend(mk('−', -1, 'Less')); b.append(mk('+', 1, 'More'));
	});
	qty(document);
	if (window.jQuery) jQuery(document.body).on('updated_wc_div', () => { qty(document); jQuery('[name=update_cart]').prop('disabled', true); });
	let t;
	document.addEventListener('change', e => { if (e.target.matches('.woocommerce-cart-form .qty')) { clearTimeout(t); t = setTimeout(() => { const u = $('[name=update_cart]'); if (u) { u.disabled = false; u.click(); } }, 600); } });

	/* wishlist, saved only in this browser */
	const wl = { get() { try { return JSON.parse(localStorage.getItem('asha_shop_wish')) || []; } catch (e) { return []; } }, set(v) { try { localStorage.setItem('asha_shop_wish', JSON.stringify(v)); } catch (e) {} } };
	const paint = () => { const w = wl.get(); $$('[data-wish]').forEach(b => b.setAttribute('aria-pressed', w.includes(+b.dataset.wish))); $$('[data-wish-count]').forEach(b => { b.textContent = w.length; b.hidden = !w.length; }); };
	document.addEventListener('click', e => {
		const b = e.target.closest('[data-wish]');
		if (!b) return;
		const id = +b.dataset.wish, w = wl.get();
		wl.set(w.includes(id) ? w.filter(x => x !== id) : [...w, id]); paint();
		if (b.closest('#wishlist')) list();
	});
	const wbox = $('#wishlist');
	const list = async () => {
		const ids = wl.get().filter(Number.isInteger);
		const none = m => wbox.replaceChildren(el('p', {}, m), el('a', { className: 'btn', href: SHOP.shop }, 'Go to the shop'));
		if (!ids.length) return none('You have not saved anything yet. Tap the heart on a product to save it here.');
		try {
			const r = await fetch(SHOP.api + 'products?per_page=50&include=' + ids.join(',')); const ps = await r.json();
			if (!r.ok || !ps.length) return none('Your saved products are not available now.');
			const ul = el('ul', { className: 'products' });
			ps.forEach(p => {
				const name = text(p.name), cat = p.categories && p.categories[0];
				ul.append(el('li', { className: 'card' }, el('a', { className: 'shot', href: p.permalink, tabIndex: -1, 'aria-hidden': 'true' }, thumb(p)),
					el('div', { className: 'card-body' }, cat ? el('span', { className: 'card-cat' }, text(cat.name)) : null, el('h3', {}, el('a', { href: p.permalink }, name)), el('span', { className: 'price' }, money(p.prices.price, p.prices)),
						p.is_in_stock && p.is_purchasable && !p.has_options ? el('button', { className: 'add', type: 'button', 'data-add': p.id }, 'Add to cart') : el('a', { className: 'add add-view', href: p.permalink }, 'View product'),
						el('button', { className: 'rm', type: 'button', 'data-wish': p.id }, 'Remove'))));
			});
			wbox.replaceChildren(ul);
		} catch (e) { none('Could not load your wishlist. Please check your internet.'); }
	};
	paint(); if (wbox) list();

	/* live search */
	const q = $('#q'), out = $('#q-out'); let st, run = 0;
	if (q && SHOP.api) q.addEventListener('input', () => {
		clearTimeout(st); const v = q.value.trim(), me = ++run;
		if (v.length < 2) return out.replaceChildren();
		st = setTimeout(async () => {
			try {
				const ps = await (await fetch(SHOP.api + 'products?per_page=6&search=' + encodeURIComponent(v))).json();
				if (me !== run) return;
				out.replaceChildren(...(ps.length ? ps.map(p => el('li', {}, el('a', { href: p.permalink }, thumb(p), el('b', {}, text(p.name)), el('span', {}, money(p.prices.price, p.prices))))) : [el('li', {}, el('p', {}, 'No product found. Try another word.'))]));
			} catch (e) {}
		}, 250);
	});

	/* product photos */
	const g = $('.g-main');
	if (g) {
		const th = $$('.g-thumbs button');
		th.forEach(b => b.addEventListener('click', () => g.scrollTo({ left: g.clientWidth * b.dataset.shot, behavior: 'smooth' })));
		g.addEventListener('scroll', () => { const n = Math.round(g.scrollLeft / g.clientWidth); th.forEach((b, i) => i === n ? b.setAttribute('aria-current', 'true') : b.removeAttribute('aria-current')); }, { passive: true });
	}
	const sb = $('.sticky-buy'), main = $('.pdp form.cart');
	if (sb && main && 'IntersectionObserver' in window) { document.body.classList.add('has-sticky'); new IntersectionObserver(([x]) => { sb.hidden = x.isIntersecting || x.boundingClientRect.top > 0; }).observe(main); }

	/* open and close groups in the mobile menu */
	$$('#dlg-menu .menu-item-has-children').forEach(li => {
		const a = $('a', li), flip = () => b.setAttribute('aria-expanded', li.classList.toggle('open'));
		const b = el('button', { type: 'button', className: 'tog', 'aria-label': 'Open ' + a.textContent.trim(), 'aria-expanded': 'false', onclick: flip });
		b.innerHTML = '<svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
		if (a.getAttribute('href') === '#') a.addEventListener('click', e => { e.preventDefault(); flip(); });
		a.after(b);
	});

	/* bot check for forms */
	const ok = () => $$('input[name=asha_shop_ok]').forEach(i => { i.value = '1'; });
	['pointerdown', 'keydown', 'focusin'].forEach(v => document.addEventListener(v, ok, { once: true, passive: true }));
})();
