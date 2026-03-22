'use client';

import { useEffect, useRef, useState } from 'react';
import { motion } from 'framer-motion';
import createGlobe from 'cobe';
import { GlobeLocation, ThemeConfig } from '@/types';

interface GlobeSectionProps {
  locations: GlobeLocation[];
  theme: ThemeConfig;
}

export default function GlobeSection({ locations, theme }: GlobeSectionProps) {
  const canvasRef = useRef<HTMLCanvasElement>(null);
  const [isLoaded, setIsLoaded] = useState(false);

  useEffect(() => {
    if (!canvasRef.current || locations.length === 0) return;

    let rotation = 0;
    let globe: ReturnType<typeof createGlobe> | null = null;

    const hexToRgb = (hex: string): [number, number, number] => {
      const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
      return result
        ? [
            parseInt(result[1], 16) / 255,
            parseInt(result[2], 16) / 255,
            parseInt(result[3], 16) / 255,
          ]
        : [1, 1, 1];
    };

    const primaryRgb = hexToRgb(theme.primary);
    const accentRgb = hexToRgb(theme.accent);

    const markers = locations.map((loc) => ({
      location: [loc.lat, loc.lng] as [number, number],
      size: 0.04,
      color: accentRgb,
      label: loc.name,
    }));

    const width = canvasRef.current.offsetWidth;
    const height = canvasRef.current.offsetHeight;

    globe = createGlobe(canvasRef.current, {
      width: width * 2,
      height: height * 2,
      devicePixelRatio: Math.min(window.devicePixelRatio, 2),
      phi: 0,
      theta: 0.2,
      dark: 0,
      diffuse: 1.2,
      mapSamples: 16000,
      mapBrightness: 6,
      baseColor: primaryRgb,
      markerColor: accentRgb,
      glowColor: primaryRgb,
      markers: markers,
      onRender: () => {
        rotation += 0.002;
        if (globe) {
          (globe as unknown as { update: (opts: Record<string, unknown>) => void }).update({ phi: rotation });
        }
      },
    });

    setIsLoaded(true);

    return () => {
      if (globe) {
        globe.destroy();
      }
    };
  }, [locations, theme]);

  return (
    <section className="py-24 bg-gray-900 overflow-hidden">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-12">
          <h2 className="text-4xl font-bold text-white mb-4">
            Jejak Kami di Dunia
          </h2>
          <div
            className="w-20 h-1 rounded-full mx-auto"
            style={{ backgroundColor: theme.accent }}
          />
          <p className="mt-4 text-gray-400">
            Lokasi kehadiran dan aktivitas kami
          </p>
        </div>

        <motion.div
          initial={{ opacity: 0, scale: 0.9 }}
          whileInView={{ opacity: 1, scale: 1 }}
          viewport={{ once: true }}
          className="relative w-full aspect-square max-w-2xl mx-auto"
        >
          <canvas
            ref={canvasRef}
            className={`w-full h-full ${isLoaded ? 'opacity-100' : 'opacity-0'} transition-opacity duration-500`}
            style={{ cursor: 'grab' }}
          />

          {!isLoaded && (
            <div className="absolute inset-0 flex items-center justify-center">
              <div className="animate-spin rounded-full w-16 h-16 border-4 border-white/20 border-t-white" />
            </div>
          )}

          <div className="absolute top-0 left-0 w-32 h-32 bg-gradient-to-br from-white/5 to-transparent rounded-full -translate-x-1/2 -translate-y-1/2" />
          <div className="absolute bottom-0 right-0 w-48 h-48 bg-gradient-to-tl from-white/5 to-transparent rounded-full translate-x-1/2 translate-y-1/2" />
        </motion.div>

        <div className="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          {locations.slice(0, 8).map((location, index) => (
            <motion.div
              key={location.id}
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: index * 0.1 }}
              className="flex items-center gap-3 bg-white/5 rounded-lg px-4 py-3"
            >
              <div
                className="w-3 h-3 rounded-full flex-shrink-0"
                style={{ backgroundColor: theme.accent }}
              />
              <div className="min-w-0">
                <p className="text-white font-medium truncate">{location.name}</p>
                {location.description && (
                  <p className="text-gray-400 text-sm truncate">
                    {location.description}
                  </p>
                )}
              </div>
            </motion.div>
          ))}
        </div>
      </div>
    </section>
  );
}
