<?php
require __DIR__ . '/db.php';

$pdo = getPdo();

header('Content-Type: text/html; charset=utf-8');

// Fetch users to display when loading the page via browser
$statement = $pdo->query('SELECT id, name, email FROM users ORDER BY id ASC');
$users = $statement->fetchAll();
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - CRUD App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --success: #10b981;
            --danger: #ef4444;
        }
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
        }
        .container {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 2rem;
            max-width: 900px;
        }
        h1 {
            background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 2rem;
            font-size: 2.5rem;
            font-weight: 700;
        }
        h2 {
            color: var(--primary);
            margin-top: 2rem;
            font-weight: 600;
        }
        table { 
            width: 100%;
            margin-bottom: 2rem;
        }
        table thead {
            background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%);
            color: white;
        }
        table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.05);
            transition: background-color 0.2s;
        }
        .form-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-top: 2rem;
        }
        button[type="submit"] {
            background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%);
            border: none;
            font-weight: 600;
            transition: transform 0.2s;
        }
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        }
        #feedback {
            padding: 0.75rem;
            border-radius: 0.375rem;
            margin-top: 1rem;
            font-weight: 500;
        }
        #feedback.success {
            background-color: #d1fae5;
            color: #065f46;
        }
        #feedback.error {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%);
            color: white;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>📋 Usuarios registrados<span class="badge"><?= count($users) ?></span></h1>

        <table role="grid">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $user['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <section class="form-section">
            <h2>➕ Agregar nuevo usuario</h2>
            <form id="user-form">
                <label>
                    Nombre
                    <input type="text" id="name" name="name" placeholder="Ingresa el nombre completo" required>
                </label>
                <label>
                    Email
                    <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" required>
                </label>
                <button type="submit">✓ Crear usuario</button>
            </form>
            <p id="feedback" role="status"></p>
        </section>
    </main>

    <script>
        document.getElementById('user-form').addEventListener('submit', async (event) => {
            event.preventDefault();

            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const feedback = document.getElementById('feedback');

            feedback.textContent = '';

            try {
                const response = await fetch('users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email })
                });

                if (!response.ok) {
                    const error = await response.json();
                    throw new Error(error.error || 'Error al crear usuario');
                }

                feedback.textContent = '✓ Usuario creado exitosamente';
                feedback.className = 'success';

                document.getElementById('name').value = '';
                document.getElementById('email').value = '';

                setTimeout(() => window.location.reload(), 1500);
            } catch (error) {
                feedback.textContent = '✗ ' + error.message;
                feedback.className = 'error';
            }
        });
    </script>
</body>
</html>
