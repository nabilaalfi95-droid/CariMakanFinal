import { Outlet, Link } from 'react-router-dom';

export default function AdminLayout() {
  return (
    <div style={{ display: 'flex', minHeight: '100vh', background: 'var(--bg-color)' }}>
      {/* Sidebar */}
      <aside style={{ width: '250px', background: 'var(--card-bg)', borderRight: '1px solid var(--border-color)', padding: '2rem' }}>
        <h2 style={{ color: 'var(--accent)', marginBottom: '2rem', fontSize: '1.5rem' }}>Admin Panel</h2>
        <ul style={{ listStyle: 'none', display: 'flex', flexDirection: 'column', gap: '1rem' }}>
          <li><Link to="/admin/cakes" style={{ display: 'block', padding: '0.75rem 1rem', borderRadius: '8px', background: 'rgba(59, 130, 246, 0.1)', color: 'var(--text-main)', fontWeight: '500' }}>Manajemen Cake</Link></li>
          <li><Link to="/admin/orders" style={{ display: 'block', padding: '0.75rem 1rem', borderRadius: '8px', background: 'rgba(59, 130, 246, 0.1)', color: 'var(--text-main)', fontWeight: '500' }}>Manajemen Pesanan</Link></li>
          <li style={{ marginTop: 'auto', paddingTop: '2rem' }}><Link to="/" style={{ color: 'var(--text-muted)' }}>&larr; Kembali ke Web</Link></li>
        </ul>
      </aside>

      {/* Main Content */}
      <main style={{ flex: 1, padding: '2rem 5%', overflowY: 'auto' }}>
        <Outlet />
      </main>
    </div>
  );
}
