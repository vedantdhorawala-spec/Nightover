import bcrypt from 'bcryptjs';
import { connectDB } from './config/db.js';
import { loadEnv } from './config/env.js';
import User from './models/User.js';
import Court from './models/Court.js';
import Booking from './models/Booking.js';

loadEnv();
await connectDB();
await Promise.all([User.deleteMany({}), Court.deleteMany({}), Booking.deleteMany({})]);
const passwordHash = await bcrypt.hash('password123', 12);
await User.create([
  { fullName: 'Rahul Sharma', email: 'rahul@example.com', phone: '9876543210', passwordHash },
  { fullName: 'NightOver Admin', email: 'admin@nightover.com', phone: '9999999999', passwordHash, role: 'admin' }
]);
await Court.create([
  { courtName: 'Arena Alpha (Box Cricket)', sportType: 'Box Cricket', hourlyRate: 1200 },
  { courtName: 'Turf Bravo (5v5 Football)', sportType: 'Football', hourlyRate: 1500 },
  { courtName: 'NightOwl Multi-Sport Arena', sportType: 'Cricket & Football', hourlyRate: 1000 },
  { courtName: 'Indoor Pitch Delta', sportType: 'Box Cricket', hourlyRate: 900, status: 'Inactive' }
]);
console.log('Seed complete. Customer: rahul@example.com / password123 | Admin: admin@nightover.com / password123');
await process.exit(0);
