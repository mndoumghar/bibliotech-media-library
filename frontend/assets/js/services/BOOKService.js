
export class BookService {
  async getAll() {
    const response = await fetch('/backend/public/api/books.php');

    if (!response.ok) {
      throw new Error('faild not find book Error : ', response.status);
    }

    const result = await response.json();
    return result.data;
  }
}