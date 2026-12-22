import mongoose from 'mongoose';

const courtSchema = new mongoose.Schema({
  courtName: { type: String, required: true, trim: true },
  sportType: { type: String, required: true, trim: true },
  hourlyRate: { type: Number, required: true, min: 0 },
  status: { type: String, enum: ['Active', 'Inactive'], default: 'Active' }
}, { timestamps: true });

export default mongoose.model('Court', courtSchema);
