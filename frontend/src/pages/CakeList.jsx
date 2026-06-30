import { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import axios from 'axios';

export default function CakeList() {
  const [cakes, setCakes] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    axios.get('http://localhost:5000/api/cakes')
      .then(res => {
        setCakes(res.data);
        setLoading(false);
      })
      .catch(err => {
        console.error(err);
        setLoading(false);
      });
  }, []);

  return (
    <>
      <header>
        <nav className="navbar">
          <div className="logo">Anti-Gravity Cake</div>
          <ul className="nav-links">
            <li><Link to="/">Home</Link></li>
            <li><Link to="/cakes" className="active">Daftar Cake</Link></li>
            <li><Link to="/order">Pesan Sekarang</Link></li>
            <li><Link to="/admin">Admin Panel</Link></li>
          </ul>
        </nav>
      </header>

      <div className="container">
        <h2 className="section-title text-center">Koleksi Anti-Gravity Cake</h2>
        
        {loading ? (
          <div className="text-center mt-4">Loading cakes...</div>
        ) : (
          <div className="cake-grid">
            {cakes.length > 0 ? (
              cakes.map(cake => (
                <div className="cake-card" key={cake.id_cake}>
                  <div className="cake-img-container">
                    <img src={cake.gambar && cake.gambar !== '' && cake.gambar.startsWith('http') ? cake.gambar : 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=600&auto=format&fit=crop'} alt={cake.nama_cake} />
                  </div>
                  <div className="cake-info">
                    <h3>{cake.nama_cake}</h3>
                    <div className="cake-price">Rp {Number(cake.harga).toLocaleString('id-ID')}</div>
                    <p className="cake-desc" style={{ color: 'var(--text-muted)', marginBottom: '1rem' }}>{cake.deskripsi}</p>
                    <p style={{ fontSize: '0.85rem', color: '#888', marginBottom: '1rem' }}>
                      Kategori: {cake.kategori} | Stok: {cake.stok}
                    </p>
                    <Link to={`/order/${cake.id_cake}`} className="btn btn-primary" style={{ display: 'block', textAlign: 'center' }}>
                      Pesan Sekarang
                    </Link>
                  </div>
                </div>
              ))
            ) : (
              <p className="text-center" style={{ width: '100%', gridColumn: '1 / -1' }}>Belum ada produk cake.</p>
            )}
          </div>
        )}
      </div>

      <footer>
        <p>&copy; 2023 Anti-Gravity Cake Online. Tugas Basis Data dan Pemrograman Web.</p>
      </footer>
    </>
  );
}
