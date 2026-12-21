/**
 * Shared live recorder worker. Each Railway worker owns a disjoint account set.
 * Both workers continuously monitor their assigned public rooms.
 */
import { S3Client, ListMultipartUploadsCommand, AbortMultipartUploadCommand } from '@aws-sdk/client-s3';
import { runHlsMonitor, reportHlsStatus } from './hls-monitor.mjs';
import { setTimeout as delay } from 'node:timers/promises';

const primary = process.env.LIVE_ACCOUNT;
const accountSets = {
  knock1knock: ['knock1knock'],
  emyii: ['emyii', 'cutefacebigass', 'cleopatra_sinns', 'bamby_baby', 'wasianbby', 'miaside', 'julesxdann', 'leo_kitty', 'ricasashaa', 'ms_dira', 'kategoodg1rl', 'kyrrax23'],
};
if (!accountSets[primary]) throw new Error('LIVE_ACCOUNT must be knock1knock or emyii');

const required = [
  'LIVE_S3_ENDPOINT',
  'LIVE_S3_BUCKET',
  'LIVE_S3_REGION',
  'LIVE_S3_ACCESS_KEY_ID',
  'LIVE_S3_SECRET_ACCESS_KEY',
];
for (const key of required) {
  if (!process.env[key]) throw new Error('Missing required configuration: ' + key);
}
if (!process.env.LIVE_S3_ENDPOINT.startsWith('https://')) {
  throw new Error('Private bucket must use HTTPS');
}

const s3 = new S3Client({
  endpoint: process.env.LIVE_S3_ENDPOINT,
  region: process.env.LIVE_S3_REGION,
  forcePathStyle: process.env.LIVE_S3_URL_STYLE !== 'virtual-host',
  maxAttempts: 3,
  credentials: {
    accessKeyId: process.env.LIVE_S3_ACCESS_KEY_ID,
    secretAccessKey: process.env.LIVE_S3_SECRET_ACCESS_KEY,
  },
});
const bucket = process.env.LIVE_S3_BUCKET;
const abort = new AbortController();
process.once('SIGTERM', () => abort.abort());
process.once('SIGINT', () => abort.abort());

// Reclaim only abandoned multipart fragments; completed MP4 archives are never touched.
// Run this once from the knock1knock worker so the two workers cannot race each other.
if (primary === 'knock1knock') {
  const cutoff = Date.now() - 24 * 60 * 60 * 1000;
  let keyMarker;
  let uploadIdMarker;
  let aborted = 0;
  do {
    const page = await s3.send(new ListMultipartUploadsCommand({
      Bucket: bucket,
      Prefix: 'recordings/',
      KeyMarker: keyMarker,
      UploadIdMarker: uploadIdMarker,
    }));
    for (const upload of page.Uploads || []) {
      if (!upload.Key?.startsWith('recordings/') || !upload.UploadId || !upload.Initiated) continue;
      if (upload.Initiated.getTime() >= cutoff) continue;
      await s3.send(new AbortMultipartUploadCommand({
        Bucket: bucket, Key: upload.Key, UploadId: upload.UploadId,
      }));
      aborted++;
    }
    keyMarker = page.IsTruncated ? page.NextKeyMarker : undefined;
    uploadIdMarker = page.IsTruncated ? page.NextUploadIdMarker : undefined;
  } while (keyMarker || uploadIdMarker);
  console.log('Stale incomplete multipart uploads cleaned:', aborted,
    '(older than 24 hours; completed MP4 files untouched)');
}

const accounts = accountSets[primary];
console.log(
  'SmartDesk continuous HLS recorder started for',
  accounts.join(', '),
  '- discovery every 60 seconds; private MP4 verification enabled',
);
await Promise.all(accounts.map(async (account) => {
  try {
    await runHlsMonitor({ s3, bucket, account, signal: abort.signal });
  } catch (error) {
    console.error(account, 'recorder monitor stopped unexpectedly:', error?.message || error);
    process.exitCode = 1;
  }
}));
