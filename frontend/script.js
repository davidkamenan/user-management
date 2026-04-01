const API = "http://localhost/api/index.php";

function fetchUsers() {
    fetch(API).then(res => res.json())
    .then(data => {
        let list = document.getElementById("list");
        list.innerHTML = "";

        data.forEach(user => {
            let li = document.createElement("li");
            li.innerHTML =`${user.name} - ${user.email} <button onclick="deleteUser(${user.id})">Supprimer</button>
            `;
            list.appendChild(li);
        });
    })
        }

function addUser() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();

    if (!name || !email) {
        alert(Tous)
    }

    fetch(API, {
        method: "POST",
        body: JSON.stringify({ name, email})
    }).then(fetchUsers);
}

function deleteUser(id) {
    fetch(API + "?id=" + id, {
        method: "DELETE"
    }).then(fetchUsers);
}

fetchUsers();