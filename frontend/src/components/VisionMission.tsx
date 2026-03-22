'use client';

import { motion } from 'framer-motion';
import { Target, Rocket } from 'lucide-react';
import { VisionMission, ThemeConfig } from '@/types';

interface VisionMissionProps {
  visions: VisionMission[];
  missions: VisionMission[];
  theme: ThemeConfig;
}

export default function VisionMissionSection({
  visions,
  missions,
  theme,
}: VisionMissionProps) {
  return (
    <section id="visi-misi" className="py-24 bg-gray-50">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-16">
          <h2 className="text-4xl font-bold mb-4">Visi & Misi</h2>
          <div
            className="w-20 h-1 rounded-full mx-auto"
            style={{ backgroundColor: theme.accent }}
          />
        </div>

        <div className="grid md:grid-cols-2 gap-12">
          {/* Vision */}
          <motion.div
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6 }}
            className="bg-white rounded-2xl p-8 shadow-lg"
          >
            <div className="flex items-center gap-4 mb-6">
              <div
                className="w-14 h-14 rounded-xl flex items-center justify-center text-white"
                style={{ backgroundColor: theme.primary }}
              >
                <Target className="w-7 h-7" />
              </div>
              <h3 className="text-2xl font-bold">Visi</h3>
            </div>

            <div className="space-y-4">
              {visions.map((vision, index) => (
                <motion.p
                  key={vision.id}
                  initial={{ opacity: 0, y: 10 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ delay: index * 0.1 }}
                  className="text-gray-700 leading-relaxed"
                >
                  {vision.content}
                </motion.p>
              ))}
            </div>
          </motion.div>

          {/* Mission */}
          <motion.div
            initial={{ opacity: 0, x: 30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6 }}
            className="bg-white rounded-2xl p-8 shadow-lg"
          >
            <div className="flex items-center gap-4 mb-6">
              <div
                className="w-14 h-14 rounded-xl flex items-center justify-center text-white"
                style={{ backgroundColor: theme.accent }}
              >
                <Rocket className="w-7 h-7 text-gray-900" />
              </div>
              <h3 className="text-2xl font-bold">Misi</h3>
            </div>

            <ul className="space-y-4">
              {missions.map((mission, index) => (
                <motion.li
                  key={mission.id}
                  initial={{ opacity: 0, x: 20 }}
                  whileInView={{ opacity: 1, x: 0 }}
                  viewport={{ once: true }}
                  transition={{ delay: index * 0.1 }}
                  className="flex gap-4"
                >
                  <span
                    className="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold text-white"
                    style={{ backgroundColor: theme.primary }}
                  >
                    {index + 1}
                  </span>
                  <span className="text-gray-700 leading-relaxed">
                    {mission.content}
                  </span>
                </motion.li>
              ))}
            </ul>
          </motion.div>
        </div>
      </div>
    </section>
  );
}
