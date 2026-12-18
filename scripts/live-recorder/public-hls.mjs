/**
 * Discover the publicly accessible Chaturbate HLS media tracks using yt-dlp.
 * No Chaturbate API token, authentication bypass, cookies, or credentials.
 * Never print or persist the signed URLs; they can contain short-lived tokens.
 */
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';

const exec = promisify(execFile);
const SAFE_HOSTS = ['mmcdn.com', 'highwebmedia.com', 'chaturbate.com'];

export function parsePublicMediaUrls(stdout) {
  const lines = String(stdout || '').split(/\r?\n/).map(s => s.trim()).filter(Boolean);
  if (lines.length < 1 || lines.length > 3) return [];
  const urls = [];
  for (const line of lines) {
    try {
      const u = new URL(line);
      const host = u.hostname.toLowerCase();
      if (u.protocol !== 'https:' || !SAFE_HOSTS.some(h => host === h || host.endsWith('.' + h))) return [];
      urls.push(line);
    } catch { return []; }
  }
  return urls;
}

export function hlsFfmpegArgs(urls) {
  if (!Array.isArray(urls) || urls.length < 2 || !parsePublicMediaUrls(urls.join('\n')).length) {
    throw new Error('Expected separate public HLS video and audio tracks');
  }
  return [
    '-hide_banner', '-loglevel', 'warning', '-nostdin',
    // Keep both inputs on the source clock; opening each live playlist can
    // select a different first segment. Resetting each input loses that offset.
    '-copyts',
    '-rw_timeout', '15000000', '-i', urls[0],
    '-rw_timeout', '15000000', '-i', urls[1],
    '-map', '0:v:0', '-map', '1:a:0',
    '-c:v', 'copy', '-c:a', 'copy',
    '-bsf:a', 'aac_adtstoasc',
    // Shift the combined output once, and retain track offsets in the MP4.
    '-avoid_negative_ts', 'make_zero',
    '-movflags', '+frag_keyframe+empty_moov+delay_moov+default_base_moof',
    '-f', 'mp4', 'pipe:1',
  ];
}

export async function findPublicMedia(account, run = exec, fetchPage = fetch) {
  if (!/^[a-z0-9_]{1,40}$/.test(account)) throw new Error('Invalid account');
  try {
    const { stdout } = await run('yt-dlp', [
      '--no-config', '--no-playlist', '--no-warnings', '--no-progress', '--get-url',
      '-f', 'bv*+ba/b', '--socket-timeout', '12', '--retries', '0', '--extractor-retries', '0',
      'https://chaturbate.com/' + account + '/',
    ], { timeout: 30000, maxBuffer: 128 * 1024 });
    const urls = parsePublicMediaUrls(stdout);
    if (urls.length >= 2) return { kind: 'live', urls, detail: 'Publieke HLS-video en audio gevonden' };
    return { kind: 'unknown', detail: 'Geen afzonderlijke publieke video- en audiobron gevonden' };
  } catch (error) {
    // yt-dlp can fail on an offline room before returning its usual offline
    // marker. Confirm the room's public page separately so offline rooms do
    // not remain stuck on "unknown". This page check never starts a recording.
    try {
      const response = await fetchPage('https://chaturbate.com/' + account + '/', {
        headers: { 'User-Agent': 'Mozilla/5.0 (compatible; SmartDeskLiveStatus/1.0)', Accept: 'text/html' },
        signal: AbortSignal.timeout(8000),
      });
      if (response.ok) {
        const page = (await response.text()).toLowerCase();
        const offline = [
          'room is currently offline',
          'is currently offline',
          '"room_status":"offline"',
          '"room_status": "offline"',
          'model is offline',
        ];
        if (offline.some(marker => page.includes(marker))) {
          return { kind: 'offline', detail: 'Chaturbate bevestigt dat de openbare kamer offline is' };
        }
        const live = [
          '"room_status":"public"', '"room_status": "public"',
          '"room_status":"private"', '"room_status": "private"',
          '"room_status":"group"', '"room_status": "group"',
        ];
        if (live.some(marker => page.includes(marker))) {
          return { kind: 'unknown', detail: 'Chaturbate meldt live, maar publieke HLS-video/audio is niet beschikbaar' };
        }
      }
    } catch {
      // Fall through to the sanitized yt-dlp failure classification below.
    }

    // Never expose stderr: yt-dlp and FFmpeg can include signed media URLs.
    const stderr = String(error?.stderr || '');
    const reason = /403|forbidden/i.test(stderr) ? 'HTTP 403'
      : /429|too many requests/i.test(stderr) ? 'HTTP 429'
        : /404|not found/i.test(stderr) ? 'HTTP 404'
          : /offline|not broadcasting|not online/i.test(stderr) ? 'stream niet publiek beschikbaar'
            : /timeout|timed out|ETIMEDOUT/i.test(stderr) ? 'time-out'
              : 'geen toegang tot publieke HLS-bron';
    const explicitlyOffline = /offline|not broadcasting|not online/i.test(stderr) && !/403|429|forbidden|too many requests/i.test(stderr);
    return { kind: explicitlyOffline ? 'offline' : 'unknown', detail: 'HLS-controle: ' + reason };
  }
}