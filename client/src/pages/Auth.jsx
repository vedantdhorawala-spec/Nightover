import { useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { api } from '../api';
import { useAuth } from '../context/AuthContext';

export function Login() {
  return <AuthPage requestedMode="login" />;
}

export function Register() {
  return <AuthPage requestedMode="register" />;
}

function AuthPage({ requestedMode }) {
  const location = useLocation();
  const mode = location.pathname === '/register' ? 'register' : requestedMode;
  const [role, setRole] = useState('customer');
  const [form, setForm] = useState({ fullName: '', email: '', phone: '', loginId: '', password: '' });
  const [error, setError] = useState('');
  const { saveSession } = useAuth();
  const navigate = useNavigate();
  async function submit(e) {
    e.preventDefault(); setError('');
    try {
      const data = mode === 'register'
        ? await api('/auth/register', { method: 'POST', body: JSON.stringify(form) })
        : await api('/auth/login', { method: 'POST', body: JSON.stringify({ loginId: form.loginId, password: form.password, role }) });
      saveSession(data);
      navigate(mode === 'register' ? '/' : role === 'admin' ? '/admin' : '/');
    } catch (error) { setError(error.message); }
  }
  return <AuthBox title={mode === 'register' ? 'Create Customer Account' : role === 'admin' ? 'Admin Login' : 'Customer Login'} error={error}>
    <div className="auth-tabs">
      <Link className={mode === 'login' ? 'active' : ''} to="/login">Login</Link>
      <Link className={mode === 'register' ? 'active' : ''} to="/register">Sign Up</Link>
    </div>
    <form onSubmit={submit}>
      {mode === 'register' ? <>
        <label>Full Name<input value={form.fullName} onChange={e => setForm({...form, fullName: e.target.value})} required /></label>
        <label>Email Address<input type="email" value={form.email} onChange={e => setForm({...form, email: e.target.value})} required /></label>
        <label>Phone Number<input pattern="[0-9]{10}" value={form.phone} onChange={e => setForm({...form, phone: e.target.value})} required /></label>
      </> : <>
        <label>Login As<select value={role} onChange={e => setRole(e.target.value)}><option value="customer">Customer</option><option value="admin">Admin</option></select></label>
        <label>Email Address<input type="email" value={form.loginId} onChange={e => setForm({...form, loginId: e.target.value})} required /></label>
      </>}
      <label>Password<input type="password" value={form.password} onChange={e => setForm({...form, password: e.target.value})} required /></label>
      <button className="btn full">{mode === 'register' ? 'Create Account' : 'Login'}</button>
    </form>
    {mode === 'login' && <p className="demo-note">Demo: rahul@example.com / password123</p>}
  </AuthBox>;
}

function AuthBox({ title, error, children }) {
  return <div className="form-box"><h2>{title}</h2>{error && <div className="alert alert-error">{error}</div>}{children}</div>;
}
