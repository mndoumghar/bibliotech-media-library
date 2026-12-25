export class LibraryService {
      constructor() {}

      async getAll() {
            const response = await fetch('/backend/public/api/library.php');
            if(!response.ok) {
                  throw new Error(
                        `Faild to fetch library data: ${response.status} ${response.statusText}`
                  );
            }
            const result = await response.json();
            return result.data;
      }
}