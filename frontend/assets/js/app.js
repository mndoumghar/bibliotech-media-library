'use strict';

const libraryData = {
  books: [
    { id: 1, title: 'Clean Code', author: 'Robert C. Martin', isbn: '9780132350884', year: 2008, category: 'Programming', copies: 5, available: 3 },
    { id: 2, title: 'The Pragmatic Programmer', author: 'David Thomas', isbn: '9780135957059', year: 2019, category: 'Programming', copies: 4, available: 2 },
    { id: 3, title: 'Atomic Habits', author: 'James Clear', isbn: '9780735211292', year: 2018, category: 'Self Development', copies: 6, available: 5 },
    { id: 4, title: 'The Alchemist', author: 'Paulo Coelho', isbn: '9780062315007', year: 1988, category: 'Fiction', copies: 3, available: 1 },
    { id: 5, title: 'The Design of Everyday Things', author: 'Don Norman', isbn: '9780465050659', year: 2013, category: 'Design', copies: 4, available: 4 },
    { id: 6, title: 'Thinking, Fast and Slow', author: 'Daniel Kahneman', isbn: '9780374533557', year: 2011, category: 'Psychology', copies: 3, available: 2 },
    { id: 7, title: 'Deep Work', author: 'Cal Newport', isbn: '9781455586691', year: 2016, category: 'Self Development', copies: 4, available: 2 },
    { id: 8, title: 'The Little Prince', author: 'Antoine de Saint-Exupéry', isbn: '9780156012195', year: 1943, category: 'Fiction', copies: 3, available: 1 }
  ],
  members: [
    { id: 1, first: 'Salma', last: 'Bennani', email: 'salma.bennani@example.com', phone: '+212 661 234 501', registered: 'Dec 02, 2026', status: 'Active' },
    { id: 2, first: 'Youssef', last: 'El Amrani', email: 'y.elamrani@example.com', phone: '+212 662 112 480', registered: 'Nov 28, 2026', status: 'Active' },
    { id: 3, first: 'Nadia', last: 'Alaoui', email: 'nadia.alaoui@example.com', phone: '+212 663 778 210', registered: 'Nov 16, 2026', status: 'Active' },
    { id: 4, first: 'Omar', last: 'Fassi', email: 'omar.fassi@example.com', phone: '+212 664 501 998', registered: 'Oct 30, 2026', status: 'Suspended' },
    { id: 5, first: 'Imane', last: 'Tazi', email: 'imane.tazi@example.com', phone: '+212 665 410 887', registered: 'Oct 18, 2026', status: 'Active' },
    { id: 6, first: 'Hamza', last: 'Idrissi', email: 'hamza.idrissi@example.com', phone: '+212 666 902 114', registered: 'Sep 22, 2026', status: 'Active' }
  ],
  categories: [
    { id: 1, label: 'Programming', description: 'Software engineering, coding and computer science.', color: 'purple' },
    { id: 2, label: 'Fiction', description: 'Novels, short stories and literary works.', color: 'blue' },
    { id: 3, label: 'Self Development', description: 'Personal growth, habits and productivity.', color: 'green' },
    { id: 4, label: 'Design', description: 'Design principles, interfaces and visual thinking.', color: 'orange' },
    { id: 5, label: 'Psychology', description: 'Human behavior, cognition and mental processes.', color: 'purple' }
  ],
  loans: [
    { id: 1, memberId: 1, bookId: 1, loanDate: 'Dec 20, 2026', dueDate: 'Jan 03, 2027', returned: '—', status: 'Active' },
    { id: 2, memberId: 2, bookId: 4, loanDate: 'Dec 04, 2026', dueDate: 'Dec 18, 2026', returned: '—', status: 'Overdue' },
    { id: 3, memberId: 3, bookId: 2, loanDate: 'Dec 18, 2026', dueDate: 'Jan 01, 2027', returned: '—', status: 'Active' },
    { id: 4, memberId: 5, bookId: 7, loanDate: 'Dec 19, 2026', dueDate: 'Jan 02, 2027', returned: '—', status: 'Active' },
    { id: 5, memberId: 6, bookId: 3, loanDate: 'Dec 01, 2026', dueDate: 'Dec 15, 2026', returned: 'Dec 12, 2026', status: 'Returned' },
    { id: 6, memberId: 1, bookId: 8, loanDate: 'Nov 12, 2026', dueDate: 'Nov 26, 2026', returned: 'Nov 24, 2026', status: 'Returned' },
    { id: 7, memberId: 2, bookId: 6, loanDate: 'Nov 05, 2026', dueDate: 'Nov 19, 2026', returned: 'Nov 18, 2026', status: 'Returned' }
  ]
};

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const byId = (id) => document.getElementById(id);
const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char]);
const initials = (first, last) => `${first?.[0] || ''}${last?.[0] || ''}`.toUpperCase();
const getBook = (id) => libraryData.books.find((item) => item.id === Number(id));
const getMember = (id) => libraryData.members.find((item) => item.id === Number(id));
const statusClass = (status) => ({ Active: 'status-active', Overdue: 'status-overdue', Returned: 'status-returned', Suspended: 'status-suspended', Available: 'status-available', 'Low stock': 'status-low' }[status] || 'status-returned');
const badge = (status) => `<span class="status-badge ${statusClass(status)}">${escapeHtml(status)}</span>`;
const personCell = (member) => `<div class="table-person"><span class="person-avatar ${member.id % 3 === 0 ? 'avatar-green' : member.id % 3 === 1 ? 'avatar-blue' : 'avatar-orange'}">${initials(member.first, member.last)}</span><span><strong>${escapeHtml(member.first)} ${escapeHtml(member.last)}</strong><small>Member #${member.id.toString().padStart(3, '0')}</small></span></div>`;
const actionButtons = (kind, id) => `<div class="table-actions"><button class="table-action" type="button" data-action="edit" data-kind="${kind}" data-id="${id}" title="Edit" aria-label="Edit"><svg viewBox="0 0 24 24"><path d="m14 5 5 5M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2z"></path></svg></button><button class="table-action danger" type="button" data-action="delete" data-kind="${kind}" data-id="${id}" title="Remove from preview" aria-label="Remove"><svg viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"></path></svg></button></div>`;

