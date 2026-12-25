import { byId } from '../common/utils/dom.js';
import { escapeHtml } from '../common/utils/formatters.js';

export class FormController {
  constructor({
    store,
    bookService,
    modalManager,
    toast,
    onChange,
    onBooksChanged
  }) {
    this.store = store;
    this.bookService = bookService;
    this.modalManager = modalManager;
    this.toast = toast;
    this.onChange = onChange;
    this.onBooksChanged = onBooksChanged;
    this.editingBookId = null;
  }

  bind() {
    byId('bookForm')?.addEventListener('submit', (event) => {
      void this.handleBookSubmit(event);
    });
    byId('memberForm')?.addEventListener('submit', (event) => this.handleMemberSubmit(event));
    byId('categoryForm')?.addEventListener('submit', (event) => this.handleCategorySubmit(event));
    byId('loanForm')?.addEventListener('submit', (event) => this.handleLoanSubmit(event));
  }

  refreshOptions() {
    this.fillCategoryOptions();
    this.fillLoanOptions();
  }

  fillCategoryOptions() {
    const select = byId('bookCategory');
    if (!select) return;

    const options = this.store.categories
      .filter((category) => category.persisted !== false)
      .map((category) => (
      '<option value="' + category.id + '">' + escapeHtml(category.label) + '</option>'
    ));

    select.innerHTML = [
      '<option value="">Uncategorized</option>',
      ...options
    ].join('');
  }

  fillLoanOptions() {
    const memberSelect = byId('loanMember');
    const bookSelect = byId('loanBook');

    if (memberSelect) {
      memberSelect.innerHTML = this.store.getActiveMembers().map((member) => (
        '<option value="' + member.id + '">' +
        escapeHtml(member.first) + ' ' + escapeHtml(member.last) +
        '</option>'
      )).join('');
    }

    if (bookSelect) {
      bookSelect.innerHTML = this.store.getAvailableBooks().map((book) => (
        '<option value="' + book.id + '">' +
        escapeHtml(book.title) + ' (' + book.available + ' available)' +
        '</option>'
      )).join('');
    }
  }

  prepareBookForm(book = null) {
    const form = byId('bookForm');
    if (!form) return;

    form.reset();
    this.editingBookId = book ? Number(book.id) : null;

    byId('bookModalLabel').textContent = book ? 'Edit book' : 'Add a book';
    byId('bookSubmitButton').textContent = book ? 'Save changes' : 'Create book';

    if (!book) {
      byId('bookCopies').value = 1;
      return;
    }

    byId('bookTitle').value = book.title;
    byId('bookAuthor').value = book.author;
    byId('bookIsbn').value = book.isbn;
    byId('bookYear').value = book.year ?? '';
    byId('bookCopies').value = book.copies;
    byId('bookCategory').value = book.categoryId ?? '';
  }

  openBookForEdit(id) {
    const book = this.store.getBook(id);

    if (!book) {
      this.toast.show('This book no longer exists.');
      return;
    }

    this.refreshOptions();
    this.prepareBookForm(book);
    this.modalManager.open('bookModal');
  }

  async handleBookSubmit(event) {
    event.preventDefault();

    const payload = {
      title: byId('bookTitle').value.trim(),
      author: byId('bookAuthor').value.trim(),
      isbn: byId('bookIsbn').value.trim(),
      publication_year: byId('bookYear').value.trim()
        ? Number(byId('bookYear').value)
        : null,
      number_of_copies: Number(byId('bookCopies').value),
      category_id: byId('bookCategory').value
        ? Number(byId('bookCategory').value)
        : null
    };

    try {
      const isEditing = this.editingBookId !== null;

      if (isEditing) {
        await this.bookService.update(this.editingBookId, payload);
      } else {
        await this.bookService.create(payload);
      }

      await this.onBooksChanged();

      this.toast.show(
        isEditing ? 'Book updated in the database.' : 'Book added to the database.'
      );

      this.modalManager.close('bookModal');
      this.prepareBookForm();
    } catch (error) {
      this.toast.show(error.message || 'Could not save this book.');
    }
  }

  handleMemberSubmit(event) {
    event.preventDefault();

    const result = this.store.addMember({
      first: byId('memberFirst').value.trim(),
      last: byId('memberLast').value.trim(),
      email: byId('memberEmail').value.trim(),
      phone: byId('memberPhone').value.trim()
    });

    this.completeSubmission(event.target, result, 'memberModal');
  }

  handleCategorySubmit(event) {
    event.preventDefault();

    const result = this.store.addCategory({
      label: byId('categoryLabel').value.trim(),
      description: byId('categoryDescription').value.trim()
    });

    this.completeSubmission(event.target, result, 'categoryModal');
  }

  handleLoanSubmit(event) {
    event.preventDefault();

    const result = this.store.addLoan({
      memberId: Number(byId('loanMember').value),
      bookId: Number(byId('loanBook').value),
      dueDate: byId('loanDue').value
    });

    this.completeSubmission(event.target, result, 'loanModal');
  }

  completeSubmission(form, result, modalId) {
    this.toast.show(result.message);
    if (!result.success) return;

    this.onChange();
    this.modalManager.close(modalId);
    form.reset();
  }
}
