import { Navigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

export default function ProtectedRoute({ children, permission }) {
  const { token, loading, can } = useAuth();

  if (loading) {
    return <div className="screen-center">Chargement...</div>;
  }

  if (!token) {
    return <Navigate to="/login" replace />;
  }

  if (permission && !(can(permission) || can(permission.replace('.view', '.manage')))) {
    return <Navigate to="/" replace />;
  }

  return children;
}
