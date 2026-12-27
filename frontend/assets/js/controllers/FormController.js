import { byId } from '../common/utils/dom.js';
import { escapeHtml } from '../common/utils/formatters.js';

export class FormController {
  constructor({
    store,
    bookService,
    memberService,
    loanService,
    modalManager,
    toast,
    onChange,
    onBooksChanged,
    onMembersChanged,
    onLoansChanged
  }) {
    this.store = store;
    this.bookService = bookService;
    this.memberService = memberService;
    this.loanService = loanService;
    this.modalManager = modalManager;
    this.toast = toast;
    this.onChange = onChange;
    this.onBooksChanged = onBooksChanged;
    this.onMembersChanged = onMembersChanged;
    this.onLoansChanged = onLoansChanged;
    this.editingBookId = null;
    this.editingMemberId = null;
  }

  bind() {
    byId('bookForm')?.addEventListener('submit', (event) => {
      void this.handleBookSubmit(event);
    });
    byId('memberForm')?.addEventListener('submit', (event) => {
      void this.handleMemberSubmit(event);
    });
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
        '<option value="' + category.id + '">' +
        escapeHtml(category.label) +
        '</option>'
      ));

    select.innerHTML = options.join('');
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

    const dueDateInput = byId('loanDue');

    if (dueDateInput) {
      const dueDate = new Date();
      dueDate.setDate(dueDate.getDate() + 14);

      const localDueDate = new Date(
        dueDate.getTime() - dueDate.getTimezoneOffset() * 60000
      ).toISOString().slice(0, 10);

      dueDateInput.value = localDueDate;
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
    const selectedCategoryIds = new Set(
      (book.categoryIds || (book.categoryId ? [book.categoryId] : []))
        .map(Number)
    );

    Array.from(byId('bookCategory').options).forEach((option) => {
      option.selected = selectedCategoryIds.has(Number(option.value));
    });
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
      category_ids: Array.from(
        byId('bookCategory').selectedOptions,
        (option) => Number(option.value)
      )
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

  prepareMemberForm(member = null) {
    const form = byId('memberForm');
    if (!form) return;

    form.reset();
    this.editingMemberId = member ? Number(member.id) : null;

    byId('memberModalLabel').textContent = member ? 'Edit member' : 'Add a member';
    byId('memberSubmitButton').textContent = member ? 'Save changes' : 'Create member';
    byId('memberStatus').value = member
      ? String(member.status || 'Active').toLowerCase()
      : 'active';

    if (!member) return;

    byId('memberFirst').value = member.first || '';
    byId('memberLast').value = member.last || '';
    byId('memberEmail').value = member.email || '';
    byId('memberPhone').value = member.phone || '';
  }

  openMemberForEdit(id) {
    const member = this.store.getMember(id);

    if (!member) {
      this.toast.show('This member no longer exists.');
      return;
    }

    this.prepareMemberForm(member);
    this.modalManager.open('memberModal');
  }

  async handleMemberSubmit(event) {
    event.preventDefault();

    const payload = {
      first: byId('memberFirst').value.trim(),
      last: byId('memberLast').value.trim(),
      email: byId('memberEmail').value.trim(),
      phone: byId('memberPhone').value.trim() || null,
      status: byId('memberStatus').value
    };

    const isEditing = this.editingMemberId !== null;

    try {
      if (isEditing) {
        await this.memberService.update(this.editingMemberId, payload);
      } else {
        await this.memberService.create(payload);
      }

      await this.onMembersChanged();

      this.toast.show(
        isEditing
          ? 'Member updated in the database.'
          : 'Member added to the database.'
      );

      this.modalManager.close('memberModal');
      this.prepareMemberForm();
    } catch (error) {
      this.toast.show(error.message || 'Could not save this member.');
    }
  }

  handleCategorySubmit(event) {
    event.preventDefault();

    const result = this.store.addCategory({
      label: byId('categoryLabel').value.trim(),
      description: byId('categoryDescription').value.trim()
    });

    this.completeSubmission(event.target, result, 'categoryModal');
  }

  async handleLoanSubmit(event) {
    event.preventDefault();

    const payload = {
      member_id: Number(byId('loanMember').value),
      book_id: Number(byId('loanBook').value)
    };

    try {
      await this.loanService.create(payload);
      await this.onLoansChanged();

      this.toast.show('Loan saved to the database.');
      this.modalManager.close('loanModal');
      event.target.reset();
    } catch (error) {
      this.toast.show(error.message || 'Could not create this loan.');
    }
  }

  completeSubmission(form, result, modalId) {
    this.toast.show(result.message);
    if (!result.success) return;

    this.onChange();
    this.modalManager.close(modalId);
    form.reset();
  }
}
