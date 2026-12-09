const forms = [...document.querySelectorAll('form')];
if (forms.length > 0) {
    const isBulgarian = document.documentElement.getAttribute('lang') === 'bg';

    function setBulgarianMessage(input) {
        if (input.validity.valueMissing) {
            input.setCustomValidity('Моля, попълнете това поле.');
        } else if (input.validity.typeMismatch && input.type === 'email') {
            input.setCustomValidity('Моля, въведете валиден имейл адрес.');
        } else if (input.validity.typeMismatch && input.type === 'url') {
            input.setCustomValidity('Моля, въведете валиден уеб адрес.');
        } else if (input.validity.patternMismatch) {
            input.setCustomValidity('Моля, спазвайте изисквания формат.');
        } else if (input.validity.tooShort) {
            input.setCustomValidity(`Текстът е твърде къс. Минимален брой знаци: ${input.minLength}`);
        } else if (input.validity.rangeUnderflow) {
            input.setCustomValidity(`Стойността трябва да е минимум ${input.min}.`);
        } else if (input.validity.rangeOverflow) {
            input.setCustomValidity(`Стойността не може да надвишава ${input.max}.`);
        } else {
            input.setCustomValidity('');
        }
    }

    forms.forEach(form => {
        form.removeAttribute('novalidate');
        form.querySelectorAll('input, textarea, select').forEach(input => {
            input.addEventListener('invalid', function (event) {
                if (isBulgarian) {
                    setBulgarianMessage(input);
                }
                applyFieldError(input, form);
            });

            const clearEvent = input.type === 'radio' || input.tagName === 'SELECT' ? 'change' : 'input';
            input.addEventListener(clearEvent, function () {
                if (isBulgarian) {
                    input.setCustomValidity('');
                }
                clearFieldError(input, form);
            });
        });

        form.addEventListener('submit', event => {
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(input => clearFieldError(input, form));
        });
    });
}

function applyFieldError(field, form) {
    const targetFields = field.type === 'radio' ? form.querySelectorAll(`input[type="radio"][name="${field.name}"]`) : [field];
    targetFields.forEach(el => el.classList.add('is-invalid'));
}

function clearFieldError(field, form) {
    const targetFields = field.type === 'radio' ? form.querySelectorAll(`input[type="radio"][name="${field.name}"]`) : [field];
    targetFields.forEach(el => el.classList.remove('is-invalid'));
}