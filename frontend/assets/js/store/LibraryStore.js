import { formatDisplayDate } from '../common/utils/formatters.js';

export class LibraryStore {
  constructor(data) {
    this.data = data;
  }

  setLibraryData(data) {
    const collections = ['books', 'members', 'categories', 'loans'];

    if (
      !data ||
      typeof data !== 'object' ||
      collections.some((collection) => !Array.isArray(data[collection]))
    ) {
      throw new TypeError(
        'Library data must contain books, members, categories and loans arrays.'
      );
    }

    this.setBooks(data.books);
    this.setCategories(data.categories);

    this.data.members = data.members.map((member) => ({
      ...member,
      id: Number(member.id),
      first: String(member.first ?? ''),
      last: String(member.last ?? ''),
      email: String(member.email ?? ''),
      phone: member.phone ?? '',
      registered: String(member.registered ?? ''),
      status: String(member.status ?? 'Active')
    }));

    this.data.loans = data.loans.map((loan) => ({
      ...loan,
      id: Number(loan.id),
      memberId: Number(loan.memberId),
      bookId: Number(loan.bookId),
      loanDate: String(loan.loanDate ?? ''),
      dueDate: String(loan.dueDate ?? ''),
      returned: String(loan.returned ?? '—'),
      status: String(loan.status ?? 'Active')
    }));
  }


  get books() {
    return this.data.books;
  }

  setBooks(books) {
    if (!Array.isArray(books)) {
      throw new TypeError('Books must be an array.');
    }

    this.data.books = books.map((book) => ({
      ...book,
      id: Number(book.id),
      categoryId: book.categoryId === null || book.categoryId === undefined
        ? null
        : Number(book.categoryId),
      categoryIds: Array.isArray(book.categoryIds)
        ? book.categoryIds.map(Number)
        : (book.categoryId ? [Number(book.categoryId)] : []),
      copies: Number(book.copies),
      borrowed: Number(book.borrowed || 0),
      available: Number(book.available)
    }));
  }

  get members() {
    return this.data.members;
  }

  get categories() {
    return this.data.categories;
  }

  setCategories(categories) {
    if (!Array.isArray(categories)) {
      throw new TypeError('Categories must be an array.');
    }

    const colors = ['purple', 'blue', 'green', 'orange'];

    this.data.categories = categories.map((category, index) => ({
      ...category,
      id: Number(category.id),
      label: String(category.label),
      description: String(category.description || ''),
      color: category.color || colors[index % colors.length],
      persisted: true
    }));
  }

  get loans() {
    return this.data.loans;
  }

  getBook(id) {
    return this.books.find((book) => book.id === Number(id));
  }

  getMember(id) {
    return this.members.find((member) => member.id === Number(id));
  }

  getCategory(id) {
    return this.categories.find((category) => category.id === Number(id));
  }

  getCategoryByLabel(label) {
    return this.categories.find((category) => category.label === label);
  }

  getCategoryColor(label) {
    return this.getCategoryByLabel(label)?.color || 'purple';
  }

  getCollectionStats() {
    const totalCopies = this.books.reduce((total, book) => total + book.copies, 0);
    const availableCopies = this.books.reduce((total, book) => total + book.available, 0);
    const onLoanCopies = this.books.reduce((total, book) => total + book.borrowed, 0);

    return {
      totalCopies,
      availableCopies,
      onLoanCopies,
      unavailableCopies: Math.max(0, totalCopies - availableCopies - onLoanCopies)
    };
  }

  getLoanStats() {
    return {
      active: this.loans.filter((loan) => loan.status === 'Active').length,
      overdue: this.loans.filter((loan) => loan.status === 'Overdue').length,
      returned: this.loans.filter((loan) => loan.status === 'Returned').length
    };
  }

  getCategoryBookCount(label) {
    const category = this.getCategoryByLabel(label);

    if (category?.bookCount !== undefined) {
      return Number(category.bookCount);
    }

    return this.books.filter((book) => book.category === label).length;
  }

