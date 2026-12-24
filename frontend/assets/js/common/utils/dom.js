export const $ = (selector, root = document) => root.querySelector(selector);

export const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

export const byId = (id) => document.getElementById(id);

export function setText(id, value) {
  const element = byId(id);
  if (element) element.textContent = value;
}

export function setHTML(id, markup) {
  const element = byId(id);
  if (element) element.innerHTML = markup;
}
