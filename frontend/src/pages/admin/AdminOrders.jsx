import { useState, useEffect } from 'react';
import axios from 'axios';

export default function AdminOrders() {
  const [orders, setOrders] = useState([]);

  const fetchOrders = () => {
    axios.get('http://localhost:5000/api/orders')
      .then(res => setOrders(res.data))
      .catch(err => console.error(err));
  };

  useEffect(() => {
    fetchOrders();
  }, []);

  const handleUpdateStatus = async (id, newStatus) => {
    try {
      await axios.put(`http://localhost:5000/api/orders/${id}`, { status_pesanan: newStatus });
      fetchOrders();
    } catch (err) {
      console.error(err);
      alert('Error updating status');
    }
  };

  const handleDelete = async (id) => {
    if (window.confirm('Yakin ingin menghapus pesanan ini?')) {
      try {
        await axios.delete(`http://localhost:5000/api/orders/${id}`);
        fetchOrders();
      } catch (err) {
        console.error(err);
        alert('Error deleting order');
      }
    }
  };

  return (
    <div>
      <h2 className="mb-4">Manajemen Pesanan</h2>

      <div className="admin-table-container">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Pelanggan</th>
              <th>Cake</th>
              <th>Jml</th>
              <th>Tgl Diambil</th>
              <th>Total Harga</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {orders.map(order => (
              <tr key={order.id_pesanan}>
                <td>{order.id_pesanan}</td>
                <td>
                  <div><strong>{order.nama_pelanggan}</strong></div>
                  <div style={{ fontSize: '0.85rem', color: 'var(--text-muted)' }}>{order.no_hp}</div>
                </td>
                <td>{order.nama_cake}</td>
                <td>{order.jumlah}</td>
                <td>{new Date(order.tanggal_pengambilan).toLocaleDateString('id-ID')}</td>
                <td>Rp {Number(order.total_harga).toLocaleString('id-ID')}</td>
                <td>
                  <select 
                    className="form-control" 
                    style={{ padding: '0.25rem', width: 'auto', background: 'var(--bg-color)' }}
                    value={order.status_pesanan}
                    onChange={(e) => handleUpdateStatus(order.id_pesanan, e.target.value)}
                  >
                    <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                  </select>
                </td>
                <td>
                  <button className="btn btn-danger" style={{ padding: '0.25rem 0.75rem', fontSize: '0.875rem' }} onClick={() => handleDelete(order.id_pesanan)}>Hapus</button>
                </td>
              </tr>
            ))}
            {orders.length === 0 && (
              <tr>
                <td colSpan="8" className="text-center">Belum ada data pesanan</td>
              </tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}
