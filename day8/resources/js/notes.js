export function initializeNotes() {

    const titleInput = document.getElementById('title');

    const titleCounter = document.getElementById('titleCounter');

    if (!titleInput || !titleCounter) {
        return;
    }

    function updateCounter() {

        const length = titleInput.value.length;

        titleCounter.textContent = `${length} / 100 characters`;

        if (length > 100) {

            titleCounter.classList.add('text-danger');

        } else {

            titleCounter.classList.remove('text-danger');

        }
    }

    titleInput.addEventListener('input', updateCounter);

    updateCounter();
}