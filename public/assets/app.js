// public/assets/app.js
// Main frontend module loader (ES6)
import { Cart } from './modules/cart.js';
import { Ui } from './modules/ui.js';

document.addEventListener('DOMContentLoaded', () => {
  Ui.init();
  Cart.init();
});
