import dotenv from 'dotenv';
import path from 'path';
import { fileURLToPath } from 'url';

export function loadEnv() {
  if (process.env.NODE_ENV !== 'production') {
    const configDir = path.dirname(fileURLToPath(import.meta.url));
    dotenv.config({ path: path.resolve(configDir, '../../../.env') });
  }
}
