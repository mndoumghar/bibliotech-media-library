

export class LibraryService {
  async getAll() {
    const response = await fetch('/backend/public/api/library.php');

    if (!response.ok) {
      throw new Error(
        `Failed to fetch books: ${response.status} ${response.statusText}`
      );
    }

    const result = await response.json();

    return result.data;
  }
}