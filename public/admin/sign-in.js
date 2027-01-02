// Decap's GitHub backend expects a popup on the configured auth origin.
const editor = window.opener;
const originURL = window.location.origin;
if (editor && window.isSecureContext) {
  window.addEventListener('message', event => {
    if (event.source !== editor || event.origin !== originURL || event.data !== 'authorizing:github') return;
    document.querySelector('#status').hidden = true;
    document.querySelector('button').disabled = false;
  });
  editor.postMessage('authorizing:github', originURL);
}

document.querySelector('form').addEventListener('submit', event => {
  event.preventDefault();
  const input = document.querySelector('input');
  editor.postMessage('authorization:github:success:' + JSON.stringify({ token: input.value }), originURL);
  input.value = '';
  window.close();
});
