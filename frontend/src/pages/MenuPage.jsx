import { useEffect, useState } from 'react';
import api from '../services/api';
import SectionCard from '../components/SectionCard';
import { useAuth } from '../context/AuthContext';

export default function MenuPage() {
  const { can } = useAuth();
  const [menuItems, setMenuItems] = useState([]);
  const [categories, setCategories] = useState([]);
  const [ingredients, setIngredients] = useState([]);
  const [form, setForm] = useState({
    category_id: '',
    name: '',
    description: '',
    price: '',
    is_available: true,
    ingredients: [],
  });

  const load = async () => {
    const [menuResponse, categoryResponse] = await Promise.all([
      api.get('/menu-items'),
      api.get('/categories'),
    ]);

    setMenuItems(menuResponse.data.data);
    setCategories(categoryResponse.data);

    if (can('stock.manage')) {
      const ingredientResponse = await api.get('/ingredients');
      setIngredients(ingredientResponse.data.data);
    }
  };

  useEffect(() => {
    load();
  }, [can]);

  const handleIngredientChange = (ingredientId, quantity) => {
    setForm((prev) => {
      const next = prev.ingredients.filter((item) => item.ingredient_id !== ingredientId);

      if (quantity > 0) {
        next.push({ ingredient_id: ingredientId, quantity });
      }

      return { ...prev, ingredients: next };
    });
  };

  const handleSubmit = async (event) => {
    event.preventDefault();
    await api.post('/menu-items', form);
    setForm({ category_id: '', name: '', description: '', price: '', is_available: true, ingredients: [] });
    load();
  };

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Menu</h1>
          <p>Catalogue des plats, categories et recettes ingredients.</p>
        </div>
      </header>

      {can('menu.manage') ? (
        <SectionCard title="Ajouter un plat">
          <form className="form-grid" onSubmit={handleSubmit}>
            <label>Categorie
              <select value={form.category_id} onChange={(e) => setForm((p) => ({ ...p, category_id: e.target.value }))} required>
                <option value="">Choisir</option>
                {categories.map((category) => <option key={category.id} value={category.id}>{category.name}</option>)}
              </select>
            </label>
            <label>Nom<input value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} required /></label>
            <label>Prix<input value={form.price} onChange={(e) => setForm((p) => ({ ...p, price: e.target.value }))} type="number" step="0.01" required /></label>
            <label>Disponibilite
              <select value={String(form.is_available)} onChange={(e) => setForm((p) => ({ ...p, is_available: e.target.value === 'true' }))}>
                <option value="true">Disponible</option>
                <option value="false">Indisponible</option>
              </select>
            </label>
            <label style={{ gridColumn: '1 / -1' }}>Description
              <textarea value={form.description} onChange={(e) => setForm((p) => ({ ...p, description: e.target.value }))} rows="3" />
            </label>
            <div style={{ gridColumn: '1 / -1' }} className="stack">
              <strong>Recette</strong>
              <div className="form-grid">
                {ingredients.map((ingredient) => (
                  <label key={ingredient.id}>
                    {ingredient.name} ({ingredient.unit})
                    <input type="number" step="0.01" min="0" onChange={(e) => handleIngredientChange(ingredient.id, Number(e.target.value))} />
                  </label>
                ))}
              </div>
            </div>
            <button type="submit" className="primary-button">Ajouter le plat</button>
          </form>
        </SectionCard>
      ) : null}

      <SectionCard title="Carte">
        <table className="data-table">
          <thead>
            <tr>
              <th>Plat</th>
              <th>Categorie</th>
              <th>Prix</th>
              <th>Disponibilite</th>
            </tr>
          </thead>
          <tbody>
            {menuItems.map((item) => (
              <tr key={item.id}>
                <td>{item.name}</td>
                <td>{item.category?.name}</td>
                <td>{item.price}</td>
                <td><span className={`badge ${item.is_available ? 'success' : 'warning'}`}>{item.is_available ? 'Oui' : 'Non'}</span></td>
              </tr>
            ))}
          </tbody>
        </table>
      </SectionCard>
    </div>
  );
}
