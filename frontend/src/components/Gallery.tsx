'use client';

import { useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { X, ChevronLeft, ChevronRight, Play } from 'lucide-react';
import { GalleryItem, ThemeConfig } from '@/types';
import { cn } from '@/lib/utils';

interface GalleryProps {
  items: GalleryItem[];
  theme: ThemeConfig;
}

export default function Gallery({ items, theme }: GalleryProps) {
  const [selectedIndex, setSelectedIndex] = useState<number | null>(null);

  const openLightbox = (index: number) => setSelectedIndex(index);
  const closeLightbox = () => setSelectedIndex(null);

  const goNext = () => {
    if (selectedIndex !== null) {
      setSelectedIndex((selectedIndex + 1) % items.length);
    }
  };

  const goPrev = () => {
    if (selectedIndex !== null) {
      setSelectedIndex(selectedIndex === 0 ? items.length - 1 : selectedIndex - 1);
    }
  };

  return (
    <>
      <section id="galeri" className="py-24 bg-white">
        <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-16">
            <h2 className="text-4xl font-bold mb-4">Galeri</h2>
            <div
              className="w-20 h-1 rounded-full mx-auto"
              style={{ backgroundColor: theme.accent }}
            />
          </div>

          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            {items.map((item, index) => (
              <motion.div
                key={item.id}
                initial={{ opacity: 0, scale: 0.9 }}
                whileInView={{ opacity: 1, scale: 1 }}
                viewport={{ once: true }}
                transition={{ delay: index * 0.05 }}
                className={cn(
                  'relative aspect-square rounded-xl overflow-hidden cursor-pointer group',
                )}
                onClick={() => openLightbox(index)}
              >
                {item.type === 'image' && item.file_url ? (
                  <img
                    src={item.file_url}
                    alt={item.title}
                    className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                  />
                ) : item.type === 'video' && item.embed_url ? (
                  <div className="relative w-full h-full">
                    <img
                      src={`https://img.youtube.com/vi/${getYouTubeId(item.video_url || '')}/mqdefault.jpg`}
                      alt={item.title}
                      className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    />
                    <div className="absolute inset-0 flex items-center justify-center bg-black/30">
                      <div className="w-14 h-14 rounded-full bg-white/90 flex items-center justify-center">
                        <Play className="w-6 h-6 text-gray-900 ml-1" />
                      </div>
                    </div>
                  </div>
                ) : null}

                {/* Overlay */}
                <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                  <div className="absolute bottom-0 left-0 right-0 p-4">
                    <h4 className="text-white font-semibold">{item.title}</h4>
                    {item.caption && (
                      <p className="text-white/80 text-sm">{item.caption}</p>
                    )}
                  </div>
                </div>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      {/* Lightbox */}
      <AnimatePresence>
        {selectedIndex !== null && (
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            className="fixed inset-0 z-50 bg-black/95 flex items-center justify-center"
            onClick={closeLightbox}
          >
            {/* Close button */}
            <button
              className="absolute top-4 right-4 p-2 text-white hover:bg-white/10 rounded-full transition-colors"
              onClick={closeLightbox}
            >
              <X className="w-8 h-8" />
            </button>

            {/* Navigation */}
            <button
              className="absolute left-4 p-2 text-white hover:bg-white/10 rounded-full transition-colors"
              onClick={(e) => {
                e.stopPropagation();
                goPrev();
              }}
            >
              <ChevronLeft className="w-8 h-8" />
            </button>

            <button
              className="absolute right-4 p-2 text-white hover:bg-white/10 rounded-full transition-colors"
              onClick={(e) => {
                e.stopPropagation();
                goNext();
              }}
            >
              <ChevronRight className="w-8 h-8" />
            </button>

            {/* Content */}
            <div
              className="max-w-5xl max-h-[90vh] p-4"
              onClick={(e) => e.stopPropagation()}
            >
              {items[selectedIndex].type === 'image' &&
              items[selectedIndex].file_url ? (
                <img
                  src={items[selectedIndex].file_url}
                  alt={items[selectedIndex].title}
                  className="max-w-full max-h-[80vh] object-contain rounded-lg"
                />
              ) : items[selectedIndex].type === 'video' &&
                items[selectedIndex].embed_url ? (
                <iframe
                  src={items[selectedIndex].embed_url}
                  className="w-[80vw] h-[45vw] max-h-[80vh] rounded-lg"
                  allowFullScreen
                />
              ) : null}

              {/* Caption */}
              <div className="mt-4 text-center">
                <h4 className="text-white font-semibold text-lg">
                  {items[selectedIndex].title}
                </h4>
                {items[selectedIndex].caption && (
                  <p className="text-white/70">{items[selectedIndex].caption}</p>
                )}
              </div>
            </div>
          </motion.div>
        )}
      </AnimatePresence>
    </>
  );
}

// Helper function to get YouTube ID
function getYouTubeId(url: string): string {
  const match = url.match(
    /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/
  );
  return match ? match[1] : '';
}
