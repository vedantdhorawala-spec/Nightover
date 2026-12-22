import app from '../server/src/app.js';
import { connectDB } from '../server/src/config/db.js';

let connectionPromise;

export default async function handler(req, res) {
  connectionPromise ||= connectDB();
  await connectionPromise;
  return app(req, res);
}
