// public/assets/modules/cart.js
export const Cart = (() => {
  const api = '/cart_ajax.php';

  async function add(id, qty = 1) {
    const form = new FormData();
    form.append('action', 'add');
    form.append('id', id);
    form.append('qty', qty);

    const res = await fetch(api, { method: 'POST', body: form });
    return res.json();
  }

  async function remove(id) {
    const form = new FormData();
    form.append('action', 'remove');
    form.append('id', id);
    const res = await fetch(api, { method: 'POST', body: form });
    return res.json();
  }

  async function fetchCount() {
    const form = new FormData();
    form.append('action', 'fetch');
    const res = await fetch(api, { method: 'POST', body: form });
    return res.json();
  }

  function bindAddButtons() {
    document.body.addEventListener('click', async (e) => {
      const btn = e.target.closest('.add-to-cart');
      if (!btn) return;
      const id = btn.dataset.id;
      btn.disabled = true;
      try {
        const result = await add(id, 1);
        if (result.success) {
          Ui.flash('Added to cart');
          updateCount(result.cart_count);
        } else {
          Ui.flash(result.error || 'Error adding');
        }
      } catch (err) {
        Ui.flash('Network error');
      } finally {
        btn.disabled = false;
      }
    });
  }

  function updateCount(count) {
    const el = document.querySelector('#cart-count');
    if (el) el.textContent = count;
  }

  async function init() {
    bindAddButtons();
    const data = await fetchCount();
    updateCount(data.cart_count ?? 0);
  }

  return { init, add, remove, fetchCount };
})();
