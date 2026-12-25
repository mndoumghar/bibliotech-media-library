export function escapeHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, (character) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
  })[character]);
}

export function initials(first, last) {
  return `${first?.[0] || ''}${last?.[0] || ''}`.toUpperCase();
}

export function statusClass(status) {
  return ({
    Active: 'status-active',
    Overdue: 'status-overdue',
    Returned: 'status-returned',
    Suspended: 'status-suspended',
    Available: 'status-available',
    'Low stock': 'status-low'
  })[status] || 'status-returned';
}

export function badge(status) {
  return `<span class="status-badge ${statusClass(status)}">${escapeHtml(status)}</span>`;
}

export function personCell(member) {
  const person = member || { id: 0, first: 'Unknown', last: 'Member' };
  const avatarClass = person.id % 3 === 0
    ? 'avatar-green'
    : person.id % 3 === 1
      ? 'avatar-blue'
      : 'avatar-orange';

  return `<div class="table-person">
    <span class="person-avatar ${avatarClass}">${escapeHtml(initials(person.first, person.last))}</span>
    <span>
      <strong>${escapeHtml(person.first)} ${escapeHtml(person.last)}</strong>
      <small>Member #${Number(person.id).toString().padStart(3, '0')}</small>
    </span>
  </div>`;
}

export function actionButtons(kind, id) {
  const deleteLabel = kind === 'book' ? 'Delete from database' : 'Remove from preview';

  return `<div class="table-actions">
    <button class="table-action" type="button" data-action="edit" data-kind="${kind}" data-id="${id}" title="Edit" aria-label="Edit">
      <svg viewBox="0 0 24 24"><path d="m14 5 5 5M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2z"></path></svg>
    </button>
    <button class="table-action danger" type="button" data-action="delete" data-kind="${kind}" data-id="${id}" title="${deleteLabel}" aria-label="${deleteLabel}">
      <svg viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"></path></svg>
    </button>
  </div>`;
}

export function formatDisplayDate(date) {
  return date.toLocaleDateString('en-US', {
    month: 'short',
    day: '2-digit',
    year: 'numeric'
  });
}
