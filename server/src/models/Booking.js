import mongoose from 'mongoose';

const bookingSchema = new mongoose.Schema({
  user: { type: mongoose.Schema.Types.ObjectId, ref: 'User', required: true },
  court: { type: mongoose.Schema.Types.ObjectId, ref: 'Court', required: true },
  customerName: { type: String, required: true, trim: true },
  customerPhone: { type: String, required: true, match: /^\d{10}$/ },
  sportType: { type: String, required: true },
  playersCount: { type: Number, required: true, min: 2, max: 30 },
  bookingDate: { type: String, required: true },
  startTime: { type: String, required: true },
  endTime: { type: String, required: true },
  totalHours: { type: Number, required: true, min: 1 },
  totalAmount: { type: Number, required: true, min: 0 },
  bookingStatus: { type: String, enum: ['Confirmed', 'Cancelled'], default: 'Confirmed' },
  paymentStatus: { type: String, enum: ['Pending', 'Paid'], default: 'Pending' }
}, { timestamps: true });

bookingSchema.index({ court: 1, bookingDate: 1, bookingStatus: 1 });

export default mongoose.model('Booking', bookingSchema);
