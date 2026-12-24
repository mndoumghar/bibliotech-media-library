import { BasePage } from './BasePage.js';
import { byId, setText } from '../common/utils/dom.js';
import { actionButtons, escapeHtml } from '../common/utils/formatters.js';

export class CategoriesPage extends BasePage {
  render(query = '') {
    const normalizedQuery = query.toLowerCase();
    const rows = this.store.categories.filter((category) => (
      `${category.label} ${category.description}`.toLowerCase().includes(normalizedQuery)
    ));

    const markup = rows.length
      ? rows.map((category) => this.renderRow(category)).join('')
      : '<tr><td colspan="4" class="empty-row">No categories match your search.</td></tr>';

    const body = byId('categoriesTableBody');
    if (body) body.innerHTML = markup;

    setText(
      'categoriesVisibleLabel',
      `Showing ${rows.length} of ${this.store.categories.length} categories`
    );
    setText('statCategories', this.store.categories.length);
    this.renderSummary();
  }

  renderRow(category) {
    const count = this.store.getCategoryBookCount(category.label);

    return `<tr>
      <td>
        <span class="category-name">
          <span class="category-dot dot-${category.color}"></span>
          <strong>${escapeHtml(category.label)}</strong>
        </span>
      </td>
      <td class="table-muted">${escapeHtml(category.description)}</td>
      <td>${count} ${count === 1 ? 'title' : 'titles'}</td>
      <td>${actionButtons('category', category.id)}</td>
    </tr>`;
  }

  renderSummary() {
    const summary = byId('categorySummary');
    if (!summary) return;

    const totalCopies = this.store.getCollectionStats().totalCopies;

    summary.innerHTML = `
      <div class="category-mini">
        <span class="category-mini-icon">
          <svg viewBox="0 0 24 24"><path d="M4 5h16M4 12h16M4 19h16"></path></svg>
        </span>
        <div><strong>${this.store.categories.length}</strong><span>Categories</span></div>
      </div>
      <div class="category-mini">
        <span class="category-mini-icon" style="background:#e5f8f1;color:#0f9870">
          <svg viewBox="0 0 24 24"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v18H7.5A2.5 2.5 0 0 0 5 22z"></path></svg>
        </span>
        <div><strong>${this.store.books.length}</strong><span>Book titles</span></div>
      </div>
      <div class="category-mini">
        <span class="category-mini-icon" style="background:#fff3df;color:#b7791f">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
        </span>
        <div><strong>${totalCopies}</strong><span>Physical copies</span></div>
      </div>`;
  }
}
