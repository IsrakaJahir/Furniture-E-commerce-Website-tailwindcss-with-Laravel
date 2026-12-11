import './bootstrap';

// Hero category picker: swap the hero image and highlight the selected category
document.querySelectorAll('#hero-categories button').forEach((button, _, all) => {
    button.addEventListener('click', () => {
        document.getElementById('hero-image').src = button.dataset.image;
        all.forEach((b) => b.classList.remove('text-brand', 'font-semibold'));
        button.classList.add('text-brand', 'font-semibold');
    });
});
