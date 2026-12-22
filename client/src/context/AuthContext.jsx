import { createContext, useContext, useEffect, useState } from 'react';
import { api } from '../api';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (!localStorage.getItem('nightover_token')) return setLoading(false);
    api('/auth/me').then(({ user }) => setUser(user)).catch(() => {
      localStorage.removeItem('nightover_token');
    }).finally(() => setLoading(false));
  }, []);

  function saveSession(data) {
    localStorage.setItem('nightover_token', data.token);
    setUser(data.user);
  }

  function logout() {
    localStorage.removeItem('nightover_token');
    setUser(null);
  }

  return <AuthContext.Provider value={{ user, loading, saveSession, logout }}>{children}</AuthContext.Provider>;
}

export const useAuth = () => useContext(AuthContext);