function renderBooks(query = '') {
  const rows = libraryData.books.filter((book) => `${book.title} ${book.author} ${book.isbn} ${book.year || ''} ${book.category}`.toLowerCase().includes(query.toLowerCase()));
  byId('booksTableBody').innerHTML = rows.length ? rows.map((book) => `<tr><td class="book-title-cell">${escapeHtml(book.title)}</td><td>${escapeHtml(book.author)}</td><td class="table-muted">${escapeHtml(book.isbn)}</td><td class="table-muted">${escapeHtml(book.year || '—')}</td><td><span class="category-tag tag-${libraryData.categories.find((cat) => cat.label === book.category)?.color || 'purple'}">${escapeHtml(book.category)}</span></td><td>${book.copies}</td><td>${badge(book.available > 1 ? 'Available' : 'Low stock')} <span class="table-muted ms-1">${book.available}/${book.copies}</span></td><td>${actionButtons('book', book.id)}</td></tr>`).join('') : '<tr><td colspan="8" class="empty-row">No books match your search.</td></tr>';
  byId('booksCountLabel').textContent = libraryData.books.length;
  byId('booksNavCount').textContent = libraryData.books.length;
  byId('booksVisibleLabel').textContent = `Showing ${rows.length} of ${libraryData.books.length} titles`;
  byId('statBooks').textContent = libraryData.books.length;
}

function renderMembers(query = '') {
  const rows = libraryData.members.filter((member) => `${member.first} ${member.last} ${member.email} ${member.phone} ${member.status}`.toLowerCase().includes(query.toLowerCase()));
  byId('membersTableBody').innerHTML = rows.length ? rows.map((member) => `<tr><td>${personCell(member)}</td><td class="table-muted">${escapeHtml(member.email)}</td><td class="table-muted">${escapeHtml(member.phone || '—')}</td><td class="table-muted">${escapeHtml(member.registered)}</td><td>${badge(member.status)}</td><td>${actionButtons('member', member.id)}</td></tr>`).join('') : '<tr><td colspan="6" class="empty-row">No members match your search.</td></tr>';
  byId('membersCountLabel').textContent = libraryData.members.length;
  byId('membersVisibleLabel').textContent = `Showing ${rows.length} of ${libraryData.members.length} members`;
  byId('statMembers').textContent = libraryData.members.length;
}

