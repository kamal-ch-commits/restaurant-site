import { useEffect, useState } from 'react';
import api from '../services/api';
import StatCard from '../components/StatCard';
import SectionCard from '../components/SectionCard';

export default function DashboardPage() {
  const [metrics, setMetrics] = useState(null);

  useEffect(() => {
    api.get('/dashboard').then(({ data }) => setMetrics(data));
  }, []);

  return (
    <div className="stack">
      <header className="page-header">
        <div>
          <h1>Tableau de bord</h1>
          <p>Vision quotidienne des reservations, commandes, revenus et niveau de stock.</p>
        </div>
      </header>

      <div className="stats-grid">
        <StatCard label="Reservations du jour" value={metrics?.reservations_today ?? '--'} />
        <StatCard label="Commandes du jour" value={metrics?.orders_today ?? '--'} />
        <StatCard label="Chiffre d'affaires" value={metrics ? `${metrics.daily_revenue} MAD` : '--'} />
        <StatCard label="Occupation tables" value={metrics ? `${metrics.table_occupancy_rate}%` : '--'} />
      </div>

      <div className="cards-grid">
        <SectionCard title="Plats les plus commandes">
          <div className="stack">
            {(metrics?.top_dishes ?? []).map((dish) => (
              <div key={dish.name} className="split">
                <strong>{dish.name}</strong>
                <span>{dish.total_quantity} commandes</span>
              </div>
            ))}
          </div>
        </SectionCard>

        <SectionCard title="Etat global du stock">
          <div className="stack">
            <div className="split">
              <strong>Ingredients suivis:</strong>
              <span>{metrics?.stock_summary?.ingredients_total ?? '--'}</span>
            </div>
            <div className="split">
              <strong>Alertes faibles:</strong>
              <span>{metrics?.stock_summary?.ingredients_low ?? '--'}</span>
            </div>
            <div>
              {(metrics?.stock_summary?.active_alerts ?? []).join(', ') || 'Aucune alerte'}
            </div>
          </div>
        </SectionCard>
      </div>
    </div>
  );
}
