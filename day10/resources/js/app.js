import './bootstrap';
document.addEventListener('DOMContentLoaded', function () {

    const successMessage = document.getElementById('success-message');

    if (successMessage) {

        setTimeout(function () {

            successMessage.style.transition = 'opacity 0.5s ease';

            successMessage.style.opacity = '0';

            setTimeout(function () {
                successMessage.remove();
            }, 500);

        }, 3000);

    }

});