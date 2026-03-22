import { useEffect, useState } from 'react';
import api from '../services/api';
import SectionCard from '../components/SectionCard';

export default function StockPage() {
  const [ingredients, setIngredients] = useState([]);
  const [form, setForm] = useState({
    name: '',
    unit: 'g',
    current_quantity: '',
    minimum_quantity: '',
    is_active: true,
  });
  const [adjustments, setAdjustments] = useState({});

  const load = async () => {
    const { data } = await api.get('/ingredients');
    setIngredients(data.data);
  };

  useEffect(() => {
    load();
  }, []);

  const handleSubmit = async (event) => {
    event.preventDefault();
    await api.post('/ingredients', form);
    setForm({ name: '', unit: 'g', current_quantity: '', minimum_quantity: '', is_active: true });
    load();
  };

  const applyAdjustment = async (ingredientId) => {
    const adjustment = adjustments[ingredientId];

    if (!adjustment?.quantity) {
      return;
    }

    await api.post(`/ingredients/${ingredientId}/adjust`, adjustment);
    setAdjustments((prev) => ({ ...prev, [ingredientId]: { type: 'in', quantity: '', reason: '' } }));
    load();
  };

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Stock</h1>
          <p>Ingredients, seuils mini et ajustements manuels.</p>
        </div>
      </header>

      <SectionCard title="Ajouter un ingredient">
        <form className="form-grid" onSubmit={handleSubmit}>
          <label>Nom<input value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} required /></label>
          <label>Unite<input value={form.unit} onChange={(e) => setForm((p) => ({ ...p, unit: e.target.value }))} required /></label>
          <label>Quantite actuelle<input type="number" step="0.01" value={form.current_quantity} onChange={(e) => setForm((p) => ({ ...p, current_quantity: e.target.value }))} required /></label>
          <label>Seuil minimum<input type="number" step="0.01" value={form.minimum_quantity} onChange={(e) => setForm((p) => ({ ...p, minimum_quantity: e.target.value }))} required /></label>
          <button type="submit" className="primary-button">Ajouter</button>
        </form>
      </SectionCard>

      <SectionCard title="Etat des ingredients">
        <table className="data-table">
          <thead>
            <tr>
              <th>Ingredient</th>
              <th>Quantite</th>
              <th>Seuil</th>
              <th>Alerte</th>
              <th>Ajustement</th>
            </tr>
          </thead>
          <tbody>
            {ingredients.map((ingredient) => (
              <tr key={ingredient.id}>
                <td>{ingredient.name}</td>
                <td>{ingredient.current_quantity} {ingredient.unit}</td>
                <td>{ingredient.minimum_quantity} {ingredient.unit}</td>
                <td><span className={`badge ${ingredient.is_low ? 'danger' : 'success'}`}>{ingredient.is_low ? 'Faible' : 'OK'}</span></td>
                <td>
                  <div className="split">
                    <select
                      value={adjustments[ingredient.id]?.type ?? 'in'}
                      onChange={(e) => setAdjustments((prev) => ({ ...prev, [ingredient.id]: { ...(prev[ingredient.id] ?? {}), type: e.target.value } }))}
                    >
                      <option value="in">Entree</option>
                      <option value="adjustment">Ajustement</option>
                    </select>
                    <input
                      type="number"
                      step="0.01"
                      placeholder="Quantite"
                      value={adjustments[ingredient.id]?.quantity ?? ''}
                      onChange={(e) => setAdjustments((prev) => ({ ...prev, [ingredient.id]: { ...(prev[ingredient.id] ?? {}), quantity: e.target.value } }))}
                    />
                    <button type="button" className="secondary-button" onClick={() => applyAdjustment(ingredient.id)}>
                      Appliquer
                    </button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </SectionCard>
    </div>
  );
}
