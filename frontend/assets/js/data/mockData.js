export function createMockData() {
  return {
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
}
