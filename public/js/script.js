let navbar = document.querySelector('.header .flex .navbar');
let profile = document.querySelector('.header .flex .profile');

function showSiteConfirm(message, confirmText = 'Confirm', cancelText = 'Cancel') {
   return new Promise((resolve) => {
      const overlay = document.createElement('div');
      overlay.className = 'site-confirm-backdrop';
      overlay.innerHTML = `
         <div class="site-confirm" role="dialog" aria-modal="true" aria-label="Confirmation">
            <div class="site-confirm-icon"><i class="fas fa-question" aria-hidden="true"></i></div>
            <p>${message.replace(/[<>]/g, '')}</p>
            <div class="site-confirm-actions">
               <button type="button" class="site-confirm-cancel">${cancelText}</button>
               <button type="button" class="site-confirm-ok">${confirmText}</button>
            </div>
         </div>`;
      document.body.appendChild(overlay);
      const cancel = overlay.querySelector('.site-confirm-cancel');
      const ok = overlay.querySelector('.site-confirm-ok');
      cancel.focus();
      cancel.addEventListener('click', () => { overlay.remove(); resolve(false); });
      ok.addEventListener('click', () => { overlay.remove(); resolve(true); });
      overlay.addEventListener('click', (event) => { if (event.target === overlay) { overlay.remove(); resolve(false); } });
      overlay.addEventListener('keydown', (event) => { if (event.key === 'Escape') { overlay.remove(); resolve(false); } });
   });
}

document.addEventListener('click', async (event) => {
   const trigger = event.target.closest('[data-confirm]');
   if (!trigger) return;

   event.preventEvent?.();
   event.preventDefault();
   const form = trigger.form || trigger.closest('form');
   const confirmed = await showSiteConfirm(trigger.dataset.confirm, trigger.textContent.trim() || 'Delete');
   if (confirmed && form) form.submit();
});

function showCartToast(message, type = 'success') {
   const existing = document.querySelector('.cart-toast');
   if (existing) existing.remove();

   const toast = document.createElement('div');
   toast.className = `cart-toast ${type}`;
   toast.setAttribute('role', 'status');
   toast.setAttribute('aria-live', 'polite');
   toast.textContent = message;
   document.body.appendChild(toast);

   requestAnimationFrame(() => toast.classList.add('show'));
   window.setTimeout(() => {
      toast.classList.remove('show');
      window.setTimeout(() => toast.remove(), 250);
   }, 2500);
}

   document.querySelectorAll('.message').forEach((message) => {
      const text = message.querySelector('span')?.textContent?.trim();
      if (text) showCartToast(text, 'success');
      message.remove();
   });

const menuBtn = document.querySelector('#menu-btn');
const userBtn = document.querySelector('#user-btn');

function closeHeaderMenus() {
   navbar?.classList.remove('active');
   profile?.classList.remove('active');
   menuBtn?.setAttribute('aria-expanded', 'false');
   userBtn?.setAttribute('aria-expanded', 'false');
}

if (menuBtn) menuBtn.onclick = () => {
   const open = navbar.classList.toggle('active');
   profile.classList.remove('active');
   menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
   if (userBtn) userBtn.setAttribute('aria-expanded', 'false');
}

if (userBtn) userBtn.onclick = () => {
   const open = profile.classList.toggle('active');
   navbar.classList.remove('active');
   userBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
   if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
}

window.onscroll = closeHeaderMenus;

document.querySelectorAll('.message-close').forEach((button) => {
   button.addEventListener('click', () => button.closest('.message')?.remove());
});

// Enter sends a user-side reply; Shift+Enter inserts a new line.
document.querySelectorAll('.inbox .thread').forEach((thread) => {
   requestAnimationFrame(() => {
      thread.scrollTop = thread.scrollHeight;
   });
});

