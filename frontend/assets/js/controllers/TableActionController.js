export class TableActionController {
  constructor({
    store,
    bookService,
    memberService,
    toast,
    onChange,
    onBooksChanged,
    onMembersChanged,
    onEditBook,
    onEditMember
  }) {
    this.store = store;
    this.bookService = bookService;
    this.memberService = memberService;
    this.toast = toast;
    this.onChange = onChange;
    this.onBooksChanged = onBooksChanged;
    this.onMembersChanged = onMembersChanged;
    this.onEditBook = onEditBook;
    this.onEditMember = onEditMember;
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
      void this.handleDelete(kind, id);
      return;
    }

    if (action === 'edit') {
      if (kind === 'book') {
        this.onEditBook(id);
      } else if (kind === 'member') {
        this.onEditMember(id);
      } else {
        this.toast.show('Editing this record is not available yet.');
      }
    }
  }

  async handleDelete(kind, id) {
    const item = this.getItem(kind, id);
    if (!item) return;

    const name = item.title
      || item.label
      || (item.first || '') + ' ' + (item.last || '');

    if (kind === 'book') {
      if (!window.confirm('Delete "' + name + '" from the database? This cannot be undone.')) {
        return;
      }

      try {
        await this.bookService.delete(id);
        await this.onBooksChanged();
        this.toast.show('Book deleted from the database.');
      } catch (error) {
        this.toast.show(error.message || 'Could not delete this book.');
      }

      return;
    }

    if (kind === 'member') {
      if (!window.confirm('Delete ' + name + ' from the database? This cannot be undone.')) {
        return;
      }

      try {
        await this.memberService.delete(id);
        await this.onMembersChanged();
        this.toast.show('Member deleted from the database.');
      } catch (error) {
        this.toast.show(error.message || 'Could not delete this member.');
      }

      return;
    }

    if (!window.confirm('Remove ' + name + ' from this temporary preview?')) return;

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
