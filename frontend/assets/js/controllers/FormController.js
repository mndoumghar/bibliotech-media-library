import { byId } from '../common/utils/dom.js';
import { escapeHtml } from '../common/utils/formatters.js';

export class FormController {
  constructor({ store, modalManager, toast, onChange }) {
    this.store = store;
    this.modalManager = modalManager;
    this.toast = toast;
    this.onChange = onChange;
  }

  bind() {
    byId('bookForm')?.addEventListener('submit', (event) => this.handleBookSubmit(event));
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

    select.innerHTML = this.store.categories.map((category) => (
      `<option value="${category.id}">${escapeHtml(category.label)}</option>`
    )).join('');
  }

  fillLoanOptions() {
    const memberSelect = byId('loanMember');
    const bookSelect = byId('loanBook');

    if (memberSelect) {
      memberSelect.innerHTML = this.store.getActiveMembers().map((member) => (
        `<option value="${member.id}">${escapeHtml(member.first)} ${escapeHtml(member.last)}</option>`
      )).join('');
    }

    if (bookSelect) {
      bookSelect.innerHTML = this.store.getAvailableBooks().map((book) => (
        `<option value="${book.id}">${escapeHtml(book.title)} (${book.available} available)</option>`
      )).join('');
    }
  }

  handleBookSubmit(event) {
    event.preventDefault();

    const result = this.store.addBook({
      title: byId('bookTitle').value.trim(),
      author: byId('bookAuthor').value.trim(),
      isbn: byId('bookIsbn').value.trim(),
      year: byId('bookYear').value.trim() ? Number(byId('bookYear').value) : null,
      copies: Number(byId('bookCopies').value),
      available: Number(byId('bookAvailable').value),
      categoryId: Number(byId('bookCategory').value)
    });

    this.completeSubmission(event.target, result, 'bookModal');

    if (result.success) {
      byId('bookCopies').value = 1;
      byId('bookAvailable').value = 1;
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
