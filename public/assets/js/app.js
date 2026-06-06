document.addEventListener('click', function (event) {
  const button = event.target.closest('[data-confirm]');
  if (button && !confirm(button.dataset.confirm)) {
    event.preventDefault();
  }
});

document.addEventListener('change', function (event) {
  const input = event.target.closest('[data-image-preview]');
  if (!input) {
    return;
  }

  const preview = document.getElementById(input.dataset.imagePreview);
  const file = input.files && input.files[0];
  if (!preview || !file) {
    return;
  }

  preview.src = URL.createObjectURL(file);
  preview.hidden = false;
});
