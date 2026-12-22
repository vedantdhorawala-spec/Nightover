import { Router } from 'express';
import Booking from '../models/Booking.js';
import Court from '../models/Court.js';
import { requireAuth, requireAdmin } from '../middleware/auth.js';

const router = Router();

router.get('/slots', async (req, res, next) => {
  try {
    const { date } = req.query;
    if (!date) return res.status(400).json({ message: 'Date is required' });
    const courts = await Court.find({ status: 'Active' }).sort({ createdAt: 1 });
    const bookings = await Booking.find({ bookingDate: date, bookingStatus: 'Confirmed' });
    const ranges = {};
    bookings.forEach((booking) => {
      const courtId = booking.court.toString();
      (ranges[courtId] ||= []).push({ start: booking.startTime, end: booking.endTime });
    });
    res.json({ courts, ranges });
  } catch (error) { next(error); }
});

router.post('/', requireAuth, async (req, res, next) => {
  try {
    const { courtId, customerName, customerPhone, sportType, playersCount, bookingDate, startTime, endTime } = req.body;
    const court = await Court.findOne({ _id: courtId, status: 'Active' });
    if (!court) return res.status(400).json({ message: 'Selected court is invalid or inactive' });
    if (!customerName || !/^\d{10}$/.test(customerPhone || '') || playersCount < 2 || playersCount > 30) {
      return res.status(400).json({ message: 'Enter valid customer details and 2-30 players' });
    }
    const startHour = Number(startTime.slice(0, 2));
    const endHour = Number(endTime.slice(0, 2));
    if (endHour <= startHour || startHour < 6 || endHour > 23) {
      return res.status(400).json({ message: 'Use a valid time range between 06:00 and 23:00' });
    }
    const now = new Date();
    const today = now.toLocaleDateString('en-CA', { timeZone: 'Asia/Kolkata' });
    if (bookingDate < today || (bookingDate === today && startTime <= now.toLocaleTimeString('en-GB', { timeZone: 'Asia/Kolkata', hour: '2-digit', minute: '2-digit' }))) {
      return res.status(400).json({ message: 'You cannot book a past date or time' });
    }
    const overlap = await Booking.findOne({
      court: courtId, bookingDate, bookingStatus: 'Confirmed',
      startTime: { $lt: endTime }, endTime: { $gt: startTime }
    });
    if (overlap) return res.status(409).json({ message: 'This court is already booked during your selected time range' });
    const totalHours = endHour - startHour;
    const booking = await Booking.create({
      user: req.user._id, court: courtId, customerName, customerPhone, sportType,
      playersCount, bookingDate, startTime, endTime, totalHours,
      totalAmount: totalHours * court.hourlyRate
    });
    res.status(201).json(await booking.populate('court'));
  } catch (error) { next(error); }
});

router.get('/mine', requireAuth, async (req, res, next) => {
  try {
    const bookings = await Booking.find({ user: req.user._id }).populate('court').sort({ bookingDate: -1, startTime: -1 });
    res.json(bookings);
  } catch (error) { next(error); }
});

router.patch('/:id/cancel', requireAuth, async (req, res, next) => {
  try {
    const booking = await Booking.findOneAndUpdate(
      { _id: req.params.id, user: req.user._id, bookingStatus: 'Confirmed' },
      { bookingStatus: 'Cancelled' }, { new: true }
    );
    if (!booking) return res.status(404).json({ message: 'Confirmed booking not found' });
    res.json(booking);
  } catch (error) { next(error); }
});

router.get('/admin/all', requireAuth, requireAdmin, async (req, res, next) => {
  try {
    res.json(await Booking.find().populate('court').populate('user', 'email').sort({ bookingDate: -1, startTime: -1 }));
  } catch (error) { next(error); }
});

router.patch('/admin/:id', requireAuth, requireAdmin, async (req, res, next) => {
  try {
    const allowed = {};
    if (req.body.paymentStatus) allowed.paymentStatus = req.body.paymentStatus;
    if (req.body.bookingStatus) allowed.bookingStatus = req.body.bookingStatus;
    const booking = await Booking.findByIdAndUpdate(req.params.id, allowed, { new: true, runValidators: true });
    if (!booking) return res.status(404).json({ message: 'Booking not found' });
    res.json(booking);
  } catch (error) { next(error); }
});

export default router;
