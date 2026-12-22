import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { api } from '../api';
import { useAuth } from '../context/AuthContext';

export function Login() {
  const [role, setRole] = useState('customer');
  const [form, setForm] = useState({ loginId: '', password: '' });
  const [error, setError] = useState('');
  const { saveSession } = useAuth();
  const navigate = useNavigate();
  async function submit(e) {
    e.preventDefault(); setError('');
    try {
      const data = await api('/auth/login', { method: 'POST', body: JSON.stringify({ ...form, role }) });
      saveSession(data); navigate(role === 'admin' ? '/admin' : '/');
    } catch (error) { setError(error.message); }
  }
  return <AuthBox title={role === 'admin' ? 'Admin Login' : 'Customer Login'} error={error}>
    <form onSubmit={submit}>
      <label>Login As<select value={role} onChange={e => setRole(e.target.value)}><option value="customer">Customer</option><option value="admin">Admin</option></select></label>
      <label>Email Address<input type="email" value={form.loginId} onChange={e => setForm({...form, loginId: e.target.value})} required /></label>
      <label>Password<input type="password" value={form.password} onChange={e => setForm({...form, password: e.target.value})} required /></label>
      <button className="btn full">Login</button>
    </form>
  </AuthBox>;
}

export function Register() {
  const [form, setForm] = useState({ fullName: '', email: '', phone: '', password: '' });
  const [error, setError] = useState('');
  const { saveSession } = useAuth();
  const navigate = useNavigate();
  async function submit(e) {
    e.preventDefault(); setError('');
    try { saveSession(await api('/auth/register', { method: 'POST', body: JSON.stringify(form) })); navigate('/'); }
    catch (error) { setError(error.message); }
  }
  return <AuthBox title="Create Customer Account" error={error}>
    <form onSubmit={submit}>
      {['fullName', 'email', 'phone', 'password'].map(name => <label key={name}>{name === 'fullName' ? 'Full Name' : name[0].toUpperCase()+name.slice(1)}
        <input type={name === 'password' ? 'password' : name === 'email' ? 'email' : 'text'} value={form[name]} onChange={e => setForm({...form, [name]: e.target.value})} required />
      </label>)}
      <button className="btn full">Register</button>
    </form>
    <p>Already registered? <Link to="/login">Login here</Link></p>
  </AuthBox>;
}

function AuthBox({ title, error, children }) {
  return <div className="form-box"><h2>{title}</h2>{error && <div className="alert alert-error">{error}</div>}{children}</div>;
}
