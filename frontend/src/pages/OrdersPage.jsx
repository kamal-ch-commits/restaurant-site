import { useEffect, useState } from 'react';
import api from '../services/api';
import SectionCard from '../components/SectionCard';

export default function OrdersPage() {
  const [orders, setOrders] = useState([]);
  const [tables, setTables] = useState([]);
  const [menuItems, setMenuItems] = useState([]);
  const [form, setForm] = useState({
    restaurant_table_id: '',
    reservation_id: '',
    tax_rate: 0.1,
    items: [{ menu_item_id: '', quantity: 1, notes: '' }],
  });

  const load = async () => {
    const [ordersResponse, tablesResponse, menuResponse] = await Promise.all([
      api.get('/orders'),
      api.get('/tables'),
      api.get('/menu-items'),
    ]);

    setOrders(ordersResponse.data.data);
    setTables(tablesResponse.data.data);
    setMenuItems(menuResponse.data.data);
  };

  useEffect(() => {
    load();
  }, []);

  const updateItem = (index, key, value) => {
    setForm((prev) => ({
      ...prev,
      items: prev.items.map((item, itemIndex) => (
        itemIndex === index ? { ...item, [key]: value } : item
      )),
    }));
  };

  const addItemLine = () => {
    setForm((prev) => ({ ...prev, items: [...prev.items, { menu_item_id: '', quantity: 1, notes: '' }] }));
  };

  const handleSubmit = async (event) => {
    event.preventDefault();
    await api.post('/orders', form);
    setForm({ restaurant_table_id: '', reservation_id: '', tax_rate: 0.1, items: [{ menu_item_id: '', quantity: 1, notes: '' }] });
    load();
  };

  const submitOrder = async (orderId) => {
    await api.post(`/orders/${orderId}/submit`);
    load();
  };

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Commandes</h1>
          <p>Prise de commande en salle et envoi vers la cuisine.</p>
        </div>
      </header>

      <SectionCard title="Nouvelle commande" actions={<button type="button" className="secondary-button" onClick={addItemLine}>Ajouter une ligne</button>}>
        <form className="stack" onSubmit={handleSubmit}>
          <div className="form-grid">
            <label>Table
              <select value={form.restaurant_table_id} onChange={(e) => setForm((p) => ({ ...p, restaurant_table_id: e.target.value }))} required>
                <option value="">Choisir</option>
                {tables.map((table) => <option key={table.id} value={table.id}>{table.number}</option>)}
              </select>
            </label>
            <label>Taux taxe
              <input type="number" step="0.01" value={form.tax_rate} onChange={(e) => setForm((p) => ({ ...p, tax_rate: Number(e.target.value) }))} />
            </label>
          </div>

          {form.items.map((item, index) => (
            <div key={index} className="form-grid">
              <label>Plat
                <select value={item.menu_item_id} onChange={(e) => updateItem(index, 'menu_item_id', e.target.value)} required>
                  <option value="">Choisir</option>
                  {menuItems.map((menuItem) => <option key={menuItem.id} value={menuItem.id}>{menuItem.name}</option>)}
                </select>
              </label>
              <label>Quantite<input type="number" min="1" value={item.quantity} onChange={(e) => updateItem(index, 'quantity', Number(e.target.value))} required /></label>
              <label>Notes<input value={item.notes} onChange={(e) => updateItem(index, 'notes', e.target.value)} /></label>
            </div>
          ))}

          <button type="submit" className="primary-button">Creer la commande</button>
        </form>
      </SectionCard>

      <SectionCard title="Liste des commandes">
        <table className="data-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Table</th>
              <th>Statut</th>
              <th>Total</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            {orders.map((order) => (
              <tr key={order.id}>
                <td>#{order.id}</td>
                <td>{order.table?.number}</td>
                <td><span className="badge">{order.status}</span></td>
                <td>{order.total}</td>
                <td>
                  {order.status === 'draft' ? (
                    <button type="button" className="secondary-button" onClick={() => submitOrder(order.id)}>
                      Envoyer cuisine
                    </button>
                  ) : 'Suivi en cours'}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </SectionCard>
    </div>
  );
}
