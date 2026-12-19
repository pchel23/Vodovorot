function openEditModal(button) {
    const id = button.getAttribute('data-id');
    const name = button.getAttribute('data-name');

    const form = document.getElementById('editPlaylistForm');
    form.action = `/playlists/${id}`;

    document.getElementById('editPlaylistInput').value = name;

    document.getElementById('editPlaylistModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editPlaylistModal').style.display = 'none';
}

window.addEventListener('click', function (event) {
    const modal = document.getElementById('editPlaylistModal');
    if (event.target === modal) {
        closeEditModal();
    }
});
