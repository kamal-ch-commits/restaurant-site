import { Navigate, Route, Routes } from 'react-router-dom';
import { useAuth } from './context/AuthContext';
import ProtectedRoute from './components/ProtectedRoute';
import AppLayout from './layouts/AppLayout';
import LoginPage from './pages/LoginPage';
import DashboardPage from './pages/DashboardPage';
import UsersPage from './pages/UsersPage';
import TablesPage from './pages/TablesPage';
import ReservationsPage from './pages/ReservationsPage';
import MenuPage from './pages/MenuPage';
import OrdersPage from './pages/OrdersPage';
import KitchenPage from './pages/KitchenPage';
import PaymentsPage from './pages/PaymentsPage';
import StockPage from './pages/StockPage';

export default function App() {
  const { token } = useAuth();

  return (
    <Routes>
      <Route path="/login" element={token ? <Navigate to="/" replace /> : <LoginPage />} />

      <Route
        path="/"
        element={(
          <ProtectedRoute>
            <AppLayout />
          </ProtectedRoute>
        )}
      >
        <Route index element={<ProtectedRoute permission="dashboard.view"><DashboardPage /></ProtectedRoute>} />
        <Route path="users" element={<ProtectedRoute permission="users.manage"><UsersPage /></ProtectedRoute>} />
        <Route path="tables" element={<ProtectedRoute permission="tables.view"><TablesPage /></ProtectedRoute>} />
        <Route path="reservations" element={<ProtectedRoute permission="reservations.view"><ReservationsPage /></ProtectedRoute>} />
        <Route path="menu" element={<ProtectedRoute permission="menu.view"><MenuPage /></ProtectedRoute>} />
        <Route path="orders" element={<ProtectedRoute permission="orders.manage"><OrdersPage /></ProtectedRoute>} />
        <Route path="kitchen" element={<ProtectedRoute permission="kitchen.manage"><KitchenPage /></ProtectedRoute>} />
        <Route path="payments" element={<ProtectedRoute permission="payments.manage"><PaymentsPage /></ProtectedRoute>} />
        <Route path="stock" element={<ProtectedRoute permission="stock.manage"><StockPage /></ProtectedRoute>} />
      </Route>
    </Routes>
  );
}
