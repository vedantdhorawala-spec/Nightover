import { useEffect, useState } from 'react';
import { api } from '../api';

export function AdminDashboard() {
  const [bookings, setBookings] = useState([]);
  const [courts, setCourts] = useState([]);
  useEffect(() => {
    api('/bookings/admin/all').then(setBookings);
    api('/courts?includeInactive=true').then(setCourts);
  }, []);
  const today = new Date().toLocaleDateString('en-CA', {timeZone:'Asia/Kolkata'});
  const todays = bookings.filter(b => b.bookingDate === today && b.bookingStatus === 'Confirmed');
  const paid = bookings.filter(b => b.paymentStatus === 'Paid' && b.bookingStatus === 'Confirmed').reduce((sum,b)=>sum+b.totalAmount,0);
  return <><h2>Admin Dashboard</h2><div className="grid-3 stats">
    <Metric label="Today's Bookings" value={todays.length}/><Metric label="Today's Expected Revenue" value={`₹${todays.reduce((s,b)=>s+b.totalAmount,0).toFixed(2)}`}/>
    <Metric label="Total Collected" value={`₹${paid.toFixed(2)}`}/><Metric label="Active Courts" value={courts.filter(c=>c.status==='Active').length}/>
  </div><h3>Today's Schedule</h3><BookingTable bookings={todays} /></>;
}

function Metric({label,value}) { return <div className="card"><p className="muted">{label}</p><div className="price-tag">{value}</div></div>; }

export function AdminCourts() {
  const [courts,setCourts]=useState([]), [form,setForm]=useState({courtName:'',sportType:'',hourlyRate:''}), [message,setMessage]=useState('');
  const load=()=>api('/courts?includeInactive=true').then(setCourts);
  useEffect(()=>{load()},[]);
  async function add(e){e.preventDefault(); await api('/courts',{method:'POST',body:JSON.stringify({...form,hourlyRate:Number(form.hourlyRate)})}); setForm({courtName:'',sportType:'',hourlyRate:''});setMessage('Court added.');load();}
  async function toggle(c){await api(`/courts/${c._id}`,{method:'PUT',body:JSON.stringify({status:c.status==='Active'?'Inactive':'Active'})});load();}
  return <><h2>Manage Arenas & Pricing</h2>{message&&<div className="alert alert-success">{message}</div>}<form className="card form-row" onSubmit={add}><label>Court Name<input value={form.courtName} onChange={e=>setForm({...form,courtName:e.target.value})} required/></label><label>Sport<input value={form.sportType} onChange={e=>setForm({...form,sportType:e.target.value})} required/></label><label>Hourly Rate<input type="number" value={form.hourlyRate} onChange={e=>setForm({...form,hourlyRate:e.target.value})} required/></label><button className="btn">Add Court</button></form>
  <div className="table-responsive"><table><thead><tr><th>Name</th><th>Sport</th><th>Rate</th><th>Status</th><th>Action</th></tr></thead><tbody>{courts.map(c=><tr key={c._id}><td>{c.courtName}</td><td>{c.sportType}</td><td>₹{c.hourlyRate}</td><td>{c.status}</td><td><button className="btn btn-sm" onClick={()=>toggle(c)}>{c.status==='Active'?'Deactivate':'Activate'}</button></td></tr>)}</tbody></table></div></>;
}

export function AdminBookings() {
  const [bookings,setBookings]=useState([]);
  const load=()=>api('/bookings/admin/all').then(setBookings);
  useEffect(()=>{load()},[]);
  async function update(id,body){await api(`/bookings/admin/${id}`,{method:'PATCH',body:JSON.stringify(body)});load();}
  return <><h2>All Customer Bookings</h2><BookingTable bookings={bookings} admin update={update}/></>;
}

function BookingTable({bookings,admin=false,update}) {
  return <div className="table-responsive"><table><thead><tr><th>Time</th><th>Court</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Status</th>{admin&&<th>Actions</th>}</tr></thead><tbody>{bookings.map(b=><tr key={b._id}><td>{b.startTime}-{b.endTime}</td><td>{b.court?.courtName}</td><td>{b.customerName}<br/><small>{b.customerPhone}</small></td><td>₹{b.totalAmount}</td><td>{b.paymentStatus}</td><td>{b.bookingStatus}</td>{admin&&<td><div className="actions">{b.paymentStatus==='Pending'&&<button className="btn btn-sm" onClick={()=>update(b._id,{paymentStatus:'Paid'})}>Mark Paid</button>}{b.bookingStatus==='Confirmed'&&<button className="btn btn-danger" onClick={()=>update(b._id,{bookingStatus:'Cancelled'})}>Cancel</button>}</div></td>}</tr>)}</tbody></table></div>;
}
