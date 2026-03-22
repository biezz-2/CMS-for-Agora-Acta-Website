'use client';

import { motion } from 'framer-motion';
import { LucideIcon } from 'lucide-react';
import { Program, ThemeConfig } from '@/types';

// Icon mapping
const iconMap: Record<string, LucideIcon> = {
  'sparkles': require('lucide-react').Sparkles,
  'users': require('lucide-react').Users,
  'calendar': require('lucide-react').Calendar,
  'heart': require('lucide-react').Heart,
  'award': require('lucide-react').Award,
  'book': require('lucide-react').BookOpen,
  'globe': require('lucide-react').Globe,
  'lightbulb': require('lucide-react').Lightbulb,
  'target': require('lucide-react').Target,
  'trending': require('lucide-react').TrendingUp,
};

interface ProgramsProps {
  programs: Program[];
  theme: ThemeConfig;
}

export default function Programs({ programs, theme }: ProgramsProps) {
  return (
    <section id="program" className="py-24 bg-gray-50">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-16">
          <h2 className="text-4xl font-bold mb-4">Program Kerja</h2>
          <div
            className="w-20 h-1 rounded-full mx-auto"
            style={{ backgroundColor: theme.accent }}
          />
        </div>

        <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
          {programs.map((program, index) => {
            const IconComponent = program.icon ? iconMap[program.icon] : null;

            return (
              <motion.div
                key={program.id}
                initial={{ opacity: 0, y: 30 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: index * 0.1 }}
                className="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 group"
              >
                {/* Icon */}
                <div
                  className={cn(
                    'w-16 h-16 rounded-2xl flex items-center justify-center mb-4 transition-transform duration-300 group-hover:scale-110',
                  )}
                  style={{ backgroundColor: theme.primary + '10' }}
                >
                  {program.image_url ? (
                    <img
                      src={program.image_url}
                      alt={program.title}
                      className="w-8 h-8 object-contain"
                    />
                  ) : IconComponent ? (
                    <IconComponent
                      className="w-8 h-8"
                      style={{ color: theme.primary }}
                    />
                  ) : (
                    <Sparkles
                      className="w-8 h-8"
                      style={{ color: theme.primary }}
                    />
                  )}
                </div>

                {/* Content */}
                <h3 className="text-xl font-bold mb-3 group-hover:text-opacity-80 transition-colors">
                  {program.title}
                </h3>
                {program.description && (
                  <p className="text-gray-600 text-sm leading-relaxed">
                    {program.description}
                  </p>
                )}
              </motion.div>
            );
          })}
        </div>
      </div>
    </section>
  );
}

// Default import for Sparkles
import { Sparkles } from 'lucide-react';
import { cn } from '@/lib/utils';