function renderCategories(query = '') {
  const rows = libraryData.categories.filter((cat) => `${cat.label} ${cat.description}`.toLowerCase().includes(query.toLowerCase()));
  byId('categoriesTableBody').innerHTML = rows.length ? rows.map((cat) => {
    const count = libraryData.books.filter((book) => book.category === cat.label).length;
    return `<tr><td><span class="category-name"><span class="category-dot dot-${cat.color}"></span><strong>${escapeHtml(cat.label)}</strong></span></td><td class="table-muted">${escapeHtml(cat.description)}</td><td>${count} ${count === 1 ? 'title' : 'titles'}</td><td>${actionButtons('category', cat.id)}</td></tr>`;
  }).join('') : '<tr><td colspan="4" class="empty-row">No categories match your search.</td></tr>';
  byId('categoriesVisibleLabel').textContent = `Showing ${rows.length} of ${libraryData.categories.length} categories`;
  byId('statCategories').textContent = libraryData.categories.length;
  byId('categorySummary').innerHTML = `<div class="category-mini"><span class="category-mini-icon"><svg viewBox="0 0 24 24"><path d="M4 5h16M4 12h16M4 19h16"></path></svg></span><div><strong>${libraryData.categories.length}</strong><span>Categories</span></div></div><div class="category-mini"><span class="category-mini-icon" style="background:#e5f8f1;color:#0f9870"><svg viewBox="0 0 24 24"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v18H7.5A2.5 2.5 0 0 0 5 22z"></path></svg></span><div><strong>${libraryData.books.length}</strong><span>Book titles</span></div></div><div class="category-mini"><span class="category-mini-icon" style="background:#fff3df;color:#b7791f"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg></span><div><strong>${libraryData.books.reduce((total, book) => total + book.copies, 0)}</strong><span>Physical copies</span></div></div>`;
  fillCategorySelects();
}

function renderLoans(query = '') {
  const rows = libraryData.loans.filter((loan) => {
    const member = getMember(loan.memberId); const book = getBook(loan.bookId);
    return `${member?.first || ''} ${member?.last || ''} ${book?.title || ''} ${loan.status} ${loan.dueDate}`.toLowerCase().includes(query.toLowerCase());
  });
  const markup = rows.length ? rows.map((loan) => {
    const member = getMember(loan.memberId) || { id: 0, first: 'Unknown', last: 'Member' };
    const book = getBook(loan.bookId) || { title: 'Unknown title' };
    const action = loan.status === 'Returned' ? '<span class="table-muted">Completed</span>' : `<button class="return-button" type="button" data-action="return" data-kind="loan" data-id="${loan.id}">Mark returned</button>`;
    return `<tr><td>${personCell(member)}</td><td class="book-title-cell">${escapeHtml(book.title)}</td><td class="table-muted">${escapeHtml(loan.loanDate)}</td><td class="table-muted">${escapeHtml(loan.dueDate)}</td><td class="table-muted">${escapeHtml(loan.returned)}</td><td>${badge(loan.status)}</td><td class="text-end">${action}</td></tr>`;
  }).join('') : '<tr><td colspan="7" class="empty-row">No loans match your search.</td></tr>';
  byId('loansTableBody').innerHTML = markup;
  const active = libraryData.loans.filter((loan) => loan.status === 'Active').length;
  const overdue = libraryData.loans.filter((loan) => loan.status === 'Overdue').length;
  const returned = libraryData.loans.filter((loan) => loan.status === 'Returned').length;
  byId('loansVisibleLabel').textContent = `Showing ${rows.length} of ${libraryData.loans.length} records`;
  byId('loansNavCount').textContent = active + overdue;
  byId('statActiveLoans').textContent = active;
  byId('statOverdue').textContent = overdue;
  byId('overdueCount').textContent = overdue;
  byId('loanActiveSummary').textContent = active;
  byId('loanOverdueSummary').textContent = overdue;
  byId('loanReturnedSummary').textContent = returned;
}

function renderRecentLoans() {
  byId('recentLoansBody').innerHTML = libraryData.loans.slice(0, 4).map((loan) => {
    const member = getMember(loan.memberId); const book = getBook(loan.bookId);
    return `<tr><td>${personCell(member)}</td><td class="book-title-cell">${escapeHtml(book?.title || '—')}</td><td class="table-muted">${escapeHtml(loan.loanDate)}</td><td class="table-muted">${escapeHtml(loan.dueDate)}</td><td>${badge(loan.status)}</td></tr>`;
  }).join('');
}

function renderPopularCategories() {
  const counts = libraryData.categories.map((cat) => ({ label: cat.label, count: libraryData.books.filter((book) => book.category === cat.label).length })).sort((a, b) => b.count - a.count).slice(0, 4);
  byId('popularCategories').innerHTML = counts.map((cat) => `<div class="popular-category"><span>${escapeHtml(cat.label)}</span><strong>${cat.count}</strong></div>`).join('');
  const copies = libraryData.books.reduce((total, book) => total + book.copies, 0);
  byId('collectionCopies').textContent = copies;
}

