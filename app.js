console.log(document.getElementById("result"));
const result = document.getElementById("result");

function renderStudents(students) {

    let html = `
        <table>
            <tr>
                <th>Vezetéknév</th>
                <th>Keresztnév</th>
                <th>Osztály</th>
                <th>Nem</th>
            </tr>
    `;

    students.forEach(student => {
        html += `
            <tr>
                <td>${student.lastname}</td>
                <td>${student.firstname}</td>
                <td>${student.class}</td>
                <td>${student.gender}</td>
            </tr>
        `;
    });

    html += "</table>";

    result.innerHTML = html;
}

document.getElementById("showAll").addEventListener("click", () => {

    fetch("ajax.php?action=all")
        .then(response => response.json())
        .then(data => renderStudents(data))
        .catch(error => console.error(error));

});

document.getElementById("showClass").addEventListener("click", () => {

    const selectedClass =
        document.getElementById("classSelect").value;

    fetch(`ajax.php?action=class&class=${selectedClass}`)
        .then(response => response.json())
        .then(data => renderStudents(data))
        .catch(error => console.error(error));

});

document.getElementById("showClass").click();