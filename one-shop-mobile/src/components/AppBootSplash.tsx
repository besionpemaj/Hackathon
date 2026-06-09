import { useEffect, useRef, useState } from 'react';
import { api } from '../lib/api';

interface ImageManifestItem {
  id: number;
  kind: 'product' | 'banner';
  name: string;
  url: string;
}

interface Props {
  children: React.ReactNode;
}

/**
 * Boot splash that hits the single `/api/images` manifest endpoint, parallel-preloads
 * every image into the browser cache, and only then mounts the rest of the app.
 *
 * Behaviour:
 *  - Maximum splash time: HARD_TIMEOUT_MS (so a missing image never blocks the user forever)
 *  - Minimum splash time: MIN_SPLASH_MS (so the splash doesn't flash for a frame on hot reloads)
 *  - Live progress bar driven by per-image load/error events
 */
/* Tuning:
   - HARD_TIMEOUT_MS: cap so a single broken image can't trap the user.
   - MIN_SPLASH_MS:  guarantee the splash actually shows on fast networks.
   - SETTLE_MS:      tiny grace period after the last image so the disk
                     cache is fully warm before the real <img> tags render.  */
const HARD_TIMEOUT_MS = 12000;
const MIN_SPLASH_MS = 1100;
const SETTLE_MS = 250;

export default function AppBootSplash({ children }: Props) {
  const [ready, setReady] = useState(false);
  const [total, setTotal] = useState(0);
  const [loaded, setLoaded] = useState(0);
  const [label, setLabel] = useState('Po lidhemi me ONE Shop...');
  const startedAt = useRef<number>(performance.now());

  useEffect(() => {
    let cancelled = false;
    let done = 0;

    const finish = () => {
      if (cancelled) return;
      const elapsed = performance.now() - startedAt.current;
      // Always honour the minimum splash time AND give the browser a tick
      // to commit the just-loaded images to its disk cache before unmounting.
      const wait = Math.max(SETTLE_MS, MIN_SPLASH_MS - elapsed);
      setTimeout(() => !cancelled && setReady(true), wait);
    };

    const hardTimer = setTimeout(() => {
      if (cancelled || ready) return;
      // Soft fallback: stop blocking the user even if some images are still pending.
      finish();
    }, HARD_TIMEOUT_MS);

    (async () => {
      try {
        setLabel('Po pergatisim imazhet...');
        const { data } = await api.get<{ data: ImageManifestItem[]; count: number }>('/images');
        const items = (data.data ?? []).filter((i) => !!i.url);
        setTotal(items.length);

        if (items.length === 0) {
          finish();
          return;
        }

        // Parallel preload — one HTTP request per image, all in flight at once.
        // We use BOTH:
        //   1. A <link rel="preload" as="image"> in <head>, which is the modern
        //      hint for "fetch this with image priority and put it in cache".
        //   2. A new Image() with .decode() so we don't dismiss the splash until
        //      the bytes are decoded (not just downloaded).
        // The combination is what makes <img src=...> render instantly afterwards.
        const head = document.head;
        items.forEach((item) => {
          // Hint the browser via <link rel=preload>
          const link = document.createElement('link');
          link.rel = 'preload';
          link.as = 'image';
          link.href = item.url;
          head.appendChild(link);

          const img = new Image();
          const onSettled = () => {
            if (cancelled) return;
            done += 1;
            setLoaded(done);
            if (done >= items.length) finish();
          };
          img.decoding = 'async';
          img.src = item.url;

          // .decode() resolves only when the image is *fully* decoded and ready
          // to paint — much stronger than onload alone. Falls back to onload/onerror
          // on browsers that don't support it.
          if (typeof img.decode === 'function') {
            img.decode().then(onSettled, onSettled);
          } else {
            img.onload = onSettled;
            img.onerror = onSettled;
          }
        });
      } catch {
        // API down? Don't trap the user on the splash.
        finish();
      }
    })();

    return () => {
      cancelled = true;
      clearTimeout(hardTimer);
    };
  }, []);

  if (ready) return <>{children}</>;

  const pct = total === 0 ? 30 : Math.round((loaded / total) * 100);

  return (
    <div
      className="fixed inset-0 z-50 flex flex-col items-center justify-center"
      style={{
        background: 'linear-gradient(160deg, #1a0640 0%, #6B21D9 60%, #8b3df0 100%)',
      }}
    >
      <div className="flex flex-col items-center gap-6 px-6">
        {/* Logo mark */}
        <div className="relative">
          <div
            className="w-20 h-20 rounded-3xl bg-white shadow-2xl flex items-center justify-center"
            style={{ boxShadow: '0 20px 60px -10px rgba(255,210,80,0.35)' }}
          >
            <span className="font-display font-extrabold text-3xl text-primary tracking-tight">
              ONE
            </span>
          </div>
          {/* Pulsing ring */}
          <div
            aria-hidden
            className="absolute inset-0 rounded-3xl border-2 border-amber-300/60 animate-ping"
          />
        </div>

        <div className="text-center">
          <p className="text-white font-display font-extrabold text-2xl tracking-tight">
            ONE Shop
          </p>
          <p className="text-white/60 text-[12px] mt-1">{label}</p>
        </div>

        {/* Progress bar */}
        <div className="w-56 h-1.5 rounded-full bg-white/10 overflow-hidden">
          <div
            className="h-full bg-gradient-to-r from-amber-300 to-amber-500 transition-[width] duration-200 ease-out"
            style={{ width: `${pct}%` }}
          />
        </div>

        <p className="text-white/40 text-[10px] tracking-widest uppercase">
          {total > 0 ? `${loaded} / ${total} imazhe` : 'Duke u lidhur'}
        </p>
      </div>
    </div>
  );
}
