export class ModalManager {
  open(id) {
    const element = document.getElementById(id);
    if (!element || !window.bootstrap?.Modal) return;

    window.bootstrap.Modal.getOrCreateInstance(element).show();
  }

  close(id) {
    const element = document.getElementById(id);
    if (!element || !window.bootstrap?.Modal) return;

    window.bootstrap.Modal.getOrCreateInstance(element).hide();
  }
}
