import { useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { api } from '../api';

const today = () => new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Kolkata' });

export default function Slots() {
  const [date, setDate] = useState(today());
  const [data, setData] = useState({ courts: [], ranges: {} });
  useEffect(() => { api(`/bookings/slots?date=${date}`).then(setData).catch(console.error); }, [date]);
  const currentHour = Number(new Date().toLocaleTimeString('en-GB', { timeZone: 'Asia/Kolkata', hour: '2-digit', hour12: false }));
  const hours = useMemo(() => Array.from({ length: 17 }, (_, i) => i + 6), []);
  return <>
    <h2>Check Slot Availability</h2><p className="muted">Select a date to view open hourly slots.</p>
    <div className="card filter"><label>Select Date<input type="date" min={today()} value={date} onChange={e => setDate(e.target.value)} /></label></div>
    {data.courts.map(court => <div className="card arena" key={court._id}>
      <div className="arena-head"><h3>{court.courtName} ({court.sportType})</h3><span className="price-tag">₹{court.hourlyRate}/hr</span></div>
      <div className="slot-grid">{hours.map(hour => {
        const start = `${String(hour).padStart(2,'0')}:00`, end = `${String(hour+1).padStart(2,'0')}:00`;
        const past = date === today() && hour <= currentHour;
        const booked = (data.ranges[court._id] || []).some(r => start < r.end && end > r.start);
        return past ? <div className="slot-box slot-past" key={hour}>{start}-{end}<small>Passed</small></div>
          : booked ? <div className="slot-box slot-booked" key={hour}>{start}-{end}<small>Booked</small></div>
          : <Link className="slot-box slot-available" key={hour} to={`/book?courtId=${court._id}&date=${date}&start=${start}&end=${end}`}>{start}-{end}<small>Available</small></Link>;
      })}</div>
    </div>)}
  </>;
}
