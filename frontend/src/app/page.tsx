import Link from 'next/link';
import { ArrowRight, Globe, Palette, Zap, Users, Shield } from 'lucide-react';

export default function HomePage() {
  return (
    <main className="min-h-screen">
      {/* Hero Section */}
      <section className="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 overflow-hidden">
        {/* Background decoration */}
        <div className="absolute inset-0 overflow-hidden">
          <div className="absolute -top-40 -right-40 w-80 h-80 bg-primary/20 rounded-full blur-3xl animate-pulse" />
          <div className="absolute -bottom-40 -left-40 w-80 h-80 bg-accent/20 rounded-full blur-3xl animate-pulse" />
        </div>

        <div className="relative z-10 max-w-6xl mx-auto px-6 text-center">
          <h1 className="text-5xl md:text-7xl font-bold text-white mb-6 animate-fade-in">
            CMS SaaS Platform
          </h1>
          <p className="text-xl md:text-2xl text-gray-300 mb-8 max-w-3xl mx-auto animate-slide-up">
            Bangun website profil organisasi Anda dengan mudah. Multi-tenant,
            customizable, dan dilengkapi AI assistant.
          </p>
          <div className="flex flex-col sm:flex-row gap-4 justify-center animate-slide-up">
            <Link
              href="/demo"
              className="inline-flex items-center gap-2 px-8 py-4 bg-white text-gray-900 rounded-full font-semibold hover:bg-gray-100 transition-colors"
            >
              Lihat Demo
              <ArrowRight className="w-5 h-5" />
            </Link>
            <Link
              href="/register"
              className="inline-flex items-center gap-2 px-8 py-4 border-2 border-white text-white rounded-full font-semibold hover:bg-white/10 transition-colors"
            >
              Mulai Gratis
            </Link>
          </div>
        </div>

        {/* Scroll indicator */}
        <div className="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
          <div className="w-6 h-10 border-2 border-white/50 rounded-full flex justify-center pt-2">
            <div className="w-1.5 h-3 bg-white/50 rounded-full animate-pulse" />
          </div>
        </div>
      </section>

      {/* Features Section */}
      <section className="py-24 bg-gray-50">
        <div className="max-w-6xl mx-auto px-6">
          <h2 className="text-4xl font-bold text-center mb-16">Fitur Unggulan</h2>
          <div className="grid md:grid-cols-3 gap-8">
            {[
              {
                icon: Globe,
                title: 'Multi-Tenant',
                description:
                  'Setiap organisasi mendapatkan subdomain unik dan panel admin sendiri.',
              },
              {
                icon: Palette,
                title: 'Customizable',
                description:
                  'Kustomisasi tema, warna, dan konten sesuai kebutuhan organisasi.',
              },
              {
                icon: Zap,
                title: 'AI Assistant',
                description:
                  'Integrasi Gemini AI untuk chat assistant di website Anda.',
              },
              {
                icon: Users,
                title: 'Manajemen Konten',
                description:
                  'CRUD lengkap untuk hero, kabinat, program kerja, dan galeri.',
              },
              {
                icon: Shield,
                title: 'Keamanan',
                description:
                  'Autentikasi JWT, proteksi API, dan enkripsi data sensitif.',
              },
              {
                icon: Globe,
                title: '3D Globe',
                description:
                  'Tampilkan lokasi dengan replika 3D Earth interaktif.',
              },
            ].map((feature, index) => (
              <div
                key={index}
                className="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow"
              >
                <div className="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6">
                  <feature.icon className="w-7 h-7 text-primary" />
                </div>
                <h3 className="text-xl font-semibold mb-3">{feature.title}</h3>
                <p className="text-gray-600">{feature.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-24 bg-primary text-white">
        <div className="max-w-4xl mx-auto px-6 text-center">
          <h2 className="text-4xl font-bold mb-6">Siap Memulai?</h2>
          <p className="text-xl text-gray-300 mb-8">
            Daftar sekarang dan dapatkan website profil organisasi Anda dalam hitungan menit.
          </p>
          <Link
            href="/register"
            className="inline-flex items-center gap-2 px-8 py-4 bg-accent text-gray-900 rounded-full font-semibold hover:bg-yellow-400 transition-colors"
          >
            Daftar Sekarang
            <ArrowRight className="w-5 h-5" />
          </Link>
        </div>
      </section>

      {/* Footer */}
      <footer className="py-8 bg-gray-900 text-gray-400">
        <div className="max-w-6xl mx-auto px-6 text-center">
          <p>&copy; 2026 CMS SaaS Platform. All rights reserved.</p>
        </div>
      </footer>
    </main>
  );
}
