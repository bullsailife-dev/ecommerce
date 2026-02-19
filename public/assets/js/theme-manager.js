(() => {
  const saveButton = document.querySelector('#save-theme');
  if (!saveButton) return;

  const message = document.querySelector('#theme-message');

  saveButton.addEventListener('click', async () => {
    const payload = {
      admin_theme_mode: document.querySelector('#admin_theme_mode')?.value,
      store_theme_mode: document.querySelector('#store_theme_mode')?.value,
      store_primary_color: document.querySelector('#store_primary_color')?.value,
      store_accent_color: document.querySelector('#store_accent_color')?.value,
    };

    try {
      const response = await fetch('/api/theme/update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });

      const result = await response.json();
      if (!response.ok) {
        throw new Error(result.message || 'Failed to save settings');
      }

      message.textContent = result.message + ' Refresh storefront to see updates.';
      message.className = 'text-sm text-emerald-500';
    } catch (error) {
      message.textContent = error.message;
      message.className = 'text-sm text-rose-500';
    }
  });
})();
