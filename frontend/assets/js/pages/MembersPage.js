import { BasePage } from './BasePage.js';
import { byId, setText } from '../common/utils/dom.js';
import { actionButtons, badge, escapeHtml, personCell } from '../common/utils/formatters.js';

export class MembersPage extends BasePage {
  render(query = '') {
    const normalizedQuery = query.toLowerCase();
    const rows = this.store.members.filter((member) => (
      `${member.first} ${member.last} ${member.email} ${member.phone} ${member.status}`
        .toLowerCase()
        .includes(normalizedQuery)
    ));

    const markup = rows.length
      ? rows.map((member) => `<tr>
          <td>${personCell(member)}</td>
          <td class="table-muted">${escapeHtml(member.email)}</td>
          <td class="table-muted">${escapeHtml(member.phone || '—')}</td>
          <td class="table-muted">${escapeHtml(member.registered)}</td>
          <td>${badge(member.status)}</td>
          <td>${actionButtons('member', member.id)}</td>
        </tr>`).join('')
      : '<tr><td colspan="6" class="empty-row">No members match your search.</td></tr>';

    const body = byId('membersTableBody');
    if (body) body.innerHTML = markup;

    setText('membersCountLabel', this.store.members.length);
    setText('membersVisibleLabel', `Showing ${rows.length} of ${this.store.members.length} members`);
    setText('statMembers', this.store.members.length);
  }
}
