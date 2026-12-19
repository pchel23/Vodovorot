document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('dark-overlay');
    const form = document.getElementById('comment-form');
    const commentsList = document.getElementById('comments-list');
    const commentsCount = document.getElementById('comments-count');
    const parentInput = document.getElementById('parent-comment-id');
    const modalTitle = document.getElementById('modal-title');
    const template = document.getElementById('comment-template');
    const descriptionBtn = document.getElementById('show-description-btn');
    const description = document.getElementById('video-description');
    const gradeBox = document.querySelector('.grade');
    const likeBtn = document.getElementById('like-btn');
    const dislikeBtn = document.getElementById('dislike-btn');
    const likesCount = document.getElementById('likes-count');
    const dislikesCount = document.getElementById('dislikes-count');
    const starBtn = document.getElementById('star-menu-btn');
    const starMenu = document.getElementById('star-menu');

    //Меню в виде звёздочки
    starBtn.onclick = (e) => {
        e.stopPropagation();
        starMenu.classList.toggle('show');
        starBtn.classList.toggle('active');
    };

    document.addEventListener('click', () => {
        starMenu.classList.remove('show');
        starBtn.classList.remove('active');
    });

    //Кнопка описания
    descriptionBtn.onclick = () => {
        if (description.style.display === 'none' || description.style.display === '') {
            description.style.display = 'block';
            descriptionBtn.textContent = 'Скрыть описание';
        } else {
            description.style.display = 'none';
            descriptionBtn.textContent = 'Описание';
        }
    };

    //Реакции на видео
    async function sendReaction(type) {
        const response = await fetch(gradeBox.dataset.url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': gradeBox.dataset.token
            },
            body: JSON.stringify({ type: type })
        });

        if (response.status === 401) {
            alert('Войдите в аккаунт, чтобы оценивать видео');
            return;
        }

        if (!response.ok) return;

        const data = await response.json();

        likesCount.textContent = data.likes_count;
        dislikesCount.textContent = data.dislikes_count;

        likeBtn.classList.toggle('active', data.user_reaction === 'like');
        dislikeBtn.classList.toggle('active', data.user_reaction === 'dislike');
    }

    likeBtn.onclick = () => sendReaction('like');
    dislikeBtn.onclick = () => sendReaction('dislike');

    //Комментарии
    let targetRepliesBox = null;

    function openModal(commentId, userName, repliesBox) {
        parentInput.value = commentId;
        targetRepliesBox = repliesBox;
        modalTitle.textContent = commentId ? 'Ответ пользователю ' + userName : 'Оставить комментарий';
        overlay.style.display = 'flex';
    }

    function closeModal() {
        overlay.style.display = 'none';
        form.reset();
        parentInput.value = '';
        targetRepliesBox = null;
    }

    const addBtn = document.getElementById('add-comment-btn');
    if (addBtn) {
        addBtn.onclick = () => openModal('', '', null);
    }

    document.getElementById('close-overlay-btn').onclick = closeModal;
    overlay.onclick = (e) => {
        if (e.target === overlay) closeModal();
    };

    commentsList.onclick = (e) => {
        if (e.target.classList.contains('reply-btn')) {
            const btn = e.target;
            const repliesBox = btn.closest('.comment').nextElementSibling;
            openModal(btn.dataset.commentId, btn.dataset.userName, repliesBox);
        }
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);
        const csrfToken = formData.get('_token');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            });

            if (!response.ok) {
                const err = await response.json().catch(() => ({}));
                console.error('Ошибка сервера:', err);
                alert(err.message || 'Не удалось отправить комментарий');
                return;
            }

            const data = await response.json();
            console.log('Ответ от сервера:', data);

            const newComment = template.content.cloneNode(true);
            newComment.querySelector('.avatar').src = data.user_avatar;
            newComment.querySelector('strong').textContent = data.user_name;
            newComment.querySelector('.comment').prepend(data.comment_description + ' ');
            newComment.querySelector('.comment-date').textContent = data.created_at;

            if (targetRepliesBox) {
                newComment.querySelector('.reply-btn')?.remove();
                newComment.querySelector('.replies')?.remove();
                targetRepliesBox.append(newComment);
            } else {
                const replyBtn = newComment.querySelector('.reply-btn');
                replyBtn.dataset.commentId = data.id;
                replyBtn.dataset.userName = data.user_name;

                const repliesDiv = newComment.querySelector('.replies');
                if (repliesDiv) repliesDiv.id = 'replies-' + data.id;

                commentsList.prepend(newComment);
            }

            if (commentsCount) {
                commentsCount.textContent = Number(commentsCount.textContent) + 1;
            }

            closeModal();
        } catch (error) {
            console.error('Ошибка JS при выводе комментария:', error);
        }
    });
});

