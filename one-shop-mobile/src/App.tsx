import { Route, Routes } from 'react-router-dom';
import Shell from './components/Shell';
import AppBootSplash from './components/AppBootSplash';
import HomePage from './pages/HomePage';
import CatalogPage from './pages/CatalogPage';
import ProductDetailPage from './pages/ProductDetailPage';
import CartPage from './pages/CartPage';
import AccountPage from './pages/AccountPage';
import ComparePage from './pages/ComparePage';
import CheckoutPage from './pages/CheckoutPage';

export default function App() {
  return (
    <AppBootSplash>
    <Shell>
      <Routes>
        <Route path="/" element={<HomePage />} />
        <Route path="/katalog" element={<CatalogPage />} />
        <Route path="/produkti/:id" element={<ProductDetailPage />} />
        <Route path="/shporta" element={<CartPage />} />
        <Route path="/checkout" element={<CheckoutPage />} />
        <Route path="/llogaria" element={<AccountPage />} />
        <Route path="/krahaso/:id" element={<ComparePage />} />
        <Route path="*" element={<HomePage />} />
      </Routes>
    </Shell>
    </AppBootSplash>
  );
}
