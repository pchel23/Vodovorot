document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('videoReviewModal');
    if (!modal) return;

    const player = document.getElementById('modalVideoPlayer');
    const source = document.getElementById('modalVideoSource');
    const title = document.getElementById('modalVideoTitle');
    const desc = document.getElementById('modalVideoDesc');
    const formDelete = document.getElementById('formDeleteVideo');
    const formBlock = document.getElementById('formBlockVideo');
    const formIgnore = document.getElementById('formIgnoreVideo');
    const formReturn = document.getElementById('formReturnVideo');

    document.querySelectorAll('.view-video-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            source.src = btn.dataset.videoUrl;
            player.load();

            title.textContent = btn.dataset.name;
            desc.textContent = btn.dataset.description || 'Описание отсутствует';

            if (formDelete && btn.dataset.deleteUrl) {
                formDelete.action = btn.dataset.deleteUrl;
            }
            if (formBlock && btn.dataset.blockUrl) {
                formBlock.action = btn.dataset.blockUrl;
            }
            if (formIgnore && btn.dataset.ignoreUrl) {
                formIgnore.action = btn.dataset.ignoreUrl;
            }
            if (formReturn && btn.dataset.returnUrl) {
                formReturn.action = btn.dataset.returnUrl;
            }

            modal.style.display = 'flex';
        });
    });

    function closeModal() {
        modal.style.display = 'none';
        player.pause();
        source.removeAttribute('src');
        player.load();
    }

    const closeBtn = document.getElementById('closeReviewModal');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
});
