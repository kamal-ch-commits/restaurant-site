import { useEffect, useState } from 'react';
import api from '../services/api';
import SectionCard from '../components/SectionCard';

export default function PaymentsPage() {
  const [payments, setPayments] = useState([]);
  const [orders, setOrders] = useState([]);
  const [form, setForm] = useState({ order_id: '', method: 'cash', amount: '', reference: '' });

  const load = async () => {
    const [paymentsResponse, ordersResponse] = await Promise.all([api.get('/payments'), api.get('/orders')]);
    setPayments(paymentsResponse.data);
    setOrders((ordersResponse.data.data ?? []).filter((order) => !order.payment));
  };

  useEffect(() => {
    load();
  }, []);

  const handleOrderChange = (orderId) => {
    const selected = orders.find((order) => String(order.id) === orderId);
    setForm((prev) => ({
      ...prev,
      order_id: orderId,
      amount: selected?.total ?? '',
    }));
  };

  const handleSubmit = async (event) => {
    event.preventDefault();
    await api.post(`/orders/${form.order_id}/payments`, {
      method: form.method,
      amount: form.amount,
      reference: form.reference,
    });
    setForm({ order_id: '', method: 'cash', amount: '', reference: '' });
    load();
  };

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Paiements</h1>
          <p>Encaissement des commandes et verrouillage apres reglement.</p>
        </div>
      </header>

      <SectionCard title="Encaisser une commande">
        <form className="form-grid" onSubmit={handleSubmit}>
          <label>Commande
            <select value={form.order_id} onChange={(e) => handleOrderChange(e.target.value)} required>
              <option value="">Choisir</option>
              {orders.map((order) => <option key={order.id} value={order.id}>#{order.id} - {order.table?.number} - {order.total}</option>)}
            </select>
          </label>
          <label>Methode
            <select value={form.method} onChange={(e) => setForm((p) => ({ ...p, method: e.target.value }))}>
              <option value="cash">Cash</option>
              <option value="card">Carte</option>
              <option value="transfer">Virement</option>
            </select>
          </label>
          <label>Montant<input type="number" step="0.01" value={form.amount} onChange={(e) => setForm((p) => ({ ...p, amount: e.target.value }))} required /></label>
          <label>Reference<input value={form.reference} onChange={(e) => setForm((p) => ({ ...p, reference: e.target.value }))} /></label>
          <button type="submit" className="primary-button">Valider paiement</button>
        </form>
      </SectionCard>

      <SectionCard title="Historique des paiements">
        <table className="data-table">
          <thead>
            <tr>
              <th>Commande</th>
              <th>Montant</th>
              <th>Methode</th>
              <th>Encaisse par</th>
            </tr>
          </thead>
          <tbody>
            {payments.map((payment) => (
              <tr key={payment.id}>
                <td>#{payment.order?.id}</td>
                <td>{payment.amount}</td>
                <td>{payment.method}</td>
                <td>{payment.cashier?.name}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </SectionCard>
    </div>
  );
}
