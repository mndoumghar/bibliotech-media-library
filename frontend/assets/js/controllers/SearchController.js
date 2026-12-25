import { byId } from '../common/utils/dom.js';

export class SearchController {
  constructor(pages) {
    this.pages = pages;
    this.searches = [
      ['booksSearch', 'books', 'booksReset'],
      ['membersSearch', 'members', 'membersReset'],
      ['categoriesSearch', 'categories', 'categoriesReset'],
      ['loansSearch', 'loans', 'loansReset']
    ];
  }

  bind() {
    this.searches.forEach(([inputId, pageName, resetId]) => {
      const input = byId(inputId);
      const resetButton = byId(resetId);
      const page = this.pages[pageName];

      input?.addEventListener('input', () => {
        page.render(input.value.trim());
      });

      resetButton?.addEventListener('click', () => {
        if (!input) return;
        input.value = '';
        page.render();
      });
    });
  }
}
