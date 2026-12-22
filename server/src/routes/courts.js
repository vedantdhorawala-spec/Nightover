import { Router } from 'express';
import Court from '../models/Court.js';
import { requireAuth, requireAdmin } from '../middleware/auth.js';

const router = Router();

router.get('/', async (req, res, next) => {
  try {
    const query = req.query.includeInactive === 'true' ? {} : { status: 'Active' };
    const courts = await Court.find(query).sort({ createdAt: 1 });
    res.json(courts);
  } catch (error) { next(error); }
});

router.post('/', requireAuth, requireAdmin, async (req, res, next) => {
  try {
    const { courtName, sportType, hourlyRate } = req.body;
    if (!courtName || !sportType || Number(hourlyRate) <= 0) {
      return res.status(400).json({ message: 'Court name, sport and positive hourly rate are required' });
    }
    res.status(201).json(await Court.create({ courtName, sportType, hourlyRate }));
  } catch (error) { next(error); }
});

router.put('/:id', requireAuth, requireAdmin, async (req, res, next) => {
  try {
    const court = await Court.findByIdAndUpdate(req.params.id, req.body, { new: true, runValidators: true });
    if (!court) return res.status(404).json({ message: 'Court not found' });
    res.json(court);
  } catch (error) { next(error); }
});

export default router;
