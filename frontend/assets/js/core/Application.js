import { Router } from './Router.js';
import { LibraryStore } from '../store/LibraryStore.js';
import { BookService } from '../services/BookService.js';
import { LibraryService } from '../services/LibraryService.js';
import { MemberService } from '../services/MemberService.js';
import { LoanService } from '../services/LoanService.js';
import { Toast } from '../common/components/Toast.js';
import { ModalManager } from '../common/components/ModalManager.js';
import { Sidebar } from '../common/components/Sidebar.js';
import { $, $$, byId } from '../common/utils/dom.js';
import { DashboardPage } from '../pages/DashboardPage.js';
import { BooksPage } from '../pages/BooksPage.js';
import { MembersPage } from '../pages/MembersPage.js';
import { CategoriesPage } from '../pages/CategoriesPage.js';
import { LoansPage } from '../pages/LoansPage.js';
import { FormController } from '../controllers/FormController.js';
import { SearchController } from '../controllers/SearchController.js';
import { TableActionController } from '../controllers/TableActionController.js';

const emptyLibrary = () => ({
  books: [],
  members: [],
  categories: [],
  loans: []
});

export class Application {
  constructor() {
    this.store = new LibraryStore(emptyLibrary());
    this.bookService = new BookService();
    this.libraryService = new LibraryService();
    this.memberService = new MemberService();
    this.loanService = new LoanService();
    this.toast = new Toast();
    this.modalManager = new ModalManager();
    this.sidebar = new Sidebar();

    this.pages = {
      dashboard: new DashboardPage(this.store),
      books: new BooksPage(this.store),
      members: new MembersPage(this.store),
      categories: new CategoriesPage(this.store),
      loans: new LoansPage(this.store)
    };

    this.router = new Router({
      routes: Object.keys(this.pages),
      defaultRoute: 'dashboard',
      onNavigate: (page) => this.showPage(page)
    });

    this.forms = new FormController({
      store: this.store,
      bookService: this.bookService,
      memberService: this.memberService,
      loanService: this.loanService,
      modalManager: this.modalManager,
      toast: this.toast,
      onChange: () => this.renderAll(),
      onBooksChanged: () => this.refreshLibrary(),
      onMembersChanged: () => this.refreshLibrary(),
      onLoansChanged: () => this.refreshLibrary()
    });

    this.search = new SearchController(this.pages);

    this.tableActions = new TableActionController({
      store: this.store,
      bookService: this.bookService,
      memberService: this.memberService,
      loanService: this.loanService,
      toast: this.toast,
      onChange: () => this.renderAll(),
      onBooksChanged: () => this.refreshLibrary(),
      onMembersChanged: () => this.refreshLibrary(),
      onLoansChanged: () => this.refreshLibrary(),
      onEditBook: (id) => this.forms.openBookForEdit(id),
      onEditMember: (id) => this.forms.openMemberForEdit(id)
    });
  }

  async start() {
    this.store.setLibraryData(emptyLibrary());
    this.setDataSourceStatus('Connecting to MySQL', 'Loading from MySQL...');
    this.renderAll();

    this.forms.bind();
    this.search.bind();
    this.tableActions.bind();
    this.sidebar.bind();
    this.bindNavigation();
    this.bindModalButtons();
    this.bindStaticActions();
    this.router.start();

    try {
      await this.refreshLibrary();
    } catch (error) {
      this.store.setLibraryData(emptyLibrary());
      this.setDataSourceStatus(
        'Database unavailable',
        'Database connection unavailable'
      );
      console.error('Failed to load library data:', error);
      this.renderAll();
      this.toast.show(
        error.message || 'Could not load library data. Check the PHP API and database connection.'
      );
    }
  }

  async refreshLibrary() {
    const data = await this.libraryService.getAll();

    this.store.setLibraryData(data);
    this.setDataSourceStatus('Connected to MySQL', 'Live data from MySQL');
    this.renderAll();

    return data;
  }

  setDataSourceStatus(connectionStatus, sourceLabel) {
    const status = byId('connectionStatus');
    if (status?.lastChild) {
      status.lastChild.textContent = ' ' + connectionStatus;
    }

    [
      'booksSourceLabel',
      'membersSourceLabel',
      'categoriesSourceLabel',
      'loansSourceLabel'
    ].forEach((id) => {
      const element = byId(id);
      if (element) element.textContent = sourceLabel;
    });
  }

  renderAll() {
    Object.values(this.pages).forEach((page) => page.render());
    this.forms.refreshOptions();
  }

  showPage(pageName) {
    $$('.page-view').forEach((view) => {
      view.classList.toggle('active', view.dataset.page === pageName);
    });

    $$('.sidebar-nav [data-page-link]').forEach((link) => {
      link.classList.toggle('active', link.dataset.pageLink === pageName);
    });

    const label = pageName.charAt(0).toUpperCase() + pageName.slice(1);
    const breadcrumb = byId('breadcrumbCurrent');

    if (breadcrumb) breadcrumb.textContent = label;
    document.title = 'BiblioTech · ' + label;

    this.sidebar.close();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  bindNavigation() {
    document.addEventListener('click', (event) => {
      const link = event.target.closest('[data-page-link]');
      if (!link) return;

      event.preventDefault();
      this.router.navigate(link.dataset.pageLink);
    });
  }

  bindModalButtons() {
    $$('[data-open-modal]').forEach((button) => {
      button.addEventListener('click', () => {
        const modalId = button.dataset.openModal;

        if (modalId === 'bookModal') {
          this.forms.refreshOptions();
          this.forms.prepareBookForm();
        }

        if (modalId === 'memberModal') {
          this.forms.prepareMemberForm();
        }

        if (modalId === 'loanModal') {
          this.forms.fillLoanOptions();
          const dueDate = byId('loanDue');
          if (dueDate) dueDate.min = new Date().toISOString().slice(0, 10);
        }

        this.modalManager.open(modalId);
      });
    });
  }

  bindStaticActions() {
    byId('dismissAlert')?.addEventListener('click', () => {
      $('.preview-alert')?.remove();
    });

    byId('notificationButton')?.addEventListener('click', () => {
      this.toast.show('There are no new notifications.');
    });
  }
}
