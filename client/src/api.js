import { DEMO_COURTS, DEMO_USERS } from './demo';

const API = '/api';
const DEMO_MODE = import.meta.env.VITE_API_MODE !== 'server';
const USERS_KEY = 'nightover_demo_users';
const BOOKINGS_KEY = 'nightover_demo_bookings';
const SESSION_KEY = 'nightover_demo_session';

export async function api(path, options = {}) {
  if (DEMO_MODE) return demoApi(path, options);

  const token = localStorage.getItem('nightover_token');
  const response = await fetch(`${API}${path}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...options.headers
    }
  });
  const data = await response.json();
  if (!response.ok) throw new Error(data.message || 'Request failed');
  return data;
}

function demoApi(path, options = {}) {
  const cleanPath = path.split('?')[0];
  const method = options.method || 'GET';
  const body = options.body ? JSON.parse(options.body) : {};
  const session = readJson(SESSION_KEY);

  if (cleanPath === '/auth/register' && method === 'POST') return register(body);
  if (cleanPath === '/auth/login' && method === 'POST') return login(body);
  if (cleanPath === '/auth/me') return session ? { user: session.user } : fail('Please login again');
  if (cleanPath === '/courts') return getCourts(path);
  if (cleanPath === '/bookings/slots') return getSlots();
  if (cleanPath === '/bookings' && method === 'POST') return createBooking(body, session);
  if (cleanPath === '/bookings/mine') return getMine(session);
  if (/^\/bookings\/[^/]+\/cancel$/.test(cleanPath)) return cancelBooking(cleanPath.split('/')[2], session);
  if (cleanPath === '/bookings/admin/all') return readBookings();
  if (/^\/courts\/[^/]+$/.test(cleanPath) && method === 'PUT') return updateCourt(cleanPath.split('/')[2], body);
  if (/^\/bookings\/admin\/[^/]+$/.test(cleanPath) && method === 'PATCH') return updateBooking(cleanPath.split('/')[3], body);
  return fail('Demo endpoint not available');
}

function register({ fullName, email, phone, password }) {
  if (!fullName || !email || !/^\d{10}$/.test(phone || '') || !password || password.length < 6) {
    return fail('Enter a valid name, email, 10-digit phone and 6+ character password');
  }
  const users = readUsers();
  const normalizedEmail = email.toLowerCase();
  if (users.some(user => user.email === normalizedEmail)) return fail('An account with this email already exists');
  const user = { id: `demo-${Date.now()}`, fullName, email: normalizedEmail, phone, role: 'customer', password };
  users.push(user);
  localStorage.setItem(USERS_KEY, JSON.stringify(users));
  return createSession(user);
}

function login({ loginId, password, role = 'customer' }) {
  const user = readUsers().find(item => item.email === loginId.toLowerCase() && item.role === role);
  if (!user || user.password !== password) return fail('Invalid email or password');
  return createSession(user);
}

function createSession(user) {
  const publicUser = { id: user.id, fullName: user.fullName, email: user.email, phone: user.phone, role: user.role };
  const data = { token: `demo-${user.id}`, user: publicUser };
  localStorage.setItem(SESSION_KEY, JSON.stringify(data));
  return data;
}

function getCourts(path) {
  if (path.includes('includeInactive=true')) return DEMO_COURTS;
  return DEMO_COURTS.filter(court => court.status === 'Active');
}

function getSlots() {
  return { courts: getCourts('/courts'), ranges: { 'arena-alpha': [{ start: '18:00', end: '20:00' }] } };
}

function createBooking(body, session) {
  if (!session) return fail('Please login to book a slot');
  const court = DEMO_COURTS.find(item => item._id === body.courtId);
  if (!court) return fail('Selected court is invalid');
  const totalHours = Number(body.endTime.slice(0, 2)) - Number(body.startTime.slice(0, 2));
  const booking = {
    _id: `demo-${Date.now()}`, user: session.user.id, court,
    customerName: body.customerName, customerPhone: body.customerPhone,
    sportType: body.sportType, playersCount: body.playersCount,
    bookingDate: body.bookingDate, startTime: body.startTime, endTime: body.endTime,
    totalHours, totalAmount: totalHours * court.hourlyRate,
    paymentStatus: 'Pending', bookingStatus: 'Confirmed'
  };
  const bookings = readBookings();
  bookings.push(booking);
  localStorage.setItem(BOOKINGS_KEY, JSON.stringify(bookings));
  return booking;
}

function getMine(session) {
  if (!session) return fail('Please login again');
  return readBookings().filter(booking => booking.user === session.user.id);
}

function cancelBooking(id, session) {
  const bookings = readBookings();
  const booking = bookings.find(item => item._id === id && item.user === session?.user.id);
  if (!booking) return fail('Booking not found');
  booking.bookingStatus = 'Cancelled';
  localStorage.setItem(BOOKINGS_KEY, JSON.stringify(bookings));
  return booking;
}

function updateCourt(id, body) {
  const court = DEMO_COURTS.find(item => item._id === id);
  if (!court) return fail('Court not found');
  Object.assign(court, body);
  return court;
}

function updateBooking(id, body) {
  const bookings = readBookings();
  const booking = bookings.find(item => item._id === id);
  if (!booking) return fail('Booking not found');
  Object.assign(booking, body);
  localStorage.setItem(BOOKINGS_KEY, JSON.stringify(bookings));
  return booking;
}

function readUsers() {
  return readJson(USERS_KEY) || DEMO_USERS.map(user => ({ ...user }));
}

function readBookings() {
  return readJson(BOOKINGS_KEY) || [];
}

function readJson(key) {
  try { return JSON.parse(localStorage.getItem(key)); } catch { return null; }
}

function fail(message) {
  throw new Error(message);
}
