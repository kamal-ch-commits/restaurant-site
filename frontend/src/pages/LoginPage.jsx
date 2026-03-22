import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

export default function LoginPage() {
  const navigate = useNavigate();
  const { login } = useAuth();
  const [form, setForm] = useState({
    email: 'admin@restaurant.test',
    password: 'password',
    device_name: 'react-spa',
  });
  const [error, setError] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const handleSubmit = async (event) => {
    event.preventDefault();
    setSubmitting(true);
    setError('');

    try {
      await login(form);
      navigate('/');
    } catch (err) {
      setError(err.response?.data?.message || 'Connexion impossible.');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <div className="login-screen">
      <div className="login-shell">
        <section className="login-showcase">
          <div className="login-showcase__overlay" />
          <div className="login-showcase__content">
            <p className="login-kicker">Restaurant Platform</p>
            <h1>Pilotez la salle, la cuisine et le stock depuis une seule interface.</h1>
            <p className="login-lead">
              Une console elegante pour gerer les reservations, les commandes, les paiements
              et les operations quotidiennes d&apos;un grand restaurant.
            </p>

            <div className="login-highlights">
              <article>
                <span>Reservations</span>
                <strong>Anti-conflits</strong>
              </article>
              <article>
                <span>Commandes</span>
                <strong>Workflow cuisine</strong>
              </article>
              <article>
                <span>Stock</span>
                <strong>Alertes en temps reel</strong>
              </article>
            </div>
          </div>
        </section>

        <form className="login-card stack" onSubmit={handleSubmit}>
          <div className="login-card__header">
            <p className="login-card__eyebrow">Acces securise</p>
            <h2>Connexion</h2>
            <p>Connectez-vous avec votre compte pour acceder aux modules autorises par votre role.</p>
          </div>

          {error ? <div className="error-banner">{error}</div> : null}

          <div className="login-form-grid">
            <label className="field">
              <span className="field__label">Adresse e-mail</span>
              <input
                className="field__control"
                value={form.email}
                onChange={(event) => setForm((prev) => ({ ...prev, email: event.target.value }))}
                type="email"
                placeholder="admin@restaurant.test"
                required
              />
            </label>

            <label className="field">
              <span className="field__label">Mot de passe</span>
              <input
                className="field__control"
                value={form.password}
                onChange={(event) => setForm((prev) => ({ ...prev, password: event.target.value }))}
                type="password"
                placeholder="Votre mot de passe"
                required
              />
            </label>
          </div>

          <button type="submit" className="primary-button login-submit" disabled={submitting}>
            {submitting ? 'Connexion...' : 'Se connecter'}
          </button>

          <div className="login-demo">
            <span>Compte de demonstration</span>
            <strong>admin@restaurant.test / password</strong>
          </div>
        </form>
      </div>
    </div>
  );
}
