export class LibraryService {
  constructor(endpoint = '/backend/public/api/library.php') {
    this.endpoint = endpoint;
  }

  async getAll() {
    const response = await fetch(this.endpoint, {
      headers: {
        Accept: 'application/json'
      }
    });

    let result;

    try {
      result = await response.json();
    } catch {
      throw new Error('The library API returned invalid JSON.');
    }

    if (!response.ok) {
      throw new Error(
        result?.error || `Library request failed (HTTP ${response.status}).`
      );
    }

    const data = result?.data;
    const collections = ['books', 'members', 'categories', 'loans'];

    if (
      !data ||
      typeof data !== 'object' ||
      collections.some((collection) => !Array.isArray(data[collection]))
    ) {
      throw new Error(
        'Invalid library API response: expected books, members, categories and loans arrays.'
      );
    }

    return data;
  }
}
