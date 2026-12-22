import { Navigate, Route, Routes } from 'react-router-dom';
import Layout from './components/Layout';
import ProtectedRoute from './components/ProtectedRoute';
import Home from './pages/Home';
import Slots from './pages/Slots';
import Book from './pages/Book';
import MyBookings from './pages/MyBookings';
import Confirmation from './pages/Confirmation';
import { Login, Register } from './pages/Auth';
import { AdminDashboard, AdminCourts, AdminBookings } from './pages/Admin';

export default function App() {
  return <Routes>
    <Route element={<Layout />}>
      <Route index element={<Home />} />
      <Route path="slots" element={<Slots />} />
      <Route path="login" element={<Login />} />
      <Route path="register" element={<Register />} />
      <Route path="book" element={<ProtectedRoute><Book /></ProtectedRoute>} />
      <Route path="my-bookings" element={<ProtectedRoute><MyBookings /></ProtectedRoute>} />
      <Route path="confirmation/:id" element={<ProtectedRoute><Confirmation /></ProtectedRoute>} />
      <Route path="admin" element={<ProtectedRoute admin><AdminDashboard /></ProtectedRoute>} />
      <Route path="admin/courts" element={<ProtectedRoute admin><AdminCourts /></ProtectedRoute>} />
      <Route path="admin/bookings" element={<ProtectedRoute admin><AdminBookings /></ProtectedRoute>} />
      <Route path="*" element={<Navigate to="/" replace />} />
    </Route>
  </Routes>;
}
