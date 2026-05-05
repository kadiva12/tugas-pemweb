// HOME PAGE
const form = document.querySelector('.form-box');
const nameInput = document.getElementById('name');
const emailInput = document.getElementById('email');
const phoneInput = document.getElementById('phone');

if (form && nameInput && emailInput && phoneInput) {
    const message = document.createElement('p');
    message.style.marginTop = '15px';
    message.style.fontWeight = 'bold';
    document.querySelector('.content').appendChild(message);

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        const studentName = nameInput.value.trim();
        const email =emailInput.value.trim();
        const phone =phoneInput.value.trim();

        if (studentName === '') {
            message.textContent = 'Please fill out this field.';
            return;
        }

        if (!email.includes('@') || !email.includes('.')) {
            message.textContent = 'Please fill out this field.';
            return;
        }

        if (phone.length < 10 || isNaN(phone)) {
            message.textContent = 'Please fill out this field.';
            return;
        }

        localStorage.setItem('studentName', studentName);
        localStorage.setItem('email', email);
        localStorage.setItem('phone', phone);

        message.textContent = 'Hello, ' + studentName + '! Welcome to this page.';
        message.style.color = 'green';
    });
}


