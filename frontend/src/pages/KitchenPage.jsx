import { useEffect, useState } from 'react';
import api from '../services/api';
import SectionCard from '../components/SectionCard';

const nextStatus = {
  pending: 'in_preparation',
  in_preparation: 'ready',
  ready: 'served',
};

export default function KitchenPage() {
  const [orders, setOrders] = useState([]);

  const load = async () => {
    const { data } = await api.get('/kitchen/orders');
    setOrders(data.data);
  };

  useEffect(() => {
    load();
  }, []);

  const advance = async (order) => {
    await api.patch(`/kitchen/orders/${order.id}/status`, { status: nextStatus[order.status] });
    load();
  };

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Cuisine</h1>
          <p>Pilotage des commandes recues et de leur avancement.</p>
        </div>
      </header>

      <SectionCard title="File cuisine">
        <table className="data-table">
          <thead>
            <tr>
              <th>Commande</th>
              <th>Table</th>
              <th>Statut</th>
              <th>Plats</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            {orders.map((order) => (
              <tr key={order.id}>
                <td>#{order.id}</td>
                <td>{order.table?.number}</td>
                <td><span className="badge">{order.status}</span></td>
                <td>{(order.items ?? []).map((item) => `${item.menu_item?.name ?? item.menuItem?.name} x${item.quantity}`).join(', ')}</td>
                <td>
                  {nextStatus[order.status] ? (
                    <button type="button" className="secondary-button" onClick={() => advance(order)}>
                      Passer a {nextStatus[order.status]}
                    </button>
                  ) : 'Terminee'}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </SectionCard>
    </div>
  );
}
