export class LoanService {
  constructor(endpoint = '/backend/public/api/loans.php') {
    this.endpoint = endpoint;
  }

  async request(method, { body, query = '' } = {}) {
    const headers = { Accept: 'application/json' };
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    if (method !== 'GET' && csrfToken) {
      headers['X-CSRF-Token'] = csrfToken;
    }

    const options = {
      method,
      headers,
      credentials: 'same-origin'
    };

    if (body !== undefined) {
      headers['Content-Type'] = 'application/json';
      options.body = JSON.stringify(body);
    }

    const response = await fetch(this.endpoint + query, options);
    let result;

    try {
      result = await response.json();
    } catch {
      throw new Error('The loans API returned invalid JSON.');
    }

    if (!response.ok) {
      throw new Error(
        result?.error || 'Loan request failed (HTTP ' + response.status + ').'
      );
    }

    return result;
  }

  async create(details) {
    return this.request('POST', { body: details });
  }

  async markReturned(id) {
    return this.request('PUT', { body: { id: Number(id) } });
  }

  async delete(id) {
    return this.request('DELETE', {
      query: '?id=' + encodeURIComponent(id)
    });
  }
}