// Add products to the cart without navigating away or refreshing the page.
document.querySelectorAll('form[action$="/cart/add"]').forEach((form) => {
   form.addEventListener('submit', async (event) => {
      event.preventDefault();

      const submitButton = form.querySelector('button[type="submit"]');
      const originalLabel = submitButton?.getAttribute('aria-label');
      if (submitButton) submitButton.disabled = true;

      try {
         const response = await fetch(form.action, {
            method: 'POST',
            headers: {
               'Accept': 'application/json',
               'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
         });

         const data = await response.json();
         if (!response.ok) {
            const message = response.status === 401
               ? 'Please log in first to add items to your cart.'
               : data.message || 'Could not add item to cart.';
            throw new Error(message);
         }

         const cartLink = document.querySelector('a[href$="/cart"]');
         const count = cartLink?.querySelector('span');
         if (count && typeof data.cart_count === 'number') count.textContent = `(${data.cart_count})`;

         if (submitButton) submitButton.setAttribute('aria-label', data.message);
         showCartToast(data.message);
      } catch (error) {
         showCartToast(error.message, 'error');
         if (submitButton && originalLabel) submitButton.setAttribute('aria-label', originalLabel);
      } finally {
         if (submitButton) {
            submitButton.disabled = false;
            window.setTimeout(() => {
               if (originalLabel) submitButton.setAttribute('aria-label', originalLabel);
            }, 1500);
         }
      }
   });
});

// Update quantities on the cart page without refreshing.
document.querySelectorAll('.products form.box').forEach((form) => {
   const methodInput = form.querySelector('input[name="_method"][value="PATCH"]');
   if (!methodInput) return;

   form.addEventListener('submit', async (event) => {
      event.preventDefault();
      const quantityInput = form.querySelector('input[name="qty"]');
      const submitButton = form.querySelector('button[type="submit"]');
      if (!quantityInput || !quantityInput.value) return;
      if (submitButton) submitButton.disabled = true;

      try {
         const response = await fetch(form.action, {
            method: 'POST',
            headers: {
               'Accept': 'application/json',
               'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
         });

         const data = await response.json();
         if (!response.ok) throw new Error(data.message || 'Could not update quantity.');

         const subtotal = form.querySelector('.sub-total span');
         if (subtotal && typeof data.line_total === 'number') {
            subtotal.textContent = `₱${data.line_total}/-`;
         }
         const cartTotal = document.querySelector('.cart-total span');
         if (cartTotal && typeof data.cart_total === 'number') {
            cartTotal.textContent = `₱${data.cart_total}`;
         }

         showCartToast(data.message);
      } catch (error) {
         showCartToast(error.message, 'error');
      } finally {
         if (submitButton) submitButton.disabled = false;
      }
   });
});

document.querySelectorAll('.inbox .reply-form').forEach((form) => {
   const textarea = form.querySelector('textarea[name="body"]');
   const submitButton = form.querySelector('button[type="submit"], input[type="submit"]');

   if (!textarea) return;

   textarea.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
         event.preventDefault();
         if (textarea.value.trim()) form.requestSubmit(submitButton);
      }
   });

   form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!textarea.value.trim()) return;

      const box = form.closest('.box');
      const thread = box ? box.querySelector('.thread') : null;
      if (submitButton) submitButton.disabled = true;

      try {
         const response = await fetch(form.action, {
            method: 'POST',
            headers: {
               'Accept': 'application/json',
               'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
         });

         const data = await response.json();
         if (!response.ok) {
            throw new Error(data.message || Object.values(data.errors || {})[0]?.[0] || 'Could not send reply.');
         }

         if (thread && data.reply) {
            const bubble = document.createElement('div');
            bubble.className = 'bubble mine';

            const meta = document.createElement('div');
            meta.className = 'bubble-meta';
            meta.textContent = `you · ${data.reply.created_at}`;

            const body = document.createElement('div');
            body.className = 'bubble-text';
            body.textContent = data.reply.body;

            bubble.append(meta, body);
            thread.appendChild(bubble);
            thread.scrollTop = thread.scrollHeight;
         }

         textarea.value = '';
         textarea.focus();
      } catch (error) {
         showCartToast(error.message, 'error');
      } finally {
         if (submitButton) submitButton.disabled = false;
      }
   });
});

