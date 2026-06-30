import { useState, useEffect } from 'react';
import axios from 'axios';

export default function AdminCakes() {
  const [cakes, setCakes] = useState([]);
  const [isEditing, setIsEditing] = useState(false);
  const [formData, setFormData] = useState({
    id_cake: null,
    nama_cake: '',
    kategori: '',
    harga: '',
    stok: '',
    deskripsi: '',
    gambar: ''
  });

  const fetchCakes = () => {
    axios.get('http://localhost:5000/api/cakes')
      .then(res => setCakes(res.data))
      .catch(err => console.error(err));
  };

  useEffect(() => {
    fetchCakes();
  }, []);

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      if (isEditing) {
        await axios.put(`http://localhost:5000/api/cakes/${formData.id_cake}`, formData);
      } else {
        await axios.post('http://localhost:5000/api/cakes', formData);
      }
      fetchCakes();
      handleCancel();
    } catch (err) {
      console.error(err);
      alert('Error saving cake');
    }
  };

  const handleEdit = (cake) => {
    setFormData(cake);
    setIsEditing(true);
  };

  const handleDelete = async (id) => {
    if (window.confirm('Yakin ingin menghapus cake ini?')) {
      try {
        await axios.delete(`http://localhost:5000/api/cakes/${id}`);
        fetchCakes();
      } catch (err) {
        console.error(err);
        alert('Error deleting cake');
      }
    }
  };

  const handleCancel = () => {
    setIsEditing(false);
    setFormData({
      id_cake: null,
      nama_cake: '',
      kategori: '',
      harga: '',
      stok: '',
      deskripsi: '',
      gambar: ''
    });
  };

  return (
    <div>
      <h2 className="mb-4">Manajemen Data Cake</h2>

      <div className="form-container" style={{ margin: '0 0 2rem 0', maxWidth: '100%' }}>
        <h3 style={{ marginBottom: '1rem', color: 'var(--accent)' }}>
          {isEditing ? 'Edit Cake' : 'Tambah Cake Baru'}
        </h3>
        <form onSubmit={handleSubmit} style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '1rem' }}>
          <div className="form-group">
            <label>Nama Cake</label>
            <input type="text" name="nama_cake" className="form-control" required value={formData.nama_cake} onChange={handleChange} />
          </div>
          <div className="form-group">
            <label>Kategori</label>
            <input type="text" name="kategori" className="form-control" required value={formData.kategori} onChange={handleChange} />
          </div>
          <div className="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" className="form-control" required value={formData.harga} onChange={handleChange} />
          </div>
          <div className="form-group">
            <label>Stok</label>
            <input type="number" name="stok" className="form-control" required value={formData.stok} onChange={handleChange} />
          </div>
          <div className="form-group" style={{ gridColumn: '1 / -1' }}>
            <label>Deskripsi</label>
            <textarea name="deskripsi" className="form-control" required value={formData.deskripsi} onChange={handleChange}></textarea>
          </div>
          <div className="form-group" style={{ gridColumn: '1 / -1' }}>
            <label>URL Gambar (Opsional)</label>
            <input type="text" name="gambar" className="form-control" value={formData.gambar || ''} onChange={handleChange} />
          </div>
          <div style={{ gridColumn: '1 / -1', display: 'flex', gap: '1rem' }}>
            <button type="submit" className="btn btn-primary">{isEditing ? 'Update Cake' : 'Simpan Cake'}</button>
            {isEditing && <button type="button" className="btn btn-danger" onClick={handleCancel}>Batal</button>}
          </div>
        </form>
      </div>

      <div className="admin-table-container">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Cake</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {cakes.map(cake => (
              <tr key={cake.id_cake}>
                <td>{cake.id_cake}</td>
                <td>{cake.nama_cake}</td>
                <td>{cake.kategori}</td>
                <td>Rp {Number(cake.harga).toLocaleString('id-ID')}</td>
                <td>{cake.stok}</td>
                <td>
                  <button className="btn btn-primary" style={{ padding: '0.25rem 0.75rem', marginRight: '0.5rem', fontSize: '0.875rem' }} onClick={() => handleEdit(cake)}>Edit</button>
                  <button className="btn btn-danger" style={{ padding: '0.25rem 0.75rem', fontSize: '0.875rem' }} onClick={() => handleDelete(cake.id_cake)}>Hapus</button>
                </td>
              </tr>
            ))}
            {cakes.length === 0 && (
              <tr>
                <td colSpan="6" className="text-center">Belum ada data cake</td>
              </tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}
