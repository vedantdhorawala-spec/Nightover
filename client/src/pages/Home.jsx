import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { api } from '../api';

export default function Home() {
  const [courts, setCourts] = useState([]);
  useEffect(() => { api('/courts').then(setCourts).catch(console.error); }, []);
  return <>
    <section className="hero">
      <h1>Play Under the Lights at <span>NightOver</span></h1>
      <p>Premier floodlit Box Cricket & 5v5 Football Turfs. Check real-time slot availability and lock your game in seconds.</p>
      <Link to="/slots" className="btn">Check Available Slots</Link>
      <Link to="/book" className="btn btn-outline">Book Now</Link>
    </section>
    <h2>Our Active Arenas</h2>
    <p className="muted">Open daily from 06:00 AM to 11:00 PM</p>
    <div className="grid-3">{courts.map(c => <div className="card" key={c._id}>
      <h3>{c.courtName}</h3><p className="muted">Sport: <strong>{c.sportType}</strong></p>
      <div className="price-tag">₹{Number(c.hourlyRate).toFixed(2)} <small>/ hour</small></div>
      <Link to="/slots" className="btn btn-sm">View Slots</Link>
      <Link to={`/book?courtId=${c._id}`} className="btn btn-outline btn-sm">Book Arena</Link>
    </div>)}</div>
  </>;
}
