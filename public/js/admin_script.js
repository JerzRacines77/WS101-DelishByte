// Admin panel behaviour. Every element is checked first, so a missing one never crashes the page.
const profile = document.querySelector('.header .flex .profile');
const navbar = document.querySelector('.header .flex .navbar');
const userBtn = document.querySelector('#user-btn');
const menuBtn = document.querySelector('#menu-btn');
const themeBtn = document.querySelector('#theme-btn');

function showAdminToast(message, type = 'success') {
   const existing = document.querySelector('.site-toast');
   if (existing) existing.remove();
   const toast = document.createElement('div');
   toast.className = `site-toast ${type}`;
   toast.setAttribute('role', 'status');
   toast.setAttribute('aria-live', 'polite');
   toast.textContent = message;
   document.body.appendChild(toast);
   requestAnimationFrame(() => toast.classList.add('show'));
   window.setTimeout(() => { toast.classList.remove('show'); window.setTimeout(() => toast.remove(), 250); }, 2500);
}

function showAdminConfirm(message, confirmText = 'Confirm') {
   return new Promise((resolve) => {
      const overlay = document.createElement('div');
      overlay.className = 'site-confirm-backdrop';
      overlay.innerHTML = `
         <div class="site-confirm" role="dialog" aria-modal="true" aria-label="Confirmation">
            <div class="site-confirm-icon"><i class="fas fa-question" aria-hidden="true"></i></div>
            <p>${message.replace(/[<>]/g, '')}</p>
            <div class="site-confirm-actions">
               <button type="button" class="site-confirm-cancel">Cancel</button>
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
   event.preventDefault();
   const form = trigger.form || trigger.closest('form');
   const confirmed = await showAdminConfirm(trigger.dataset.confirm, trigger.textContent.trim() || 'Delete');
   if (confirmed && form) form.submit();
});

document.querySelectorAll('.message').forEach((message) => {
   const text = message.querySelector('span')?.textContent?.trim();
   if (text) showAdminToast(text, 'success');
   message.remove();
});

if (userBtn && profile) {
   userBtn.onclick = () => {
      const open = profile.classList.toggle('active');
      if (navbar) navbar.classList.remove('active');
      if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
      userBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
   };
}

if (menuBtn && navbar) {
   menuBtn.onclick = () => {
      const open = navbar.classList.toggle('active');
      if (profile) profile.classList.remove('active');
      if (userBtn) userBtn.setAttribute('aria-expanded', 'false');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
   };
}

const orderHistoryCards = document.querySelectorAll('.order-history-card');
orderHistoryCards.forEach((card) => {
   card.addEventListener('toggle', () => {
      if (!card.open) return;

      orderHistoryCards.forEach((otherCard) => {
         if (otherCard !== card) otherCard.open = false;
      });

      requestAnimationFrame(() => {
         card.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
      });
   });
});

document.querySelectorAll('.nav-dropdown').forEach((dropdown) => {
   dropdown.addEventListener('toggle', () => {
      if (!dropdown.open) return;
      document.querySelectorAll('.nav-dropdown').forEach((other) => {
         if (other !== dropdown) other.open = false;
      });
   });
});

document.addEventListener('click', (event) => {
   if (event.target.closest('.nav-dropdown')) return;
   document.querySelectorAll('.nav-dropdown[open]').forEach((dropdown) => {
      dropdown.open = false;
   });
});

// ---- Dark mode (the saved choice is applied in <head> by theme-init, so there is no flash) ----
function syncThemeIcon() {
   if (!themeBtn) return;
   const dark = document.documentElement.classList.contains('dark-theme');
   themeBtn.classList.toggle('fa-sun', dark);
   themeBtn.classList.toggle('fa-moon', !dark);
   themeBtn.setAttribute('aria-pressed', dark ? 'true' : 'false');
}

if (themeBtn) {
   syncThemeIcon();
   themeBtn.onclick = () => {
      const dark = document.documentElement.classList.toggle('dark-theme');
      try { localStorage.setItem('admin-theme', dark ? 'dark' : 'light'); } catch (e) {}
      syncThemeIcon();
      themeBtn.setAttribute('aria-pressed', dark ? 'true' : 'false');
   };
}

window.onscroll = () => {
   if (profile) profile.classList.remove('active');
   if (navbar) navbar.classList.remove('active');
   if (userBtn) userBtn.setAttribute('aria-expanded', 'false');
   if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
   document.querySelectorAll('.nav-dropdown[open]').forEach((dropdown) => {
      dropdown.open = false;
   });
};

document.querySelectorAll('.message-close').forEach((button) => {
   button.addEventListener('click', () => button.closest('.message')?.remove());
});

// Keep the admin messages page compact by opening one user conversation at a time.
const messageCards = document.querySelectorAll('.messages .message-card');
messageCards.forEach((card) => {
   const thread = card.querySelector('.thread');
   if (thread) requestAnimationFrame(() => {
      thread.scrollTop = thread.scrollHeight;
   });
   card.addEventListener('toggle', () => {
      if (!card.open) return;
      messageCards.forEach((otherCard) => {
         if (otherCard !== card) otherCard.open = false;
      });
      if (thread) requestAnimationFrame(() => {
         thread.scrollTop = thread.scrollHeight;
      });
      requestAnimationFrame(() => {
         card.scrollIntoView({ block: 'start', behavior: 'smooth' });
      });
   });
});

// Search users without opening a conversation.
const messageSearch = document.querySelector('#message-user-search');
const messageEmpty = document.querySelector('.message-search-empty');
if (messageSearch) {
   messageSearch.addEventListener('input', () => {
      const query = messageSearch.value.trim().toLowerCase();
      let matches = 0;

      messageCards.forEach((card) => {
         const matchesCard = !query || (card.dataset.search || '').includes(query);
         card.hidden = !matchesCard;
         if (matchesCard) matches++;
      });

      if (messageEmpty) messageEmpty.hidden = matches !== 0;
   });
}

// Send replies without refreshing the page, while keeping Enter convenient.
const replyForms = document.querySelectorAll('.messages .reply-form');
replyForms.forEach((form) => {
   const textarea = form.querySelector('textarea[name="body"]');
   const submitButton = form.querySelector('input[type="submit"], button[type="submit"]');

   if (textarea) {
      textarea.addEventListener('keydown', (event) => {
         if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit(submitButton);
         }
      });
   }

   form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!textarea || !textarea.value.trim()) return;

      const card = form.closest('.message-card');
      const thread = card ? card.querySelector('.thread') : null;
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
         if (!response.ok) throw new Error(data.message || Object.values(data.errors || {})[0]?.[0] || 'Could not send reply.');

         if (thread && data.reply) {
            const bubble = document.createElement('div');
            bubble.className = 'bubble mine';

            const meta = document.createElement('div');
            meta.className = 'bubble-meta';
            meta.textContent = `${data.reply.sender_name} (admin) · ${data.reply.created_at}`;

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
         showAdminToast(error.message, 'error');
      } finally {
         if (submitButton) submitButton.disabled = false;
      }
   });
});
