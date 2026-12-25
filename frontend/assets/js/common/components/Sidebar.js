import { byId, $ } from '../utils/dom.js';

export class Sidebar {
  constructor() {
    this.sidebar = byId('sidebarMenu');
    this.toggleButton = byId('sidebarToggle');
    this.backdrop = null;
  }

  bind() {
    if (!this.sidebar || !this.toggleButton) return;

    this.backdrop = document.createElement('button');
    this.backdrop.type = 'button';
    this.backdrop.className = 'sidebar-backdrop';
    this.backdrop.setAttribute('aria-label', 'Close navigation');
    document.body.append(this.backdrop);

    this.toggleButton.addEventListener('click', () => this.toggle());
    this.backdrop.addEventListener('click', () => this.close());

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') this.close();
    });
  }

  toggle() {
    if (this.sidebar?.classList.contains('is-open')) {
      this.close();
      return;
    }

    this.open();
  }

  open() {
    this.sidebar?.classList.add('is-open');
    this.backdrop?.classList.add('show');
    this.toggleButton?.setAttribute('aria-expanded', 'true');
  }

  close() {
    this.sidebar?.classList.remove('is-open');
    this.backdrop?.classList.remove('show');
    this.toggleButton?.setAttribute('aria-expanded', 'false');
  }
}
