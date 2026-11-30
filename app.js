const classSelect = document.querySelector('#class');
const studentsDiv = document.querySelector('#students');
const statusElement = document.querySelector('#status');

const showAllButton = document.querySelector('#show-all');
const showClassButton = document.querySelector('#show-class');

let latestRequest = 0;

function renderStudents(students, selectedClass) {
    studentsDiv.replaceChildren();

    const heading = document.createElement('h2');
    heading.textContent = selectedClass === 'all'
        ? 'Teljes iskolanévsor'
        : `${selectedClass} osztály névsora`;

    const table = document.createElement('table');
    const thead = document.createElement('thead');
    const headerRow = document.createElement('tr');

    const headers = ['Osztály', 'Vezetéknév', 'Keresztnév', 'Nem'];

    headers.forEach((text) => {
        const th = document.createElement('th');
        th.textContent = text;
        headerRow.appendChild(th);
    });

    thead.appendChild(headerRow);
    table.appendChild(thead);

    const tbody = document.createElement('tbody');

    students.forEach((student) => {
        const row = document.createElement('tr');

        const values = [
            student.class,
            student.lastname,
            student.firstname,
            student.gender === 0 ? 'Lány' : 'Fiú',
        ];

        values.forEach((value) => {
            const cell = document.createElement('td');
            cell.textContent = value;
            row.appendChild(cell);
        });

        tbody.appendChild(row);
    });

    table.appendChild(tbody);
    studentsDiv.append(heading, table);
}

async function loadStudents(className) {
    const requestId = ++latestRequest;

    studentsDiv.replaceChildren();
    statusElement.textContent = 'Névsor betöltése…';

    try {
        const params = new URLSearchParams({ class: className });
        const response = await fetch(`ajax.php?${params}`);
        const students = await response.json();

        if (!response.ok) {
            throw new Error(students.error || 'Nem sikerült betölteni a névsort.');
        }

        // Egy korábbi, lassabban befejeződő kérés ne írja felül az újabb eredményét.
        if (requestId !== latestRequest) {
            return;
        }

        renderStudents(students, className);
        statusElement.textContent = `${students.length} tanuló a névsorban.`;
    } catch (error) {
        if (requestId !== latestRequest) {
            return;
        }

        statusElement.textContent = error.message;
    }
}

classSelect.addEventListener('change', () => {
    if (classSelect.value === '') {
        studentsDiv.replaceChildren();
        statusElement.textContent = '';
        return;
    }

    loadStudents(classSelect.value);
});

showAllButton.addEventListener('click', () => {
    loadStudents('all');
});

showClassButton.addEventListener('click', () => {
    if (classSelect.value === '') {
        statusElement.textContent = 'Előbb válassz osztályt.';
        studentsDiv.replaceChildren();
        return;
    }

    loadStudents(classSelect.value);
});