function fillCategorySelects() {
  const options = libraryData.categories.map((cat) => `<option value="${cat.id}">${escapeHtml(cat.label)}</option>`).join('');
  byId('bookCategory').innerHTML = options;
}

function fillLoanSelects() {
  byId('loanMember').innerHTML = libraryData.members.filter((member) => member.status === 'Active').map((member) => `<option value="${member.id}">${escapeHtml(member.first)} ${escapeHtml(member.last)}</option>`).join('');
  byId('loanBook').innerHTML = libraryData.books.filter((book) => book.available > 0).map((book) => `<option value="${book.id}">${escapeHtml(book.title)} (${book.available} available)</option>`).join('');
}

function showToast(message) {
  byId('toastMessage').textContent = message;
  bootstrap.Toast.getOrCreateInstance(byId('demoToast'), { delay: 2600 }).show();
}

function openModal(id) {
  bootstrap.Modal.getOrCreateInstance(byId(id)).show();
}
function closeModal(id) { bootstrap.Modal.getOrCreateInstance(byId(id)).hide(); }

function navigate(page) {
  const exists = $(`[data-page="${page}"]`);
  if (!exists) return;
  $$('.page-view').forEach((view) => view.classList.toggle('active', view.dataset.page === page));
  $$('.sidebar-nav [data-page-link]').forEach((link) => link.classList.toggle('active', link.dataset.pageLink === page));
  byId('breadcrumbCurrent').textContent = page.charAt(0).toUpperCase() + page.slice(1);
  document.title = `BiblioTech · ${page.charAt(0).toUpperCase() + page.slice(1)}`;
  history.replaceState(null, '', `#${page}`);
  byId('sidebarMenu').classList.remove('is-open');
  $('.sidebar-backdrop')?.classList.remove('show');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderAll() {
  renderBooks(); renderMembers(); renderCategories(); renderLoans(); renderRecentLoans(); renderPopularCategories(); fillLoanSelects();
}

function bindSearch(inputId, render) {
  byId(inputId)?.addEventListener('input', (event) => render(event.target.value.trim()));
}

function bindReset(buttonId, inputId, render) {
  byId(buttonId)?.addEventListener('click', () => { byId(inputId).value = ''; render(); });
}

function bindForms() {
  byId('bookForm').addEventListener('submit', (event) => {
    event.preventDefault();
    const title = byId('bookTitle').value.trim(); const author = byId('bookAuthor').value.trim(); const isbn = byId('bookIsbn').value.trim();
    const year = byId('bookYear').value.trim() ? Number(byId('bookYear').value) : null;
    const copies = Number(byId('bookCopies').value); const available = Number(byId('bookAvailable').value); const categoryId = Number(byId('bookCategory').value);
    if (libraryData.books.some((book) => book.isbn === isbn)) { showToast('That ISBN already exists in this preview.'); return; }
    if (!title || !author || !isbn || copies < 1 || available < 0 || available > copies) { showToast('Check the book information and copy counts.'); return; }
    const category = libraryData.categories.find((item) => item.id === categoryId);
    libraryData.books.unshift({ id: Date.now(), title, author, isbn, year, category: category?.label || 'Uncategorized', copies, available });
    renderAll(); closeModal('bookModal'); event.target.reset(); byId('bookCopies').value = 1; byId('bookAvailable').value = 1; showToast('Book added to the temporary preview.');
  });

  byId('memberForm').addEventListener('submit', (event) => {
    event.preventDefault();
    const first = byId('memberFirst').value.trim(); const last = byId('memberLast').value.trim(); const email = byId('memberEmail').value.trim();
    if (!first || !last || !email) { showToast('Complete the required member fields.'); return; }
    if (libraryData.members.some((member) => member.email.toLowerCase() === email.toLowerCase())) { showToast('That email already exists in this preview.'); return; }
    libraryData.members.unshift({ id: Date.now(), first, last, email, phone: byId('memberPhone').value.trim() || '—', registered: 'Today', status: 'Active' });
    renderAll(); closeModal('memberModal'); event.target.reset(); showToast('Member added to the temporary preview.');
  });

  byId('categoryForm').addEventListener('submit', (event) => {
    event.preventDefault();
    const label = byId('categoryLabel').value.trim(); const description = byId('categoryDescription').value.trim();
    if (!label) { showToast('Enter a category label.'); return; }
    if (libraryData.categories.some((cat) => cat.label.toLowerCase() === label.toLowerCase())) { showToast('That category already exists in this preview.'); return; }
    libraryData.categories.push({ id: Date.now(), label, description, color: 'blue' });
    renderAll(); closeModal('categoryModal'); event.target.reset(); showToast('Category added to the temporary preview.');
  });

  byId('loanForm').addEventListener('submit', (event) => {
    event.preventDefault();
    const memberId = Number(byId('loanMember').value); const bookId = Number(byId('loanBook').value); const dueDateValue = byId('loanDue').value;
    const member = getMember(memberId); const book = getBook(bookId);
    if (!member || !book || book.available < 1 || !dueDateValue) { showToast('Choose an active member, available book and due date.'); return; }
    const dueDate = new Date(`${dueDateValue}T12:00:00`).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    const loanDate = new Date().toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    libraryData.loans.unshift({ id: Date.now(), memberId, bookId, loanDate, dueDate, returned: '—', status: 'Active' });
    book.available -= 1; renderAll(); closeModal('loanModal'); event.target.reset(); showToast('Loan added to the temporary preview.');
  });
}

function bindTableActions() {
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-action]');
    if (!button) return;
    const id = Number(button.dataset.id); const kind = button.dataset.kind; const action = button.dataset.action;
    if (kind === 'loan' && action === 'return') {
      const loan = libraryData.loans.find((item) => item.id === id);
      if (!loan || loan.status === 'Returned') return;
      loan.status = 'Returned'; loan.returned = 'Today';
      const book = getBook(loan.bookId); if (book) book.available = Math.min(book.copies, book.available + 1);
      renderAll(); showToast('Loan marked as returned in the temporary preview.'); return;
    }
    if (action === 'delete') {
      const source = kind === 'book' ? libraryData.books : kind === 'member' ? libraryData.members : libraryData.categories;
      const item = source.find((entry) => entry.id === id);
      const name = item?.title || item?.label || `${item?.first || ''} ${item?.last || ''}`.trim();
      if (!item || !window.confirm(`Remove ${name} from this temporary preview?`)) return;
      if (kind === 'book' && libraryData.loans.some((loan) => loan.bookId === id && loan.status !== 'Returned')) { showToast('This book has an active loan and cannot be removed in the preview.'); return; }
      if (kind === 'member' && libraryData.loans.some((loan) => loan.memberId === id && loan.status !== 'Returned')) { showToast('This member has an active loan and cannot be removed in the preview.'); return; }
      source.splice(source.indexOf(item), 1); renderAll(); showToast('Item removed from the temporary preview.'); return;
    }
    if (action === 'edit') showToast('Editing is not wired in this static preview yet.');
  });
}

