import { useEffect, useState } from 'react';
import { api } from '../api';

export default function MyBookings() {
  const [bookings, setBookings] = useState([]);
  const [message, setMessage] = useState('');
  const load = () => api('/bookings/mine').then(setBookings);
  useEffect(() => { load().catch(console.error); }, []);
  async function cancel(id) {
    if (!confirm('Cancel this booking?')) return;
    await api(`/bookings/${id}/cancel`, { method: 'PATCH' });
    setMessage('Booking cancelled.'); load();
  }
  return <><h2>My Turf Bookings</h2>{message && <div className="alert alert-success">{message}</div>}
    <div className="table-responsive"><table><thead><tr><th>ID</th><th>Court</th><th>Date & Time</th><th>Sport / Players</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>{bookings.map(b => <tr key={b._id}><td>#NO-{b._id.slice(-6)}</td><td>{b.court?.courtName}</td><td>{b.bookingDate}<br/><small>{b.startTime}-{b.endTime}</small></td><td>{b.sportType} ({b.playersCount})</td><td>₹{b.totalAmount.toFixed(2)}</td><td><span className={`badge ${b.bookingStatus==='Confirmed'?'badge-green':'badge-red'}`}>{b.bookingStatus}</span></td><td>{b.bookingStatus==='Confirmed' && <button className="btn btn-danger" onClick={() => cancel(b._id)}>Cancel</button>}</td></tr>)}</tbody></table></div>
  </>;
}
