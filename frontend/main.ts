declare const pageData: { helloMessage: string };

document.addEventListener('DOMContentLoaded', () => {
  const el = document.createElement('div');
  el.id = 'hello-world';
  el.textContent = pageData?.helloMessage || 'Hello World from TypeScript!';
  document.body.appendChild(el);
});
