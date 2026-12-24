import { byId } from '../utils/dom.js';

export class Toast {
  show(message) {
    const toastElement = byId('demoToast');
    const messageElement = byId('toastMessage');

    if (!toastElement || !messageElement || !window.bootstrap?.Toast) return;

    messageElement.textContent = message;
    window.bootstrap.Toast
      .getOrCreateInstance(toastElement, { delay: 2600 })
      .show();
  }
}
