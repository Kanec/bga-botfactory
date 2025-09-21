import '../main';

describe('Hello World Frontend', () => {
  beforeAll(() => {
    (globalThis as unknown as { pageData: { helloMessage: string } }).pageData =
      {
        helloMessage: 'Hello World from BGA PHP!',
      };
  });

  it('should create a hello-world div with the correct text', () => {
    document.body.innerHTML = '';
    document.dispatchEvent(new Event('DOMContentLoaded'));
    const el = document.getElementById('hello-world');
    expect(el).not.toBeNull();
    expect(el!.textContent).toBe('Hello World from BGA PHP!');
  });
});
