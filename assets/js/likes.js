document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.like-btn');
        if (!btn) return;

        e.preventDefault();

        if (btn.disabled) return;

        const id = btn.dataset.id;
        const type = btn.dataset.type || 'project';
        const icon = btn.querySelector('i');
        const countSpan = btn.querySelector('.like-count');

        fetch(`api/like.php?id=${id}&type=${type}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    if (countSpan) countSpan.innerText = data.count;

                    // Specific for detail pages button text
                    const btnText = btn.querySelector('.btn-text');
                    if (btnText) {
                        const typeName = type.charAt(0).toUpperCase() + type.slice(1);
                        btnText.innerText = typeName + ' Liked';
                    }

                    // Specific for detail pages button color
                    if (btn.classList.contains('btn-outline-danger')) {
                        btn.classList.remove('btn-outline-danger');
                        btn.classList.add('btn-danger');
                    }

                    btn.disabled = true;
                } else if (data.message === 'Already liked') {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    btn.disabled = true;
                }
            })
            .catch(err => console.error('Like error:', err));
    });
});
