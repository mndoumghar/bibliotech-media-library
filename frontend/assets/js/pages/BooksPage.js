import { BasePage } from './BasePage.js';
import { byId, setText } from '../common/utils/dom.js';
import { actionButtons, badge, escapeHtml } from '../common/utils/formatters.js';

export class BooksPage extends BasePage {
  render(query = '') {
    const normalizedQuery = query.toLowerCase();
    const rows = this.store.books.filter((book) => (
      `${book.title} ${book.author} ${book.isbn} ${book.year || ''} ${book.category}`
        .toLowerCase()
        .includes(normalizedQuery)
    ));

    const emptyMessage = normalizedQuery
      ? 'No books match your search.'
      : 'No books have been added yet.';

    const markup = rows.length
      ? rows.map((book) => this.renderRow(book)).join('')
      : `<tr><td colspan="8" class="empty-row">${emptyMessage}</td></tr>`;

    const body = byId('booksTableBody');
    if (body) body.innerHTML = markup;

    setText('booksCountLabel', this.store.books.length);
    setText('booksNavCount', this.store.books.length);
    setText('booksVisibleLabel', `Showing ${rows.length} of ${this.store.books.length} titles`);
    setText('statBooks', this.store.books.length);
  }

  renderRow(book) {
    const categoryColor = this.store.getCategoryColor(book.category);
    const availabilityStatus = book.available > 1 ? 'Available' : 'Low stock';

    return `<tr>
      <td class="book-title-cell">${escapeHtml(book.title)}</td>
      <td>${escapeHtml(book.author)}</td>
      <td class="table-muted">${escapeHtml(book.isbn)}</td>
      <td class="table-muted">${escapeHtml(book.year || '—')}</td>
      <td><span class="category-tag tag-${categoryColor}">${escapeHtml(book.category)}</span></td>
      <td>${book.copies}</td>
      <td>${badge(availabilityStatus)} <span class="table-muted ms-1">${book.available}/${book.copies}</span></td>
      <td>${actionButtons('book', book.id)}</td>
    </tr>`;
  }
}
