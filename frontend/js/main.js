"use strict";
document.addEventListener('DOMContentLoaded', () => {
    const el = document.createElement('div');
    el.id = 'hello-world';
    el.textContent = (pageData === null || pageData === void 0 ? void 0 : pageData.helloMessage) || 'Hello World from TypeScript!';
    document.body.appendChild(el);
});
