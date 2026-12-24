export class TableActionController {
  constructor({ store, toast, onChange }) {
    this.store = store;
    this.toast = toast;
    this.onChange = onChange;
  }

  bind() {
    document.addEventListener('click', (event) => this.handleClick(event));
  }

  handleClick(event) {
    const button = event.target.closest('[data-action]');
    if (!button) return;

    const id = Number(button.dataset.id);
    const { action, kind } = button.dataset;

    if (kind === 'loan' && action === 'return') {
      const result = this.store.returnLoan(id);
      this.toast.show(result.message);
      if (result.success) this.onChange();
      return;
    }

    if (action === 'delete') {
      this.handleDelete(kind, id);
      return;
    }

    if (action === 'edit') {
      this.toast.show('Editing is not wired in this static preview yet.');
    }
  }

  handleDelete(kind, id) {
    const item = this.getItem(kind, id);
    if (!item) return;

    const name = item.title
      || item.label
      || `${item.first || ''} ${item.last || ''}`.trim();

    if (!window.confirm(`Remove ${name} from this temporary preview?`)) return;

    const result = this.store.removeRecord(kind, id);
    this.toast.show(result.message);

    if (result.success) this.onChange();
  }

  getItem(kind, id) {
    if (kind === 'book') return this.store.getBook(id);
    if (kind === 'member') return this.store.getMember(id);
    if (kind === 'category') return this.store.getCategory(id);
    return null;
  }
}
