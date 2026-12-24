import express from 'express';
import path from 'path';
import { fileURLToPath } from 'url';
import { connectDB } from './config/db.js';
import app from './app.js';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const clientDist = path.resolve(__dirname, '../../client/dist');
app.use(express.static(clientDist));
app.get('/{*splat}', (_req, res) => res.sendFile(path.join(clientDist, 'index.html')));

const port = process.env.PORT || 5000;
connectDB().then(() => app.listen(port, () => console.log(`NightOver API running on port ${port}`)))
  .catch((error) => { console.error(error); process.exit(1); });
