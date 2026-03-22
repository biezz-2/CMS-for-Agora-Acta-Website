'use client';

import Link from 'next/link';
import { Heart, ExternalLink } from 'lucide-react';
import { TenantSettings } from '@/types';

interface FooterProps {
  settings: TenantSettings;
}

export default function Footer({ settings }: FooterProps) {
  const currentYear = new Date().getFullYear();

  return (
    <footer className="bg-gray-900 text-white py-12">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col md:flex-row items-center justify-between gap-6">
          {/* Logo & Name */}
          <div className="flex items-center gap-3">
            {settings.logo_url ? (
              <img
                src={settings.logo_url}
                alt={settings.name}
                className="h-10 w-10 object-contain rounded-lg"
              />
            ) : (
              <div
                className="h-10 w-10 rounded-lg flex items-center justify-center font-bold text-lg"
                style={{ backgroundColor: settings.theme.primary }}
              >
                {settings.name.charAt(0)}
              </div>
            )}
            <span className="font-bold text-xl">{settings.name}</span>
          </div>

          {/* Links */}
          <div className="flex flex-wrap justify-center gap-6 text-sm text-gray-400">
            <Link href="#hero" className="hover:text-white transition-colors">
              Beranda
            </Link>
            <Link href="#visi-misi" className="hover:text-white transition-colors">
              Visi Misi
            </Link>
            <Link href="#struktur" className="hover:text-white transition-colors">
              Struktur
            </Link>
            <Link href="#program" className="hover:text-white transition-colors">
              Program
            </Link>
            <Link href="#faq" className="hover:text-white transition-colors">
              FAQ
            </Link>
          </div>
        </div>

        {/* Divider */}
        <div className="my-8 border-t border-gray-800" />

        {/* Bottom */}
        <div className="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-500">
          <p>&copy; {currentYear} {settings.name}. All rights reserved.</p>
          <p className="flex items-center gap-1">
            Powered by{' '}
            <span className="text-white">CMS SaaS Platform</span>
          </p>
        </div>
      </div>
    </footer>
  );
}
