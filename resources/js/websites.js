const websiteModal = document.getElementById('websiteModal');
const openWebsiteModal = document.getElementById('openWebsiteModal');
const closeWebsiteModal = document.getElementById('closeWebsiteModal');
const cancelWebsiteModal = document.getElementById('cancelWebsiteModal');

function openModal() {
    websiteModal.hidden = false;
    document.body.style.overflow = 'hidden';
    document.getElementById('websiteName').focus();
}

function closeModal() {
    websiteModal.hidden = true;
    document.body.style.overflow = '';
    openWebsiteModal.focus();
}

openWebsiteModal.addEventListener('click', openModal);
closeWebsiteModal.addEventListener('click', closeModal);
cancelWebsiteModal.addEventListener('click', closeModal);

// Close when clicking outside the popup
websiteModal.addEventListener('click', function (event) {
    if (event.target === websiteModal) {
        closeModal();
    }
});

// Close with Escape
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !websiteModal.hidden) {
        closeModal();
    }
});
