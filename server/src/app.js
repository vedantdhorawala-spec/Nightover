import express from 'express';
import cors from 'cors';
import { loadEnv } from './config/env.js';
import authRoutes from './routes/auth.js';
import courtRoutes from './routes/courts.js';
import bookingRoutes from './routes/bookings.js';

loadEnv();

const app = express();
app.use(cors({ origin: process.env.CLIENT_URL || 'http://localhost:5173' }));
app.use(express.json());

app.use('/api/auth', authRoutes);
app.use('/api/courts', courtRoutes);
app.use('/api/bookings', bookingRoutes);
app.get('/api/health', (_req, res) => res.json({ status: 'ok' }));

app.use((error, _req, res, _next) => {
  console.error(error);
  res.status(error.status || 500).json({ message: error.message || 'Server error' });
});

export default app;
