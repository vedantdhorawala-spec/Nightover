# NightOver MERN

Full-stack MERN conversion of the original PHP turf booking site.

## Requirements

- Node.js 20+
- MongoDB running locally or a MongoDB Atlas connection

## Setup

1. Copy `.env.example` to `.env` and set `MONGODB_URI` and `JWT_SECRET`.
2. Run `npm run install:all`.
3. Run `npm run seed` to create sample courts and accounts.
4. Run `npm run dev`.

The React app runs at `http://localhost:5173`; the API runs at `http://localhost:5000`.

## Sample accounts

- Customer: `rahul@example.com` / `password123`
- Admin: `admin@nightover.com` / `password123`

## Production

Run `npm run build`, then `npm start`. Express serves the built React application.

## Database

MongoDB collections are created automatically by Mongoose. `npm run seed` resets and recreates the sample users and courts.
