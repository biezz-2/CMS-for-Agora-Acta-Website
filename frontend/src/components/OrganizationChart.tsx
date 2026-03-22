'use client';

import { motion } from 'framer-motion';
import { Users } from 'lucide-react';
import { OrganizationMember, ThemeConfig } from '@/types';
import { cn } from '@/lib/utils';

interface OrganizationChartProps {
  members: OrganizationMember[];
  theme: ThemeConfig;
}

export default function OrganizationChart({
  members,
  theme,
}: OrganizationChartProps) {
  const leaders = members.filter((m) => m.is_leader);
  const regularMembers = members.filter((m) => !m.is_leader);

  return (
    <section id="struktur" className="py-24 bg-white">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-16">
          <h2 className="text-4xl font-bold mb-4">Struktur Organisasi</h2>
          <div
            className="w-20 h-1 rounded-full mx-auto"
            style={{ backgroundColor: theme.accent }}
          />
        </div>

        {/* Leaders */}
        {leaders.length > 0 && (
          <div className="mb-16">
            <h3 className="text-xl font-semibold text-center mb-8 text-gray-600">
              Kepengurusan Inti
            </h3>
            <div className="flex flex-wrap justify-center gap-8">
              {leaders.map((member, index) => (
                <motion.div
                  key={member.id}
                  initial={{ opacity: 0, scale: 0.9 }}
                  whileInView={{ opacity: 1, scale: 1 }}
                  viewport={{ once: true }}
                  transition={{ delay: index * 0.1 }}
                  className="group text-center"
                >
                  <div className="relative">
                    <div
                      className={cn(
                        'w-32 h-32 rounded-full overflow-hidden border-4 mx-auto mb-4 transition-transform duration-300 group-hover:scale-105',
                      )}
                      style={{ borderColor: theme.accent }}
                    >
                      {member.photo_url ? (
                        <img
                          src={member.photo_url}
                          alt={member.name}
                          className="w-full h-full object-cover"
                        />
                      ) : (
                        <div
                          className="w-full h-full flex items-center justify-center text-white text-3xl font-bold"
                          style={{ backgroundColor: theme.primary }}
                        >
                          {member.name.charAt(0)}
                        </div>
                      )}
                    </div>
                    {/* Badge */}
                    <span
                      className="absolute -top-2 -right-2 px-2 py-1 rounded-full text-xs font-bold text-white"
                      style={{ backgroundColor: theme.accent }}
                    >
                      <Users className="w-3 h-3" />
                    </span>
                  </div>
                  <h4 className="font-bold text-lg">{member.name}</h4>
                  <p
                    className="text-sm font-medium"
                    style={{ color: theme.primary }}
                  >
                    {member.position}
                  </p>
                  {member.quote && (
                    <p className="mt-2 text-sm text-gray-500 italic max-w-xs">
                      &quot;{member.quote}&quot;
                    </p>
                  )}
                </motion.div>
              ))}
            </div>
          </div>
        )}

        {/* Regular Members */}
        {regularMembers.length > 0 && (
          <div>
            <h3 className="text-xl font-semibold text-center mb-8 text-gray-600">
              Anggota
            </h3>
            <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
              {regularMembers.map((member, index) => (
                <motion.div
                  key={member.id}
                  initial={{ opacity: 0, y: 20 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ delay: index * 0.05 }}
                  className="group text-center"
                >
                  <div
                    className={cn(
                      'w-24 h-24 rounded-full overflow-hidden border-2 mx-auto mb-3 transition-all duration-300 group-hover:border-4',
                    )}
                    style={{ borderColor: theme.primary + '40' }}
                    onMouseEnter={(e) => {
                      e.currentTarget.style.borderColor = theme.primary;
                    }}
                    onMouseLeave={(e) => {
                      e.currentTarget.style.borderColor = theme.primary + '40';
                    }}
                  >
                    {member.photo_url ? (
                      <img
                        src={member.photo_url}
                        alt={member.name}
                        className="w-full h-full object-cover"
                      />
                    ) : (
                      <div
                        className="w-full h-full flex items-center justify-center text-white text-xl font-bold"
                        style={{ backgroundColor: theme.primary }}
                      >
                        {member.name.charAt(0)}
                      </div>
                    )}
                  </div>
                  <h5 className="font-semibold text-sm">{member.name}</h5>
                  <p className="text-xs text-gray-500">{member.position}</p>
                </motion.div>
              ))}
            </div>
          </div>
        )}
      </div>
    </section>
  );
}
