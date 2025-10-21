const express = require('express');
const mysql = require('mysql2');
const path = require('path');
const app = express();

app.use(express.json());

// Servir archivos estáticos desde /public
app.use(express.static(path.join(__dirname, 'public')));

// Configuración DB
const db = mysql.createConnection({
  host: process.env.DB_HOST || 'db',
  user: process.env.DB_USER || 'root',
  password: process.env.DB_PASSWORD || 'root',
  database: process.env.DB_NAME || 'crud_db'
});

// Conexión
db.connect(err => {
  if (err) {
    console.error('❌ Error de conexión a la DB:', err);
    return;
  }
  console.log('✅ Conectado a la base de datos');
});

// Rutas CRUD
app.get('/users', (req, res) => {
  db.query('SELECT * FROM users', (err, results) => {
    if (err) return res.status(500).send(err);
    res.json(results);
  });
});

app.post('/users', (req, res) => {
  const { name, email } = req.body;
  db.query('INSERT INTO users (name, email) VALUES (?, ?)', [name, email], (err, result) => {
    if (err) return res.status(500).send(err);
    res.json({ id: result.insertId, name, email });
  });
});

app.put('/users/:id', (req, res) => {
  const { name, email } = req.body;
  db.query('UPDATE users SET name=?, email=? WHERE id=?', [name, email, req.params.id], (err) => {
    if (err) return res.status(500).send(err);
    res.json({ message: 'Usuario actualizado' });
  });
});

app.delete('/users/:id', (req, res) => {
  db.query('DELETE FROM users WHERE id=?', [req.params.id], (err) => {
    if (err) return res.status(500).send(err);
    res.json({ message: 'Usuario eliminado' });
  });
});

app.listen(3000, () => {
  console.log('🚀 Servidor escuchando en puerto 3000');
});

