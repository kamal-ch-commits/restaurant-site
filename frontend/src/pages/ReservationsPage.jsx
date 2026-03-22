import { useEffect, useState } from 'react';
import api from '../services/api';
import SectionCard from '../components/SectionCard';
import { useAuth } from '../context/AuthContext';

export default function ReservationsPage() {
  const { can } = useAuth();
  const [reservations, setReservations] = useState([]);
  const [tables, setTables] = useState([]);
  const [form, setForm] = useState({
    client: { full_name: '', phone: '', email: '', notes: '' },
    restaurant_table_id: '',
    guest_count: 2,
    reserved_from: '',
    reserved_until: '',
    status: 'pending',
    notes: '',
  });

  const load = async () => {
    const [reservationsResponse, tablesResponse] = await Promise.all([api.get('/reservations'), api.get('/tables')]);
    setReservations(reservationsResponse.data.data);
    setTables(tablesResponse.data.data);
  };

  useEffect(() => {
    load();
  }, []);

  const handleSubmit = async (event) => {
    event.preventDefault();
    await api.post('/reservations', form);
    setForm({
      client: { full_name: '', phone: '', email: '', notes: '' },
      restaurant_table_id: '',
      guest_count: 2,
      reserved_from: '',
      reserved_until: '',
      status: 'pending',
      notes: '',
    });
    load();
  };

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Reservations</h1>
          <p>Planification des clients avec controle des conflits de table.</p>
        </div>
      </header>

      {can('reservations.manage') ? (
        <SectionCard title="Nouvelle reservation">
          <form className="form-grid" onSubmit={handleSubmit}>
            <label>Client<input value={form.client.full_name} onChange={(e) => setForm((p) => ({ ...p, client: { ...p.client, full_name: e.target.value } }))} required /></label>
            <label>Telephone<input value={form.client.phone} onChange={(e) => setForm((p) => ({ ...p, client: { ...p.client, phone: e.target.value } }))} /></label>
            <label>Email<input value={form.client.email} onChange={(e) => setForm((p) => ({ ...p, client: { ...p.client, email: e.target.value } }))} type="email" /></label>
            <label>Table
              <select value={form.restaurant_table_id} onChange={(e) => setForm((p) => ({ ...p, restaurant_table_id: e.target.value }))} required>
                <option value="">Choisir</option>
                {tables.map((table) => <option key={table.id} value={table.id}>{table.number} ({table.capacity})</option>)}
              </select>
            </label>
            <label>Personnes<input value={form.guest_count} onChange={(e) => setForm((p) => ({ ...p, guest_count: Number(e.target.value) }))} type="number" min="1" required /></label>
            <label>Debut<input value={form.reserved_from} onChange={(e) => setForm((p) => ({ ...p, reserved_from: e.target.value }))} type="datetime-local" required /></label>
            <label>Fin<input value={form.reserved_until} onChange={(e) => setForm((p) => ({ ...p, reserved_until: e.target.value }))} type="datetime-local" required /></label>
            <label>Statut
              <select value={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.value }))}>
                <option value="pending">En attente</option>
                <option value="confirmed">Confirmee</option>
              </select>
            </label>
            <button type="submit" className="primary-button">Enregistrer</button>
          </form>
        </SectionCard>
      ) : null}

      <SectionCard title="Liste des reservations">
        <table className="data-table">
          <thead>
            <tr>
              <th>Client</th>
              <th>Table</th>
              <th>Debut</th>
              <th>Fin</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            {reservations.map((reservation) => (
              <tr key={reservation.id}>
                <td>{reservation.client?.full_name}</td>
                <td>{reservation.table?.number}</td>
                <td>{new Date(reservation.reserved_from).toLocaleString()}</td>
                <td>{new Date(reservation.reserved_until).toLocaleString()}</td>
                <td><span className="badge">{reservation.status}</span></td>
              </tr>
            ))}
          </tbody>
        </table>
      </SectionCard>
    </div>
  );
}
