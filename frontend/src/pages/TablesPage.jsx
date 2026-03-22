import { useEffect, useState } from 'react';
import api from '../services/api';
import SectionCard from '../components/SectionCard';
import { useAuth } from '../context/AuthContext';

export default function TablesPage() {
  const { can } = useAuth();
  const [tables, setTables] = useState([]);
  const [form, setForm] = useState({ number: '', capacity: 2, status: 'free', location: '' });

  const load = async () => {
    const { data } = await api.get('/tables');
    setTables(data.data);
  };

  useEffect(() => {
    load();
  }, []);

  const handleSubmit = async (event) => {
    event.preventDefault();
    await api.post('/tables', form);
    setForm({ number: '', capacity: 2, status: 'free', location: '' });
    load();
  };

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Tables</h1>
          <p>Capacite, emplacement et statut de la salle.</p>
        </div>
      </header>

      {can('tables.manage') ? (
        <SectionCard title="Ajouter une table">
          <form className="form-grid" onSubmit={handleSubmit}>
            <label>Numero<input value={form.number} onChange={(e) => setForm((p) => ({ ...p, number: e.target.value }))} required /></label>
            <label>Capacite<input value={form.capacity} onChange={(e) => setForm((p) => ({ ...p, capacity: Number(e.target.value) }))} type="number" min="1" required /></label>
            <label>Statut
              <select value={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.value }))}>
                <option value="free">Libre</option>
                <option value="reserved">Reservee</option>
                <option value="occupied">Occupee</option>
                <option value="cleaning">Nettoyage</option>
              </select>
            </label>
            <label>Zone<input value={form.location} onChange={(e) => setForm((p) => ({ ...p, location: e.target.value }))} /></label>
            <button type="submit" className="primary-button">Ajouter</button>
          </form>
        </SectionCard>
      ) : null}

      <SectionCard title="Etat des tables">
        <table className="data-table">
          <thead>
            <tr>
              <th>Numero</th>
              <th>Capacite</th>
              <th>Zone</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            {tables.map((table) => (
              <tr key={table.id}>
                <td>{table.number}</td>
                <td>{table.capacity}</td>
                <td>{table.location}</td>
                <td><span className="badge">{table.status}</span></td>
              </tr>
            ))}
          </tbody>
        </table>
      </SectionCard>
    </div>
  );
}
