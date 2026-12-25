export class BookService {
  constructor(endpoint = '/backend/public/api/books.php') {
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
      throw new Error('The books API returned invalid JSON.');
    }

    if (!response.ok) {
      throw new Error(
        result?.error || `Failed to load books (HTTP ${response.status}).`
      );
    }

    if (!Array.isArray(result?.data)) {
      throw new Error('Invalid books API response: expected a data array.');
    }

    return result.data;
  }
}
