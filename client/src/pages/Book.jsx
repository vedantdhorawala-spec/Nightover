import { useEffect, useMemo, useState } from 'react';
import { useNavigate, useSearchParams } from 'react-router-dom';
import { api } from '../api';
import { useAuth } from '../context/AuthContext';

export default function Book() {
  const [params] = useSearchParams();
  const { user } = useAuth();
  const navigate = useNavigate();
  const [courts, setCourts] = useState([]);
  const [error, setError] = useState('');
  const [form, setForm] = useState({
    courtId: params.get('courtId') || '', customerName: user.fullName, customerPhone: user.phone,
    sportType: 'Box Cricket', playersCount: 12, bookingDate: params.get('date') || new Date().toLocaleDateString('en-CA', {timeZone:'Asia/Kolkata'}),
    startTime: params.get('start') || '18:00', endTime: params.get('end') || '19:00'
  });
  useEffect(() => { api('/courts').then(setCourts).catch(e => setError(e.message)); }, []);
  const court = useMemo(() => courts.find(c => c._id === form.courtId), [courts, form.courtId]);
  const hours = Math.max(0, Number(form.endTime.slice(0,2)) - Number(form.startTime.slice(0,2)));
  async function submit(e) {
    e.preventDefault(); setError('');
    try {
      const booking = await api('/bookings', { method: 'POST', body: JSON.stringify(form) });
      navigate(`/confirmation/${booking._id}`);
    } catch (error) { setError(error.message); }
  }
  return <div className="form-box wide"><h2>Book a Turf / Box Cricket Slot</h2>{error && <div className="alert alert-error">{error}</div>}
    <form onSubmit={submit}>
      <label>Select Arena<select value={form.courtId} onChange={e => setForm({...form,courtId:e.target.value})} required><option value="">Select court</option>{courts.map(c => <option key={c._id} value={c._id}>{c.courtName} (₹{c.hourlyRate}/hr)</option>)}</select></label>
      <div className="form-row"><label>Player / Captain Name<input value={form.customerName} onChange={e => setForm({...form,customerName:e.target.value})} required /></label><label>Contact Phone<input pattern="[0-9]{10}" value={form.customerPhone} onChange={e => setForm({...form,customerPhone:e.target.value})} required /></label></div>
      <div className="form-row"><label>Sport Type<select value={form.sportType} onChange={e => setForm({...form,sportType:e.target.value})}><option>Box Cricket</option><option>5v5 Football</option><option>7v7 Football</option></select></label><label>Number of Players<input type="number" min="2" max="30" value={form.playersCount} onChange={e => setForm({...form,playersCount:Number(e.target.value)})} required /></label></div>
      <label>Booking Date<input type="date" value={form.bookingDate} onChange={e => setForm({...form,bookingDate:e.target.value})} required /></label>
      <div className="form-row"><label>Start Time<select value={form.startTime} onChange={e => setForm({...form,startTime:e.target.value})}>{Array.from({length:17},(_,i)=>`${String(i+6).padStart(2,'0')}:00`).map(t => <option key={t}>{t}</option>)}</select></label><label>End Time<select value={form.endTime} onChange={e => setForm({...form,endTime:e.target.value})}>{Array.from({length:17},(_,i)=>`${String(i+7).padStart(2,'0')}:00`).map(t => <option key={t}>{t}</option>)}</select></label></div>
      <div className="price-summary"><span>Duration: <strong>{hours} Hours</strong></span><span>Total: <strong>₹{(hours * (court?.hourlyRate || 0)).toFixed(2)}</strong></span></div>
      <button className="btn full">Confirm Booking</button>
    </form>
  </div>;
}
