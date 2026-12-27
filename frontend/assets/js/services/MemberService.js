export class MemberService {
  constructor(endpoint = '/backend/public/api/member.php') {
    this.endpoint = endpoint;
  }

  async request(method, { body, query = '' } = {}) {
    const headers = {
      Accept: 'application/json'
    };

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
      throw new Error('The members API returned invalid JSON.');
    }

    if (!response.ok) {
      throw new Error(
        result?.error || 'Member request failed (HTTP ' + response.status + ').'
      );
    }

    return result;
  }

  async getAll() {
    const result = await this.request('GET');

    if (!Array.isArray(result?.data)) {
      throw new Error('Invalid members API response: expected a data array.');
    }

    return result.data;
  }

  async create(details) {
    return this.request('POST', { body: details });
  }

  async update(id, details) {
    return this.request('PUT', {
      body: {
        ...details,
        id: Number(id)
      }
    });
  }

  async delete(id) {
    return this.request('DELETE', {
      query: '?id=' + encodeURIComponent(id)
    });
  }
}