  getRecentLoans(limit = 4) {
    return this.loans.slice(0, limit);
  }

  getPopularCategories(limit = 4) {
    return this.categories
      .map((category) => ({
        label: category.label,
        count: this.getCategoryBookCount(category.label)
      }))
      .sort((first, second) => second.count - first.count)
      .slice(0, limit);
  }

  getActiveMembers() {
    return this.members.filter((member) => member.status === 'Active');
  }

  getAvailableBooks() {
    return this.books.filter((book) => book.available > 0);
  }

  addMember(details) {
    if (!details.first || !details.last || !details.email) {
      return { success: false, message: 'Complete the required member fields.' };
    }

    const emailExists = this.members.some(
      (member) => member.email.toLowerCase() === details.email.toLowerCase()
    );

    if (emailExists) {
      return { success: false, message: 'That email already exists in this preview.' };
    }

    this.members.unshift({
      id: Date.now(),
      first: details.first,
      last: details.last,
      email: details.email,
      phone: details.phone || '—',
      registered: 'Today',
      status: 'Active'
    });

    return { success: true, message: 'Member added to the temporary preview.' };
  }

  addCategory(details) {
    if (!details.label) {
      return { success: false, message: 'Enter a category label.' };
    }

    const categoryExists = this.categories.some(
      (category) => category.label.toLowerCase() === details.label.toLowerCase()
    );

    if (categoryExists) {
      return { success: false, message: 'That category already exists in this preview.' };
    }

    this.categories.push({
      id: Date.now(),
      label: details.label,
      description: details.description,
      color: 'blue',
      persisted: false
    });

    return { success: true, message: 'Category added to the temporary preview.' };
  }

  addLoan(details) {
    const member = this.getMember(details.memberId);
    const book = this.getBook(details.bookId);

    if (!member || member.status !== 'Active' || !book || book.available < 1 || !details.dueDate) {
      return {
        success: false,
        message: 'Choose an active member, available book and due date.'
      };
    }

    const dueDateObject = new Date(details.dueDate + 'T12:00:00');
    if (Number.isNaN(dueDateObject.getTime())) {
      return { success: false, message: 'Choose a valid due date.' };
    }

    this.loans.unshift({
      id: Date.now(),
      memberId: member.id,
      bookId: book.id,
      loanDate: formatDisplayDate(new Date()),
      dueDate: formatDisplayDate(dueDateObject),
      returned: '—',
      status: 'Active'
    });

    book.available -= 1;
    return { success: true, message: 'Loan added to the temporary preview.' };
  }

  returnLoan(id) {
    const loan = this.loans.find((item) => item.id === Number(id));
    if (!loan || loan.status === 'Returned') {
      return { success: false, message: 'This loan is already completed.' };
    }

    loan.status = 'Returned';
    loan.returned = 'Today';

    const book = this.getBook(loan.bookId);
    if (book) book.available = Math.min(book.copies, book.available + 1);

    return { success: true, message: 'Loan marked as returned in the temporary preview.' };
  }

  removeRecord(kind, id) {
    const collections = {
      member: this.members,
      category: this.categories
    };
    const collection = collections[kind];

    if (!collection) {
      return { success: false, message: 'This item cannot be removed.' };
    }

    const item = collection.find((entry) => entry.id === Number(id));
    if (!item) return { success: false, message: 'This item no longer exists.' };

    if (
      kind === 'member' &&
      this.loans.some((loan) => loan.memberId === item.id && loan.status !== 'Returned')
    ) {
      return {
        success: false,
        message: 'This member has an active loan and cannot be removed in the preview.'
      };
    }

    if (
      kind === 'category' &&
      this.books.some((book) => book.category === item.label)
    ) {
      return {
        success: false,
        message: 'This category is assigned to books and cannot be removed.'
      };
    }

    collection.splice(collection.indexOf(item), 1);
    return { success: true, message: 'Item removed from the temporary preview.' };
  }
}
