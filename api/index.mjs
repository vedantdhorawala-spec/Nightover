import app from '../server/src/app.js';
import { connectDB } from '../server/src/config/db.js';

let connectionPromise;

export default async function handler(req, res) {
  const path = req.url?.split('?')[0];
  if (path === '/api/health') {
    return app(req, res);
  }

  try {
    if (!process.env.MONGODB_URI) {
      return res.status(500).json({ message: 'MONGODB_URI is not configured in Vercel' });
    }
    connectionPromise ||= connectDB();
    await connectionPromise;
    return app(req, res);
  } catch (error) {
    console.error(error);
    return res.status(500).json({ message: 'Database connection failed. Check MONGODB_URI in Vercel.' });
  }
}
