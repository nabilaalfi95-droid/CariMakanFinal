import { useState, useEffect } from 'react';
import { Link, useParams, useNavigate } from 'react-router-dom';
import axios from 'axios';

export default function OrderForm() {
  const { cakeId } = useParams();
  const navigate = useNavigate();
  const [cakes, setCakes] = useState([]);
  const [message, setMessage] = useState(null);
  
  const [formData, setFormData] = useState({
    nama: '',
    no_hp: '',
    alamat: '',
    id_cake: cakeId || '',
    jumlah: 1,
    tanggal_pengambilan: '',
    catatan: ''
  });

  useEffect(() => {
    axios.get('http://localhost:5000/api/cakes')
      .then(res => setCakes(res.data))
      .catch(err => console.error(err));
  }, []);

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await axios.post('http://localhost:5000/api/orders', formData);
      setMessage({ type: 'success', text: 'Pesanan berhasil dibuat! Kami akan segera menghubungi Anda.' });
      setTimeout(() => navigate('/cakes'), 3000);
    } catch (err) {
      setMessage({ type: 'error', text: 'Gagal membuat pesanan: ' + (err.response?.data?.error || err.message) });
    }
  };

  return (
    <>
      <header>
        <nav className="navbar">
          <div className="logo">Anti-Gravity Cake</div>
          <ul className="nav-links">
            <li><Link to="/">Home</Link></li>
            <li><Link to="/cakes">Daftar Cake</Link></li>
            <li><Link to="/order" className="active">Pesan Sekarang</Link></li>
            <li><Link to="/admin">Admin Panel</Link></li>
          </ul>
        </nav>
      </header>

      <div className="container">
        <h2 className="section-title text-center">Form Pemesanan</h2>
        
        <div className="form-container">
          {message && (
            <div style={{
              color: message.type === 'success' ? '#10b981' : '#ef4444',
              background: message.type === 'success' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)',
              padding: '1rem',
              borderRadius: '8px',
              marginBottom: '1.5rem',
              border: `1px solid ${message.type === 'success' ? '#10b981' : '#ef4444'}`
            }}>
              {message.text}
            </div>
          )}
          
          <form onSubmit={handleSubmit}>
            <h3 style={{ marginBottom: '15px', color: 'var(--accent)' }}>Data Diri</h3>
            
            <div className="form-group">
              <label htmlFor="nama">Nama Lengkap</label>
              <input type="text" id="nama" name="nama" className="form-control" required value={formData.nama} onChange={handleChange} />
            </div>
            
            <div className="form-group">
              <label htmlFor="no_hp">Nomor HP (WA)</label>
              <input type="text" id="no_hp" name="no_hp" className="form-control" required value={formData.no_hp} onChange={handleChange} />
            </div>
            
            <div className="form-group">
              <label htmlFor="alamat">Alamat Pengiriman/Penagihan</label>
              <textarea id="alamat" name="alamat" className="form-control" required value={formData.alamat} onChange={handleChange}></textarea>
            </div>
            
            <h3 style={{ marginBottom: '15px', marginTop: '30px', color: 'var(--accent)' }}>Detail Pesanan</h3>
            
            <div className="form-group">
              <label htmlFor="id_cake">Pilih Cake</label>
              <select id="id_cake" name="id_cake" className="form-control" required value={formData.id_cake} onChange={handleChange}>
                <option value="">-- Pilih Cake --</option>
                {cakes.map(c => (
                  <option key={c.id_cake} value={c.id_cake}>
                    {c.nama_cake} - Rp {Number(c.harga).toLocaleString('id-ID')}
                  </option>
                ))}
              </select>
            </div>
            
            <div className="form-group">
              <label htmlFor="jumlah">Jumlah</label>
              <input type="number" id="jumlah" name="jumlah" className="form-control" min="1" required value={formData.jumlah} onChange={handleChange} />
            </div>
            
            <div className="form-group">
              <label htmlFor="tanggal_pengambilan">Tanggal Pengambilan</label>
              <input type="date" id="tanggal_pengambilan" name="tanggal_pengambilan" className="form-control" required value={formData.tanggal_pengambilan} onChange={handleChange} />
            </div>
            
            <div className="form-group">
              <label htmlFor="catatan">Catatan Desain Khusus</label>
              <textarea id="catatan" name="catatan" className="form-control" placeholder="Contoh: Tambah tulisan Happy Birthday Budi" value={formData.catatan} onChange={handleChange}></textarea>
            </div>
            
            <button type="submit" className="btn btn-primary" style={{ width: '100%', marginTop: '10px' }}>Kirim Pesanan</button>
          </form>
        </div>
      </div>

      <footer>
        <p>&copy; 2023 Anti-Gravity Cake Online. Tugas Basis Data dan Pemrograman Web.</p>
      </footer>
    </>
  );
}
