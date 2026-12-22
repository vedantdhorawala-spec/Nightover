import dotenv from 'dotenv';
import path from 'path';
import { fileURLToPath } from 'url';

export function loadEnv() {
  const configDir = path.dirname(fileURLToPath(import.meta.url));
  dotenv.config({ path: path.resolve(configDir, '../../../.env') });
}
