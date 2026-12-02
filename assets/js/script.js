document.addEventListener('DOMContentLoaded', function () {
  const imageInput = document.getElementById('profile_image');
  if (imageInput) imageInput.addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (!file) return;
    if (!['image/jpeg','image/png','image/webp'].includes(file.type)) {
      alert('Please choose a JPG, PNG or WEBP image.'); this.value = ''; return;
    }
    if (file.size > 2 * 1024 * 1024) {
      alert('The image must be 2 MB or smaller.'); this.value = '';
    }
  });
});