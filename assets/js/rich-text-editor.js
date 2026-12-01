document.querySelectorAll('[data-rich-text-editor]').forEach(editor => {
  const content = editor.querySelector('[contenteditable="true"]');
  const value = editor.querySelector('[data-rich-text-value]');
  const form = editor.closest('form');
  const minimumLength = Number(editor.dataset.minlength || 0);

  const syncValue = () => { value.value = content.innerHTML; };
  content.addEventListener('paste', event => {
    event.preventDefault();
    const text = event.clipboardData ? event.clipboardData.getData('text/plain') : '';
    document.execCommand('insertText', false, text);
    syncValue();
  });
  content.addEventListener('drop', event => {
    event.preventDefault();
    const text = event.dataTransfer ? event.dataTransfer.getData('text/plain') : '';
    document.execCommand('insertText', false, text);
    syncValue();
  });
  if (minimumLength) {
    content.addEventListener('input', () => content.removeAttribute('aria-invalid'));
    if (form) form.addEventListener('submit', event => {
      if (content.textContent.trim().length >= minimumLength) return;
      event.preventDefault();
      event.stopImmediatePropagation();
      content.setAttribute('aria-invalid', 'true');
      content.focus();
      window.alert(`La descripción debe tener al menos ${minimumLength} caracteres.`);
    });
  }
  editor.querySelectorAll('[data-command]').forEach(button => {
    button.addEventListener('mousedown', event => event.preventDefault());
    button.addEventListener('click', () => {
      const command = button.dataset.command;
      content.focus();
      if (command === 'createLink') {
        const selection = window.getSelection();
        const hasSelection = selection && selection.rangeCount > 0
          && content.contains(selection.getRangeAt(0).commonAncestorContainer)
          && !selection.isCollapsed;
        const entered = window.prompt('Ingresa la dirección del enlace:', 'https://');
        if (entered === null) return;
        let href = entered.trim();
        if (href && !/^[a-z][a-z\d+.-]*:/i.test(href) && !/^(\/|#|\.\.?\/)/.test(href)) href = `https://${href}`;
        if (!/^https?:\/\//i.test(href) && !/^mailto:/i.test(href) && !/^(\/|#|\.\.?\/)/.test(href)) {
          window.alert('Usa un enlace http, https, mailto o una dirección relativa segura.');
          return;
        }
        if (hasSelection) {
          document.execCommand('createLink', false, href);
        } else {
          const link = document.createElement('a');
          link.href = href;
          link.textContent = entered.trim();
          if (selection) {
            const range = document.createRange();
            range.selectNodeContents(content);
            range.collapse(false);
            range.insertNode(link);
            range.setStartAfter(link);
            range.collapse(true);
            selection.removeAllRanges();
            selection.addRange(range);
          } else {
            content.append(link);
          }
        }
      } else {
        document.execCommand(command, false);
      }
      syncValue();
    });
  });
  content.addEventListener('input', syncValue);
  if (form) form.addEventListener('submit', syncValue);
  syncValue();
});
