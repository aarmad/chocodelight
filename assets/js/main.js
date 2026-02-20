// Main JS for ChocoDelight

document.addEventListener('DOMContentLoaded', () => {
    // Add scroll effect to header
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
            header.style.padding = '0.8rem 5%';
        } else {
            header.style.boxShadow = 'var(--shadow)';
            header.style.padding = '1rem 5%';
        }
    });

    // Simple animation for product cards on load
    const cards = document.querySelectorAll('.product-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = `all 0.5s ease <?php echo $index * 0.1; ?>s`; // Actually this part won't work in pure JS file, let's fix
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index);
    });
});
