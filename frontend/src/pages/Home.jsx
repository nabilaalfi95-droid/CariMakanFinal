import { Link } from 'react-router-dom';

export default function Home() {
  return (
    <>
      <header>
        <nav className="navbar">
          <div className="logo">Anti-Gravity Cake</div>
          <ul className="nav-links">
            <li><Link to="/" className="active">Home</Link></li>
            <li><Link to="/cakes">Daftar Cake</Link></li>
            <li><Link to="/order">Pesan Sekarang</Link></li>
            <li><Link to="/admin">Admin Panel</Link></li>
          </ul>
        </nav>
      </header>

      <section className="hero">
        <div className="hero-content">
          <h1>Keajaiban dalam Setiap Gigitan</h1>
          <p>Selamat datang di Anti-Gravity Cake Online. Kami menyajikan kue dengan desain melayang yang memukau dan rasa yang tak terlupakan. Cocok untuk semua momen spesial Anda.</p>
          <Link to="/cakes" className="btn btn-primary">Lihat Koleksi Kami</Link>
        </div>
      </section>

      <section className="container" id="tentang-kami">
        <h2 className="section-title text-center">Tentang Kami</h2>
        <div style={{ textAlign: 'center', maxWidth: '800px', margin: '0 auto', background: 'var(--card-bg)', padding: '2rem', borderRadius: 'var(--radius)', boxShadow: 'var(--shadow)' }}>
          <p style={{ marginBottom: '1.5rem', color: 'var(--text-muted)' }}>
            Toko Anti-Gravity Cake didirikan dengan semangat untuk memberikan kejutan pada setiap perayaan. 
            Kami mengkhususkan diri dalam membuat kue dengan desain ilusi optik "melawan gravitasi" yang dikerjakan oleh baker profesional dengan bahan-bahan premium.
          </p>
          <h3 style={{ color: 'var(--accent)', marginBottom: '1rem' }}>Hubungi Kami</h3>
          <ul style={{ lineHeight: 2, listStyle: 'none' }}>
            <li><strong>Alamat:</strong> Jl. Manis Buatan No. 99, Jakarta Selatan</li>
            <li><strong>WhatsApp:</strong> 0812-3456-7890</li>
            <li><strong>Email:</strong> order@antigravitycake.com</li>
            <li><strong>Instagram:</strong> @antigravitycake.id</li>
          </ul>
        </div>
      </section>

      <footer>
        <p>&copy; 2023 Anti-Gravity Cake Online. Tugas Basis Data dan Pemrograman Web.</p>
      </footer>
    </>
  );
}
