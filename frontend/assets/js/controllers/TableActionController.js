export class TableActionController {
  constructor({
    store,
    bookService,
    memberService,
    loanService,
    toast,
    onChange,
    onBooksChanged,
    onMembersChanged,
    onLoansChanged,
    onEditBook,
    onEditMember
  }) {
    this.store = store;
    this.bookService = bookService;
    this.memberService = memberService;
    this.loanService = loanService;
    this.toast = toast;
    this.onChange = onChange;
    this.onBooksChanged = onBooksChanged;
    this.onMembersChanged = onMembersChanged;
    this.onLoansChanged = onLoansChanged;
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
      void this.handleReturn(id);
      return;
    }

    if (kind === 'loan' && action === 'delete') {
      void this.handleDelete(kind, id);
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

    if (kind === 'loan') {
      if (!window.confirm('Delete this loan record? This cannot be undone.')) {
        return;
      }

      try {
        await this.loanService.delete(id);
        await this.onLoansChanged();
        this.toast.show('Loan deleted from the database.');
      } catch (error) {
        this.toast.show(error.message || 'Could not delete this loan.');
      }

      return;
    }

    if (!window.confirm('Remove ' + name + ' from this temporary preview?')) return;

    const result = this.store.removeRecord(kind, id);
    this.toast.show(result.message);

    if (result.success) this.onChange();
  }

  async handleReturn(id) {
    try {
      await this.loanService.markReturned(id);
      await this.onLoansChanged();
      this.toast.show('Book return saved to the database.');
    } catch (error) {
      this.toast.show(error.message || 'Could not record this return.');
    }
  }

  getItem(kind, id) {
    if (kind === 'book') return this.store.getBook(id);
    if (kind === 'member') return this.store.getMember(id);
    if (kind === 'category') return this.store.getCategory(id);
    if (kind === 'loan') return this.store.loans.find((loan) => loan.id === Number(id));
    return null;
  }
}
