const express = require('express');
const cors = require('cors');
const db = require('./config/db');

const app = express();
const PORT = process.env.PORT || 5000;

// Middleware
app.use(cors());
app.use(express.json());

// === ROUTES FOR CAKES ===

// Get all cakes
app.get('/api/cakes', async (req, res) => {
  try {
    const [rows] = await db.query('SELECT * FROM produk_cake ORDER BY id_cake DESC');
    res.json(rows);
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Failed to fetch cakes' });
  }
});

// Get single cake by id
app.get('/api/cakes/:id', async (req, res) => {
  try {
    const [rows] = await db.query('SELECT * FROM produk_cake WHERE id_cake = ?', [req.params.id]);
    if (rows.length === 0) return res.status(404).json({ error: 'Cake not found' });
    res.json(rows[0]);
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Failed to fetch cake' });
  }
});

// Create new cake
app.post('/api/cakes', async (req, res) => {
  const { nama_cake, kategori, harga, stok, deskripsi, gambar } = req.body;
  try {
    const [result] = await db.query(
      'INSERT INTO produk_cake (nama_cake, kategori, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)',
      [nama_cake, kategori, harga, stok, deskripsi, gambar]
    );
    res.status(201).json({ message: 'Cake created successfully', id: result.insertId });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Failed to create cake' });
  }
});

// Update cake
app.put('/api/cakes/:id', async (req, res) => {
  const { nama_cake, kategori, harga, stok, deskripsi, gambar } = req.body;
  try {
    const [result] = await db.query(
      'UPDATE produk_cake SET nama_cake = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ? WHERE id_cake = ?',
      [nama_cake, kategori, harga, stok, deskripsi, gambar, req.params.id]
    );
    if (result.affectedRows === 0) return res.status(404).json({ error: 'Cake not found' });
    res.json({ message: 'Cake updated successfully' });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Failed to update cake' });
  }
});

// Delete cake
app.delete('/api/cakes/:id', async (req, res) => {
  try {
    const [result] = await db.query('DELETE FROM produk_cake WHERE id_cake = ?', [req.params.id]);
    if (result.affectedRows === 0) return res.status(404).json({ error: 'Cake not found' });
    res.json({ message: 'Cake deleted successfully' });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Failed to delete cake' });
  }
});


// === ROUTES FOR ORDERS ===

// Get all orders (with customer and cake details)
app.get('/api/orders', async (req, res) => {
  try {
    const query = `
      SELECT p.*, c.nama_pelanggan, c.no_hp, c.alamat, k.nama_cake 
      FROM pemesanan p
      JOIN pelanggan c ON p.id_pelanggan = c.id_pelanggan
      JOIN produk_cake k ON p.id_cake = k.id_cake
      ORDER BY p.tanggal_pesan DESC
    `;
    const [rows] = await db.query(query);
    res.json(rows);
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Failed to fetch orders' });
  }
});

// Create new order
app.post('/api/orders', async (req, res) => {
  const { nama, no_hp, alamat, id_cake, jumlah, tanggal_pengambilan, catatan } = req.body;
  
  const connection = await db.getConnection();
  try {
    await connection.beginTransaction();

    // 1. Get cake price
    const [cakeRows] = await connection.query('SELECT harga FROM produk_cake WHERE id_cake = ?', [id_cake]);
    if (cakeRows.length === 0) throw new Error('Cake not found');
    const total_harga = cakeRows[0].harga * jumlah;

    // 2. Insert customer
    const [custResult] = await connection.query(
      'INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES (?, ?, ?)',
      [nama, no_hp, alamat]
    );
    const id_pelanggan = custResult.insertId;

    // 3. Insert order
    const [orderResult] = await connection.query(
      'INSERT INTO pemesanan (id_pelanggan, id_cake, jumlah, tanggal_pengambilan, catatan, total_harga, status_pesanan) VALUES (?, ?, ?, ?, ?, ?, ?)',
      [id_pelanggan, id_cake, jumlah, tanggal_pengambilan, catatan, total_harga, 'Menunggu Konfirmasi']
    );

    await connection.commit();
    res.status(201).json({ message: 'Order created successfully', id: orderResult.insertId });
  } catch (err) {
    await connection.rollback();
    console.error(err);
    res.status(500).json({ error: err.message || 'Failed to create order' });
  } finally {
    connection.release();
  }
});

// Update order status
app.put('/api/orders/:id', async (req, res) => {
  const { status_pesanan } = req.body;
  try {
    const [result] = await db.query(
      'UPDATE pemesanan SET status_pesanan = ? WHERE id_pesanan = ?',
      [status_pesanan, req.params.id]
    );
    if (result.affectedRows === 0) return res.status(404).json({ error: 'Order not found' });
    res.json({ message: 'Order status updated successfully' });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Failed to update order status' });
  }
});

// Delete order
app.delete('/api/orders/:id', async (req, res) => {
  try {
    // Note: Due to ON DELETE CASCADE in the database.sql, 
    // we might just delete the order. However, if we want to delete the customer as well, 
    // it gets complex because a customer might have multiple orders. 
    // For simplicity, we just delete the order. 
    // The previous PHP code didn't specify, but `order_delete.php` would likely just delete from `pemesanan`.
    const [result] = await db.query('DELETE FROM pemesanan WHERE id_pesanan = ?', [req.params.id]);
    if (result.affectedRows === 0) return res.status(404).json({ error: 'Order not found' });
    res.json({ message: 'Order deleted successfully' });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Failed to delete order' });
  }
});

// Start Server
app.listen(PORT, () => {
  console.log(`Server running on port ${PORT}`);
});
