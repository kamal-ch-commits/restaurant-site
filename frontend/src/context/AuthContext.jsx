import { createContext, useContext, useEffect, useMemo, useState } from 'react';
import api from '../services/api';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [token, setToken] = useState(() => window.localStorage.getItem('restaurant_token'));
  const [user, setUser] = useState(() => {
    const raw = window.localStorage.getItem('restaurant_user');
    return raw ? JSON.parse(raw) : null;
  });
  const [loading, setLoading] = useState(Boolean(token && !user));

  useEffect(() => {
    if (!token) {
      setLoading(false);
      return;
    }

    if (user) {
      return;
    }

    api.get('/me')
      .then(({ data }) => setUser(data.data ?? data))
      .catch(() => {
        window.localStorage.removeItem('restaurant_token');
        window.localStorage.removeItem('restaurant_user');
        setToken(null);
        setUser(null);
      })
      .finally(() => setLoading(false));
  }, [token, user]);

  const login = async (credentials) => {
    const { data } = await api.post('/login', credentials);
    const nextUser = data.user.data ?? data.user;

    window.localStorage.setItem('restaurant_token', data.token);
    window.localStorage.setItem('restaurant_user', JSON.stringify(nextUser));
    setToken(data.token);
    setUser(nextUser);
  };

  const logout = async () => {
    try {
      await api.post('/logout');
    } catch {
      // Intentionally ignored so local logout still works.
    }

    window.localStorage.removeItem('restaurant_token');
    window.localStorage.removeItem('restaurant_user');
    setToken(null);
    setUser(null);
  };

  const can = (permission) => user?.role?.permissions?.includes(permission) || false;

  const value = useMemo(() => ({
    token,
    user,
    loading,
    login,
    logout,
    can,
  }), [token, user, loading]);

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  return useContext(AuthContext);
}
