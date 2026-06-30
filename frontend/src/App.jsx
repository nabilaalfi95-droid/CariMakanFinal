import { BrowserRouter as Router, Routes, Route, Link } from 'react-router-dom';
import Home from './pages/Home';
import CakeList from './pages/CakeList';
import OrderForm from './pages/OrderForm';
import AdminLayout from './pages/admin/AdminLayout';
import AdminCakes from './pages/admin/AdminCakes';
import AdminOrders from './pages/admin/AdminOrders';

function App() {
  return (
    <Router>
      <Routes>
        {/* Public Routes */}
        <Route path="/" element={<Home />} />
        <Route path="/cakes" element={<CakeList />} />
        <Route path="/order" element={<OrderForm />} />
        <Route path="/order/:cakeId" element={<OrderForm />} />
        
        {/* Admin Routes */}
        <Route path="/admin" element={<AdminLayout />}>
          <Route index element={<AdminCakes />} />
          <Route path="cakes" element={<AdminCakes />} />
          <Route path="orders" element={<AdminOrders />} />
        </Route>
      </Routes>
    </Router>
  );
}

export default App;
