function showPreview(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';

        if (preview.tagName === 'VIDEO') {
            preview.load();
        }
    }
}

