import { useEffect, useState } from 'react';
import api from '../services/api';
import SectionCard from '../components/SectionCard';

export default function UsersPage() {
  const [users, setUsers] = useState([]);
  const [roles, setRoles] = useState([]);
  const [form, setForm] = useState({
    name: '',
    email: '',
    phone: '',
    role_id: '',
    password: '',
    is_active: true,
  });

  const load = async () => {
    const [usersResponse, rolesResponse] = await Promise.all([api.get('/users'), api.get('/roles')]);
    setUsers(usersResponse.data.data);
    setRoles(rolesResponse.data.data);
  };

  useEffect(() => {
    load();
  }, []);

  const handleSubmit = async (event) => {
    event.preventDefault();
    await api.post('/users', form);
    setForm({ name: '', email: '', phone: '', role_id: '', password: '', is_active: true });
    load();
  };

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Utilisateurs</h1>
          <p>Gestion des comptes, roles et activations.</p>
        </div>
      </header>

      <SectionCard title="Ajouter un utilisateur">
        <form className="form-grid" onSubmit={handleSubmit}>
          <label>Nom<input value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} required /></label>
          <label>Email<input value={form.email} onChange={(e) => setForm((p) => ({ ...p, email: e.target.value }))} type="email" required /></label>
          <label>Telephone<input value={form.phone} onChange={(e) => setForm((p) => ({ ...p, phone: e.target.value }))} /></label>
          <label>Role
            <select value={form.role_id} onChange={(e) => setForm((p) => ({ ...p, role_id: e.target.value }))} required>
              <option value="">Choisir</option>
              {roles.map((role) => <option key={role.id} value={role.id}>{role.label}</option>)}
            </select>
          </label>
          <label>Mot de passe<input value={form.password} onChange={(e) => setForm((p) => ({ ...p, password: e.target.value }))} type="password" required /></label>
          <label>Statut
            <select value={String(form.is_active)} onChange={(e) => setForm((p) => ({ ...p, is_active: e.target.value === 'true' }))}>
              <option value="true">Actif</option>
              <option value="false">Inactif</option>
            </select>
          </label>
          <button type="submit" className="primary-button">Ajouter</button>
        </form>
      </SectionCard>

      <SectionCard title="Liste des utilisateurs">
        <table className="data-table">
          <thead>
            <tr>
              <th>Nom</th>
              <th>Email</th>
              <th>Role</th>
              <th>Etat</th>
            </tr>
          </thead>
          <tbody>
            {users.map((user) => (
              <tr key={user.id}>
                <td>{user.name}</td>
                <td>{user.email}</td>
                <td>{user.role?.label}</td>
                <td><span className={`badge ${user.is_active ? 'success' : 'danger'}`}>{user.is_active ? 'Actif' : 'Inactif'}</span></td>
              </tr>
            ))}
          </tbody>
        </table>
      </SectionCard>
    </div>
  );
}
