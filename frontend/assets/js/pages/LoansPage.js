import { BasePage } from './BasePage.js';
import { byId, setText } from '../common/utils/dom.js';
import { badge, escapeHtml, personCell } from '../common/utils/formatters.js';

export class LoansPage extends BasePage {
  render(query = '') {
    const normalizedQuery = query.toLowerCase();
    const rows = this.store.loans.filter((loan) => {
      const member = this.store.getMember(loan.memberId);
      const book = this.store.getBook(loan.bookId);

      return `${member?.first || ''} ${member?.last || ''} ${book?.title || ''} ${loan.status} ${loan.dueDate}`
        .toLowerCase()
        .includes(normalizedQuery);
    });

    const markup = rows.length
      ? rows.map((loan) => this.renderRow(loan)).join('')
      : '<tr><td colspan="7" class="empty-row">No loans match your search.</td></tr>';

    const body = byId('loansTableBody');
    if (body) body.innerHTML = markup;

    this.renderStats(rows.length);
  }

  renderRow(loan) {
    const member = this.store.getMember(loan.memberId);
    const book = this.store.getBook(loan.bookId);
    const returnAction = loan.status === 'Returned'
      ? '<span class="table-muted">Completed</span>'
      : '<button class="return-button" type="button" data-action="return" data-kind="loan" data-id="' + loan.id + '">Mark returned</button>';
    const action = returnAction +
      ' <button class="filter-button" type="button" data-action="delete" data-kind="loan" data-id="' +
      loan.id + '">Delete</button>';

    return `<tr>
      <td>${personCell(member)}</td>
      <td class="book-title-cell">${escapeHtml(book?.title || 'Unknown title')}</td>
      <td class="table-muted">${escapeHtml(loan.loanDate)}</td>
      <td class="table-muted">${escapeHtml(loan.dueDate)}</td>
      <td class="table-muted">${escapeHtml(loan.returned)}</td>
      <td>${badge(loan.status)}</td>
      <td class="text-end">${action}</td>
    </tr>`;
  }

  renderStats(visibleCount) {
    const stats = this.store.getLoanStats();

    setText('loansVisibleLabel', `Showing ${visibleCount} of ${this.store.loans.length} records`);
    setText('loansNavCount', stats.active + stats.overdue);
    setText('statActiveLoans', stats.active);
    setText('statOverdue', stats.overdue);
    setText('overdueCount', stats.overdue);
    setText('loanActiveSummary', stats.active);
    setText('loanOverdueSummary', stats.overdue);
    setText('loanReturnedSummary', stats.returned);
  }
}
