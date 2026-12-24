
import app from '../server/src/app.js';
import { connectDB } from '../server/src/config/db.js';

let connectionPromise;

export default async function handler(req, res) {
  try {
    if (!process.env.MONGODB_URI) {
      return res.status(500).json({
        message: 'MONGODB_URI is not configured'
      });
    }

    connectionPromise ||= connectDB();
    await connectionPromise;

    return app(req, res);
  } catch (error) {
    connectionPromise = null;
    console.error('Backend error:', error);

    return res.status(500).json({
      message: 'Backend or database connection failed'
    });
  }
}
