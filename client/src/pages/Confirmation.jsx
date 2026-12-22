import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { api } from '../api';

export default function Confirmation() {
  const { id } = useParams();
  const [booking, setBooking] = useState(null);
  useEffect(() => { api('/bookings/mine').then(list => setBooking(list.find(b => b._id === id))); }, [id]);
  if (!booking) return <p>Loading confirmation...</p>;
  return <div className="form-box wide"><span className="badge badge-green">BOOKING CONFIRMED</span><h2>Booking Reference #NO-{booking._id.slice(-6)}</h2>
    <table><tbody>{[
      ['Arena', booking.court?.courtName], ['Customer', `${booking.customerName} (${booking.customerPhone})`],
      ['Sport & Players', `${booking.sportType} — ${booking.playersCount} Players`], ['Date', booking.bookingDate],
      ['Time', `${booking.startTime} to ${booking.endTime}`], ['Total', `₹${booking.totalAmount.toFixed(2)}`],
      ['Payment', `${booking.paymentStatus} (Pay at Venue)`]
    ].map(([k,v]) => <tr key={k}><th>{k}</th><td>{v}</td></tr>)}</tbody></table>
    <div className="actions"><Link to="/my-bookings" className="btn">View My Bookings</Link><Link to="/" className="btn btn-outline">Back Home</Link></div>
  </div>;
}
