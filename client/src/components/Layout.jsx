import { Link, NavLink, Outlet } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

export default function Layout() {
  const { user, logout } = useAuth();
  return <>
    <nav className="navbar">
      <div className="container nav-flex">
        <Link to="/" className="brand">Night<span>Over</span></Link>
        <ul className="nav-links">
          <li><NavLink to="/">Home</NavLink></li>
          <li><NavLink to="/slots">Check Slots</NavLink></li>
          {user?.role === 'admin' ? <>
            <li><NavLink to="/admin">Dashboard</NavLink></li>
            <li><NavLink to="/admin/courts">Courts</NavLink></li>
            <li><NavLink to="/admin/bookings">Bookings</NavLink></li>
          </> : user ? <>
            <li><NavLink to="/book">Book Turf</NavLink></li>
            <li><NavLink to="/my-bookings">My Bookings</NavLink></li>
          </> : <>
            <li><NavLink to="/login">Login</NavLink></li>
            <li><NavLink to="/register" className="btn-nav-primary">Register</NavLink></li>
          </>}
          {user && <li><button className="link-button" onClick={logout}>Logout ({user.fullName})</button></li>}
        </ul>
      </div>
    </nav>
    <main className="container main-content"><Outlet /></main>
    <footer className="footer"><div className="container">© {new Date().getFullYear()} NightOver Box Cricket & Turf Arena.</div></footer>
  </>;
}
