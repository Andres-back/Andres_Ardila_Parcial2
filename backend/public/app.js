const form = document.getElementById('userForm');
const nameInput = document.getElementById('name');
const emailInput = document.getElementById('email');
const tbody = document.getElementById('userTableBody');

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const name = nameInput.value;
  const email = emailInput.value;

  await fetch('/users', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name, email })
  });

  form.reset();
  fetchUsers();
});

async function fetchUsers() {
  const res = await fetch('/users');
  const users = await res.json();

  tbody.innerHTML = '';
  users.forEach(user => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${user.id}</td>
      <td>${user.name}</td>
      <td>${user.email}</td>
      <td>
        <button class="edit-btn" onclick="editUser(${user.id}, '${user.name}', '${user.email}')">✏️</button>
        <button class="delete-btn" onclick="deleteUser(${user.id})">🗑️</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

async function deleteUser(id) {
  await fetch(`/users/${id}`, { method: 'DELETE' });
  fetchUsers();
}

function editUser(id, oldName, oldEmail) {
  const newName = prompt('Nuevo nombre:', oldName);
  const newEmail = prompt('Nuevo email:', oldEmail);

  if (newName && newEmail) {
    fetch(`/users/${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name: newName, email: newEmail })
    }).then(fetchUsers);
  }
}

// Cargar la tabla al abrir la página
fetchUsers();
