import { BasePage } from './BasePage.js';
import { $, byId, setText } from '../common/utils/dom.js';
import { badge, escapeHtml, personCell } from '../common/utils/formatters.js';

export class DashboardPage extends BasePage {
  render() {
    this.renderStats();
    this.renderRecentLoans();
    this.renderCollectionSnapshot();
    this.renderPopularCategories();
  }

  renderStats() {
    const loanStats = this.store.getLoanStats();

    setText('statBooks', this.store.books.length);
    setText('statMembers', this.store.members.length);
    setText('statCategories', this.store.categories.length);
    setText('statActiveLoans', loanStats.active);
    setText('statOverdue', loanStats.overdue);
  }

  renderRecentLoans() {
    const markup = this.store.getRecentLoans().map((loan) => {
      const member = this.store.getMember(loan.memberId);
      const book = this.store.getBook(loan.bookId);

      return `<tr>
        <td>${personCell(member)}</td>
        <td class="book-title-cell">${escapeHtml(book?.title || '—')}</td>
        <td class="table-muted">${escapeHtml(loan.loanDate)}</td>
        <td class="table-muted">${escapeHtml(loan.dueDate)}</td>
        <td>${badge(loan.status)}</td>
      </tr>`;
    }).join('');

    const body = byId('recentLoansBody');
    if (body) body.innerHTML = markup;
  }

  renderCollectionSnapshot() {
    const stats = this.store.getCollectionStats();
    const total = stats.totalCopies || 1;

    setText('collectionCopies', stats.totalCopies);
    setText('availableCopies', stats.availableCopies);
    setText('onLoanCopies', stats.onLoanCopies);
    setText('unavailableCopies', stats.unavailableCopies);

    const percentages = {
      available: (stats.availableCopies / total) * 100,
      loaned: (stats.onLoanCopies / total) * 100,
      unavailable: (stats.unavailableCopies / total) * 100
    };

    Object.entries(percentages).forEach(([key, value]) => {
      const bar = $(`[data-collection-bar="${key}"]`);
      if (bar) bar.style.width = `${value}%`;
    });
  }

  renderPopularCategories() {
    const markup = this.store.getPopularCategories().map((category) => (
      `<div class="popular-category">
        <span>${escapeHtml(category.label)}</span>
        <strong>${category.count}</strong>
      </div>`
    )).join('');

    const container = byId('popularCategories');
    if (container) container.innerHTML = markup;
  }
}
