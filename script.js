// HOME PAGE
const form = document.querySelector('.form-box');
const nameInput = document.getElementById('name');

if (form && nameInput) {
    const message = document.createElement('p');
    message.style.marginTop = '15px';
    message.style.fontWeight = 'bold';
    document.querySelector('.content').appendChild(message);

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        const studentName = nameInput.value.trim();

        if (studentName === '') {
            message.textContent = 'Please enter your name first!';
            message.style.color = 'red';
            return;
        }

        localStorage.setItem('studentName', studentName);

        message.textContent = 'Hello, ' + studentName + '! Your name has been saved.';
        message.style.color = 'green';
    });
}

// PROFILE PAGE
const savedName = localStorage.getItem('studentName');
const contentSection = document.querySelector('.content');
const table = document.querySelector('.profile-table');

if (contentSection && table) {
    const display = document.createElement('p');
    display.style.fontWeight = 'bold';
    display.style.color = '#d63384';
    display.style.marginBottom = '15px';

    if (savedName) {
        display.textContent = 'Student Name: ' + savedName;
    } else {
        display.textContent = 'No student name has been saved yet.';
    }

    contentSection.insertBefore(display, table);
}