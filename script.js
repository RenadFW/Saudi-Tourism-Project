// Mobile navigation toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
}));

// Language selector functionality
document.getElementById('language').addEventListener('change', function () {
    const lang = this.value;

    alert(`Language changed to: ${lang === 'en' ? 'English' : 'Arabic'}`);
});

// Form validation for booking form
document.getElementById('bookingForm')?.addEventListener('submit', function (e) {
    const checkin = document.getElementById('checkin').value;
    const checkout = document.getElementById('checkout').value;

    if (new Date(checkin) >= new Date(checkout)) {
        e.preventDefault();
        alert('Check-out date must be after check-in date.');
    }
});

// Interactive map functionality
document.querySelectorAll('.map-marker').forEach(marker => {
    marker.addEventListener('click', function () {
        const destination = this.getAttribute('data-destination');
        const destinationCard = document.querySelector(`.destination-info-card[data-destination="${destination}"]`);

        if (destinationCard) {
            destinationCard.scrollIntoView({ behavior: 'smooth' });

            // Highlight the destination card
            document.querySelectorAll('.destination-info-card').forEach(card => {
                card.style.backgroundColor = 'white';
            });
            destinationCard.style.backgroundColor = '#f0f8f0';

            // Remove highlight after 3 seconds
            setTimeout(() => {
                destinationCard.style.backgroundColor = 'white';
            }, 3000);
        }
    });
});

// Date validation for forms
const today = new Date().toISOString().split('T')[0];
document.getElementById('checkin')?.setAttribute('min', today);
document.getElementById('checkout')?.setAttribute('min', today);
document.getElementById('editCheckin')?.setAttribute('min', today);
document.getElementById('editCheckout')?.setAttribute('min', today);
// Open Google Maps
function openGoogleMaps() {
    window.open('https://www.google.com/maps/place/Saudi+Arabia', '_blank');
}
// Open tour guide chat
function openGuideChat() {
    const question = prompt('What would you like to ask your tour guide? (Available 10:00 AM - 10:00 PM)');
    if (question) {
        alert('Thank you for your question! Our tour guide will contact you soon during working hours (10:00 AM - 10:00 PM).');

    }
}