function bindNavigation() {
  document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-page-link]');
    if (!link) return;
    event.preventDefault(); navigate(link.dataset.pageLink);
  });
  $$('[data-open-modal]').forEach((button) => button.addEventListener('click', () => {
    if (button.dataset.openModal === 'loanModal') { fillLoanSelects(); byId('loanDue').min = new Date().toISOString().slice(0, 10); }
    openModal(button.dataset.openModal);
  }));
}

function bindResponsiveSidebar() {
  const backdrop = document.createElement('button'); backdrop.type = 'button'; backdrop.className = 'sidebar-backdrop'; backdrop.setAttribute('aria-label', 'Close navigation'); document.body.append(backdrop);
  const toggle = () => { byId('sidebarMenu').classList.toggle('is-open'); backdrop.classList.toggle('show'); };
  byId('sidebarToggle').addEventListener('click', toggle);
  backdrop.addEventListener('click', toggle);
}

function initialize() {
  renderAll(); bindForms(); bindTableActions(); bindNavigation(); bindResponsiveSidebar();
  bindSearch('booksSearch', renderBooks); bindSearch('membersSearch', renderMembers); bindSearch('categoriesSearch', renderCategories); bindSearch('loansSearch', renderLoans);
  bindReset('booksReset', 'booksSearch', renderBooks); bindReset('membersReset', 'membersSearch', renderMembers); bindReset('categoriesReset', 'categoriesSearch', renderCategories); bindReset('loansReset', 'loansSearch', renderLoans);
  byId('dismissAlert').addEventListener('click', () => $('.preview-alert').remove());
  byId('notificationButton').addEventListener('click', () => showToast('There are no new notifications in this preview.'));
  const initialPage = location.hash.replace('#', ''); navigate(['dashboard', 'books', 'members', 'categories', 'loans'].includes(initialPage) ? initialPage : 'dashboard');
}

document.addEventListener('DOMContentLoaded', initialize);
