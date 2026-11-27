document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.size-select').forEach(select => {
    const price = select.closest('.product-info')?.querySelector('.product-price');
    const update = () => {
      const value = select.value === 'Large' ? select.dataset.large : select.dataset.medium;
      if (price && value) price.textContent = `Selected price · Rs. ${Number(value).toLocaleString('en-PK')}`;
    };
    select.addEventListener('change', update);
  });

  const imageInput = document.getElementById('productImage');
  if (imageInput) {
    imageInput.addEventListener('change', () => {
      const file = imageInput.files?.[0];
      if (!file) return;
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return;
      const preview = document.getElementById('imagePreview');
      if (preview) preview.src = URL.createObjectURL(file);
    });
  }

  document.querySelectorAll('[data-confirm]').forEach(button => {
    button.addEventListener('click', event => {
      if (!confirm(button.dataset.confirm || 'Are you sure?')) event.preventDefault();
    });
  });
});
