import { NavLink, Outlet } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

const navigation = [
  { to: '/', label: 'Dashboard', permission: 'dashboard.view' },
  { to: '/users', label: 'Utilisateurs', permission: 'users.manage' },
  { to: '/tables', label: 'Tables', permission: 'tables.view' },
  { to: '/reservations', label: 'Reservations', permission: 'reservations.view' },
  { to: '/menu', label: 'Menu', permission: 'menu.view' },
  { to: '/orders', label: 'Commandes', permission: 'orders.manage' },
  { to: '/kitchen', label: 'Cuisine', permission: 'kitchen.manage' },
  { to: '/payments', label: 'Paiements', permission: 'payments.manage' },
  { to: '/stock', label: 'Stock', permission: 'stock.manage' },
];

export default function AppLayout() {
  const { user, logout, can } = useAuth();
  const items = navigation.filter((item) => can(item.permission) || can(item.permission.replace('.view', '.manage')));

  return (
    <div className="app-shell">
      <aside className="sidebar">
        <div>
          <p className="sidebar__eyebrow">Restaurant Platform</p>
          <h1 className="sidebar__title">Gestion centralisee</h1>
        </div>

        <nav className="sidebar__nav">
          {items.map((item) => (
            <NavLink
              key={item.to}
              to={item.to}
              end={item.to === '/'}
              className={({ isActive }) => `nav-link ${isActive ? 'nav-link--active' : ''}`}
            >
              {item.label}
            </NavLink>
          ))}
        </nav>

        <div className="sidebar__footer">
          <p className="sidebar__user">{user?.name}</p>
          <p className="sidebar__role">{user?.role?.label}</p>
          <button type="button" className="secondary-button full-width" onClick={logout}>
            Deconnexion
          </button>
        </div>
      </aside>

      <main className="content">
        <Outlet />
      </main>
    </div>
  );
}
