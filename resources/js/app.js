

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const messages = {
    valueMissing: 'Completa este campo.',
    typeMismatchEmail: 'Ingresa un correo electrónico válido. Debe incluir @.',
    tooShort: 'El valor ingresado es demasiado corto.',
    patternMismatch: 'El formato ingresado no es válido.',
};

document.addEventListener(
    'invalid',
    (event) => {
        const field = event.target;

        if (!(field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement || field instanceof HTMLSelectElement)) {
            return;
        }

        field.setCustomValidity('');

        if (field.validity.valueMissing) {
            field.setCustomValidity(messages.valueMissing);
            return;
        }

        if (field instanceof HTMLInputElement && field.type === 'email' && field.validity.typeMismatch) {
            field.setCustomValidity(messages.typeMismatchEmail);
            return;
        }

        if (field.validity.tooShort) {
            field.setCustomValidity(messages.tooShort);
            return;
        }

        if (field.validity.patternMismatch) {
            field.setCustomValidity(messages.patternMismatch);
        }
    },
    true,
);

document.addEventListener('input', (event) => {
    const field = event.target;

    if (field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement || field instanceof HTMLSelectElement) {
        field.setCustomValidity('');
    }
});
