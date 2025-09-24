// public/assets/modules/ui.js
export const Ui = (() => {
  function init() {
    // small flash container
    const flash = document.createElement('div');
    flash.id = 'flash';
    flash.style.position = 'fixed';
    flash.style.right = '1rem';
    flash.style.top = '1rem';
    flash.style.zIndex = '1000';
    document.body.appendChild(flash);
  }

  function flash(message = '') {
    const el = document.getElementById('flash');
    if (!el) return;
    const d = document.createElement('div');
    d.textContent = message;
    d.style.background = 'rgba(0,0,0,.8)';
    d.style.color = '#fff';
    d.style.padding = '8px 12px';
    d.style.marginTop = '6px';
    d.style.borderRadius = '6px';
    el.appendChild(d);
    setTimeout(() => d.remove(), 3000);
  }

  return { init, flash };
})();
